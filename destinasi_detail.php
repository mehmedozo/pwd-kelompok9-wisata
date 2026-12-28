<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/data_wisata.php';

$id = (int) ($_GET['id'] ?? 1);
$wisata = null;
$daftarTiket = [];

if ($koneksi) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM wisata WHERE id_wisata = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $wisata = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);
    if ($wisata) {
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM tiket WHERE id_wisata = ? ORDER BY harga ASC");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($hasil)) $daftarTiket[] = $row;
        mysqli_stmt_close($stmt);
    }
    mysqli_close($koneksi);
}
if (!$wisata) {
    foreach (ambilDataBawaan() as $item) {
        if ((int) $item['id_wisata'] === $id) {
            $wisata = $item;
            $daftarTiket = $item['tiket'];
            break;
        }
    }
}
if (!$wisata) {
    $wisata = ambilDataBawaan()[0];
    $daftarTiket = $wisata['tiket'];
}
$foto = $wisata['foto'] ?: 'gambar/candi_singosari.jpeg';
$jamBuka = substr($wisata['jam_buka'] ?? '06:00:00', 0, 5);
$jamTutup = substr($wisata['jam_tutup'] ?? '18:00:00', 0, 5);
$hargaMulai = $daftarTiket ? min(array_column($daftarTiket, 'harga')) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($wisata['nama_wisata']) ?> | Wanderly</title>
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
</head>
<body class="halaman-detail">
  <nav class="navbar navbar-detail" aria-label="Navigasi utama">
    <ul class="menu">
      <li><a href="destinasi.php">Beranda</a></li>
      <li><a href="destinasi.php" class="aktif">Destinasi</a></li>
      <li><a href="service.php">Layanan</a></li>
      <li><a href="about_us.php">Tentang Kami</a></li>
    </ul>
    <a href="login.php" class="tombol-utama">Login</a>
  </nav>

  <section class="hero-detail-destinasi" style="background-image:url('<?= htmlspecialchars($foto) ?>')">
    <div class="kontainer">
      <a class="kembali-destinasi" href="destinasi.php">&larr; Semua destinasi</a>
      <span class="lencana-kartu lencana-hero"><?= htmlspecialchars($wisata['kategori']) ?></span>
      <h1 class="judul-detail"><?= htmlspecialchars($wisata['nama_wisata']) ?></h1>
      <p class="ringkasan-detail"><?= htmlspecialchars($wisata['deskripsi']) ?></p>
    </div>
  </section>

  <main class="bagian-detail-utama">
    <div class="kontainer grid-detail-destinasi">
      <div>
        <section class="kartu-putih kartu-informasi">
          <span class="eyebrow hijau-tua">INFORMASI WISATA</span>
          <h2 class="judul-kartu">Lokasi dan jam kunjung</h2>
          <div class="kotak-info-lokasi">
            <div class="kartu-lokasi-kecil">
              <div class="lingkaran-ikon-gelap" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M12 21s6-6.1 6-12A6 6 0 0 0 6 9c0 5.9 6 12 6 12Z"/><circle cx="12" cy="9" r="2"/></svg>
              </div>
              <div><strong>Lokasi</strong><p class="ket-tiket"><?= htmlspecialchars($wisata['lokasi'] ?? '-') ?></p></div>
            </div>
            <div class="kartu-lokasi-kecil">
              <div class="lingkaran-ikon-gelap" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/></svg>
              </div>
              <div><strong>Jam buka</strong><p class="ket-tiket"><?= htmlspecialchars($jamBuka) ?> - <?= htmlspecialchars($jamTutup) ?> WIB/WITA</p></div>
            </div>
          </div>
        </section>

        <section class="kartu-putih kartu-harga">
          <span class="eyebrow hijau-tua">RINCIAN HARGA</span>
          <h2 class="judul-kartu">Pilihan tiket</h2>
          <?php if ($daftarTiket): ?>
            <?php foreach ($daftarTiket as $tiket): ?>
              <div class="baris-harga-tiket">
                <div><div class="nama-tiket"><?= htmlspecialchars($tiket['nama_tiket']) ?></div><div class="ket-tiket">Kuota <?= (int) $tiket['kuota'] ?> tiket</div></div>
                <span class="harga-hijau">Rp<?= number_format((float) $tiket['harga'], 0, ',', '.') ?></span>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p class="ket-tiket">Belum ada tiket yang tersedia.</p>
          <?php endif; ?>
        </section>
      </div>

      <aside class="kotak-pesan-samping">
        <div class="kepala-pesan">
          <div><span class="eyebrow hijau-tua">RESERVASI CEPAT</span><h2 class="judul-kartu">Pesan kunjungan</h2></div>
        </div>
        <div class="reservasi-field">
          <label class="label-form" for="tanggal-kunjungan">Tanggal kunjungan</label>
          <input id="tanggal-kunjungan" type="date" class="kotak-pilihan" value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
        </div>
        <div class="reservasi-field">
          <label class="label-form" for="pilihan-tiket">Jenis tiket</label>
          <select id="pilihan-tiket" class="kotak-pilihan" data-ticket-select>
            <?php foreach ($daftarTiket as $tiket): ?>
              <option value="<?= (int) $tiket['id_tiket'] ?>" data-adult-price="<?= (float) $tiket['harga'] ?>" data-child-price="<?= (float) $tiket['harga'] * 0.7 ?>">
                <?= htmlspecialchars($tiket['nama_tiket']) ?> - Rp<?= number_format((float) $tiket['harga'], 0, ',', '.') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="grid-jumlah-pengunjung">
          <?php foreach ([['dewasa','Dewasa',1],['anak','Anak',0]] as [$key,$label,$value]): ?>
            <div class="kotak-pengunjung" data-jumlah data-min="<?= $value === 1 ? 1 : 0 ?>">
              <div><strong><?= $label ?></strong></div>
              <div class="kontrol-jumlah">
                <button type="button" class="tombol-bulat-kecil" data-jumlah-minus aria-label="Kurangi <?= $label ?>">-</button>
                <input type="number" min="<?= $value === 1 ? 1 : 0 ?>" value="<?= $value ?>" readonly data-jumlah-value <?= $key === 'dewasa' ? 'data-adult' : 'data-child' ?>>
                <button type="button" class="tombol-bulat-kecil" data-jumlah-plus aria-label="Tambah <?= $label ?>">+</button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="baris-total-tiket"><strong>Total</strong><span class="harga-hijau" data-ticket-total>Rp0</span></div>
        <a href="tampilan_service.php" class="tombol-penuh-hijau">Lanjut Pemesanan &rarr;</a>
      </aside>
    </div>
  </main>
  <footer class="footer"><div class="kontainer baris-footer"><p>Wanderly Travel &amp; Tours</p><p>Kelompok 9 Cilacap</p></div><div class="hak-cipta">&copy; <?= date('Y') ?> Wanderly</div></footer>
  <script src="js/script.js"></script>
</body>
</html>