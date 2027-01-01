CREATE DATABASE db_pemesanan_wisata;

USE db_pemesanan_wisata;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    no_telepon VARCHAR(20),
    foto VARCHAR(255),
    role ENUM('admin', 'pengguna') DEFAULT 'pengguna',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE wisata (
    id_wisata INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NULL,
    nama_wisata VARCHAR(150) NOT NULL,
    slug VARCHAR(150) UNIQUE,
    kategori VARCHAR(100) NOT NULL,
    lokasi TEXT,
    alamat_lengkap TEXT,
    jarak_tempuh VARCHAR(100),
    deskripsi TEXT,
    jam_buka TIME,
    jam_tutup TIME,
    foto VARCHAR(255),
    is_populer BOOLEAN DEFAULT FALSE,
    urutan INT DEFAULT 0,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
<<<<<<< HEAD
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
=======
) ENGINE=InnoDB;
>>>>>>> b40b13b3d9c82b7e828dfb3c808676a8d56ec856

CREATE TABLE tiket (
    id_tiket INT AUTO_INCREMENT PRIMARY KEY,
    id_wisata INT NOT NULL,
    nama_tiket VARCHAR(100) NOT NULL,
    deskripsi VARCHAR(255),
    tipe_penumpang ENUM('dewasa', 'anak', 'vip', 'bundle') DEFAULT 'dewasa',
    harga DECIMAL(12) NOT NULL,
    kuota INT NOT NULL,

    CONSTRAINT fk_tiket_wisata
        FOREIGN KEY (id_wisata)
        REFERENCES wisata(id_wisata)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pemesanan (
    id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    nama_pemesan VARCHAR(100),
    email_pemesan VARCHAR(100),
    kode_pemesanan VARCHAR(30) UNIQUE NOT NULL,
    tanggal_pemesanan DATETIME DEFAULT CURRENT_TIMESTAMP,
    tanggal_kunjungan DATE NOT NULL,
    slot_kunjungan VARCHAR(50),
    total_harga DECIMAL(12) NOT NULL,
    biaya_layanan DECIMAL(12) DEFAULT 0,
    metode_pembayaran VARCHAR(50),
    tanggal_pembayaran DATETIME,
    status_pemesanan ENUM('menunggu', 'dibayar', 'dibatalkan', 'selesai') DEFAULT 'menunggu',
    status_pembayaran ENUM('menunggu', 'berhasil', 'gagal') DEFAULT 'menunggu',

    CONSTRAINT fk_pemesanan_user
        FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE detail_pemesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pemesanan INT NOT NULL,
    id_tiket INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    CONSTRAINT fk_detail_pemesanan
        FOREIGN KEY (id_pemesanan)
        REFERENCES pemesanan(id_pemesanan)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_detail_tiket
        FOREIGN KEY (id_tiket)
        REFERENCES tiket(id_tiket)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ulasan (
    id_ulasan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_wisata INT NOT NULL,
    rating INT NOT NULL,
    komentar TEXT,
    tanggal_ulasan DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_ulasan_user
        FOREIGN KEY (id_user)
        REFERENCES users(id_user)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_ulasan_wisata
        FOREIGN KEY (id_wisata)
        REFERENCES wisata(id_wisata)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE pengaturan_web (
    id_pengaturan INT AUTO_INCREMENT PRIMARY KEY,
    nama_brand VARCHAR(100) NOT NULL,
    tagline VARCHAR(150),
    email VARCHAR(100),
    no_telepon VARCHAR(30),
    alamat TEXT,
    jam_operasional VARCHAR(150),
    legal_operator VARCHAR(150),
    nomor_izin VARCHAR(100),
    hak_cipta VARCHAR(150),
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE hero_banner (
    id_banner INT AUTO_INCREMENT PRIMARY KEY,
    halaman ENUM('home', 'destinations', 'about', 'services') NOT NULL,
    badge_teks VARCHAR(100),
    judul_utama VARCHAR(200) NOT NULL,
    judul_sorot VARCHAR(100),
    subjudul TEXT,
    teks_tombol VARCHAR(50),
    link_tombol VARCHAR(255),
    gambar VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE menu_footer (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    tipe ENUM('quick_links', 'popular_destinations') NOT NULL,
    label VARCHAR(100) NOT NULL,
    url VARCHAR(255),
    urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE kategori_wisata (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    deskripsi TEXT,
    ikon VARCHAR(255),
    gambar VARCHAR(255),
    tampil_di_home BOOLEAN DEFAULT TRUE,
    urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE galeri_wisata (
    id_galeri INT AUTO_INCREMENT PRIMARY KEY,
    id_wisata INT NOT NULL,
    foto VARCHAR(255) NOT NULL,
    keterangan VARCHAR(150),
    urutan INT DEFAULT 0,

    CONSTRAINT fk_galeri_wisata
        FOREIGN KEY (id_wisata)
        REFERENCES wisata(id_wisata)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. Tabel Fasilitas Wisata ("What's Included With Your Ticket")
CREATE TABLE fasilitas_wisata (
    id_fasilitas INT AUTO_INCREMENT PRIMARY KEY,
    id_wisata INT NOT NULL,
    nama_fasilitas VARCHAR(100) NOT NULL,
    deskripsi TEXT,

    CONSTRAINT fk_fasilitas_wisata
        FOREIGN KEY (id_wisata)
        REFERENCES wisata(id_wisata)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE keunggulan_aplikasi (
    id_keunggulan INT AUTO_INCREMENT PRIMARY KEY,
    halaman ENUM('home', 'about') DEFAULT 'home',
    judul VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tentang_kami (
    id_about INT AUTO_INCREMENT PRIMARY KEY,
    subjudul VARCHAR(150),
    judul VARCHAR(200),
    deskripsi_1 TEXT,
    deskripsi_2 TEXT,
    visi TEXT,
    misi TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pengelola (
    id_pengelola INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    deskripsi_tugas TEXT,
    email VARCHAR(100),
    foto VARCHAR(255),
    urutan INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE metode_pembayaran (
    id_metode INT AUTO_INCREMENT PRIMARY KEY,
    nama_metode VARCHAR(100) NOT NULL,
    kategori ENUM('card', 'e_wallet', 'transfer') NOT NULL,
    nomor_tujuan VARCHAR(100),
    instruksi TEXT,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


ALTER TABLE wisata
ADD CONSTRAINT fk_wisata_kategori
    FOREIGN KEY (id_kategori)
    REFERENCES kategori_wisata(id_kategori)
    ON UPDATE CASCADE
    ON DELETE SET NULL;