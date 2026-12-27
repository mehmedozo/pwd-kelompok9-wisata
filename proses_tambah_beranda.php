<?php
session_start();
require_once "koneksi.php";

// Cek admin
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah_beranda.php");
    exit;
}

$aksi = $_POST["aksi"] ?? "";

// ==============================
// AKSI 1: SIMPAN BANNER
// ==============================
if ($aksi === "banner") {

    $id          = (int) ($_POST["id_banner"] ?? 0);
    $badge       = trim($_POST["badge_teks"] ?? "");
    $judul_sorot = trim($_POST["judul_sorot"] ?? "");
    $judul_utama = trim($_POST["judul_utama"] ?? "");
    $subjudul    = trim($_POST["subjudul"] ?? "");
    $teks_tombol = trim($_POST["teks_tombol"] ?? "");
    $link_tombol = trim($_POST["link_tombol"] ?? "");

    if ($judul_utama === "") {
        $_SESSION["notif"] = ["tipe" => "error", "pesan" => "Judul utama wajib diisi."];
        header("Location: tambah_beranda.php");
        exit;
    }

    // Ambil gambar lama (jika edit)
    $gambar_path = "";
    if ($id > 0) {
        $q = mysqli_query($koneksi, "SELECT gambar FROM hero_banner WHERE id_banner = $id");
        $lama = mysqli_fetch_assoc($q);
        $gambar_path = $lama["gambar"] ?? "";
    }

    // Upload gambar baru (jika ada)
    if (!empty($_FILES["gambar"]["name"])) {
        $ext = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, ["jpg", "jpeg", "png", "webp"])) {
            $_SESSION["notif"] = ["tipe" => "error", "pesan" => "Format gambar harus JPG, PNG, atau WEBP."];
            header("Location: tambah_beranda.php");
            exit;
        }

        if (!is_dir("uploads/banner")) {
            mkdir("uploads/banner", 0755, true);
        }

        $nama_baru = uniqid("banner_") . "." . $ext;
        $tujuan    = "uploads/banner/" . $nama_baru;

        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $tujuan)) {
            // Hapus gambar lama
            if ($gambar_path !== "" && file_exists($gambar_path)) {
                unlink($gambar_path);
            }
            $gambar_path = $tujuan;
        }
    }

    if ($id > 0) {
        // UPDATE
        $stmt = mysqli_prepare($koneksi,
            "UPDATE hero_banner SET badge_teks=?, judul_sorot=?, judul_utama=?, subjudul=?, teks_tombol=?, link_tombol=?, gambar=? WHERE id_banner=?"
        );
        mysqli_stmt_bind_param($stmt, "sssssssi",
            $badge, $judul_sorot, $judul_utama, $subjudul, $teks_tombol, $link_tombol, $gambar_path, $id
        );
    } else {
        // INSERT
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO hero_banner (halaman, badge_teks, judul_sorot, judul_utama, subjudul, teks_tombol, link_tombol, gambar, status)
             VALUES ('home', ?, ?, ?, ?, ?, ?, ?, 'aktif')"
        );
        mysqli_stmt_bind_param($stmt, "sssssss",
            $badge, $judul_sorot, $judul_utama, $subjudul, $teks_tombol, $link_tombol, $gambar_path
        );
    }

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION["notif"] = ["tipe" => "sukses", "pesan" => "Banner beranda berhasil disimpan."];
    } else {
        $_SESSION["notif"] = ["tipe" => "error", "pesan" => "Gagal menyimpan banner: " . mysqli_error($koneksi)];
    }
    mysqli_stmt_close($stmt);
    header("Location: tambah_beranda.php");
    exit;
}

// ==============================
// AKSI 2: SIMPAN WISATA POPULER
// ==============================
if ($aksi === "populer") {

    // Ambil semua wisata yang dicentang
    $populer_ids = $_POST["populer"] ?? [];
    $populer_ids = array_map("intval", $populer_ids);

    // Reset semua jadi 0 dulu
    mysqli_query($koneksi, "UPDATE wisata SET is_populer = FALSE");

    // Set yang dicentang jadi TRUE
    if (!empty($populer_ids)) {
        $stmt = mysqli_prepare($koneksi, "UPDATE wisata SET is_populer = TRUE WHERE id_wisata = ?");
        foreach ($populer_ids as $id_wisata) {
            mysqli_stmt_bind_param($stmt, "i", $id_wisata);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
    }

    $_SESSION["notif"] = ["tipe" => "sukses", "pesan" => "Destinasi unggulan berhasil diperbarui."];
    header("Location: tambah_beranda.php");
    exit;
}

// Jika aksi tidak dikenal
$_SESSION["notif"] = ["tipe" => "error", "pesan" => "Aksi tidak dikenal."];
header("Location: tambah_beranda.php");
exit;
?>