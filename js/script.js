

let DESTINATIONS = [];

const state = {
  searchQuery: '',
  selectedCategory: 'all',
  wishlist: new Set(),
  activeDestination: null,
  quantity: 1,
  pendingReservation: null,
  lastFocusedElement: null,
};

const el = {
  directoryView: document.getElementById('home'),
  detailView: document.getElementById('detail'),
  grid: document.getElementById('dest-grid'),
  loading: document.getElementById('loading-status'),
  error: document.getElementById('dest-error'),
  emptyState: document.getElementById('empty-state'),
  resultsCounter: document.getElementById('result-count'),
  wishlistCounter: document.getElementById('saved-count'),
  wishlistCountNum: document.getElementById('saved-num'),
  searchInput: document.getElementById('search'),
  clearSearchBtn: document.getElementById('clear-search'),
  categoryList: document.getElementById('category-list'),
  resetFiltersBtn: document.getElementById('reset-filters'),
  popularDestinations: document.getElementById('popular-destinations'),
  detailHeroImg: document.getElementById('detail-cover'),
  detailBadge: document.getElementById('detail-label'),
  detailRating: document.getElementById('detail-rating'),
  detailTitle: document.getElementById('detail-title'),
  detailDescription: document.getElementById('detail-desc'),
  detailLocation: document.getElementById('location'),
  detailLocationSub: document.getElementById('location-note'),
  detailHours: document.getElementById('hours'),
  detailHoursSub: document.getElementById('hours-note'),
  gallery: document.getElementById('gallery'),
  galleryImage: document.getElementById('gallery-img-0'),
  ratesSection: document.getElementById('rates'),
  ticketList: document.getElementById('ticket-list'),
  bookingCard: document.getElementById('booking-card'),
  bookingUnavailable: document.getElementById('booking-off'),
  bookingUnavailableDestination: document.getElementById('booking-note'),
  visitDate: document.getElementById('visit-date'),
  ticketType: document.getElementById('ticket-type'),
  ticketQuantity: document.getElementById('ticket-quantity'),
  bookingFromPrice: document.getElementById('start-price'),
  totalPrice: document.getElementById('total'),
  bookingForm: document.getElementById('booking-form'),
  bookingModal: document.getElementById('booking-dialog'),
  modalSummary: document.getElementById('dialog-summary'),
  modalStatus: document.getElementById('dialog-status'),
  modalTitle: document.getElementById('dialog-title'),
  modalDescription: document.getElementById('dialog-desc'),
  confirmReservationBtn: document.getElementById('confirm-booking'),
  closeModalBtn: document.getElementById('close-dialog'),
  lightboxModal: document.getElementById('gallery-dialog'),
  lightboxImg: document.getElementById('gallery-large'),
  closeLightboxBtn: document.getElementById('gallery-close'),
};

function formatIDR(amount) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(amount);
}

