<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DesaController extends Controller
{
    public function index()
    {
        $idKabupaten = Auth::user()->id_kabupaten;
        // Isolasi pembacaan data
        $desa = Desa::where('id_kabupaten', $idKabupaten)->get();
        return view('admin_daerah.desa.index', compact('desa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_desa' => 'required|string|max:255',
            'koordinat_lat' => 'required|numeric',
            'koordinat_long' => 'required|numeric',
            'populasi_total' => 'required|integer|min:1',
            'korban_selamat' => 'required|integer|min:0',
            'korban_hilang' => 'required|integer|min:0',
            'korban_meninggal' => 'required|integer|min:0',
            'status_bencana' => 'required|in:Banjir,Longsor,Gempa,Aman',
        ]);

        Desa::create([
            'id_kabupaten' => Auth::user()->id_kabupaten,
            'nama_desa' => $request->nama_desa,
            'koordinat_lat' => $request->koordinat_lat,
            'koordinat_long' => $request->koordinat_long,
            'populasi_total' => $request->populasi_total,
            'korban_selamat' => $request->korban_selamat,
            'korban_hilang' => $request->korban_hilang,
            'korban_meninggal' => $request->korban_meninggal,
            'status_bencana' => $request->status_bencana,
        ]);

        return back()->with('success', 'Titik Node Desa baru berhasil diregistrasi ke dalam sistem.');
    }

    public function destroy($id)
    {
        // Isolasi penghapusan data (mencegah ID spoofing)
        $desa = Desa::where('id_desa', $id)
                    ->where('id_kabupaten', Auth::user()->id_kabupaten)
                    ->firstOrFail();
                    
        $desa->delete();

        return back()->with('success', 'Titik Node Desa berhasil dihapus dari topologi.');
    }
}