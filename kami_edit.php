
<?php 

require_once "koneksi.php";

$id_anggota = $_GET["id"] ?? "";

$sql = "SELECT * FROM anggota WHERE id_anggota = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_anggota);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data_anggota = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$data_anggota){
    die("Data anggota tidak ditemukan");
}
$status = isset($_GET["status"]) ? $_GET["status"]: "";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
</head>
<body>
    <div class="kontainer">
        <div class="nav">
            <a href="kami_lihat.php">Kembali</a>
        </div>
        <h1>Edit Anggota</h1>
        <?php if($status === "update_berhasil") { ?>
        <div class="sukses">Data anggota berhasil diupdate!</div>
        <?php } ?>

        <form action="kami_update.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id_anggota" value="<?= htmlspecialchars($data_anggota["id_anggota"]); ?>">
            <input type="hidden" name="foto" value="<?= htmlspecialchars($data_anggota["foto"]); ?>">


            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data_anggota["nama"]) ?>">

            <label for="peran">Peran &amp; Jabatan</label>
            <input type="text" id="peran" name="peran" value="<?= htmlspecialchars($data_anggota["peran"]) ?>">
            
            <label for="deskripsi_tugas">Deskripsi Tugas</label>
            <input type="text" id="deskripsi_tugas" name="deskripsi_tugas" value="<?= htmlspecialchars($data_anggota["deskripsi_tugas"]) ?>">

            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="<?= htmlspecialchars($data_anggota["email"]); ?>">

            <label for="foto">Foto Anggota</label>
            <input type="file" id="foto" name="foto" accept="image/*">
            <p class="info-foto">Kosongkan jika tidak ingin mengganti foto</p>
            <?php if(!empty($data_anggota["foto"])) { ?>
                <img src="gambar/<?= htmlspecialchars($data_anggota["foto"]); ?>" alt="">
            <?php } ?>

            <button type="submit">Simpan Perubahan</button>
            
        </form>

    </div>
</body>
</html>


<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: kami_lihat.php");
    exit;
}

$id = (int) $_GET['id'];

$query = $koneksi->prepare(
    "SELECT * FROM users WHERE id_user = ?"
);
$query->bind_param("i", $id);
$query->execute();

$result = $query->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data profil tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2>Edit Profil</h2>
    <p>Silakan perbarui informasi profil Anda.</p>

    <form action="kami_proses_update.php" method="POST">

        <input type="hidden" name="id_user"
               value="<?= $data['id_user']; ?>">

        <label>Nama Lengkap</label>
        <input type="text" name="nama"
               value="<?= htmlspecialchars($data['nama']); ?>"
               required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($data['email']); ?>"
               required>

        <label>Nomor Telepon</label>
        <input type="text" name="no_telepon"
               value="<?= htmlspecialchars($data['no_telepon'] ?? ''); ?>">

        <label>Role</label>
        <select name="role">
            <option value="pengguna"
                <?= $data['role'] == 'pengguna' ? 'selected' : ''; ?>>
                Pengguna
            </option>

            <option value="admin"
                <?= $data['role'] == 'admin' ? 'selected' : ''; ?>>
                Admin
            </option>
        </select>

        <div class="button-group">

            <button type="submit" class="btn-edit">
                Simpan Perubahan
            </button>

            <a href="kami_lihat.php" class="btn-back">
                Kembali
            </a>

        </div>

    </form>

</div>

</body>
</html>
>>>>>>> b40b13b3d9c82b7e828dfb3c808676a8d56ec856
