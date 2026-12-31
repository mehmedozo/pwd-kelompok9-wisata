
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = (int) $_POST['id_user'];
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $telepon = trim($_POST['no_telepon']);
    $role = $_POST['role'];

    if ($id <= 0 || $nama == '' || $email == '') {
        die("Data tidak boleh kosong.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid.");
    }

    if (!in_array($role, ['admin', 'pengguna'])) {
        die("Role tidak valid.");
    }

    $query = $koneksi->prepare(
        "UPDATE users
         SET nama = ?, email = ?, no_telepon = ?, role = ?
         WHERE id_user = ?"
    );

    $query->bind_param(
        "ssssi",
        $nama,
        $email,
        $telepon,
        $role,
        $id
    );

    try {
        $query->execute();

        header("Location: kami_lihat.php?pesan=update_berhasil");
        exit;

    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            die("Email sudah digunakan oleh pengguna lain.");
        }

        die("Gagal memperbarui data profil.");
    }

} else {
    header("Location: kami_lihat.php");
    exit;
}
?>
