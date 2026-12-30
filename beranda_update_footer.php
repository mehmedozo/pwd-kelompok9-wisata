<?php 

require_once "koneksi.php";

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: edit_footer.php");
    exit;
}

// ===== Ambil input =====
$id_footer       = $_POST["id_footer"] ?? "";
$kampus          = trim($_POST["kampus"] ?? "");
$prodi           = trim($_POST["prodi"] ?? "");
$kelas           = trim($_POST["kelas"] ?? "");
$no_telepon      = trim($_POST["no_telepon"] ?? "");
$email           = trim($_POST["email"] ?? "");
$kelompok_tempat = trim($_POST["kelompok_tempat"] ?? "");

// ===== Validasi =====
$errors = [];

if($id_footer === ""){
    $errors [] = "ID footer tidak valid";
}

if(empty($kampus)){
    $errors [] = "Kampus wajib diisi";
}

if(empty($prodi)){
    $errors [] = "Program studi wajib diisi";
}

if(empty($kelas)){
    $errors [] = "Kelas wajib diisi";
}

if(empty($no_telepon)){
    $errors [] = "No telepon wajib diisi";
}

if(empty($email)){
    $errors [] = "Email wajib diisi";
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $errors [] = "Format email tidak valid";
}

if(empty($kelompok_tempat)){
    $errors [] = "Kelompok & tempat wajib diisi";
}

// ===== Update =====
if(empty($errors)){
    $sql  = "UPDATE footer SET kampus=?, prodi=?, kelas=?, no_telepon=?, email=?, kelompok_tempat=? WHERE id_footer=?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if($stmt){
        mysqli_stmt_bind_param($stmt, "ssssssi", $kampus, $prodi, $kelas, $no_telepon, $email, $kelompok_tempat, $id_footer);
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: beranda_edit_footer.php?status=update_berhasil");
            exit;
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($koneksi);
}

// ===== Halaman gagal =====
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Gagal</title>
    <style>
        body { font-family: sans-serif; margin: 40px auto; max-width: 600px; }
        h1 { color: #DE482A; }
        .gagal { background-color: #d4edda; color: #155724; border-left: 5px solid #DE482A; padding: 10px; }
    </style>
</head>
<body>
    <h1>Gagal Memperbarui Footer</h1>
    <div class="gagal">
        <ul>
            <?php foreach($errors as $error) { ?>
                <li><?= htmlspecialchars($error); ?></li>
            <?php } ?>
        </ul>
    </div>
    <p><a href="beranda_edit_footer.php?id_footer=<?= htmlspecialchars($id_footer); ?>">← Kembali ke Form</a></p>
</body>
</html>