function escapeHTML(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function getPhotoUrl(value) {
  const path = String(value ?? '').trim();
  if (!path) return '';

  try {
    const url = new URL(path, window.location.href);
    if (url.protocol !== 'http:' && url.protocol !== 'https:') {
      throw new Error('Protokol foto tidak didukung.');
    }
    return url.href;
  } catch (error) {
    console.error(`Path foto wisata tidak valid: ${path}`, error);
    return '';
  }
}

function formatTime(value) {
  const time = String(value ?? '').trim();
  return time ? time.slice(0, 5) : '';
}

function mapDestination(row) {
  const id = Number(row.id_wisata);
  const name = String(row.nama_wisata ?? '').trim();
  const category = String(row.kategori ?? '').trim();
  if (!Number.isSafeInteger(id) || id < 1 || !name || !category || !Array.isArray(row.tiket)) {
    throw new Error('Data wisata dari server tidak sesuai dengan skema database.');
  }

  const tickets = row.tiket.map((ticket) => {
    const ticketId = Number(ticket.id_tiket);
    const price = Number(ticket.harga);
    const quota = Number(ticket.kuota);
    const ticketName = String(ticket.nama_tiket ?? '').trim();
    if (
      !Number.isSafeInteger(ticketId) || ticketId < 1 || !ticketName ||
      !Number.isFinite(price) || price < 0 ||
      !Number.isSafeInteger(quota) || quota < 0
    ) {
      throw new Error(`Data tiket wisata ${id} tidak sesuai dengan skema database.`);
    }
    return { id: ticketId, name: ticketName, price, quota };
  });

  const cover = getPhotoUrl(row.foto);
  return {
    id: String(id),
    name,
    category,
    categoryLabel: category,
    description: String(row.deskripsi ?? '').trim(),
    location: String(row.lokasi ?? '').trim(),
    openingTime: formatTime(row.jam_buka),
    closingTime: formatTime(row.jam_tutup),
    cover,
    gallery: cover ? [cover] : [],
    tickets,
  };
}

function showDirectoryView(scrollTarget = null) {
  el.detailView.classList.add('hidden');
  el.directoryView.classList.remove('hidden');
  if (scrollTarget) {
    requestAnimationFrame(() => document.querySelector(scrollTarget)?.scrollIntoView({ behavior: 'smooth' }));
  } else {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
}

function showDetailView(destId) {
  const dest = DESTINATIONS.find((item) => item.id === String(destId));
  if (!dest) {
    throw new Error(`Wisata dengan ID ${destId} tidak ditemukan.`);
  }
  state.activeDestination = dest;

  if (dest.cover) {
    el.detailHeroImg.src = dest.cover;
    el.detailHeroImg.alt = dest.name;
    el.detailHeroImg.classList.remove('hidden');
  } else {
    el.detailHeroImg.removeAttribute('src');
    el.detailHeroImg.alt = '';
    el.detailHeroImg.classList.add('hidden');
  }
  el.detailBadge.textContent = dest.category;
  el.detailRating.classList.add('hidden');
  el.detailTitle.textContent = dest.name;
  el.detailDescription.textContent = dest.description || 'Deskripsi belum tersedia.';
  el.detailLocation.textContent = dest.location || 'Lokasi belum tersedia.';
  el.detailLocationSub.textContent = '';
  el.detailLocationSub.classList.add('hidden');
  const hours = [dest.openingTime, dest.closingTime].filter(Boolean).join(' - ');
  el.detailHours.textContent = hours || 'Jam operasional belum tersedia.';
  el.detailHoursSub.textContent = '';
  el.detailHoursSub.classList.add('hidden');

  el.gallery.classList.toggle('hidden', !dest.cover);
  if (dest.cover) {
    el.galleryImage.src = dest.cover;
    el.galleryImage.alt = `Foto ${dest.name}`;
  } else {
    el.galleryImage.removeAttribute('src');
    el.galleryImage.alt = '';
  }

  const hasTickets = dest.tickets.length > 0;
  const hasAvailableTickets = dest.tickets.some((ticket) => ticket.quota > 0);
  el.ratesSection.classList.toggle('hidden', !hasTickets);
  el.bookingCard.classList.toggle('hidden', !hasAvailableTickets);
  el.bookingUnavailable.classList.toggle('hidden', hasAvailableTickets);
  el.bookingUnavailableDestination.textContent = dest.name;
  renderTickets(dest);
  state.quantity = 1;
  el.ticketQuantity.value = '1';
  calculateTotal();

  el.directoryView.classList.add('hidden');
  el.detailView.classList.remove('hidden');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderCategoryFilters() {
  const categories = [...new Set(DESTINATIONS.map((destination) => destination.category))];
  const fragment = document.createDocumentFragment();
  const allCategories = ['all', ...categories];

  allCategories.forEach((category, index) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.dataset.category = category;
    button.setAttribute('aria-pressed', String(index === 0));
    button.className = `category-btn${index === 0 ? ' selected' : ''}`;

    const dot = document.createElement('span');
    dot.className = `category-dot${index === 0 ? '' : ' hidden'}`;
    dot.setAttribute('aria-hidden', 'true');
    button.append(dot, document.createTextNode(index === 0 ? 'Semua' : category));
    fragment.append(button);
  });

  el.categoryList.replaceChildren(fragment);
}

function renderPopularDestinations() {
  const fragment = document.createDocumentFragment();
  DESTINATIONS.slice(0, 5).forEach((destination) => {
    const item = document.createElement('li');
    const button = document.createElement('button');
    button.type = 'button';
    button.dataset.destId = destination.id;
    button.className = 'footer-dest hover:text-lime transition-colors';
    button.textContent = destination.name;
    item.append(button);
    fragment.append(item);
  });
  el.popularDestinations.replaceChildren(fragment);
}

function renderTickets(destination) {
  el.ticketList.replaceChildren();
  el.ticketType.replaceChildren(new Option('Pilih jenis tiket', ''));
  el.ticketType.setCustomValidity('');
  el.ticketType.disabled = destination.tickets.length === 0;
  el.ticketQuantity.disabled = destination.tickets.length === 0;

  destination.tickets.forEach((ticket) => {
    const option = new Option(`${ticket.name} — ${formatIDR(ticket.price)}`, String(ticket.id));
    option.disabled = ticket.quota === 0;
    option.dataset.price = String(ticket.price);
    option.dataset.quota = String(ticket.quota);
    el.ticketType.add(option);

    const button = document.createElement('button');
    button.type = 'button';
    button.dataset.ticketId = String(ticket.id);
    button.disabled = ticket.quota === 0;
    button.className = 'ticket-option w-full text-left flex items-center justify-between gap-4 p-4 rounded-md border border-soft hover:border-forest bg-sage-light transition';

    const details = document.createElement('div');
    const title = document.createElement('h3');
    title.className = 'text-sm font-semibold text-ink';
    title.textContent = ticket.name;
    const quota = document.createElement('p');
    quota.className = 'text-xs text-muted mt-0.5';
    quota.textContent = ticket.quota > 0 ? `Kuota tersedia: ${ticket.quota}` : 'Tiket habis';
    details.append(title, quota);

    const price = document.createElement('span');
    price.className = 'font-serif text-lg sm:text-xl font-semibold text-forest shrink-0';
    price.textContent = formatIDR(ticket.price);
    button.append(details, price);
    el.ticketList.append(button);
  });

  if (destination.tickets.length === 0) {
    const empty = document.createElement('p');
    empty.className = 'text-sm text-muted';
    empty.textContent = 'Belum ada tiket untuk wisata ini.';
    el.ticketList.append(empty);
  }

  const firstAvailable = destination.tickets.find((ticket) => ticket.quota > 0);
  if (firstAvailable) {
    el.ticketType.value = String(firstAvailable.id);
    state.quantity = 1;
    el.ticketQuantity.max = String(firstAvailable.quota);
    el.ticketQuantity.value = '1';
  } else {
    el.ticketType.value = '';
    el.ticketQuantity.removeAttribute('max');
    el.bookingFromPrice.textContent = 'Rp0';
  }

  calculateTotal();
}

function renderDestinations() {
  const query = state.searchQuery.trim().toLowerCase();
  const filtered = DESTINATIONS.filter((dest) => {
    const matchesSearch =
      !query ||
      dest.name.toLowerCase().includes(query) ||
      dest.description.toLowerCase().includes(query) ||
      dest.category.toLowerCase().includes(query) ||
      dest.location.toLowerCase().includes(query);

    const matchesCategory = state.selectedCategory === 'all' || dest.category === state.selectedCategory;
    return matchesSearch && matchesCategory;
  });

  el.resultsCounter.textContent = `Menampilkan ${filtered.length} dari ${DESTINATIONS.length} destinasi`;
  el.loading.classList.add('hidden');
  el.error.classList.add('hidden');

  if (filtered.length === 0) {
    el.grid.innerHTML = '';
    el.emptyState.classList.remove('hidden');
    if (DESTINATIONS.length === 0) {
      el.emptyState.querySelector('p:first-child').textContent = 'Belum ada wisata aktif';
      el.emptyState.querySelector('p:nth-child(2)').textContent = 'Tambahkan wisata berstatus aktif melalui pengelolaan data.';
    } else {
      el.emptyState.querySelector('p:first-child').textContent = 'Wisata tidak ditemukan';
      el.emptyState.querySelector('p:nth-child(2)').textContent = 'Ubah pencarian atau filter.';

let daftarWisata = [];
let kataKunci = "";
let kategoriDipilih = "all";
let wisataAktif = null;
let pesananTerakhir = null;
let fokusTerakhir = null;
const daftarFavorit = new Set();

const beranda = document.getElementById("beranda");
const detailWisata = document.getElementById("detail-wisata");
const gridWisata = document.getElementById("grid-wisata");
const statusMuat = document.getElementById("status-muat");
const galatWisata = document.getElementById("galat-wisata");
const dataKosong = document.getElementById("data-kosong");
const jumlahHasil = document.getElementById("jumlah-hasil");
const kotakSimpan = document.getElementById("jumlah-simpan");
const angkaSimpan = document.getElementById("angka-simpan");

const inputCari = document.getElementById("cari");
const tombolHapusCari = document.getElementById("hapus-cari");
const daftarKategori = document.getElementById("daftar-kategori");
const tombolAturUlang = document.getElementById("atur-ulang");
const daftarPopuler = document.getElementById("wisata-populer");

const sampulDetail = document.getElementById("sampul-detail");
const labelDetail = document.getElementById("label-detail");
const nilaiDetail = document.getElementById("nilai-detail");
const judulDetail = document.getElementById("judul-detail");
const ketDetail = document.getElementById("ket-detail");
const lokasiDetail = document.getElementById("lokasi");
const catatanLokasi = document.getElementById("catatan-lokasi");
const jamBukaDetail = document.getElementById("jam-buka");
const catatanJam = document.getElementById("catatan-jam");
const galeri = document.getElementById("galeri");
const fotoGaleri = document.getElementById("foto-galeri-0");
const bagianTarif = document.getElementById("tarif");
const daftarTiket = document.getElementById("daftar-tiket");

const kartuPesan = document.getElementById("kartu-pesan");
const pesanTutup = document.getElementById("pesan-tutup");
const catatanPesan = document.getElementById("catatan-pesan");
const inputTanggal = document.getElementById("tgl-kunjungan");
const pilihTiket = document.getElementById("jenis-tiket");
const jumlahTiket = document.getElementById("jumlah-tiket");
const hargaAwal = document.getElementById("harga-awal");
const totalHarga = document.getElementById("total-harga");
const formPesan = document.getElementById("form-pesan");

const dialogPesan = document.getElementById("dialog-pesan");
const ringkasDialog = document.getElementById("ringkas-dialog");
const statusDialog = document.getElementById("status-dialog");
const judulDialog = document.getElementById("dialog-title");
const ketDialog = document.getElementById("ket-dialog");
const tombolKonfirmasi = document.getElementById("konfirmasi-pesan");
const tombolTutupDialog = document.getElementById("tutup-dialog");

const dialogGaleri = document.getElementById("dialog-galeri");
const fotoBesar = document.getElementById("foto-besar");
const tombolTutupGaleri = document.getElementById("tutup-galeri");

const menuPonsel = document.getElementById("menu-ponsel");
const tombolMenu = document.getElementById("tombol-menu");

function formatRupiah(angka) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0,
  }).format(angka);
}

function escapeHtml(teks) {
  return String(teks || "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

function ambilUrlFoto(path) {
  const teks = String(path || "").trim();
  if (teks === "") {
    return "";
  }

  if (/^[a-z][a-z0-9+.-]*:/i.test(teks)) {
    try {
      const url = new URL(teks);
      if (url.protocol === "http:" || url.protocol === "https:") {
        return url.href;
      }
    } catch (error) {
      return "";
    }
    return "";
  }

  const jalanLokal = teks.replace(/^\.?\//, "");
  try {
    const url = new URL(jalanLokal, window.location.href);
    if (url.protocol === "http:" || url.protocol === "https:") {
      return url.href;
    }
    return "";
  } catch (error) {
    return "";
  }
}

function aturTampil(elemen, tampil) {
  if (tampil) {
    elemen.classList.remove("sembunyi");
  } else {
    elemen.classList.add("sembunyi");
  }
}

function tampilkanBeranda(targetScroll) {
  aturTampil(detailWisata, false);
  aturTampil(beranda, true);

  if (targetScroll) {
    const tujuan = document.querySelector(targetScroll);
    if (tujuan) {
      tujuan.scrollIntoView({ behavior: "smooth" });
    }
  } else {
    window.scrollTo({ top: 0, behavior: "smooth" });
  }
}

function tampilkanDetail(idWisata) {
  const wisata = daftarWisata.find(function (item) {
    return item.id === String(idWisata);
  });
  if (!wisata) {
    return;
  }

  wisataAktif = wisata;

  if (wisata.foto) {
    sampulDetail.src = wisata.foto;
    sampulDetail.alt = wisata.nama;
    aturTampil(sampulDetail, true);
    fotoGaleri.src = wisata.foto;
    fotoGaleri.alt = "Foto " + wisata.nama;
    aturTampil(galeri, true);
  } else {
    sampulDetail.removeAttribute("src");
    aturTampil(sampulDetail, false);
    aturTampil(galeri, false);
  }

  labelDetail.textContent = wisata.kategori;
  aturTampil(nilaiDetail, false);
  judulDetail.textContent = wisata.nama;
  ketDetail.textContent = wisata.deskripsi || "Deskripsi belum ditambahkan.";
  lokasiDetail.textContent = wisata.lokasi || "Lokasi belum ditambahkan.";
  aturTampil(catatanLokasi, false);

  if (wisata.jamBuka && wisata.jamTutup) {
    jamBukaDetail.textContent = wisata.jamBuka + " - " + wisata.jamTutup;
  } else if (wisata.jamBuka) {
    jamBukaDetail.textContent = wisata.jamBuka;
  } else {
    jamBukaDetail.textContent = "Jam kunjungan belum ditambahkan.";
  }
  aturTampil(catatanJam, false);

  const punyaTiket = wisata.tiket.length > 0;
  const adaKuota = wisata.tiket.some(function (t) {
    return t.kuota > 0;
  });

  aturTampil(bagianTarif, punyaTiket);
  aturTampil(kartuPesan, adaKuota);
  aturTampil(pesanTutup, !adaKuota);
  catatanPesan.textContent = wisata.nama;

  tampilkanTiket(wisata);
  aturTampil(beranda, false);
  aturTampil(detailWisata, true);
  window.scrollTo({ top: 0, behavior: "smooth" });
}

function tampilkanKategori() {
  const daftarUnik = ["all"];
  daftarWisata.forEach(function (w) {
    if (!daftarUnik.includes(w.kategori)) {
      daftarUnik.push(w.kategori);
    }
  });

  let html = "";
  daftarUnik.forEach(function (kat, indeks) {
    const aktif = indeks === 0;
    const label = aktif ? "Semua" : kat;
    const kelasTombol = aktif ? "tombol-kategori aktif" : "tombol-kategori";
    const kelasTitik = aktif ? "titik-kategori" : "titik-kategori sembunyi";

    html += '<button type="button" data-category="' + escapeHtml(kat) + '" aria-pressed="' + aktif + '" class="' + kelasTombol + '">';
    html += '<span class="' + kelasTitik + '" aria-hidden="true"></span>';
    html += escapeHtml(label);
    html += "</button>";
  });

  daftarKategori.innerHTML = html;
}

function tampilkanPopuler() {
  let html = "";
  daftarWisata.slice(0, 5).forEach(function (w) {
    html += '<li><button type="button" data-dest-id="' + w.id + '" class="hover:text-lime transition-colors">' + escapeHtml(w.nama) + "</button></li>";
  });
  daftarPopuler.innerHTML = html;
}

function tampilkanTiket(wisata) {
  pilihTiket.innerHTML = '<option value="">Pilih jenis tiket</option>';

  if (wisata.tiket.length === 0) {
    pilihTiket.disabled = true;
    jumlahTiket.disabled = true;
    daftarTiket.innerHTML = '<p class="text-sm text-muted">Belum ada tiket untuk destinasi ini.</p>';
    hitungTotal();
    return;
  }

  pilihTiket.disabled = false;
  jumlahTiket.disabled = false;

  let html = "";
  let tiketPertama = null;

  wisata.tiket.forEach(function (t) {
    const opsi = new Option(t.nama + " \u2014 " + formatRupiah(t.price), String(t.id));
    if (t.kuota === 0) {
      opsi.disabled = true;
    } else if (!tiketPertama) {
      tiketPertama = t;
    }
    pilihTiket.add(opsi);

    const statusKuota = t.kuota > 0 ? "Kuota tersisa: " + t.kuota : "Tiket habis";
    const atributDisabled = t.kuota === 0 ? " disabled" : "";

    html += '<button type="button" data-ticket-id="' + t.id + '"' + atributDisabled + ' class="opsi-tiket w-full text-left flex items-center justify-between gap-4 p-4 rounded-md border border-soft hover:border-forest bg-sage-light transition">';
    html += '<div><h3 class="text-sm font-semibold text-ink">' + escapeHtml(t.nama) + "</h3>";
    html += '<p class="text-xs text-muted mt-1">' + statusKuota + "</p></div>";
    html += '<span class="font-serif text-lg sm:text-xl font-semibold text-forest shrink-0">' + formatRupiah(t.price) + "</span>";
    html += "</button>";
  });

  daftarTiket.innerHTML = html;
  jumlahTiket.value = "1";

  if (tiketPertama) {
    pilihTiket.value = String(tiketPertama.id);
    jumlahTiket.max = String(tiketPertama.kuota);
  } else {
    pilihTiket.value = "";
    jumlahTiket.removeAttribute("max");
  }

  hitungTotal();
}

function tampilkanDaftarWisata() {
  const kata = kataKunci.trim().toLowerCase();

  const hasil = daftarWisata.filter(function (w) {
    const cocokKata =
      kata === "" ||
      w.nama.toLowerCase().includes(kata) ||
      w.deskripsi.toLowerCase().includes(kata) ||
      w.kategori.toLowerCase().includes(kata) ||
      w.lokasi.toLowerCase().includes(kata);

    const cocokKategori = kategoriDipilih === "all" || w.kategori === kategoriDipilih;
    return cocokKata && cocokKategori;
  });

  jumlahHasil.textContent = "Menampilkan " + hasil.length + " dari " + daftarWisata.length + " destinasi";
  aturTampil(statusMuat, false);
  aturTampil(galatWisata, false);

  if (hasil.length === 0) {
    gridWisata.innerHTML = "";
    aturTampil(dataKosong, true);
    const judulKosong = dataKosong.querySelector("p:first-child");
    const ketKosong = dataKosong.querySelector("p:nth-child(2)");
    if (daftarWisata.length === 0) {
      judulKosong.textContent = "Belum ada wisata aktif";
      ketKosong.textContent = "Tambahkan destinasi melalui halaman pengelolaan.";
    } else {
      judulKosong.textContent = "Wisata tidak ditemukan";
      ketKosong.textContent = "Ubah pencarian atau filter.";
    }
    return;
  }

  el.emptyState.classList.add('hidden');
  el.grid.innerHTML = filtered
    .map((dest) => {
      const saved = state.wishlist.has(dest.id);
      const photo = dest.cover
        ? `<img src="${escapeHTML(dest.cover)}" alt="Pemandangan ${escapeHTML(dest.name)}" width="1200" height="900" loading="lazy" decoding="async" class="dest-img" />`
        : '';
      const subtitle = dest.location || dest.description || 'Informasi lokasi belum tersedia.';
      return `
        <article class="dest-card">
          <a href="#detail" data-open-destination="${dest.id}" class="dest-link" aria-label="Lihat info wisata ${escapeHTML(dest.name)}">
            ${photo}
            <div class="absolute inset-0 bg-gradient-to-t from-forest via-forest-45 to-black-25"></div>
            <div class="relative z-10 p-5 pr-16 flex items-start justify-between gap-2">
              <div class="flex flex-wrap items-center gap-2">
                <span class="bg-forest-80 border border-white-15 text-lime text-[11px] font-semibold px-3 py-1 rounded-full">${escapeHTML(dest.category)}</span>
              </div>
            </div>
            <div class="relative z-10 p-5 pt-0 flex items-end justify-between gap-4">
              <div>
                <h3 class="font-serif text-2xl font-semibold text-white flex items-start gap-2 mb-1.5">
                  <span>${escapeHTML(dest.name)}</span>
                </h3>
                <p class="text-xs text-white font-medium">${escapeHTML(subtitle)}</p>
              </div>
              <span class="dest-arrow" aria-hidden="true">→</span>
            </div>
          </a>
          <button type="button" data-wish-id="${dest.id}" aria-pressed="${saved}" aria-label="${saved ? 'Hapus' : 'Simpan'} ${escapeHTML(dest.name)} ${saved ? 'dari' : 'ke'} daftar favorit" class="fav-btn">
              <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="${saved ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="2">
                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
              </svg>
          </button>
        </article>`;
    })
    .join('');

  el.grid.querySelectorAll('[data-open-destination]').forEach((link) => {
    link.addEventListener('click', (event) => {
      event.preventDefault();
      showDetailView(link.dataset.openDestination);
    });
  });

  el.grid.querySelectorAll('.fav-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.wishId;
      if (state.wishlist.has(id)) {
        state.wishlist.delete(id);
      } else {
        state.wishlist.add(id);
      }
      const savedNow = state.wishlist.has(id);
      btn.setAttribute('aria-pressed', String(savedNow));
      btn.setAttribute('aria-label', `${savedNow ? 'Hapus' : 'Simpan'} ${DESTINATIONS.find((dest) => dest.id === id).name} ${savedNow ? 'dari' : 'ke'} daftar favorit`);
      btn.querySelector('svg').setAttribute('fill', savedNow ? 'currentColor' : 'none');
      el.wishlistCountNum.textContent = String(state.wishlist.size);
      el.wishlistCounter.classList.toggle('hidden', state.wishlist.size === 0);
    });
  });
}

async function loadDestinations() {
  try {
    const response = await fetch('daftar_wisata.php', {
      headers: { Accept: 'application/json' },
    });
    const payload = await response.json();
    if (!response.ok) {
      throw new Error(payload.error || `Permintaan wisata gagal (HTTP ${response.status}).`);
    }
    if (!payload || !Array.isArray(payload.wisata)) {
      throw new Error('Format data wisata dari server tidak valid.');
    }

    DESTINATIONS = payload.wisata.map(mapDestination);
    state.activeDestination = DESTINATIONS[0] || null;
    renderCategoryFilters();
    renderPopularDestinations();
    renderDestinations();
  } catch (error) {
    console.error('Daftar wisata gagal dimuat.', error);
    el.loading.classList.add('hidden');
    el.grid.replaceChildren();
    el.emptyState.classList.add('hidden');
    el.error.classList.remove('hidden');
  }
}

function calculateTotal() {
  const selected = state.activeDestination?.tickets.find((ticket) => String(ticket.id) === el.ticketType.value);
  if (!selected) {
    el.totalPrice.textContent = formatIDR(0);
    el.bookingFromPrice.textContent = formatIDR(0);
    el.ticketQuantity.setCustomValidity('');
    return 0;
  }

  el.bookingFromPrice.textContent = formatIDR(selected.price);
  const quantity = Number(el.ticketQuantity.value);
  const isValidQuantity = Number.isSafeInteger(quantity) && quantity > 0 && quantity <= selected.quota;
  el.ticketQuantity.setCustomValidity(isValidQuantity ? '' : `Jumlah tiket harus antara 1 dan ${selected.quota}.`);
  const total = isValidQuantity ? selected.price * quantity : 0;
  el.totalPrice.textContent = formatIDR(total);
  return total;
}

function updateCategoryPills(activeCategory) {
  el.categoryList.querySelectorAll('.category-btn').forEach((pill) => {
    const active = pill.dataset.category === activeCategory;
    pill.setAttribute('aria-pressed', String(active));
    pill.classList.toggle('selected', active);
    const dot = pill.querySelector('.category-dot');
    if (dot) dot.classList.toggle('hidden', !active);
  });
}

function applyCategoryFilter(category) {
  if (!Array.from(el.categoryList.querySelectorAll('.category-btn')).some((pill) => pill.dataset.category === category)) {
    throw new Error(`No destination filter is available for "${category}".`);
  }

  state.selectedCategory = category;
  updateCategoryPills(category);
  renderDestinations();
}

function openDialog(dialog, initialFocus) {
  state.lastFocusedElement = document.activeElement;
  dialog.classList.remove('hidden');
  document.body.classList.add('dialog-open');
  initialFocus.focus();
}

function closeDialog(dialog) {
  dialog.classList.add('hidden');
  document.body.classList.remove('dialog-open');
  if (state.lastFocusedElement instanceof HTMLElement) state.lastFocusedElement.focus();
}

function appendSummaryRow(label, value, emphasized = false) {
  const row = document.createElement('div');
  row.className = 'summary-row';
  const labelNode = document.createElement('span');
  labelNode.textContent = label;
  const valueNode = document.createElement('strong');
  valueNode.textContent = value;
  if (emphasized) valueNode.className = 'summary-total';
  row.append(labelNode, valueNode);
  el.modalSummary.append(row);
}

el.searchInput.addEventListener('input', (event) => {
  state.searchQuery = event.target.value;
  el.clearSearchBtn.classList.toggle('hidden', !state.searchQuery);
  renderDestinations();
});

el.clearSearchBtn.addEventListener('click', () => {
  state.searchQuery = '';
  el.searchInput.value = '';
  el.clearSearchBtn.classList.add('hidden');
  renderDestinations();
  el.searchInput.focus();
});

el.categoryList.addEventListener('click', (event) => {
  const pill = event.target.closest('.category-btn');
  if (pill) applyCategoryFilter(pill.dataset.category);
});

el.resetFiltersBtn.addEventListener('click', () => {
  state.searchQuery = '';
  el.searchInput.value = '';
  el.clearSearchBtn.classList.add('hidden');
  state.selectedCategory = 'all';
  updateCategoryPills('all');
  renderDestinations();
});

el.ticketType.addEventListener('change', () => {
  el.ticketType.setCustomValidity('');
  const selected = state.activeDestination?.tickets.find((ticket) => String(ticket.id) === el.ticketType.value);
  state.quantity = 1;
  el.ticketQuantity.value = '1';
  if (selected) {
    el.ticketQuantity.max = String(selected.quota);
  } else {
    el.ticketQuantity.removeAttribute('max');
  }
  calculateTotal();
});

el.ticketQuantity.addEventListener('input', () => {
  state.quantity = Number(el.ticketQuantity.value);
  calculateTotal();
});

el.ticketList.addEventListener('click', (event) => {
  const option = event.target.closest('[data-ticket-id]');
  if (!option || option.disabled) return;
  el.ticketType.value = option.dataset.ticketId;
  el.ticketType.dispatchEvent(new Event('change', { bubbles: true }));
  el.bookingForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
});

el.popularDestinations.addEventListener('click', (event) => {
  const button = event.target.closest('[data-dest-id]');
  if (!button) return;
  showDetailView(button.dataset.destId);
});

el.bookingForm.addEventListener('submit', (event) => {
  event.preventDefault();
  if (!el.bookingForm.reportValidity()) return;

  const selectedTicket = state.activeDestination?.tickets.find((ticket) => String(ticket.id) === el.ticketType.value);
  if (!selectedTicket || selectedTicket.quota <= 0) {
    el.ticketType.setCustomValidity('Pilih tiket yang masih tersedia.');
    el.ticketType.reportValidity();
    return;
  }
  el.ticketType.setCustomValidity('');
  const quantity = Number(el.ticketQuantity.value);
  const selectedDate = new Date(`${el.visitDate.value}T12:00:00`);
  state.pendingReservation = {
    destinationId: state.activeDestination.id,
    destination: state.activeDestination.name,
    ticketId: selectedTicket.id,
    ticket: selectedTicket.name,
    date: el.visitDate.value,
    quantity,
    unitPrice: selectedTicket.price,
    total: selectedTicket.price * quantity,
  };

  el.modalSummary.replaceChildren();
  appendSummaryRow('Destinasi', state.pendingReservation.destination);
  appendSummaryRow('Tanggal kunjungan', selectedDate.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  }));
  appendSummaryRow('Jenis tiket', selectedTicket.name);
  appendSummaryRow('Jumlah tiket', String(quantity));
  appendSummaryRow('Harga per tiket', formatIDR(selectedTicket.price));
  appendSummaryRow('Total', formatIDR(state.pendingReservation.total), true);

  el.modalStatus.textContent = 'RINGKASAN PESANAN';
  el.modalTitle.textContent = 'Periksa pesanan Anda';
  el.modalDescription.textContent = 'Pesanan hanya disimpan di perangkat ini. Tidak ada pembayaran yang diproses.';
  el.confirmReservationBtn.classList.remove('hidden');
  el.closeModalBtn.textContent = 'Tutup';
  openDialog(el.bookingModal, el.confirmReservationBtn);
});

