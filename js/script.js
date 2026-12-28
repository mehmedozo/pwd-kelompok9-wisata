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