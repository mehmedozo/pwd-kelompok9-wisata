<?php
require_once __DIR__ . '/beranda.php';
require_once __DIR__ . '/koneksi.php';

$id_user = (int) $_SESSION['id_user'];
$id_pemesanan = (int) ($_GET['id'] ?? $_POST['id_pemesanan'] ?? 0);

if ($id_pemesanan <= 0) {
    header('Location: tampilan_service.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_begin_transaction($conn);
    try {
        $stmt_detail = mysqli_prepare($conn,
        "DELETE FROM detail_pemesanan WHERE id_pemesanan = ?"
        );
        mysqli_stmt_bind_param($stmt_detail, 'i', $id_pemesanan);
        mysqli_stmt_execute($stmt_detail);
        mysqli_stmt_close($stmt_detail);

        $stmt_order = mysqli_prepare($conn,
        "DELETE FROM pemesanan WHERE id_pemesanan = ? AND id_user = ?"
        );
        mysqli_stmt_bind_param($stmt_order, 'ii', $id_pemesanan, $id_user);
        mysqli_stmt_execute($stmt_order);
        mysqli_stmt_close($stmt_order);

        mysqli_commit($conn);
        header('Location: tampilan_service.php?deleted=1');
        exit;
    } catch (Throwable $e) {
        mysqli_rollback($conn);
        header('Location: tampilan_service.php?error=hapus_gagal');
        exit;
    }
}

$stmt = mysqli_prepare(
    "SELECT p.id_pemesanan, p.tgl_kunjungan, p.total_bayar, u.nama
     FROM pemesanan p
     JOIN users u ON u.id_user = p.id_user
     WHERE p.id_pemesanan = ? AND p.id_user = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, 'ii', $id_pemesanan, $id_user);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!$data) {
    header('Location: tampilan_service.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Hapus Data</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h2>Hapus Data Pemesanan</h2>

    <p>Apakah Anda yakin ingin menghapus data ini?</p>

    <p>Nama Pemesan: Rezon</p>
    <p>Destinasi: Bali</p>

    <form action="#" method="POST">

        <button type="submit">Ya, Hapus Data</button>

    </form>

    <br>
    <a href="index.html">Batal</a>

</body>
</html>
