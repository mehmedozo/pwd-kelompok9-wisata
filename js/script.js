//Fitur Services

document.addEventListener("DOMContentLoaded", function () {
    var biayaAdmin = 5000;
    var selectWisata =  document.getElementById("id_wisata");
    var metodeInput = document.getElementById("metode_pembayaran");
    function formatRupiah(angka) {
        return "Rp " + Number(angka || 0).toLocaleString("id-ID");
    }

    function hitungTotal() {
        var totalQty = 0;
        var subtotal = 0;
        var items = document.querySelectorAll("#daftar-tiket .item-tiket");

        for (var i = 0; i < items.length; i++) {
            
        }
    }
})