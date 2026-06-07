<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Logistik Bencana</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { margin: 0; padding: 0; }
        #map { height: 100vh; width: 100%; }
        .leaflet-popup-content-wrapper { border-radius: 4px; }
    </style>
</head>
<body>
    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inisialisasi peta ke titik pusat koordinat Jakarta/Jawa Barat
        var map = L.map('map').setView([-6.2000, 106.8166], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Mengambil data desa dari Controller yang di-parsing sebagai JSON
        var dataDesa = @json($desa);

        // Looping data desa untuk membuat marker otomatis
        dataDesa.forEach(function(desa) {
            var markerColor = desa.status_bencana === 'Aman' ? 'green' : 'red';
            
            var marker = L.marker([desa.koordinat_lat, desa.koordinat_long]).addTo(map);
            
            marker.bindPopup(
                `<b>${desa.nama_desa}</b><br>
                 Status Bencana: <b>${desa.status_bencana}</b><br>
                 Populasi: ${desa.populasi_total} jiwa`
            );
        });
    </script>
</body>
</html>