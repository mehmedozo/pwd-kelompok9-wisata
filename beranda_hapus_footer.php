<?php 

if(isset($_GET["id"])){
    require_once "koneksi.php";

    $id = $_GET["id"];

    $sql = "DELETE FROM footer WHERE id_footer = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if($stmt){
        mysqli_stmt_bind_param($stmt, "i", $id);
        if(mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: beranda_lihat.php?status=hapus_berhasil");
            exit;
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($koneksi);
    header("Location: beranda_lihat.php?status=hapus_gagal");
    exit;
}else{
    header("Location: beranda_lihat.php");
    exit;
}


?>