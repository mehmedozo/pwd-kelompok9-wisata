<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/data_wisata.php';

$destinasi = [];
if ($koneksi) {
    $query = "SELECT * FROM wisata WHERE status = 'aktif' ORDER BY urutan ASC, nama_wisata ASC";
    $hasil = mysqli_query($koneksi, $query);
    if ($hasil) {
        while ($row = mysqli_fetch_assoc($hasil)) {
            $destinasi[] = $row;
        }
    }
    mysqli_close($koneksi);
}
if (!$destinasi) {
    $destinasi = ambilDataBawaan();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Destinasi Wisata | Wanderly</title>
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body>
<header class="hero halaman-destinasi">
  <nav class="navbar">
    <ul class="menu">
      <li><a href="destinasi.php">Beranda</a></li>
      <li><a href="destinasi.php" class="aktif">Destinasi</a></li>
      <li><a href="service.php">Layanan</a></li>
      <li><a href="about_us.php">Tentang Kami</a></li>
    </ul>
    <a href="login.php" class="tombol-utama">Login</a>
  </nav>
  <div class="kontainer">
    <div class="teks-hero">
      <span class="label-kecil">JELAJAHI INDONESIA</span>
      <h1 class="judul-hero"><span class="miring-hijau">Destinasi pilihan</span> untuk perjalananmu</h1>
      <a href="#direktori" class="tombol-utama">Lihat Destinasi</a>
    </div>
  </div>
</header>

<main>
  <section id="direktori" class="bagian-filter">
    <div class="kontainer">
      <div class="baris-filter">
        <div>
          <span class="label-kecil hijau-tua">KATALOG WISATA</span>
          <h2 class="judul-bagian">Temukan tempat berikutnya</h2>
        </div>
        <div class="grup-pencarian">
          <label class="sr-only" for="pencarian-destinasi">Cari destinasi</label>
          <input id="pencarian-destinasi" type="search" class="kotak-input" placeholder="Cari nama atau lokasi" autocomplete="off">
        </div>
      </div>
      <div class="daftar-kategori" aria-label="Filter kategori">
        <?php
        $kategoriUnik = [];
        foreach ($destinasi as $item) {
            $kategoriUnik[$item['kategori']] = true;
        }
        ?>
        <button type="button" class="tombol-kategori aktif" data-filter="Semua">Semua</button>
        <?php foreach (array_keys($kategoriUnik) as $kategori): ?>
          <button type="button" class="tombol-kategori" data-filter="<?= htmlspecialchars($kategori) ?>">
            <?= htmlspecialchars($kategori) ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="bagian-daftar-destinasi">
    <div class="kontainer">
      <div class="grid-destinasi" id="grid-destinasi">
        <?php foreach ($destinasi as $item): ?>
          <?php
          $foto = $item['foto'] ?: 'gambar/candi_singosari.jpeg';
          $nama = $item['nama_wisata'];
          $kategori = $item['kategori'];
          ?>
          <article class="kartu-destinasi kartu-destinasi-dinamis"
                   data-nama="<?= htmlspecialchars(strtolower($nama)) ?>"
                   data-lokasi="<?= htmlspecialchars(strtolower($item['lokasi'] ?? '')) ?>"
                   data-kategori="<?= htmlspecialchars($kategori) ?>"
                   style="background-image: url('<?= htmlspecialchars($foto) ?>')">
            <a href="destinasi_detail.php?id=<?= (int) $item['id_wisata'] ?>" class="tautan-kartu">
              <span class="lencana-kartu"><?= htmlspecialchars($kategori) ?></span>
              <h3 class="nama-tempat"><?= htmlspecialchars($nama) ?></h3>
              <p class="ket-destinasi"><?= htmlspecialchars($item['lokasi'] ?? 'Indonesia') ?></p>
              <span class="tautan-kartu-panah">Lihat detail &rarr;</span>
            </a>
          </article>
        <?php endforeach; ?>
        <p class="pesan-kosong" id="pesan-kosong" hidden>Tidak ada destinasi yang cocok dengan pencarian.</p>
      </div>
    </div>
  </section>
</main>

<footer class="footer">
  <div class="kontainer">
    <div class="baris-footer">
      <div><h4 class="judul-kolom">Wanderly</h4><p>Kelompok 9, Politeknik Negeri Cilacap.</p></div>
      <div><h4 class="judul-kolom">Kontak</h4><p>kelompok9@gmail.com<br>+62 876 5843</p></div>
    </div>
  </div>
  <div class="hak-cipta">&copy; <?= date('Y') ?> Kelompok 9 Cilacap</div>
</footer>
<script src="js/script.js"></script>
</body>
</html>