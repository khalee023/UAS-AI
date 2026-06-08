<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pusat Distribusi Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Logistik Bencana | Manajemen Gudang</a>
        <span class="navbar-text text-white me-3">Lokasi: {{ $gudang->nama_pusat }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf<button class="btn btn-sm btn-dark" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-dark text-white fw-bold">Inventori Fisik (Real-Time)</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Kode Barang</th><th>Kategori</th><th>Barang</th><th>Tersedia (Unit)</th></tr>
                        </thead>
                        <tbody>
                            @foreach($stok as $s)
                            <tr>
                                <td>#{{ $s->id_barang }}</td>
                                <td><span class="badge bg-secondary">{{ $s->kategori }}</span></td>
                                <td>{{ $s->nama_barang }}</td>
                                <td class="fw-bold {{ $s->total_kuantitas_tersedia < 100 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($s->total_kuantitas_tersedia, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white fw-bold">Modifikasi Data Stok</div>
                <div class="card-body">
                    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                    
                    <form action="{{ route('pusat.stok.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_pusat" value="{{ $gudang->id_pusat }}">
                        
                        <div class="mb-3">
                            <label class="form-label">Jenis Logistik</label>
                            <select name="id_barang" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($masterBarang as $mb)
                                    <option value="{{ $mb->id_barang }}">{{ $mb->nama_barang }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Penyesuaian Kuantitas (Unit)</label>
                            <input type="number" name="kuantitas_tambahan" class="form-control" required placeholder="Gunakan minus (-) untuk mengurangi">
                            <small class="text-muted">Contoh: Ketik 500 untuk menambah, atau -200 untuk barang rusak/kadaluarsa.</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Sinkronisasi Database</button>
                    </form>
                </div>
            </div>

            <div class="card mt-4 shadow-sm border-0">
                <div class="card-header bg-secondary text-white fw-bold">Status Armada (Manifest Terbit)</div>
                <div class="card-body p-2">
                    @if($manifest->isEmpty())
                        <p class="text-muted text-center my-3">Belum ada armada yang diterjunkan.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($manifest as $m)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Kendaraan ID: {{ $m->id_kendaraan }}
                                <span class="badge bg-warning text-dark">{{ $m->status_jalan }}</span>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>