el.confirmReservationBtn.addEventListener('click', () => {
  if (!state.pendingReservation) return;
  try {
    localStorage.setItem('wanderly-reservation', JSON.stringify(state.pendingReservation));
  } catch (error) {
    console.error('Pesanan tidak dapat disimpan di perangkat ini.', error);
    el.modalDescription.textContent = 'Pesanan tidak dapat disimpan. Periksa pengaturan penyimpanan browser lalu coba lagi.';
    return;
  }

  el.modalStatus.textContent = 'PESANAN TERSIMPAN';
  el.modalTitle.textContent = 'Pesanan Anda tersimpan';
  el.modalDescription.textContent = 'Ringkasan pesanan tersimpan di perangkat ini. Pembayaran atau pemesanan ke penyedia layanan belum dilakukan.';
  el.confirmReservationBtn.classList.add('hidden');
  el.closeModalBtn.textContent = 'Selesai';
  el.closeModalBtn.focus();
});

el.closeModalBtn.addEventListener('click', () => closeDialog(el.bookingModal));
el.bookingModal.addEventListener('click', (event) => {
  if (event.target === el.bookingModal) closeDialog(el.bookingModal);
});

document.querySelectorAll('.gallery-btn').forEach((button) => {
  button.addEventListener('click', () => {
    el.lightboxImg.src = state.activeDestination.gallery[Number(button.dataset.galleryIdx)];
    el.lightboxImg.alt = `${state.activeDestination.name}, foto ${Number(button.dataset.galleryIdx) + 1}`;
    openDialog(el.lightboxModal, el.closeLightboxBtn);
  });
});

