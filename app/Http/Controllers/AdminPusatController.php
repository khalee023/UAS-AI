<?php

namespace App\Http\Controllers;

use App\Models\MasterBantuan;
use App\Models\StokPusatDistribusi;
use App\Models\PusatDistribusi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPusatController extends Controller
{
    public function index()
    {
        $semuaGudang = PusatDistribusi::all();
        $masterBarang = MasterBantuan::all();
        
        // Rekapitulasi Real-Time dengan Join
        $rekapStok = DB::table('stok_pusat_distribusi')
            ->join('master_bantuan', 'stok_pusat_distribusi.id_barang', '=', 'master_bantuan.id_barang')
            ->join('pusat_distribusi', 'stok_pusat_distribusi.id_pusat', '=', 'pusat_distribusi.id_pusat')
            ->select('pusat_distribusi.nama_pusat', 'master_bantuan.nama_barang', 'master_bantuan.kategori', 'stok_pusat_distribusi.total_kuantitas_tersedia', 'stok_pusat_distribusi.updated_at')
            ->orderBy('pusat_distribusi.id_pusat')
            ->orderBy('master_bantuan.kategori')
            ->get();

        return view('admin_pusat.dashboard', compact('semuaGudang', 'masterBarang', 'rekapStok'));
    }

    public function storeMasterBarang(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|in:Sembako,Medis,Peralatan',
            'berat_kg' => 'required|numeric|min:0.1',
            'volume_m3' => 'required|numeric|min:0.01'
        ]);

        DB::transaction(function () use ($request) {
            // 1. Buat Entitas Barang Baru
            $barangBaru = MasterBantuan::create([
                'nama_barang' => $request->nama_barang,
                'kategori' => $request->kategori,
                'berat_kg' => $request->berat_kg,
                'volume_m3' => $request->volume_m3
            ]);

            // 2. Otomatis inisialisasi stok 0 ke seluruh gudang agar tidak terjadi error relasi ke depannya
            $gudang = PusatDistribusi::all();
            foreach ($gudang as $g) {
                StokPusatDistribusi::create([
                    'id_pusat' => $g->id_pusat,
                    'id_barang' => $barangBaru->id_barang,
                    'total_kuantitas_tersedia' => 0
                ]);
            }
        });

        return back()->with('success', 'Master Barang baru berhasil didaftarkan ke seluruh jaringan gudang.');
    }

    public function updateStok(Request $request)
    {
        $request->validate([
            'id_pusat' => 'required|exists:pusat_distribusi,id_pusat',
            'id_barang' => 'required|exists:master_bantuan,id_barang',
            'kuantitas_tambahan' => 'required|integer|min:1'
        ]);

        // Cek apakah data stok sudah ada, jika ada tambah, jika tidak buat baru
        $stok = StokPusatDistribusi::where('id_pusat', $request->id_pusat)
                                   ->where('id_barang', $request->id_barang)
                                   ->first();

        if ($stok) {
            $stok->increment('total_kuantitas_tersedia', $request->kuantitas_tambahan);
        } else {
            StokPusatDistribusi::create([
                'id_pusat' => $request->id_pusat,
                'id_barang' => $request->id_barang,
                'total_kuantitas_tersedia' => $request->kuantitas_tambahan
            ]);
        }

        DB::table('log_kejadian')->insert([
            'kategori_event' => 'Injeksi_Stok',
            'deskripsi_log' => "Gudang ID {$request->id_pusat} menerima suplai tambahan Barang ID {$request->id_barang} sebanyak {$request->kuantitas_tambahan} unit.",
            'waktu_kejadian' => now()
        ]);

        return back()->with('success', 'Stok gudang berhasil diperbarui dan siap ditarik oleh Koordinator.');
    }
}