<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/data_wisata.php';

$id = (int) ($_GET['id'] ?? $_POST['id_wisata'] ?? 0);
$wisata = null;
$galat = '';
$daftarFoto = daftarFotoLokal();

if ($koneksi && $id > 0) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = trim($_POST['nama_wisata'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $lokasi = trim($_POST['lokasi'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $jamBuka = trim($_POST['jam_buka'] ?? '07:00');
        $jamTutup = trim($_POST['jam_tutup'] ?? '17:00');
        $status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';
        $foto = trim($_POST['foto_pilih'] ?? '');

        if (!empty($_FILES['foto_upload']['name']) && $_FILES['foto_upload']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['foto_upload']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $namaFile = 'wisata_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
                if (move_uploaded_file($_FILES['foto_upload']['tmp_name'], __DIR__ . '/gambar/' . $namaFile)) {
                    $foto = 'gambar/' . $namaFile;
                }
            } else {
                $galat = 'Format gambar harus JPG, JPEG, PNG, atau WEBP.';
            }
        }

        if ($galat === '' && $nama !== '' && $kategori !== '') {
            $stmt = mysqli_prepare(
                $koneksi,
                "UPDATE wisata SET nama_wisata = ?, kategori = ?, lokasi = ?, deskripsi = ?, jam_buka = ?, jam_tutup = ?, foto = ?, status = ? WHERE id_wisata = ?"
            );
            mysqli_stmt_bind_param($stmt, "ssssssssi", $nama, $kategori, $lokasi, $deskripsi, $jamBuka, $jamTutup, $foto, $status, $id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header('Location: detail_destinasi.php?id=' . $id);
                exit;
            }
            $galat = 'Gagal memperbarui data wisata.';
            mysqli_stmt_close($stmt);
        } elseif ($galat === '') {
            $galat = 'Nama wisata dan kategori wajib diisi.';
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
  <title>Edit Destinasi | Wanderly</title>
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
      <?php if (!$wisata): ?>
        <h1 class="judul-kecil-utama">Destinasi tidak ditemukan</h1>
        <p class="teks-bantu">Pastikan koneksi database aktif dan ID destinasi valid.</p>
        <a href="lihat_destinasi.php" class="tombol-simpan">Kembali ke daftar</a>
      <?php else: ?>
        <p class="judul-kecil">DATA DESTINASI</p>
        <h1 class="judul-form">Edit destinasi</h1>

        <?php if ($galat !== ''): ?>
          <div class="pesan-galat">
            <?= htmlspecialchars($galat) ?>
          </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form-destinasi">
          <input type="hidden" name="id_wisata" value="<?= (int) $wisata['id_wisata'] ?>" />
          <div class="kolom-form">
            <label for="nama_wisata">Nama Wisata *</label>
            <input id="nama_wisata" type="text" name="nama_wisata" required value="<?= htmlspecialchars($wisata['nama_wisata']) ?>" />
          </div>

          <div class="grid-dua">
            <div class="kolom-form">
              <label for="kategori">Kategori *</label>
              <select id="kategori" name="kategori" required>
                <?php foreach (['Pantai & Pulau', 'Budaya & Warisan', 'Alam & Satwa', 'Petualangan & Trekking', 'Kemewahan & Relaksasi'] as $kat): ?>
                  <option value="<?= $kat ?>" <?= $wisata['kategori'] === $kat ? 'selected' : '' ?>><?= $kat ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="kolom-form">
              <label for="status">Status</label>
              <select id="status" name="status">
                <option value="aktif" <?= ($wisata['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= ($wisata['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
              </select>
            </div>
          </div>

          <div class="kolom-form">
            <label for="lokasi">Lokasi</label>
            <input id="lokasi" type="text" name="lokasi" value="<?= htmlspecialchars($wisata['lokasi'] ?? '') ?>" />
          </div>

          <div class="grid-dua">
            <div class="kolom-form">
              <label for="jam_buka">Jam Buka</label>
              <input id="jam_buka" type="time" name="jam_buka" value="<?= htmlspecialchars(substr($wisata['jam_buka'] ?? '06:00', 0, 5)) ?>" />
            </div>
            <div class="kolom-form">
              <label for="jam_tutup">Jam Tutup</label>
              <input id="jam_tutup" type="time" name="jam_tutup" value="<?= htmlspecialchars(substr($wisata['jam_tutup'] ?? '18:00', 0, 5)) ?>" />
            </div>
          </div>

          <div class="kolom-form">
            <label for="deskripsi">Deskripsi Wisata</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"><?= htmlspecialchars($wisata['deskripsi'] ?? '') ?></textarea>
          </div>

          <div class="grid-dua">
            <div class="kolom-form">
              <label for="foto_pilih">Pilih Foto dari Folder Gambar</label>
              <select id="foto_pilih" name="foto_pilih">
                <option value="">-- Tanpa Foto --</option>
                <?php foreach ($daftarFoto as $f): ?>
                  <option value="<?= htmlspecialchars($f) ?>" <?= ($wisata['foto'] ?? '') === $f ? 'selected' : '' ?>><?= htmlspecialchars($f) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="kolom-form">
              <label for="foto_upload">Atau Unggah Foto Baru</label>
              <input id="foto_upload" type="file" name="foto_upload" accept=".jpg,.jpeg,.png,.webp" />
            </div>
          </div>

          <div class="aksi-form">
            <button type="submit" class="tombol-simpan">Simpan Perubahan</button>
            <a href="detail_destinasi.php?id=<?= (int) $wisata['id_wisata'] ?>" class="tombol-batal">Batal</a>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
