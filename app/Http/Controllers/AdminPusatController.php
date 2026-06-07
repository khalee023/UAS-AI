<?php

namespace App\Http\Controllers;

use App\Models\PusatDistribusi;
use App\Models\StokPusatDistribusi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminPusatController extends Controller
{
    public function indexStok()
    {
        // Isolasi Data: Ambil pusat distribusi yang berada di kabupaten Admin yang sedang login
        $pusatDistribusi = PusatDistribusi::where('id_kabupaten', Auth::user()->id_kabupaten)->get();
        $idPusat = $pusatDistribusi->pluck('id_pusat');

        // Ambil stok hanya dari pusat distribusi yang valid
        $stok = StokPusatDistribusi::with('barang', 'pusatDistribusi')
            ->whereIn('id_pusat', $idPusat)
            ->get();

        return view('admin_pusat.stok.index', compact('stok'));
    }

    public function updateStok(Request $request)
    {
        $request->validate([
            'id_stok' => 'required|exists:stok_pusat_distribusi,id_stok',
            'penyesuaian_kuantitas' => 'required|integer', // Bisa positif (tambah) atau negatif (kurang)
        ]);

        try {
            // DB Transaction & Pessimistic Locking untuk mencegah Race Condition
            DB::transaction(function () use ($request) {
                // Mengunci baris data ini dari request lain sampai transaksi ini selesai
                $stok = StokPusatDistribusi::where('id_stok', $request->id_stok)
                    ->lockForUpdate()
                    ->first();

                $stok->total_kuantitas_tersedia += $request->penyesuaian_kuantitas;

                // Cegah stok menjadi negatif
                if ($stok->total_kuantitas_tersedia < 0) {
                    throw new \Exception('Penyesuaian gagal: Stok tidak boleh kurang dari 0.');
                }

                $stok->save();
            });

            return back()->with('success', 'Stok berhasil diperbarui dan aman dari konflik konkurensi.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}