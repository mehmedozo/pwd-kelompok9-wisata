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
