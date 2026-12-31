<<<<<<< HEAD
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanderly Travel & Tours</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- HEADER -->
    <header>
        <h1>Wanderly</h1>
        <p>TRAVEL & TOURS</p>

        <!-- NAVIGASI -->
        <nav>
            <a href="#home">Home</a> |
            <a href="#destinations">Destinations</a> |
            <a href="#about">About</a> |
            <a href="#services">Services</a> |
            <a href="#packages">Packages</a> |
            <a href="#blog">Blog</a> |
            <a href="#contact">Contact</a>
        </nav>
    </header>

    <main>

        <!-- HOME -->
        <section id="home">
            <p>EXPLORE - DISCOVER - EXPERIENCE</p>

            <h2>Your Next Adventure Awaits</h2>

            <p>
                From breathtaking landscapes to vibrant cultures,
                we create unforgettable travel experiences just for you.
            </p>

            <a href="#destinations">Explore Destinations</a>

            <figure>
                <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=800"
                     alt="Pemandangan alam">
                <figcaption>Travel More, Worry Less</figcaption>
            </figure>
        </section>

        <hr>

        <!-- DESTINATIONS -->
        <section id="destinations">
            <p>TOP DESTINATIONS</p>

            <h2>Hidden Gems Around the World</h2>

            <p>
                From tropical beaches to historic cities,
                discover extraordinary places that will leave you inspired.
            </p>

            <article>
                <h3>Bali, Indonesia</h3>
                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400"
                     alt="Bali">
                <p>Beaches, Culture, Adventure</p>
                <a href="#pemesanan">View Destination</a>
            </article>

            <article>
                <h3>Costa Rica</h3>
                <img src="https://images.unsplash.com/photo-1448375240586-882707db888b?w=400"
                     alt="Costa Rica">
                <p>Nature, Wildlife, Adventure</p>
                <a href="#pemesanan">View Destination</a>
            </article>

            <article>
                <h3>Machu Picchu, Peru</h3>
                <img src="https://images.unsplash.com/photo-1526392060635-9d6019884377?w=400"
                     alt="Machu Picchu">
                <p>History, Culture, Adventure</p>
                <a href="#pemesanan">View Destination</a>
            </article>

            <article>
                <h3>Bora Bora</h3>
                <img src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?w=400"
                     alt="Bora Bora">
                <p>Luxury, Relaxation, Romance</p>
                <a href="#pemesanan">View Destination</a>
            </article>

            <p>
                <a href="#destinations">View All Destinations</a>
            </p>
        </section>

        <hr>

        <!-- PACKAGES -->
        <section id="packages">
            <p>PLAN YOUR TRIP</p>

            <h2>Take the Trip</h2>

            <h3>You've Always Dreamed Of</h3>

            <p>
                Whether you're seeking adventure, relaxation,
                or cultural experiences, we have the perfect journey for you.
            </p>

            <article>
                <h3>Adventure</h3>
                <img src="https://images.unsplash.com/photo-1551632811-561732d1e306?w=400"
                     alt="Adventure">
                <p>Thrilling journeys for adrenaline seekers.</p>
                <a href="#pemesanan">Choose Adventure</a>
            </article>

            <article>
                <h3>Relaxation</h3>
                <img src="https://images.unsplash.com/photo-1510414842594-a61c69b5ae57?w=400"
                     alt="Relaxation">
                <p>Beach escapes and peaceful getaways.</p>
                <a href="#pemesanan">Choose Relaxation</a>
            </article>

            <article>
                <h3>Culture</h3>
                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400"
                     alt="Culture">
                <p>Immerse yourself in local traditions and heritage.</p>
                <a href="#pemesanan">Choose Culture</a>
            </article>
        </section>

        <hr>

        <!-- PEMESANAN -->
        <section id="pemesanan">
            <h2>Plan Your Trip</h2>

            <p>Silakan isi formulir untuk melakukan pemesanan perjalanan.</p>

            <form action="#" method="post">

                <label for="nama">Nama Lengkap:</label><br>
                <input type="text" id="nama" name="nama" required>
                <br><br>

                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" required>
                <br><br>

                <label for="destinasi">Pilih Destinasi:</label><br>
                <select id="destinasi" name="destinasi">
                    <option value="">-- Pilih Destinasi --</option>
                    <option value="Bali">Bali</option>
                    <option value="Costa Rica">Costa Rica</option>
                    <option value="Machu Picchu">Machu Picchu</option>
                    <option value="Bora Bora">Bora Bora</option>
                </select>
                <br><br>

                <label for="tanggal">Tanggal Perjalanan:</label><br>
                <input type="date" id="tanggal" name="tanggal">
                <br><br>

                <label for="jumlah">Jumlah Peserta:</label><br>
                <input type="number" id="jumlah" name="jumlah" min="1">
                <br><br>

                <label for="pesan">Pesan Tambahan:</label><br>
                <textarea id="pesan" name="pesan" rows="4"></textarea>
                <br><br>

                <button type="submit">Kirim Pemesanan</button>
                <button type="reset">Reset</button>

            </form>
        </section>

        <hr>

        <!-- BLOG / NEWSLETTER -->
        <section id="blog">
            <h2>Get More Travel Inspiration</h2>

            <p>
                Subscribe to our newsletter for exclusive deals,
                travel tips and more.
            </p>

            <form action="#" method="post">
                <label for="newsletter">Your Email Address:</label>

                <input type="email" id="newsletter"
                       name="newsletter"
                       placeholder="Masukkan email">

                <button type="submit">Join Now</button>
            </form>
        </section>

        <hr>

        <!-- SERVICES -->
        <section id="services">
            <h2>Our Services</h2>

            <article>
                <h3>Trusted Trips</h3>
                <p>Safe, secure and reliable travel.</p>
            </article>

            <article>
                <h3>Best Price</h3>
                <p>Great value for your money.</p>
            </article>

            <article>
                <h3>Expert Guides</h3>
                <p>Local experts, real experiences.</p>
            </article>

            <article>
                <h3>24/7 Support</h3>
                <p>We're here whenever you need us.</p>
            </article>

            <article>
                <h3>Sustainable Travel</h3>
                <p>Better for you, better for the planet.</p>
            </article>
        </section>

        <hr>

        <!-- ABOUT -->
        <!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami - Wanderly</title>

  <!-- Font dari Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">

  <style>
    /* ================= PENGATURAN DASAR ================= */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: #f5f5ef;
      color: #0d2d2a;
      line-height: 1.5;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    ul {
      list-style: none;
    }

    img {
      max-width: 100%;
      display: block;
    }

    .wadah {
      width: 100%;
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* ================= TOMBOL & LABEL ================= */
    .label-kecil {
      display: block;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      color: #a3e678;
      margin-bottom: 8px;
    }

    .label-hijau-tua {
      color: #2c7a4b;
    }

    .tombol-utama {
      display: inline-block;
      background-color: #a3e678;
      color: #05242b;
      font-size: 14px;
      font-weight: 700;
      padding: 10px 22px;
      border-radius: 25px;
      border: none;
      cursor: pointer;
    }

    .tombol-utama:hover {
      background-color: #92d966;
    }

    .tombol-gelap {
      display: inline-block;
      background-color: #05242b;
      color: #ffffff;
      font-size: 13px;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 25px;
      border: none;
      cursor: pointer;
    }

    /* ================= BAGIAN ATAS (HERO & NAVIGASI) ================= */
    .bagian-atas {
      background-color: #08353f;
      color: #ffffff;
      padding-bottom: 70px;
    }

    .navigasi {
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

    .menu a:hover,
    .menu a.aktif {
      color: #a3e678;
    }

    .teks-utama {
      max-width: 520px;
      margin-top: 55px;
    }

    .judul-besar {
      font-family: 'Playfair Display', serif;
      font-size: 44px;
      line-height: 1.15;
      margin-bottom: 16px;
    }

    .teks-miring {
      font-style: italic;
      color: #a3e678;
    }

    .deskripsi-banner {
      font-size: 14px;
      color: #dddddd;
    }



    /* ================= BAGIAN TIM ================= */
    .bagian-tim {
      padding: 60px 0;
    }

    .kepala-bagian {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-bottom: 30px;
      gap: 20px;
      flex-wrap: wrap;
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

    /* Kotak Info Perusahaan */
    .kotak-info-perusahaan {
      background-color: #ffffff;
      border: 1px solid #dcded8;
      border-radius: 12px;
      padding: 24px;
      margin-top: 28px;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      font-size: 12px;
    }

    .isi-perusahaan strong {
      display: block;
      font-size: 13px;
      margin-bottom: 2px;
      color: #05242b;
    }

    .isi-perusahaan span {
      font-size: 11px;
      color: #5b6b69;
    }

    /* ================= KAKI HALAMAN (FOOTER) ================= */
    .kaki-halaman {
      background-color: #05242b;
      color: #cccccc;
      padding: 50px 0 20px;
      font-size: 12px;
    }

    .baris-kaki {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 30px;
      padding-bottom: 30px;
      border-bottom: 1px solid #1e4b54;
    }

    .judul-kolom {
      color: #ffffff;
      font-size: 14px;
      margin-bottom: 12px;
    }

    .daftar-kaki li {
      margin-bottom: 6px;
    }

    .hak-cipta {
      text-align: center;
      padding-top: 18px;
      font-size: 12px;
      color: #888888;
    }

    /* ================= TAMPILAN HP / TABLET ================= */
    @media (max-width: 900px) {
      .menu {
        display: none;
      }

      .grid-tim {
        grid-template-columns: 1fr;
      }

      .kotak-info-perusahaan {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 600px) {
      .judul-besar {
        font-size: 34px;
      }

      .grid-statistik,
      .grid-keunggulan,
      .kotak-info-perusahaan {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- ================= BAGIAN ATAS (HERO & NAVIGASI) ================= -->
  <header class="bagian-atas">
    <div class="wadah">

      <nav class="navigasi">
        <ul class="menu">
          <li><a href="beranda.php">Beranda</a></li>
          <li><a href="destinasi.php">Destinasi</a></li>
          <li><a href="service.php">Layanan</a></li>
          <li><a href="about_us.php" class="aktif">Tentang Kami</a></li>
        </ul>

        <a href="login.php" class="tombol-utama">Login</a>
      </nav>

      <div class="teks-utama">
        <span class="label-kecil">TENTANG WANDERLY - SEJAK 2016</span>
        <h1 class="judul-besar">
          Teman Perjalanan Cerdas untuk <span class="teks-miring">Wisata Bermakna</span>
        </h1>
        <p class="deskripsi-banner">
          Wanderly adalah platform penemuan destinasi dan perencanaan perjalanan yang menghubungkan wisatawan dengan pengalaman lokal terverifikasi, paket transparan, dan dukungan penuh.
        </p>
      </div>
    </div>
  </header>

  <!-- ================= BAGIAN TIM ================= -->
  <section class="bagian-tim">
    <div class="wadah">
      <div class="kepala-bagian">
        <div>
          <span class="label-kecil label-hijau-tua">MANAJEMEN &amp; KEPEMIMPINAN</span>
          <h2 class="judul-bagian">Kenali Pengelola Platform</h2>
        </div>
        <a href="service.php" class="tombol-gelap">Lihat Layanan Kami</a>
      </div>

      <div class="grid-tim">
        <div class="kartu-tim">
          <img class="foto-tim" src="" alt="foto-rasyid">
          <div class="isi-tim">
            <span class="jabatan-tim">PROJECT MANAGER</span>
            <h3 class="nama-tim">Muhammad Rasyid RA</h3>
            <p class="deskripsi-tim">Mengawasi strategi platform, kurasi destinasi, dan kemitraan perhotelan global.</p>
            <span class="email-tim">mehmedozo@github.com</span>
          </div>
        </div>

        <div class="kartu-tim">
          <img class="foto-tim" src="pwd-kelompok9-wisata/gambar/foto-fatur.png" alt="foto-fatur">
          <div class="isi-tim">
            <span class="jabatan-tim">ANGGOTA</span>
            <h3 class="nama-tim">Fatkhur RA</h3>
            <p class="deskripsi-tim">Memimpin standar keselamatan lapangan, logistik ekspedisi, dan jaringan pemandu.</p>
            <span class="email-tim">fatur-rokhman-abdillah-cmd@github.com</span>
          </div>
        </div>

        <div class="kartu-tim">
          <img class="foto-tim" src="pwd-kelompok9-wisata/gambar/foto-hilmi.png" alt="foto-hilmi">
          <div class="isi-tim">
            <span class="jabatan-tim">ANGGOTA</span>
            <h3 class="nama-tim">Hilmi Dzaki W</h3>
            <p class="deskripsi-tim">Mengelola program wisata berbasis komunitas, lokakarya pengrajin, dan kualitas tamu.</p>
            <span class="email-tim">hlmidzkii@github.com</span>
          </div>
        </div>

         <div class="kartu-tim">
          <img class="foto-tim" src="pwd-kelompok9-wisata/gambar/webcam-toy-photo4.jpg" alt="foto-rezon">
          <div class="isi-tim">
            <span class="jabatan-tim">ANGGOTA</span>
            <h3 class="nama-tim">Rezon Airisyafalah R</h3>
            <p class="deskripsi-tim">Mengelola program wisata berbasis komunitas, lokakarya pengrajin, dan kualitas tamu.</p>
            <span class="email-tim">ogepganteng@github.com</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= KAKI HALAMAN (FOOTER) ================= -->
  <footer class="kaki-halaman">
    <div class="wadah">
      <div class="baris-kaki">
        <div>
          <h4 class="judul-kolom">Created By</h4>
          <ul class="daftar-kaki">
            <li>Politeknik Negeri Cilacap</li>
            <li>Diploma 3 Teknik Informatika</li>
            <li>Kelas TI 2B</li>
          </ul>
        </div>

        <div>
          <h4 class="judul-kolom">Kontak Kami</h4>
          <ul class="daftar-kaki">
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

    <!-- FOOTER -->
    <footer id="contact">

        <h2>Wanderly</h2>
        <p>TRAVEL & TOURS</p>

        <p>
            Explore the world with us and create memories
            that last a lifetime.
        </p>

        <h3>Quick Links</h3>

        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#destinations">Destinations</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#packages">Packages</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>

        <h3>Popular Destinations</h3>

        <ul>
            <li>Bali</li>
            <li>Paris</li>
            <li>Santorini</li>
            <li>Tokyo</li>
            <li>New York</li>
            <li>Maldives</li>
        </ul>

        <h3>Contact Us</h3>

        <address>
            <p>Phone: +1 (555) 123-4567</p>
            <p>Email: hello@wanderly.com</p>
            <p>Address: 123 Travel Lane, New York, NY 10001</p>
        </address>

        <p>
            <a href="#pemesanan">Plan Your Trip</a>
        </p>

        <hr>

        <p>&copy; 2025 Wanderly. All rights reserved.</p>

    </footer>

</body>
</html>
=======

<?php
include 'koneksi.php';

// Pastikan form dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: tambah_profil.php");
    exit;
}

// Ambil data dari form
$nama          = trim($_POST['nama'] ?? '');
$email         = trim($_POST['email'] ?? '');
$password      = $_POST['password'] ?? '';
$telepon       = trim($_POST['telepon'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

// Validasi data wajib
if ($nama === '' || $email === '' || $password === '') {
    die("Nama, email, dan password wajib diisi.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Format email tidak valid.");
}

if (strlen($password) < 8) {
    die("Password minimal 8 karakter.");
}

// Enkripsi password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Upload foto
$foto = NULL;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
        die("Upload foto gagal.");
    }

    $folder = "uploads/profil/";

    // Buat folder jika belum ada
    if (!is_dir($folder)) {
        mkdir($folder, 0775, true);
    }

    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];

    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $ekstensi_valid = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ekstensi, $ekstensi_valid)) {
        die("Format foto harus JPG, JPEG, PNG, atau WEBP.");
    }

    // Validasi bahwa file benar-benar gambar
    if (getimagesize($tmp_file) === false) {
        die("File yang diunggah bukan gambar.");
    }

    $foto = uniqid('profil_') . '.' . $ekstensi;
    $tujuan = $folder . $foto;

    if (!move_uploaded_file($tmp_file, $tujuan)) {
        die("Foto gagal disimpan.");
    }
}

// Simpan data ke database
$query = "INSERT INTO users
          (nama, email, password, no_telepon, alamat, jenis_kelamin, foto, role)
          VALUES (?, ?, ?, ?, ?, ?, ?, 'pengguna')";

$stmt = mysqli_prepare($koneksi, $query);

if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssss",
    $nama,
    $email,
    $password_hash,
    $telepon,
    $alamat,
    $jenis_kelamin,
    $foto
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: kami_lihat.php?status=berhasil");
    exit;
} else {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal menambahkan profil: " . $error);
}
?>
>>>>>>> b40b13b3d9c82b7e828dfb3c808676a8d56ec856
