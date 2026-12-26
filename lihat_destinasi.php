<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/data_wisata.php';

$mintaJson = (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false)
    || (($_GET['format'] ?? '') === 'json');

if ($mintaJson) {
    header('Content-Type: application/json; charset=utf-8');

    if (!$koneksi) {
        echo json_encode(['wisata' => ambilDataBawaan()]);
        exit;
    }

    try {
        isiDataAwalJikaKosong($koneksi);

        $result = $koneksi->query(
            "SELECT w.id_wisata, w.nama_wisata, w.kategori, w.lokasi,
                    w.deskripsi, w.jam_buka, w.jam_tutup, w.foto,
                    t.id_tiket, t.nama_tiket, t.harga, t.kuota
             FROM wisata w
             LEFT JOIN tiket t ON t.id_wisata = w.id_wisata
             WHERE w.status = 'aktif'
             ORDER BY w.id_wisata, t.id_tiket"
        );

        if (!$result) {
            $koneksi->close();
            echo json_encode(['wisata' => ambilDataBawaan()]);
            exit;
        }

        $wisata = [];
        while ($row = $result->fetch_assoc()) {
            $idWisata = (int) $row['id_wisata'];
            if (!isset($wisata[$idWisata])) {
                $wisata[$idWisata] = [
                    'id_wisata' => $idWisata,
                    'nama_wisata' => $row['nama_wisata'],
                    'kategori' => $row['kategori'],
                    'lokasi' => $row['lokasi'],
                    'deskripsi' => $row['deskripsi'],
                    'jam_buka' => $row['jam_buka'],
                    'jam_tutup' => $row['jam_tutup'],
                    'foto' => $row['foto'],
                    'tiket' => [],
                ];
            }

            if ($row['id_tiket'] !== null) {
                $wisata[$idWisata]['tiket'][] = [
                    'id_tiket' => (int) $row['id_tiket'],
                    'nama_tiket' => $row['nama_tiket'],
                    'harga' => $row['harga'],
                    'kuota' => (int) $row['kuota'],
                ];
            }
        }

        $result->free();
        $koneksi->close();
        echo json_encode(['wisata' => array_values($wisata)]);
    } catch (Throwable $error) {
        if ($koneksi instanceof mysqli) {
            $koneksi->close();
        }
        echo json_encode(['wisata' => ambilDataBawaan()]);
    }
    exit;
}

$daftar = [];
$pakaiDb = false;

if ($koneksi) {
    isiDataAwalJikaKosong($koneksi);
    $res = mysqli_query($koneksi, "SELECT * FROM wisata ORDER BY id_wisata DESC");
    if ($res) {
        $pakaiDb = true;
        while ($row = mysqli_fetch_assoc($res)) {
            $daftar[] = $row;
        }
        mysqli_free_result($res);
    }
    mysqli_close($koneksi);
} else {
    $daftar = ambilDataBawaan();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Daftar Destinasi Wisata | Wanderly</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>" />
</head>
<body class="bg-sage text-ink font-sans">
  <header class="sticky top-0 z-50 bg-forest border-b border-white-10 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
      <a href="tampilan_destinations.php" class="flex gap-3 shrink-0">
        <div class="leading-none">
          <span class="block font-serif text-xl font-semibold text-white">Wanderly</span>
          <span class="block text-[9px] font-semibold tracking-[0.22em] text-lime uppercase mt-1">Kelola Wisata</span>
        </div>
      </a>
      <div class="flex items-center gap-3">
        <a href="tampilan_destinations.php" class="tombol-alt">Kembali ke Beranda</a>
        <a href="tambah_destinasi.php" class="tombol-utama">+ Tambah Destinasi</a>
      </div>
    </div>
  </header>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
      <div>
        <p class="text-xs font-semibold tracking-[0.2em] text-green-700 uppercase mb-1">MANAJEMEN DESTINASI</p>
        <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-ink">Daftar Semua Destinasi</h1>
      </div>
      <p class="text-sm text-muted">Total: <strong><?= count($daftar) ?></strong> destinasi <?= $pakaiDb ? '(Database MySQL)' : '(Mode Bawaan)' ?></p>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
      <div class="mb-6 p-4 rounded-xl bg-white border border-forest text-sm font-semibold text-forest">
        <?= htmlspecialchars($_GET['pesan']) ?>
      </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($daftar as $w): ?>
        <article class="bg-white border border-subtle rounded-xl overflow-hidden shadow-sm flex flex-col justify-between">
          <div>
            <?php if (!empty($w['foto'])): ?>
              <img src="<?= htmlspecialchars($w['foto']) ?>" alt="<?= htmlspecialchars($w['nama_wisata']) ?>" class="w-full h-52 object-cover" />
            <?php endif; ?>
            <div class="p-5">
              <div class="flex items-center justify-between gap-2 mb-2">
                <span class="text-xs font-semibold text-green-700 uppercase"><?= htmlspecialchars($w['kategori']) ?></span>
                <span class="text-xs px-3 py-1 rounded-full bg-sage text-ink font-semibold"><?= htmlspecialchars($w['status'] ?? 'aktif') ?></span>
              </div>
              <h2 class="font-serif text-xl font-semibold text-ink mb-1"><?= htmlspecialchars($w['nama_wisata']) ?></h2>
              <p class="text-xs text-muted mb-3"><?= htmlspecialchars($w['lokasi'] ?? '-') ?></p>
              <p class="text-sm text-ink leading-relaxed"><?= htmlspecialchars(mb_strimwidth($w['deskripsi'] ?? '', 0, 120, '...')) ?></p>
            </div>
          </div>
          <div class="p-5 pt-0 flex items-center gap-2 border-t border-subtle py-4">
            <a href="detail_destinasi.php?id=<?= (int) $w['id_wisata'] ?>" class="px-4 py-2 rounded-full bg-forest text-lime text-xs font-semibold">Detail</a>
            <a href="edit_destinasi.php?id=<?= (int) $w['id_wisata'] ?>" class="px-4 py-2 rounded-full border border-subtle text-ink text-xs font-semibold">Edit</a>
            <a href="hapus_destinasi.php?id=<?= (int) $w['id_wisata'] ?>" class="px-4 py-2 rounded-full border border-subtle text-red-500 text-xs font-semibold">Hapus</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>
