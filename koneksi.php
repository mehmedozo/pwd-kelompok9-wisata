<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "root";
$pass = "";
$db = "db_pemesanan_wisata";

<<<<<<< HEAD
$koneksi = @mysqli_connect($host, $user, $pass, $db);
if ($koneksi) {
    mysqli_set_charset($koneksi, "utf8mb4");
}
=======
$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi){
    die("Koneksi Gagal: " . mysqli_connect_error());
}



?>
>>>>>>> main
