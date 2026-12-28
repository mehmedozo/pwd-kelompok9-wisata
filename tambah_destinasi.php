<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/data_wisata.php';

$galat = '';
$daftarFoto = daftarFotoLokal();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_wisata'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $jamBuka = trim($_POST['jam_buka'] ?? '07:00');
    $jamTutup = trim($_POST['jam_tutup'] ?? '17:00');
    $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';
    $foto = trim($_POST['foto_pilih'] ?? '');

    $namaTiket = trim($_POST['nama_tiket'] ?? 'Tiket Masuk');
    $hargaTiket = (float) ($_POST['harga_tiket'] ?? 0);
    $kuotaTiket = (int) ($_POST['kuota_tiket'] ?? 50);

    if (!empty($_FILES['foto_upload']['name']) && $_FILES['foto_upload']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['foto_upload']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $namaFile = 'wisata_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
            $tujuan = __DIR__ . '/gambar/' . $namaFile;
            if (move_uploaded_file($_FILES['foto_upload']['tmp_name'], $tujuan)) {
                $foto = 'gambar/' . $namaFile;
            }
        } else {
            $galat = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
        }
    }

    if ($galat === '' && ($nama === '' || $kategori === '')) {
        $galat = 'Nama destinasi dan kategori perlu diisi.';
    }

    if ($galat === '' && $koneksi) {
        mysqli_begin_transaction($koneksi);

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO wisata (nama_wisata, kategori, lokasi, deskripsi, jam_buka, jam_tutup, foto, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssssssss", $nama, $kategori, $lokasi, $deskripsi, $jamBuka, $jamTutup, $foto, $status);
        if (mysqli_stmt_execute($stmt)) {
            $idBaru = mysqli_insert_id($koneksi);
            mysqli_stmt_close($stmt);

            if ($namaTiket !== '' && $hargaTiket >= 0) {
                $stmtTiket = mysqli_prepare($koneksi, "INSERT INTO tiket (id_wisata, nama_tiket, harga, kuota) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmtTiket, "isdi", $idBaru, $namaTiket, $hargaTiket, $kuotaTiket);
                $okTiket = mysqli_stmt_execute($stmtTiket);
                mysqli_stmt_close($stmtTiket);

                if (!$okTiket) {
                    mysqli_rollback($koneksi);
                    $galat = 'Destinasi belum tersimpan. Coba lagi beberapa saat.';
                }
            }

            if ($galat === '') {
                mysqli_commit($koneksi);
                mysqli_close($koneksi);
                header('Location: lihat_destinasi.php?pesan=' . urlencode('Destinasi "' . $nama . '" berhasil ditambah.'));
                exit;
            }
        } else {
            mysqli_stmt_close($stmt);
            mysqli_rollback($koneksi);
            $galat = 'Destinasi belum tersimpan. Coba lagi beberapa saat.';
        }
    } elseif ($galat === '' && !$koneksi) {
        $galat = 'Database belum terhubung.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Tambah data destinasi wisata dan tiket masuk baru." />
  <title>Tambah Destinasi | Wanderly</title>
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

  <main class="wadah-form">
    <div class="kartu-form">
      <p class="judul-kecil">DATA DESTINASI</p>
      <h1 class="judul-form">Tambah destinasi</h1>

      <?php if ($galat !== ''): ?>
        <div class="pesan-galat">
          <?= htmlspecialchars($galat) ?>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="form-destinasi">
        <div class="kolom-form">
          <label for="nama_wisata">Nama destinasi *</label>
          <input id="nama_wisata" type="text" name="nama_wisata" required placeholder="Contoh: Gunung Bromo" />
        </div>

        <div class="grid-dua">
          <div class="kolom-form">
            <label for="kategori">Kategori *</label>
            <select id="kategori" name="kategori" required>
              <option value="Pantai & Pulau">Pantai &amp; Pulau</option>
              <option value="Budaya & Warisan">Budaya &amp; Warisan</option>
              <option value="Alam & Satwa">Alam &amp; Satwa</option>
              <option value="Petualangan & Trekking">Petualangan &amp; Trekking</option>
              <option value="Kemewahan & Relaksasi">Kemewahan &amp; Relaksasi</option>
            </select>
          </div>
          <div class="kolom-form">
            <label for="status">Status</label>
            <select id="status" name="status">
              <option value="aktif">Aktif</option>
              <option value="nonaktif">Nonaktif</option>
            </select>
          </div>
        </div>

        <div class="kolom-form">
          <label for="lokasi">Lokasi</label>
          <input id="lokasi" type="text" name="lokasi" placeholder="Contoh: Probolinggo, Jawa Timur" />
        </div>

        <div class="grid-dua">
          <div class="kolom-form">
            <label for="jam_buka">Jam Buka</label>
            <input id="jam_buka" type="time" name="jam_buka" value="06:00" />
          </div>
          <div class="kolom-form">
            <label for="jam_tutup">Jam Tutup</label>
            <input id="jam_tutup" type="time" name="jam_tutup" value="18:00" />
          </div>
        </div>

        <div class="kolom-form">
          <label for="deskripsi">Deskripsi destinasi</label>
          <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Ceritakan singkat tentang destinasi ini"></textarea>
        </div>

        <div class="grid-dua">
          <div class="kolom-form">
            <label for="foto_pilih">Pilih foto dari folder</label>
            <select id="foto_pilih" name="foto_pilih">
              <option value="">Pilih foto</option>
              <?php foreach ($daftarFoto as $f): ?>
                <option value="<?= htmlspecialchars($f) ?>"><?= htmlspecialchars($f) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="kolom-form">
            <label for="foto_upload">Unggah foto lain</label>
            <input id="foto_upload" type="file" name="foto_upload" accept=".jpg,.jpeg,.png,.webp" />
          </div>
        </div>

        <div class="bagian-tiket">
          <p class="judul-tiket">TIKET PERTAMA</p>
          <div class="grid-tiga">
            <div class="kolom-form">
              <label for="nama_tiket">Nama Tiket</label>
              <input id="nama_tiket" type="text" name="nama_tiket" value="Tiket Masuk Reguler" />
            </div>
            <div class="kolom-form">
              <label for="harga_tiket">Harga (Rp)</label>
              <input id="harga_tiket" type="number" name="harga_tiket" min="0" value="50000" />
            </div>
            <div class="kolom-form">
              <label for="kuota_tiket">Kuota</label>
              <input id="kuota_tiket" type="number" name="kuota_tiket" min="1" value="50" />
            </div>
          </div>
        </div>

        <div class="aksi-form">
          <button type="submit" class="tombol-simpan">Simpan Destinasi</button>
          <a href="lihat_destinasi.php" class="tombol-batal">Batal</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
