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
                header('Location: detail_destinations.php?id=' . $id);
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
<body class="bg-sage text-ink font-sans">
  <header class="sticky top-0 z-50 bg-forest border-b border-white-10 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
      <a href="lihat_destinations.php" class="flex gap-3 shrink-0">
        <div class="leading-none">
          <span class="block font-serif text-xl font-semibold text-white">Wanderly</span>
          <span class="block text-[9px] font-semibold tracking-[0.22em] text-lime uppercase mt-1">Edit Destinasi</span>
        </div>
      </a>
      <a href="lihat_destinations.php" class="tombol-alt">&larr; Kembali ke Daftar</a>
    </div>
  </header>

  <main class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
    <div class="bg-white border border-subtle rounded-xl p-6 sm:p-8 shadow-sm">
      <?php if (!$wisata): ?>
        <h1 class="font-serif text-2xl font-semibold text-ink mb-2">Destinasi tidak ditemukan</h1>
        <p class="text-sm text-muted mb-6">Pastikan koneksi database aktif dan ID destinasi valid.</p>
        <a href="lihat_destinations.php" class="tombol-utama">Kembali ke Daftar</a>
      <?php else: ?>
        <p class="text-xs font-semibold tracking-[0.2em] text-green-700 uppercase mb-1">PERBARUI WISATA</p>
        <h1 class="font-serif text-3xl font-semibold text-ink mb-6">Edit Destinasi</h1>

        <?php if ($galat !== ''): ?>
          <div class="mb-6 p-4 rounded-lg bg-sage border border-subtle text-sm font-semibold text-red-500">
            <?= htmlspecialchars($galat) ?>
          </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="form-pesan space-y-4">
          <input type="hidden" name="id_wisata" value="<?= (int) $wisata['id_wisata'] ?>" />
          <div>
            <label for="nama_wisata">Nama Wisata *</label>
            <input id="nama_wisata" type="text" name="nama_wisata" required value="<?= htmlspecialchars($wisata['nama_wisata']) ?>" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="kategori">Kategori *</label>
              <select id="kategori" name="kategori" required class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm">
                <?php foreach (['Pantai & Pulau', 'Budaya & Warisan', 'Alam & Satwa', 'Petualangan & Trekking', 'Kemewahan & Relaksasi'] as $kat): ?>
                  <option value="<?= $kat ?>" <?= $wisata['kategori'] === $kat ? 'selected' : '' ?>><?= $kat ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="status">Status</label>
              <select id="status" name="status" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm">
                <option value="aktif" <?= ($wisata['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= ($wisata['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
              </select>
            </div>
          </div>

          <div>
            <label for="lokasi">Lokasi</label>
            <input id="lokasi" type="text" name="lokasi" value="<?= htmlspecialchars($wisata['lokasi'] ?? '') ?>" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="jam_buka">Jam Buka</label>
              <input id="jam_buka" type="time" name="jam_buka" value="<?= htmlspecialchars(substr($wisata['jam_buka'] ?? '06:00', 0, 5)) ?>" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
            </div>
            <div>
              <label for="jam_tutup">Jam Tutup</label>
              <input id="jam_tutup" type="time" name="jam_tutup" value="<?= htmlspecialchars(substr($wisata['jam_tutup'] ?? '18:00', 0, 5)) ?>" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
            </div>
          </div>

          <div>
            <label for="deskripsi">Deskripsi Wisata</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full p-4 rounded-lg border border-subtle bg-sage-light text-sm"><?= htmlspecialchars($wisata['deskripsi'] ?? '') ?></textarea>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="foto_pilih">Pilih Foto dari Folder Gambar</label>
              <select id="foto_pilih" name="foto_pilih" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm">
                <option value="">-- Tanpa Foto --</option>
                <?php foreach ($daftarFoto as $f): ?>
                  <option value="<?= htmlspecialchars($f) ?>" <?= ($wisata['foto'] ?? '') === $f ? 'selected' : '' ?>><?= htmlspecialchars($f) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="foto_upload">Atau Unggah Foto Baru</label>
              <input id="foto_upload" type="file" name="foto_upload" accept=".jpg,.jpeg,.png,.webp" class="h-11 p-2 rounded-lg border border-subtle bg-sage-light text-xs" />
            </div>
          </div>

          <div class="flex items-center gap-3 pt-4">
            <button type="submit" class="tombol-utama">Simpan Perubahan</button>
            <a href="detail_destinations.php?id=<?= (int) $wisata['id_wisata'] ?>" class="px-5 py-2.5 rounded-full border border-subtle text-sm font-semibold text-ink">Batal</a>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
