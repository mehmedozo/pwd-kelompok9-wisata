<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['error' => 'Metode harus POST.']);
    exit;
}

$namaInput = $_POST['nama'] ?? '';
$emailInput = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$noHpInput = $_POST['no_telepon'] ?? '';

if (
    !is_string($namaInput) || !is_string($emailInput) ||
    !is_string($password) || !is_string($noHpInput)
) {
    http_response_code(400);
    echo json_encode(['error' => 'Data pendaftaran tidak valid.']);
    exit;
}

$nama = trim($namaInput);
$email = filter_var(trim($emailInput), FILTER_VALIDATE_EMAIL);
$noTelepon = trim($noHpInput);
if (
    $nama === '' || strlen($nama) > 100 ||
    !$email || strlen($email) > 100 ||
    strlen($password) < 8 || strlen($password) > 255 ||
    strlen($noTelepon) > 20
) {
    http_response_code(400);
    echo json_encode(['error' => 'Nama, email, nomor telepon, atau password tidak valid.']);
    exit;
}

$koneksi = null;
$stmt = null;
try {
    require_once 'koneksi.php';
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $koneksi->prepare(
        'INSERT INTO users (nama, email, password, no_telepon) VALUES (?, ?, ?, ?)'
    );
    $stmt->bind_param('ssss', $nama, $email, $passwordHash, $noTelepon);
    $stmt->execute();
    $idUser = $stmt->insert_id;
    $stmt->close();
    $koneksi->close();

    http_response_code(201);
    echo json_encode([
        'message' => 'Pendaftaran berhasil.',
        'user' => [
            'id_user' => (int) $idUser,
            'nama' => $nama,
            'email' => $email,
            'role' => 'pengguna',
        ],
    ]);
} catch (mysqli_sql_exception $error) {
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if ($koneksi instanceof mysqli) {
        $koneksi->close();
    }

    if ($error->getCode() === 1062) {
        http_response_code(409);
        echo json_encode(['error' => 'Email sudah terdaftar.']);
        exit;
    }

    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Pendaftaran gagal karena kesalahan server.']);
}
