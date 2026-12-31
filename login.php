<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['user_id']) || !empty($_SESSION['id_user'])) {
    header('Location: tampilan_service.php');
    exit;
}

$login_error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="kartu">
    <section class="kiri">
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
            <?php if ($error === 'empty'): ?>
                <p class="pesan-error">Username dan password wajib diisi.</p>
            <?php elseif ($error === 'invalid'): ?>
                <p class="pesan-error">Username dan password salah.</p>
            <?php endif; ?>

            <form action="proses_login.php" method="post">
                <!-- Username -->
                <div class="kelompok-input">
                    <label for="username" class="label">Username</label>
                    <input type="text" id="username" class="kotak-input" placeholder="Masukkan Username Kamu" required>
                </div>

                <!-- Password-->
                <div class="kelompok-input">
                    <label for="password" class="label">Password</label>
                    <input type="password" id="password" class="kotak-input" placeholder="Masukkan Password Kamu">
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="tombol">Login</button>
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