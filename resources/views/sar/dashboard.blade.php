<!DOCTYPE html>
<html lang="id">
<head>
    <title>Terminal Komando SAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">

<nav class="navbar navbar-dark bg-secondary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="#">⚠️ TERMINAL TIM SAR (LAPANGAN)</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf<button class="btn btn-sm btn-light" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success')) <div class="alert alert-success fw-bold">{{ session('success') }}</div> @endif

    <div class="row">
        <div class="col-md-7">
            <div class="card bg-black border-warning mb-4">
                <div class="card-header bg-warning text-dark fw-bold">Pencegatan Manifest (In-Transit)</div>
                <div class="card-body p-0">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th>ID Manifest</th>
                                <th>Armada</th>
                                <th>Waktu Berangkat</th>
                                <th>Aksi (Selesaikan)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($manifestAktif as $m)
                            <tr>
                                <td><small class="text-warning">{{ substr($m->id_manifest, 0, 13) }}...</small></td>
                                <td>{{ $m->kendaraan->jenis_kendaraan ?? 'Kendaraan Darurat' }}</td>
                                <td>{{ \Carbon\Carbon::parse($m->waktu_berangkat)->diffForHumans() }}</td>
                                <td>
                                    <form action="{{ route('sar.manifest.selesai', $m->id_manifest) }}" method="POST" onsubmit="return confirm('Konfirmasi armada telah tiba di tujuan akhir?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success fw-bold">TANDAI TIBA (DELIVERED)</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted">Tidak ada armada yang sedang beroperasi di lapangan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card bg-black border-danger">
                <div class="card-header bg-danger text-white fw-bold">Kontrol Infrastruktur Jalan (Edges)</div>
                <div class="card-body p-0">
                    <table class="table table-dark table-striped align-middle mb-0">
                        <thead>
                            <tr><th>Koneksi Jalan</th><th>Kondisi Fisik</th><th>Ubah</th></tr>
                        </thead>
                        <tbody>
                            @foreach($ruteJalan as $rute)
                            <tr>
                                <td>
                                    <small>{{ $kamusNode[$rute->id_asal] ?? 'Node '.$rute->id_asal }}</small><br>
                                    <span class="text-muted">➔</span> 
                                    <small>{{ $kamusNode[$rute->id_tujuan] ?? 'Node '.$rute->id_tujuan }}</small>
                                </td>
                                <td>
                                    @if($rute->status_akses_terbuka)
                                        <span class="badge bg-success">DAPAT DILALUI</span>
                                    @else
                                        <span class="badge bg-danger">TERPUTUS</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('sar.rute.toggle', $rute->id_rute) }}" method="POST" onsubmit="return confirm('Ubah status akses jalan ini?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-light py-0">Toggle</button>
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