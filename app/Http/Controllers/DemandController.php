<?php

namespace App\Http\Controllers;

use App\Models\DemandKebutuhanDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DemandController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input Mutlak
        $validated = $request->validate([
            'id_desa' => 'required|exists:desa,id_desa',
            'id_barang' => 'required|exists:master_bantuan,id_barang',
            'total_kuantitas_dibutuhkan' => 'required|integer|min:1',
            'rasio_korban' => 'required|numeric|between:0,1',
            'kategori_encoded' => 'required|integer|in:0,1,2'
        ]);

        try {
            // 2. Transmisi Data ke Microservice Python
            // Waktu timeout diatur 5 detik untuk mencegah request menggantung jika FastAPI mati
            $response = Http::timeout(5)->post('http://localhost:8000/predict-urgency', [
                'rasio_korban' => (float) $validated['rasio_korban'],
                'skala_permintaan' => (int) $validated['total_kuantitas_dibutuhkan'],
                'kategori_encoded' => (int) $validated['kategori_encoded']
            ]);

            // Cek apakah HTTP status code 2xx
            if ($response->successful()) {
                $urgensi = $response->json('urgensi');
            } else {
                // Fallback mechanism jika API merespons error
                Log::warning('ML API Error: ' . $response->body());
                $urgensi = 'Sedang'; // Default aman
            }

        } catch (\Exception $e) {
            // Fallback mechanism jika API mati/timeout
            Log::error('ML API Unreachable: ' . $e->getMessage());
            $urgensi = 'Sedang'; // Default aman
        }

        // 3. Persistensi Data ke Relasional Database
        $demand = DemandKebutuhanDesa::create([
            'id_desa' => $validated['id_desa'],
            'id_barang' => $validated['id_barang'],
            'total_kuantitas_dibutuhkan' => $validated['total_kuantitas_dibutuhkan'],
            'tingkat_urgensi' => $urgensi,
            'batas_waktu_pemenuhan' => now()->addHours(24) // SLA Default
        ]);

        return redirect()->back()->with('success', "Data logistik tersimpan. Status Urgensi Prediksi: {$urgensi}");
    }
}