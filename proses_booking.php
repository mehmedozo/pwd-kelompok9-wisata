<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id_user = (int) ($_SESSION['user_id'] ?? $_SESSION['id_user'] ?? 0);
if ($id_user <= 0) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tampilan_service.php');
    exit;
}

require_once __DIR__ . '/koneksi.php';
$db = $koneksi ?? $conn ?? null;
if ($db) {
    die('Koneksi database tidak ditemukan.');
}

$id_wisata = (int) ($_POST['id_wisata'] ?? 0);
$tgl_kunjungan = trim($_POST['tgl_kunjungan'] ?? '');
$metode = $_POST['metode_pembayaran'] ?? 'card';
$jumlah_input = $_POST['jumlah'] ?? [];

$semua_metode = ['card', 'e-wallet', 'transfer'];
if ($id_wisata <= 0 || $tgl_kunjungan === '' || !in_array($metode, $semua_metode, true) || !is_array($jumlah_input)) {
    header('Location: tampilan_service.php?error=input_tidak_valid');
    exit;
}

$item_dipesan = [];
foreach ($jumlah_input as $id_tiket => $kuantitas) {
    $id_t = (int) $id_tiket;
    $q = (int) $kuantitas;
    if ($id_t > 0 && $q > 0) {
        $item_dipesan[$id_t] = $q;
    }
}

if (empty($item_dipesan)) {
    header('Location: tampilan_service.php?error=pilih_minimal_1_tiket');
    exit;
}

mysqli_begin_transaction($db);
try {
    $total_bayar = 0.0;
    $detail_rows = [];

    $stmt_cek = mysqli_prepare(
        $db,
        "SELECT id_tiket, harga, kuota FROM tiket WHERE id_tiket = ? AND id_wisata = ? FOR UPDATE"
    );
    $stmt_kurangi = mysqli_prepare(
        $db,
        "UPDATE tiket SET kuota = kuota - ? WHERE id_tiket = ?"
    );

    foreach ($item_dipesan as $id_tiket => $kuantitas) {
        mysqli_stmt_bind_param($stmt_cek, 'ii', $id_tiket, $id_wisata);
        mysqli_stmt_execute($stmt_cek);
        $res = mysqli_stmt_get_result($stmt_cek);
        $tiket = mysqli_fetch_assoc($res);

        if (!$tiket || (int) $tiket['kuota'] < $kuantitas) {
            throw new RuntimeException('kuota_tidak_cukup');
        }

        $subtotal  = (float) $tiket['harga'] * $kuantitas;
        $total_bayar += $subtotal;
        $detail_rows[] = [
            'id_tiket' => $id_tiket,
            'jumlah' => $kuantitas,
            'subtotal' => $subtotal,
        ];

        mysqli_stmt_bind_param($stmt_kurangi, 'ii', $kuantitas, $id_tiket);
        mysqli_stmt_execute($stmt_kurangi);
    }

    mysqli_stmt_close($stmt_cek);
    mysqli_stmt_close($stmt_kurangi);

    $stmt_order = mysqli_prepare (
        $db,
        "INSERT INTO pemesanan (id_user, tgl_pemesanan, tgl_kunjungan, total_bayar, metode_pembayaran, status)
         VALUES (?, NOW(), ?, ?, ?, 'dibayar')"
    );
    foreach ($detail_rows as $row) {
        mysqli_stmt_bind_param($stmt_detail, 'iiid', $id_pemesanan, $row['id_tiket'], $row['jumlah'], $row['subtotal']);
        mysqli_stmt_execute($stmt_detail);
    }
    mysqli_commit($db);
    header('Location: tampilan_service.php?booking=sukses');
    exit;
} catch (Throwable $e) {
    mysqli_rollback($db);
    $kode = $e->getMessage() === 'kuota_tidak_cukup' ? 'kuota_tidak_cukup' : 'booking_gagal';
    header('Location: tampilan_service.php?error=' . urlencode($kode));
    exit;
}
?>