el.closeLightboxBtn.addEventListener('click', () => closeDialog(el.lightboxModal));
el.lightboxModal.addEventListener('click', (event) => {
  if (event.target === el.lightboxModal) closeDialog(el.lightboxModal);
});

document.addEventListener('keydown', (event) => {
  const openDialogElement = [el.bookingModal, el.lightboxModal].find((dialog) => !dialog.classList.contains('hidden'));
  if (!openDialogElement) return;
  if (event.key === 'Escape') {
    closeDialog(openDialogElement);
    return;
  }
  if (event.key === 'Tab') {
    const focusable = Array.from(openDialogElement.querySelectorAll('button:not(.hidden), input:not(.hidden), select:not(.hidden), a[href]'));
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  }
});

document.getElementById('back-btn').addEventListener('click', () => showDirectoryView());
document.querySelectorAll('a[href="#home"]').forEach((link) => {
  link.addEventListener('click', (event) => {
    event.preventDefault();
    showDirectoryView();
  });
});

function openActiveDestination() {
  if (!state.activeDestination) {
    showDirectoryView('#browse');
    return;
  }
  showDetailView(state.activeDestination.id);
}

document.getElementById('plan-btn').addEventListener('click', openActiveDestination);
document.getElementById('mobile-plan').addEventListener('click', () => {
  setMobileMenuOpen(false);
  openActiveDestination();
});

