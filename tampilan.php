<?php
$categories = [
    ['key' => 'all', 'label' => 'Semua'],
    ['key' => 'Beaches & Islands', 'label' => 'Pantai'],
    ['key' => 'Adventure & Trekking', 'label' => 'Petualangan'],
    ['key' => 'Culture & Heritage', 'label' => 'Budaya'],
    ['key' => 'Nature & Wildlife', 'label' => 'Alam'],
    ['key' => 'Luxury & Relaxation', 'label' => 'Santai'],
];

$trustBadges = [
    ['title' => 'Perjalanan tepercaya', 'desc' => 'Info jelas sebelum memesan', 'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>'],
    ['title' => 'Harga jelas', 'desc' => 'Harga tiket terlihat sejak awal', 'icon' => '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
    ['title' => 'Pemandu lokal', 'desc' => 'Mengenal daerah setempat', 'icon' => '<circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/>'],
    ['title' => 'Bantuan 24 jam', 'desc' => 'Bantuan kapan pun diperlukan', 'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'],
    ['title' => 'Jaga alam', 'desc' => 'Hormati alam dan warga setempat', 'icon' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>'],
];

$usdToIdr = 16000;
$pricingTiers = [
    ['price' => 35 * $usdToIdr, 'formatted' => 'Rp' . number_format(35 * $usdToIdr, 0, ',', '.'), 'title' => 'Tiket dewasa (usia 13+)', 'desc' => 'Akses tebing, bus pulau, dan biaya masuk'],
    ['price' => 20 * $usdToIdr, 'formatted' => 'Rp' . number_format(20 * $usdToIdr, 0, ',', '.'), 'title' => 'Tiket anak atau pelajar (usia 4-12)', 'desc' => 'Jalur jalan kaki dengan pemandu dan perlengkapan keselamatan'],
    ['price' => 95 * $usdToIdr, 'formatted' => 'Rp' . number_format(95 * $usdToIdr, 0, ',', '.'), 'title' => 'Tur pribadi dengan pemandu', 'desc' => 'Pemandu lokal, perjalanan dengan kapal, dan makan siang dekat tebing'],
];

$amenities = [
    ['title' => 'Bus pulau', 'desc' => 'Bus terjadwal menghubungkan tempat melihat pemandangan dan pantai.', 'icon' => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>'],
    ['title' => 'Jalur jalan kaki', 'desc' => 'Jalur yang jelas dengan pos pemeriksaan keselamatan.', 'icon' => '<path d="m8 3 4 8 5-5 5 15H2L8 3z"/>'],
    ['title' => 'Titik pandang', 'desc' => 'Tempat untuk melihat matahari terbit, matahari terbenam, dan laut.', 'icon' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l1.41-1.41"/>'],
    ['title' => 'Kafe dan tempat istirahat', 'desc' => 'Nikmati kelapa, kopi Bali, atau beristirahat di tempat teduh.', 'icon' => '<path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" x2="6" y1="2" y2="4"/><line x1="10" x2="10" y1="2" y2="4"/><line x1="14" x2="14" y1="2" y2="4"/>'],
];

$popularLinks = [
    'bali' => 'Bali, Indonesia',
    'santorini' => 'Santorini, Yunani',
    'kyoto' => 'Kyoto, Jepang',
    'machu-picchu' => 'Machu Picchu, Peru',
    'bora-bora' => 'Bora Bora',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Temukan destinasi, lihat info kunjungan, dan simpan rencana tiket bersama Wanderly Travel & Tours." />
  <title>Wanderly Travel &amp; Tours | Destinasi dan Pemesanan</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>" />
</head>
<body class="latar-sage teks-tinta jenis-sans antialias pilihan-lime">

  <header class="melekat atas-0 lapisan-50 latar-hutan buram-latar garis-bawah garis-putih-10 teks-putih">
    <div class="lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8 tinggi-20 baris-flex rata-tengah rata-ujung jarak-4">
      <a href="#tampilan-daftar" id="logo-merek" class="baris jarak-3 susut-0">
        <div class="tinggi-baris-rapat">
          <span class="blok jenis-serif teks-xl tebal jarak-huruf-rapat teks-putih">Wanderly</span>
          <span class="blok teks-[9px] tebal-tegas jarak-huruf-[0.22em] teks-lime huruf-kapital jarak-atas-1">Wisata &amp; Tur</span>
        </div>
      </a>

      <nav class="sembunyi besar:baris rata-tengah jarak-5 teks-kecil tebal-sedang" aria-label="Navigasi utama">
        <a href="#tampilan-daftar" class="teks-putih-80 tuding:teks-lime transisi-warna bantalan-vertikal-2">Beranda</a>
        <a href="#kontrol-daftar" class="teks-lime tebal garis-bawah-2 garis-lime bantalan-vertikal-2">Destinasi</a>
        <a href="#tentang" class="teks-putih-80 tuding:teks-lime transisi-warna bantalan-vertikal-2">Tentang</a>
        <a href="#keunggulan-layanan" class="teks-putih-80 tuding:teks-lime transisi-warna bantalan-vertikal-2">Layanan</a>
        <a href="#kontrol-daftar" class="teks-putih-80 tuding:teks-lime transisi-warna bantalan-vertikal-2">Kategori</a>
        <a href="#bagian-ide-liburan" class="teks-putih-80 tuding:teks-lime transisi-warna bantalan-vertikal-2">Ide liburan</a>
        <a href="#kontak" class="teks-putih-80 tuding:teks-lime transisi-warna bantalan-vertikal-2">Kontak</a>
      </nav>

      <div class="baris-flex rata-tengah jarak-3">
        <button id="tombol-cari-navigasi" type="button" aria-label="Cari destinasi" class="lebar-10 tinggi-10 bulat garis garis-putih-15 latar-putih-5 tuding:putih-10 tuding:garis-lime baris rata-tengah rata-tengah-isi teks-putih transisi">
          <svg aria-hidden="true" class="lebar-5 tinggi-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
          </svg>
        </button>

        <button id="tombol-rencanakan-kunjungan" type="button" class="sembunyi kecil:baris rata-tengah jarak-2 latar-lime tuding:lime-teks teks-hutan tebal teks-sangat-kecil bantalan-samping-5 bantalan-vertikal-2.5 bulat transisi">
          <span>Rencanakan kunjungan</span>
        </button>

        <button id="tombol-menu-seluler" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-seluler" class="besar:sembunyi lebar-10 tinggi-10 bulat garis garis-putih-15 latar-putih-5 baris rata-tengah teks-putih">
          <svg aria-hidden="true" class="lebar-5 tinggi-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </div>

    <div id="menu-seluler" class="menu-seluler tersembunyi besar:sembunyi latar-hutan-muda garis-atas garis-putih-10 bantalan-samping-4 bantalan-vertikal-4 ruang-y-2 teks-sm">
      <a href="#tampilan-daftar" class="tautan-navigasi-seluler blok bantalan-samping-3 bantalan-vertikal-2 sudut-sedang teks-putih-80 tuding:putih-5 tuding:teks-lime">Beranda</a>
      <a href="#kontrol-daftar" class="tautan-navigasi-seluler blok bantalan-samping-3 bantalan-vertikal-2 sudut-sedang teks-putih-80 tuding:putih-5 tuding:teks-lime">Destinasi</a>
      <a href="#tentang" class="tautan-navigasi-seluler blok bantalan-samping-3 bantalan-vertikal-2 sudut-sedang teks-putih-80 tuding:putih-5 tuding:teks-lime">Tentang</a>
      <a href="#keunggulan-layanan" class="tautan-navigasi-seluler blok bantalan-samping-3 bantalan-vertikal-2 sudut-sedang teks-putih-80 tuding:putih-5 tuding:teks-lime">Layanan</a>
      <a href="#kontrol-daftar" class="tautan-navigasi-seluler blok bantalan-samping-3 bantalan-vertikal-2 sudut-sedang teks-putih-80 tuding:putih-5 tuding:teks-lime">Kategori</a>
      <a href="#bagian-ide-liburan" class="tautan-navigasi-seluler blok bantalan-samping-3 bantalan-vertikal-2 sudut-sedang teks-putih-80 tuding:putih-5 tuding:teks-lime">Ide liburan</a>
      <a href="#kontak" class="tautan-navigasi-seluler blok bantalan-samping-3 bantalan-vertikal-2 sudut-sedang teks-putih-80 tuding:putih-5 tuding:teks-lime">Kontak</a>
      <button id="tombol-rencanakan-seluler" type="button" class="lebar-penuh jarak-atas-2 latar-lime teks-hutan tebal bantalan-vertikal-2.5 bulat">Rencanakan kunjungan</button>
    </div>
  </header>

  <main id="konten-utama">
  <section id="tampilan-daftar" class="animasi-masuk">
    <section class="relatif latar-hutan teks-putih luapan-tersembunyi">
      <div class="mutlak sisi-0">
        <img src="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1800&q=85" alt="" width="1800" height="1200" fetchpriority="high" class="lebar-penuh tinggi-penuh objek-penuhi opasitas-35" />
        <div class="mutlak sisi-0 gradasi-kanan dari-hutan melalui-hutan-90 ke-hutan-60"></div>
        <div class="mutlak sisi-0 gradasi-atas dari-hutan melalui-transparan ke-transparan"></div>
      </div>

      <div class="relatif lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8 bantalan-vertikal-20 kecil:vertikal-28">
        <div class="lebar-maks-3xl">
          <p class="baris-sebaris-flex rata-tengah jarak-2 teks-xs tebal-tegas jarak-huruf-[0.22em] teks-lime huruf-kapital jarak-bawah-5">
            <span class="lebar-2 tinggi-2 bulat latar-lime"></span>
            JELAJAHI • TEMUKAN • RENCANAKAN
          </p>
          <h1 class="jenis-serif teks-4xl kecil:teks-5xl besar:teks-6xl tebal tinggi-baris-[1.08] jarak-huruf-rapat jarak-bawah-6">
            Destinasi pilihan <span class="miring tebal-tegas teks-lime">di seluruh dunia</span>
          </h1>
          <p class="teks-dasar kecil:teks-lg teks-muted-gelap tinggi-baris-lega lebar-maks-2xl jarak-bawah-9">
            Temukan pantai, jalur pegunungan, dan tempat bersejarah. Lihat harga tiket serta info kunjungan.
          </p>
          <div class="baris-flex baris-bungkus rata-tengah jarak-4">
            <a href="#kontrol-daftar" class="aksi-utama">
              <span>Lihat semua destinasi</span>
              <span aria-hidden="true">→</span>
            </a>
            <button id="tombol-bali-unggulan" type="button" class="aksi-sekunder">
              <span>Lihat Bali</span>
            </button>
          </div>
        </div>
      </div>
    </section>

    <section id="kontrol-daftar" class="latar-sage garis-bawah garis-halus bantalan-vertikal-12">
      <div class="lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8 jarak-vertikal-7">
        <div class="baris-flex kolom-flex besar:baris-flex besar:rata-akhir rata-ujung jarak-6">
          <div>
            <p class="teks-[11px] tebal jarak-huruf-[0.2em] teks-muted huruf-kapital jarak-bawah-2">DESTINASI</p>
            <h2 class="jenis-serif teks-2xl kecil:teks-3xl tebal teks-tinta tinggi-baris-padat">
              Temukan tempat untuk dikunjungi
            </h2>
          </div>

          <div class="baris-flex kolom-flex kecil:baris-flex isi-regang kecil:rata-akhir jarak-3 lebar-penuh besar:lebar-otomatis">
            <div class="kecil:lebar-72">
              <label for="masukan-pencarian" class="blok teks-sangat-kecil tebal-teks jarak-bawah-1">Cari destinasi</label>
              <div class="relatif">
              <svg aria-hidden="true" class="lebar-4 tinggi-4 teks-muted mutlak kiri-4 atas-tengah geser-naik-setengah interaksi-penunjuk-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
              </svg>
              <input
                id="masukan-pencarian"
                type="text"
                placeholder="Cari destinasi atau kegiatan..."
                class="lebar-penuh tinggi-11 bantalan-kiri-11 bantalan-kanan-9 bulat latar-putih garis garis-batas-halus teks-sm teks-tinta petunjuk:teks-muted fokus:tanpa-garis fokus:garis-hutan fokus:cincin-2 fokus:cincin-10 transisi-semua" />
              <button id="tombol-hapus-pencarian" type="button" aria-label="Hapus pencarian" class="tersembunyi">×</button>
              </div>
            </div>

            <div class="kecil:lebar-44">
              <label for="pilih-wilayah" class="blok teks-sangat-kecil tebal-teks jarak-bawah-1">Wilayah</label>
              <select
                id="pilih-wilayah"
                class="lebar-penuh tinggi-11 bantalan-samping-4 bulat latar-putih garis garis-batas-halus teks-sm tebal-sedang teks-tinta fokus:tanpa-garis fokus:garis-hutan kursor-penunjuk">
                <option value="all">Semua wilayah</option>
                <option value="Asia">Asia</option>
                <option value="Europe">Eropa</option>
                <option value="Americas">Amerika</option>
                <option value="Oceania">Oseania</option>
              </select>
            </div>
          </div>
        </div>

        <div class="baris-flex kolom-flex sedang:baris-flex sedang:rata-tengah rata-ujung jarak-4 bantalan-atas-1">
          <div id="daftar-kategori" class="daftar-kategori baris rata-tengah jarak-2.5 geser-horizontal tanpa-bilah-gulir bantalan-bawah-1">
            <?php foreach ($categories as $i => $cat): ?>
              <?php $isFirst = $i === 0; ?>
              <button
                type="button"
                data-category="<?= htmlspecialchars($cat['key']) ?>"
                class="pilihan-kategori <?= $isFirst ? 'terpilih' : '' ?>">
                <span class="titik-kategori <?= $isFirst ? '' : 'tersembunyi' ?>"></span>
                <span><?= htmlspecialchars($cat['label']) ?></span>
              </button>
            <?php endforeach; ?>
          </div>

          <div class="baris-flex rata-tengah jarak-3 teks-xs kecil:teks-sm teks-muted tebal-sedang susut-0">
            <span id="penghitung-hasil" aria-live="polite" aria-atomic="true">Menampilkan 9 dari 9 destinasi</span>
            <span id="penghitung-favorit" class="tersembunyi">
              <span aria-hidden="true" class="teks-merah">♥</span> <span id="jumlah-favorit">0</span> tersimpan
            </span>
          </div>
        </div>
      </div>
    </section>

    <section class="latar-hutan bantalan-vertikal-16 kecil:vertikal-20">
      <div class="lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8">
        <div class="baris-flex kolom-flex sedang:baris-flex sedang:rata-akhir rata-ujung jarak-6 jarak-bawah-12">
          <div>
            <p class="teks-xs tebal jarak-huruf-[0.2em] teks-lime huruf-kapital jarak-bawah-2">DESTINASI PILIHAN</p>
            <h2 class="jenis-serif teks-3xl kecil:teks-4xl besar:teks-5xl tebal teks-putih tinggi-baris-padat">
              Pilih tempat untuk <span class="miring tebal-tegas teks-lime">liburan berikutnya</span>
            </h2>
          </div>
          <p class="teks-sm teks-muted-gelap lebar-maks-md tinggi-baris-lega">
            Lihat foto, info kunjungan, dan harga tiket setiap destinasi.
          </p>
        </div>

        <p id="status-memuat-destinasi" class="status-memuat" role="status">Memuat destinasi...</p>
        <div id="kisi-destinasi" class="kisi-destinasi" aria-live="polite"></div>

        <div id="kesalahan-destinasi" class="keadaan-kesalahan tersembunyi" role="alert">
          <p class="jenis-serif teks-2xl teks-putih jarak-bawah-2">Destinasi tidak dapat ditampilkan</p>
          <p class="teks-sm teks-muted-gelap">Muat ulang halaman untuk mencoba lagi.</p>
        </div>

        <div id="keadaan-kosong" class="keadaan-kosong tersembunyi">
          <p class="jenis-serif teks-2xl teks-putih jarak-bawah-2">Destinasi tidak ditemukan</p>
          <p class="teks-sm teks-muted-gelap jarak-bawah-6">Ubah kata pencarian atau pilihan filter.</p>
          <button id="tombol-atur-filter" type="button" class="tombol-utama">
            Hapus pencarian dan filter
          </button>
        </div>
      </div>
    </section>

    <section id="keunggulan-layanan" class="keunggulan-layanan latar-sage bantalan-vertikal-14 garis-bawah garis-halus">
      <div class="lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8">
        <div class="kisi kisi-kolom-2 kecil:kisi-3 besar:kisi-5 jarak-6">
          <?php foreach ($trustBadges as $idx => $badge): ?>
            <div class="<?= $idx === 4 ? 'kolom-span-2 kecil:rentang-1 ' : '' ?>baris-flex kolom-flex rata-tengah jarak-2 teks-tengah bantalan-vertikal-2">
              <div class="teks-hutan baris-flex rata-tengah rata-tengah-isi">
                <svg aria-hidden="true" class="lebar-5 tinggi-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $badge['icon'] ?></svg>
              </div>
              <div>
                <h3 class="teks-sm tebal teks-tinta"><?= htmlspecialchars($badge['title']) ?></h3>
                <p class="teks-xs teks-muted"><?= htmlspecialchars($badge['desc']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

  </section>
  <section id="tampilan-rincian" class="tersembunyi animasi-masuk">
    <div class="relatif latar-hutan teks-putih luapan-tersembunyi">
      <div class="mutlak sisi-0">
        <img id="gambar-utama-rincian" src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1800&q=85" alt="" width="1800" height="1200" class="lebar-penuh tinggi-penuh objek-penuhi opasitas-40" />
        <div class="mutlak sisi-0 gradasi-kanan dari-hutan melalui-hutan-85 ke-hutan-45"></div>
        <div class="mutlak sisi-0 gradasi-atas dari-hutan melalui-transparan ke-transparan"></div>
      </div>

      <div class="relatif lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8 bantalan-vertikal-14 kecil:vertikal-20">
        <button id="tombol-kembali-daftar" type="button" class="tombol-kembali">
          <span>←</span>
          <span>Kembali ke semua destinasi</span>
        </button>

        <div class="baris-flex baris-bungkus rata-tengah jarak-3 jarak-bawah-4">
          <span id="label-rincian" class="label-rincian">Pantai &amp; Budaya</span>
          <span id="penilaian-rincian" class="penilaian-rincian">
            <span class="teks-lime">4,9 ★</span>
            <span>(342 ulasan)</span>
          </span>
        </div>

        <h1 id="judul-rincian" class="judul-rincian">
          Nusa Penida dan <span class="miring tebal-tegas teks-lime">Ubud, Bali</span>
        </h1>
        <p id="deskripsi-rincian" class="deskripsi-rincian">
          Kunjungi tebing dan pura air di Bali, atau berenang di teluk yang jernih. Lihat info tiket sebelum berangkat.
        </p>
      </div>
    </div>

    <div class="latar-sage bantalan-vertikal-12 kecil:vertikal-16">
      <div class="lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8">
        <div class="kisi kisi-kolom-1 besar:kisi-12 jarak-8 rata-awal">
          <div class="besar:rentang-8 jarak-vertikal-8">
            <div id="galeri-rincian" class="galeri-rincian">
              <button type="button" data-gallery-idx="0" aria-label="Lihat foto Bali 1" class="tombol-galeri kolom-span-2 kecil:rentang-1 tinggi-52 kecil:tinggi-48 sudut-besar luapan-tersembunyi garis garis-halus latar-putih relatif">
                <img id="gambar-galeri-0" src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=900&q=85" alt="" width="900" height="700" class="gambar-galeri" />
              </button>
              <button type="button" data-gallery-idx="1" aria-label="Lihat foto Bali 2" class="tombol-galeri tinggi-40 kecil:tinggi-48 sudut-besar luapan-tersembunyi garis garis-halus latar-putih relatif">
                <img id="gambar-galeri-1" src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=85" alt="" width="700" height="700" class="gambar-galeri" />
              </button>
              <button type="button" data-gallery-idx="2" aria-label="Lihat foto Bali 3" class="tombol-galeri tinggi-40 kecil:tinggi-48 sudut-besar luapan-tersembunyi garis garis-halus latar-putih relatif">
                <img id="gambar-galeri-2" src="https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?auto=format&fit=crop&w=700&q=85" alt="" width="700" height="700" class="gambar-galeri" />
              </button>
            </div>

            <article class="latar-putih garis garis-batas-halus sudut-besar bantalan-6 kecil:bantalan-8 bayangan-halus">
              <p class="teks-[11px] tebal jarak-huruf-[0.18em] teks-hijau-700 huruf-kapital jarak-bawah-1.5">INFO KUNJUNGAN</p>
              <h2 class="jenis-serif teks-2xl kecil:teks-3xl tebal teks-tinta jarak-bawah-6">Lokasi &amp; jam buka</h2>

              <div class="kisi kisi-kolom-1 kecil:kisi-2 jarak-4">
                <div class="baris-flex rata-awal jarak-4 bantalan-4 sudut-xl latar-sage-muda garis garis-batas-halus">
                  <div class="lebar-11 tinggi-11 bulat latar-hutan teks-lime baris-flex rata-tengah rata-tengah-isi susut-0">
                    <svg aria-hidden="true" class="lebar-5 tinggi-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="teks-sm tebal teks-tinta jarak-bawah-1">Lokasi</h3>
                    <p id="lokasi-rincian" class="teks-rincian">
                      Bunga Mekar, Nusa Penida dan Ubud Ridge, Bali 80771, Indonesia
                    </p>
                    <p id="lokasi-rincian-tambahan" class="teks-rincian-tambahan">
                      75 menit dari Bandara Ngurah Rai
                    </p>
                  </div>
                </div>

                <div class="baris-flex rata-awal jarak-4 bantalan-4 sudut-xl latar-sage-muda garis garis-batas-halus">
                  <div class="lebar-11 tinggi-11 bulat latar-hutan teks-lime baris-flex rata-tengah rata-tengah-isi susut-0">
                    <svg aria-hidden="true" class="lebar-5 tinggi-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="teks-sm tebal teks-tinta jarak-bawah-1">Jam buka</h3>
                    <p id="jam-rincian" class="teks-rincian">
                      Setiap hari pukul 06.00-18.30 WITA
                    </p>
                    <p id="jam-rincian-tambahan" class="teks-rincian-tambahan">
                      Perahu terakhir dan batas masuk: 17.30
                    </p>
                  </div>
                </div>
              </div>
            </article>

            <article id="bagian-tarif" class="bagian-kartu">
              <p class="teks-[11px] tebal jarak-huruf-[0.18em] teks-hijau-700 huruf-kapital jarak-bawah-1.5">HARGA TIKET</p>
              <h2 class="jenis-serif teks-2xl kecil:teks-3xl tebal teks-tinta jarak-bawah-6">Harga tiket</h2>

              <div class="daftar-pilihan-tiket" id="daftar-pilihan-tiket">
                <?php foreach ($pricingTiers as $tier): ?>
                  <button type="button" data-tier-price="<?= $tier['price'] ?>" class="opsi-tiket lebar-penuh teks-kiri baris rata-tengah rata-ujung jarak-4 bantalan-4 sudut-sedang garis garis-halus tuding:garis-hutan latar-sage-muda transisi">
                    <div>
                      <h3 class="teks-sm tebal teks-tinta"><?= htmlspecialchars($tier['title']) ?></h3>
                      <p class="teks-xs teks-muted jarak-atas-0.5"><?= htmlspecialchars($tier['desc']) ?></p>
                    </div>
                    <span class="jenis-serif teks-lg kecil:teks-xl tebal teks-hutan susut-0"><?= $tier['formatted'] ?></span>
                  </button>
                <?php endforeach; ?>
              </div>
            </article>
          </div>

          <!-- The raised panel keeps the booking decision prominent beside the destination's rates. -->
          <aside id="kartu-pemesanan" class="kartu-pemesanan">
            <p class="teks-[11px] tebal jarak-huruf-[0.18em] teks-muted huruf-kapital jarak-bawah-1">PEMESANAN</p>
            <div class="baris-flex rata-akhir rata-ujung garis-bawah garis-batas-halus bantalan-bawah-4 jarak-bawah-5">
              <h2 class="jenis-serif teks-2xl tebal teks-tinta">Pesan kunjungan</h2>
              <div class="teks-kanan">
                <span class="blok teks-[11px] teks-muted">Mulai dari</span>
                <strong id="harga-awal-pemesanan" class="harga-awal"><?= $pricingTiers[0]['formatted'] ?></strong>
              </div>
            </div>

            <form id="formulir-pemesanan" class="formulir-pemesanan">
              <div>
                <label for="tanggal-kunjungan" class="blok teks-xs tebal-tegas teks-tinta jarak-bawah-1.5">Tanggal kunjungan</label>
                <input
                  id="tanggal-kunjungan"
                  type="date"
                  value="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                  min="<?= date('Y-m-d') ?>"
                  required
                  class="lebar-penuh tinggi-11 bantalan-samping-3.5 sudut-xl garis garis-batas-halus latar-sage-50 teks-sm teks-tinta fokus:tanpa-garis fokus:garis-hutan"
                />
              </div>

              <div>
                <label for="jenis-tiket" class="blok teks-xs tebal-tegas teks-tinta jarak-bawah-1.5">Jenis tiket</label>
                <select
                  id="jenis-tiket"
                  data-child-price="<?= $pricingTiers[1]['price'] ?>"
                  class="lebar-penuh tinggi-11 bantalan-samping-3.5 sudut-xl garis garis-batas-halus latar-sage-50 teks-sm teks-tinta fokus:tanpa-garis fokus:garis-hutan kursor-penunjuk"
                >
                  <?php foreach ($pricingTiers as $tier): ?>
                    <option value="<?= $tier['price'] ?>"><?= htmlspecialchars($tier['title']) ?>, <?= $tier['formatted'] ?> per orang</option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Stacking labels above controls preserves room for 44px buttons in the sticky card. -->
              <div class="kisi kisi-kolom-1 kecil:kisi-2 besar:kisi-1 ekstra:kisi-2 jarak-3 bantalan-atas-1">
                <div class="baris-flex kolom-flex rata-awal jarak-3 bantalan-3 sudut-xl garis garis-batas-halus latar-sage-40">
                  <div>
                    <strong class="blok teks-xs tebal teks-tinta">Dewasa</strong>
                    <span class="teks-[11px] teks-muted">Usia 13 tahun ke atas</span>
                  </div>
                  <div class="baris-flex lebar-penuh rata-tengah rata-akhir-isi jarak-2">
                    <button type="button" data-step="-1" data-target="adults" aria-label="Kurangi satu orang dewasa" class="tombol-pengubah-jumlah">−</button>
                    <span id="jumlah-dewasa" class="jumlah-tamu">2</span>
                    <button type="button" data-step="1" data-target="adults" aria-label="Tambah satu orang dewasa" class="tombol-pengubah-jumlah">+</button>
                  </div>
                </div>

                <div class="baris-flex kolom-flex rata-awal jarak-3 bantalan-3 sudut-xl garis garis-batas-halus latar-sage-40">
                  <div>
                    <strong class="blok teks-xs tebal teks-tinta">Anak-anak</strong>
                    <span class="teks-[11px] teks-muted"><?= $pricingTiers[1]['formatted'] ?> per anak, usia 4-12 tahun</span>
                  </div>
                  <div class="baris-flex lebar-penuh rata-tengah rata-akhir-isi jarak-2">
                    <button type="button" data-step="-1" data-target="children" aria-label="Kurangi satu anak" disabled class="tombol-pengubah-jumlah">−</button>
                    <span id="jumlah-anak" class="jumlah-tamu">0</span>
                    <button type="button" data-step="1" data-target="children" aria-label="Tambah satu anak" class="tombol-pengubah-jumlah">+</button>
                  </div>
                </div>
              </div>

              <div class="baris-flex rata-tengah rata-ujung bantalan-vertikal-4 garis-atas-bawah garis-batas-halus">
                <span class="teks-sm tebal-tegas teks-tinta">Total harga tiket</span>
                <strong id="total-harga" class="total-harga" aria-live="polite" aria-atomic="true">Rp<?= number_format(2 * $pricingTiers[0]['price'], 0, ',', '.') ?></strong>
              </div>

              <button
                id="tombol-pesan-tiket"
                type="submit"
                class="lebar-penuh tinggi-12 bulat latar-lime tuding:lime-latar teks-hutan tebal teks-sm baris-flex rata-tengah rata-tengah-isi jarak-2 transisi-semua tuding:geser-naik tekan:skala-95"
              >
                <span>Pesan tiket sekarang</span>
                <span aria-hidden="true">→</span>
              </button>

              <p class="teks-tengah teks-xs teks-muted baris-flex rata-tengah rata-tengah-isi jarak-1.5 bantalan-atas-1">
                <svg aria-hidden="true" class="lebar-3.5 tinggi-3.5 teks-hutan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Bisa dibatalkan hingga 24 jam sebelum kunjungan</span>
              </p>
            </form>
          </aside>

          <aside id="pemesanan-tidak-tersedia" class="tersembunyi pemesanan-tidak-tersedia">
            <p class="teks-[11px] tebal jarak-huruf-[0.18em] teks-muted huruf-kapital jarak-bawah-2">INFO PEMESANAN</p>
            <h2 class="jenis-serif teks-2xl tebal teks-tinta jarak-bawah-3">Info tiket belum tersedia</h2>
            <p class="teks-sm teks-muted tinggi-baris-lega">
              Harga tiket dan fasilitas baru tersedia untuk Bali. Info kunjungan untuk
              <span id="tanpa-info-pesan" class="tebal-teks"></span>
              belum tersedia. Periksa info setempat sebelum berangkat.
            </p>
          </aside>
        </div>
      </div>
    </div>

    <!-- Equal-weight cards reflect four coequal amenities included with the visit. -->
    <section id="bagian-fasilitas" class="bagian-fasilitas">
      <div class="lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8">
        <div class="teks-tengah lebar-maks-2xl margin-samping-otomatis jarak-bawah-12">
          <p class="teks-xs tebal jarak-huruf-[0.2em] teks-lime huruf-kapital jarak-bawah-2">FASILITAS</p>
          <h2 class="jenis-serif teks-3xl kecil:teks-4xl tebal">Fasilitas yang termasuk dalam tiket</h2>
        </div>

        <div class="kisi kisi-kolom-1 kecil:kisi-2 besar:kisi-4 jarak-6">
          <?php foreach ($amenities as $item): ?>
            <article class="latar-hutan-muda garis garis-putih-10 sudut-besar bantalan-6 tuding:lime-garis40 transisi-warna">
              <div class="lebar-11 tinggi-11 bulat latar-putih-5 teks-lime baris-flex rata-tengah rata-tengah-isi jarak-bawah-4">
                <svg aria-hidden="true" class="lebar-5 tinggi-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $item['icon'] ?></svg>
              </div>
              <h3 class="jenis-serif teks-lg tebal jarak-bawah-2"><?= htmlspecialchars($item['title']) ?></h3>
              <p class="teks-xs teks-muted-gelap tinggi-baris-lega"><?= htmlspecialchars($item['desc']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </section>
  </main>

  <footer class="latar-hutan teks-putih garis-atas garis-putih-10">
    <div id="bagian-ide-liburan" class="bagian-ide-liburan">
      <div class="latar-hutan-muda garis garis-putih-10 sudut-besar bantalan-6 kecil:bantalan-8 baris-flex kolom-flex besar:baris-flex rata-awal besar:rata-tengah rata-ujung jarak-6">
        <div class="baris-flex rata-tengah jarak-4">
          <div class="lebar-12 tinggi-12 sudut-besar latar-putih-5 garis garis-putih-10 teks-lime baris-flex rata-tengah rata-tengah-isi susut-0">
            <svg aria-hidden="true" class="lebar-6 tinggi-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
          </div>
          <div>
            <h2 class="jenis-serif teks-xl kecil:teks-2xl tebal teks-putih">
              Dapatkan <span class="miring teks-lime">ide liburan</span>
            </h2>
            <p class="teks-xs kecil:teks-sm teks-muted-gelap jarak-atas-0.5">Alamat email hanya disimpan di perangkat ini. Tidak ada email yang dikirim.</p>
          </div>
        </div>

        <form id="formulir-ide-liburan" class="formulir-ide-liburan">
          <div class="lebar-penuh kecil:lebar-72">
            <label for="surel-ide-liburan" class="blok teks-xs tebal-tegas teks-putih jarak-bawah-1.5">Alamat email</label>
            <input
              id="surel-ide-liburan"
              type="email"
              required
              autocomplete="email"
              placeholder="nama@email.com"
              class="tinggi-12 lebar-penuh bantalan-samping-5 bulat latar-putih teks-tinta teks-sm petunjuk:teks-muted fokus:tanpa-garis fokus:cincin-2 fokus:cincin-lime"
            />
          </div>
          <button
            id="tombol-daftar-ide"
            type="submit"
            class="tinggi-12 bantalan-samping-7 bulat latar-lime tuding:lime-latar teks-hutan tebal teks-sm baris-sebaris-flex rata-tengah rata-tengah-isi jarak-2 transisi-semua susut-0 kursor-penunjuk"
          >
            <span>Daftar</span>
          </button>
        </form>
      </div>
      <p id="umpan-balik-ide" class="umpan-balik-ide" role="status" aria-live="polite"></p>
    </div>

    <div class="lebar-maks-7xl margin-samping-otomatis bantalan-samping-4 kecil:samping-6 besar:samping-8 bantalan-vertikal-14">
      <div class="kisi kisi-kolom-1 kecil:kisi-2 besar:kisi-4 jarak-10">
        <div id="tentang" class="tentang">
          <a href="#tampilan-daftar" class="tautan-merek">
            <div class="tinggi-baris-rapat">
              <span class="blok jenis-serif teks-lg tebal teks-putih">Wanderly</span>
              <span class="blok teks-[8px] tebal-tegas jarak-huruf-[0.22em] teks-lime huruf-kapital jarak-atas-1">Wisata &amp; Tur</span>
            </div>
          </a>
          <p class="teks-xs kecil:teks-sm teks-muted-gelap tinggi-baris-lega lebar-maks-xs">
            Temukan tempat untuk dikunjungi, cek informasinya, dan simpan rencana tiket bersama Wanderly.
          </p>
        </div>

        <div>
          <h3 class="teks-sm tebal teks-putih jarak-bawah-4">Tautan</h3>
          <ul class="jarak-vertikal-2.5 teks-xs kecil:teks-sm teks-muted-gelap">
            <li><a href="#kontrol-daftar" class="tautan-daftar-footer tuding:teks-lime transisi-warna">Destinasi</a></li>
            <li><a href="#kontrol-daftar" class="tuding:teks-lime transisi-warna">Kategori</a></li>
            <li><a href="#tentang" class="tuding:teks-lime transisi-warna">Tentang Wanderly</a></li>
            <li><a href="#keunggulan-layanan" class="tuding:teks-lime transisi-warna">Layanan</a></li>
            <li><a href="#bagian-ide-liburan" class="tuding:teks-lime transisi-warna">Ide liburan</a></li>
          </ul>
        </div>

        <div>
          <h3 class="teks-sm tebal teks-putih jarak-bawah-4">Destinasi populer</h3>
          <ul class="jarak-vertikal-2.5 teks-xs kecil:teks-sm teks-muted-gelap">
            <?php foreach ($popularLinks as $id => $label): ?>
              <li><button type="button" data-dest-id="<?= $id ?>" class="tombol-destinasi-footer tuding:teks-lime transisi-warna"><?= htmlspecialchars($label) ?></button></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div id="kontak">
          <h3 class="teks-sm tebal teks-putih jarak-bawah-4">Kontak</h3>
          <p class="teks-xs kecil:teks-sm teks-muted-gelap tinggi-baris-lega">Informasi kontak belum tersedia.</p>
        </div>
      </div>
    </div>

    <div class="garis-atas garis-putih-10 bantalan-vertikal-5 teks-tengah teks-xs teks-muted-gelap">
      &copy; <?= date('Y') ?> Wanderly Travel &amp; Tours.
    </div>
  </footer>

  <!-- Dialog elevation separates reservation review from the page behind it. -->
  <div id="dialog-pemesanan" class="tersembunyi dialog-latar" role="dialog" aria-modal="true" aria-labelledby="judul-dialog" tabindex="-1">
    <div class="isi-dialog animasi-masuk">
      <p id="status-dialog" class="status-dialog">RINGKASAN PESANAN</p>
      <h2 id="judul-dialog" class="judul-dialog">Periksa pesanan Anda</h2>
      <p id="deskripsi-dialog" class="deskripsi-dialog">Pesanan hanya disimpan di perangkat ini. Tidak ada pembayaran yang diproses.</p>
      <div id="ringkasan-dialog" class="ringkasan-dialog"></div>
      <div class="kisi kisi-kolom-1 kecil:kisi-2 jarak-3">
        <button id="tombol-konfirmasi-pemesanan" type="button" class="tombol-konfirmasi">
          Konfirmasi pesanan
        </button>
        <button id="tombol-tutup-dialog" type="button" class="tombol-tutup">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <div id="dialog-galeri" class="tersembunyi dialog-latar" role="dialog" aria-modal="true" aria-label="Pratinjau foto destinasi" tabindex="-1">
    <button id="tombol-tutup-galeri" type="button" aria-label="Tutup pratinjau foto" class="tombol-tutup-galeri">×</button>
    <img id="gambar-galeri-besar" alt="" width="1200" height="900" class="gambar-galeri-besar" />
  </div>

  <noscript><p class="posisi-tetap bawah-4 kiri-4 kanan-4 lapisan-50 sudut-xl latar-putih bantalan-4 teks-tinta bayangan-besar">Aktifkan JavaScript untuk mencari destinasi dan menyimpan pesanan.</p></noscript>
  <script src="js/script.js?v=<?= filemtime(__DIR__ . '/js/script.js') ?>" defer></script>
</body>
</html>
