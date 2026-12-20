const DESTINATIONS = [
  {
    id: 'bali',
    name: 'Bali, Indonesia',
    detailTitle: 'Nusa Penida dan',
    detailItalic: 'Ubud, Bali',
    badge: 'Pantai & Budaya',
    category: 'Beaches & Islands',
    categoryLabel: 'Pantai',
    region: 'Asia',
    season: 'Mei - Sep',
    activity: 'Pantai, pura, dan budaya lokal',
    rating: '4.9',
    reviews: 342,
    description: 'Kunjungi tebing dan pura air di Bali, atau berenang di teluk yang jernih. Lihat info tiket sebelum berangkat.',
    location: 'Bunga Mekar, Nusa Penida dan Ubud Ridge, Bali 80771, Indonesia; 75 menit dari Bandara Ngurah Rai',
    hours: 'Setiap hari pukul 06.00-18.30 WITA<br />Perahu terakhir dan batas masuk: 17.30',
    cover: 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?auto=format&fit=crop&w=900&q=85',
    ],
  },
  {
    id: 'costa-rica',
    name: 'Costa Rica',
    detailTitle: 'Hutan hujan dan',
    detailItalic: 'pantai Pasifik',
    badge: 'Alam',
    category: 'Nature & Wildlife',
    categoryLabel: 'Alam',
    region: 'Americas',
    season: 'Des - Apr',
    activity: 'Hutan hujan, satwa, dan pantai',
    description: 'Jelajahi hutan hujan, temui satwa setempat, dan kunjungi pantai Pasifik.',
    location: 'Costa Rica',
    hours: 'Jam buka berbeda menurut kegiatan dan musim.<br />Periksa sebelum berangkat.',
    cover: 'https://images.unsplash.com/photo-1518182170546-07661fd94144?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1518182170546-07661fd94144?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1580094333632-438bdc04f79f?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=900&q=85',
    ],
  },
  {
    id: 'machu-picchu',
    name: 'Machu Picchu, Peru',
    detailTitle: 'Machu Picchu dan',
    detailItalic: 'Lembah Suci',
    badge: 'Petualangan & Sejarah',
    category: 'Adventure & Trekking',
    categoryLabel: 'Petualangan',
    region: 'Americas',
    season: 'Apr - Okt',
    activity: 'Jalur pegunungan dan sejarah Inca',
    description: 'Susuri jalur pegunungan dan lihat peninggalan kota Inca di Andes.',
    location: 'Machu Picchu, Peru',
    hours: 'Jam buka berbeda menurut kegiatan dan musim.<br />Periksa sebelum berangkat.',
    cover: 'https://images.unsplash.com/photo-1587595431973-160d0d94add1?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1587595431973-160d0d94add1?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1526392060635-9d6019884377?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1580619305218-8423a7ef79b4?auto=format&fit=crop&w=900&q=85',
    ],
  },
  {
    id: 'bora-bora',
    name: 'Bora Bora',
    detailTitle: 'Gunung Otemanu dan',
    detailItalic: 'laguna biru',
    badge: 'Wisata santai',
    category: 'Luxury & Relaxation',
    categoryLabel: 'Santai',
    region: 'Oceania',
    season: 'Mei - Okt',
    activity: 'Penginapan pulau dan laut jernih',
    description: 'Nikmati suasana pulau yang tenang dan laut jernih di Pasifik Selatan.',
    location: 'Bora Bora, French Polynesia',
    hours: 'Jam buka berbeda menurut kegiatan dan musim.<br />Periksa sebelum berangkat.',
    cover: 'https://images.unsplash.com/photo-1589197331516-4d84b72ebde3?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1589197331516-4d84b72ebde3?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1540202404-a2f29016b523?auto=format&fit=crop&w=900&q=85',
    ],
  },
  {
    id: 'kyoto',
    name: 'Kyoto, Jepang',
    detailTitle: 'Arashiyama dan',
    detailItalic: 'kawasan Gion',
    badge: 'Budaya & Sejarah',
    category: 'Culture & Heritage',
    categoryLabel: 'Budaya',
    region: 'Asia',
    season: 'Mar - Mei',
    activity: 'Jalan lama, taman, dan kuliner',
    description: 'Kunjungi kawasan lama, taman, dan toko kerajinan di Jepang.',
    location: 'Kyoto, Japan',
    hours: 'Jam buka berbeda menurut kegiatan dan musim.<br />Periksa sebelum berangkat.',
    cover: 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1528360983277-13d401cdc186?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1545569341-9eb8b30979d9?auto=format&fit=crop&w=900&q=85',
    ],
  },
  {
    id: 'santorini',
    name: 'Santorini, Yunani',
    detailTitle: 'Kaldera Oia dan',
    detailItalic: 'pantai Aegea',
    badge: 'Pantai',
    category: 'Beaches & Islands',
    categoryLabel: 'Pantai',
    region: 'Europe',
    season: 'Jun - Sep',
    activity: 'Matahari terbenam dan perjalanan kapal',
    description: 'Jelajahi desa di pulau, garis pantai, dan pemandangan Laut Aegea.',
    location: 'Santorini, Greece',
    hours: 'Jam buka berbeda menurut kegiatan dan musim.<br />Periksa sebelum berangkat.',
    cover: 'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1613395877344-13d4a8e0d49e?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=900&q=85',
    ],
  },
  {
    id: 'amalfi-coast',
    name: 'Pantai Amalfi, Italia',
    detailTitle: 'Positano dan',
    detailItalic: 'Ravello',
    badge: 'Wisata santai',
    category: 'Luxury & Relaxation',
    categoryLabel: 'Pantai',
    region: 'Europe',
    season: 'Mei - Sep',
    activity: 'Desa tepi laut dan kuliner lokal',
    description: 'Kunjungi desa di tepi laut dan susuri jalur pantai di Italia Selatan.',
    location: 'Amalfi Coast, Italy',
    hours: 'Jam buka berbeda menurut kegiatan dan musim.<br />Periksa sebelum berangkat.',
    cover: 'https://images.unsplash.com/photo-1533104816931-20fa691ff6ca?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1533104816931-20fa691ff6ca?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1498307833015-e7b400441eb8?auto=format&fit=crop&w=900&q=85',
    ],
  },
  {
    id: 'patagonia',
    name: 'Patagonia, Chili',
    detailTitle: 'Torres del Paine dan',
    detailItalic: 'puncak gletser',
    badge: 'Mendaki',
    category: 'Adventure & Trekking',
    categoryLabel: 'Petualangan',
    region: 'Americas',
    season: 'Nov - Mar',
    activity: 'Gletser, pegunungan, dan jalur pendakian',
    description: 'Susuri jalur terbuka dan nikmati pemandangan pegunungan di Chile Selatan.',
    location: 'Patagonia, Chile',
    hours: 'Jam buka berbeda menurut kegiatan dan musim.<br />Periksa sebelum berangkat.',
    cover: 'https://images.unsplash.com/photo-1518638150340-f706e86654de?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1518638150340-f706e86654de?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=900&q=85',
    ],
  },
  {
    id: 'ha-long-bay',
    name: 'Teluk Ha Long, Vietnam',
    detailTitle: 'Teluk Ha Long dan',
    detailItalic: 'Lan Ha Bay',
    badge: 'Alam',
    category: 'Nature & Wildlife',
    categoryLabel: 'Alam',
    region: 'Asia',
    season: 'Okt - Apr',
    activity: 'Pulau berbatu dan perjalanan kapal',
    description: 'Naik kapal melewati pulau berbatu dan perairan tenang di Vietnam Utara.',
    location: 'Ha Long Bay, Vietnam',
    hours: 'Jam buka berbeda menurut kegiatan dan musim.<br />Periksa sebelum berangkat.',
    cover: 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1200&q=85',
    gallery: [
      'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?auto=format&fit=crop&w=900&q=85',
      'https://images.unsplash.com/photo-1509030450996-dd1a26dda07a?auto=format&fit=crop&w=900&q=85',
    ],
  },
];

