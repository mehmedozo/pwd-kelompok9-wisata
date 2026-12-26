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
            $galat = 'Format gambar harus JPG, JPEG, PNG, atau WEBP.';
        }
    }

    if ($galat === '' && ($nama === '' || $kategori === '')) {
        $galat = 'Nama wisata dan kategori wajib diisi.';
    }

    if ($galat === '' && $koneksi) {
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
                mysqli_stmt_execute($stmtTiket);
                mysqli_stmt_close($stmtTiket);
            }
            mysqli_close($koneksi);
            header('Location: lihat_destinations.php?pesan=' . urlencode('Destinasi "' . $nama . '" berhasil ditambahkan.'));
            exit;
        }
        $galat = 'Gagal menyimpan data wisata ke database.';
        mysqli_stmt_close($stmt);
    } elseif ($galat === '' && !$koneksi) {
        $galat = 'Koneksi database MySQL tidak aktif.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Destinasi | Wanderly</title>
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
          <span class="block text-[9px] font-semibold tracking-[0.22em] text-lime uppercase mt-1">Tambah Destinasi</span>
        </div>
      </a>
      <a href="lihat_destinations.php" class="tombol-alt">&larr; Kembali ke Daftar</a>
    </div>
  </header>

  <main class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
    <div class="bg-white border border-subtle rounded-xl p-6 sm:p-8 shadow-sm">
      <p class="text-xs font-semibold tracking-[0.2em] text-green-700 uppercase mb-1">FORMULIR WISATA</p>
      <h1 class="font-serif text-3xl font-semibold text-ink mb-6">Tambah Destinasi Baru</h1>

      <?php if ($galat !== ''): ?>
        <div class="mb-6 p-4 rounded-lg bg-sage border border-subtle text-sm font-semibold text-red-500">
          <?= htmlspecialchars($galat) ?>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="form-pesan space-y-4">
        <div>
          <label for="nama_wisata">Nama Wisata *</label>
          <input id="nama_wisata" type="text" name="nama_wisata" required placeholder="Contoh: Gunung Bromo" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="kategori">Kategori *</label>
            <select id="kategori" name="kategori" required class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm">
              <option value="Pantai & Pulau">Pantai &amp; Pulau</option>
              <option value="Budaya & Warisan">Budaya &amp; Warisan</option>
              <option value="Alam & Satwa">Alam &amp; Satwa</option>
              <option value="Petualangan & Trekking">Petualangan &amp; Trekking</option>
              <option value="Kemewahan & Relaksasi">Kemewahan &amp; Relaksasi</option>
            </select>
          </div>
          <div>
            <label for="status">Status</label>
            <select id="status" name="status" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm">
              <option value="aktif">Aktif</option>
              <option value="nonaktif">Nonaktif</option>
            </select>
          </div>
        </div>

        <div>
          <label for="lokasi">Lokasi</label>
          <input id="lokasi" type="text" name="lokasi" placeholder="Contoh: Probolinggo, Jawa Timur" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="jam_buka">Jam Buka</label>
            <input id="jam_buka" type="time" name="jam_buka" value="06:00" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
          </div>
          <div>
            <label for="jam_tutup">Jam Tutup</label>
            <input id="jam_tutup" type="time" name="jam_tutup" value="18:00" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
          </div>
        </div>

        <div>
          <label for="deskripsi">Deskripsi Wisata</label>
          <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Tuliskan deskripsi singkat destinasi..." class="w-full p-4 rounded-lg border border-subtle bg-sage-light text-sm"></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="foto_pilih">Pilih Foto dari Folder Gambar</label>
            <select id="foto_pilih" name="foto_pilih" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm">
              <option value="">-- Pilih Gambar Lokal --</option>
              <?php foreach ($daftarFoto as $f): ?>
                <option value="<?= htmlspecialchars($f) ?>"><?= htmlspecialchars($f) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="foto_upload">Atau Unggah Foto Baru</label>
            <input id="foto_upload" type="file" name="foto_upload" accept=".jpg,.jpeg,.png,.webp" class="h-11 p-2 rounded-lg border border-subtle bg-sage-light text-xs" />
          </div>
        </div>

        <div class="border-t border-subtle pt-4">
          <p class="text-xs font-semibold text-green-700 uppercase mb-3">TIKET AWAL</p>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label for="nama_tiket">Nama Tiket</label>
              <input id="nama_tiket" type="text" name="nama_tiket" value="Tiket Masuk Reguler" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
            </div>
            <div>
              <label for="harga_tiket">Harga (Rp)</label>
              <input id="harga_tiket" type="number" name="harga_tiket" min="0" value="50000" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
            </div>
            <div>
              <label for="kuota_tiket">Kuota</label>
              <input id="kuota_tiket" type="number" name="kuota_tiket" min="1" value="50" class="h-11 px-4 rounded-lg border border-subtle bg-sage-light text-sm" />
            </div>
          </div>
        </div>

        <div class="flex items-center gap-3 pt-4">
          <button type="submit" class="tombol-utama">Simpan Destinasi</button>
          <a href="lihat_destinations.php" class="px-5 py-2.5 rounded-full border border-subtle text-sm font-semibold text-ink">Batal</a>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
