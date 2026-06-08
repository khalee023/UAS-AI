<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Telemetry | Publik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { margin: 0; background-color: #121212; color: #fff; overflow-x: hidden; }
        #map { height: 100vh; width: 100%; border-right: 2px solid #333; }
        .sidebar { height: 100vh; overflow-y: auto; background-color: #1e1e1e; padding: 20px; }
        
        .log-entry { border-left: 3px solid #0d6efd; padding-left: 10px; margin-bottom: 15px; font-size: 0.85rem; background: rgba(255,255,255,0.02); padding: 10px; border-radius: 0 5px 5px 0; }
        .log-time { font-size: 0.75rem; color: #aaa; margin-bottom: 5px; }
        .rute-aktif { stroke-dasharray: 10, 15; animation: dash 20s linear infinite; }
        @keyframes dash { to { stroke-dashoffset: 1000; } }
        .radar-node { border-radius: 50%; display: inline-block; border: 2px solid #fff; }
    </style>
</head>
<body>

<div class="row g-0">
    <div class="col-lg-8 col-md-7 position-relative">
        <div id="map"></div>
        <div class="position-absolute top-0 start-0 m-3" style="z-index: 1000; width: 300px;">
            <div class="input-group shadow">
                <input type="text" id="searchInput" class="form-control bg-dark text-light border-secondary" placeholder="Cari Nama Desa..." onkeyup="cariDesa(this.value)">
            </div>
            <ul id="searchResult" class="list-group mt-1 d-none shadow"></ul>
        </div>
    </div>

    <div class="col-lg-4 col-md-5 sidebar shadow">
        <h5 class="fw-bold mb-0 text-warning">COMMAND CENTER</h5>
        <small class="text-muted">Status Jaringan Klaster & Logistik</small>
        <hr class="border-secondary">
        
        <ul class="nav nav-tabs border-secondary mb-3" id="myTab" role="tablist">
            <li class="nav-item"><button class="nav-link active bg-dark text-light border-secondary" data-bs-toggle="tab" data-bs-target="#log-pane">📡 Live Logs</button></li>
            <li class="nav-item"><button class="nav-link bg-dark text-light border-secondary" data-bs-toggle="tab" data-bs-target="#manifest-pane">🚚 In-Transit</button></li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="log-pane">
                @foreach($logs as $log)
                    <div class="log-entry">
                        <div class="log-time fw-bold">{{ \Carbon\Carbon::parse($log->waktu_kejadian)->format('H:i') }} | [{{ $log->kategori_event }}]</div>
                        {{ $log->deskripsi_log }}
                    </div>
                @endforeach
            </div>
            <div class="tab-pane fade" id="manifest-pane">
                @forelse($manifests as $m)
                    <div class="card bg-black border-primary mb-2">
                        <div class="card-body p-2">
                            <h6 class="text-primary mb-0 fw-bold">{{ $m->kendaraan->jenis_kendaraan ?? 'Armada' }}</h6>
                            <small class="text-light">Waktu Rilis: {{ \Carbon\Carbon::parse($m->waktu_berangkat)->diffForHumans() }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center mt-4">Tidak ada pengiriman aktif.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var map = L.map('map').setView([-6.9200, 107.7700], 13);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);

    var nodeCoordinates = {};
    var desaMarkers = {};
    var gudangData = @json($gudang);
    var desaData = @json($desa);
    var ruteData = @json($rute);

    // Palet warna klaster
    const palet = { 1: '#0dcaf0', 2: '#fd7e14', 3: '#6610f2' };

    function getKlasterId(lat, long) {
        let idKlaster = 1, jarakMin = 999;
        gudangData.forEach(g => {
            let d = Math.sqrt(Math.pow(g.koordinat_lat - lat, 2) + Math.pow(g.koordinat_long - long, 2));
            if (d < jarakMin) { jarakMin = d; idKlaster = g.id_pusat; }
        });
        return idKlaster;
    }

    // Render Gudang
    gudangData.forEach(g => {
        nodeCoordinates[g.id_pusat] = [g.koordinat_lat, g.koordinat_long];
        L.marker([g.koordinat_lat, g.koordinat_long], {
            icon: L.divIcon({ html: `<div style="background-color:${palet[g.id_pusat]}; width:20px; height:20px; border-radius:50%; border:3px solid #fff;"></div>`, className: 'radar-node' })
        }).addTo(map).bindPopup(`<b>[GUDANG] ${g.nama_pusat}</b>`);
        
        // Lingkaran Area Klaster
        L.circle([g.koordinat_lat, g.koordinat_long], { radius: 3500, color: palet[g.id_pusat], fillOpacity: 0.05 }).addTo(map);
    });

    // Render Desa dengan warna Klaster
    desaData.forEach(d => {
        nodeCoordinates[d.id_desa] = [d.koordinat_lat, d.koordinat_long];
        let kid = getKlasterId(d.koordinat_lat, d.koordinat_long);
        let marker = L.marker([d.koordinat_lat, d.koordinat_long], {
            icon: L.divIcon({ html: `<div style="background-color:${palet[kid]}; width:12px; height:12px; border-radius:50%; border:2px solid #fff;"></div>`, className: 'radar-node' })
        }).addTo(map).bindPopup(`<b>${d.nama_desa}</b><br>Zona Klaster: Gudang ${kid}`);
        desaMarkers[d.nama_desa.toLowerCase()] = marker;
    });

    // Render Infrastruktur Jalan
    ruteData.forEach(r => {
        if(nodeCoordinates[r.id_asal] && nodeCoordinates[r.id_tujuan]) {
            L.polyline([nodeCoordinates[r.id_asal], nodeCoordinates[r.id_tujuan]], { 
                color: r.status_akses_terbuka ? '#444' : '#dc3545', 
                weight: r.status_akses_terbuka ? 1 : 4, 
                opacity: 0.5,
                dashArray: r.status_akses_terbuka ? null : '5, 10'
            }).addTo(map);
        }
    });

    function cariDesa(query) {
        var ul = document.getElementById('searchResult');
        ul.innerHTML = '';
        var q = query.toLowerCase();
        if(q.length < 2) { ul.classList.add('d-none'); return; }
        var matches = Object.keys(desaMarkers).filter(k => k.includes(q));
        if(matches.length > 0) {
            ul.classList.remove('d-none');
            matches.forEach(m => {
                var li = document.createElement('li');
                li.className = 'list-group-item list-group-item-dark list-group-item-action';
                li.innerText = m.toUpperCase();
                li.onclick = () => { map.flyTo(desaMarkers[m].getLatLng(), 15); desaMarkers[m].openPopup(); ul.classList.add('d-none'); };
                ul.appendChild(li);
            });
        } else { ul.classList.add('d-none'); }
    }
</script>
</body>
</html>