<?php

namespace App\Http\Controllers;

use App\Models\PusatDistribusi;
use App\Models\Desa;
use App\Models\Rute;
use App\Models\ManifestPengiriman;
use App\Models\LogKejadian;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        $gudang = PusatDistribusi::all();
        $desa = Desa::all();
        $rute = Rute::all();
        
        // Tarik manifest in-transit beserta relasi kendaraannya
        $manifests = ManifestPengiriman::with('kendaraan')
            ->where('status_jalan', 'In-Transit')
            ->get();
            
        $logs = LogKejadian::orderBy('waktu_kejadian', 'desc')->take(30)->get();

        return view('public.map', compact('gudang', 'desa', 'rute', 'manifests', 'logs'));
    }
}