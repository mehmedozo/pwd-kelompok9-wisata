<?php 
/* 
Nama    : Muhammad Rasyid Ridho Al Fauzi
Kelas   : TI 2B
NPM     : 250202051
*/

require_once "koneksi.php";

// ===== PERBAIKAN: $id_footer di-assign dari GET =====
$id_footer = $_GET["id_footer"] ?? "1";

// ===== Ambil Data FOOTER =====
$sql_footer  = "SELECT * FROM footer WHERE id_footer = ?";
$stmt_footer = mysqli_prepare($koneksi, $sql_footer);
mysqli_stmt_bind_param($stmt_footer, "i", $id_footer);
mysqli_stmt_execute($stmt_footer);
$result_footer = mysqli_stmt_get_result($stmt_footer);
$data_footer   = mysqli_fetch_assoc($result_footer);
mysqli_stmt_close($stmt_footer);

if(!$data_footer){
    die("Data footer tidak ditemukan");
}

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Footer</title>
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
        input[type="email"] {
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

        <h1>Edit Footer</h1>

        <?php if($status === "update_berhasil") { ?>
            <div class="sukses">Data footer berhasil diupdate!</div>
        <?php } ?>

        <form action="beranda_update_footer.php" method="post">

            <h2>Footer</h2>

            <input type="hidden" name="id_footer" value="<?= $data_footer["id_footer"]; ?>">

            <label for="kampus">Kampus</label>
            <input type="text" id="kampus" name="kampus" value="<?= htmlspecialchars($data_footer["kampus"]); ?>" required>

            <label for="prodi">Program Studi</label>
            <input type="text" id="prodi" name="prodi" value="<?= htmlspecialchars($data_footer["prodi"]); ?>" required>

            <label for="kelas">Kelas</label>
            <input type="text" id="kelas" name="kelas" value="<?= htmlspecialchars($data_footer["kelas"]); ?>" required>

            <label for="no_telepon">No Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" value="<?= htmlspecialchars($data_footer["no_telepon"]); ?>" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($data_footer["email"]); ?>" required>

            <label for="kelompok_tempat">Kelompok &amp; Tempat</label>
            <input type="text" id="kelompok_tempat" name="kelompok_tempat" value="<?= htmlspecialchars($data_footer["kelompok_tempat"]); ?>" required>

            <button type="submit">Simpan Perubahan</button>

        </form>

    </div>

</body>
</html>