document.getElementById('nav-search').addEventListener('click', () => {
  showDirectoryView('#browse');
  setTimeout(() => el.searchInput.focus(), 350);
});

const mobileMenu = document.getElementById('mobile-menu');
const mobileMenuButton = document.getElementById('menu-btn');
function setMobileMenuOpen(isOpen) {
  mobileMenu.classList.toggle('hidden', !isOpen);
  mobileMenuButton.setAttribute('aria-expanded', String(isOpen));
  mobileMenuButton.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
}

mobileMenuButton.addEventListener('click', () => {
  setMobileMenuOpen(mobileMenuButton.getAttribute('aria-expanded') !== 'true');
});

document.querySelectorAll('.mobile-link').forEach((link) => {
  link.addEventListener('click', () => setMobileMenuOpen(false));
});

document.querySelectorAll('a[href="#browse"]').forEach((link) => {
  link.addEventListener('click', (event) => {
    if (!el.directoryView.classList.contains('hidden')) return;
    event.preventDefault();
    const target = link.getAttribute('href');
    showDirectoryView(target);
    setMobileMenuOpen(false);
  });
});

document.querySelectorAll('.footer-link').forEach((link) => {
  link.addEventListener('click', (event) => {
    event.preventDefault();
    showDirectoryView('#browse');
  });
});

