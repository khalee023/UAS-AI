<?php

namespace App\Http\Controllers;

use App\Models\PusatDistribusi;
use App\Models\Desa;
use App\Services\RouteOptimizationService;
use Illuminate\Http\Request;

class KoordinatorController extends Controller
{
    protected $routeService;

    public function __construct(RouteOptimizationService $routeService)
    {
        $this->routeService = $routeService;
    }

    // Fungsi baru untuk menampilkan antarmuka Dashboard
    public function index()
    {
        $gudang = PusatDistribusi::all();
        $desa = Desa::all();
        return view('koordinator.dashboard', compact('gudang', 'desa'));
    }

    // Fungsi logika Dijkstra dari Tahap 5
    public function eksekusiOptimasi(Request $request)
    {
        $request->validate([
            'id_pusat' => 'required|integer',
            'id_desa' => 'required|integer'
        ]);

        $result = $this->routeService->findShortestPath($request->id_pusat, $request->id_desa);

        if (!$result) {
            return back()->with('error', 'Kondisi Fatal: Desa terisolasi. Tidak ada rute darat yang tersedia. Rekomendasi: Pengiriman via udara (Airdrop).');
        }

        $ruteText = implode(' -> Node ', $result['path']);
        return back()->with('success', "Optimasi Rute Berhasil. Jalur tercepat: Node {$ruteText}. Estimasi Waktu Tempuh: {$result['total_waktu_jam']} jam.");
    }
}