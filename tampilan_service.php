<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Service &amp; Booking Tiket</title>
  <link rel="stylesheet" href="css/style.css">
  <style>

    
  </style>
</head>
<body>

<!-- HERO & NAVBAR -->
<header class="hero">

    <nav class="navbar">
        <ul class="menu">
            <li><a href="beranda.php">Beranda</a></li>
            <li><a href="destinasi.php">Destinasi</a></li>
            <li><a href="service.php" class="aktif">Layanan</a></li>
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

<!-- Bagian Pemesanan -->
<main>
    <section id="pemesanan" class="bagian-pemesanan">
        <div class="kontainer">
            <div class="wadah-pemesanan">

                <!-- Kolom Kiri: Daftar Tiket -->
                <div class="kartu-pemesanan">
                    <span class="label-kecil">Langkah 1 - PEMESANAN TIKET</span>
                    <h2 class="judul-kartu">Pilih Destinasi &amp; Jenis Tiket</h2>

                    <div class="baris-dua">
                        <div>
                            <label for="" class="label">Destinasi / Objek Wisata</label>
                            <select name="" id="" class="kotak-input">
                                <option value="bali">Bali, Indonesia</option>
                                <option value="bajo">Labuan Bajo, Indonesia</option>
                                <option value="borobudur">Borobudur, Indonesia</option>
                                <option value="sewu">Lawang Sewu, Indonesia</option>
                            </select>
                        </div>
                        <div>
                            <label for="" class="label">Tanggal Kunjungan</label>
                            <input type="date" class="kotak-input">
                        </div>
                    </div>

                    <label for="" class="label">Pilih Jenis Tiket</label>
                    <div class="daftar-tiket">

                        <div class="item-tiket">
                            <div>
                                <div class="nama-tiket">Tiket Dewasa</div>
                                <div class="info-tiket">Akses Penuh &amp; shuttle - Rp 35.000</div>
                            </div>
                            <div class="atur-jumlah">
                                <button type="button" class="tombol-angka">-</button>
                                <span class="angka-jumlah">0</span>
                                <button type="button" class="tombol-angka">+</button>
                            </div>
                        </div>

                        <div class="item-tiket">
                            <div>
                                <div class="nama-tiket">Tiket Anak / Pelajar</div>
                                <div class="info-tiket">Usia 4-12 tahun - Rp 20.000</div>
                            </div>
                            <div class="atur-jumlah">
                                <button type="button" class="tombol-angka">-</button>
                                <span class="angka-jumlah">0</span>
                                <button type="button" class="tombol-angka">+</button>
                            </div>
                        </div>

                        <div class="item-tiket">
                            <div>
                                <div class="nama-tiket">Paket VIP Fast-Track</div>
                                <div class="info-tiket">Pemandu pribadi &amp; lounge - Rp 85.000</div>
                            </div>
                            <div class="atur-jumlah">
                                <button type="button" class="tombol-angka">-</button>
                                <span class="angka-jumlah">0</span>
                                <button type="button" class="tombol-angka">+</button>
                            </div>
                        </div>

                        <div class="item-tiket">
                            <div>
                                <div class="nama-tiket">Paket Keluarga (2 Dewasa + 2 Anak)</div>
                                <div class="info-tiket">Termasuk shuttle &amp; sesi foto - Rp 95.000</div>
                            </div>
                            <div class="atur-jumlah">
                                <button type="button" class="tombol-angka">-</button>
                                <span class="angka-jumlah">0</span>
                                <button type="button" class="tombol-angka">+</button>
                            </div>
                        </div>

                    </div><!-- /daftar-tiket -->
                </div><!-- /kartu-pemesanan (kiri) -->

                <!-- Kolom Kanan: Checkout -->
                <div class="kartu-pemesanan">
                    <span class="label-kecil">LANGKAH 2 - PEMBAYARAN TIKET</span>
                    <h2 class="judul-kartu">Checkout &amp; Pembayaran</h2>

                    <div class="jarak-bawah">
                        <label for="nama" class="label">Nama Pemesan</label>
                        <input type="text" class="kotak-input" id="nama">
                    </div>

                    <div class="jarak-bawah">
                        <label for="email" class="label">Email Pengiriman E-Tiket</label>
                        <input type="email" class="kotak-input" id="email">
                    </div>

                    <label for="metode" class="label">Metode Pembayaran</label>
                    <div class="pilihan-bayar">
                        <button type="button" class="tombol-bayar aktif">Kartu</button>
                        <button type="button" class="tombol-bayar">E-Wallet</button>
                        <button type="button" class="tombol-bayar">Transfer</button>
                    </div>

                    <div class="ringkasan">
                        <div class="baris-ringkasan">
                            <span>3 Tiket Dipilih</span>
                            <span>Rp 90.000</span>
                        </div>

                        <div class="baris-ringkasan">
                            <span>Biaya Platform &amp; Konservasi</span>
                            <span>Rp 5.000</span>
                        </div>

                        <div class="baris-ringkasan">
                            <span>Total Pembayaran</span>
                            <span class="total-harga">Rp 95.000</span>
                        </div>

                        <button type="button" class="tombol-penuh">Bayar &amp; Terbitkan E-Tiket</button>
                    </div>
                </div><!-- /kartu-pemesanan (kanan) -->

            </div><!-- /wadah-pemesanan -->
        </div><!-- /kontainer -->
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
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#W001</td>
                        <td>Labuan Bajo, Indonesia</td>
                        <td>2025-05-04</td>
                        <td>Paket VIP</td>
                        <td><strong>Rp 175.000</strong></td>
                        <td><span class="status-selesai">Selesai</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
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