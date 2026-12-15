CREATE DATABASE IF NOT EXISTS db_wisata;
USE db_wisata;

CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_telepon VARCHAR(20),
    role ENUM('admin', 'pengguna') NOT NULL DEFAULT 'pengguna'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS wisata (
    id_wisata INT AUTO_INCREMENT PRIMARY KEY,
    nama_wisata VARCHAR(150) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    lokasi TEXT NOT NULL,
    deskripsi TEXT,
    jam_buka TIME NOT NULL,
    jam_tutup TIME NOT NULL,
    foto VARCHAR(255),
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tiket (
    id_tiket INT AUTO_INCREMENT PRIMARY KEY,
    id_wisata INT NOT NULL,
    nama_tiket VARCHAR(100) NOT NULL,
    harga DECIMAL(12, 2) NOT NULL,
    kuota INT NOT NULL,
    FOREIGN KEY (id_wisata) REFERENCES wisata(id_wisata)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pemesanan (
    id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    kode_pemesanan VARCHAR(30) NOT NULL UNIQUE,
    tanggal_pemesanan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tanggal_kunjungan DATE NOT NULL,
    total_harga DECIMAL(12, 2) NOT NULL,
    metode_pembayaran VARCHAR(50),
    tanggal_pembayaran DATETIME,
    status_pemesanan ENUM('menunggu', 'dibayar', 'dibatalkan', 'selesai')
        NOT NULL DEFAULT 'menunggu',
    status_pembayaran ENUM('menunggu', 'berhasil', 'gagal')
        NOT NULL DEFAULT 'menunggu',
    bukti_pembayaran VARCHAR(255),
    FOREIGN KEY (id_user) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_pemesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pemesanan INT NOT NULL,
    id_tiket INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(12, 2) NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (id_pemesanan) REFERENCES pemesanan(id_pemesanan),
    FOREIGN KEY (id_tiket) REFERENCES tiket(id_tiket)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ulasan (
    id_ulasan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_wisata INT NOT NULL,
    rating INT NOT NULL,
    komentar TEXT,
    tanggal_ulasan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_wisata) REFERENCES wisata(id_wisata)
) ENGINE=InnoDB;

INSERT INTO wisata
    (nama_wisata, kategori, lokasi, deskripsi, jam_buka, jam_tutup, foto)
VALUES
    ('Pantai Indah', 'Pantai', 'Indonesia', 'Contoh wisata pantai.', '06:00:00', '18:00:00', NULL),
    ('Taman Alam', 'Alam', 'Indonesia', 'Contoh wisata alam.', '07:00:00', '17:00:00', NULL),
    ('Museum Sejarah', 'Sejarah', 'Indonesia', 'Contoh wisata sejarah.', '08:00:00', '16:00:00', NULL);

INSERT INTO tiket (id_wisata, nama_tiket, harga, kuota)
VALUES
    (1, 'Tiket Dewasa', 25000.00, 200),
    (1, 'Tiket Anak', 15000.00, 100),
    (2, 'Tiket Reguler', 15000.00, 150),
    (3, 'Tiket Reguler', 10000.00, 100);
