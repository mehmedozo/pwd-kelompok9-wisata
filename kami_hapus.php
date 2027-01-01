
<?php
include 'koneksi.php';

<<<<<<< HEAD
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $foto = NULL;

    if (!empty($_FILES['foto']['name'])) {
        $folder = 'uploads/profil/';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $ekstensi = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $ekstensi_valid)) {
            die("Format foto harus JPG, JPEG, PNG, atau WEBP.");
        }

        $nama_foto = uniqid('profil_') . '.' . $ekstensi;
        $tujuan = $folder . $nama_foto;

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan)) {
            die("Gagal mengupload foto.");
        }

        $foto = $nama_foto;
    }

    $query = "INSERT INTO users
        (nama, email, password, no_telepon, alamat, jenis_kelamin, foto, role)
        VALUES (?, ?, ?, ?, ?, ?, ?, 'pengguna')";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $nama,
        $email,
        $password,
        $telepon,
        $alamat,
        $jenis_kelamin,
        $foto
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: kami_lihat.php?status=berhasil");
        exit;
    } else {
        echo "Gagal menambahkan profil: " . mysqli_stmt_error($stmt);
    }
}
=======
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = (int) $_POST['id_user'];

    $query = $koneksi->prepare(
        "DELETE FROM users WHERE id_user = ?"
    );

    $query->bind_param("i", $id);
    $query->execute();

    if ($query->affected_rows > 0) {
        header("Location: kami_lihat.php?pesan=hapus_berhasil");
        exit;
    } else {
        die("Data profil tidak ditemukan atau gagal dihapus.");
    }
}

if (!isset($_GET['id'])) {
    header("Location: kami_lihat.php");
    exit;
}

$id = (int) $_GET['id'];

$query = $koneksi->prepare(
    "SELECT id_user, nama, email FROM users WHERE id_user = ?"
);

$query->bind_param("i", $id);
$query->execute();

$result = $query->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data profil tidak ditemukan.");
}
>>>>>>> b40b13b3d9c82b7e828dfb3c808676a8d56ec856
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
<<<<<<< HEAD
    <title>Tambah Profil</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f4f7;
            padding: 40px 20px;
        }
        .container {
            max-width: 450px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
        }
        input, select, textarea {
            width: 100%;
            padding: 11px;
            margin: 8px 0 18px;
            box-sizing: border-box;
        }
        button, .back {
            padding: 12px;
            background: #0700CC;
            color: white;
            border: none;
            text-decoration: none;
            cursor: pointer;
        }
=======
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Profil</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .konfirmasi {
            max-width: 450px;
            margin: 80px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .konfirmasi p {
            margin: 15px 0;
            color: #555;
        }

        .btn-hapus {
            background: #dc3545;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-batal {
            display: inline-block;
            background: #0700CC;
            color: white;
            padding: 12px 18px;
            border-radius: 5px;
            text-decoration: none;
        }
>>>>>>> b40b13b3d9c82b7e828dfb3c808676a8d56ec856
    </style>
</head>
<body>

<<<<<<< HEAD
<div class="container">
    <h2>Tambah Profil</h2>
    <p>Silakan isi informasi profil baru Anda.</p>

   <form action="kami_proses_tambah.php" method="POST" enctype="multipart/form-data">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required minlength="8">

        <label>Nomor Telepon</label>
        <input type="text" name="telepon" required>

        <label>Alamat</label>
        <textarea name="alamat" required></textarea>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="">Pilih jenis kelamin</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label>Foto Profil</label>
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">

        <button type="submit" name="tambah">
            Tambah Profil
        </button>

        <a href="kami_lihat.php" class="back">Kembali</a>

    </form>
</div>
=======
    <div class="konfirmasi">

        <h2>Hapus Profil</h2>

        <p>Apakah kamu yakin ingin menghapus profil berikut?</p>

        <p><strong>Nama:</strong>
            <?= htmlspecialchars($data['nama']); ?>
        </p>

        <p><strong>Email:</strong>
            <?= htmlspecialchars($data['email']); ?>
        </p>

        <p style="color: red;">
            Data yang dihapus tidak dapat dikembalikan.
        </p>

        <form method="POST" action="kami_hapus.php">
            <input type="hidden" name="id_user"
                   value="<?= $data['id_user']; ?>">

            <button type="submit" class="btn-hapus">
                Ya, Hapus Profil
            </button>

            <a href="kami_lihat.php" class="btn-batal">
                Batal
            </a>
        </form>

    </div>
>>>>>>> b40b13b3d9c82b7e828dfb3c808676a8d56ec856

</body>
</html>
