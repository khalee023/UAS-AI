<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Koordinator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Logistik Bencana | Panel Koordinator</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-light" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Sistem Optimasi Rute Pengiriman (Dijkstra)</h5>
                </div>
                <div class="card-body">
                    
                    @if(session('success'))
                        <div class="alert alert-success fw-bold">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger fw-bold">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('koordinator.optimasi') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Titik Keberangkatan (Gudang/Pusat Distribusi)</label>
                            <select name="id_pusat" class="form-select" required>
                                <option value="">-- Pilih Titik Asal --</option>
                                @foreach($gudang as $g)
                                    <option value="{{ $g->id_pusat }}">[ID: {{ $g->id_pusat }}] {{ $g->nama_pusat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Titik Tujuan (Desa Terdampak)</label>
                            <select name="id_desa" class="form-select" required>
                                <option value="">-- Pilih Titik Tujuan --</option>
                                @foreach($desa as $d)
                                    <option value="{{ $d->id_desa }}">[ID: {{ $d->id_desa }}] {{ $d->nama_desa }} - Status: {{ $d->status_bencana }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Kalkulasi Rute Tercepat</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>