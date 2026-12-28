<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/data_wisata.php';

$id = (int) ($_GET['id'] ?? 0);
$wisata = null;
$tiket = [];

if ($koneksi && $id > 0) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM wisata WHERE id_wisata = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $wisata = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if ($wisata) {
        $stmtT = mysqli_prepare($koneksi, "SELECT * FROM tiket WHERE id_wisata = ? ORDER BY id_tiket");
        mysqli_stmt_bind_param($stmtT, "i", $id);
        mysqli_stmt_execute($stmtT);
        $resT = mysqli_stmt_get_result($stmtT);
        while ($row = mysqli_fetch_assoc($resT)) {
            $tiket[] = $row;
        }
        mysqli_stmt_close($stmtT);
    }
    mysqli_close($koneksi);
} elseif ($id > 0) {
    foreach (ambilDataBawaan() as $item) {
        if ((int) $item['id_wisata'] === $id) {
            $wisata = $item;
            $tiket = $item['tiket'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $wisata ? htmlspecialchars($wisata['nama_wisata']) : 'Detail Destinasi' ?> | Wanderly</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>" />
</head>
<body class="halaman-form">
  <header class="kepala-form">
    <nav class="navbar" aria-label="Navigasi utama">
      <a href="tampilan.php" class="merek-link" aria-label="Wanderly, halaman beranda">
        <span class="merek-nama">Wanderly</span>
      </a>
      <ul class="menu">
        <li><a href="tampilan.php">Beranda</a></li>
        <li><a href="tampilan_destinations.php" class="aktif">Destinasi</a></li>
        <li><a href="tampilan_service.php">Layanan</a></li>
        <li><a href="tampilan.php#tentang">Tentang Kami</a></li>
      </ul>
      <div class="aksi-kepala">
        <a href="lihat_destinasi.php" class="tombol-kembali">&larr; Kembali</a>
        <a href="login.php" class="tombol-login">Login</a>
      </div>
    </nav>
  </header>

  <main class="wadah-detail">
    <?php if (!$wisata): ?>
      <div class="kartu-form kartu-detail">
        <h1 class="judul-kecil-utama">Destinasi tidak ditemukan</h1>
        <p class="teks-bantu">Data wisata dengan ID tersebut tidak tersedia.</p>
        <a href="lihat_destinasi.php" class="tombol-simpan">Kembali ke daftar</a>
      </div>
    <?php else: ?>
      <article class="kartu-detail-data">
        <?php if (!empty($wisata['foto'])): ?>
          <img src="<?= htmlspecialchars($wisata['foto']) ?>" alt="<?= htmlspecialchars($wisata['nama_wisata']) ?>" class="foto-detail" />
        <?php endif; ?>

        <div class="isi-detail">
          <div class="status-baris">
            <span class="kategori"><?= htmlspecialchars($wisata['kategori']) ?></span>
            <span class="status">Status: <?= htmlspecialchars($wisata['status'] ?? 'aktif') ?></span>
          </div>

          <div>
            <h1 class="judul-detail"><?= htmlspecialchars($wisata['nama_wisata']) ?></h1>
            <p class="lokasi-detail"><?= htmlspecialchars($wisata['lokasi'] ?? '-') ?></p>
          </div>

          <div class="grid-dua">
            <div class="kotak-info">
              <p class="label-info">JAM KUNJUNGAN</p>
              <p class="nilai-info"><?= htmlspecialchars(substr($wisata['jam_buka'] ?? '-', 0, 5)) ?> - <?= htmlspecialchars(substr($wisata['jam_tutup'] ?? '-', 0, 5)) ?></p>
            </div>
            <div class="kotak-info">
              <p class="label-info">FILE FOTO</p>
              <p class="nilai-info"><?= htmlspecialchars($wisata['foto'] ?? '-') ?></p>
            </div>
          </div>

          <div>
            <p class="label-info">DESKRIPSI</p>
            <p class="teks-deskripsi"><?= nl2br(htmlspecialchars($wisata['deskripsi'] ?? '-')) ?></p>
          </div>

          <div>
            <p class="label-info">DAFTAR TIKET</p>
            <?php if (count($tiket) === 0): ?>
              <p class="teks-bantu">Belum ada tiket yang tersedia.</p>
            <?php else: ?>
              <div class="tiket-list">
                <?php foreach ($tiket as $t): ?>
                  <div class="tiket-baris">
                    <div>
                      <strong class="tiket-nama"><?= htmlspecialchars($t['nama_tiket']) ?></strong>
                      <span class="tiket-kuota">Kuota: <?= (int) $t['kuota'] ?></span>
                    </div>
                    <strong class="tiket-harga">Rp <?= number_format((float) $t['harga'], 0, ',', '.') ?></strong>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="aksi-detail">
            <a href="edit_destinasi.php?id=<?= (int) $wisata['id_wisata'] ?>" class="tombol-simpan">Edit destinasi</a>
            <a href="hapus_destinasi.php?id=<?= (int) $wisata['id_wisata'] ?>" class="tombol-hapus-detail">Hapus destinasi</a>
            <a href="tampilan_destinations.php" class="tombol-batal">Lihat di halaman utama</a>
          </div>
        </div>
      </article>
    <?php endif; ?>
  </main>
</body>
</html>
