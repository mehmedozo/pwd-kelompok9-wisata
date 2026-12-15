<?php
header('Content-Type: application/json; charset=utf-8');

function kirimRespons($status, $data)
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, DELETE');
    kirimRespons(405, ['error' => 'Metode tidak didukung.']);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_user'])) {
    kirimRespons(401, ['error' => 'Silakan login terlebih dahulu.']);
}
if (($_SESSION['role'] ?? '') !== 'admin') {
    kirimRespons(403, ['error' => 'Akses hanya untuk admin.']);
}

$data = $_POST;
if ($method !== 'GET' && stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        kirimRespons(400, ['error' => 'Format JSON tidak valid.']);
    }
}

$idWisata = null;
if ($method === 'GET') {
    $idInput = $_GET['id_wisata'] ?? null;
} elseif ($method === 'PUT') {
    $idInput = $data['id_wisata'] ?? null;
} elseif ($method === 'DELETE') {
    $idInput = $_GET['id_wisata'] ?? $data['id_wisata'] ?? null;
} else {
    $idInput = null;
}

if ($idInput !== null) {
    if (!is_string($idInput) && !is_int($idInput)) {
        kirimRespons(400, ['error' => 'ID wisata tidak valid.']);
    }

    $idWisata = filter_var($idInput, FILTER_VALIDATE_INT);
    if (!$idWisata || $idWisata < 1) {
        kirimRespons(400, ['error' => 'ID wisata tidak valid.']);
    }
}

if (($method === 'PUT' || $method === 'DELETE') && $idWisata === null) {
    kirimRespons(400, ['error' => 'ID wisata wajib diisi.']);
}

if ($method === 'POST' || $method === 'PUT') {
    $nama = $data['nama_wisata'] ?? null;
    $kategori = $data['kategori'] ?? null;
    $lokasi = $data['lokasi'] ?? null;
    $jamBuka = $data['jam_buka'] ?? null;
    $jamTutup = $data['jam_tutup'] ?? null;
    $deskripsi = $data['deskripsi'] ?? null;
    $foto = $data['foto'] ?? null;
    $status = $data['status'] ?? ($method === 'POST' ? 'aktif' : null);
    $formatWaktu = '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/';

    if (
        !is_string($nama) || trim($nama) === '' || strlen($nama) > 150 ||
        !is_string($kategori) || trim($kategori) === '' || strlen($kategori) > 100 ||
        !is_string($lokasi) || trim($lokasi) === '' ||
        !is_string($jamBuka) || !preg_match($formatWaktu, $jamBuka) ||
        !is_string($jamTutup) || !preg_match($formatWaktu, $jamTutup) ||
        ($deskripsi !== null && !is_string($deskripsi)) ||
        ($foto !== null && !is_string($foto)) ||
        strlen($foto ?? '') > 255 ||
        !is_string($status) || !in_array($status, ['aktif', 'nonaktif'], true)
    ) {
        kirimRespons(400, ['error' => 'Data wisata tidak valid atau belum lengkap.']);
    }

    $nama = trim($nama);
    $kategori = trim($kategori);
    $lokasi = trim($lokasi);
    $jamBuka = trim($jamBuka);
    $jamTutup = trim($jamTutup);
    if ($foto === '') {
        $foto = null;
    }
}

$koneksi = null;
try {
    require_once 'koneksi.php';

    if ($method === 'GET') {
        if ($idWisata !== null) {
            $stmt = $koneksi->prepare('SELECT * FROM wisata WHERE id_wisata = ?');
            $stmt->bind_param('i', $idWisata);
            $stmt->execute();
            $wisata = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            $koneksi->close();

            if (!$wisata) {
                kirimRespons(404, ['error' => 'Wisata tidak ditemukan.']);
            }
            kirimRespons(200, ['wisata' => $wisata]);
        }

        $result = $koneksi->query('SELECT * FROM wisata ORDER BY id_wisata');
        $wisata = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
        $koneksi->close();
        kirimRespons(200, ['wisata' => $wisata]);
    }

    if ($method === 'POST') {
        $stmt = $koneksi->prepare(
            'INSERT INTO wisata
             (nama_wisata, kategori, lokasi, deskripsi, jam_buka, jam_tutup, foto, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'ssssssss',
            $nama,
            $kategori,
            $lokasi,
            $deskripsi,
            $jamBuka,
            $jamTutup,
            $foto,
            $status
        );
        $stmt->execute();
        $idWisata = $stmt->insert_id;
        $stmt->close();
        $koneksi->close();
        kirimRespons(201, [
            'message' => 'Wisata berhasil ditambahkan.',
            'id_wisata' => (int) $idWisata,
        ]);
    }

    if ($method === 'PUT') {
        $cek = $koneksi->prepare('SELECT id_wisata FROM wisata WHERE id_wisata = ?');
        $cek->bind_param('i', $idWisata);
        $cek->execute();
        $ada = $cek->get_result()->num_rows > 0;
        $cek->close();

        if (!$ada) {
            $koneksi->close();
            kirimRespons(404, ['error' => 'Wisata tidak ditemukan.']);
        }

        $stmt = $koneksi->prepare(
            'UPDATE wisata
             SET nama_wisata = ?, kategori = ?, lokasi = ?, deskripsi = ?,
                 jam_buka = ?, jam_tutup = ?, foto = ?, status = ?
             WHERE id_wisata = ?'
        );
        $stmt->bind_param(
            'ssssssssi',
            $nama,
            $kategori,
            $lokasi,
            $deskripsi,
            $jamBuka,
            $jamTutup,
            $foto,
            $status,
            $idWisata
        );
        $stmt->execute();
        $stmt->close();
        $koneksi->close();
        kirimRespons(200, ['message' => 'Wisata berhasil diperbarui.']);
    }

    $stmt = $koneksi->prepare('DELETE FROM wisata WHERE id_wisata = ?');
    $stmt->bind_param('i', $idWisata);
    $stmt->execute();
    $dihapus = $stmt->affected_rows > 0;
    $stmt->close();
    $koneksi->close();

    if (!$dihapus) {
        kirimRespons(404, ['error' => 'Wisata tidak ditemukan.']);
    }
    kirimRespons(200, ['message' => 'Wisata berhasil dihapus.']);
} catch (mysqli_sql_exception $error) {
    if ($koneksi instanceof mysqli) {
        $koneksi->close();
    }
    error_log($error->getMessage());

    if ($error->getCode() === 1451) {
        kirimRespons(409, ['error' => 'Wisata masih digunakan oleh tiket, pesanan, atau ulasan.']);
    }
    kirimRespons(500, ['error' => 'Gagal mengelola data wisata.']);
}
