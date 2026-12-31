<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id_user = (int) ($_SESSION['user_id'] ?? $_SESSION['id_user'] ?? 0);
if ($id_user <= 0) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/koneksi.php';
$db = $koneksi ?? $conn ?? null;
if (!$db) {
    die('Koneksi database tidak ditemukan.');
}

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
    <main class="wadah-form">
        <h2>Hapus Data Pemesanan</h2>
        <p>Apakah Anda yakin ingin menghapus data ini?</p>
        <p>Kode Booking: #W<?= str_pad((string) $data['id_pemesanan'], 3, '0', STR_PAD_LEFT) ?></p>
        <p>Nama Pemesan: <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Tanggal Kunjungan: <?= htmlspecialchars($data['tgl_kunjungan'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Total Bayar: Rp <?= number_format((float) $data['total_bayar'], 0, ',', '.') ?></p>

        <form action="hapus_service.php" method="post">
            <input type="hidden" name="id_pemesanan" value="<?= (int) $data['id_pemesanan'] ?>">
            <button type="submit" class="tombol">Ya, Hapus Data</button>
        </form>

        <a href="tampilan_service.php" class="tautan-kembali">Batal</a>
    </main>
    
</body>
</html>
