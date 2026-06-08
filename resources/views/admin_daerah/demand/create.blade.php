<!DOCTYPE html>
<html lang="id">
<head>
    <title>Panel Admin Daerah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cart-item { background: #f8f9fa; border-left: 4px solid #0dcaf0; padding: 15px; margin-bottom: 10px; border-radius: 4px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-danger shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Logistik Bencana | Admin Daerah</a>
        <div class="d-flex gap-2">
            <a href="#" class="btn btn-sm btn-outline-light">Manajemen Desa (TBD)</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf<button class="btn btn-sm btn-dark" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-dark text-white fw-bold">Ajukan Batch Logistik (Checkout)</div>
                <div class="card-body">
                    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
                    @if($errors->any()) <div class="alert alert-danger"><ul>@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul></div> @endif

                    <form action="{{ route('daerah.demand.store') }}" method="POST" id="demandForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Desa Tujuan</label>
                            <select name="id_desa" class="form-select" required>
                                <option value="">-- Desa Terdampak Bencana --</option>
                                @foreach($desaTerdampak as $d)
                                    <option value="{{ $d->id_desa }}">{{ $d->nama_desa }} (Status: {{ $d->status_bencana }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-primary">Daftar Permintaan Barang</label>
                            <div id="keranjang-barang">
                                <div class="row g-2 cart-item">
                                    <div class="col-8">
                                        <select name="barang[]" class="form-select" required>
                                            <option value="">- Pilih Jenis Bantuan -</option>
                                            @foreach($masterBarang as $mb)
                                                <option value="{{ $mb->id_barang }}">{{ $mb->kategori }} | {{ $mb->nama_barang }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <input type="number" name="kuantitas[]" class="form-control" placeholder="Qty" required min="1">
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary w-100 mt-2 fw-bold" onclick="tambahBarisBarang()">+ Tambah Item Barang</button>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Tingkat Keparahan Kondisi (0.0 - 1.0)</label>
                            <input type="number" step="0.01" name="rasio_korban_estimasi" class="form-control bg-warning bg-opacity-10" required placeholder="Cth: 0.85 (Kritis)">
                            <small class="text-muted">Parameter ini akan diproses oleh Machine Learning AI untuk menentukan prioritas antrean manifes.</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2">SUBMIT BATCH & PREDIKSI AI</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white fw-bold">Rekapitulasi Pengajuan Wilayah</div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Desa / Tanggal</th>
                                <th>Isi Paket Bantuan (Detail)</th>
                                <th>Status AI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatDemand as $rd)
                            <tr>
                                <td>
                                    <strong>{{ $rd->nama_desa }}</strong><br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($rd->created_at)->format('d M, H:i') }}</small><br>
                                    <span style="font-size: 0.7rem; color: #ccc;">UUID: {{ substr($rd->kode_batch_demand, 0, 8) }}...</span>
                                </td>
                                <td>{{ $rd->detail_barang }}</td>
                                <td>
                                    @php
                                        $badgeColor = 'bg-secondary';
                                        if($rd->label_urgensi_ai == 'Tinggi') $badgeColor = 'bg-danger';
                                        if($rd->label_urgensi_ai == 'Sedang') $badgeColor = 'bg-warning text-dark';
                                    @endphp
                                    <span class="badge {{ $badgeColor }}">{{ $rd->label_urgensi_ai }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada pengajuan bantuan yang tercatat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // JS Murni untuk menduplikasi form input barang
    function tambahBarisBarang() {
        const container = document.getElementById('keranjang-barang');
        const firstItem = container.firstElementChild;
        const clone = firstItem.cloneNode(true);
        
        // Kosongkan nilai yang ter-clone
        clone.querySelector('select').value = '';
        clone.querySelector('input').value = '';
        
        // Tambahkan tombol hapus baris
        const divColHapus = document.createElement('div');
        divColHapus.className = 'col-12 mt-2 text-end';
        divColHapus.innerHTML = '<button type="button" class="btn btn-sm btn-danger py-0" onclick="this.closest(\'.cart-item\').remove()">Hapus Baris</button>';
        clone.appendChild(divColHapus);

        container.appendChild(clone);
    }
</script>
</body>
</html>