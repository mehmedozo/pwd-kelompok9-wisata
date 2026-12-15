<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['error' => 'Metode harus POST.']);
    exit;
}

$emailInput = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($emailInput) || !is_string($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email atau password tidak valid.']);
    exit;
}

$email = filter_var(trim($emailInput), FILTER_VALIDATE_EMAIL);
if (!$email || $password === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Email atau password tidak valid.']);
    exit;
}

$koneksi = null;
$stmt = null;
try {
    require_once 'koneksi.php';
    $stmt = $koneksi->prepare(
        'SELECT id_user, nama, password, role FROM users WHERE email = ? LIMIT 1'
    );
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $koneksi->close();

    if (!$user || !password_verify($password, $user['password'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Email atau password salah.']);
        exit;
    }
} catch (mysqli_sql_exception $error) {
    if ($stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    if ($koneksi instanceof mysqli) {
        $koneksi->close();
    }
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Login gagal karena kesalahan server.']);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_regenerate_id(true);
$_SESSION['id_user'] = (int) $user['id_user'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['role'] = $user['role'];

echo json_encode([
    'message' => 'Login berhasil.',
    'user' => [
        'id_user' => (int) $user['id_user'],
        'nama' => $user['nama'],
        'role' => $user['role'],
    ],
]);
