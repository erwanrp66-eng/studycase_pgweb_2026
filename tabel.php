<?php
require_once "koneksi.php";
$result = mysqli_query($conn, "SELECT * FROM destinasi ORDER BY id ASC");
if (!$result) {
    die("Gagal mengambil data destinasi: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wisata - WebGIS Wonosobo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-custom {
            background-color: #122b49;
            padding: 0.8rem 0;
        }
        .nav-pill-active {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
        }
        .table-card {
            border: 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        main {
            flex: 1;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <span class="bg-info rounded-circle d-inline-block me-2" style="width: 10px; height: 10px;"></span>
                SIM-PARIWISATA WONOSOBO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item">
                        <a class="nav-link px-3" href="index.php"><i class="bi bi-house-door me-1"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="peta.php"><i class="bi bi-map me-1"></i> Peta Interaktif</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active nav-pill-active px-3" href="tabel.php"><i class="bi bi-table me-1"></i> Data Wisata</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Data Destinasi Wonosobo</h2>
                <p class="text-muted small mb-0">Daftar lengkap lokasi wisata yang tersimpan dalam database MySQL.</p>
            </div>
            <span class="badge bg-primary fs-6 px-3 py-2"><?= mysqli_num_rows($result) ?> Lokasi Terdata</span>
        </div>

        <div class="card table-card bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="text-white text-center" style="background-color: #1b4980;">
                        <tr>
                            <th>No</th>
                            <th>Nama Destinasi</th>
                            <th>Kategori</th>
                            <th>Alamat</th>
                            <th>Koordinat (Lat, Long)</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                                    <td class="text-center"><span class="badge bg-info text-dark"><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></span></td>
                                    <td><?= htmlspecialchars($row["alamat"], ENT_QUOTES, "UTF-8") ?></td>
                                    <td class="text-center small text-nowrap"><?= htmlspecialchars($row["latitude"], ENT_QUOTES, "UTF-8") ?>, <?= htmlspecialchars($row["longitude"], ENT_QUOTES, "UTF-8") ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($row["deskripsi"], ENT_QUOTES, "UTF-8") ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">Belum ada data.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="bg-white border-top text-center py-3 text-muted small mt-auto">
        Responsi PGWEB &mdash; WebGIS Pariwisata Kabupaten Wonosobo
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>