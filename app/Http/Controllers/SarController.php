<?php

namespace App\Http\Controllers;

use App\Models\ManifestPengiriman;
use App\Models\Rute;
use App\Models\Desa;
use App\Models\PusatDistribusi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SarController extends Controller
{
    public function index()
    {
        // 1. Ambil Manifest yang sedang di jalan
        $manifestAktif = ManifestPengiriman::with('kendaraan')
            ->where('status_jalan', 'In-Transit')
            ->orderBy('waktu_berangkat', 'desc')
            ->get();

        // 2. Ambil seluruh Rute (Edges)
        $ruteJalan = Rute::all();

        // 3. Kamus Translasi Node ID ke Nama
        $gudang = PusatDistribusi::pluck('nama_pusat', 'id_pusat')->toArray();
        $desa = Desa::pluck('nama_desa', 'id_desa')->toArray();
        $kamusNode = $gudang + $desa;

        return view('sar.dashboard', compact('manifestAktif', 'ruteJalan', 'kamusNode'));
    }

    public function selesaikanManifest($id_manifest)
    {
        $manifest = ManifestPengiriman::where('id_manifest', $id_manifest)->firstOrFail();
        
        $manifest->update([
            'status_jalan' => 'Delivered',
            'waktu_tiba' => now()
        ]);

        // Catat Telemetri
        DB::table('log_kejadian')->insert([
            'kategori_event' => 'Operasi_Selesai',
            'deskripsi_log' => "Manifest [{$id_manifest}] telah dikonfirmasi TIBA oleh Tim SAR lapangan.",
            'waktu_kejadian' => now()
        ]);

        return back()->with('success', 'Manifest berhasil ditutup. Status logistik diubah menjadi Delivered.');
    }

    public function toggleJalan($id_rute)
    {
        $rute = Rute::findOrFail($id_rute);
        $rute->status_akses_terbuka = !$rute->status_akses_terbuka;
        $rute->save();

        $statusTeks = $rute->status_akses_terbuka ? 'DIBUKA' : 'DITUTUP';
        
        DB::table('log_kejadian')->insert([
            'kategori_event' => 'Infrastruktur',
            'deskripsi_log' => "Tim SAR mengunci akses rute fisik ID [{$id_rute}]. Status saat ini: {$statusTeks}.",
            'waktu_kejadian' => now()
        ]);

        return back()->with('success', "Akses jalan berhasil {$statusTeks}. Perubahan ini akan memengaruhi komputasi AI Koordinator berikutnya.");
    }
}