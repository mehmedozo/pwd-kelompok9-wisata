<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wanderly - Travel & Tours Sederhana</title>

  <style>
    /* ================= DASAR ================= */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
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

    /* Kontainer pembatas lebar halaman */
    .kontainer {
      width: 100%;
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Tombol utama warna hijau */
    .tombol-utama {
      display: inline-block;
      background-color: #a3e678;
      color: #05242b;
      font-size: 13px;
      font-weight: 700;
      padding: 10px 22px;
      border-radius: 30px;
      border: none;
      cursor: pointer;
    }

    .tombol-utama:hover {
      background-color: #92d966;
    }

    /* Tombol garis tepi putih */
    .tombol-garis {
      display: inline-block;
      background: transparent;
      color: #ffffff;
      font-size: 12px;
      font-weight: 600;
      padding: 9px 18px;
      border-radius: 30px;
      border: 1px solid #ffffff;
      cursor: pointer;
    }

    /* Label kecil di atas judul */
    .label-kecil {
      display: block;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: #a3e678;
      margin-bottom: 8px;
    }

    /* ================= 1. NAVBAR & HERO ================= */
    .hero {
      background-color: #08353f;
      background-image: linear-gradient(rgba(5, 36, 43, 0.85), rgba(5, 36, 43, 0.75)),
                        url('https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1600&q=80');
      background-size: cover;
      background-position: center;
      padding-bottom: 80px;
    }

    /* Navigasi atas */
    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 0;
    }

    .logo {
      line-height: 1.1;
    }

    .nama-logo {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
    }

    .sub-logo {
      font-size: 8px;
      letter-spacing: 1.2px;
      color: #cccccc;
    }

    .menu {
      display: flex;
      gap: 20px;
      font-size: 13px;
    }

    .menu a:hover,
    .menu a.aktif {
      color: #a3e678;
    }

    /* Teks utama hero */
    .teks-hero {
      max-width: 480px;
      margin-top: 70px;
    }

    .judul-hero {
      font-family: 'Playfair Display', serif;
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

    /* ================= 2. DESTINASI ================= */
    .bagian-destinasi {
      background-color: #05242b;
      padding: 60px 0;
    }

    .kepala-bagian {
      text-align: center;
      margin-bottom: 35px;
    }

    .judul-bagian {
      font-family: 'Playfair Display', serif;
      font-size: 30px;
      margin-bottom: 8px;
    }

    .subjudul-bagian {
      font-size: 13px;
      color: #bbbbbb;
      max-width: 450px;
      margin: 0 auto 14px;
    }

    /* Baris 4 kartu destinasi */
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
      /* Lapisan gelap agar teks putih terbaca */
      background-color: #333;
      position: relative;
      overflow: hidden;
    }

    /* Kotak gelap di dalam kartu agar teks terbaca */
    .lapisan-gelap {
      position: absolute;
      inset: 0;
      background-color: rgba(5, 36, 43, 0.65);
    }

    .isi-kartu {
      position: relative;
      z-index: 1;
    }

    .nama-tempat {
      font-family: 'Playfair Display', serif;
      font-size: 18px;
      margin-bottom: 4px;
    }

    .ket-destinasi {
      font-size: 11px;
      color: #dddddd;
    }

    /* Gambar latar masing-masing kartu */
    .latar-bali {
      background-image: url('https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80');
    }
    .latar-kosta-rika {
      background-image: url('https://images.unsplash.com/photo-1598970434795-0c54fe7c0648?auto=format&fit=crop&w=600&q=80');
    }
    .latar-machu-picchu {
      background-image: url('https://images.unsplash.com/photo-1526392060635-9d6019884377?auto=format&fit=crop&w=600&q=80');
    }
    .latar-bora-bora {
      background-image: url('https://images.unsplash.com/photo-1589197331516-4d84b72ebde3?auto=format&fit=crop&w=600&q=80');
    }

    /* ================= 3. KATEGORI (LATAR TERANG) ================= */
    .bagian-kategori {
      background-color: #f5f5ef;
      color: #05242b;
      padding: 60px 0;
    }

    .label-kecil.hijau-tua {
      color: #2c7a4b;
    }

    .subjudul-kategori {
      font-size: 13px;
      color: #555555;
      max-width: 450px;
      margin: 8px auto 0;
    }

    .baris-kategori {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
      margin-top: 35px;
    }

    .kartu-kategori {
      height: 320px;
      border-radius: 14px;
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      text-align: center;
      color: #ffffff;
      background-size: cover;
      background-position: center;
      position: relative;
      overflow: hidden;
    }

    .judul-kategori {
      font-family: 'Playfair Display', serif;
      font-size: 18px;
      text-transform: uppercase;
      margin-bottom: 6px;
    }

    .ket-kategori {
      font-size: 12px;
      color: #eeeeee;
      margin-bottom: 14px;
    }

    .tombol-kecil {
      display: inline-block;
      background-color: #a3e678;
      color: #05242b;
      font-size: 12px;
      font-weight: 700;
      padding: 8px 18px;
      border-radius: 30px;
    }

    .latar-petualangan {
      background-image: url('https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=700&q=80');
    }
    .latar-relaksasi {
      background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=700&q=80');
    }
    .latar-budaya {
      background-image: url('https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=80');
    }

    /* ================= 4. NEWSLETTER ================= */
    .bagian-newsletter {
      background-color: #05242b;
      padding: 35px 0;
      border-top: 1px solid #1e4b54;
      border-bottom: 1px solid #1e4b54;
    }

    .isi-newsletter {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      flex-wrap: wrap;
    }

    .judul-newsletter {
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      color: #a3e678;
    }

    .teks-newsletter {
      font-size: 13px;
      color: #cccccc;
      max-width: 300px;
    }

    .form-newsletter {
      display: flex;
      gap: 8px;
    }

    .input-email {
      height: 40px;
      padding: 0 14px;
      border-radius: 6px;
      border: none;
      font-size: 13px;
      width: 230px;
    }

    /* ================= 5. KEUNGGULAN ================= */
    .bagian-keunggulan {
      background-color: #f5f5ef;
      color: #05242b;
      padding: 40px 0;
    }

    .baris-keunggulan {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 16px;
      text-align: center;
    }

    .item-keunggulan {
      padding: 0 10px;
      border-right: 1px solid #dcded6;
    }

    .item-keunggulan:last-child {
      border-right: none;
    }

    .judul-keunggulan {
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      margin-bottom: 4px;
    }

    .teks-keunggulan {
      font-size: 11px;
      color: #666666;
    }

    /* ================= 6. FOOTER ================= */
    .footer {
      background-color: #05242b;
      padding: 50px 0 20px;
      font-size: 12px;
      color: #cccccc;
    }

    .baris-footer {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr 0.8fr 1.2fr;
      gap: 30px;
      padding-bottom: 30px;
      border-bottom: 1px solid #1e4b54;
    }

    .deskripsi-footer {
      margin-top: 10px;
      font-size: 12px;
      max-width: 220px;
    }

    .judul-kolom {
      color: #ffffff;
      font-size: 13px;
      margin-bottom: 12px;
    }

    .daftar-footer li {
      margin-bottom: 6px;
    }

    .daftar-footer a:hover {
      color: #a3e678;
    }

    .hak-cipta {
      text-align: center;
      padding-top: 18px;
      font-size: 11px;
      color: #888888;
    }

    /* ================= RESPONSIF (HP/TABLET) ================= */
    @media (max-width: 900px) {
      .menu {
        display: none;
      }

      .baris-kartu {
        grid-template-columns: repeat(2, 1fr);
      }

      .baris-kategori {
        grid-template-columns: 1fr;
      }

      .baris-keunggulan {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
      }

      .item-keunggulan {
        border-right: none;
      }

      .baris-footer {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 600px) {
      .judul-hero {
        font-size: 36px;
      }

      .baris-kartu {
        grid-template-columns: 1fr;
      }

      .form-newsletter {
        flex-direction: column;
        width: 100%;
      }

      .input-email {
        width: 100%;
      }

      .baris-footer {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- ================= 1. HERO & NAVBAR ================= -->
  <header class="hero">
    <div class="kontainer">
      
      <!-- Navigasi -->
      <nav class="navbar">
        <a href="#" class="logo">
          <div class="nama-logo">Wanderly</div>
          <div class="sub-logo">TRAVEL &amp; TOURS</div>
        </a>

        <ul class="menu">
          <li><a href="#" class="aktif">Home</a></li>
          <li><a href="#">Destinations</a></li>
          <li><a href="#">About</a></li>
          <li><a href="#">Services</a></li>
          <li><a href="#">Packages</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Contact</a></li>
        </ul>

        <a href="#" class="tombol-utama">Plan Your Trip</a>
      </nav>

      <!-- Teks Hero -->
      <div class="teks-hero">
        <span class="label-kecil">EXPLORE • DISCOVER • EXPERIENCE</span>
        <h1 class="judul-hero">
          Your Next
          <span class="miring-hijau">Adventure</span>
          Awaits
        </h1>
        <p class="paragraf-hero">
          From breathtaking landscapes to vibrant cultures, we create unforgettable travel experiences just for you.
        </p>
        <a href="#" class="tombol-utama">Explore Destinations</a>
      </div>

    </div>
  </header>

  <!-- ================= 2. DESTINASI ================= -->
  <section class="bagian-destinasi">
    <div class="kontainer">
      
      <div class="kepala-bagian">
        <span class="label-kecil">TOP DESTINATIONS</span>
        <h2 class="judul-bagian">Hidden Gems Around the World</h2>
        <p class="subjudul-bagian">
          From tropical beaches to historic cities, discover extraordinary places that will leave you inspired.
        </p>
        <a href="#" class="tombol-garis">View All Destinations</a>
      </div>

      <div class="baris-kartu">
        <!-- Bali -->
        <div class="kartu-destinasi latar-bali">
          <div class="lapisan-gelap"></div>
          <div class="isi-kartu">
            <h3 class="nama-tempat">Bali, Indonesia</h3>
            <p class="ket-destinasi">Beaches, Culture, Adventure</p>
          </div>
        </div>

        <!-- Costa Rica -->
        <div class="kartu-destinasi latar-kosta-rika">
          <div class="lapisan-gelap"></div>
          <div class="isi-kartu">
            <h3 class="nama-tempat">Costa Rica</h3>
            <p class="ket-destinasi">Nature, Wildlife, Adventure</p>
          </div>
        </div>

        <!-- Machu Picchu -->
        <div class="kartu-destinasi latar-machu-picchu">
          <div class="lapisan-gelap"></div>
          <div class="isi-kartu">
            <h3 class="nama-tempat">Machu Picchu, Peru</h3>
            <p class="ket-destinasi">History, Culture, Adventure</p>
          </div>
        </div>

        <!-- Bora Bora -->
        <div class="kartu-destinasi latar-bora-bora">
          <div class="lapisan-gelap"></div>
          <div class="isi-kartu">
            <h3 class="nama-tempat">Bora Bora</h3>
            <p class="ket-destinasi">Luxury, Relaxation, Romance</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= 3. KATEGORI ================= -->
  <section class="bagian-kategori">
    <div class="kontainer">
      
      <div class="kepala-bagian">
        <span class="label-kecil hijau-tua">PLAN YOUR TRIP</span>
        <h2 class="judul-bagian">Take the Trip You've Always Dreamed Of</h2>
        <p class="subjudul-kategori">
          Whether you're seeking adventure, relaxation, or cultural experiences, we have the perfect journey for you.
        </p>
      </div>

      <div class="baris-kategori">
        <!-- Adventure -->
        <div class="kartu-kategori latar-petualangan">
          <div class="lapisan-gelap"></div>
          <div class="isi-kartu">
            <h3 class="judul-kategori">Adventure</h3>
            <p class="ket-kategori">Thrilling journeys for adrenaline seekers.</p>
            <a href="#" class="tombol-kecil">Choose Adventure</a>
          </div>
        </div>

        <!-- Relaxation -->
        <div class="kartu-kategori latar-relaksasi">
          <div class="lapisan-gelap"></div>
          <div class="isi-kartu">
            <h3 class="judul-kategori">Relaxation</h3>
            <p class="ket-kategori">Beach escapes and peaceful getaways.</p>
            <a href="#" class="tombol-kecil">Choose Relaxation</a>
          </div>
        </div>

        <!-- Culture -->
        <div class="kartu-kategori latar-budaya">
          <div class="lapisan-gelap"></div>
          <div class="isi-kartu">
            <h3 class="judul-kategori">Culture</h3>
            <p class="ket-kategori">Immerse yourself in local traditions and heritage.</p>
            <a href="#" class="tombol-kecil">Choose Culture</a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= 4. NEWSLETTER ================= -->
  <section class="bagian-newsletter">
    <div class="kontainer isi-newsletter">
      <h3 class="judul-newsletter">Get More Travel Inspiration</h3>
      
      <p class="teks-newsletter">
        Subscribe to our newsletter for exclusive deals, travel tips and more.
      </p>

      <form class="form-newsletter" action="#" method="POST">
        <input type="email" class="input-email" placeholder="Your email address" required>
        <button type="submit" class="tombol-utama">Join Now</button>
      </form>
    </div>
  </section>

  <!-- ================= 5. KEUNGGULAN ================= -->
  <section class="bagian-keunggulan">
    <div class="kontainer baris-keunggulan">
      
      <div class="item-keunggulan">
        <h4 class="judul-keunggulan">Trusted Trips</h4>
        <p class="teks-keunggulan">Safe, secure and reliable travel.</p>
      </div>

      <div class="item-keunggulan">
        <h4 class="judul-keunggulan">Best Price</h4>
        <p class="teks-keunggulan">Great value for your money.</p>
      </div>

      <div class="item-keunggulan">
        <h4 class="judul-keunggulan">Expert Guides</h4>
        <p class="teks-keunggulan">Local experts, real experiences.</p>
      </div>

      <div class="item-keunggulan">
        <h4 class="judul-keunggulan">24/7 Support</h4>
        <p class="teks-keunggulan">We're here, whenever you need us.</p>
      </div>

      <div class="item-keunggulan">
        <h4 class="judul-keunggulan">Sustainable Travel</h4>
        <p class="teks-keunggulan">Better for you, better for the planet.</p>
      </div>

    </div>
  </section>

  <!-- ================= 6. FOOTER ================= -->
  <footer class="footer">
    <div class="kontainer">
      
      <div class="baris-footer">
        <!-- Kolom 1 -->
        <div>
          <div class="nama-logo">Wanderly</div>
          <div class="sub-logo">TRAVEL &amp; TOURS</div>
          <p class="deskripsi-footer">
            Explore the world with us and create memories that last a lifetime.
          </p>
        </div>

        <!-- Kolom 2 -->
        <div>
          <h4 class="judul-kolom">Quick Links</h4>
          <ul class="daftar-footer">
            <li><a href="#">Home</a></li>
            <li><a href="#">Destinations</a></li>
            <li><a href="#">About Us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Blog</a></li>
            <li><a href="#">Contact</a></li>
          </ul>
        </div>

        <!-- Kolom 3 -->
        <div>
          <h4 class="judul-kolom">Popular Destinations</h4>
          <ul class="daftar-footer">
            <li><a href="#">Bali</a></li>
            <li><a href="#">Paris</a></li>
            <li><a href="#">Santorini</a></li>
            <li><a href="#">Tokyo</a></li>
            <li><a href="#">New York</a></li>
            <li><a href="#">Maldives</a></li>
          </ul>
        </div>

        <!-- Kolom 4 -->
        <div>
          <h4 class="judul-kolom">Contact Us</h4>
          <ul class="daftar-footer">
            <li>+1 (555) 123-4567</li>
            <li>hello@wanderly.com</li>
            <li>123 Travel Lane, New York</li>
          </ul>
          <br>
          <a href="#" class="tombol-utama">Plan Your Trip</a>
        </div>
      </div>

      <div class="hak-cipta">
        &copy; 2025 Wanderly. All rights reserved.
      </div>

    </div>
  </footer>

</body>
</html>