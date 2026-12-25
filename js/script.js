//Fitur Services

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