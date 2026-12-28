
<?php
include 'koneksi.php';

// Pastikan form dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: tambah_profil.php");
    exit;
}

// Ambil data dari form
$nama          = trim($_POST['nama'] ?? '');
$email         = trim($_POST['email'] ?? '');
$password      = $_POST['password'] ?? '';
$telepon       = trim($_POST['telepon'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

// Validasi data wajib
if ($nama === '' || $email === '' || $password === '') {
    die("Nama, email, dan password wajib diisi.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid.");
}

if (strlen($password) < 8) {
    die("Password minimal 8 karakter.");
}

// Enkripsi password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Upload foto
$foto = NULL;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        die("Upload foto gagal.");
    }

    $folder = "uploads/profil/";

    // Buat folder jika belum ada
    if (!is_dir($folder)) {
        mkdir($folder, 0775, true);
    }

    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];

    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ekstensi, $ekstensi_valid)) {
        die("Format foto harus JPG, JPEG, PNG, atau WEBP.");
    }

    // Validasi bahwa file benar-benar gambar
    if (getimagesize($tmp_file) === false) {
        die("File yang diunggah bukan gambar.");
    }

    $foto = uniqid('profil_') . '.' . $ekstensi;
    $tujuan = $folder . $foto;

    if (!move_uploaded_file($tmp_file, $tujuan)) {
        die("Foto gagal disimpan.");
    }
}

// Simpan data ke database
$query = "INSERT INTO users
          (nama, email, password, no_telepon, alamat, jenis_kelamin, foto, role)
          VALUES (?, ?, ?, ?, ?, ?, ?, 'pengguna')";

$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssss",
    $nama,
    $email,
    $password_hash,
    $telepon,
    $alamat,
    $jenis_kelamin,
    $foto
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: kami_lihat.php?status=berhasil");
    exit;
} else {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal menambahkan profil: " . $error);
}
?>
