<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="body-register-login">
    <main class="kartu">

    <section class="kiri-register">

        <div class="teks-bawah">
            <span class="label-kecil">SELAMAT DATANG</span>
            <h2 class="judul-sambutan">
                <p>Kunjungi <span class="kata-hijau">Wisata</span> Impianmu</p>
            </h2>
        </div>
    </section>

    <section class="kanan">
        <div class="form">
            <h1 class="judul-login">Register</h1>
            <p class="subjudul">Buat Akun Baru</p>

            <form action="proses_register.php" method="post">
                <!-- Username -->
                <div class="kelompok-input">
                    <label for="username" class="label">Username</label>
                    <input type="text" id="username" class="kotak-input" placeholder="Masukkan Username Kamu">
                </div>

                <!-- Password-->
                <div class="kelompok-input">
                    <label for="password" class="label">Password</label>
                    <input type="password" id="password" class="kotak-input" placeholder="Masukkan Password Kamu">
                </div>

                <!-- Tombol Register -->
                <button type="submit" class="tombol">Register</button>
            </form>

            <hr class="garis">

            <p class="teks-daftar">
                Sudah Punya Akun? <a href="login.php" class="tautan">Login</a>
            </p>
        </div>
    </section>
    </main>
    
</body>
</html>