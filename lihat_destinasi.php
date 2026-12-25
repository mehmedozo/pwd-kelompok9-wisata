<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Metode harus GET.']);
    exit;
}

$koneksi = null;
try {
    require_once 'koneksi.php';
    $result = $koneksi->query(
        "SELECT w.id_wisata, w.nama_wisata, w.kategori, w.lokasi,
                w.deskripsi, w.jam_buka, w.jam_tutup, w.foto,
                t.id_tiket, t.nama_tiket, t.harga, t.kuota
         FROM wisata w
         LEFT JOIN tiket t ON t.id_wisata = w.id_wisata
         WHERE w.status = 'aktif'
         ORDER BY w.id_wisata, t.id_tiket"
    );

    $wisata = [];
    while ($row = $result->fetch_assoc()) {
        $idWisata = (int) $row['id_wisata'];
        if (!isset($wisata[$idWisata])) {
            $wisata[$idWisata] = [
                'id_wisata' => $idWisata,
                'nama_wisata' => $row['nama_wisata'],
                'kategori' => $row['kategori'],
                'lokasi' => $row['lokasi'],
                'deskripsi' => $row['deskripsi'],
                'jam_buka' => $row['jam_buka'],
                'jam_tutup' => $row['jam_tutup'],
                'foto' => $row['foto'],
                'tiket' => [],
            ];
        }

        if ($row['id_tiket'] !== null) {
            $wisata[$idWisata]['tiket'][] = [
                'id_tiket' => (int) $row['id_tiket'],
                'nama_tiket' => $row['nama_tiket'],
                'harga' => $row['harga'],
                'kuota' => (int) $row['kuota'],
            ];
        }
    }

    $result->free();
    $koneksi->close();
    echo json_encode(['wisata' => array_values($wisata)]);
} catch (mysqli_sql_exception $error) {
    if ($koneksi instanceof mysqli) {
        $koneksi->close();
    }
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Daftar wisata tidak dapat dimuat.']);
}
