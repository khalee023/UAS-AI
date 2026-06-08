<!DOCTYPE html>
<html lang="id">
<head>
    <title>Manajemen Node | Admin Daerah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand" href="#">Logistik Bencana | Admin Daerah</a>
        <div class="d-flex gap-3">
            <a href="{{ route('daerah.demand.create') }}" class="btn btn-sm btn-outline-light">Panel Demand</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf<button class="btn btn-sm btn-dark" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white fw-bold">Registrasi Titik Baru</div>
                <div class="card-body">
                    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                    @if($errors->any()) <div class="alert alert-danger"><ul>@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div> @endif

                    <form action="{{ route('daerah.desa.store') }}" method="POST">
                        @csrf
                        <div class="mb-2"><label>Nama Desa / Titik</label><input type="text" name="nama_desa" class="form-control" required></div>
                        <div class="row mb-2">
                            <div class="col"><label>Latitude</label><input type="number" step="any" name="koordinat_lat" class="form-control" required></div>
                            <div class="col"><label>Longitude</label><input type="number" step="any" name="koordinat_long" class="form-control" required></div>
                        </div>
                        <div class="mb-2"><label>Populasi Total</label><input type="number" name="populasi_total" class="form-control" required min="1"></div>
                        <div class="row mb-2">
                            <div class="col"><label>Selamat</label><input type="number" name="korban_selamat" class="form-control" required></div>
                            <div class="col"><label>Hilang</label><input type="number" name="korban_hilang" class="form-control" required></div>
                            <div class="col"><label>Meninggal</label><input type="number" name="korban_meninggal" class="form-control" required></div>
                        </div>
                        <div class="mb-3">
                            <label>Status Bencana</label>
                            <select name="status_bencana" class="form-select" required>
                                <option value="Aman">Aman</option>
                                <option value="Banjir">Banjir</option>
                                <option value="Longsor">Longsor</option>
                                <option value="Gempa">Gempa</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Suntikkan Node ke Matriks</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white fw-bold">Topologi Node Wilayah (Yurisdiksi Anda)</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr><th>ID</th><th>Nama Titik</th><th>Status</th><th>Populasi</th><th>Koordinat</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @foreach($desa as $d)
                            <tr>
                                <td>#{{ $d->id_desa }}</td>
                                <td class="fw-bold">{{ $d->nama_desa }}</td>
                                <td><span class="badge {{ $d->status_bencana == 'Aman' ? 'bg-success' : 'bg-danger' }}">{{ $d->status_bencana }}</span></td>
                                <td>{{ $d->populasi_total }}</td>
                                <td><small class="text-muted">{{ $d->koordinat_lat }}, {{ $d->koordinat_long }}</small></td>
                                <td>
                                    <form action="{{ route('daerah.desa.destroy', $d->id_desa) }}" method="POST" onsubmit="return confirm('Hapus node ini dari matriks spasial?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>