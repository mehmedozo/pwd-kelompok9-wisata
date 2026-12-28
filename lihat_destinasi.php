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
<body class="halaman-admin">
  <header class="kepala-admin">
    <nav class="navbar" aria-label="Navigasi utama">
      <a href="tampilan.php" class="merek-admin" aria-label="Wanderly, halaman beranda">
        <span class="merek-nama-admin">Wanderly</span>
      </a>
      <ul class="menu">
        <li><a href="tampilan.php">Beranda</a></li>
        <li><a href="tampilan_destinations.php" class="aktif">Destinasi</a></li>
        <li><a href="tampilan_service.php">Layanan</a></li>
        <li><a href="#tentang">Tentang Kami</a></li>
      </ul>
      <div class="aksi-kepala">
        <a href="tambah_destinasi.php" class="tombol-lime">+ Tambah</a>
        <a href="login.php" class="tombol-login">Login</a>
      </div>
    </nav>
  </header>

  <main class="wadah-admin">
    <div class="judul-halaman">
      <div>
        <p class="label-halaman">MANAJEMEN DESTINASI</p>
        <h1 class="judul-besar">Daftar Semua Destinasi</h1>
      </div>
      <p class="jumlah-data">Total: <strong><?= count($daftar) ?></strong> destinasi <?= $pakaiDb ? '(Database MySQL)' : '(Mode Bawaan)' ?></p>
    </div>

    <?php if (isset($_GET['pesan'])): ?>
      <div class="pesan-sukses">
        <?= htmlspecialchars($_GET['pesan']) ?>
      </div>
    <?php endif; ?>

    <div class="daftar-kartu">
      <?php foreach ($daftar as $w): ?>
        <article class="kartu-destinasi">
          <div>
            <?php if (!empty($w['foto'])): ?>
              <img src="<?= htmlspecialchars($w['foto']) ?>" alt="<?= htmlspecialchars($w['nama_wisata']) ?>" class="foto-kartu" />
            <?php endif; ?>
            <div class="isi-kartu">
              <div class="baris-status">
                <span class="kategori-kartu"><?= htmlspecialchars($w['kategori']) ?></span>
                <span class="status-kartu"><?= htmlspecialchars($w['status'] ?? 'aktif') ?></span>
              </div>
              <h2 class="nama-kartu"><?= htmlspecialchars($w['nama_wisata']) ?></h2>
              <p class="lokasi-kartu"><?= htmlspecialchars($w['lokasi'] ?? '-') ?></p>
              <p class="deskripsi-kartu"><?= htmlspecialchars(mb_strimwidth($w['deskripsi'] ?? '', 0, 120, '...')) ?></p>
            </div>
          </div>
          <div class="aksi-kartu">
            <a href="detail_destinasi.php?id=<?= (int) $w['id_wisata'] ?>" class="tombol-detail">Detail</a>
            <a href="edit_destinasi.php?id=<?= (int) $w['id_wisata'] ?>" class="tombol-edit">Edit</a>
            <a href="hapus_destinasi.php?id=<?= (int) $w['id_wisata'] ?>" class="tombol-hapus">Hapus</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>
