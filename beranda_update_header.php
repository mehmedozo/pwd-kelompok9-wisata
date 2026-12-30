<?php 
/* 
Nama    : Muhammad Rasyid Ridho Al Fauzi
Kelas   : TI 2B
NPM     : 250202051
*/

require_once "koneksi.php";

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: edit_header.php");
    exit;
}

// ===== Ambil input =====
$id_header   = $_POST["id_header"] ?? "";
$label_kecil = trim($_POST["label_kecil"] ?? "");
$judul_sorot = trim($_POST["judul_sorot"] ?? "");
$judul_utama = trim($_POST["judul_utama"] ?? "");
$foto        = $_POST["foto"] ?? "";

// ===== Validasi =====
$errors = [];

if($id_header === ""){
    $errors [] = "ID header tidak valid";
}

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

// ===== Update =====
if(empty($errors)){
    $sql  = "UPDATE header SET label_kecil=?, judul_sorot=?, judul_utama=?, foto=? WHERE id_header=?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if($stmt){
        mysqli_stmt_bind_param($stmt, "ssssi", $label_kecil, $judul_sorot, $judul_utama, $foto, $id_header);
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: beranda_edit_header.php?status=update_berhasil");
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
    <h1>Gagal Memperbarui Header</h1>
    <div class="gagal">
        <ul>
            <?php foreach($errors as $error) { ?>
                <li><?= htmlspecialchars($error); ?></li>
            <?php } ?>
        </ul>
    </div>
    <p><a href="beranda_edit_header.php?id_header=<?= htmlspecialchars($id_header); ?>">← Kembali ke Form</a></p>
</body>
</html>