
<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id_user = (int) ($_SESSION['user_id'] ?? $_SESSION['id_user'] ?? 0);
if ($id_user <= 0) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/koneksi.php';
$db = $koneksi ?? $conn ?? null;
if (!$db) {
    die('Koneksi database tidak ditemukan.');
}

$nama_user = $_SESSION['nama'] ?? '';
$email_user = $_SESSION['email'] ?? '';

$wisata_list = [];
$q_wisata = mysqli_query(
    $conn,
    "SELECT id_wisata, nama_wisata, lokasi
     FROM wisata
     WHERE status = 'aktif'
     ORDER BY nama_wisata ASC"
);
while ($row = mysqli_fetch_assoc($q_wisata)) {
    $wisata_list[] = $row;
}

$tiket_list = [];
$q_tiket = mysqli_query(
    $conn,
    "SELECT t.id_tiket, t.id_wisata, t.nama_tiket, t.paket, t.harga, t.kuota, w.nama_wisata
     FROM tiket t
     JOIN wisata w ON w.id_wisata = t.id_wisata
     WHERE w.status = 'aktif'
     ORDER BY t.id_tiket ASC"
);
while ($row = mysqli_fetch_assoc($q_tiket)) {
    $tiket_list[] = $row;
}

$stmt_riwayat = mysqli_prepare(
    $conn,
    "SELECT p.id_pemesanan, p.tgl_kunjungan, p.total_bayar, p.status,
            GROUP_CONCAT(CONCAT(w.nama_wisata, ' - ', t.nama_tiket, ' (', d.jumlah_tiket, ')') SEPARATOR ', ') AS jenis_tiket,
            MAX(w.nama_wisata) AS nama_wisata
     FROM pemesanan p
     LEFT JOIN detail_pemesanan d ON d.id_pemesanan = p.id_pemesanan
     LEFT JOIN tiket t ON t.id_tiket = d.id_tiket
     LEFT JOIN wisata w ON w.id_wisata = t.id_wisata
     WHERE p.id_user = ?
     GROUP BY p.id_pemesanan
     ORDER BY p.id_pemesanan DESC"
);
mysqli_stmt_bind_param($stmt_riwayat, 'i', $id_user);
mysqli_stmt_execute($stmt_riwayat);
$riwayat = mysqli_stmt_get_result($stmt_riwayat);

?> 
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Service &amp; Booking Tiket</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="hero">
    <nav class="navbar">
        <ul class="menu">
            <li><a href="beranda.php">Beranda</a></li>
            <li><a href="destinasi.php">Destinasi</a></li>
            <li><a href="tampilan_service.php" class="aktif">Layanan</a></li>
            <li><a href="about_us.php">Tentang Kami</a></li>
        </ul>
        <a href="logout.php" class="tombol-utama">Logout</a>
    </nav>

    <div class="kontainer">
        <div class="teks-hero">
            <span class="label-kecil">JELAJAHI • TEMUKAN • ALAMI</span>
            <h1 class="judul-hero">
                <span class="miring-hijau">Destinasi Pilihan</span>
                di Indonesia
            </h1>
            <a href="destinasi.php" class="tombol-utama">Cari Destinasi Wisata</a>
        </div>
    </div>
</header>

