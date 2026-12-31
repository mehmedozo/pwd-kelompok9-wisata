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
$error_msg = '';

if ($id_pemesanan <= 0) {
    header('Location: tampilan_service.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl_kunjungan = trim($_POST['tgl_kunjungan'] ?? '');
    $metode = $_POST['metode_pembayaran'] ?? 'transfer';
    $semua_metode = ['card', 'e-wallet', 'transfer'];

    if ($tgl_kunjungan !== '' && in_array($metode, $semua_metode, true)) {
        $stmt_update = mysqli_prepare(
            $conn,
            "UPDATE pemesanan SET tgl_kunjungan = ?, metode_pembayaran = ? WHERE id_pemesanan = ? AND id_user = ?"
        );

        mysqli_stmt_bind_param($stmt_update, 'ssii', $tgl_kunjungan, $metode, $id_pemesanan, $id_user);
        mysqli_stmt_execute($stmt_update);
        mysqli_stmt_close($stmt_update);

        header('Location: tampilan_service.php?edit=sukses');
        exit;
    }
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id_pemesanan, tgl_kunjungan, metode_pembayaran, total_bayar, status
     FROM pemesanan
     WHERE id_pemesanan = ? AND id_user = ?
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
    <meta charset="UTF-8">
    <title>Edit Pemesanan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="wadah-form">
        <h2>Edit Pemesanan Wisata (#W<?= str_pad((string) $data['id_pemesanan'], 3, '0', STR_PAD_LEFT) ?>)</h2>

        <form action="edit_service.php" method="POST">
            <input type="hidden" name="id_pemesanan" value="<?= (int) $data['id_pemesanan'] ?>">

            <div class="kelompok-input">
                <label for="tgl_kunjungan" class="label">Tanggal Kunjungan</label>
                <input type="date" id="tgl_kunjungan" name="tgl_kunjungan" class="kotak-input" value="<?= htmlspecialchars($data['tgl_kunjungan'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="kelompok-input">
                <label for="metode_pembayaran" class="label">Metode Pembayaran</label>
                <select id="metode_pembayaran" name="metode_pembayaran" class="kotak-input" required>
                    <option value="card" <?= $data['metode_pembayaran'] === 'card' ? 'selected' : '' ?>>Kartu (Card)</option>
                    <option value="e-wallet" <?= $data['metode_pembayaran'] === 'e-wallet' ? 'selected' : '' ?>>E-Wallet</option>
                    <option value="transfer" <?= $data['metode_pembayaran'] === 'transfer' ? 'selected' : '' ?>>Transfer</option>
                </select>
            </div>

            <button type="submit" class="tombol">Update Data</button>
        </form>

        <a href="tampilan_service.php" class="tautan-kembali">Kembali</a>
    </main>
</body>
</html>
