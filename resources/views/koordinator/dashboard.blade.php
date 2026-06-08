<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Koordinator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Logistik Bencana | Panel Koordinator</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf<button class="btn btn-sm btn-outline-light" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            @if(session('success')) <div class="alert alert-success fw-bold">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="alert alert-danger fw-bold">{{ session('error') }}</div> @endif

            @if(!isset($previewData))
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold">Sistem Optimasi Rute (CVRPTW)</div>
                <div class="card-body p-4">
                    <form action="{{ route('koordinator.optimasi.preview') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Pusat Distribusi (Depot Armada)</label>
                            <select name="id_pusat" class="form-select form-select-lg" required>
                                <option value="">-- Otorisasi Gudang Keberangkatan --</option>
                                @foreach($gudang as $g)
                                    <option value="{{ $g->id_pusat }}">{{ $g->nama_pusat }} (Kapasitas: {{ number_format($g->kapasitas_maksimal_gudang) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 fw-bold py-3">JALANKAN SIMULASI AI</button>
                    </form>
                </div>
            </div>
            
            @else
            <div class="card shadow-lg border-primary">
                <div class="card-header bg-warning text-dark fw-bold d-flex justify-content-between align-items-center">
                    <span>⚠️ PREVIEW RUTE (Draft)</span>
                    <span class="badge bg-dark">Aksi Diperlukan</span>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Algoritma AI telah merancang rute optimal dari <b>{{ $namaGudang }}</b>. Stok gudang <b>belum</b> dipotong. Silakan periksa rencana operasi di bawah ini.</p>
                    
                    <ul class="list-group mb-4">
                        @foreach($previewData as $index => $rute)
                            <li class="list-group-item">
                                <h6 class="fw-bold text-primary mb-1">Truk Penugasan #{{ $index + 1 }} (ID Kendaraan: {{ $rute['vehicle_db_id'] }})</h6>
                                <span class="text-dark">Urutan Node Spasial: {{ implode(' ➔ ', $rute['path']) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex gap-2">
                        <a href="{{ route('koordinator.dashboard') }}" class="btn btn-secondary w-50 fw-bold py-2">BATAL / RESET</a>
                        
                        <form action="{{ route('koordinator.optimasi.commit') }}" method="POST" class="w-50">
                            @csrf
                            <input type="hidden" name="id_pusat" value="{{ $idPusat }}">
                            <input type="hidden" name="routes_payload" value="{{ json_encode($previewData) }}">
                            <button type="submit" class="btn btn-success w-100 fw-bold py-2">KONFIRMASI & RILIS MANIFEST</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
</body>
</html>