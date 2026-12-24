<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    /* 2. Latar belakang halaman */
    body {
      font-family: 'Inter', sans-serif;
      background-color: #f4f5f0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      color: #0d2d2a;
    }

    /* 3. Kartu utama tempat login */
    .kartu {
      width: 100%;
      max-width: 1000px;
      min-height: 540px;
      background-color: white;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      display: flex;
      overflow: hidden;
    }

    /*Bagian Kiri */
    .kiri {
      width: 42%;
      padding: 35px;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      /* Latar belakang warna gelap + gambar gunung */
      background-color: #123c3a;
      background-image: 
        linear-gradient(rgba(10, 35, 35, 0.7), rgba(10, 35, 35, 0.9)),
        url(gambar/labuan_bajo.jpeg);
      background-size: cover;
      background-position: center;
    }

    
    .nama-aplikasi {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
    }

        /* Teks sambutan di kiri bawah */
    .teks-bawah {
      margin-top: auto;
    }

    .label-kecil {
      font-size: 11px;
      font-weight: 700;
      color: #96e652;
      text-transform: uppercase;
      display: block;
      margin-bottom: 8px;
    }

    .judul-sambutan {
      font-family: 'Playfair Display', serif;
      font-size: 26px;
      margin-bottom: 12px;
      line-height: 1.3;
    }

    .kata-hijau {
      color: #96e652;
      font-style: italic;
    }

    .deskripsi {
      font-size: 12px;
      line-height: 1.6;
      color: #dddddd;
      max-width: 280px;
    }

    /* ================= BAGIAN KANAN ================= */
    .kanan {
      width: 58%;
      padding: 50px 60px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    /* Pembungkus form agar rapi di tengah */
    .form {
      width: 100%;
      max-width: 400px;
      margin: 0 auto;
    }

    .judul-login {
      font-family: 'Playfair Display', serif;
      font-size: 34px;
      margin-bottom: 8px;
    }

    .subjudul {
      font-size: 13px;
      color: #4f625f;
      margin-bottom: 25px;
    }

    /* Jarak antar input */
    .kelompok-input {
      margin-bottom: 18px;
    }

    .label {
      display: block;
      font-size: 12px;
      font-weight: 700;
      margin-bottom: 6px;
    }

    /* Kotak input */
    .kotak-input {
      width: 100%;
      height: 44px;
      padding: 0 14px;
      background-color: #f4f5f0;
      border: 1px solid #dcded8;
      border-radius: 6px;
      font-size: 13px;
      font-family: 'Inter', sans-serif;
      color: #0d2d2a;
    }

    .kotak-input:focus {
      outline: none;
      border-color: #84d444;
    }

    /* Tombol Login */
    .tombol {
      width: 100%;
      height: 46px;
      background-color: #9be655;
      border: none;
      border-radius: 25px;
      font-size: 14px;
      font-weight: 700;
      color: #0d2d2a;
      cursor: pointer;
      margin-top: 8px;
    }

    .tombol:hover {
      background-color: #8fd848;
    }

    /* Garis pemisah */
    .garis {
      border: none;
      border-top: 1px solid #e5e5e5;
      margin: 25px 0 18px;
    }

    /* Teks daftar di bawah */
    .teks-daftar {
      text-align: center;
      font-size: 12.5px;
      color: #4f625f;
    }

    .tautan {
      color: #3c8d24;
      font-weight: 700;
      text-decoration: underline;
    }

    /* ================= TAMPILAN HP (RESPONSIF) ================= */
    @media (max-width: 800px) {
      .kartu {
        flex-direction: column;
        max-width: 450px;
      }

      .kiri {
        width: 100%;
        min-height: 240px;
        padding: 25px;
      }

      .kanan {
        width: 100%;
        padding: 30px 25px;
      }
    }
  </style>
</head>
<body>

  <!-- Kartu utama -->
  <main class="kartu">

    <!-- Bagian Kiri -->
    <section class="kiri">
      <!-- Logo teks saja (tanpa ikon) -->
      
      <!-- Teks sambutan -->
      <div class="teks-bawah">
        <span class="label-kecil">SELAMAT DATANG</span>
        <h2 class="judul-sambutan">
          Continue Your <span class="kata-hijau">Journey</span> With Us
        </h2>
        <p class="deskripsi">
          Sign in to view your upcoming reservations, electronic tickets, and personalized itineraries.
        </p>
      </div>
    </section>

    <!-- Bagian Kanan (Form Login) -->
    <section class="kanan">
      <div class="form">
        <span class="label-kecil">MEMBER ACCESS</span>
        <h1 class="judul-login">Login</h1>
        <p class="subjudul">Enter your username and password to access your account.</p>

        <form action="#" method="POST">
          <!-- Input Username -->
          <div class="kelompok-input">
            <label for="username" class="label">Username</label>
            <input type="text" id="username" class="kotak-input" placeholder="Enter your username" required>
          </div>

          <!-- Input Password -->
          <div class="kelompok-input">
            <label for="password" class="label">Password</label>
            <input type="password" id="password" class="kotak-input" placeholder="Enter your password" required>
          </div>

          <!-- Tombol Login (tanpa ikon panah) -->
          <button type="submit" class="tombol">Login</button>
        </form>

        <hr class="garis">

        <p class="teks-daftar">
          Don't have an account? <a href="#" class="tautan">Register</a>
        </p>
      </div>
    </section>

  </main>

</body>
</html>