<main>
    <section id="pemesanan" class="bagian-pemesanan">
        <div class="kontainer">
            <?php if (isset($_GET['booking']) && $_GET['booking'] === 'sukses'): ?>
                <p class="pesan-sukses">Pemesanan Berhasil disimpan</p>
            <?php elseif (isset($_GET['deleted'])): ?>
                <p class="pesan-sukses">Data Pemesanan berhasil dihapus</p>
            <?php elseif (isset($_GET['edit']) && $_GET['edit'] === 'sukses'): ?>
                <p class="pesan-sukses">Data Pemesanan berhasil diperbarui</p>
            <?php elseif (isset($_GET['error'])): ?>
                <p class="pesan-error">Terjadi kesalahan: <?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form action="proses_booking.php" method="post">
                <div class="wadah-pemesanan">

                    <!-- Kolom Kiri: Daftar Tiket -->
                    <div class="kartu-pemesanan">
                        <span class="label-kecil">Langkah 1 - PEMESANAN TIKET</span>
                        <h2 class="judul-kartu">Pilih Destinasi &amp; Jenis Tiket</h2>

                        <div class="baris-dua">
                            <div>
                                <label for="id_wisata" class="label">Destinasi / Objek Wisata</label>
                                <select name="id_wisata" id="id_wisata" class="kotak-input" required>
                                    <option value="">== Pilih Destinasi ==</option>
                                    <?php foreach ($wisata_list as $w): ?>
                                        <option value="<?= (int) $w['id_wisata'] ?>">
                                            <?= htmlspecialchars($w['nama_wisata'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="tgl_kunjungan" class="label">Tanggal Kunjungan</label>
                                <input type="date" class="kotak-input" id="tgl_kunjungan" name="tgl_kunjungan" required>
                            </div>
                        </div>

                        <span class="label">Pilih Jenis Tiket</span>
                        <div class="daftar-tiket">
                            <?php foreach ($tiket_list as $t): ?>
                                <div class="item-tiket">
                                    <div>
                                        <div class="nama-tiket"><?= htmlspecialchars($t['nama_tiket'], ENT_QUOTES, 'UTF-8') ?></div>
                                        <div class="info-tiket">
                                            <?= htmlspecialchars($t['nama_wisata'], ENT_QUOTES, 'UTF-8') ?> -
                                            Rp <?= number_format((float) $t['harga'], 0, ',', '.') ?>
                                            (Kuota: <?= (int) $t['kuota'] ?>)
                                        </div>
                                    </div>

                                    <div class="atur-jumlah">
                                        <input
                                            type="number"
                                            name="jumlah[<?= (int) $t['id_tiket'] ?>]"
                                            class="kotak-input input-jumlah"
                                            data-harga="<?= (float) $t['harga'] ?>"
                                            min="0"
                                            max="<?= (int) $t['kuota'] ?>"
                                            value="0">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Checkout -->
                    <div class="kartu-pemesanan">
                        <span class="label-kecil">LANGKAH 2 - PEMBAYARAN TIKET</span>
                        <h2 class="judul-kartu">Checkout &amp; Pembayaran</h2>

                        <div class="jarak-bawah">
                            <label for="nama" class="label">Nama Pemesan</label>
                            <input type="text" class="kotak-input" id="nama" value="<?= htmlspecialchars($nama_user, ENT_QUOTES, 'UTF-8') ?>" readonly>
                        </div>

                        <div class="jarak-bawah">
                            <label for="email" class="label">Email Pengiriman E-Tiket</label>
                            <input type="email" class="kotak-input" id="email" name="email" value="<?= htmlspecialchars($email_user, ENT_QUOTES, 'UTF-8') ?>">
                        </div>

                        <div class="jarak-bawah">
                            <label for="metode_pembayaran" class="label">Metode Pembayaran</label>
                            <select name="metode_pembayaran" id="metode_pembayaran" class="kotak-input" required>
                                <option value="card">Kartu (Card)</option>
                                <option value="e-wallet">E-Wallet</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>

                        <div class="ringkasan">
                            <p class="catatan-ringkasan">
                                Total pembayaran akan dihitung otomatis oleh sistem berdasarkan harga tiket resmi.
                            </p>
                            <button type="submit" class="tombol-penuh">Bayar &amp; Terbitkan E-Tiket</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </section>

    <!-- Bagian Riwayat -->
    <section class="bagian-riwayat">
        <div class="kontainer">
            <div class="kepala-riwayat">
                <div>
                    <span class="label-kecil">RIWAYAT ANDA</span>
                    <h2 class="judul-putih">Riwayat Pemesanan &amp; E-Tiket</h2>
                </div>
                <p class="teks-kanan">
                    Pantau tiket, status pembayaran, dan riwayat pemesanan wisata Anda secara sekilas
                </p>
            </div>

            <table class="tabel">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Destinasi</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Jenis Tiket</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($riwayat) > 0): ?>
                        <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                            <tr>
                                <td>#W<?= str_pad((string) $r['id_pemesanan'], 3, '0', STR_PAD_LEFT) ?></td>
                                <td><?= htmlspecialchars($r['nama_wisata'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($r['tgl_kunjungan'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($r['jenis_tiket'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong>Rp <?= number_format((float) $r['total_bayar'], 0, ',', '.') ?></strong></td>
                                <td><span class="status-selesai"><?= htmlspecialchars(ucfirst($r['status']), ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td>
                                    <a href="edit_service.php?id=<?= (int) $r['id_pemesanan'] ?>">Edit</a> |
                                    <a href="hapus_service.php?id=<?= (int) $r['id_pemesanan'] ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="teks-tengah">Belum ada riwayat pemesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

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
    <div class="hak-cipta">&copy; 2026 Kelompok 9 Cilacap</div>
</footer>

<script src="js/script.js"></script>
</body>
</html>