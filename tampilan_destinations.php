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
<body class="bg-sage text-ink font-sans antialiased selection-lime">

  <header class="sticky top-0 z-50 bg-forest backdrop-blur border-b border-white-10 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
      <a href="#beranda" id="merek" class="flex gap-3 shrink-0">
        <div class="leading-none">
          <span class="block font-serif text-xl font-semibold tracking-tight text-white">Wanderly</span>
          <span class="block text-[9px] font-semibold tracking-[0.22em] text-lime uppercase mt-1">Wisata &amp; Tur</span>
        </div>
      </a>

      <nav class="hide lg:flex items-center gap-5 text-sm font-medium" aria-label="Navigasi utama">
        <a href="#beranda" class="text-white-80 hover:text-lime transition-colors py-2">Beranda</a>
        <a href="#jelajah" class="text-lime font-semibold border-b-2 border-lime py-2">Destinasi</a>
        <a href="#tentang" class="text-white-80 hover:text-lime transition-colors py-2">Tentang</a>
        <a href="#jelajah" class="text-white-80 hover:text-lime transition-colors py-2">Layanan</a>
        <a href="#jelajah" class="text-white-80 hover:text-lime transition-colors py-2">Kategori</a>
        <a href="#ide-liburan" class="text-white-80 hover:text-lime transition-colors py-2">Ide liburan</a>
        <a href="lihat_destinasi.php" class="text-white-80 hover:text-lime transition-colors py-2">Kelola Wisata</a>
        <a href="#kontak" class="text-white-80 hover:text-lime transition-colors py-2">Kontak</a>
      </nav>

      <div class="flex items-center gap-3">
        <button id="cari-nav" type="button" aria-label="Cari destinasi" class="w-10 h-10 rounded-full border border-white-15 bg-white-5 hover:bg-white-10 hover:border-lime-60 flex items-center justify-center text-white transition">
          <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
          </svg>
        </button>

        <button id="tombol-rencana" type="button" class="hide sm:inline-flex items-center gap-2 bg-lime hover:lime-text text-forest font-semibold text-xs px-5 py-2.5 rounded-full transition">
          <span>Rencanakan kunjungan</span>
        </button>

        <button id="tombol-menu" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-ponsel" class="lg:hide w-10 h-10 rounded-full border border-white-15 bg-white-5 flex items-center text-white">
          <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </div>

    <div id="menu-ponsel" class="menu-ponsel sembunyi lg:hide bg-forest-soft border-t border-white-10 px-4 py-4 space-y-2 text-sm">
      <a href="#beranda" class="tautan-ponsel block px-3 py-2 rounded-md text-white-80 hover:bg-white-5 hover:text-lime">Beranda</a>
      <a href="#jelajah" class="tautan-ponsel block px-3 py-2 rounded-md text-white-80 hover:bg-white-5 hover:text-lime">Destinasi</a>
      <a href="#tentang" class="tautan-ponsel block px-3 py-2 rounded-md text-white-80 hover:bg-white-5 hover:text-lime">Tentang</a>
      <a href="#jelajah" class="tautan-ponsel block px-3 py-2 rounded-md text-white-80 hover:bg-white-5 hover:text-lime">Layanan</a>
      <a href="#jelajah" class="tautan-ponsel block px-3 py-2 rounded-md text-white-80 hover:bg-white-5 hover:text-lime">Kategori</a>
      <a href="#ide-liburan" class="tautan-ponsel block px-3 py-2 rounded-md text-white-80 hover:bg-white-5 hover:text-lime">Ide liburan</a>
      <a href="lihat_destinasi.php" class="tautan-ponsel block px-3 py-2 rounded-md text-white-80 hover:bg-white-5 hover:text-lime">Kelola Wisata</a>
      <a href="#kontak" class="tautan-ponsel block px-3 py-2 rounded-md text-white-80 hover:bg-white-5 hover:text-lime">Kontak</a>
      <button id="rencana-ponsel" type="button" class="w-full mt-2 bg-lime text-forest font-semibold py-2.5 rounded-full">Rencanakan kunjungan</button>
    </div>
  </header>

  <main id="utama">
  <section id="beranda" class="muncul">
    <section class="relative bg-forest text-white overflow-sembunyi">
      <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1552465011-b4e21bf6e79a?auto=format&fit=crop&w=1800&q=85" alt="" width="1800" height="1200" fetchpriority="high" class="w-full h-full object-cover opacity-35" />
        <div class="absolute inset-0 gradasi-kanan from-forest via-forest-90 to-forest-60"></div>
        <div class="absolute inset-0 gradasi-atas from-forest via-transparent to-transparent"></div>
      </div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28">
        <div class="max-w-3xl">
          <p class="inline-flex items-center gap-2 text-xs font-semibold tracking-[0.22em] text-lime uppercase mb-5">
            <span class="w-2 h-2 rounded-full bg-lime"></span>
            JELAJAHI &bull; TEMUKAN &bull; RENCANAKAN
          </p>
          <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold leading-[1.08] tracking-tight mb-6">
            Destinasi pilihan <span class="italic font-semibold text-lime">di seluruh dunia</span>
          </h1>
          <p class="text-base sm:text-lg text-muted-dark leading-relaxed max-w-2xl mb-9">
            Temukan pantai, jalur pegunungan, dan tempat bersejarah. Lihat harga tiket serta info kunjungan.
          </p>
          <div class="flex flex-wrap items-center gap-4">
            <a href="#jelajah" class="tombol-utama">
              <span>Lihat semua destinasi</span>
              <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="#jelajah" class="tombol-alt">
              <span>Jelajahi wisata</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <section id="jelajah" class="bg-sage border-b border-soft py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-7">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
          <div>
            <p class="text-[11px] font-semibold tracking-[0.2em] text-muted uppercase mb-2">DESTINASI</p>
            <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-ink leading-tight">
              Temukan tempat untuk dikunjungi
            </h2>
          </div>

          <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3 w-full lg:w-auto">
            <div class="sm:w-72">
              <label for="cari" class="block text-xs font-semibold mb-1">Cari destinasi</label>
              <div class="relative">
              <svg aria-hidden="true" class="w-4 h-4 text-muted absolute left-4 top-1/2 tengah-y pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
              </svg>
              <input
                id="cari"
                type="text"
                placeholder="Cari destinasi atau kegiatan..."
                class="w-full h-11 pl-11 pr-9 rounded-full bg-white border border-subtle text-sm text-ink placeholder:text-muted focus:outline-none focus:border-forest focus:ring-2 focus:ring-10 transition-all" />
              <button id="hapus-cari" type="button" aria-label="Hapus pencarian" class="sembunyi">&times;</button>
              </div>
            </div>

          </div>
        </div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-1">
          <div id="daftar-kategori" class="daftar-kategori flex items-center gap-2.5 overflow-x-auto no-scrollbar pb-1">
            <button type="button" data-category="all" aria-pressed="true" class="tombol-kategori aktif">
              <span class="titik-kategori"></span>
              <span>Semua</span>
            </button>
          </div>

          <div class="flex items-center gap-3 text-xs sm:text-sm text-muted font-medium shrink-0">
            <span id="jumlah-hasil" aria-live="polite" aria-atomic="true">Memuat destinasi...</span>
            <span id="jumlah-simpan" class="sembunyi">
              <span aria-hidden="true" class="text-red">&hearts;</span> <span id="angka-simpan">0</span> tersimpan
            </span>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-forest py-16 sm:py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
          <div>
            <p class="text-xs font-semibold tracking-[0.2em] text-lime uppercase mb-2">DESTINASI PILIHAN</p>
            <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-semibold text-white leading-tight">
              Pilih tempat untuk <span class="italic font-semibold text-lime">liburan berikutnya</span>
            </h2>
          </div>
          <p class="text-sm text-muted-dark max-w-md leading-relaxed">
            Lihat foto, info kunjungan, dan harga tiket setiap destinasi.
          </p>
        </div>

        <p id="status-muat" class="memuat" role="status">Memuat destinasi...</p>
        <div id="grid-wisata" class="grid-wisata" aria-live="polite"></div>

        <div id="galat-wisata" class="kotak-galat sembunyi" role="alert">
          <p class="font-serif text-2xl text-white mb-2">Data wisata tidak dapat dimuat</p>
          <p class="text-sm text-muted-dark">Periksa koneksi database, lalu muat ulang halaman.</p>
        </div>

        <div id="data-kosong" class="data-kosong sembunyi">
          <p class="font-serif text-2xl text-white mb-2">Wisata tidak ditemukan</p>
          <p class="text-sm text-muted-dark mb-6">Ubah pencarian atau filter, atau tambahkan data wisata aktif.</p>
          <button id="atur-ulang" type="button" class="tombol-utama">
            Hapus pencarian dan filter
          </button>
        </div>
      </div>
    </section>

  </section>
  <section id="detail-wisata" class="sembunyi muncul">
    <div class="relative bg-forest text-white overflow-sembunyi">
      <div class="absolute inset-0">
        <img id="sampul-detail" alt="" width="1800" height="1200" class="sembunyi w-full h-full object-cover opacity-40" />
        <div class="absolute inset-0 gradasi-kanan from-forest via-forest-85 to-forest-45"></div>
        <div class="absolute inset-0 gradasi-atas from-forest via-transparent to-transparent"></div>
      </div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        <button id="tombol-kembali" type="button" class="tombol-kembali">
          <span>&larr;</span>
          <span>Kembali ke semua destinasi</span>
        </button>

        <div class="flex flex-wrap items-center gap-3 mb-4">
          <span id="label-detail" class="label-detail-wisata"></span>
          <span id="nilai-detail" class="sembunyi nilai-detail-wisata"></span>
        </div>

        <h1 id="judul-detail" class="judul-detail-wisata"></h1>
        <p id="ket-detail" class="ket-detail-wisata"></p>
      </div>
    </div>

    <div class="bg-sage py-12 sm:py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <div class="lg:col-span-8 space-y-8">
            <div id="galeri" class="grid grid-cols-1 gap-4 sembunyi">
              <button type="button" data-gallery-idx="0" aria-label="Lihat foto wisata" class="tombol-galeri h-52 sm:h-48 rounded-xl overflow-sembunyi border border-soft bg-white relative">
                <img id="foto-galeri-0" alt="" width="900" height="700" class="foto-galeri" />
              </button>
            </div>

            <article class="bg-white border border-subtle rounded-xl p-6 sm:p-8 shadow-sm">
              <p class="text-[11px] font-semibold tracking-[0.18em] text-green-700 uppercase mb-1.5">INFO KUNJUNGAN</p>
              <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-ink mb-6">Lokasi &amp; jam buka</h2>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex items-start gap-4 p-4 rounded-lg bg-sage-light border border-subtle">
                  <div class="w-11 h-11 rounded-full bg-forest text-lime flex items-center justify-center shrink-0">
                    <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="text-sm font-semibold text-ink mb-1">Lokasi</h3>
                    <p id="lokasi" class="teks-detail-wisata"></p>
                    <p id="catatan-lokasi" class="catatan-detail-wisata sembunyi"></p>
                  </div>
                </div>

                <div class="flex items-start gap-4 p-4 rounded-lg bg-sage-light border border-subtle">
                  <div class="w-11 h-11 rounded-full bg-forest text-lime flex items-center justify-center shrink-0">
                    <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                  </div>
                  <div>
                    <h3 class="text-sm font-semibold text-ink mb-1">Jam buka</h3>
                    <p id="jam-buka" class="teks-detail-wisata"></p>
                    <p id="catatan-jam" class="catatan-detail-wisata sembunyi"></p>
                  </div>
                </div>
              </div>
            </article>

            <article id="tarif" class="kartu-bagian">
              <p class="text-[11px] font-semibold tracking-[0.18em] text-green-700 uppercase mb-1.5">HARGA TIKET</p>
              <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-ink mb-6">Harga tiket</h2>

              <div class="daftar-tiket" id="daftar-tiket"></div>
            </article>
          </div>

          <!-- The raised panel keeps the booking decision prominent beside the destination's rates. -->
          <aside id="kartu-pesan" class="kartu-pesan">
            <p class="text-[11px] font-semibold tracking-[0.18em] text-muted uppercase mb-1">PEMESANAN</p>
            <div class="flex items-end justify-between border-b border-subtle pb-4 mb-5">
              <h2 class="font-serif text-2xl font-semibold text-ink">Pesan kunjungan</h2>
              <div class="text-right">
                <span class="block text-[11px] text-muted">Mulai dari</span>
                <strong id="harga-awal" class="harga-awal">Rp0</strong>
              </div>
            </div>

            <form id="form-pesan" class="form-pesan">
              <div>
                <label for="tgl-kunjungan" class="block text-xs font-semibold text-ink mb-1.5">Tanggal kunjungan</label>
                <input
                  id="tgl-kunjungan"
                  type="date"
                  value="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                  min="<?= date('Y-m-d') ?>"
                  required
                  class="w-full h-11 px-3.5 rounded-lg border border-subtle bg-sage-50 text-sm text-ink focus:outline-none focus:border-forest"
                />
              </div>

              <div>
                <label for="jenis-tiket" class="block text-xs font-semibold text-ink mb-1.5">Jenis tiket</label>
                <select
                  id="jenis-tiket"
                  class="w-full h-11 px-3.5 rounded-lg border border-subtle bg-sage-50 text-sm text-ink focus:outline-none focus:border-forest cursor-pointer"
                >
                  <option value="">Pilih jenis tiket</option>
                </select>
              </div>

              <div>
                <label for="jumlah-tiket" class="block text-xs font-semibold text-ink mb-1.5">Jumlah tiket</label>
                <input
                  id="jumlah-tiket"
                  type="number"
                  min="1"
                  value="1"
                  required
                  class="w-full h-11 px-3.5 rounded-lg border border-subtle bg-sage-50 text-sm text-ink focus:outline-none focus:border-forest"
                />
              </div>

              <div class="flex items-center justify-between py-4 border-y border-subtle">
                <span class="text-sm font-semibold text-ink">Total harga tiket</span>
                <strong id="total-harga" class="total-harga" aria-live="polite" aria-atomic="true">Rp0</strong>
              </div>

              <button
                id="tombol-pesan"
                type="submit"
                class="w-full h-12 rounded-full bg-lime hover:lime-bg text-forest font-semibold text-sm flex items-center justify-center gap-2 transition-all angkat-tuding active:scale-95"
              >
                <span>Pesan tiket sekarang</span>
                <span aria-hidden="true">&rarr;</span>
              </button>

              <p class="text-center text-xs text-muted flex items-center justify-center gap-1.5 pt-1">
                <svg aria-hidden="true" class="w-3.5 h-3.5 text-forest" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Bisa dibatalkan hingga 24 jam sebelum kunjungan</span>
              </p>
            </form>
          </aside>

          <aside id="pesan-tutup" class="sembunyi pesan-tutup">
            <p class="text-[11px] font-semibold tracking-[0.18em] text-muted uppercase mb-2">INFO PEMESANAN</p>
            <h2 class="font-serif text-2xl font-semibold text-ink mb-3">Info tiket belum tersedia</h2>
            <p class="text-sm text-muted leading-relaxed">
              Belum ada tiket aktif yang tersedia untuk
              <span id="catatan-pesan" class="font-semibold"></span>.
            </p>
          </aside>
        </div>
      </div>
    </div>

    <section id="fasilitas" class="bg-forest text-white py-16 sm:py-20 border-t border-white-10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
          <p class="text-xs font-semibold tracking-[0.2em] text-lime uppercase mb-2">FASILITAS DI LOKASI</p>
          <h2 class="font-serif text-3xl sm:text-4xl font-semibold">Termasuk dalam Tiket Anda</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <article class="bg-forest-soft border border-white-10 rounded-xl p-6">
            <div class="w-11 h-11 rounded-full bg-white-5 text-lime flex items-center justify-center mb-4">
              <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
            </div>
            <h3 class="font-serif text-lg font-semibold mb-2">Antar-Jemput Pulau</h3>
            <p class="text-xs text-muted-dark leading-relaxed">Layanan antar-jemput pesisir terjadwal yang menghubungkan titik pandang tebing dan pantai.</p>
          </article>

          <article class="bg-forest-soft border border-white-10 rounded-xl p-6">
            <div class="w-11 h-11 rounded-full bg-white-5 text-lime flex items-center justify-center mb-4">
              <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m8 3 4 8 5-5 5 15H2L8 3z"/></svg>
            </div>
            <h3 class="font-serif text-lg font-semibold mb-2">Jalur Terawat</h3>
            <p class="text-xs text-muted-dark leading-relaxed">Jalur punggungan yang aman dan bertanda jelas dengan pos penjaga di sepanjang rute.</p>
          </article>

          <article class="bg-forest-soft border border-white-10 rounded-xl p-6">
            <div class="w-11 h-11 rounded-full bg-white-5 text-lime flex items-center justify-center mb-4">
              <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
            </div>
            <h3 class="font-serif text-lg font-semibold mb-2">Dek Panorama</h3>
            <p class="text-xs text-muted-dark leading-relaxed">Dek khusus matahari terbit dan terbenam di atas teluk berair biru kehijauan.</p>
          </article>

          <article class="bg-forest-soft border border-white-10 rounded-xl p-6">
            <div class="w-11 h-11 rounded-full bg-white-5 text-lime flex items-center justify-center mb-4">
              <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" x2="6" y1="2" y2="4"/><line x1="10" x2="10" y1="2" y2="4"/><line x1="14" x2="14" y1="2" y2="4"/></svg>
            </div>
            <h3 class="font-serif text-lg font-semibold mb-2">Kafe Lokal</h3>
            <p class="text-xs text-muted-dark leading-relaxed">Kelapa muda segar, kopi lokal pilihan, dan paviliun istirahat yang teduh.</p>
          </article>
        </div>
      </div>
    </section>

  </section>
  </main>

  <footer class="bg-forest text-white border-t border-white-10">
    <div id="ide-liburan" class="ide-liburan">
      <div class="bg-forest-soft border border-white-10 rounded-xl p-6 sm:p-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-xl bg-white-5 border border-white-10 text-lime flex items-center justify-center shrink-0">
            <svg aria-hidden="true" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
          </div>
          <div>
            <h2 class="font-serif text-xl sm:text-2xl font-semibold text-white">
              Dapatkan <span class="italic text-lime">ide liburan</span>
            </h2>
            <p class="text-xs sm:text-sm text-muted-dark mt-0.5">Alamat email hanya disimpan di perangkat ini. Tidak ada email yang dikirim.</p>
          </div>
        </div>

        <form id="form-ide" class="form-ide">
          <div class="w-full sm:w-72">
            <label for="surel" class="block text-xs font-semibold text-white mb-1.5">Alamat email</label>
            <input
              id="surel"
              type="email"
              required
              autocomplete="email"
              placeholder="nama@email.com"
              class="h-12 w-full px-5 rounded-full bg-white text-ink text-sm placeholder:text-muted focus:outline-none focus:ring-2 focus:ring-lime"
            />
          </div>
          <button
            id="kirim-ide"
            type="submit"
            class="h-12 px-7 rounded-full bg-lime hover:lime-bg text-forest font-semibold text-sm inline-flex items-center justify-center gap-2 transition-all shrink-0 cursor-pointer"
          >
            <span>Daftar</span>
          </button>
        </form>
      </div>
      <p id="pesan-ide" class="pesan-ide" role="status" aria-live="polite"></p>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
        <div id="tentang" class="tentang">
          <a href="#beranda" class="tautan-merek">
            <div class="leading-none">
              <span class="block font-serif text-lg font-semibold text-white">Wanderly</span>
              <span class="block text-[8px] font-semibold tracking-[0.22em] text-lime uppercase mt-1">Wisata &amp; Tur</span>
            </div>
          </a>
          <p class="text-xs sm:text-sm text-muted-dark leading-relaxed max-w-xs">
            Temukan tempat untuk dikunjungi, cek informasinya, dan simpan rencana tiket bersama Wanderly.
          </p>
        </div>

        <div>
          <h3 class="text-sm font-semibold text-white mb-4">Tautan</h3>
          <ul class="space-y-2.5 text-xs sm:text-sm text-muted-dark">
            <li><a href="#jelajah" class="tautan-kaki hover:text-lime transition-colors">Destinasi</a></li>
            <li><a href="#jelajah" class="hover:text-lime transition-colors">Kategori</a></li>
            <li><a href="#tentang" class="hover:text-lime transition-colors">Tentang Wanderly</a></li>
            <li><a href="#jelajah" class="hover:text-lime transition-colors">Layanan</a></li>
            <li><a href="#ide-liburan" class="hover:text-lime transition-colors">Ide liburan</a></li>
          </ul>
        </div>

        <div>
          <h3 class="text-sm font-semibold text-white mb-4">Destinasi populer</h3>
          <ul id="wisata-populer" class="space-y-2.5 text-xs sm:text-sm text-muted-dark">
          </ul>
        </div>

        <div id="kontak">
          <h3 class="text-sm font-semibold text-white mb-4">Kontak</h3>
          <p class="text-xs sm:text-sm text-muted-dark leading-relaxed">Informasi kontak belum tersedia.</p>
        </div>
      </div>
    </div>

    <div class="border-t border-white-10 py-5 text-center text-xs text-muted-dark">
      &copy; <?= date('Y') ?> Wanderly Travel &amp; Tours.
    </div>
  </footer>

  <!-- Dialog elevation separates reservation review from the page behind it. -->
  <div id="dialog-pesan" class="sembunyi kotak-dialog" role="dialog" aria-modal="true" aria-labelledby="dialog-title" tabindex="-1">
    <div class="kotak-dialog-box muncul">
      <p id="status-dialog" class="status-kotak-dialog">RINGKASAN PESANAN</p>
      <h2 id="judul-dialog" class="judul-kotak-dialog">Periksa pesanan Anda</h2>
      <p id="ket-dialog" class="ket-kotak-dialog">Pesanan hanya disimpan di perangkat ini. Tidak ada pembayaran yang diproses.</p>
      <div id="ringkas-dialog" class="ringkas-kotak-dialog"></div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <button id="konfirmasi-pesan" type="button" class="confirm-btn">
          Konfirmasi pesanan
        </button>
        <button id="tutup-dialog" type="button" class="close-btn">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <div id="dialog-galeri" class="sembunyi kotak-dialog" role="dialog" aria-modal="true" aria-label="Pratinjau foto destinasi" tabindex="-1">
    <button id="tutup-galeri" type="button" aria-label="Tutup pratinjau foto" class="tutup-galeri">&times;</button>
    <img id="foto-besar" alt="" width="1200" height="900" class="foto-besar" />
  </div>

  <noscript><p class="fixed bottom-4 left-4 right-4 z-50 rounded-lg bg-white p-4 text-ink shadow-lg">Aktifkan JavaScript untuk mencari destinasi dan menyimpan pesanan.</p></noscript>
  <script src="js/script.js?v=<?= filemtime(__DIR__ . '/js/script.js') ?>" defer></script>
</body>
</html>
