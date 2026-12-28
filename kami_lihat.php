
<?php
include 'koneksi.php';

// Mengambil data pengguna dari database
$query = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Profil Pengguna</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            width: 100%;
            margin: auto;
            padding: 25px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .deskripsi {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .btn-tambah {
            display: inline-block;
            padding: 11px 16px;
            background-color: #0700CC;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .btn-tambah:hover {
            background-color: #050099;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 13px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #0700CC;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f5f5f5;
        }

        .aksi {
            display: flex;
            gap: 7px;
        }

        .btn-edit, .btn-hapus {
            padding: 7px 12px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
            font-size: 13px;
        }

        .btn-edit {
            background-color: #0700CC;
        }

        .btn-hapus {
            background-color: #dc3545;
        }

        .kosong {
            text-align: center;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Data Profil Pengguna</h2>

        <p class="deskripsi">
            Berikut adalah daftar pengguna website wisata.
        </p>

        <a href="tambah_profil.php" class="btn-tambah">
            + Tambah Profil
        </a>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID User</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Nomor Telepon</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    if (mysqli_num_rows($query) > 0) {

                        while ($data = mysqli_fetch_assoc($query)) {
                    ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td><?= $data['id_user']; ?></td>

                        <td>
                            <?= htmlspecialchars($data['nama']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data['email']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data['no_telepon'] ?? '-'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data['role']); ?>
                        </td>

                        <td>
                            <div class="aksi">

                                <a href="kami_edit.php?id=<?= $data['id_user']; ?>"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <a href="kami_hapus.php?id=<?= $data['id_user']; ?>"
                                   class="btn-hapus">
                                    Hapus
                                </a>

                            </div>
                        </td>
                    </tr>

                    <?php
                        }

                    } else {
                    ?>

                    <tr>
                        <td colspan="7" class="kosong">
                            Belum ada data pengguna.
                        </td>
                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
