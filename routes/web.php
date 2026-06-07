<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminDaerahController;
use App\Http\Controllers\AdminPusatController;
use App\Http\Controllers\SarController;
use App\Http\Controllers\KoordinatorController;
use App\Services\RouteOptimizationService;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\AuthController;

// Rute Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Koordinator
Route::middleware(['auth', 'role:Koordinator'])->prefix('koordinator')->group(function () {
    Route::get('/', [KoordinatorController::class, 'index'])->name('koordinator.dashboard');
    Route::post('/optimasi-rute', [KoordinatorController::class, 'eksekusiOptimasi'])->name('koordinator.optimasi');
});

// 1. Rute Uji Coba Algoritma Dijkstra
Route::get('/test-dijkstra', function(RouteOptimizationService $service) {
    // Mencari rute dari Gudang Utama Alpha (ID: 1) ke Desa B (ID: 3)
    $result = $service->findShortestPath(1, 3);
    return response()->json([
        'status' => 'Sukses mengeksekusi Dijkstra',
        'hasil_kalkulasi' => $result
    ]);
});

// 2. Rute Uji Coba Integrasi API Machine Learning Python
Route::get('/test-ml', function() {
    // Simulasi input data desa dengan rasio korban tinggi (0.85) dan barang medis (0)
    $response = Http::post('http://127.0.0.1:8000/predict-urgency', [
        'rasio_korban' => 0.85,
        'skala_permintaan' => 150,
        'kategori_encoded' => 0
    ]);
    
    return response()->json([
        'status' => 'Sukses menembak API Python',
        'prediksi_urgensi' => $response->json()
    ]);
});

// Pengguna Publik (Tanpa Auth)
Route::get('/', [PublicController::class, 'map'])->name('public.map');

// Area Terautentikasi
Route::middleware(['auth'])->group(function () {
    
    // Admin Daerah
    Route::middleware(['role:Admin_Daerah'])->prefix('daerah')->group(function () {
        Route::get('/demand/create', [AdminDaerahController::class, 'createDemand'])->name('daerah.demand.create');
        Route::post('/demand', [AdminDaerahController::class, 'storeDemand'])->name('daerah.demand.store');
    });

    // Admin Pusat Distribusi
    Route::middleware(['role:Admin_Pusat'])->prefix('pusat')->group(function () {
        Route::get('/stok', [AdminPusatController::class, 'indexStok'])->name('pusat.stok.index');
        Route::post('/stok/update', [AdminPusatController::class, 'updateStok'])->name('pusat.stok.update');
    });

    // Tim SAR
    Route::middleware(['role:Tim_SAR'])->prefix('sar')->group(function () {
        Route::get('/rute', [SarController::class, 'indexRute'])->name('sar.rute.index');
        Route::post('/rute/toggle', [SarController::class, 'toggleAkses'])->name('sar.rute.toggle');
    });

    // Koordinator
    Route::middleware(['role:Koordinator'])->prefix('koordinator')->group(function () {
        Route::post('/optimasi-rute', [KoordinatorController::class, 'eksekusiOptimasi'])->name('koordinator.optimasi');
    });
});