<?php
require_once __DIR__ . '/koneksi.php';

// Proses tambah hanya dijalankan untuk data POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: destinasi_tambah.php');
    exit;
}

$nama = trim($_POST['nama_wisata'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$jamBuka = trim($_POST['jam_buka'] ?? '06:00');
$jamTutup = trim($_POST['jam_tutup'] ?? '18:00');
$status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';
$foto = trim($_POST['foto_pilih'] ?? '');
$namaTiket = trim($_POST['nama_tiket'] ?? '');
$harga = (float) ($_POST['harga_tiket'] ?? 0);
$kuota = (int) ($_POST['kuota_tiket'] ?? 0);

if ($nama === '' || $kategori === '' || !$koneksi) {
    header('Location: destinasi_tambah.php?galat=Nama dan kategori wajib diisi');
    exit;
}

mysqli_begin_transaction($koneksi);

$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO wisata
     (nama_wisata, kategori, lokasi, deskripsi, jam_buka, jam_tutup, foto, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param(
    $stmt,
    "ssssssss",
    $nama,
    $kategori,
    $lokasi,
    $deskripsi,
    $jamBuka,
    $jamTutup,
    $foto,
    $status
);

if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_rollback($koneksi);
    mysqli_close($koneksi);
    header('Location: destinasi_tambah.php?galat=Data destinasi gagal disimpan');
    exit;
}

$idWisata = mysqli_insert_id($koneksi);
mysqli_stmt_close($stmt);

if ($namaTiket !== '' && $harga >= 0 && $kuota > 0) {
    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO tiket (id_wisata, nama_tiket, harga, kuota) VALUES (?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "isdi", $idWisata, $namaTiket, $harga, $kuota);

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_rollback($koneksi);
        mysqli_close($koneksi);
        header('Location: destinasi_tambah.php?galat=Data tiket gagal disimpan');
        exit;
    }
    mysqli_stmt_close($stmt);
}

mysqli_commit($koneksi);
mysqli_close($koneksi);
header('Location: destinasi_lihat.php?pesan=Destinasi berhasil ditambahkan');
