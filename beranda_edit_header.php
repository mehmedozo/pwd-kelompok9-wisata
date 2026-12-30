<?php 

require_once "koneksi.php";

$id_header = $_GET["id_header"] ?? "1";

// ==== Ambil Data HEADER ====
$sql_header  = "SELECT * FROM header WHERE id_header = ?";
$stmt_header = mysqli_prepare($koneksi, $sql_header);
mysqli_stmt_bind_param($stmt_header, "i", $id_header);
mysqli_stmt_execute($stmt_header);
$result_header = mysqli_stmt_get_result($stmt_header);
$data_header   = mysqli_fetch_assoc($result_header);
mysqli_stmt_close($stmt_header);

if(!$data_header){
    die("Data header tidak ditemukan");
}

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Header</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f0f4f5;
            color: #05242b;
            margin: 40px auto;
            max-width: 600px;
            padding: 20px;
        }

        .kontainer {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            border-top: 5px solid #05242b;
        }

        .nav {
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #ddd;
        }

        .nav a {
            color: #05242b;
            text-decoration: none;
            font-weight: bold;
            margin-right: 10px;
        }

        .nav a:hover {
            color: #a3e678;
        }

        h1 {
            color: #05242b;
            border-bottom: 3px solid #a3e678;
            padding-bottom: 8px;
        }

        h2 {
            color: #05242b;
            background-color: #eaf5ec;
            padding: 8px 12px;
            border-left: 4px solid #a3e678;
            margin-top: 25px;
        }

        .sukses {
            background-color: #d4f4d6;
            color: #1b5e20;
            border-left: 5px solid #a3e678;
            padding: 10px;
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input:focus {
            outline: none;
            border-color: #05242b;
        }

        .info-foto {
            font-size: 12px;
            color: #666;
            margin: 5px 0;
        }

        img {
            max-width: 150px;
            border-radius: 4px;
            border: 2px solid #05242b;
            margin-top: 8px;
            display: block;
        }

        button {
            margin-top: 20px;
            padding: 10px 25px;
            background-color: #05242b;
            color: #a3e678;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #0a3a45;
        }
    </style>
</head>
<body>

    <div class="kontainer">

        <div class="nav">
            <a href="beranda_lihat.php">Kembali</a>
        </div>

        <h1>Edit Header</h1>

        <?php if($status === "update_berhasil") { ?>
            <div class="sukses">Data header berhasil diupdate!</div>
        <?php } ?>

        <form action="beranda_update_header.php" method="post" enctype="multipart/form-data">

            <h2>Header / Hero Section</h2>

            <input type="hidden" name="id_header" value="<?= $data_header["id_header"]; ?>">
            <input type="hidden" name="foto" value="<?= htmlspecialchars($data_header["foto"]); ?>">

            <label for="label_kecil">Label Kecil</label>
            <input type="text" id="label_kecil" name="label_kecil"
                   value="<?= htmlspecialchars($data_header["label_kecil"]); ?>" required>

            <label for="judul_sorot">Judul Sorot</label>
            <input type="text" id="judul_sorot" name="judul_sorot"
                   value="<?= htmlspecialchars($data_header["judul_sorot"]); ?>" required>

            <label for="judul_utama">Judul Utama</label>
            <input type="text" id="judul_utama" name="judul_utama"
                   value="<?= htmlspecialchars($data_header["judul_utama"]); ?>" required>

            <label for="foto">Foto Background Hero</label>
            <input type="file" id="foto" name="foto" accept="image/*">
            <p class="info-foto">Kosongkan jika tidak ingin mengganti foto</p>
            <?php if(!empty($data_header["foto"])) { ?>
                <img src="gambar/<?= htmlspecialchars($data_header["foto"]); ?>" alt="foto_header">
            <?php } ?>

            <button type="submit">Simpan Perubahan</button>

        </form>

    </div>

</body>
</html>