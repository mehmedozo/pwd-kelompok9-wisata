<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['error' => 'Metode harus GET.']);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Silakan login untuk melihat pemesanan.']);
    exit;
}

$koneksi = null;
try {
    require_once 'koneksi.php';

    $stmt = $koneksi->prepare(
        'SELECT p.id_pemesanan, p.kode_pemesanan, p.tanggal_pemesanan,
                p.tanggal_kunjungan, p.total_harga, p.metode_pembayaran,
                p.tanggal_pembayaran, p.status_pemesanan, p.status_pembayaran,
                p.bukti_pembayaran, d.id_detail, d.id_tiket, d.jumlah,
                d.harga, d.subtotal, t.nama_tiket, w.id_wisata, w.nama_wisata
         FROM pemesanan p
         JOIN detail_pemesanan d ON d.id_pemesanan = p.id_pemesanan
         JOIN tiket t ON t.id_tiket = d.id_tiket
         JOIN wisata w ON w.id_wisata = t.id_wisata
         WHERE p.id_user = ?
         ORDER BY p.tanggal_pemesanan DESC, d.id_detail'
    );
    $idUser = (int) $_SESSION['id_user'];
    $stmt->bind_param('i', $idUser);
    $stmt->execute();
    $hasil = $stmt->get_result();

    $pesanan = [];
    while ($baris = $hasil->fetch_assoc()) {
        $idPemesanan = (int) $baris['id_pemesanan'];

        if (!isset($pesanan[$idPemesanan])) {
            $pesanan[$idPemesanan] = [
                'id_pemesanan' => $idPemesanan,
                'kode_pemesanan' => $baris['kode_pemesanan'],
                'tanggal_pemesanan' => $baris['tanggal_pemesanan'],
                'tanggal_kunjungan' => $baris['tanggal_kunjungan'],
                'total_harga' => $baris['total_harga'],
                'metode_pembayaran' => $baris['metode_pembayaran'],
                'tanggal_pembayaran' => $baris['tanggal_pembayaran'],
                'status_pemesanan' => $baris['status_pemesanan'],
                'status_pembayaran' => $baris['status_pembayaran'],
                'bukti_pembayaran' => $baris['bukti_pembayaran'],
                'detail' => [],
            ];
        }

        $pesanan[$idPemesanan]['detail'][] = [
            'id_detail' => (int) $baris['id_detail'],
            'id_tiket' => (int) $baris['id_tiket'],
            'nama_tiket' => $baris['nama_tiket'],
            'id_wisata' => (int) $baris['id_wisata'],
            'nama_wisata' => $baris['nama_wisata'],
            'jumlah' => (int) $baris['jumlah'],
            'harga' => $baris['harga'],
            'subtotal' => $baris['subtotal'],
        ];
    }

    $hasil->free();
    $stmt->close();
    $koneksi->close();

    echo json_encode(['pemesanan' => array_values($pesanan)]);
} catch (mysqli_sql_exception $error) {
    if ($koneksi instanceof mysqli) {
        $koneksi->close();
    }
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Riwayat pemesanan tidak dapat dimuat.']);
}
