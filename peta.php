<?php
include 'koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM destinasi");
$data_wisata = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data_wisata[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Interaktif - WebGIS Wonosobo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet-minimap/3.6.1/Control.MiniMap.min.css" />
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        .navbar-custom {
            background-color: #122b49;
            z-index: 1000;
        }
        .nav-pill-active {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
        }
        #map {
            height: calc(100vh - 56px);
            width: 100%;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <span class="bg-info rounded-circle d-inline-block me-2" style="width: 10px; height: 10px;"></span>
                PARIWISATA WONOSOBO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item"><a class="nav-link px-3" href="index.php"><i class="bi bi-house-door me-1"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active nav-pill-active px-3" href="peta.php"><i class="bi bi-map me-1"></i> Peta Interaktif</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="tabel.php"><i class="bi bi-table me-1"></i> Data Wisata</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Peta -->
    <div id="map"></div>

    <!-- Bootstrap JS, Leaflet JS & Plugins -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-minimap/3.6.1/Control.MiniMap.min.js"></script>

    <script>
        // 1. Inisialisasi Peta (Berpusat di Wonosobo)
        var map = L.map('map', {
            center: [-7.3614, 109.9006],
            zoom: 11,
            fullscreenControl: true
        });

        // 2. Basemap
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var esriSatelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri'
        });

        // 3. Layer GeoServer WMS (pgweb:shpwonosobo)
        var layerGeoServer = L.tileLayer.wms("http://localhost:8080/geoserver/pgweb/wms", {
    layers: 'pgweb:shpwonosobo2',
    format: 'image/png',
    transparent: true,
    version: '1.1.0',
    crs: L.CRS.EPSG3857,
    zIndex: 10,
    attribution: "GeoServer - Kab. Wonosobo"
}).addTo(map);

        // 4. Marker Wisata dari MySQL
        var wisataLayer = L.layerGroup().addTo(map);
        var lokasiWisata = <?php echo json_encode($data_wisata); ?>;

        lokasiWisata.forEach(function(item) {
            var lat = parseFloat(item.latitude);
            var lng = parseFloat(item.longitude);

            if (!isNaN(lat) && !isNaN(lng)) {
                var marker = L.marker([lat, lng]);
                var popupContent = `
                    <div style="min-width: 220px;">
                        <h6 class="fw-bold text-primary mb-1">${item.nama}</h6>
                        <span class="badge bg-success mb-2">${item.kategori}</span>
                        <p class="mb-1 small"><strong>Alamat:</strong> ${item.alamat}</p>
                        <p class="mb-0 small text-muted">${item.deskripsi}</p>
                    </div>
                `;
                marker.bindPopup(popupContent);
                wisataLayer.addLayer(marker);
            }
        });

        // 5. Control Layer
        var baseMaps = {
            "OpenStreetMap": osm,
            "Citra Satelit (Esri)": esriSatelit
        };

        var overlayMaps = {
            "Batas Administrasi (GeoServer WMS)": layerGeoServer,
            "Titik Destinasi Wisata (MySQL)": wisataLayer
        };

        L.control.layers(baseMaps, overlayMaps).addTo(map);
        L.control.scale().addTo(map);

        // 6. MiniMap Plugin
        var osmMini = new L.TileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            minZoom: 0,
            maxZoom: 13
        });
        new L.Control.MiniMap(osmMini, { toggleDisplay: true }).addTo(map);

        // 7. Pastikan ukuran peta selalu ter-render penuh
        setTimeout(function() {
            map.invalidateSize();
        }, 200);
    </script>
</body>
</html>