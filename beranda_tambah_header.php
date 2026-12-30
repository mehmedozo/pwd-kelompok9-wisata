<?php 

require_once "koneksi.php";

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: tambah_header.php");
    exit;
}

// ===== Ambil input =====
$label_kecil = trim($_POST["label_kecil"] ?? "");
$judul_sorot = trim($_POST["judul_sorot"] ?? "");
$judul_utama = trim($_POST["judul_utama"] ?? "");
$foto        = "";   // kosong dulu, diisi saat upload

// ===== Validasi =====
$errors = [];

if(empty($label_kecil)){
    $errors [] = "Label kecil wajib diisi";
}

if(empty($judul_sorot)){
    $errors [] = "Judul sorot wajib diisi";
}

if(empty($judul_utama)){
    $errors [] = "Judul utama wajib diisi";
}

// ===== Upload foto =====
if(empty($_FILES["foto"]["name"]) && empty($errors)){
    $errors [] = "Foto wajib diupload";
}

if(!empty($_FILES["foto"]["name"]) && empty($errors)){
    $tmp       = $_FILES["foto"]["tmp_name"];
    $timestamp = time();
    $nama_baru = $timestamp . "_" . $_FILES["foto"]["name"];
    $tujuan    = "gambar/" . $nama_baru;

    if(move_uploaded_file($tmp, $tujuan)){
        $foto = $nama_baru;
    }else{
        $errors [] = "Gagal mengupload foto";
    }
}

// ===== Insert =====
if(empty($errors)){

    $sql  = "INSERT INTO header (label_kecil, judul_sorot, judul_utama, foto) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if($stmt){
        mysqli_stmt_bind_param($stmt, "ssss", $label_kecil, $judul_sorot, $judul_utama, $foto);

        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: beranda_lihat.php?status=tambah_berhasil");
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
    <title>Tambah Gagal</title>
    <style>
        body { font-family: sans-serif; margin: 40px auto; max-width: 600px; }
        h1 { color: #DE482A; }
        .gagal { background-color: #d4edda; color: #155724; border-left: 5px solid #DE482A; padding: 10px; }
    </style>
</head>
<body>
    <h1>Gagal Menambah Header</h1>
    <div class="gagal">
        <ul>
            <?php foreach($errors as $error) { ?>
                <li><?= htmlspecialchars($error); ?></li>
            <?php } ?>
        </ul>
    </div>
    <p><a href="tambah_header.php">← Kembali ke Form</a></p>
</body>
</html>