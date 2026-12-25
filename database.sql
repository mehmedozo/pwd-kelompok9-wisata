CREATE DATABASE db_pemesanan_wisata;

USE db_pemesanan_wisata;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    no_telepon VARCHAR(20),
    role ENUM('admin', 'pengguna') DEFAULT 'pengguna'
) ENGINE=InnoDB;

CREATE TABLE wisata (
    id_wisata INT AUTO_INCREMENT PRIMARY KEY,
    nama_wisata VARCHAR(150) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    lokasi TEXT,
    deskripsi TEXT,
    jam_buka TIME,
    jam_tutup TIME,
    foto VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB;

CREATE TABLE wisata (
    id_wisata INT AUTO_INCREMENT PRIMARY KEY,
    nama_wisata VARCHAR(150) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    lokasi TEXT,
    deskripsi TEXT,
    jam_buka TIME,
    jam_tutup TIME,
    foto VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB;

CREATE TABLE tiket (
    id_tiket INT AUTO_INCREMENT PRIMARY KEY,
    id_wisata INT NOT NULL,
    nama_tiket VARCHAR(100) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    kuota INT NOT NULL,

    FOREIGN KEY (id_wisata)
    REFERENCES wisata(id_wisata)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE pemesanan (
    id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    kode_pemesanan VARCHAR(30) UNIQUE NOT NULL,
    tanggal_pemesanan DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_kunjungan DATE NOT NULL,
    total_harga DECIMAL(12,2) NOT NULL,
    metode_pembayaran VARCHAR(50),
    tanggal_pembayaran DATETIME,
    status_pemesanan ENUM(
        'menunggu',
        'dibayar',
        'dibatalkan',
        'selesai'
    ) DEFAULT 'menunggu',
    status_pembayaran ENUM(
        'menunggu',
        'berhasil',
        'gagal'
    ) DEFAULT 'menunggu',
    bukti_pembayaran VARCHAR(255),

    FOREIGN KEY (id_user)
    REFERENCES users(id_user)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_pemesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pemesanan INT NOT NULL,
    id_tiket INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    FOREIGN KEY (id_pemesanan)
    REFERENCES pemesanan(id_pemesanan)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    FOREIGN KEY (id_tiket)
    REFERENCES tiket(id_tiket)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE ulasan (
    id_ulasan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_wisata INT NOT NULL,
    rating INT NOT NULL,
    komentar TEXT,
    tanggal_ulasan DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_user)
    REFERENCES users(id_user)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

    FOREIGN KEY (id_wisata)
    REFERENCES wisata(id_wisata)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;