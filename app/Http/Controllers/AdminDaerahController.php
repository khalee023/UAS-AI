<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use App\Models\MasterBantuan;
use App\Models\DemandKebutuhanDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AdminDaerahController extends Controller
{
    public function createDemand()
    {
        $idKabupaten = Auth::user()->id_kabupaten;
        $desaTerdampak = Desa::where('id_kabupaten', $idKabupaten)
                             ->where('status_bencana', '!=', 'Aman')
                             ->get();
        
        $masterBarang = MasterBantuan::all();
        
        // Ambil riwayat demand berdasarkan batch
        $riwayatDemand = DB::table('demand_kebutuhan_desa')
            ->join('desa', 'demand_kebutuhan_desa.id_desa', '=', 'desa.id_desa')
            ->join('master_bantuan', 'demand_kebutuhan_desa.id_barang', '=', 'master_bantuan.id_barang')
            ->where('desa.id_kabupaten', $idKabupaten)
            ->select('kode_batch_demand', 'desa.nama_desa', 'demand_kebutuhan_desa.created_at', 'label_urgensi_ai')
            ->selectRaw("GROUP_CONCAT(master_bantuan.nama_barang || ' (' || demand_kebutuhan_desa.kuantitas_dibutuhkan || ')', ', ') as detail_barang")
            ->groupBy('kode_batch_demand', 'desa.nama_desa', 'demand_kebutuhan_desa.created_at', 'label_urgensi_ai')
            ->orderBy('demand_kebutuhan_desa.created_at', 'desc')
            ->get();

        return view('admin_daerah.demand.create', compact('desaTerdampak', 'masterBarang', 'riwayatDemand'));
    }

    public function storeDemand(Request $request)
    {
        $request->validate([
            'id_desa' => 'required|exists:desa,id_desa',
            'barang' => 'required|array',          // Mengharapkan array id_barang
            'kuantitas' => 'required|array',       // Mengharapkan array kuantitas
            'rasio_korban_estimasi' => 'required|numeric|min:0|max:1'
        ]);

        $desa = Desa::findOrFail($request->id_desa);
        $barangInput = $request->input('barang');
        $kuantitasInput = $request->input('kuantitas');
        
        $totalKuantitas = 0;
        $itemsToInsert = [];
        $batchId = (string) Str::uuid();

        // Menyusun array data dan memvalidasi input kosong
        foreach ($barangInput as $index => $idBarang) {
            $qty = (int) $kuantitasInput[$index];
            if ($idBarang && $qty > 0) {
                $totalKuantitas += $qty;
                $itemsToInsert[] = [
                    'kode_batch_demand' => $batchId,
                    'id_desa' => $desa->id_desa,
                    'id_barang' => $idBarang,
                    'kuantitas_dibutuhkan' => $qty,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (empty($itemsToInsert)) {
            return back()->with('error', 'Form tidak valid: Pilih minimal satu barang dan tentukan kuantitasnya.');
        }

        // Tembak API Python untuk Kalkulasi Urgensi (Satu kali per batch)
        $kategoriSkala = ($totalKuantitas > 500) ? 2 : 1;
        $urgensiAITeks = "Pending";

        try {
            $response = Http::timeout(5)->post('http://127.0.0.1:8000/predict-urgency', [
                'rasio_korban' => (float) $request->rasio_korban_estimasi,
                'skala_permintaan' => $kategoriSkala,
                'kategori_encoded' => 1 // Simplified for batching
            ]);
            
            if ($response->successful()) {
                $urgensiAITeks = $response->json('urgensi');
            }
        } catch (\Exception $e) {
            // Lanjut simpan meski AI timeout, beri label manual
            $urgensiAITeks = "Sistem AI Gangguan";
        }

        // Terapkan label urgensi ke semua item dalam batch
        foreach ($itemsToInsert as &$item) {
            $item['label_urgensi_ai'] = $urgensiAITeks;
        }

        // Simpan ke Database
        DemandKebutuhanDesa::insert($itemsToInsert);

        return back()->with('success', "Batch Demand berhasil diajukan dengan status Urgensi AI: $urgensiAITeks.");
    }
}