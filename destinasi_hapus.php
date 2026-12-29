<?php
require_once __DIR__ . '/koneksi.php';

$id = (int) ($_GET['id'] ?? $_POST['id_wisata'] ?? 0);
$wisata = null;
$galat = '';

if ($koneksi && $id > 0) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT 1 FROM detail_pemesanan dp
             INNER JOIN tiket t ON t.id_tiket = dp.id_tiket
             WHERE t.id_wisata = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($cek, "i", $id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);
        $terpakai = mysqli_stmt_num_rows($cek) > 0;
        mysqli_stmt_close($cek);

        if ($terpakai) {
            $galat = 'Destinasi tidak dapat dihapus karena masih memiliki riwayat pemesanan.';
        } else {
            mysqli_begin_transaction($koneksi);
            $stmtTiket = mysqli_prepare($koneksi, "DELETE FROM tiket WHERE id_wisata = ?");
            mysqli_stmt_bind_param($stmtTiket, "i", $id);
            $okTiket = mysqli_stmt_execute($stmtTiket);
            mysqli_stmt_close($stmtTiket);

            $okWisata = false;
            if ($okTiket) {
                $stmtWisata = mysqli_prepare($koneksi, "DELETE FROM wisata WHERE id_wisata = ?");
                mysqli_stmt_bind_param($stmtWisata, "i", $id);
                $okWisata = mysqli_stmt_execute($stmtWisata);
                mysqli_stmt_close($stmtWisata);
            }

            if ($okWisata) {
                mysqli_commit($koneksi);
                mysqli_close($koneksi);
                header('Location: destinasi_lihat.php?pesan=' . urlencode('Destinasi berhasil dihapus.'));
                exit;
            }

            mysqli_rollback($koneksi);
            $galat = 'Gagal menghapus destinasi.';
        }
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
<body class="bg-sage text-ink font-sans">
  <nav class="navbar" aria-label="Navigasi utama">
    <ul class="menu">
      <li><a href="destinasi.php">Beranda</a></li>
      <li><a href="destinasi.php" class="aktif">Destinasi</a></li>
      <li><a href="service.php">Layanan</a></li>
      <li><a href="about_us.php">Tentang Kami</a></li>
    </ul>
    <a href="login.php" class="tombol-utama">Login</a>
  </nav>

  <main class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
    <div class="bg-white border border-subtle rounded-xl p-6 sm:p-8 shadow-sm">
      <?php if (!$wisata): ?>
        <h1 class="font-serif text-2xl font-semibold text-ink mb-2">Destinasi tidak ditemukan</h1>
        <p class="text-sm text-muted mb-6">Pastikan koneksi database aktif dan ID destinasi valid.</p>
        <a href="destinasi_lihat.php" class="tombol-utama">Kembali ke Daftar</a>
      <?php else: ?>
        <p class="text-xs font-semibold tracking-[0.2em] text-red-500 uppercase mb-1">KONFIRMASI HAPUS</p>
        <h1 class="font-serif text-3xl font-semibold text-ink mb-4">Hapus Destinasi Ini?</h1>

        <?php if ($galat !== ''): ?>
          <div class="mb-4 p-4 rounded-lg bg-sage border border-subtle text-sm font-semibold text-red-500">
            <?= htmlspecialchars($galat) ?>
          </div>
        <?php endif; ?>

        <div class="p-4 rounded-lg bg-sage-light border border-subtle mb-6 space-y-1">
          <p class="text-sm font-semibold text-ink"><?= htmlspecialchars($wisata['nama_wisata']) ?></p>
          <p class="text-xs text-muted"><?= htmlspecialchars($wisata['kategori']) ?> &bull; <?= htmlspecialchars($wisata['lokasi'] ?? '-') ?></p>
        </div>

        <form method="POST" class="flex items-center gap-3">
          <input type="hidden" name="id_wisata" value="<?= (int) $wisata['id_wisata'] ?>" />
          <button type="submit" class="px-6 py-3 rounded-full bg-forest text-lime text-sm font-semibold">Ya, Hapus Destinasi</button>
          <a href="destinasi_lihat.php" class="px-6 py-3 rounded-full border border-subtle text-sm font-semibold text-ink">Batal</a>
        </form>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
