<?php
require_once "auth.php";

header('Content-Type: application/json; charset=utf-8');

$koneksi = null;
try {
    require_once "koneksi.php";
    $result = $koneksi->query(
        "SELECT
            (SELECT COUNT(*) FROM wisata) AS jumlah_wisata,
            (SELECT COUNT(*) FROM wisata WHERE status = 'aktif') AS wisata_aktif,
            (SELECT COUNT(*) FROM tiket) AS jumlah_tiket,
            (SELECT COUNT(*) FROM pemesanan WHERE status_pemesanan = 'menunggu') AS pemesanan_menunggu,
            (SELECT COUNT(*) FROM pemesanan WHERE status_pemesanan = 'dibayar') AS pemesanan_dibayar"
    );
    $statistik = $result->fetch_assoc();
    $result->free();
    $koneksi->close();

    echo json_encode([
        'wisata' => [
            'jumlah' => (int) $statistik['jumlah_wisata'],
            'aktif' => (int) $statistik['wisata_aktif'],
        ],
        'tiket' => [
            'jumlah' => (int) $statistik['jumlah_tiket'],
        ],
        'pemesanan' => [
            'menunggu' => (int) $statistik['pemesanan_menunggu'],
            'dibayar' => (int) $statistik['pemesanan_dibayar'],
        ],
    ]);
} catch (mysqli_sql_exception $error) {
    if ($koneksi instanceof mysqli) {
        $koneksi->close();
    }
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Statistik tidak dapat dimuat.']);
}
