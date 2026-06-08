<?php

namespace App\Http\Controllers;

use App\Models\PusatDistribusi;
use App\Models\Desa;
use App\Models\Rute;
use App\Models\ArmadaKendaraan;
use App\Models\DemandKebutuhanDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KoordinatorController extends Controller
{
    public function index()
    {
        $gudang = PusatDistribusi::all();
        $desa = Desa::all();
        return view('koordinator.dashboard', compact('gudang', 'desa'));
    }

    // FASE 1: SIMULASI AI (Tanpa menyentuh database transaksi)
    public function previewRute(Request $request)
    {
        $idPusat = $request->input('id_pusat');

        $armada = ArmadaKendaraan::where('id_pusat', $idPusat)->where('status_beroperasi', true)->get();
        if ($armada->isEmpty()) return back()->with('error', 'Tidak ada armada siaga di gudang ini.');

        $desaDemand = DB::table('demand_kebutuhan_desa')
            ->join('master_bantuan', 'demand_kebutuhan_desa.id_barang', '=', 'master_bantuan.id_barang')
            ->select('id_desa', DB::raw('SUM(kuantitas_dibutuhkan * berat_kg) as total_berat_kg'))
            ->groupBy('id_desa')->get()->keyBy('id_desa');

        if ($desaDemand->isEmpty()) return back()->with('error', 'Tidak ada sinyal demand yang aktif saat ini.');

        $semuaDesa = Desa::all();
        $nodes = [(int) $idPusat]; 
        $demands = [0.0]; 

        foreach ($semuaDesa as $d) {
            $nodes[] = (int) $d->id_desa;
            $demands[] = isset($desaDemand[$d->id_desa]) ? (float) $desaDemand[$d->id_desa]->total_berat_kg : 0.0;
        }

        $ruteAktif = Rute::where('status_akses_terbuka', true)->get();
        $edges = [];
        foreach ($ruteAktif as $r) {
            $edges[] = ['source' => (int) $r->id_asal, 'target' => (int) $r->id_tujuan, 'weight' => (float) $r->waktu_tempuh_jam];
        }

        $vehicles = [];
        foreach ($armada as $a) {
            $vehicles[] = ['id' => (int) $a->id_kendaraan, 'capacity_kg' => (float) $a->max_berat_kg];
        }

        try {
            $response = Http::timeout(10)->post('http://127.0.0.1:8000/optimize-route', [
                'nodes' => $nodes, 'edges' => $edges, 'demands_kg' => $demands, 'vehicles' => $vehicles
            ]);

            if ($response->failed()) return back()->with('error', 'Kapasitas armada tidak mencukupi untuk total demand. Coba gudang lain.');

            $hasil = $response->json();
            $gudangPilih = PusatDistribusi::find($idPusat);
            
            // Render view dashboard dengan data Preview
            $gudang = PusatDistribusi::all();
            return view('koordinator.dashboard', [
                'gudang' => $gudang,
                'previewData' => $hasil['routes'],
                'idPusat' => $idPusat,
                'namaGudang' => $gudangPilih->nama_pusat
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke Microservice Python terputus.');
        }
    }

    // FASE 2: EKSEKUSI TRANSAKSIONAL (Locking Database)
    public function commitRute(Request $request)
    {
        $idPusat = $request->input('id_pusat');
        $routesPayload = json_decode($request->input('routes_payload'), true);

        if (!$routesPayload) return back()->with('error', 'Data rute korup atau hilang.');

        $namaGudang = PusatDistribusi::where('id_pusat', $idPusat)->value('nama_pusat');
        $kamusDesa = Desa::pluck('nama_desa', 'id_desa')->toArray();
        $kamusKendaraan = ArmadaKendaraan::pluck('jenis_kendaraan', 'id_kendaraan')->toArray();

        try {
            DB::transaction(function () use ($routesPayload, $idPusat, $namaGudang, $kamusDesa, $kamusKendaraan) {
                foreach ($routesPayload as $ruteKendaraan) {
                    $idKendaraan = $ruteKendaraan['vehicle_db_id'];
                    $pathSequence = $ruteKendaraan['path']; 
                    $idManifest = (string) Str::uuid();

                    DB::table('manifest_pengiriman')->insert([
                        'id_manifest' => $idManifest, 'id_kendaraan' => $idKendaraan,
                        'itinerary_jalur' => json_encode($pathSequence),
                        'status_jalan' => 'In-Transit', 'waktu_berangkat' => now(),
                    ]);

                    $desaDikunjungi = array_slice($pathSequence, 1, -1);
                    foreach ($desaDikunjungi as $idDesa) {
                        $demands = DemandKebutuhanDesa::where('id_desa', $idDesa)->get();
                        foreach ($demands as $demand) {
                            // PESSIMISTIC LOCKING
                            $stok = DB::table('stok_pusat_distribusi')->where('id_pusat', $idPusat)
                                ->where('id_barang', $demand->id_barang)->lockForUpdate()->first();

                            if ($stok && $stok->total_kuantitas_tersedia >= $demand->kuantitas_dibutuhkan) {
                                DB::table('stok_pusat_distribusi')->where('id_stok', $stok->id_stok)
                                    ->decrement('total_kuantitas_tersedia', $demand->kuantitas_dibutuhkan);
                                
                                DB::table('detail_manifest_barang')->insert([
                                    'id_manifest' => $idManifest, 'id_barang' => $demand->id_barang, 'kuantitas' => $demand->kuantitas_dibutuhkan
                                ]);
                                DemandKebutuhanDesa::where('id_demand', $demand->id_demand)->delete(); 
                            } else {
                                throw new \Exception("Stok tidak mencukupi untuk Desa ID {$idDesa}. Transaksi dibatalkan.");
                            }
                        }
                    }

                    $ruteNamaLengkap = array_map(fn($nodeId) => ($nodeId == $idPusat) ? $namaGudang : ($kamusDesa[$nodeId] ?? "Node"), $pathSequence);
                    DB::table('log_kejadian')->insert([
                        'kategori_event' => 'Dispatch_Armada',
                        'deskripsi_log' => "Armada [".($kamusKendaraan[$idKendaraan] ?? "Kendaraan")."] diterjunkan. Rute: " . implode(' ➔ ', $ruteNamaLengkap),
                        'waktu_kejadian' => now()
                    ]);
                }
            });

            return redirect()->route('koordinator.dashboard')->with('success', 'Manifest Berhasil Diterbitkan. Operasi logistik berjalan.');
        } catch (\Exception $e) {
            return redirect()->route('koordinator.dashboard')->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
    
    
    private function tentukanGudangTerdekat($lat, $long, $semuaGudang) {
        $terdekat = null;
        $jarakMin = PHP_FLOAT_MAX;
        foreach ($semuaGudang as $g) {
            $jarak = sqrt(pow($g->koordinat_lat - $lat, 2) + pow($g->koordinat_long - $long, 2));
            if ($jarak < $jarakMin) {
                $jarakMin = $jarak;
                $terdekat = $g;
            }
        }
        return $terdekat;
    }
}