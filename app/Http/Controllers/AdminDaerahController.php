<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use App\Models\MasterBantuan;
use App\Models\DemandKebutuhanDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AdminDaerahController extends Controller
{
    public function createDemand()
    {
        // Isolasi Data: Hanya desa di kabupaten milik Admin ini
        $desa = Desa::where('id_kabupaten', Auth::user()->id_kabupaten)->get();
        $barang = MasterBantuan::all();
        
        // Mengambil riwayat permintaan
        $riwayat = DemandKebutuhanDesa::with(['desa', 'barang'])
            ->whereIn('id_desa', $desa->pluck('id_desa'))
            ->latest()->get();

        return view('admin_daerah.demand.create', compact('desa', 'barang', 'riwayat'));
    }

    public function storeDemand(Request $request)
    {
        // 1. Validasi tanpa kategori_encoded (karena akan dicari oleh backend)
        $validated = $request->validate([
            'id_desa' => 'required|exists:desa,id_desa',
            'id_barang' => 'required|exists:master_bantuan,id_barang',
            'total_kuantitas_dibutuhkan' => 'required|integer|min:1',
            'rasio_korban' => 'required|numeric|between:0,1',
        ]);

        // 2. Ambil kategori asli dari database dan konversi (Medis=0, Sembako=1, Peralatan=2)
        $barang = MasterBantuan::findOrFail($validated['id_barang']);
        $kategori_encoded = match($barang->kategori) {
            'Medis' => 0,
            'Sembako' => 1,
            'Peralatan' => 2,
            default => 1
        };

        try {
            // 3. Tembak API Python FastAPI
            $response = Http::timeout(5)->post('http://127.0.0.1:8000/predict-urgency', [
                'rasio_korban' => (float) $validated['rasio_korban'],
                'skala_permintaan' => (int) $validated['total_kuantitas_dibutuhkan'],
                'kategori_encoded' => $kategori_encoded
            ]);

            $urgensi = $response->successful() ? $response->json('urgensi') : 'Sedang';
        } catch (\Exception $e) {
            $urgensi = 'Sedang'; // Fallback jika server Python mati
        }

        // 4. Simpan ke Database
        DemandKebutuhanDesa::create([
            'id_desa' => $validated['id_desa'],
            'id_barang' => $validated['id_barang'],
            'total_kuantitas_dibutuhkan' => $validated['total_kuantitas_dibutuhkan'],
            'tingkat_urgensi' => $urgensi,
            'batas_waktu_pemenuhan' => now()->addHours(24)
        ]);

        return redirect()->back()->with('success', "Permintaan berhasil direkam. Prediksi AI (Tingkat Urgensi): " . strtoupper($urgensi));
    }
}