const newsletterForm = document.getElementById('ideas-form');
const newsletterEmail = document.getElementById('email');
const newsletterFeedback = document.getElementById('ideas-msg');

newsletterForm.addEventListener('submit', (event) => {
  event.preventDefault();
  if (!newsletterForm.reportValidity()) return;
  try {
    localStorage.setItem('wanderly-newsletter-email', newsletterEmail.value.trim());
  } catch (error) {
    console.error('Alamat email tidak dapat disimpan di browser ini.', error);
    newsletterFeedback.textContent = 'Alamat email tidak dapat disimpan. Periksa pengaturan penyimpanan browser lalu coba lagi.';
    return;
  }
  newsletterFeedback.textContent = 'Alamat email tersimpan di perangkat ini. Tidak ada email yang dikirim.';
  newsletterEmail.value = '';
});

loadDestinations();
  aturTampil(dataKosong, false);

  let html = "";
  hasil.forEach(function (w) {
    const disukai = daftarFavorit.has(w.id);
    const isiHati = disukai ? "currentColor" : "none";
    const foto = w.foto
      ? '<img src="' + escapeHtml(w.foto) + '" alt="Pemandangan ' + escapeHtml(w.nama) + '" loading="lazy" class="foto-wisata" onerror="this.onerror=null;this.src=\'gambar/bali.jpeg\';" />'
      : "";
    const subjudul = w.lokasi || w.deskripsi || "Lokasi belum ditambahkan.";

    html += '<article class="kartu-wisata">';
    html += '<a href="#detail-wisata" data-open="' + w.id + '" class="tautan-wisata">';
    html += foto;
    html += '<div class="absolute inset-0 gradasi-atas from-forest to-black-25"></div>';
    html += '<div class="relative z-10 p-5 flex items-start justify-between gap-2">';
    html += '<span class="bg-forest-80 border border-white-15 text-lime text-[11px] font-semibold px-3 py-1 rounded-full">' + escapeHtml(w.kategori) + "</span>";
    html += "</div>";
    html += '<div class="relative z-10 p-5 flex items-end justify-between gap-4">';
    html += '<div><h3 class="font-serif text-2xl font-semibold text-white mb-1">' + escapeHtml(w.nama) + "</h3>";
    html += '<p class="text-xs text-white font-medium">' + escapeHtml(subjudul) + "</p></div>";
    html += '<span class="panah-wisata" aria-hidden="true">\u2192</span>';
    html += "</div></a>";
    html += '<button type="button" data-wish="' + w.id + '" aria-pressed="' + disukai + '" aria-label="Favorit ' + escapeHtml(w.nama) + '" class="tombol-suka">';
    html += '<svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="' + isiHati + '" stroke="currentColor" stroke-width="2">';
    html += '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>';
    html += "</svg></button></article>";
  });

  gridWisata.innerHTML = html;
}

function cariTiketAktif() {
  if (!wisataAktif) {
    return null;
  }
  return wisataAktif.tiket.find(function (t) {
    return String(t.id) === pilihTiket.value;
  }) || null;
}

function hitungTotal() {
  const tiket = cariTiketAktif();
  if (!tiket) {
    hargaAwal.textContent = formatRupiah(0);
    totalHarga.textContent = formatRupiah(0);
    return;
  }

  hargaAwal.textContent = formatRupiah(tiket.price);
  const jumlah = Number(jumlahTiket.value);

  if (Number.isInteger(jumlah) && jumlah > 0 && jumlah <= tiket.kuota) {
    jumlahTiket.setCustomValidity("");
    totalHarga.textContent = formatRupiah(tiket.price * jumlah);
  } else {
    jumlahTiket.setCustomValidity("Masukkan jumlah 1 sampai " + tiket.kuota + ".");
    totalHarga.textContent = formatRupiah(0);
  }
}

function pilihKategori(kategori) {
  kategoriDipilih = kategori;
  const semuaTombol = daftarKategori.querySelectorAll(".tombol-kategori");

  semuaTombol.forEach(function (tombol) {
    const aktif = tombol.dataset.category === kategori;
    tombol.setAttribute("aria-pressed", String(aktif));
    if (aktif) {
      tombol.classList.add("aktif");
    } else {
      tombol.classList.remove("aktif");
    }
    const titik = tombol.querySelector(".titik-kategori");
    if (titik) {
      aturTampil(titik, aktif);
    }
  });

  tampilkanDaftarWisata();
}

function bukaDialog(dialog, fokusTujuan) {
  fokusTerakhir = document.activeElement;
  aturTampil(dialog, true);
  document.body.classList.add("dialog-buka");
  fokusTujuan.focus();
}

function tutupDialog(dialog) {
  aturTampil(dialog, false);
  document.body.classList.remove("dialog-buka");
  if (fokusTerakhir instanceof HTMLElement) {
    fokusTerakhir.focus();
  }
}

function aturMenuPonsel(buka) {
  aturTampil(menuPonsel, buka);
  tombolMenu.setAttribute("aria-expanded", String(buka));
}

async function muatDataWisata() {
  try {
    const respon = await fetch("lihat_destinasi.php", {
      headers: { Accept: "application/json" },
    });
    const data = await respon.json();

    if (!respon.ok || !Array.isArray(data.wisata)) {
      throw new Error(data.error || "Gagal memuat data wisata.");
    }

    daftarWisata = data.wisata.map(function (r) {
      return {
        id: String(r.id_wisata),
        nama: String(r.nama_wisata || "").trim(),
        kategori: String(r.kategori || "").trim(),
        deskripsi: String(r.deskripsi || "").trim(),
        lokasi: String(r.lokasi || "").trim(),
        jamBuka: String(r.jam_buka || "").slice(0, 5),
        jamTutup: String(r.jam_tutup || "").slice(0, 5),
        foto: ambilUrlFoto(r.foto),
        tiket: (r.tiket || []).map(function (t) {
          return {
            id: Number(t.id_tiket),
            nama: String(t.nama_tiket || "").trim(),
            price: Number(t.harga),
            kuota: Number(t.kuota),
          };
        }),
      };
    });

    wisataAktif = daftarWisata[0] || null;
    tampilkanKategori();
    tampilkanPopuler();
    tampilkanDaftarWisata();
  } catch (error) {
    console.error("Gagal memuat daftar wisata:", error);
    aturTampil(statusMuat, false);
    aturTampil(dataKosong, false);
    aturTampil(galatWisata, true);
  }
}

