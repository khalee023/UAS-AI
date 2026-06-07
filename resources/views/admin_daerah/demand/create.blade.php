<!DOCTYPE html>
<html lang="id">
<head>
    <title>Panel Admin Daerah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand" href="#">Logistik Bencana | Admin Daerah ({{ Auth::user()->kabupaten->nama_kabupaten }})</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf<button class="btn btn-sm btn-outline-light" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">Buat Permintaan Logistik Baru</div>
                <div class="card-body">
                    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('daerah.demand.store') }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label>Desa Terdampak</label>
                            <select name="id_desa" class="form-select" required>
                                @foreach($desa as $d) <option value="{{ $d->id_desa }}">{{ $d->nama_desa }} (Korban/Populasi)</option> @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Kebutuhan Barang</label>
                            <select name="id_barang" id="barang_select" class="form-select" required>
                                <option value="">- Pilih -</option>
                                @foreach($barang as $b)
                                    <option value="{{ $b->id_barang }}" data-kategori="{{ $b->kategori == 'Medis' ? 0 : ($b->kategori == 'Sembako' ? 1 : 2) }}">
                                        {{ $b->nama_barang }} ({{ $b->kategori }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="kategori_encoded" id="kategori_encoded">
                        </div>
                        <div class="mb-2">
                            <label>Kuantitas (Unit)</label>
                            <input type="number" name="total_kuantitas_dibutuhkan" class="form-control" required min="1">
                        </div>
                        <div class="mb-3">
                            <label>Estimasi Rasio Korban (0.0 - 1.0)</label>
                            <input type="number" step="0.01" name="rasio_korban" class="form-control" placeholder="Contoh: 0.85" required>
                            <small class="text-muted">Parameter AI: Angka mendekati 1.0 berarti kondisi sangat kritis.</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Kirim & Prediksi AI</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">Riwayat Permintaan</div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr><th>Desa</th><th>Barang</th><th>Qty</th><th>Urgensi (AI)</th></tr>
                        </thead>
                        <tbody>
                            @foreach($riwayat as $r)
                            <tr>
                                <td>{{ $r->desa->nama_desa }}</td>
                                <td>{{ $r->barang->nama_barang }}</td>
                                <td>{{ $r->total_kuantitas_dibutuhkan }}</td>
                                <td>
                                    <span class="badge {{ $r->tingkat_urgensi == 'Tinggi' ? 'bg-danger' : ($r->tingkat_urgensi == 'Sedang' ? 'bg-warning' : 'bg-success') }}">
                                        {{ $r->tingkat_urgensi }}
                                    </span>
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

<script>
    // Script mutlak untuk mengubah pilihan kategori barang menjadi angka (0,1,2) untuk AI
    document.getElementById('barang_select').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        document.getElementById('kategori_encoded').value = selectedOption.getAttribute('data-kategori');
    });
</script>
</body>
</html>