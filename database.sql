CREATE DATABASE IF NOT EXISTS db_pemesanan_wisata;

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

USE db_pemesanan_wisata;

-- ==========================================
-- 1. TABEL GLOBAL (NAVBAR, HERO, FOOTER)
-- ==========================================

CREATE TABLE pengaturan_web (
    id_pengaturan INT AUTO_INCREMENT PRIMARY KEY,
    nama_brand VARCHAR(100) NOT NULL,
    tagline VARCHAR(150),
    logo VARCHAR(255),
    email VARCHAR(100),
    no_telepon VARCHAR(30),
    alamat TEXT,
    jam_operasional VARCHAR(150),
    legal_operator VARCHAR(150),
    nomor_izin VARCHAR(100),
    hak_cipta VARCHAR(150),
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE hero_banner (
    id_banner INT AUTO_INCREMENT PRIMARY KEY,
    halaman ENUM('home', 'destinations', 'about', 'services') NOT NULL,
    badge_teks VARCHAR(100),
    judul_utama VARCHAR(200) NOT NULL,
    judul_sorot VARCHAR(100), -- teks hijau miring (misal: "Adventure", "Meaningful")
    subjudul TEXT,
    teks_tombol VARCHAR(50),
    link_tombol VARCHAR(255),
    gambar VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB;

CREATE TABLE menu_footer (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    tipe ENUM('quick_links', 'popular_destinations') NOT NULL,
    label VARCHAR(100) NOT NULL,
    url VARCHAR(255),
    urutan INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE subscriber_newsletter (
    id_subscriber INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    tanggal_daftar DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 2. TABEL KONTEN HOME & DESTINATIONS
-- ==========================================

CREATE TABLE kategori_wisata (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    deskripsi TEXT,
    ikon VARCHAR(255),
    gambar VARCHAR(255), -- untuk kartu "Take the Trip" (Adventure, Relaxation, Culture)
    tampil_di_home BOOLEAN DEFAULT TRUE,
    urutan INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE galeri_wisata (
    id_galeri INT AUTO_INCREMENT PRIMARY KEY,
    id_wisata INT NOT NULL,
    foto VARCHAR(255) NOT NULL,
    keterangan VARCHAR(150),
    urutan INT DEFAULT 0,
    FOREIGN KEY (id_wisata) REFERENCES wisata(id_wisata)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE fasilitas_wisata (
    id_fasilitas INT AUTO_INCREMENT PRIMARY KEY,
    id_wisata INT NOT NULL,
    nama_fasilitas VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    ikon VARCHAR(255),
    FOREIGN KEY (id_wisata) REFERENCES wisata(id_wisata)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE keunggulan_aplikasi (
    id_keunggulan INT AUTO_INCREMENT PRIMARY KEY,
    halaman ENUM('home', 'about') DEFAULT 'home',
    judul VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    ikon VARCHAR(255),
    urutan INT DEFAULT 0
) ENGINE=InnoDB;

-- ==========================================
-- 3. TABEL KONTEN ABOUT US
-- ==========================================

CREATE TABLE tentang_kami (
    id_about INT AUTO_INCREMENT PRIMARY KEY,
    subjudul VARCHAR(150),
    judul VARCHAR(200),
    deskripsi_1 TEXT,
    deskripsi_2 TEXT,
    visi TEXT,
    misi TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE statistik_perusahaan (
    id_statistik INT AUTO_INCREMENT PRIMARY KEY,
    angka VARCHAR(30) NOT NULL, -- contoh: "140+", "18,500+", "4.9/5"
    label VARCHAR(100) NOT NULL, -- contoh: "Curated Destinations"
    sublabel VARCHAR(150),       -- contoh: "Vetted across 6 continents"
    urutan INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE pengelola (
    id_pengelola INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    deskripsi_tugas TEXT,
    email VARCHAR(100),
    foto VARCHAR(255),
    urutan INT DEFAULT 0
) ENGINE=InnoDB;

-- ==========================================
-- 4. TABEL KONTEN SERVICES & PEMBAYARAN
-- ==========================================

CREATE TABLE metode_pembayaran (
    id_metode INT AUTO_INCREMENT PRIMARY KEY,
    nama_metode VARCHAR(100) NOT NULL, -- Card, E-Wallet, Transfer
    kategori ENUM('card', 'e_wallet', 'transfer') NOT NULL,
    nomor_tujuan VARCHAR(100),
    instruksi TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB;

-- ==========================================
-- 5. PENYESUAIAN TABEL LAMA (ALTER TABLE)
-- ==========================================

-- Menambahkan username dan foto profil pada users (untuk Login/Registrasi)
ALTER TABLE users
ADD COLUMN username VARCHAR(50) UNIQUE AFTER nama,
ADD COLUMN foto VARCHAR(255) NULL AFTER no_telepon;

-- Menambahkan kolom konten pada wisata agar sesuai UI detail destinasi
ALTER TABLE wisata
ADD COLUMN id_kategori INT NULL AFTER kategori,
ADD COLUMN slug VARCHAR(150) UNIQUE AFTER nama_wisata,
ADD COLUMN alamat_lengkap TEXT NULL AFTER lokasi,
ADD COLUMN jarak_tempuh VARCHAR(100) NULL AFTER alamat_lengkap,
ADD COLUMN musim_terbaik VARCHAR(50) NULL AFTER jam_tutup, -- contoh: "May - Sep"
ADD COLUMN is_populer BOOLEAN DEFAULT FALSE,
ADD COLUMN urutan INT DEFAULT 0,
ADD CONSTRAINT fk_wisata_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori_wisata(id_kategori) ON UPDATE CASCADE ON DELETE SET NULL;

-- Menambahkan deskripsi tiket & kategori penumpang pada tiket
ALTER TABLE tiket
ADD COLUMN deskripsi VARCHAR(255) NULL AFTER nama_tiket,
ADD COLUMN tipe_penumpang ENUM('dewasa', 'anak', 'vip', 'bundle') DEFAULT 'dewasa' AFTER deskripsi;

-- Menambahkan kolom checkout & e-ticket pada pemesanan
ALTER TABLE pemesanan
ADD COLUMN nama_pemesan VARCHAR(100) NULL AFTER id_user,
ADD COLUMN email_pemesan VARCHAR(100) NULL AFTER nama_pemesan,
ADD COLUMN biaya_layanan DECIMAL(12,2) DEFAULT 0.00 AFTER total_harga,
ADD COLUMN kode_qr VARCHAR(100) UNIQUE NULL AFTER kode_pemesanan,
ADD COLUMN slot_kunjungan VARCHAR(50) NULL AFTER tanggal_kunjungan;
