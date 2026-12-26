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
<body class="bg-sage text-ink font-sans">
  <header class="sticky top-0 z-50 bg-forest border-b border-white-10 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
      <a href="lihat_destinations.php" class="flex gap-3 shrink-0">
        <div class="leading-none">
          <span class="block font-serif text-xl font-semibold text-white">Wanderly</span>
          <span class="block text-[9px] font-semibold tracking-[0.22em] text-lime uppercase mt-1">Detail Destinasi</span>
        </div>
      </a>
      <a href="lihat_destinations.php" class="tombol-alt">&larr; Kembali ke Daftar</a>
    </div>
  </header>

  <main class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
    <?php if (!$wisata): ?>
      <div class="bg-white border border-subtle rounded-xl p-8 text-center">
        <h1 class="font-serif text-2xl font-semibold text-ink mb-2">Destinasi tidak ditemukan</h1>
        <p class="text-sm text-muted mb-6">Data wisata dengan ID tersebut tidak tersedia.</p>
        <a href="lihat_destinations.php" class="tombol-utama">Kembali ke Daftar</a>
      </div>
    <?php else: ?>
      <article class="bg-white border border-subtle rounded-xl overflow-hidden shadow-sm">
        <?php if (!empty($wisata['foto'])): ?>
          <img src="<?= htmlspecialchars($wisata['foto']) ?>" alt="<?= htmlspecialchars($wisata['nama_wisata']) ?>" class="w-full h-52 object-cover" />
        <?php endif; ?>

        <div class="p-6 sm:p-8 space-y-6">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="px-3 py-1 rounded-full bg-forest text-lime text-xs font-semibold"><?= htmlspecialchars($wisata['kategori']) ?></span>
            <span class="px-3 py-1 rounded-full bg-sage text-ink text-xs font-semibold">Status: <?= htmlspecialchars($wisata['status'] ?? 'aktif') ?></span>
          </div>

          <div>
            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-ink mb-2"><?= htmlspecialchars($wisata['nama_wisata']) ?></h1>
            <p class="text-sm text-muted"><?= htmlspecialchars($wisata['lokasi'] ?? '-') ?></p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-4 rounded-lg bg-sage-light border border-subtle">
              <p class="text-xs font-semibold text-green-700 uppercase mb-1">JAM BUKA</p>
              <p class="text-sm font-semibold text-ink"><?= htmlspecialchars(substr($wisata['jam_buka'] ?? '-', 0, 5)) ?> - <?= htmlspecialchars(substr($wisata['jam_tutup'] ?? '-', 0, 5)) ?></p>
            </div>
            <div class="p-4 rounded-lg bg-sage-light border border-subtle">
              <p class="text-xs font-semibold text-green-700 uppercase mb-1">FILE FOTO</p>
              <p class="text-sm text-ink"><?= htmlspecialchars($wisata['foto'] ?? '-') ?></p>
            </div>
          </div>

          <div>
            <p class="text-xs font-semibold text-green-700 uppercase mb-2">DESKRIPSI</p>
            <p class="text-sm text-ink leading-relaxed"><?= nl2br(htmlspecialchars($wisata['deskripsi'] ?? '-')) ?></p>
          </div>

          <div>
            <p class="text-xs font-semibold text-green-700 uppercase mb-3">DAFTAR TIKET</p>
            <?php if (count($tiket) === 0): ?>
              <p class="text-sm text-muted">Belum ada tiket terdaftar.</p>
            <?php else: ?>
              <div class="space-y-3">
                <?php foreach ($tiket as $t): ?>
                  <div class="flex items-center justify-between p-4 rounded-lg border border-subtle bg-sage-light">
                    <div>
                      <strong class="block text-sm text-ink"><?= htmlspecialchars($t['nama_tiket']) ?></strong>
                      <span class="text-xs text-muted">Kuota: <?= (int) $t['kuota'] ?></span>
                    </div>
                    <strong class="font-serif text-lg text-forest">Rp <?= number_format((float) $t['harga'], 0, ',', '.') ?></strong>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-subtle">
            <a href="edit_destinasi.php?id=<?= (int) $wisata['id_wisata'] ?>" class="tombol-utama">Edit Destinasi</a>
            <a href="hapus_destinations.php?id=<?= (int) $wisata['id_wisata'] ?>" class="px-5 py-2.5 rounded-full border border-subtle text-sm font-semibold text-red-500">Hapus Destinasi</a>
            <a href="tampilan_destinations.php" class="px-5 py-2.5 rounded-full border border-subtle text-sm font-semibold text-ink">Lihat di Halaman Utama</a>
          </div>
        </div>
      </article>
    <?php endif; ?>
  </main>
</body>
</html>
