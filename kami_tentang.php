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

    /* ================= BAGIAN TENTANG PLATFORM ================= */
    .bagian-tentang {
      padding: 60px 0;
    }

    .baris-tentang {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 36px;
      align-items: center;
    }

    .judul-bagian {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      color: #05242b;
      margin-bottom: 14px;
      line-height: 1.2;
    }

    .paragraf {
      font-size: 13px;
      color: #4f625f;
      margin-bottom: 12px;
    }

    .grid-statistik {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    .kartu-statistik {
      background-color: #ffffff;
      border: 1px solid #dcded8;
      border-radius: 10px;
      padding: 20px;
    }

    .angka-statistik {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      color: #2c7a4b;
      margin-bottom: 4px;
    }

    .judul-statistik {
      display: block;
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 2px;
    }

    .ket-statistik {
      font-size: 11.5px;
      color: #5b6b69;
    }

    /* ================= BAGIAN KEUNGGULAN (GELAP) ================= */
    .bagian-keunggulan {
      background-color: #05242b;
      color: #ffffff;
      padding: 60px 0;
      text-align: center;
    }

    .judul-putih {
      font-family: 'Playfair Display', serif;
      font-size: 32px;
      color: #ffffff;
      margin-bottom: 30px;
    }

    .grid-keunggulan {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      text-align: left;
    }

    .kartu-keunggulan {
      background-color: #072d35;
      border: 1px solid #1e4b54;
      border-radius: 12px;
      padding: 20px;
    }

    .judul-keunggulan {
      font-family: 'Playfair Display', serif;
      font-size: 16px;
      margin-bottom: 6px;
    }

    .ket-keunggulan {
      font-size: 12px;
      color: #cccccc;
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

      .baris-tentang {
        grid-template-columns: 1fr;
      }

      .grid-keunggulan {
        grid-template-columns: repeat(2, 1fr);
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

  <!-- ================= BAGIAN TENTANG PLATFORM ================= -->
  <section class="bagian-tentang">
    <div class="wadah">
      <div class="baris-tentang">

        <div>
          <span class="label-kecil label-hijau-tua">TENTANG PLATFORM</span>
          <h2 class="judul-bagian">Satu Tempat untuk Menemukan, Membandingkan, dan Merencanakan Perjalanan</h2>
          <p class="paragraf">
            Daripada membuka banyak tab dan membaca ulasan yang belum tentu benar, Wanderly menghadirkan destinasi pilihan, jadwal musim terbaik, dan paket siap pesan dalam satu halaman web yang mudah digunakan.
          </p>
          <p class="paragraf">
            Setiap daftar wisata diaudit langsung oleh spesialis daerah kami, mencakup penginapan ramah lingkungan, tur budaya, dan transportasi privat tanpa biaya tersembunyi.
          </p>
        </div>

        <div class="grid-statistik">
          <div class="kartu-statistik">
            <div class="angka-statistik">140+</div>
            <strong class="judul-statistik">Destinasi Pilihan</strong>
            <span class="ket-statistik">Terverifikasi di 6 benua</span>
          </div>
          <div class="kartu-statistik">
            <div class="angka-statistik">18.500+</div>
            <strong class="judul-statistik">Wisatawan Aktif</strong>
            <span class="ket-statistik">Perjalanan sejak 2016</span>
          </div>
          <div class="kartu-statistik">
            <div class="angka-statistik">4.9/5</div>
            <strong class="judul-statistik">Rating Platform</strong>
            <span class="ket-statistik">Ulasan pasca-perjalanan</span>
          </div>
          <div class="kartu-statistik">
            <div class="angka-statistik">100%</div>
            <strong class="judul-statistik">Kompensasi Karbon</strong>
            <span class="ket-statistik">Mitra iklim terverifikasi</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= BAGIAN KEUNGGULAN ================= -->
  <section class="bagian-keunggulan">
    <div class="wadah">
      <span class="label-kecil">KEUNGGULAN PLATFORM</span>
      <h2 class="judul-putih">Mengapa Wisatawan Memilih Wanderly</h2>

      <div class="grid-keunggulan">
        <div class="kartu-keunggulan">
          <h3 class="judul-keunggulan">Filter Kategori Cerdas</h3>
          <p class="ket-keunggulan">Cocokkan destinasi berdasarkan gaya perjalanan, wilayah, dan musim terbaik.</p>
        </div>
        <div class="kartu-keunggulan">
          <h3 class="judul-keunggulan">Mitra Lokal Terverifikasi</h3>
          <p class="ket-keunggulan">Setiap penginapan, pemandu, dan operator tur diperiksa keamanannya.</p>
        </div>
        <div class="kartu-keunggulan">
          <h3 class="judul-keunggulan">Harga Transparan</h3>
          <p class="ket-keunggulan">Rincian paket lengkap di awal tanpa biaya kejutan saat memesan.</p>
        </div>
        <div class="kartu-keunggulan">
          <h3 class="judul-keunggulan">Layanan 24/7</h3>
          <p class="ket-keunggulan">Tim spesialis wisata siap membantu sebelum dan selama perjalanan Anda.</p>
        </div>
      </div>
    </div>
  </section>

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
          <img class="foto-tim" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80" alt="Elena Vance">
          <div class="isi-tim">
            <span class="jabatan-tim">PENDIRI &amp; DIREKTUR UTAMA</span>
            <h3 class="nama-tim">Elena Vance</h3>
            <p class="deskripsi-tim">Mengawasi strategi platform, kurasi destinasi, dan kemitraan perhotelan global.</p>
            <span class="email-tim">elena@wanderly.com</span>
          </div>
        </div>

        <div class="kartu-tim">
          <img class="foto-tim" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80" alt="Mateo Silva">
          <div class="isi-tim">
            <span class="jabatan-tim">KEPALA OPERASIONAL</span>
            <h3 class="nama-tim">Mateo Silva</h3>
            <p class="deskripsi-tim">Memimpin standar keselamatan lapangan, logistik ekspedisi, dan jaringan pemandu.</p>
            <span class="email-tim">mateo@wanderly.com</span>
          </div>
        </div>

        <div class="kartu-tim">
          <img class="foto-tim" src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=600&q=80" alt="Sora Takahashi">
          <div class="isi-tim">
            <span class="jabatan-tim">DIREKTUR BUDAYA &amp; MITRA</span>
            <h3 class="nama-tim">Sora Takahashi</h3>
            <p class="deskripsi-tim">Mengelola program wisata berbasis komunitas, lokakarya pengrajin, dan kualitas tamu.</p>
            <span class="email-tim">sora@wanderly.com</span>
          </div>
        </div>
      </div>

      <!-- Info Perusahaan -->
      <div class="kotak-info-perusahaan">
        <div class="isi-perusahaan">
          <span class="label-kecil label-hijau-tua">OPERATOR RESMI</span>
          <strong>Wanderly Travel &amp; Tours Ltd.</strong>
          <span>Izin Tour Operator #WT-84920</span>
        </div>
        <div class="isi-perusahaan">
          <span class="label-kecil label-hijau-tua">KANTOR PUSAT</span>
          <strong>123 Travel Lane, Suite 400</strong>
          <span>New York, NY 10001, USA</span>
        </div>
        <div class="isi-perusahaan">
          <span class="label-kecil label-hijau-tua">JAM OPERASIONAL</span>
          <strong>Senin - Sabtu: 08.00 - 20.00</strong>
          <span>Layanan Darurat 24/7</span>
        </div>
        <div class="isi-perusahaan">
          <span class="label-kecil label-hijau-tua">KONTAK RESMI</span>
          <strong>+1 (555) 123-4567</strong>
          <span>hello@wanderly.com</span>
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