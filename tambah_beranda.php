<?php
session_start();
require_once "koneksi.php";

// Cek admin
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

// Ambil banner beranda (jika ada)
$q_banner = mysqli_query($koneksi, "SELECT * FROM hero_banner WHERE halaman = 'home' ORDER BY id_banner DESC LIMIT 1");
$banner = mysqli_fetch_assoc($q_banner);

// Ambil semua wisata (untuk toggle populer)
$q_wisata = mysqli_query($koneksi, "SELECT id_wisata, nama_wisata, foto, is_populer, urutan FROM wisata ORDER BY urutan ASC, id_wisata ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Konten Beranda</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<header class="hero" style="min-height:auto;padding:24px 0;">
    <div class="kontainer">
        <nav class="navbar">
            <ul class="menu">
                <li><a href="beranda.php">Beranda</a></li>
                <li><a href="destinasi.php">Destinasi</a></li>
                <li><a href="services.php">Layanan</a></li>
                <li><a href="about_us.php">Tentang Kami</a></li>
                <li><a href="tambah_beranda.php" class="aktif">Kelola Beranda</a></li>
            </ul>
            <a href="logout.php" class="tombol-utama">Logout</a>
        </nav>
    </div>
</header>

<!-- NOTIFIKASI -->
<?php if (isset($_SESSION["notif"])) : ?>
    <div class="kontainer" style="margin-top:20px;">
        <div class="notif <?php echo $_SESSION["notif"]["tipe"]; ?>">
            <?php echo $_SESSION["notif"]["pesan"]; ?>
        </div>
    </div>
    <?php unset($_SESSION["notif"]); ?>
<?php endif; ?>

<!-- ==============================
     BAGIAN 1: BANNER UTAMA
     ============================== -->
<section class="bagian-destinasi">
    <div class="kontainer">
        <div class="kepala-bagian">
            <span class="label-kecil">Kelola Banner Utama Beranda</span>
        </div>

        <form action="proses_tambah_beranda.php" method="post" enctype="multipart/form-data" 
              style="background:#fff;padding:24px;border-radius:16px;max-width:720px;">

            <input type="hidden" name="aksi" value="banner">
            <input type="hidden" name="id_banner" value="<?php echo $banner['id_banner'] ?? ''; ?>">

            <div class="kelompok-input">
                <label class="label">Badge Teks</label>
                <input type="text" name="badge_teks" class="kotak-input"
                       value="<?php echo htmlspecialchars($banner['badge_teks'] ?? ''); ?>"
                       placeholder="JELAJAHI • TEMUKAN • PENGALAMAN">
            </div>

            <div class="kelompok-input">
                <label class="label">Judul Sorot (kata hijau miring)</label>
                <input type="text" name="judul_sorot" class="kotak-input"
                       value="<?php echo htmlspecialchars($banner['judul_sorot'] ?? ''); ?>"
                       placeholder="Petualanganmu">
            </div>

            <div class="kelompok-input">
                <label class="label">Judul Utama</label>
                <input type="text" name="judul_utama" class="kotak-input"
                       value="<?php echo htmlspecialchars($banner['judul_utama'] ?? ''); ?>"
                       placeholder="Siap Menanti" required>
            </div>

            <div class="kelompok-input">
                <label class="label">Subjudul</label>
                <textarea name="subjudul" class="kotak-input" rows="3"
                          placeholder="Teks penjelasan singkat di bawah judul"><?php echo htmlspecialchars($banner['subjudul'] ?? ''); ?></textarea>
            </div>

            <div class="kelompok-input">
                <label class="label">Teks Tombol</label>
                <input type="text" name="teks_tombol" class="kotak-input"
                       value="<?php echo htmlspecialchars($banner['teks_tombol'] ?? ''); ?>"
                       placeholder="Cari Destinasi Wisata">
            </div>

            <div class="kelompok-input">
                <label class="label">Link Tombol</label>
                <input type="text" name="link_tombol" class="kotak-input"
                       value="<?php echo htmlspecialchars($banner['link_tombol'] ?? ''); ?>"
                       placeholder="destinasi.php">
            </div>

            <div class="kelompok-input">
                <label class="label">Gambar Banner (opsional jika tidak ganti)</label>
                <?php if (!empty($banner["gambar"])) : ?>
                    <img src="<?php echo htmlspecialchars($banner["gambar"]); ?>" 
                         style="max-width:280px;border-radius:8px;margin-bottom:8px;">
                <?php endif; ?>
                <input type="file" name="gambar" class="kotak-input" accept="image/*">
            </div>

            <button type="submit" class="tombol-utama" style="border:none;cursor:pointer;">
                <?php echo $banner ? "Simpan Perubahan Banner" : "Tambah Banner"; ?>
            </button>
        </form>
    </div>
</section>

<!-- ==============================
     BAGIAN 2: WISATA POPULER
     ============================== -->
<section class="bagian-destinasi" style="background:#f5f5ee;">
    <div class="kontainer">
        <div class="kepala-bagian">
            <span class="label-kecil">Kelola Destinasi Unggulan (Tampil di Beranda)</span>
        </div>

        <form action="proses_tambah_beranda.php" method="post">
            <input type="hidden" name="aksi" value="populer">

            <div class="baris-kartu" style="flex-wrap:wrap;gap:16px;">
                <?php while ($w = mysqli_fetch_assoc($q_wisata)) : ?>
                    <div class="kartu-destinasi" 
                         style="background-image:url('<?php echo htmlspecialchars($w['foto']); ?>');
                                flex:1 1 240px;min-height:220px;">
                        <label style="display:flex;align-items:center;gap:8px;color:#fff;
                                      background:rgba(0,0,0,0.45);padding:8px 10px;border-radius:8px;">
                            <input type="checkbox" name="populer[]" 
                                   value="<?php echo $w['id_wisata']; ?>"
                                   <?php echo $w['is_populer'] ? "checked" : ""; ?>>
                            <span><?php echo htmlspecialchars($w['nama_wisata']); ?></span>
                        </label>
                    </div>
                <?php endwhile; ?>
            </div>

            <p style="font-size:13px;color:#555;margin:12px 0;">
                Centang destinasi yang ingin tampil di beranda.
            </p>

            <button type="submit" class="tombol-utama" style="border:none;cursor:pointer;margin-top:12px;">
                Simpan Destinasi Unggulan
            </button>
        </form>
    </div>
</section>

<footer class="footer">
    <div class="hak-cipta">
        &copy; 2026 Kelompok 9 Cilacap
    </div>
</footer>

</body>
</html>