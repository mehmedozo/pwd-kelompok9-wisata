<?php 
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "root";
$pass =  "";
$db = "db_pemesanan_wisata";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi){
    die("Koneksi Gagal: " . mysqli_connect_error());
}


<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pemesanan_wisata";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
?>


