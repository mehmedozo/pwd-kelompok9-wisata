//Fitur Services
document.addEventListener("DOMContentLoaded", () => {
    const formBooking = document.querySelector('form[action="proses_booking.php"]');
    const selectWisata = document.getElementById("id_wisata");
    const inputTanggal = document.getElementById("tgl_kunjungan");
    const inputsJumlah = Array.from(document.querySelectorAll(".input-jumlah"));
    const labelJumlahTiket = document.getElementById("ringkasan-jumlah");
    const labelTotalEstimasi = document.getElementById("total-estimasi");
    const catatanRingkasan = document.querySelector(".catatan-ringkasan");

    const formatRupiah = (angka) =>
        new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR",
            maximumFractionDigits: 0,
        }).format(angka);

    if (inputTanggal) {
        const today = new Date().toISOString().split("T")[0];
        inputTanggal.min = today;
    }

    // Buat tombol +/- otomatis di samping tiap input jumlah tiket
    inputsJumlah.forEach((input) => {
        const wrapper = input.closest(".atur-jumlah");
        if (!wrapper || wrapper.dataset.stepperReady === "1") return;
        wrapper.dataset.stepperReady = "1";

        const btnMinus = document.createElement("button");
        btnMinus.type = "button";
        btnMinus.className = "btn-qty";
        btnMinus.textContent = "-";

        const btnPlus = document.createElement("button");
        btnPlus.type = "button";
        btnPlus.className = "btn-qty";
        btnPlus.textContent = "+";

        wrapper.insertBefore(btnMinus, input);
        wrapper.appendChild(btnPlus);

        btnMinus.addEventListener("click", () => {
            input.value = Math.max(0, (parseInt(input.value, 10) || 0) - 1);
            updateRingkasan();
        });

        btnPlus.addEventListener("click", () => {
            const max = Number(input.max) || 999;
            input.value = Math.min(max, (parseInt(input.value, 10) || 0) + 1);
            updateRingkasan();
        });
    });

    const updateRingkasan = () => {
        let totalTiket = 0;
        let subtotal = 0;

        inputsJumlah.forEach((input) => {
            const max = Number(input.max) || 0;
            const harga = Number(input.dataset.harga) || 0;
            let val = parseInt(input.value, 10);

            if (Number.isNaN(val) || val < 0) val = 0;
            if (max > 0 && val > max) val = max;

            input.value = val;
            totalTiket += val;
            subtotal += val * harga;

            const item = input.closest(".item-tiket");
            if (item) item.classList.toggle("terpilih", val > 0);
        });

        if (labelJumlahTiket) {
            labelJumlahTiket.textContent = `${totalTiket} Tiket Dipilih`;
        }
        if (labelTotalEstimasi) {
            labelTotalEstimasi.textContent = formatRupiah(subtotal);
        }
        if (catatanRingkasan) {
            catatanRingkasan.textContent =
                totalTiket > 0
                    ? `Estimasi subtotal ${formatRupiah(subtotal)}. Angka final divalidasi oleh server.`
                    : "Total pembayaran akan dihitung otomatis oleh sistem berdasarkan harga tiket resmi.";
        }
    };

    inputsJumlah.forEach((input) => {
        input.addEventListener("input", updateRingkasan);
        input.addEventListener("change", updateRingkasan);
    });

    // Sinkronkan state aktif kartu metode pembayaran (radio/label)
    const kartuMetode = Array.from(document.querySelectorAll(".kartu-metode"));
    kartuMetode.forEach((label) => {
        const radio = label.querySelector('input[type="radio"]');
        if (!radio) return;

        const sync = () => {
            kartuMetode.forEach((item) => {
                const r = item.querySelector('input[type="radio"]');
                item.classList.toggle("aktif", Boolean(r && r.checked));
            });
        };

        radio.addEventListener("change", sync);
        sync();
    });

    if (formBooking) {
        formBooking.addEventListener("submit", (event) => {
            if (selectWisata && !selectWisata.value) {
                event.preventDefault();
                alert("Silakan pilih destinasi wisata terlebih dahulu.");
                selectWisata.focus();
                return;
            }

            const totalTiket = inputsJumlah.reduce(
                (sum, el) => sum + (parseInt(el.value, 10) || 0),
                0
            );

            if (totalTiket <= 0) {
                event.preventDefault();
                alert("Pilih minimal 1 tiket sebelum melanjutkan pembayaran.");
            }
        });
    }

    document.querySelectorAll('a[href*="hapus_service.php"]').forEach((link) => {
        link.addEventListener("click", (event) => {
            if (!confirm("Yakin ingin menghapus data pemesanan ini?")) {
                event.preventDefault();
            }
        });
    });

    updateRingkasan();
});