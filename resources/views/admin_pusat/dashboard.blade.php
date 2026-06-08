<!DOCTYPE html>
<html lang="id">
<head>
    <title>Manajemen Aset | Admin Pusat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Logistik Bencana | Admin Pusat (Supply)</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf<button class="btn btn-sm btn-dark" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success')) <div class="alert alert-success fw-bold">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul>@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div> @endif

    <div class="row">
        <div class="col-md-4">
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white fw-bold">Registrasi Master Barang</div>
                <div class="card-body">
                    <form action="{{ route('pusat.barang.store') }}" method="POST">
                        @csrf
                        <div class="mb-2"><label>Nama Barang / Paket</label><input type="text" name="nama_barang" class="form-control" required placeholder="Cth: Genset Portable"></div>
                        <div class="mb-2">
                            <label>Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Sembako">Sembako & Konsumsi</option>
                                <option value="Medis">Medis & Obat</option>
                                <option value="Peralatan">Peralatan & Taktis</option>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col"><label>Berat (Kg)</label><input type="number" step="0.01" name="berat_kg" class="form-control" required placeholder="Cth: 15.5"></div>
                            <div class="col"><label>Volume (M3)</label><input type="number" step="0.01" name="volume_m3" class="form-control" required placeholder="Cth: 0.5"></div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Daftarkan Entitas Baru</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white fw-bold">Injeksi Stok ke Gudang</div>
                <div class="card-body">
                    <form action="{{ route('pusat.stok.update') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label>Pilih Pusat Distribusi (Gudang)</label>
                            <select name="id_pusat" class="form-select" required>
                                @foreach($semuaGudang as $g)
                                    <option value="{{ $g->id_pusat }}">{{ $g->nama_pusat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Pilih Barang</label>
                            <select name="id_barang" class="form-select" required>
                                @foreach($masterBarang as $mb)
                                    <option value="{{ $mb->id_barang }}">[{{ $mb->kategori }}] {{ $mb->nama_barang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Kuantitas yang Ditambahkan (Unit)</label>
                            <input type="number" name="kuantitas_tambahan" class="form-control bg-success bg-opacity-10 border-success" required min="1">
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold">Suntikkan Stok Fisik</button>
                    </form>
                </div>
            </div>

        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white fw-bold">Radar Inventaris Spasial (Seluruh Gudang)</div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Lokasi Gudang</th>
                                <th>Kategori</th>
                                <th>Nama Barang</th>
                                <th>Sisa Stok (Unit)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rekapStok as $rs)
                            <tr>
                                <td class="fw-bold text-primary">{{ $rs->nama_pusat }}</td>
                                <td><span class="badge bg-secondary">{{ $rs->kategori }}</span></td>
                                <td>{{ $rs->nama_barang }}</td>
                                <td>
                                    @if($rs->total_kuantitas_tersedia < 100)
                                        <span class="badge bg-danger fs-6">{{ number_format($rs->total_kuantitas_tersedia) }}</span>
                                    @else
                                        <span class="badge bg-success fs-6">{{ number_format($rs->total_kuantitas_tersedia) }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Data inventaris gudang kosong.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>