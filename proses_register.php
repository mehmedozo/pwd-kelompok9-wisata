<?php 
session_start();
require_once "koneksi.php";
if($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["register"])) {
    header("Location: register.php");
    exit;
}

require_once "koneksi.php";

$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$no_telepon = isset($_POST['no_telepon']) ? trim($_POST['no_telepon']) : '';

$errors = [];
if (empty($nama)) {
    $errors[] = "Nama harus diisi.";
}

if(empty($username)) {
    $errors[] = "Username harus diisi.";
}

if(empty($email)) {
    $errors[] = "Email harus diisi.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

if(empty($password)) {
    $errors[] = "Password harus diisi.";
}elseif(strlen($password) < 6) {
    $errors[] = "Password harus memiliki minimal 6 karakter.";
}

if(empty($no_telepon)) {
    $errors[] = "No Telepon harus diisi.";
} elseif (!ctype_digit($no_telepon)) {
    $errors[] = "No Telepon harus berupa angka.";
}

if(!empty($errors)){
    $_SESSION['notif'] = [
        'tipe' => 'error',
        'pesan' => implode("<br>", $errors)
    ];
    header("Location: register.php");
    exit;
}

$cek = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ? OR email = ?");
mysqli_stmt_bind_param($cek, "ss", $username, $email);
mysqli_stmt_execute($cek);
$result = mysqli_stmt_get_result($cek);

if(mysqli_num_rows($result) > 0) {
    mysqli_stmt_close($cek);
    $_SESSION['notif'] = [
        'tipe' => 'error',
        'pesan' => "Username atau email sudah digunakan. Silahkan gunakan yang lain."
    ];
    header("Location: register.php");
    exit;
}
mysqli_stmt_close($cek);

$hash_password = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (nama, username, email, password, no_telepon) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "sssss", $nama, $username, $email, $hash_password, $no_telepon);

if(mysqli_stmt_execute($stmt)){
    $_SESSION['notif'] = [
        'tipe' => 'sukses',
        'pesan' => "Registrasi berhasil. Silahkan login."
    ];
    header("Location: register.php");
    exit;
}else{
    $_SESSION['notif'] = [
        'tipe' => 'error',
        'pesan' => "Terjadi kesalahan saat registrasi: " . mysqli_stmt_error($stmt)
    ];
    header("Location: register.php");
    exit;
}





?>