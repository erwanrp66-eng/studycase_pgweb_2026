CREATE DATABASE IF NOT EXISTS webgis_wonosobo
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE webgis_wonosobo;

CREATE TABLE IF NOT EXISTS destinasi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    latitude DECIMAL(10, 7) NOT NULL,
    longitude DECIMAL(10, 7) NOT NULL,
    deskripsi TEXT NOT NULL
) ENGINE=InnoDB;

INSERT INTO destinasi (nama, kategori, alamat, latitude, longitude, deskripsi) VALUES
('Telaga Warna', 'Wisata Alam', 'Datara, Kejajar, Wonosobo', -7.2053945, 109.9217385, 'Danau vulkanik dengan perubahan warna air yang dipengaruhi mineral, suhu, cuaca, dan tanaman di sekitar danau.'),
('Bukit Sikunir', 'Wisata Alam', 'Sembungan, Kejajar, Wonosobo', -7.2258430, 109.9236470, 'Destinasi populer untuk menikmati matahari terbit dan panorama Pegunungan Dieng.'),
('Candi Arjuna', 'Wisata Budaya', 'Dusun Arjuna, Dieng Kulon, Batur, Wonosobo', -7.2082950, 109.9068420, 'Kompleks candi Hindu tertua di dataran tinggi Dieng yang membentuk kawasan wisata sejarah.'),
('Kawah Sikidang', 'Wisata Alam', 'Dieng Kulon, Batur, Wonosobo', -7.2098640, 109.9104310, 'Kawah vulkanik aktif dengan semburan uap belerang dan kawah yang bergeser.'),
('Wisata Air Panas Merdipih', 'Wisata Religi', 'Desa Dringo, Purbasari, Wonosobo', -7.2255230, 109.9842250, 'Sumber air panas alami yang dimanfaatkan sebagai tempat perendaman dan relaksasi.'),
('Curug Sikarim', 'Wisata Alam', 'Mojotengah, Kalibening, Wonosobo', -7.3349250, 109.9352850, 'Air terjun bertingkat di lereng Gunung Sumbing dengan suasana hutan yang sejuk.'),
('Dieng Plateau Theater', 'Wisata Edukasi', 'Desa Dieng Kulon, Batur, Wonosobo', -7.2088010, 109.9077310, 'Teater yang menampilkan film dokumenter geologi, sejarah, dan budaya kawasan Dieng.'),
('Kebun Teh Tambi', 'Wisata Agrowisata', 'Tambi, Kejajar, Wonosobo', -7.2133920, 109.9525320, 'Perkebunan teh terkenal dengan panorama perbukitan hijau dan wahana wisata keluarga.'),
('Gunung Prau', 'Wisata Alam', 'Patak Banteng, Kejajar, Wonosobo', -7.1831630, 109.9570140, 'Gunung pendakian populer dengan pemandangan Dieng, Sindoro, dan Sumbing.'),
('Batu Angkruk', 'Wisata Alam', 'Tlogo, Butuh, Kalikajar, Wonosobo', -7.2079940, 109.9710050, 'Lahan wisata dengan hamparan batu, padang rumput, dan panorama dataran Dieng.');
