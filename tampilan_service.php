<<<<<<< HEAD
=======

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
<section id="services" class="layanan">
    <h2>Layanan Kami</h2>

    <article>
        <h3>Perjalanan Terpercaya</h3>
        <p>Perjalanan yang aman, terjamin, dan dapat diandalkan.</p>
    </article>

    <article>
        <h3>harga Terbaik</h3>
        <p>Sangat sepadan dengan uang yang Anda keluarkan.</p>
    </article>

    <article>
        <h3>Panduan Ahli</h3>
        <p>Pakar lokal, pengalaman nyata.</p>
    </article>

    <article>
        <h3>Dukungan 24/7</h3>
        <p>Kami ada di sini kapan pun Anda membutuhkan kami.</p>
    </article>

    <article>
        <h3>Perjalanan Berkelanjutan</h3>
        <p>Lebih baik untuk Anda, lebih baik untuk planet ini.</p>
    </article>
    </section>

    <!-- Bagian Booking tiket dan checkout -->
<section id="booking" class="form-grid">
    <form action="" method="post" class="kotak-form">
        <h2>Pilih Destinasi &amp; Tipe Tiket</h2>

        <label for="destinasi">Destinasi / Objek Wisata</label>
        <select name="destinasi" id="destinasi">
            <label for="">Destinasi/Objek Wisata</label>
            <option value="pil">pilih Destinasi </option>
            <option value="prmb">Candi Prambanan, Yogyakarta</option>
            <option value="brb">Candi Borobudhur, Magelang</option>
            <option value="dntb">Danau Toba, Sumatera Utara</option>
            <option value="lwsw">Lawang Sewu, Semarang</option>
        </select>

        <label for="datanf">Tanggal Kedatangan</label>
        <input type="date" name="datang" id="datang">

        <label for="pilihjenistiket">Pilih Beberapa Jenis Tiket</label>
        <select name="pilijenistiket" id="pilijenistiket">
            <label for="">Pilih Jenis Tiket</label>
            <option value="plh">Pilih Jenis Tiket</option>
            <option value="std">Standar</option>
            <option value="pelajar">Khusus Pelajar</option>
            <option value="vip">VIP</option>
        </select>

        <label for="kurangtambah">Jumlah Tiket yang ingin dibeli</label>
        <menu class="kurangtambah">
            <button type="button" id="kurang">-</button>
            <input type="number" id="kurangtambah" name="jumlah" value="1" min="0" max="99">
            <button type="button" id="tambah">+</button>
        </menu>

        <button type="submit" class="aksi">Pesan</button>

    </form>

    <form action="" method="post" class="kotak-form">
        <h2>Checkout dan Pembayaran</h2>

        <label for="wisatawan">Nama Wisatawan Utama</label>
        <input type="text" name="wisatawan" id="wisatawan" placeholder="Masukkan nama anda">

        <label for="email">Email Anda</label>
        <input type="email" name="email" id="email" placeholder="Masukkan Email Valid"><br><br>

        <fieldset class="metode-bayar">
            <legend>Pilih Metode Pembayaran</legend>
            <label for="">
                <input type="radio" name="metode" value="kartu" checked>Kartu
            </label>
            <label for="">
                <input type="radio" name="metode" value="ewallet">E-Wallet
            </label>
            <label for="">
                <input type="radio" name="metode" value="transfer">Transfer
            </label>
            <label for="">
                <input type="radio" name="metode" value="qris">QR
            </label>
        </fieldset>
        <dl class="ringkasan-bayar">
            <dt>Biaya Layanan</dt>
            <dd>$5</dd>
            <dt class="total-baris">Total Pembayaran</dt>
            <dd class="total-baris">$40</dd>
        </dl>

        <button type="submit" class="aksi">Bayar &amp; Terbitkan E-Ticket</button>
    </form>

    <article class="kartu-qr">
        <header>
            <h3>Instant E-Ticket &amp; QR Pass</h3>
            <span class="badge-qr">Valid for Mobile Scan</span>
        </header>

        <figure>
            <img src="img/qrcode.svg" alt="QR Code E-Ticket">
            <figcaption>WND-2026-8492</figcaption>
        </figure>

        <dl>
            <dt>Destinasi</dt>
            <dd>Candi Prambanan, Yogyakarta</dd>
            <dt>Pengiriman</dt>
            <dd>Instant Email &amp; WhatsApp</dd>
        </dl>
    </article>
</section>



        <hr>

        <!-- ABOUT -->
        <section id="about">
            <h2>About Wanderly</h2>

            <p>
                Explore the world with us and create memories
                that last a lifetime.
            </p>
        </section>

    </main>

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
    <script src="js/script.js"></script>
</body>
</html>
>>>>>>> b29cc855a3036cb46da302183ea12dfa5e54a555
