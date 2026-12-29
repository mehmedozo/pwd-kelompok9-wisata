<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Wisata</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- HERO & NAVBAR -->
<header class="hero">

        <nav class="navbar">
            <ul class="menu">
                <li><a href="beranda.php" class="aktif">Beranda</a></li>
                <li><a href="destinasi.php" >Destinasi</a></li>
                <li><a href="service.php">Layanan</a></li>
                <li><a href="about_us.php">Tentang Kami</a></li>
            </ul>

            <a href="login.php" class="tombol-utama">Login</a>
        </nav>

    <div class="kontainer">

        <div class="teks-hero">
            <span class="label-kecil">JELAJAHI • TEMUKAN • ALAMI</span>
            <h1 class="judul-hero">
                <span class="miring-hijau">Destinasi Pilihan</span>
                di Indonesia
            </h1>
            <a href="destinasi.php" class="tombol-utama">
                Cari Destinasi Wisata
            </a>
        </div>
    </div>
</header>

<!-- DESTINASI UNGGULAN -->
<main class="bagian-destinasi">
    <div class="kontainer">

        <div class="kepala-bagian">
            <span class="label-kecil">Destinasi Unggulan</span>
            <a href="destinasi.php" class="tombol-garis">Lihat Semua Destinasi</a>
        </div>

        <div class="baris-kartu">

            <!-- Bali -->
        <a href="destinasi_detail.php" class="kartu-destinasi latar-bali">
        <h3 class="nama-tempat">Bali, Indonesia</h3>
        <p class="ket-destinasi">Budaya, Pantai, Jelajah Alam</p>
         </a>

        <!-- Labuan Bajo -->
        <a href="destinasi_detail.php" class="kartu-destinasi latar-bajo">
        <h3 class="nama-tempat">Labuan Bajo, Indonesia</h3>
        <p class="ket-destinasi">Jelajah Alam, Legenda</p>
        </a>

        <!-- Borobudur -->
        <a href="destinasi_detail.php" class="kartu-destinasi latar-borobudur">
        <h3 class="nama-tempat">Borobudur, Indonesia</h3>
        <p class="ket-destinasi">Budaya, Sejarah</p>
        </a>

        <!-- Lawang Sewu -->
        <a href="destinasi_detail.php" class="kartu-destinasi latar-sewu">
        <h3 class="nama-tempat">Lawang Sewu, Indonesia</h3>
        <p class="ket-destinasi">Budaya, Sejarah</p>
        </a>
        </div>
    </div>
</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="kontainer">
        <div class="baris-footer">
            <div>
                <h4 class="judul-kolom">Created By</h4>
                <ul class="daftar-footer">
                    <li>Politeknik Negeri Cilacap</li>
                    <li>Diploma 3 Teknik Informatika</li>
                    <li>Kelas TI 2B</li>
                </ul>
            </div>

            <div>
                <h4 class="judul-kolom">Kontak Kami</h4>
                <ul class="daftar-footer">
                    <li>+628765843</li>
                    <li>kelompok9@gmail.com</li>
                    <li>Kelompok 9, Cilacap</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="hak-cipta">
        &copy; 2026 Kelompok 9 Cilacap
    </div>
</footer>

<script src="js/script.js"></script>

</body>
</html>