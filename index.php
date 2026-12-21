<?php
include 'koneksi.php';

// Hitung total wisata dari tabel destinasi
$q_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM destinasi");
$total_wisata = mysqli_fetch_assoc($q_total)['total'];

// Hitung per kategori
$q_alam = mysqli_query($conn, "SELECT COUNT(*) as total FROM destinasi WHERE kategori LIKE '%Alam%'");
$total_alam = mysqli_fetch_assoc($q_alam)['total'];

$q_budaya = mysqli_query($conn, "SELECT COUNT(*) as total FROM destinasi WHERE kategori LIKE '%Budaya%' OR kategori LIKE '%Religi%'");
$total_budaya = mysqli_fetch_assoc($q_budaya)['total'];

$q_agro = mysqli_query($conn, "SELECT COUNT(*) as total FROM destinasi WHERE kategori LIKE '%Agro%' OR kategori LIKE '%Edukasi%'");
$total_agro = mysqli_fetch_assoc($q_agro)['total'];

// Ambil 3 destinasi unggulan
$q_populer = mysqli_query($conn, "SELECT * FROM destinasi LIMIT 3");

// Ambil semua data destinasi untuk marker peta mini
$q_map = mysqli_query($conn, "SELECT * FROM destinasi");
$data_map = [];
while ($r_map = mysqli_fetch_assoc($q_map)) {
    $data_map[] = $r_map;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PARIWISATA WONOSOBO | WebGIS</title>
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            background-color: #122b49;
            padding: 0.8rem 0;
        }
        .nav-pill-active {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
        }
        .hero-dashboard {
            background: linear-gradient(135deg, #1b4980 0%, #122b49 100%);
            color: white;
            padding: 3.5rem 0 4.5rem 0;
        }
        .badge-koridor {
            background-color: rgba(255, 255, 255, 0.15);
            color: #90e0ef;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
            margin-bottom: 1rem;
        }
        .status-box {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 1.5rem;
        }
        .stat-section {
            margin-top: -2.5rem;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 1.25rem;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .panel-card {
            background: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            height: 100%;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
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
                    <li class="nav-item">
                        <a class="nav-link active nav-pill-active px-3" href="index.php"><i class="bi bi-house-door me-1"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="peta.php"><i class="bi bi-map me-1"></i> Peta Interaktif</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="tabel.php"><i class="bi bi-table me-1"></i> Data Wisata</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <section class="hero-dashboard">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="badge-koridor">
                        <i class="bi bi-geo-alt-fill me-1"></i> Kawasan Dataran Tinggi Dieng & Kabupaten Wonosobo
                    </div>
                    <h1 class="display-5 fw-bold mb-3">Pemetaan Persebaran Destinasi Pariwisata Wonosobo</h1>
                    <p class="lead text-light opacity-75 mb-4" style="font-size: 1.05rem;">
                        Sistem informasi geospasial untuk pemetaan titik objek wisata alam, situs sejarah, agrowisata, serta integrasi batas wilayah administrasi Kabupaten Wonosobo.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="peta.php" class="btn btn-info text-dark fw-semibold px-4 py-2">
                            <i class="bi bi-map-fill me-2"></i>Buka Peta Interaktif
                        </a>
                        <a href="tabel.php" class="btn btn-outline-light px-4 py-2">
                            <i class="bi bi-list-ul me-2"></i>Lihat Tabel Data
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="status-box">
                        <small class="text-uppercase text-info fw-bold d-block mb-3" style="letter-spacing: 1px;">Klasifikasi Objek Wisata</small>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Wisata Alam & Vulkanik</span>
                            <span class="badge bg-danger px-3 py-2"><?= $total_alam; ?> Lokasi</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Wisata Sejarah & Budaya</span>
                            <span class="badge bg-warning text-dark px-3 py-2"><?= $total_budaya; ?> Lokasi</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Agrowisata & Edukasi</span>
                            <span class="badge bg-success px-3 py-2"><?= $total_agro; ?> Lokasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kartu Statistik -->
    <section class="stat-section mb-4">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-3 col-6">
                    <div class="stat-card d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-muted d-block mb-1">Total Destinasi Terdata</small>
                            <h3 class="fw-bold mb-0"><?= $total_wisata; ?> <small class="fs-6 fw-normal text-muted">lokasi</small></h3>
                        </div>
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-muted d-block mb-1">Wisata Alam</small>
                            <h3 class="fw-bold mb-0"><?= $total_alam; ?> <small class="fs-6 fw-normal text-muted">titik</small></h3>
                        </div>
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-tree-fill"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-muted d-block mb-1">Sejarah & Budaya</small>
                            <h3 class="fw-bold mb-0"><?= $total_budaya; ?> <small class="fs-6 fw-normal text-muted">situs</small></h3>
                        </div>
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-bank2"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-muted d-block mb-1">Agrowisata / Edukasi</small>
                            <h3 class="fw-bold mb-0"><?= $total_agro; ?> <small class="fs-6 fw-normal text-muted">lokasi</small></h3>
                        </div>
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-flower1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinasi Unggulan (Lebar Penuh) -->
    <section class="pb-4">
        <div class="container">
            <div class="panel-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Destinasi Unggulan</h5>
                    <a href="tabel.php" class="text-decoration-none small fw-semibold">Lihat Semua &rarr;</a>
                </div>

                <?php while ($row = mysqli_fetch_assoc($q_populer)) : ?>
                <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                    <div>
                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama']); ?></div>
                        <small class="text-muted"><?= htmlspecialchars($row['alamat']); ?></small>
                    </div>
                    <span class="badge bg-info text-dark px-2 py-1 small"><?= htmlspecialchars($row['kategori']); ?></span>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Peta Mini di Bawah Semua Konten -->
    <section class="pb-5">
        <div class="container">
            <div class="panel-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="fw-bold mb-0"><i class="bi bi-map-fill text-primary me-2"></i>Pratinjau Peta Persebaran Wisata</h5>
                        <small class="text-muted">Tampilan ringkas titik wisata Kabupaten Wonosobo &amp; layer GeoServer (pgweb:shpwonosobo2)</small>
                    </div>
                    <a href="peta.php" class="btn btn-sm btn-primary">
                        <i class="bi bi-arrows-fullscreen me-1"></i> Perbesar Peta
                    </a>
                </div>
                <div id="map-mini" style="height: 320px; width: 100%; border-radius: 10px; border: 1px solid #dee2e6;"></div>
            </div>
        </div>
    </section>

    <footer class="bg-white border-top text-center py-3 text-muted small">
        Responsi PGWEB &mdash; WebGIS Pariwisata Kabupaten Wonosobo
    </footer>

    <!-- Bootstrap JS & Leaflet JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Script Peta Mini -->
    <script>
        var miniMap = L.map('map-mini', {
            center: [-7.3614, 109.9006],
            zoom: 11,
            scrollWheelZoom: false
        });

        var osmMini = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(miniMap);

        // WMS Layer GeoServer (pgweb:shpwonosobo2)
        var batasAdminMini = L.tileLayer.wms("http://localhost:8080/geoserver/pgweb/wms", {
            layers: 'pgweb:shpwonosobo2',
            format: 'image/png',
            transparent: true,
            version: '1.1.0',
            crs: L.CRS.EPSG3857,
            zIndex: 10,
            attribution: "GeoServer - Kab. Wonosobo"
        }).addTo(miniMap);

        var wisataMini = L.layerGroup().addTo(miniMap);
        var dataWisataMini = <?php echo json_encode($data_map); ?>;
        dataWisataMini.forEach(function(item) {
            var lat = parseFloat(item.latitude);
            var lng = parseFloat(item.longitude);
            if (!isNaN(lat) && !isNaN(lng)) {
                L.marker([lat, lng])
                 .bindPopup(`<b>${item.nama}</b><br><small>${item.kategori}</small><br><small class="text-muted">${item.alamat}</small>`)
                 .addTo(wisataMini);
            }
        });

        L.control.layers(
            { "OpenStreetMap": osmMini },
            {
                "Batas Administrasi (GeoServer)": batasAdminMini,
                "Titik Wisata (MySQL)": wisataMini
            }
        ).addTo(miniMap);

        setTimeout(function() {
            miniMap.invalidateSize();
        }, 200);
    </script>
</body>
</html>