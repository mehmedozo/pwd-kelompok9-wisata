
<?php
include 'koneksi.php';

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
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
    </style>
</head>
<body>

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

</body>
</html>
