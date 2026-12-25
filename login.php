<?php 
session_start();
require_once "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="body-register-login">
    <main class="kartu">

    <section class="kiri-login">

        <div class="teks-bawah">
            <span class="label-kecil">SELAMAT DATANG</span>
            <h2 class="judul-sambutan">
                <p>Kunjungi <span class="kata-hijau">Wisata</span> Impianmu</p>
            </h2>
        </div>
    </section>

    <section class="kanan">
        <div class="form">
            <h1 class="judul-login">Login</h1>
            <p class="subjudul">Masukkan Username dan Password Kamu</p>

            <?php if(isset($_SESSION["login_error"])) { ?>
                <div class="notif error">
                    <?php echo $_SESSION["login_error"]; ?>
                </div>
            <?php } ?>

            <form action="proses_login.php" method="post">
                <!-- Username -->
                <div class="kelompok-input">
                    <label for="username" class="label">Username</label>
                    <input type="text" name="username" id="username" class="kotak-input" placeholder="Masukkan Username Kamu">
                </div>

                <!-- Password-->
                <div class="kelompok-input">
                    <label for="password" class="label">Password</label>
                    <input type="password" name="password" id="password" class="kotak-input" placeholder="Masukkan Password Kamu">
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="tombol" name="login">Login</button>
            </form>

            <hr class="garis">

            <p class="teks-daftar">
                Belum Punya Akun? <a href="register.php" class="tautan">Register</a>
            </p>
        </div>
    </section>
    </main>
    
</body>
</html>