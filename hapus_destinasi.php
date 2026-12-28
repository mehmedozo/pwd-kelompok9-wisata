<?php
require_once __DIR__ . '/koneksi.php';

$id = (int) ($_GET['id'] ?? $_POST['id_wisata'] ?? 0);
$wisata = null;
$galat = '';

if ($koneksi && $id > 0) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmtTiket = mysqli_prepare($koneksi, "DELETE FROM tiket WHERE id_wisata = ?");
        mysqli_stmt_bind_param($stmtTiket, "i", $id);
        $okTiket = mysqli_stmt_execute($stmtTiket);
        mysqli_stmt_close($stmtTiket);

        if ($okTiket) {
            $stmtWisata = mysqli_prepare($koneksi, "DELETE FROM wisata WHERE id_wisata = ?");
            mysqli_stmt_bind_param($stmtWisata, "i", $id);
            if (mysqli_stmt_execute($stmtWisata)) {
                mysqli_stmt_close($stmtWisata);
                mysqli_close($koneksi);
                header('Location: lihat_destinations.php?pesan=' . urlencode('Destinasi berhasil dihapus.'));
                exit;
            }
            mysqli_stmt_close($stmtWisata);
        }
        $galat = 'Destinasi tidak dapat dihapus karena masih terkait dengan data pemesanan.';
    }

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM wisata WHERE id_wisata = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $wisata = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hapus Destinasi | Wanderly</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>" />
</head>
<body class="halaman-form">
  <header class="kepala-form">
    <div class="bar-form">
      <a href="lihat_destinations.php" class="merek-link">
        <div class="merek-teks">
          <span class="merek-nama">Wanderly</span>
          <span class="merek-tag">Hapus Destinasi</span>
        </div>
      </a>
      <a href="lihat_destinasi.php" class="tombol-alt">&larr; Kembali</a>
    </div>
  </header>

  <main class="wadah-hapus">
    <div class="kartu-form kartu-hapus">
      <?php if (!$wisata): ?>
        <h1 class="judul-form-kecil">Destinasi tidak ditemukan</h1>
        <p class="teks-bantu">Pastikan koneksi database aktif dan ID destinasi valid.</p>
        <a href="lihat_destinasi.php" class="tombol-simpan">Kembali ke daftar</a>
      <?php else: ?>
        <p class="label-hapus">KONFIRMASI PENGHAPUSAN</p>
        <h1 class="judul-form">Hapus destinasi ini?</h1>

        <?php if ($galat !== ''): ?>
          <div class="pesan-galat">
            <?= htmlspecialchars($galat) ?>
          </div>
        <?php endif; ?>

        <div class="ringkasan-hapus">
          <p class="nama-hapus"><?= htmlspecialchars($wisata['nama_wisata']) ?></p>
          <p class="info-hapus"><?= htmlspecialchars($wisata['kategori']) ?> &bull; <?= htmlspecialchars($wisata['lokasi'] ?? '-') ?></p>
        </div>

        <form method="POST" class="aksi-form">
          <input type="hidden" name="id_wisata" value="<?= (int) $wisata['id_wisata'] ?>" />
          <button type="submit" class="tombol-hapus-data">Ya, hapus destinasi</button>
          <a href="lihat_destinations.php" class="tombol-batal">Batal</a>
        </form>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
