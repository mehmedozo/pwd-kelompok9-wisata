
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
