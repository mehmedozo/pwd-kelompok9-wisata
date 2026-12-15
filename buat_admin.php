<?php
$koneksi = null;
try {
    require_once 'koneksi.php';
    $result = $koneksi->query("SELECT id_user FROM users WHERE role = 'admin' LIMIT 1");
    $adminSudahAda = $result->num_rows > 0;
    $result->free();
    $koneksi->close();
} catch (mysqli_sql_exception $error) {
    if ($koneksi instanceof mysqli) {
        $koneksi->close();
    }
    error_log($error->getMessage());
    http_response_code(500);
    exit;
}
?>