const state = {
  searchQuery: '',
  selectedRegion: 'all',
  selectedCategory: 'all',
  wishlist: new Set(),
  activeDestination: DESTINATIONS[0],
  adults: 2,
  children: 0,
  pendingReservation: null,
  lastFocusedElement: null,
};

const el = {
  directoryView: document.getElementById('tampilan-daftar'),
  detailView: document.getElementById('tampilan-rincian'),
  grid: document.getElementById('kisi-destinasi'),
  loading: document.getElementById('status-memuat-destinasi'),
  error: document.getElementById('kesalahan-destinasi'),
  emptyState: document.getElementById('keadaan-kosong'),
  resultsCounter: document.getElementById('penghitung-hasil'),
  wishlistCounter: document.getElementById('penghitung-favorit'),
  wishlistCountNum: document.getElementById('jumlah-favorit'),
  searchInput: document.getElementById('masukan-pencarian'),
  clearSearchBtn: document.getElementById('tombol-hapus-pencarian'),
  regionSelect: document.getElementById('pilih-wilayah'),
  categoryPills: document.querySelectorAll('.pilihan-kategori'),
  resetFiltersBtn: document.getElementById('tombol-atur-filter'),
  detailHeroImg: document.getElementById('gambar-utama-rincian'),
  detailBadge: document.getElementById('label-rincian'),
  detailRating: document.getElementById('penilaian-rincian'),
  detailTitle: document.getElementById('judul-rincian'),
  detailDescription: document.getElementById('deskripsi-rincian'),
  detailLocation: document.getElementById('lokasi-rincian'),
  detailLocationSub: document.getElementById('lokasi-rincian-tambahan'),
  detailHours: document.getElementById('jam-rincian'),
  detailHoursSub: document.getElementById('jam-rincian-tambahan'),
  ratesSection: document.getElementById('bagian-tarif'),
  bookingCard: document.getElementById('kartu-pemesanan'),
  bookingUnavailable: document.getElementById('pemesanan-tidak-tersedia'),
  bookingUnavailableDestination: document.getElementById('tanpa-info-pesan'),
  amenitiesSection: document.getElementById('bagian-fasilitas'),
  visitDate: document.getElementById('tanggal-kunjungan'),
  ticketType: document.getElementById('jenis-tiket'),
  bookingFromPrice: document.getElementById('harga-awal-pemesanan'),
  adults: document.getElementById('jumlah-dewasa'),
  children: document.getElementById('jumlah-anak'),
  totalPrice: document.getElementById('total-harga'),
  bookingForm: document.getElementById('formulir-pemesanan'),
  bookingModal: document.getElementById('dialog-pemesanan'),
  modalSummary: document.getElementById('ringkasan-dialog'),
  modalStatus: document.getElementById('status-dialog'),
  modalTitle: document.getElementById('judul-dialog'),
  modalDescription: document.getElementById('deskripsi-dialog'),
  confirmReservationBtn: document.getElementById('tombol-konfirmasi-pemesanan'),
  closeModalBtn: document.getElementById('tombol-tutup-dialog'),
  lightboxModal: document.getElementById('dialog-galeri'),
  lightboxImg: document.getElementById('gambar-galeri-besar'),
  closeLightboxBtn: document.getElementById('tombol-tutup-galeri'),
};

