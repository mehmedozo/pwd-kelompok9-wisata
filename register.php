<?php 
session_start();
?>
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
                Kunjungi <span class="kata-hijau">Wisata</span> Impianmu
            </h2>
        </div>
    </section>

    <section class="kanan">
        <div class="form">
            <h1 class="judul-login">Register</h1>
            <p class="subjudul">Buat Akun Baru</p>

            <?php if(isset($_SESSION["notif"])) : ?>
                <div class="notif <?php echo $_SESSION["notif"]["tipe"]; ?>">
                    <?php echo $_SESSION["notif"]["pesan"]; ?>
                </div>
            <?php unset($_SESSION["notif"]); endif; ?>

            <form action="proses_register.php" method="post">
                <!--- Nama -->
                <div class="kelompok-input">
                    <label for="nama" class="label">Nama</label>
                    <input type="text" name="nama" id="nama" class="kotak-input" placeholder="Masukkan Nama Kamu">
                </div>

                <!-- Username -->
                <div class="kelompok-input">
                    <label for="username" class="label">Username</label>
                    <input type="text" name="username" id="username" class="kotak-input" placeholder="Masukkan Username Kamu">
                </div>
                
                <!--Email-->
                <div class="kelompok-input">
                    <label for="email" class="label">Email</label>
                    <input type="email" name="email" id="email" class="kotak-input" placeholder="Masukkan Email Kamu">
                </div>

                <!-- Password-->
                <div class="kelompok-input">
                    <label for="password" class="label">Password</label>
                    <input type="password" name="password" id="password" class="kotak-input" placeholder="Masukkan Password Kamu">
                </div>

                <!-- No Telepon -->
                <div class="kelompok-input">
                    <label for="no_telepon" class="label">No Telepon</label>
                    <input type="text" name="no_telepon" id="no_telepon" class="kotak-input" placeholder="Masukkan No Telepon Kamu">
                </div>

                <!-- Tombol Register -->
                <button type="submit" class="tombol" name="register">Register</button>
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