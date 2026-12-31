<?php 

require_once "koneksi.php";

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: kami_edit.php");
    exit;
}

// ==== Ambil Data input ====
$id = $_POST["id_anggota"] ?? "";
$nama = trim($_POST["nama"] ?? "");
$peran = trim($_POST["peran"] ?? "") ;
$deskripsi = trim($_POST["deskripsi_tugas"] ?? "") ;
$email = trim($_POST["email"] ?? "") ;
$foto = $_POST["foto"] ?? "";

$errors = [];

if($id === ""){
    $errors [] = "ID anggota tidak valid";
}

if(empty($nama)){
    $errors [] = "Nama wajib diisi";
}

if(empty($peran)){
    $errors [] = "Peran / Jabatan anggota wajib diisi";
}

if(empty($deskripsi)){
    $errors [] = "Deskripsi tugas wajib diisi";
}

if(empty($email)){
    $errors [] = "Email anggota wajib diisi";
}

if(!empty($_FILES["foto"]["name"]) && empty($errors)){
    $tmp        = $_FILES["foto"]["tmp_name"];
    $timestamp  = time();
    $nama_baru  = $timestamp . "_" . $_FILES["foto"]["name"];
    $tujuan     = "gambar/" . $nama_baru;

    if(move_uploaded_file($tmp, $tujuan)){
        $foto = $nama_baru;
    }else{
        $errors [] = "Gagal memperbarui foto";
    }
}

// === Update Data ===
if(empty($errors)){
    $sql = "UPDATE anggota SET nama=?, peran=?, deskripsi_tugas=?, email=?, foto=? WHERE id_anggota= ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if($stmt){
        mysqli_stmt_bind_param($stmt, "ssssssi", $nama, $peran, $deskripsi, $email, $id);
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: kami_edit.php?status=update_berhasil");
            exit;
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($koneksi);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Gagal</title>
    <style>
        body { font-family: sans-serif; margin: 40px auto; max-width: 600px; }
        h1 { color: #DE482A; }
        .gagal { background-color: #d4edda; color: #155724; border-left: 5px solid #DE482A; padding: 10px; }
    </style>
</head>
<body>
    <h1>Gagal Memperbarui Data Anggota</h1>
    <div class="gagal">
        <ul>
            <?php foreach($errors as $error) { ?>
                <li><?= htmlspecialchars($error); ?></li>
            <?php } ?>
        </ul>
    </div>
    <p><a href="kami_edit.php?id=<?= htmlspecialchars($id); ?>">← Kembali ke Form</a></p>
</body>
</html>