function formatIDR(amount) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(amount);
}

function showDirectoryView(scrollTarget = null) {
  el.detailView.classList.add('tersembunyi');
  el.directoryView.classList.remove('tersembunyi');
  if (scrollTarget) {
    requestAnimationFrame(() => document.querySelector(scrollTarget)?.scrollIntoView({ behavior: 'smooth' }));
  } else {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
}

function showDetailView(destId) {
  const dest = DESTINATIONS.find((d) => d.id === destId) || DESTINATIONS[0];
  state.activeDestination = dest;

  el.detailHeroImg.setAttribute('fetchpriority', 'high');
  el.detailHeroImg.src = dest.cover;
  el.detailHeroImg.alt = dest.name;
  el.detailBadge.textContent = dest.badge;
  el.detailRating.classList.toggle('tersembunyi', !dest.rating || !dest.reviews);
  if (dest.rating && dest.reviews) {
    el.detailRating.innerHTML = `<span class="teks-lime">${dest.rating.replace('.', ',')} ★</span><span>(${dest.reviews} ulasan)</span>`;
  }
  el.detailTitle.innerHTML = `${dest.detailTitle} <span class="italic tebal-tegas teks-lime">${dest.detailItalic}</span>`;
  el.detailDescription.textContent = dest.description;
  const [locMain, locSub = ''] = dest.location.split(';');
  const [hoursMain, hoursSub = ''] = dest.hours.split('<br />');
  el.detailLocation.textContent = locMain.trim();
  el.detailLocationSub.textContent = locSub.trim();
  el.detailHours.textContent = hoursMain.trim();
  el.detailHoursSub.textContent = hoursSub.trim();

  const hasConfirmedBookingDetails = dest.id === 'bali';
  el.ratesSection.classList.toggle('tersembunyi', !hasConfirmedBookingDetails);
  el.bookingCard.classList.toggle('tersembunyi', !hasConfirmedBookingDetails);
  el.bookingUnavailable.classList.toggle('tersembunyi', hasConfirmedBookingDetails);
  el.bookingUnavailableDestination.textContent = dest.name;
  el.amenitiesSection.classList.toggle('tersembunyi', !hasConfirmedBookingDetails);

  dest.gallery.forEach((src, idx) => {
    const img = document.getElementById(`gambar-galeri-${idx}`);
    if (img) {
      img.src = src;
      img.alt = `${dest.name}, foto ${idx + 1}`;
      document.querySelector(`[data-gallery-idx="${idx}"]`).setAttribute('aria-label', `Lihat foto ${dest.name} ${idx + 1}`);
    }
  });

  state.adults = 2;
  state.children = 0;
  el.adults.textContent = '2';
  el.children.textContent = '0';
  el.ticketType.value = el.ticketType.options[0].value;
  updateGuestControls();
  calculateTotal();

  el.directoryView.classList.add('tersembunyi');
  el.detailView.classList.remove('tersembunyi');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderDestinations() {
  const hasUsableDestinations = DESTINATIONS.length > 0 && DESTINATIONS.every((dest) =>
    dest.id && dest.name && dest.category && dest.region && dest.cover && Array.isArray(dest.gallery),
  );
  if (!hasUsableDestinations) {
    el.loading.classList.add('tersembunyi');
    el.error.classList.remove('tersembunyi');
    el.grid.replaceChildren();
    el.emptyState.classList.add('tersembunyi');
    return;
  }

  const query = state.searchQuery.trim().toLowerCase();
  const filtered = DESTINATIONS.filter((dest) => {
    const matchesSearch =
      !query ||
      dest.name.toLowerCase().includes(query) ||
      dest.activity.toLowerCase().includes(query) ||
      dest.category.toLowerCase().includes(query) ||
      dest.categoryLabel.toLowerCase().includes(query) ||
      dest.region.toLowerCase().includes(query);

    const matchesRegion = state.selectedRegion === 'all' || dest.region === state.selectedRegion;
    const matchesCategory = state.selectedCategory === 'all' || dest.category === state.selectedCategory;
    return matchesSearch && matchesRegion && matchesCategory;
  });

  el.resultsCounter.textContent = `Menampilkan ${filtered.length} dari ${DESTINATIONS.length} destinasi`;
  el.loading.classList.add('tersembunyi');
  el.error.classList.add('tersembunyi');

  if (filtered.length === 0) {
    el.grid.innerHTML = '';
    el.emptyState.classList.remove('tersembunyi');
    return;
  }

  el.emptyState.classList.add('tersembunyi');
  el.grid.innerHTML = filtered
    .map((dest) => {
      const saved = state.wishlist.has(dest.id);
      return `
        <article class="kartu-destinasi">
          <a href="#tampilan-rincian" data-open-destination="${dest.id}" class="tautan-kartu-destinasi" aria-label="Lihat info destinasi ${dest.name}">
            <img src="${dest.cover}" alt="Pemandangan ${dest.name}" width="1200" height="900" loading="lazy" decoding="async" class="gambar-kartu-destinasi" />
            <div class="mutlak sisi-0 gradasi-atas from-forest melalui-hutan-45 ke-hitam-25"></div>
            <div class="relatif lapisan-10 bantalan-5 bantalan-kanan-16 baris-flex rata-awal rata-ujung jarak-2">
              <div class="baris-flex baris-bungkus rata-tengah jarak-2">
                <span class="latar-hutan-80 garis garis-putih-15 teks-lime teks-[11px] tebal-tegas bantalan-samping-3 bantalan-vertikal-1 bulat">${dest.categoryLabel}</span>
                <span class="latar-hutan-80 teks-putih teks-[11px] tebal-sedang bantalan-samping-3 bantalan-vertikal-1 bulat">Waktu terbaik: ${dest.season}</span>
              </div>
            </div>
            <div class="relatif lapisan-10 bantalan-5 bantalan-atas-0 baris-flex rata-akhir rata-ujung jarak-4">
              <div>
                <h3 class="jenis-serif teks-2xl tebal teks-putih baris-flex rata-awal jarak-2 jarak-bawah-1.5">
                  <svg class="lebar-4 tinggi-4 teks-lime shrink-0 jarak-atas-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                  </svg>
                  <span>${dest.name}</span>
                </h3>
                <p class="teks-xs teks-putih tebal-sedang">${dest.activity}</p>
              </div>
              <span class="penunjuk-kartu-destinasi" aria-hidden="true">→</span>
            </div>
          </a>
          <button type="button" data-wish-id="${dest.id}" aria-pressed="${saved}" aria-label="${saved ? 'Hapus' : 'Simpan'} ${dest.name} ${saved ? 'dari' : 'ke'} daftar favorit" class="tombol-favorit">
              <svg aria-hidden="true" class="lebar-4 tinggi-4" viewBox="0 0 24 24" fill="${saved ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="2">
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

  el.grid.querySelectorAll('.tombol-favorit').forEach((btn) => {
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
      el.wishlistCounter.classList.toggle('tersembunyi', state.wishlist.size === 0);
    });
  });
}

function calculateTotal() {
  const tierPrice = Number(el.ticketType.value);
  const childPrice = Number(el.ticketType.dataset.childPrice);
  const startingPrice = Number(el.ticketType.options[0].value);
  const total = state.adults * tierPrice + state.children * childPrice;
  el.totalPrice.textContent = formatIDR(total);
  el.bookingFromPrice.textContent = formatIDR(startingPrice);
  return total;
}

function updateGuestControls() {
  document.querySelectorAll('.tombol-pengubah-jumlah').forEach((button) => {
    const count = button.dataset.target === 'adults' ? state.adults : state.children;
    button.disabled = Number(button.dataset.step) < 0 && count <= (button.dataset.target === 'adults' ? 1 : 0);
  });
}

function updateCategoryPills(activePill) {
  el.categoryPills.forEach((pill) => {
    const active = pill === activePill;
    pill.setAttribute('aria-pressed', String(active));
    pill.classList.toggle('terpilih', active);
    const dot = pill.querySelector('.titik-kategori');
    if (dot) dot.classList.toggle('tersembunyi', !active);
  });
}

function applyCategoryFilter(category) {
  const activePill = Array.from(el.categoryPills).find((pill) => pill.dataset.category === category);
  if (!activePill) {
    throw new Error(`No destination filter is available for "${category}".`);
  }

  state.selectedCategory = category;
  updateCategoryPills(activePill);
  renderDestinations();
}

function openDialog(dialog, initialFocus) {
  state.lastFocusedElement = document.activeElement;
  dialog.classList.remove('tersembunyi');
  document.body.classList.add('dialog-terbuka');
  initialFocus.focus();
}

function closeDialog(dialog) {
  dialog.classList.add('tersembunyi');
  document.body.classList.remove('dialog-terbuka');
  if (state.lastFocusedElement instanceof HTMLElement) state.lastFocusedElement.focus();
}

function appendSummaryRow(label, value, emphasized = false) {
  const row = document.createElement('div');
  row.className = 'baris-ringkasan';
  const labelNode = document.createElement('span');
  labelNode.textContent = label;
  const valueNode = document.createElement('strong');
  valueNode.textContent = value;
  if (emphasized) valueNode.className = 'total-ringkasan';
  row.append(labelNode, valueNode);
  el.modalSummary.append(row);
}

el.searchInput.addEventListener('input', (event) => {
  state.searchQuery = event.target.value;
  el.clearSearchBtn.classList.toggle('tersembunyi', !state.searchQuery);
  renderDestinations();
});

el.clearSearchBtn.addEventListener('click', () => {
  state.searchQuery = '';
  el.searchInput.value = '';
  el.clearSearchBtn.classList.add('tersembunyi');
  renderDestinations();
  el.searchInput.focus();
});

el.regionSelect.addEventListener('change', (event) => {
  state.selectedRegion = event.target.value;
  renderDestinations();
});

el.categoryPills.forEach((pill) => {
  pill.setAttribute('aria-pressed', String(pill.dataset.category === 'all'));
  pill.addEventListener('click', () => {
    applyCategoryFilter(pill.dataset.category);
  });
});

el.resetFiltersBtn.addEventListener('click', () => {
  state.searchQuery = '';
  state.selectedRegion = 'all';
  el.searchInput.value = '';
  el.regionSelect.value = 'all';
  el.clearSearchBtn.classList.add('tersembunyi');
  const allCategoriesPill = Array.from(el.categoryPills).find((pill) => pill.dataset.category === 'all');
  updateCategoryPills(allCategoriesPill);
  state.selectedCategory = 'all';
  renderDestinations();
});

document.querySelectorAll('.tombol-pengubah-jumlah').forEach((button) => {
  button.addEventListener('click', () => {
    const target = button.dataset.target;
    const step = Number(button.dataset.step);
    if (target === 'adults') {
      state.adults = Math.max(1, state.adults + step);
      el.adults.textContent = String(state.adults);
    } else {
      state.children = Math.max(0, state.children + step);
      el.children.textContent = String(state.children);
    }
    updateGuestControls();
    calculateTotal();
  });
});

el.ticketType.addEventListener('change', calculateTotal);

document.querySelectorAll('.opsi-tiket').forEach((option) => {
  option.addEventListener('click', () => {
    el.ticketType.value = option.dataset.tierPrice;
    calculateTotal();
    el.bookingForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
  });
});

el.bookingForm.addEventListener('submit', (event) => {
  event.preventDefault();
  if (!el.bookingForm.reportValidity()) return;

  const selectedTier = el.ticketType.options[el.ticketType.selectedIndex];
  const selectedDate = new Date(`${el.visitDate.value}T12:00:00`);
  const adultSubtotal = state.adults * Number(el.ticketType.value);
  const childPrice = Number(el.ticketType.dataset.childPrice);
  const childSubtotal = state.children * childPrice;
  state.pendingReservation = {
    destination: state.activeDestination.name,
    date: el.visitDate.value,
    tier: selectedTier.text.split(',')[0],
    adults: state.adults,
    children: state.children,
    adultSubtotal,
    childSubtotal,
    total: adultSubtotal + childSubtotal,
  };

  el.modalSummary.replaceChildren();
  appendSummaryRow('Destinasi', state.pendingReservation.destination);
  appendSummaryRow('Tanggal kunjungan', selectedDate.toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  }));
  appendSummaryRow('Jenis tiket dewasa', selectedTier.text);
  appendSummaryRow('Dewasa', `${state.adults} × ${formatIDR(Number(el.ticketType.value))} (${formatIDR(adultSubtotal)})`);
  if (state.children > 0) appendSummaryRow('Anak-anak', `${state.children} × ${formatIDR(childPrice)} (${formatIDR(childSubtotal)})`);
  appendSummaryRow('Total', formatIDR(state.pendingReservation.total), true);

  el.modalStatus.textContent = 'RINGKASAN PESANAN';
  el.modalTitle.textContent = 'Periksa pesanan Anda';
  el.modalDescription.textContent = 'Pesanan hanya disimpan di perangkat ini. Tidak ada pembayaran yang diproses.';
  el.confirmReservationBtn.classList.remove('tersembunyi');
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
  el.confirmReservationBtn.classList.add('tersembunyi');
  el.closeModalBtn.textContent = 'Selesai';
  el.closeModalBtn.focus();
});

el.closeModalBtn.addEventListener('click', () => closeDialog(el.bookingModal));
el.bookingModal.addEventListener('click', (event) => {
  if (event.target === el.bookingModal) closeDialog(el.bookingModal);
});

document.querySelectorAll('.tombol-galeri').forEach((button) => {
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
  const openDialogElement = [el.bookingModal, el.lightboxModal].find((dialog) => !dialog.classList.contains('tersembunyi'));
  if (!openDialogElement) return;
  if (event.key === 'Escape') {
    closeDialog(openDialogElement);
    return;
  }
  if (event.key === 'Tab') {
    const focusable = Array.from(openDialogElement.querySelectorAll('button:not(.tersembunyi), input:not(.tersembunyi), select:not(.tersembunyi), a[href]'));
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

document.getElementById('tombol-kembali-daftar').addEventListener('click', () => showDirectoryView());
document.querySelectorAll('a[href="#tampilan-daftar"]').forEach((link) => {
  link.addEventListener('click', (event) => {
    event.preventDefault();
    showDirectoryView();
  });
});

document.getElementById('tombol-bali-unggulan').addEventListener('click', () => showDetailView('bali'));
document.getElementById('tombol-rencanakan-kunjungan').addEventListener('click', () => showDetailView(state.activeDestination.id));
document.getElementById('tombol-rencanakan-seluler').addEventListener('click', () => {
  setMobileMenuOpen(false);
  showDetailView(state.activeDestination.id);
});

document.getElementById('tombol-cari-navigasi').addEventListener('click', () => {
  showDirectoryView('#kontrol-daftar');
  setTimeout(() => el.searchInput.focus(), 350);
});

const mobileMenu = document.getElementById('menu-seluler');
const mobileMenuButton = document.getElementById('tombol-menu-seluler');
function setMobileMenuOpen(isOpen) {
  mobileMenu.classList.toggle('tersembunyi', !isOpen);
  mobileMenuButton.setAttribute('aria-expanded', String(isOpen));
  mobileMenuButton.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
}

mobileMenuButton.addEventListener('click', () => {
  setMobileMenuOpen(mobileMenuButton.getAttribute('aria-expanded') !== 'true');
});

document.querySelectorAll('.tautan-navigasi-seluler').forEach((link) => {
  link.addEventListener('click', () => setMobileMenuOpen(false));
});

document.querySelectorAll('a[href="#kontrol-daftar"], a[href="#keunggulan-layanan"]').forEach((link) => {
  link.addEventListener('click', (event) => {
    if (!el.directoryView.classList.contains('tersembunyi')) return;
    event.preventDefault();
    const target = link.getAttribute('href');
    showDirectoryView(target);
    setMobileMenuOpen(false);
  });
});

document.querySelectorAll('.tautan-daftar-footer').forEach((link) => {
  link.addEventListener('click', (event) => {
    event.preventDefault();
    showDirectoryView('#kontrol-daftar');
  });
});

document.querySelectorAll('.tombol-destinasi-footer').forEach((button) => {
  button.addEventListener('click', () => showDetailView(button.dataset.destId));
});

const newsletterForm = document.getElementById('formulir-ide-liburan');
const newsletterEmail = document.getElementById('surel-ide-liburan');
const newsletterFeedback = document.getElementById('umpan-balik-ide');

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

renderDestinations();
updateGuestControls();
calculateTotal();
