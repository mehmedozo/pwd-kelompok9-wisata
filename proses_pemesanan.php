<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['error' => 'Metode harus POST.']);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Silakan login untuk memesan tiket.']);
    exit;
}

$idTiketInput = $_POST['id_tiket'] ?? null;
$jumlahInput = $_POST['jumlah'] ?? null;
$tanggal = $_POST['tanggal_kunjungan'] ?? null;
$metode = $_POST['metode_pembayaran'] ?? null;
if (
    !is_string($idTiketInput) || !is_string($jumlahInput) ||
    !is_string($tanggal) ||
    ($metode !== null && !is_string($metode))
) {
    http_response_code(400);
    echo json_encode(['error' => 'Data pemesanan tidak valid.']);
    exit;
}

$idTiket = filter_var($idTiketInput, FILTER_VALIDATE_INT);
$jumlah = filter_var($jumlahInput, FILTER_VALIDATE_INT);
$tanggalValid = DateTime::createFromFormat('!Y-m-d', $tanggal);

if (
    !$idTiket || $idTiket < 1 ||
    !$jumlah || $jumlah < 1 || $jumlah > 2147483647 ||
    !$tanggalValid || $tanggalValid->format('Y-m-d') !== $tanggal ||
    $tanggal < date('Y-m-d') ||
    ($metode !== null && strlen($metode) > 50)
) {
    http_response_code(400);
    echo json_encode(['error' => 'Data pemesanan tidak valid.']);
    exit;
}

$metode = $metode === '' ? null : $metode;
$koneksi = null;
$transaksiAktif = false;

try {
    require_once 'koneksi.php';
    $koneksi->begin_transaction();
    $transaksiAktif = true;

    $stmt = $koneksi->prepare(
        "SELECT t.harga, t.kuota
         FROM tiket t
         INNER JOIN wisata w ON w.id_wisata = t.id_wisata
         WHERE t.id_tiket = ? AND w.status = 'aktif'
         FOR UPDATE"
    );
    $stmt->bind_param('i', $idTiket);
    $stmt->execute();
    $tiket = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$tiket) {
        $koneksi->rollback();
        $transaksiAktif = false;
        $koneksi->close();
        http_response_code(404);
        echo json_encode(['error' => 'Tiket tidak ditemukan atau wisata nonaktif.']);
        exit;
    }

    $stmt = $koneksi->prepare(
        "SELECT COALESCE(SUM(d.jumlah), 0) AS terpesan
         FROM detail_pemesanan d
         INNER JOIN pemesanan p ON p.id_pemesanan = d.id_pemesanan
         WHERE d.id_tiket = ? AND p.status_pemesanan != 'dibatalkan'"
    );
    $stmt->bind_param('i', $idTiket);
    $stmt->execute();
    $terpesan = (int) $stmt->get_result()->fetch_assoc()['terpesan'];
    $stmt->close();

    if ($jumlah > (int) $tiket['kuota'] - $terpesan) {
        $koneksi->rollback();
        $transaksiAktif = false;
        $koneksi->close();
        http_response_code(409);
        echo json_encode(['error' => 'Kuota tiket tidak mencukupi.']);
        exit;
    }

    $harga = (float) $tiket['harga'];
    if ($harga > 9999999999.99 / $jumlah) {
        $koneksi->rollback();
        $transaksiAktif = false;
        $koneksi->close();
        http_response_code(400);
        echo json_encode(['error' => 'Total harga melewati batas sistem.']);
        exit;
    }

    $hargaTiket = number_format($harga, 2, '.', '');
    $totalHarga = number_format($harga * $jumlah, 2, '.', '');
    $idUser = (int) $_SESSION['id_user'];
    $kodePemesanan = 'TKT' . strtoupper(bin2hex(random_bytes(12)));

    $stmt = $koneksi->prepare(
        'INSERT INTO pemesanan
         (id_user, kode_pemesanan, tanggal_kunjungan, total_harga, metode_pembayaran)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('issss', $idUser, $kodePemesanan, $tanggal, $totalHarga, $metode);
    $stmt->execute();
    $idPemesanan = $stmt->insert_id;
    $stmt->close();

    $stmt = $koneksi->prepare(
        'INSERT INTO detail_pemesanan
         (id_pemesanan, id_tiket, jumlah, harga, subtotal)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('iiiss', $idPemesanan, $idTiket, $jumlah, $hargaTiket, $totalHarga);
    $stmt->execute();
    $stmt->close();

    $koneksi->commit();
    $transaksiAktif = false;
    $koneksi->close();

    http_response_code(201);
    echo json_encode([
        'message' => 'Pemesanan berhasil dibuat.',
        'pemesanan' => [
            'id_pemesanan' => (int) $idPemesanan,
            'kode_pemesanan' => $kodePemesanan,
            'id_tiket' => $idTiket,
            'tanggal_kunjungan' => $tanggal,
            'jumlah' => $jumlah,
            'total_harga' => $totalHarga,
            'status_pemesanan' => 'menunggu',
            'status_pembayaran' => 'menunggu',
        ],
    ]);
} catch (mysqli_sql_exception $error) {
    if ($transaksiAktif && $koneksi instanceof mysqli) {
        $koneksi->rollback();
    }
    if ($koneksi instanceof mysqli) {
        $koneksi->close();
    }

    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Pemesanan gagal karena kesalahan server.']);
}
