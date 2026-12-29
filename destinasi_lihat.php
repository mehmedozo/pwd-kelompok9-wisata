<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/data_wisata.php';

$destinasi = [];
$pesan = trim($_GET['pesan'] ?? '');
if ($koneksi) {
    isiDataAwalJikaKosong($koneksi);
    $hasil = mysqli_query($koneksi, "SELECT * FROM wisata ORDER BY urutan ASC, nama_wisata ASC");
    if ($hasil) {
        while ($row = mysqli_fetch_assoc($hasil)) $destinasi[] = $row;
    }
    mysqli_close($koneksi);
}
if (!$destinasi) $destinasi = ambilDataBawaan();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Destinasi Wisata</title>
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">

  <style>
    /* ================= PANEL KELOLA DESTINASI ================= */
    .panel-kelola-destinasi {
      background-color: #072d35;
      border: 1px solid #1e4b54;
      border-radius: 12px;
      padding: 16px 20px;
      margin-bottom: 26px;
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

    /* ================= GAYA DASAR TOMBOL ADMIN ================= */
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

    /* ================= TOMBOL AKSI DI DALAM KARTU ================= */
    .tautan-kartu {
      color: inherit;
      text-decoration: none;
      display: block;
    }

    .aksi-kartu {
      display: flex;
      gap: 6px;
      margin-top: 10px;
    }

    .aksi-kartu .tombol-admin {
      font-size: 11px;
      padding: 5px 10px;
    }
  </style>
</head>
<body>

<!-- HERO & NAVBAR -->
<header class="hero">

    <nav class="navbar">
        <ul class="menu">
            <li><a href="beranda.php">Beranda</a></li>
            <li><a href="destinasi.php" class="aktif">Destinasi</a></li>
            <li><a href="service.php">Layanan</a></li>
            <li><a href="about_us.php">Tentang Kami</a></li>
        </ul>

        <a href="login.php" class="tombol-utama">Login</a>
    </nav>

    <div class="kontainer">
        <div class="teks-hero">
            <span class="label-kecil">JELAJAHI • TEMUKAN • ALAMI</span>
            <h1 class="judul-hero">
                <span class="miring-hijau">Destinasi Pilihan</span>
                di Indonesia
            </h1>
            <a href="destinasi.php" class="tombol-utama">Cari Destinasi Wisata</a>
        </div>
    </div>
</header>

<!-- FILTER -->
<main>
<section id="direktori" class="bagian-filter">
  <div class="kontainer">

    <div class="baris-filter">
      <div>
        <span class="label-kecil">Destinasi Wisata</span>
        <h2 class="judul-bagian">Temukan Destinasi Favoritmu</h2>
      </div>

      <div class="grup-pencarian">
        <input type="text" class="kotak-input" placeholder="Cari destinasi">
      </div>
    </div>

    <div class="daftar-kategori">
      <button class="tombol-kategori aktif">Semua</button>
      <button class="tombol-kategori">Pantai</button>
      <button class="tombol-kategori">Jelajah Alam</button>
      <button class="tombol-kategori">Budaya</button>
      <button class="tombol-kategori">Sejarah</button>
    </div>
  </div>
</section>

<!-- DAFTAR DESTINASI -->
<section class="bagian-daftar-destinasi">
  <div class="kontainer">

    <!-- ============ PANEL KELOLA DESTINASI ============ -->
    <div class="panel-kelola-destinasi">
      <div>
        <div class="judul-panel">KELOLA DESTINASI WISATA</div>
        <div class="keterangan-panel">Tambah destinasi baru, edit data, atau hapus destinasi dari daftar.</div>
      </div>
      <div class="grup-tombol-kelola">
        <a href="destinasi_tambah.php" class="tombol-admin tombol-tambah">+ Tambah Destinasi</a>
      </div>
    </div>

    <!-- ============ GRID KARTU DESTINASI ============ -->
    <div class="grid-destinasi">
      <?php if ($pesan !== ''): ?>
        <div class="notif sukses" style="grid-column:1/-1"><?= htmlspecialchars($pesan) ?></div>
      <?php endif; ?>
      <?php foreach ($destinasi as $item): ?>
        <div class="kartu-destinasi" style="background-image:url('<?= htmlspecialchars($item['foto'] ?: 'gambar/candi_singosari.jpeg') ?>')">
          <a href="destinasi_detail.php?id=<?= (int) $item['id_wisata'] ?>" class="tautan-kartu">
            <h3 class="nama-tempat"><?= htmlspecialchars($item['nama_wisata']) ?></h3>
            <p class="ket-destinasi"><?= htmlspecialchars($item['kategori']) ?> &bull; <?= htmlspecialchars($item['lokasi'] ?? '-') ?></p>
          </a>
          <div class="aksi-kartu">
            <a href="destinasi_edit.php?id=<?= (int) $item['id_wisata'] ?>" class="tombol-admin tombol-edit">Edit</a>
            <a href="destinasi_hapus.php?id=<?= (int) $item['id_wisata'] ?>" class="tombol-admin tombol-hapus">Hapus</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
</main>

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
                    <li>+628765843</li>
                    <li>kelompok9@gmail.com</li>
                    <li>Kelompok 9, Cilacap</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="hak-cipta">
        &copy; 2026 Kelompok 9 Cilacap
    </div>
</footer>

</body>
</html>