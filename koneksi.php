<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "root";
$pass = "";
$db = "db_pemesanan_wisata";

$koneksi = @mysqli_connect($host, $user, $pass, $db);
if ($koneksi) {
    mysqli_set_charset($koneksi, "utf8mb4");
}
