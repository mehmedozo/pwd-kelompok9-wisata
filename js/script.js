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
