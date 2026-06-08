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
use App\Http\Controllers\DesaController;

// Admin Daerah
Route::middleware(['auth', 'role:Admin_Daerah'])->prefix('daerah')->group(function () {
    // Rute Demand (yang sudah ada sebelumnya)
    Route::get('/demand/create', [\App\Http\Controllers\AdminDaerahController::class, 'createDemand'])->name('daerah.demand.create');
    Route::post('/demand/store', [\App\Http\Controllers\AdminDaerahController::class, 'storeDemand'])->name('daerah.demand.store');
    
    // Rute Manajemen Node (Desa) Baru
    Route::get('/desa', [DesaController::class, 'index'])->name('daerah.desa.index');
    Route::post('/desa', [DesaController::class, 'store'])->name('daerah.desa.store');
    Route::delete('/desa/{id}', [DesaController::class, 'destroy'])->name('daerah.desa.destroy');
});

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
Route::get('/', [\App\Http\Controllers\PublicController::class, 'index'])->name('public.map');


// Area Terautentikasi
Route::middleware(['auth'])->group(function () {
    
    // Admin Daerah
    Route::middleware(['role:Admin_Daerah'])->prefix('daerah')->group(function () {
        Route::get('/demand/create', [AdminDaerahController::class, 'createDemand'])->name('daerah.demand.create');
        Route::post('/demand', [AdminDaerahController::class, 'storeDemand'])->name('daerah.demand.store');
    });

    // Admin Pusat (Gudang Induk)
    Route::middleware(['auth', 'role:Admin_Pusat'])->prefix('pusat')->group(function () {
        Route::get('/', [\App\Http\Controllers\AdminPusatController::class, 'index'])->name('pusat.stok.index');
        Route::post('/barang/store', [\App\Http\Controllers\AdminPusatController::class, 'storeMasterBarang'])->name('pusat.barang.store');
        Route::post('/stok/update', [\App\Http\Controllers\AdminPusatController::class, 'updateStok'])->name('pusat.stok.update');
    });

    // Tim SAR Lapangan
    Route::middleware(['auth', 'role:Tim_SAR'])->prefix('sar')->group(function () {
        Route::get('/', [\App\Http\Controllers\SarController::class, 'index'])->name('sar.dashboard');
        Route::post('/manifest/{id}/selesai', [\App\Http\Controllers\SarController::class, 'selesaikanManifest'])->name('sar.manifest.selesai');
        Route::post('/rute/{id}/toggle', [\App\Http\Controllers\SarController::class, 'toggleJalan'])->name('sar.rute.toggle');
    });

    // Koordinator
    Route::middleware(['auth', 'role:Koordinator'])->prefix('koordinator')->group(function () {
        Route::get('/', [\App\Http\Controllers\KoordinatorController::class, 'index'])->name('koordinator.dashboard');
        // Rute Fase 1: Simulasi AI
        Route::post('/optimasi-rute/preview', [\App\Http\Controllers\KoordinatorController::class, 'previewRute'])->name('koordinator.optimasi.preview');
        // Rute Fase 2: Eksekusi Transaksi
        Route::post('/optimasi-rute/commit', [\App\Http\Controllers\KoordinatorController::class, 'commitRute'])->name('koordinator.optimasi.commit');
    });

    
    
});