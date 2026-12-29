<?php
require_once __DIR__ . '/koneksi.php';

// Proses update hanya dijalankan untuk data POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: destinasi_lihat.php');
    exit;
}

$id = (int) ($_POST['id_wisata'] ?? 0);
$nama = trim($_POST['nama_wisata'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$lokasi = trim($_POST['lokasi'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$jamBuka = trim($_POST['jam_buka'] ?? '06:00');
$jamTutup = trim($_POST['jam_tutup'] ?? '18:00');
$status = ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif';
$foto = trim($_POST['foto_pilih'] ?? '');

if ($id <= 0 || $nama === '' || $kategori === '' || !$koneksi) {
    header('Location: destinasi_edit.php?id=' . $id . '&galat=Nama dan kategori wajib diisi');
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE wisata SET
     nama_wisata = ?, kategori = ?, lokasi = ?, deskripsi = ?,
     jam_buka = ?, jam_tutup = ?, foto = ?, status = ?
     WHERE id_wisata = ?"
);
mysqli_stmt_bind_param(
    $stmt,
    "ssssssssi",
    $nama,
    $kategori,
    $lokasi,
    $deskripsi,
    $jamBuka,
    $jamTutup,
    $foto,
    $status,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header('Location: destinasi_detail.php?id=' . $id);
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
header('Location: destinasi_edit.php?id=' . $id . '&galat=Data gagal diperbarui');