gridWisata.addEventListener("click", function (event) {
  const tombolSuka = event.target.closest("[data-wish]");
  if (tombolSuka) {
    const id = tombolSuka.dataset.wish;
    if (daftarFavorit.has(id)) {
      daftarFavorit.delete(id);
    } else {
      daftarFavorit.add(id);
    }
    angkaSimpan.textContent = String(daftarFavorit.size);
    aturTampil(kotakSimpan, daftarFavorit.size > 0);
    tampilkanDaftarWisata();
    return;
  }

  const tautan = event.target.closest("[data-open]");
  if (tautan) {
    event.preventDefault();
    tampilkanDetail(tautan.dataset.open);
  }
});

inputCari.addEventListener("input", function () {
  kataKunci = inputCari.value;
  aturTampil(tombolHapusCari, kataKunci !== "");
  tampilkanDaftarWisata();
});

tombolHapusCari.addEventListener("click", function () {
  kataKunci = "";
  inputCari.value = "";
  aturTampil(tombolHapusCari, false);
  tampilkanDaftarWisata();
  inputCari.focus();
});

daftarKategori.addEventListener("click", function (event) {
  const tombol = event.target.closest(".tombol-kategori");
  if (tombol) {
    pilihKategori(tombol.dataset.category);
  }
});

tombolAturUlang.addEventListener("click", function () {
  kataKunci = "";
  inputCari.value = "";
  aturTampil(tombolHapusCari, false);
  pilihKategori("all");
});

pilihTiket.addEventListener("change", function () {
  const tiket = cariTiketAktif();
  jumlahTiket.value = "1";
  if (tiket) {
    jumlahTiket.max = String(tiket.kuota);
  } else {
    jumlahTiket.removeAttribute("max");
  }
  hitungTotal();
});

jumlahTiket.addEventListener("input", hitungTotal);

daftarTiket.addEventListener("click", function (event) {
  const opsi = event.target.closest("[data-ticket-id]");
  if (!opsi || opsi.disabled) {
    return;
  }
  pilihTiket.value = opsi.dataset.ticketId;
  pilihTiket.dispatchEvent(new Event("change"));
  formPesan.scrollIntoView({ behavior: "smooth", block: "center" });
});

daftarPopuler.addEventListener("click", function (event) {
  const tombol = event.target.closest("[data-dest-id]");
  if (tombol) {
    tampilkanDetail(tombol.dataset.destId);
  }
});

formPesan.addEventListener("submit", function (event) {
  event.preventDefault();
  if (!formPesan.reportValidity()) {
    return;
  }

  const tiket = cariTiketAktif();
  if (!tiket || tiket.kuota <= 0) {
    return;
  }

  const jumlah = Number(jumlahTiket.value);
  const total = tiket.price * jumlah;
  const tanggalObj = new Date(inputTanggal.value + "T12:00:00");
  let tanggalTeks = inputTanggal.value;
  if (!Number.isNaN(tanggalObj.getTime())) {
    tanggalTeks = tanggalObj.toLocaleDateString("id-ID", {
      year: "numeric",
      month: "long",
      day: "numeric",
    });
  }

  pesananTerakhir = {
    destination: wisataAktif.nama,
    ticket: tiket.nama,
    date: inputTanggal.value,
    qty: jumlah,
    total: total,
  };

  const barisRingkas = [
    ["Destinasi", wisataAktif.nama],
    ["Tanggal kunjungan", tanggalTeks],
    ["Jenis tiket", tiket.nama],
    ["Jumlah tiket", String(jumlah)],
    ["Harga per tiket", formatRupiah(tiket.price)],
    ["Total", formatRupiah(total)],
  ];

  let htmlRingkas = "";
  barisRingkas.forEach(function (baris, indeks) {
    const kelasNilai = indeks === barisRingkas.length - 1 ? ' class="summary-total"' : "";
    htmlRingkas += '<div class="baris-ringkas"><span>' + escapeHtml(baris[0]) + "</span><strong" + kelasNilai + ">" + escapeHtml(baris[1]) + "</strong></div>";
  });
  ringkasDialog.innerHTML = htmlRingkas;

  statusDialog.textContent = "RINGKASAN PESANAN";
  judulDialog.textContent = "Periksa pesanan Anda";
  ketDialog.textContent = "Pesanan disimpan di perangkat ini. Belum ada pembayaran.";
  aturTampil(tombolKonfirmasi, true);
  tombolTutupDialog.textContent = "Tutup";
  bukaDialog(dialogPesan, tombolKonfirmasi);
});

tombolKonfirmasi.addEventListener("click", function () {
  if (!pesananTerakhir) {
    return;
  }
  try {
    localStorage.setItem("wanderly-reservation", JSON.stringify(pesananTerakhir));
  } catch (error) {
    ketDialog.textContent = "Pesanan tidak bisa disimpan di browser ini.";
    return;
  }
  statusDialog.textContent = "PESANAN TERSIMPAN";
  judulDialog.textContent = "Pesanan Anda tersimpan";
  ketDialog.textContent = "Ringkasan pesanan sudah disimpan di perangkat ini.";
  aturTampil(tombolKonfirmasi, false);
  tombolTutupDialog.textContent = "Selesai";
  tombolTutupDialog.focus();
});

tombolTutupDialog.addEventListener("click", function () {
  tutupDialog(dialogPesan);
});

dialogPesan.addEventListener("click", function (event) {
  if (event.target === dialogPesan) {
    tutupDialog(dialogPesan);
  }
});

document.querySelectorAll(".tombol-galeri").forEach(function (tombol) {
  tombol.addEventListener("click", function () {
    if (!wisataAktif || !wisataAktif.foto) {
      return;
    }
    fotoBesar.src = wisataAktif.foto;
    fotoBesar.alt = wisataAktif.nama;
    bukaDialog(dialogGaleri, tombolTutupGaleri);
  });
});

tombolTutupGaleri.addEventListener("click", function () {
  tutupDialog(dialogGaleri);
});

dialogGaleri.addEventListener("click", function (event) {
  if (event.target === dialogGaleri) {
    tutupDialog(dialogGaleri);
  }
});

document.addEventListener("keydown", function (event) {
  if (event.key !== "Escape") {
    return;
  }
  if (!dialogPesan.classList.contains("sembunyi")) {
    tutupDialog(dialogPesan);
  }
  if (!dialogGaleri.classList.contains("sembunyi")) {
    tutupDialog(dialogGaleri);
  }
});

document.getElementById("tombol-kembali").addEventListener("click", function () {
  tampilkanBeranda(null);
});

document.querySelectorAll('a[href="#beranda"], .tautan-kaki').forEach(function (tautan) {
  tautan.addEventListener("click", function (event) {
    event.preventDefault();
    if (tautan.classList.contains("tautan-kaki")) {
      tampilkanBeranda("#jelajah");
    } else {
      tampilkanBeranda(null);
    }
  });
});

function bukaWisataAktif() {
  if (wisataAktif) {
    tampilkanDetail(wisataAktif.id);
  } else {
    tampilkanBeranda("#jelajah");
  }
}

