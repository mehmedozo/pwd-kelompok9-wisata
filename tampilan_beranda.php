<?php
session_start();
require_once "koneksi.php";

// Ambil banner home
$q_banner = mysqli_query($koneksi, "SELECT * FROM hero_banner WHERE halaman = 'home' AND status = 'aktif' LIMIT 1");
$banner = mysqli_fetch_assoc($q_banner);

// Ambil 4 wisata populer
$q_wisata = mysqli_query($koneksi, "
    SELECT w.*, k.nama_kategori
    FROM wisata w
    LEFT JOIN kategori_wisata k ON w.id_kategori = k.id_kategori
    WHERE w.status = 'aktif' AND w.is_populer = TRUE
    ORDER BY w.urutan ASC
    LIMIT 4
");

// Ambil pengaturan web (footer)
$q_web = mysqli_query($koneksi, "SELECT * FROM pengaturan_web WHERE id_pengaturan = 1");
$web = mysqli_fetch_assoc($q_web);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Beranda Wisata</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<!-- NOTIF -->
<?php if (isset($_SESSION["notif"])) : ?>
    <div class="notif <?= $_SESSION["notif"]["tipe"]; ?>">
        <?= $_SESSION["notif"]["pesan"]; ?>
    </div>
    <?php unset($_SESSION["notif"]); ?>
<?php endif; ?>

<!-- HERO & NAVBAR -->
<header class="hero" style="background-image:url('<?= $banner['gambar'] ?? ''; ?>');">
    <div class="kontainer">

        <nav class="navbar">
            <ul class="menu">
                <li><a href="beranda.php" class="aktif">Beranda</a></li>
                <li><a href="destinasi.php">Destinasi</a></li>
                <li><a href="services.php">Layanan</a></li>
                <li><a href="about_us.php">Tentang Kami</a></li>
            </ul>

            <?php if (isset($_SESSION["user_id"])) : ?>
                <a href="logout.php" class="tombol-utama">Logout (<?= htmlspecialchars($_SESSION["nama"]); ?>)</a>
            <?php else : ?>
                <a href="login.php" class="tombol-utama">Login</a>
            <?php endif; ?>
        </nav>

        <div class="teks-hero">
            <span class="label-kecil"><?= $banner['badge_teks'] ?? ''; ?></span>
            <h1 class="judul-hero">
                <span class="miring-hijau"><?= $banner['judul_sorot'] ?? ''; ?></span>
                <?= $banner['judul_utama'] ?? ''; ?>
            </h1>
            <a href="<?= $banner['link_tombol'] ?? 'destinasi.php'; ?>" class="tombol-utama">
                <?= $banner['teks_tombol'] ?? 'Cari Destinasi Wisata'; ?>
            </a>
        </div>
    </div>
</header>

<!-- DESTINASI UNGGULAN -->
<section class="bagian-destinasi">
    <div class="kontainer">

        <div class="kepala-bagian">
            <span class="label-kecil">Destinasi Unggulan</span>
            <a href="destinasi.php" class="tombol-garis">Lihat Semua Destinasi</a>
        </div>

        <div class="baris-kartu">
            <?php while ($row = mysqli_fetch_assoc($q_wisata)) : ?>
                <div class="kartu-destinasi" style="background-image:url('<?= $row['foto']; ?>');">
                    <h3 class="nama-tempat"><?= htmlspecialchars($row['nama_wisata']); ?></h3>
                    <p class="ket-destinasi"><?= htmlspecialchars($row['nama_kategori'] ?? $row['kategori']); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="kontainer">
        <div class="baris-footer">
            <div>
                <h4 class="judul-kolom">Created By</h4>
                <ul class="daftar-footer">
                    <li>Politeknik Negeri Cilacap</li>
                    <li>Diploma 3 Teknik Informatika</li>
                    <li>Kelas TI 2B</li>
                </ul>
            </div>

            <div>
                <h4 class="judul-kolom">Kontak Kami</h4>
                <ul class="daftar-footer">
                    <li><?= htmlspecialchars($web['no_telepon'] ?? ''); ?></li>
                    <li><?= htmlspecialchars($web['email'] ?? ''); ?></li>
                    <li><?= htmlspecialchars($web['alamat'] ?? ''); ?></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="hak-cipta">
        <?= htmlspecialchars($web['hak_cipta'] ?? '© 2026 Kelompok 9 Cilacap'); ?>
    </div>
</footer>

</body>
</html>