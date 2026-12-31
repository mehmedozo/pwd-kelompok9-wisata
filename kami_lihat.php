<?php 

require_once "koneksi.php";

$status = $_GET["status"] ?? "";

/* ===== AMBIL DATA FOOTER ===== */
$sql_footer    = "SELECT * FROM footer ORDER BY id_footer ASC";
$result_footer = mysqli_query($koneksi, $sql_footer);
$data_footer   = mysqli_fetch_assoc($result_footer);

/* ===== AMBIL DATA ANGGOTA (semua baris) ===== */
$sql_anggota    = "SELECT * FROM anggota ORDER BY id_anggota ASC";
$result_anggota = mysqli_query($koneksi, $sql_anggota);
$jumlah_anggota = mysqli_num_rows($result_anggota);

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami</title>
    <link rel="stylesheet" href="CSS/style.css">

    <style>
        /* ================= TOMBOL ADMIN ================= */
        .grup-tombol-header {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .grup-tombol-footer {
            display: flex;
            gap: 10px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .tombol-admin {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 20px;
            border: 1px solid #ffffff;
            background-color: transparent;
            color: #ffffff;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        .tombol-admin:hover {
            background-color: #ffffff;
            color: #05242b;
        }

        .tombol-tambah {
            background-color: #a3e678;
            color: #05242b;
            border-color: #a3e678;
        }
        .tombol-tambah:hover { background-color: #92d966; color: #05242b; }

        .tombol-edit {
            background-color: #f5c542;
            color: #05242b;
            border-color: #f5c542;
        }
        .tombol-edit:hover { background-color: #e0b22f; color: #05242b; }

        .tombol-hapus {
            background-color: #e05a5a;
            color: #ffffff;
            border-color: #e05a5a;
        }
        .tombol-hapus:hover { background-color: #c64646; color: #ffffff; }

        /* ================= NOTIFIKASI ================= */
        .alert {
            padding: 12px 18px;
            border-radius: 6px;
            margin: 15px auto;
            max-width: 1200px;
            font-weight: bold;
            text-align: center;
        }
        .alert-berhasil {
            background-color: #d4f4d6;
            color: #1b5e20;
            border-left: 5px solid #a3e678;
        }
        .alert-gagal {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 5px solid #e05a5a;
        }

        /* ================= BAGIAN TIM ================= */
        .bagian-tim {
            padding: 60px 0;
        }

        .grid-tim {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .kartu-tim {
            background-color: #ffffff;
            border: 1px solid #dcded8;
            border-radius: 12px;
            overflow: hidden;
        }

        .foto-tim {
            height: 220px;
            width: 100%;
            object-fit: cover;
        }

        .isi-tim {
            padding: 20px;
        }

        .jabatan-tim {
            font-size: 10px;
            font-weight: 700;
            color: #2c7a4b;
            text-transform: uppercase;
        }

        .nama-tim {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin: 4px 0 8px;
        }

        .deskripsi-tim {
            font-size: 12px;
            color: #4f625f;
            margin-bottom: 10px;
        }

        .email-tim {
            font-size: 11.5px;
            color: #2c7a4b;
            font-weight: 600;
        }

        /* ================= TOMBOL AKSI DI KARTU ================= */
        .aksi-kartu {
            display: flex;
            gap: 6px;
            margin-top: 12px;
        }

        .aksi-kartu .tombol-admin {
            font-size: 11px;
            padding: 5px 10px;
        }

        /* ================= PESAN KOSONG ================= */
        .kosong {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            background-color: #f5f9fa;
            border-radius: 8px;
            border: 1px dashed #ccc;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 900px) {
            .grid-tim { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<?php if($status === "hapus_berhasil") { ?>
    <div class="alert alert-berhasil">✓ Data berhasil dihapus</div>
<?php } elseif($status === "hapus_gagal") { ?>
    <div class="alert alert-gagal">✗ Data gagal dihapus</div>
<?php } elseif($status === "tambah_berhasil") { ?>
    <div class="alert alert-berhasil">✓ Data berhasil ditambahkan</div>
<?php } elseif($status === "update_berhasil") { ?>
    <div class="alert alert-berhasil">✓ Data berhasil diperbarui</div>
<?php } elseif($status === "update_gagal") { ?>
    <div class="alert alert-gagal">✗ Data gagal diperbarui</div>
<?php } ?>

<!-- ================= HERO & NAVBAR ================= -->
<header class="hero">
    <nav class="navbar">
        <ul class="menu">
            <li><a href="beranda_lihat.php">Beranda</a></li>
            <li><a href="destinasi_lihat.php">Destinasi</a></li>
            <li><a href="service_lihat.php">Layanan</a></li>
            <li><a href="kami_lihat.php" class="aktif">Tentang Kami</a></li>
        </ul>

        <div class="grup-tombol-header">
            <a href="kami_tambah.php" class="tombol-admin tombol-tambah">+ Tambah Anggota</a>
            <a href="user_lihat.php" class="tombol-admin">Lihat Users</a>
            <a href="login.php" class="tombol-utama">Logout</a>
        </div>
    </nav>
</header>

<!-- ================= BAGIAN TIM ================= -->
<main class="bagian-tim">
    <div class="kontainer">

        <div class="kepala-bagian">
            <div>
                <span class="label-kecil">ANGGOTA KELOMPOK 9</span>
            </div>
        </div>

        <?php if($jumlah_anggota === 0) { ?>

            <div class="kosong">
                Belum ada anggota kelompok. Klik <b>+ Tambah Anggota</b> untuk menambahkan.
            </div>

        <?php } else { ?>

            <div class="grid-tim">
                <?php while($a = mysqli_fetch_assoc($result_anggota)) { ?>
                <div class="kartu-tim">
                    <img class="foto-tim" 
                         src="gambar/<?= htmlspecialchars($a["foto"]); ?>" 
                         alt="<?= htmlspecialchars($a["nama"]); ?>">
                    <div class="isi-tim">
                        <span class="jabatan-tim"><?= htmlspecialchars($a["peran"]); ?></span>
                        <h3 class="nama-tim"><?= htmlspecialchars($a["nama"]); ?></h3>
                        <p class="deskripsi-tim"><?= htmlspecialchars($a["deskripsi_tugas"]); ?></p>
                        <span class="email-tim"><?= htmlspecialchars($a["email"]); ?></span>

                        <!-- Tombol Edit & Hapus per kartu -->
                        <div class="aksi-kartu">
                            <a href="kami_edit.php?id=<?= $a["id_anggota"]; ?>" 
                               class="tombol-admin tombol-edit">Edit</a>
                            <a href="kami_hapus.php?id=<?= $a["id_anggota"]; ?>" 
                               class="tombol-admin tombol-hapus"
                               onclick="return confirm('Yakin ingin menghapus anggota <?= htmlspecialchars($a["nama"]); ?>?')">Hapus</a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>

        <?php } ?>

    </div>
</main>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <div class="kontainer">
        <div class="baris-footer">
            <div>
                <h4 class="judul-kolom">Created By</h4>
                <ul class="daftar-footer">
                    <li><?= htmlspecialchars($data_footer["kampus"] ?? ""); ?></li>
                    <li><?= htmlspecialchars($data_footer["prodi"] ?? ""); ?></li>
                    <li><?= htmlspecialchars($data_footer["kelas"] ?? ""); ?></li>
                </ul>
            </div>

            <div>
                <h4 class="judul-kolom">Kontak Kami</h4>
                <ul class="daftar-footer">
                    <li><?= htmlspecialchars($data_footer["no_telepon"] ?? ""); ?></li>
                    <li><?= htmlspecialchars($data_footer["email"] ?? ""); ?></li>
                    <li><?= htmlspecialchars($data_footer["kelompok_tempat"] ?? ""); ?></li>
                </ul>
            </div>

            <div>
                <h4 class="judul-kolom">Kelola Footer</h4>
                <div class="grup-tombol-footer">
                    <?php if($data_footer) { ?>
                        <a href="beranda_edit_footer.php" class="tombol-admin tombol-edit">Edit</a>
                        <a href="beranda_hapus_footer.php?id=<?= $data_footer["id_footer"]; ?>"
                           class="tombol-admin tombol-hapus"
                           onclick="return confirm('Apakah Anda yakin ingin menghapus footer?')">Hapus</a>
                    <?php } else { ?>
                        <a href="beranda_tambah_footer.php" class="tombol-admin tombol-tambah">+ Tambah</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <div class="hak-cipta">
        &copy; 2026 <?= htmlspecialchars($data_footer["kelompok_tempat"] ?? ""); ?>
    </div>
</footer>

<script src="js/script.js"></script>

</body>
</html>