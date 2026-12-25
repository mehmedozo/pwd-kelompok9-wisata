<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Wisata</title>
    <link rel="stylesheet" href="CSS/style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: sans-serif;
            background-color: #05242b;
            color: #ffffff;
            line-height: 1.5;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        .kontainer {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .tombol-utama {
            display: inline-block;
            background-color: #a3e678;
            color: #05242b;
            font-size: 14px;
            font-weight: bold;
            padding: 10px 22px;
            border-radius: 30px;
            border: none;
            cursor: pointer;
        }

        .tombol-utama:hover {
            background-color: #92d966;
        }

        .tombol-garis {
            display: inline-block;
            background-color: transparent;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            padding: 9px 18px;
            border-radius: 30px;
            border: 1px solid #ffffff;
            cursor: pointer;
        }

        .label-kecil {
            display: block;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #a3e678;
            margin-bottom: 8px;
        }

        .hero {
            background-color: #08353f;
            background-image: url(gambar/candi_prambanan.jpeg);
            background-size: cover;
            background-position: center;
            padding-bottom: 80px;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 0;
        }

        .menu {
            display: flex;
            gap: 20px;
            font-size: 14px;
        }

        .menu a:hover, .menu a.aktif {
            color: #a3e678;
        }

        .teks-hero {
            max-width: 480px;
            margin-top: 70px;
        }

        .judul-hero {
            font-family: sans-serif;
            font-size: 48px;
            line-height: 1.15;
            margin-bottom: 16px;
        }

        .miring-hijau {
            font-style: italic;
            color: #a3e678;
            display: block;
        }

        .paragraf-hero {
            font-size: 14px;
            color: #dddddd;
            margin-bottom: 24px;
            max-width: 360px;
        }

        .bagian-destinasi {
            background-color: #05242b;
            padding: 60px 0;
        }

        .kepala-bagian {
            text-align: center;
            margin-bottom: 35px;
        }

        .judul-bagian {
            font-family: sans-serif;
            font-size: bold;
            margin-bottom: 8px;
        }


        .baris-kartu {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .kartu-destinasi {
            height: 280px;
            border-radius: 12px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            background-size: cover;
            background-position: center;
            background-color: #333;
            position: relative;
            overflow: hidden;
        }

        .nama-tempat {
            font-family: sans-serif;
            font-size: 18px;
            margin-bottom: 4px;
        }

        .ket-destinasi {
            font-size: 12px;
            font-weight: bold;
            color: #dddddd;
        }

        .latar-bali {
            background-image: url(gambar/bali.jpeg);
        }

        .labuan-bajo {
            background-image: url(gambar/labuan_bajo.jpeg);
        }

        .latar-borobudur {
            background-image: url(gambar/candi_borobudur.jpeg);
        }

        .latar-sewu {
            background-image: url(gambar/lawang_sewu.jpeg);
        }
        
        .bagian-kategori {
            background-color: #f5f5ef;
            color: #05242b;
            padding: 60px 0;
        }

        .judul-kolom {
            color: #ffffff;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .footer {
            background-color: #05242b;
            padding: 50px 0 20px;
            font-size: 12px;
            color: #cccccc;
        }

        
        .baris-footer {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid #1e4b54;
        }

        .daftar-footer li {
            margin-bottom: 6px;
        }

        .daftar-footer a:hover{
            color: #a3e678;
        }

        .hak-cipta {
            text-align: center;
            padding-top: 18px;
            font-size: 12px;
            color: #888888;
        }

        @media (max-width: 900px){
            .menu {
                display: none;
            }

            .baris-kartu {
                grid-template-columns: repeat(2,1fr);
            }
        }

        @media (max-width: 600px){
            .judul-hero {
                font-size: 36px;
            }
            .baris-kartu {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Hero & Navbar-->
    <header class="hero">
        <div class="kontainer">

            <!-- Navigasi-->
             <nav class="navbar">
                <ul class="menu">
                    <li><a href="beranda.php" class="aktif">Beranda</a></li>
                    <li><a href="destinasi.php">Destinasi</a></li>
                    <li><a href="services.php">Layanan</a></li>
                    <li><a href="about_us.php">Tentang Kami</a></li>
                </ul>

                <a href="login.php" class="tombol-utama">Login</a>
             </nav>

            <!-- Teks Hero -->
             <div class="teks-hero">
                <span class="label-kecil">JELAJAHI • TEMUKAN • PENGALAMAN</span>
                <h1 class="judul-hero">
                    <span class="miring-hijau">Petualanganmu</span>  
                    Siap Menanti
                </h1>
                <a href="" class="tombol-utama">Cari Destinasi Wisata</a>
             </div>
        </div>
    </header>

    <section class="bagian-destinasi">
        <div class="kontainer">

            <div class="kepala-bagian">
                <span class="label-kecil">Destinasi Unggulan</span>
                <a href="" class="tombol-garis">Lihat Semua Destinasi</a>
            </div>

            <div class="baris-kartu">
            <!-- Bali -->
             <div class="kartu-destinasi latar-bali">   
                    <h3 class="nama-tempat">Bali, Indonesia</h3>
                    <p class="ket-destinasi">Budaya, Pantai, Jelajah Alam</p>
             </div>

            <!-- Labuan Bajo -->
             <div class="kartu-destinasi labuan-bajo">  
                    <h3 class="nama-tempat">Labuan Bajo, Indonesia</h3>
                    <p class="ket-destinasi">Jelajah Alam, Legenda</p>
             </div>

             <!-- Borobudur -->
             <div class="kartu-destinasi latar-borobudur">
                    <h3 class="nama-tempat">Borobudur, Indonesia</h3>
                    <p class="ket-destinasi">Budaya, Sejarah </p>
             </div>

             <!-- Lawang Sewu -->
             <div class="kartu-destinasi latar-sewu">  
                    <h3 class="nama-tempat">Lawang Sewu, Indonesia</h3>
                    <p class="ket-destinasi">Budaya, Sejarah </p>
             </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="kontainer">
            <div class="baris-footer">
                <!-- Kolom 1 -->
                <div>
                <h4 class="judul-kolom">Created By</h4>
                <ul class="daftar-footer">
                    <li>Politeknik Negeri Cilacap</li>
                    <li>Diploma 3 Teknik Informatika</li>
                    <li>Kelas TI 2B</li>
                </ul>
                </div>

                <!-- Kolom 2 -->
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
</body>
</html>