const tombolRencana = document.getElementById("tombol-rencana");
if (tombolRencana) {
  tombolRencana.addEventListener("click", bukaWisataAktif);
}

const rencanaPonsel = document.getElementById("rencana-ponsel");
if (rencanaPonsel) {
  rencanaPonsel.addEventListener("click", function () {
    aturMenuPonsel(false);
    bukaWisataAktif();
  });
}

const cariNav = document.getElementById("cari-nav");
if (cariNav) {
  cariNav.addEventListener("click", function () {
    tampilkanBeranda("#jelajah");
    inputCari.focus();
  });
}

tombolMenu.addEventListener("click", function () {
  const sedangTerbuka = tombolMenu.getAttribute("aria-expanded") === "true";
  aturMenuPonsel(!sedangTerbuka);
});

document.querySelectorAll(".tautan-ponsel").forEach(function (tautan) {
  tautan.addEventListener("click", function () {
    aturMenuPonsel(false);
  });
});

document.getElementById("form-ide").addEventListener("submit", function (event) {
  event.preventDefault();
  const inputSurel = document.getElementById("surel");
  const pesanIde = document.getElementById("pesan-ide");
  if (inputSurel.value.trim() === "") {
    return;
  }
  try {
    localStorage.setItem("wanderly-newsletter-email", inputSurel.value.trim());
  } catch (error) {
    pesanIde.textContent = "Alamat email tidak bisa disimpan di browser ini.";
    return;
  }
  pesanIde.textContent = "Alamat email tersimpan di perangkat ini. Tidak ada email yang dikirim.";
  inputSurel.value = "";
});

muatDataWisata();

//Fitur Service

const btnKurang = document.getElementById('kurang');
const btnTambah = document.getElementById('tambah');
const inputJumlah = document.getElementById('kurangtambah');
const selectTiket = document.getElementById('pilihjenistiket');
const selectDestinasi = document.getElementById('destinasi');

const hargaTiket = {
    std: 80,
    pelajar: 60,
    vip: 125
};

const BIAYA_LAYANAN = 5;

const teksTotal = document.querySelector('.ringkasan-bayar dd total-baris');
const teksDestinasiQR = document.querySelector('.kartu-qr dd');

function hitungTotal() {
    const jenis =  selectTiket.ariaValueMax;
    const jumlah = parseInt(inputJumlah.value, 10) || 0;
    const hargaSatuan = hargaTiket[jenis] || 0;

    const subtotal = hargaSatuan * jumlah;
    const total = subtotal > 0 ? subtotal + BIAYA_LAYANAN : 0;

    if (teksTotal) {
        teksTotal.textContent = '$${total}';
    }
}

btnKurang.addEventListener('click', () => {
    let jumlah = parseInt(inputJumlah.value, 10) || 0;
    if (jumlah > 0) {
        inputJumlah.value =  jumlah -1;
        hitungTotal();
    }
});

btnTambah.addEventListener('click', () => {
    let jumlah = parseInt(inputJumlah.value, 10) || 0;
    if (jumlah <99) {
        inputJumlah.value = jumlah + 1;
        hitungTotal();
    }
});

inputJumlah.addEventListener('input', hitungTotal);
selectTiket.addEventListener('change', hitungTotal);

selectDestinasi.addEventListener('change', () => {
    const teksDipilih = selectDestinasi.options[selectDestinasi.selectedIndex].text;
    if (teksDestinasiQR && selectDestinasi.value !== 'pil') {
        teksDestinasiQR.textContent = teksDipilih;
    }
});

const formCheckout = document.querySelectorAll('.kotak-form')[1];
if (formCheckout) {
  formCheckout.addEventListener('submit', (e) => {
    const nama = document.getElementById('wisatawan').value.trim();
    const email = document.getElementById('email').value.trim();
    const jumlah = parseInt(inputJumlah.value, 10) || 0;
    const metodeDipilih = document.querySelector('input[name="metode"]:checked');
    const metode = metodeDipilih ? metodeDipilih.value.toUpperCase() : 'KARTU';

    if (!nama || !email) {
      e.preventDefault();
      alert('Harap isi nama dan email terlebih dahulu.');
      return;
    }

    if (selectTiket.value === 'plh' || jumlah <= 0) {
      e.preventDefault();
      alert('Harap pilih jenis tiket dan jumlah minimal 1.');
      return;
    }

    e.preventDefault(); 
    alert(`Pesanan atas nama ${nama} (${metode}) berhasil! E-Ticket dikirim ke ${email}.`);
  });
}


hitungTotal();
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const search = document.querySelector('#pencarian-destinasi');
  const categoryButtons = document.querySelectorAll('[data-filter]');
  const cards = document.querySelectorAll('[data-nama]');
  const emptyMessage = document.querySelector('#pesan-kosong');
  let activeCategory = 'Semua';

  const filterCards = () => {
    const keyword = (search?.value || '').trim().toLowerCase();
    let visible = 0;

    cards.forEach((card) => {
      const matchesSearch =
        !keyword ||
        card.dataset.nama.includes(keyword) ||
        card.dataset.lokasi.includes(keyword) ||
        card.dataset.kategori.toLowerCase().includes(keyword);
      const matchesCategory = activeCategory === 'Semua' || card.dataset.kategori === activeCategory;
      const show = matchesSearch && matchesCategory;
      card.hidden = !show;
      if (show) visible += 1;
    });

    if (emptyMessage) emptyMessage.hidden = visible !== 0;
  };

  search?.addEventListener('input', filterCards);
  categoryButtons.forEach((button) => {
    button.addEventListener('click', () => {
      activeCategory = button.dataset.filter || 'Semua';
      categoryButtons.forEach((item) => item.classList.toggle('aktif', item === button));
      filterCards();
    });
  });

  document.querySelectorAll('[data-jumlah]').forEach((control) => {
    const input = control.querySelector('[data-jumlah-value]');
    const update = (step) => {
      const min = Number(control.dataset.min || 0);
      const max = Number(control.dataset.max || 99);
      const next = Math.max(min, Math.min(max, Number(input.value) + step));
      input.value = String(next);
      input.dispatchEvent(new Event('change', { bubbles: true }));
    };
    control.querySelector('[data-jumlah-minus]')?.addEventListener('click', () => update(-1));
    control.querySelector('[data-jumlah-plus]')?.addEventListener('click', () => update(1));
  });

  const ticketSelect = document.querySelector('[data-ticket-select]');
  const adultInput = document.querySelector('[data-adult]');
  const childInput = document.querySelector('[data-child]');
  const totalOutput = document.querySelector('[data-ticket-total]');
  const updateTotal = () => {
    if (!ticketSelect || !adultInput || !childInput || !totalOutput) return;
    const selected = ticketSelect.selectedOptions[0];
    const adultPrice = Number(selected?.dataset.adultPrice || 0);
    const childPrice = Number(selected?.dataset.childPrice || 0);
    const total = Number(adultInput.value) * adultPrice + Number(childInput.value) * childPrice;
    totalOutput.textContent = new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      maximumFractionDigits: 0
    }).format(total);
  };
  ticketSelect?.addEventListener('change', updateTotal);
  adultInput?.addEventListener('change', updateTotal);
  childInput?.addEventListener('change', updateTotal);
  updateTotal();
});

