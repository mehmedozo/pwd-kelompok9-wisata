<?php 

require_once "koneksi.php";

/* ===== AMBIL DATA HEADER */
$sql_header = "SELECT * FROM header WHERE id_header = ?";
$stmt_header = mysqli_prepare($koneksi, $sql_header);
$id_header = 1;

mysqli_stmt_bind_param($stmt_header, "i", $id_header);
mysqli_stmt_execute($stmt_header);

$result_header = mysqli_stmt_get_result($stmt_header);
$data_header = mysqli_fetch_assoc($result_header);


/* ===== AMBIL DATA FOOTER */
$sql_footer = "SELECT * FROM footer WHERE id_footer = ?";
$stmt_footer = mysqli_prepare($koneksi, $sql_footer);
$id_footer = 1;

mysqli_stmt_bind_param($stmt_footer, "i", $id_footer);
mysqli_stmt_execute($stmt_footer);

$result_footer = mysqli_stmt_get_result($stmt_footer);
$data_footer = mysqli_fetch_assoc($result_footer);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Wisata</title>
    <link rel="stylesheet" href="CSS/style.css">

    <!-- CSS tambahan khusus tombol admin & panel kelola destinasi unggulan -->
    <style>
        /* ================= GRUP TOMBOL UMUM ================= */
        .grup-tombol-header {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .grup-tombol-footer {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        /* ================= TOMBOL ADMIN DASAR ================= */
        .tombol-admin {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 20px;
            border: 1px solid #ffffff;
            background-color: transparent;
            color: #ffffff;
            cursor: pointer;
            text-align: center;
        }

        .tombol-admin:hover {
            background-color: #ffffff;
            color: #05242b;
        }

        /* Varian warna tombol */
        .tombol-tambah {
            background-color: #a3e678;
            color: #05242b;
            border-color: #a3e678;
        }
        .tombol-tambah:hover {
            background-color: #92d966;
            color: #05242b;
        }

        .tombol-edit {
            background-color: #f5c542;
            color: #05242b;
            border-color: #f5c542;
        }
        .tombol-edit:hover {
            background-color: #e0b22f;
            color: #05242b;
        }

        .tombol-hapus {
            background-color: #e05a5a;
            color: #ffffff;
            border-color: #e05a5a;
        }
        .tombol-hapus:hover {
            background-color: #c64646;
            color: #ffffff;
        }

        /* ================= PANEL KELOLA DESTINASI UNGGULAN ================= */
        .panel-kelola-unggulan {
            background-color: #072d35;
            border: 1px solid #1e4b54;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .judul-panel {
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .keterangan-panel {
            color: #a8bdbd;
            font-size: 11.5px;
            margin-top: 2px;
        }

        .grup-tombol-kelola {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* ================= TOMBOL AKSI DI KARTU DESTINASI ================= */
        .aksi-kartu {
            display: flex;
            gap: 6px;
            margin-top: 10px;
        }

        .aksi-kartu .tombol-admin {
            font-size: 11px;
            padding: 5px 10px;
        }

        .tautan-kartu {
            color: inherit;
            text-decoration: none;
            display: block;
        }
    </style>
</head>
<body>

<!-- ================= HERO & NAVBAR ================= -->
<header class="hero" style="background-image: url('gambar/<?= htmlspecialchars($data_header["foto"]); ?>'); background-size: cover; background-position: center; ">

    <nav class="navbar">
        <ul class="menu">
            <li><a href="beranda_lihat.php" class="aktif">Beranda</a></li>
            <li><a href="destinasi_lihat.php">Destinasi</a></li>
            <li><a href="service_lihat.php">Layanan</a></li>
            <li><a href="kami_lihat.php">Tentang Kami</a></li>
        </ul>

        <div class="grup-tombol-header">
            <a href="login.php" class="tombol-utama">Logout</a>
            
        </div>
    </nav>

    <div class="kontainer">
        <div class="teks-hero">
            <span class="label-kecil"><?= htmlspecialchars($data_header["label_kecil"]); ?></span>
            <h1 class="judul-hero">
                <span class="miring-hijau"><?= htmlspecialchars($data_header["judul_sorot"]); ?></span>
                <?= htmlspecialchars($data_header["judul_utama"]); ?>
            </h1>
            <a href="destinasi_lihat.php" class="tombol-utama">Cari Destinasi Wisata</a>
        </div>
    </div>
</header>

<!-- ================= DESTINASI UNGGULAN ================= -->
<main class="bagian-destinasi">
    <div class="kontainer">

        <div class="kepala-bagian">
            <span class="label-kecil">Destinasi Unggulan</span>
            <a href="destinasi.php" class="tombol-garis">Lihat Semua Destinasi</a>
        </div>

        <!-- ============ PANEL KELOLA DESTINASI UNGGULAN ============ -->
        <div class="panel-kelola-unggulan">
            <div>
                <div class="judul-panel">KELOLA DESTINASI UNGGULAN</div>
                <div class="keterangan-panel">Tambah, ganti, atau hapus destinasi unggulan yang tampil di beranda.</div>
            </div>
            
        </div>

        <!-- ============ DAFTAR KARTU DESTINASI UNGGULAN ============ -->
        <div class="baris-kartu">

            <!-- Bali -->
            <div class="kartu-destinasi latar-bali">
                <a href="destinasi_detail.php" class="tautan-kartu">
                    <h3 class="nama-tempat">Bali, Indonesia</h3>
                    <p class="ket-destinasi">Budaya, Pantai, Jelajah Alam</p>
                </a>
                
            </div>

            <!-- Labuan Bajo -->
            <div class="kartu-destinasi latar-bajo">
                <a href="destinasi_detail.php" class="tautan-kartu">
                    <h3 class="nama-tempat">Labuan Bajo, Indonesia</h3>
                    <p class="ket-destinasi">Jelajah Alam, Legenda</p>
                </a>
                
            </div>

            <!-- Borobudur -->
            <div class="kartu-destinasi latar-borobudur">
                <a href="destinasi_detail.php" class="tautan-kartu">
                    <h3 class="nama-tempat">Borobudur, Indonesia</h3>
                    <p class="ket-destinasi">Budaya, Sejarah</p>
                </a>
                
            </div>

            <!-- Lawang Sewu -->
            <div class="kartu-destinasi latar-sewu">
                <a href="destinasi_detail.php" class="tautan-kartu">
                    <h3 class="nama-tempat">Lawang Sewu, Indonesia</h3>
                    <p class="ket-destinasi">Budaya, Sejarah</p>
                </a>
                
            </div>

        </div>
    </div>
</main>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="kontainer">
        <div class="baris-footer">
            <div>
                <h4 class="judul-kolom">Created By</h4>
                <ul class="daftar-footer">
                    <li><?= htmlspecialchars($data_footer["kampus"]); ?></li>
                    <li><?= htmlspecialchars($data_footer["prodi"]); ?></li>
                    <li><?= htmlspecialchars($data_footer["kelas"]); ?></li>
                </ul>
            </div>

            <div>
                <h4 class="judul-kolom">Kontak Kami</h4>
                <ul class="daftar-footer">
                    <li><?= htmlspecialchars($data_footer["no_telepon"]); ?></li>
                    <li><?= htmlspecialchars($data_footer["email"]); ?></li>
                    <li><?= htmlspecialchars($data_footer["kelompok_tempat"]); ?></li>
                </ul>
            </div>

            <!-- Tombol admin di footer -->
            <div>
                <h4 class="judul-kolom">Kelola Footer</h4>
                
            </div>
        </div>
    </div>
    <div class="hak-cipta">
        &copy; 2026 <?= htmlspecialchars($data_footer["kelompok_tempat"]); ?>
    </div>
</footer>

<script src="js/script.js"></script>

</body>
</html>