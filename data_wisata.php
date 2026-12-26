<?php
function ambilDataBawaan(): array
{
    return [
        [
            'id_wisata' => 1,
            'nama_wisata' => 'Bali (Nusa Penida & Ubud)',
            'kategori' => 'Pantai & Pulau',
            'lokasi' => 'Nusa Penida & Ubud, Bali',
            'deskripsi' => 'Nikmati tebing kapur eksotis Kelingking Beach, pura air suci di Ubud, dan kejernihan air teluk tropis Bali dengan akses wisata yang tertata rapi.',
            'jam_buka' => '06:00:00',
            'jam_tutup' => '18:30:00',
            'foto' => 'gambar/bali.jpeg',
            'status' => 'aktif',
            'tiket' => [
                ['id_tiket' => 1, 'nama_tiket' => 'Pas Harian Dewasa', 'harga' => 550000, 'kuota' => 50],
                ['id_tiket' => 2, 'nama_tiket' => 'Pas Anak / Pelajar', 'harga' => 320000, 'kuota' => 30],
                ['id_tiket' => 3, 'nama_tiket' => 'Pemandu Privat', 'harga' => 1500000, 'kuota' => 10],
            ],
        ],
        [
            'id_wisata' => 2,
            'nama_wisata' => 'Candi Borobudur',
            'kategori' => 'Budaya & Warisan',
            'lokasi' => 'Magelang, Jawa Tengah',
            'deskripsi' => 'Candi Buddha terbesar di dunia yang memukau dengan ratusan stupa batu vulkanik, relief bersejarah, dan panorama matahari terbit di lembah Menoreh.',
            'jam_buka' => '06:30:00',
            'jam_tutup' => '17:00:00',
            'foto' => 'gambar/candi_borobudur.jpeg',
            'status' => 'aktif',
            'tiket' => [
                ['id_tiket' => 4, 'nama_tiket' => 'Tiket Pelataran Candi', 'harga' => 50000, 'kuota' => 100],
                ['id_tiket' => 5, 'nama_tiket' => 'Tiket Naik Struktur Candi', 'harga' => 120000, 'kuota' => 40],
            ],
        ],
        [
            'id_wisata' => 3,
            'nama_wisata' => 'Candi Prambanan',
            'kategori' => 'Budaya & Warisan',
            'lokasi' => 'Sleman, DI Yogyakarta',
            'deskripsi' => 'Kompleks candi Hindu terbesar di Indonesia yang menjulang anggun dengan arsitektur klasik abad ke-9 dan kisah epik Ramayana di setiap reliefnya.',
            'jam_buka' => '06:30:00',
            'jam_tutup' => '17:30:00',
            'foto' => 'gambar/candi_prambanan.jpeg',
            'status' => 'aktif',
            'tiket' => [
                ['id_tiket' => 6, 'nama_tiket' => 'Tiket Reguler Dewasa', 'harga' => 50000, 'kuota' => 100],
                ['id_tiket' => 7, 'nama_tiket' => 'Paket Terusan Ratu Boko', 'harga' => 85000, 'kuota' => 50],
            ],
        ],
        [
            'id_wisata' => 4,
            'nama_wisata' => 'Candi Singosari',
            'kategori' => 'Budaya & Warisan',
            'lokasi' => 'Singosari, Malang, Jawa Timur',
            'deskripsi' => 'Peninggalan bersejarah Kerajaan Singhasari dengan arca Dwarapala raksasa, halaman rindang, dan suasana tenang untuk wisata edukasi sejarah.',
            'jam_buka' => '07:00:00',
            'jam_tutup' => '17:00:00',
            'foto' => 'gambar/candi_singosari.jpeg',
            'status' => 'aktif',
            'tiket' => [
                ['id_tiket' => 8, 'nama_tiket' => 'Tiket Masuk Wisata', 'harga' => 15000, 'kuota' => 80],
                ['id_tiket' => 9, 'nama_tiket' => 'Paket Tur Sejarah', 'harga' => 45000, 'kuota' => 30],
            ],
        ],
        [
            'id_wisata' => 5,
            'nama_wisata' => 'Danau Toba',
            'kategori' => 'Alam & Satwa',
            'lokasi' => 'Parapat & Pulau Samosir, Sumatera Utara',
            'deskripsi' => 'Danau vulkanik terbesar di dunia yang dikelilingi perbukitan hijau sejuk, budaya Batak yang kental di Pulau Samosir, serta panorama air biru yang menenangkan.',
            'jam_buka' => '06:00:00',
            'jam_tutup' => '18:00:00',
            'foto' => 'gambar/danau_toba.jpeg',
            'status' => 'aktif',
            'tiket' => [
                ['id_tiket' => 10, 'nama_tiket' => 'Pas Wisata Danau', 'harga' => 75000, 'kuota' => 60],
                ['id_tiket' => 11, 'nama_tiket' => 'Paket Penyeberangan Samosir', 'harga' => 180000, 'kuota' => 25],
            ],
        ],
        [
            'id_wisata' => 6,
            'nama_wisata' => 'Labuan Bajo',
            'kategori' => 'Pantai & Pulau',
            'lokasi' => 'Manggarai Barat, Nusa Tenggara Timur',
            'deskripsi' => 'Gerbang menuju Taman Nasional Komodo dengan gugusan pulau eksotis, Bukit Padar, Pink Beach, dan perairan jernih untuk berlayar serta snorkeling.',
            'jam_buka' => '06:00:00',
            'jam_tutup' => '18:00:00',
            'foto' => 'gambar/labuan_bajo.jpeg',
            'status' => 'aktif',
            'tiket' => [
                ['id_tiket' => 12, 'nama_tiket' => 'Pas Harian Dermaga', 'harga' => 450000, 'kuota' => 40],
                ['id_tiket' => 13, 'nama_tiket' => 'Paket Sailing Komodo', 'harga' => 950000, 'kuota' => 20],
            ],
        ],
        [
            'id_wisata' => 7,
            'nama_wisata' => 'Lawang Sewu',
            'kategori' => 'Budaya & Warisan',
            'lokasi' => 'Semarang Tengah, Jawa Tengah',
            'deskripsi' => 'Ikon arsitektur kolonial di jantung Kota Semarang dengan deretan pintu lengkung megah, kaca patri artistik, dan museum sejarah perkeretaapian.',
            'jam_buka' => '08:00:00',
            'jam_tutup' => '20:00:00',
            'foto' => 'gambar/lawang_sewu.jpeg',
            'status' => 'aktif',
            'tiket' => [
                ['id_tiket' => 14, 'nama_tiket' => 'Tiket Masuk Reguler', 'harga' => 20000, 'kuota' => 120],
                ['id_tiket' => 15, 'nama_tiket' => 'Tur Sejarah Malam', 'harga' => 55000, 'kuota' => 30],
            ],
        ],
        [
            'id_wisata' => 8,
            'nama_wisata' => 'Taman Mini Indonesia Indah (TMII)',
            'kategori' => 'Budaya & Warisan',
            'lokasi' => 'Cipayung, Jakarta Timur',
            'deskripsi' => 'Taman wisata budaya yang menampilkan anjungan rumah adat dari seluruh Nusantara, danau miniatur kepulauan Indonesia, kereta gantung, serta museum tematik.',
            'jam_buka' => '07:00:00',
            'jam_tutup' => '19:00:00',
            'foto' => 'gambar/tmii.jpeg',
            'status' => 'aktif',
            'tiket' => [
                ['id_tiket' => 16, 'nama_tiket' => 'Tiket Masuk TMII', 'harga' => 35000, 'kuota' => 150],
                ['id_tiket' => 17, 'nama_tiket' => 'Paket Terusan Wahana', 'harga' => 110000, 'kuota' => 60],
            ],
        ],
    ];
}

function isiDataAwalJikaKosong(mysqli $koneksi): void
{
    $cek = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM wisata");
    if (!$cek) {
        return;
    }
    $row = mysqli_fetch_assoc($cek);
    if ((int) ($row['total'] ?? 0) > 0) {
        return;
    }

    $stmtWisata = mysqli_prepare(
        $koneksi,
        "INSERT INTO wisata (nama_wisata, kategori, lokasi, deskripsi, jam_buka, jam_tutup, foto, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmtTiket = mysqli_prepare(
        $koneksi,
        "INSERT INTO tiket (id_wisata, nama_tiket, harga, kuota) VALUES (?, ?, ?, ?)"
    );
    if (!$stmtWisata || !$stmtTiket) {
        return;
    }

    foreach (ambilDataBawaan() as $item) {
        mysqli_stmt_bind_param(
            $stmtWisata,
            "ssssssss",
            $item['nama_wisata'],
            $item['kategori'],
            $item['lokasi'],
            $item['deskripsi'],
            $item['jam_buka'],
            $item['jam_tutup'],
            $item['foto'],
            $item['status']
        );
        if (mysqli_stmt_execute($stmtWisata)) {
            $idBaru = mysqli_insert_id($koneksi);
            foreach ($item['tiket'] as $t) {
                $harga = (float) $t['harga'];
                $kuota = (int) $t['kuota'];
                mysqli_stmt_bind_param($stmtTiket, "isdi", $idBaru, $t['nama_tiket'], $harga, $kuota);
                mysqli_stmt_execute($stmtTiket);
            }
        }
    }

    mysqli_stmt_close($stmtWisata);
    mysqli_stmt_close($stmtTiket);
}

function daftarFotoLokal(): array
{
    $hasil = [];
    $folder = __DIR__ . '/gambar';
    if (!is_dir($folder)) {
        return $hasil;
    }
    foreach (scandir($folder) as $file) {
        if (preg_match('/\.(jpe?g|png|webp)$/i', $file)) {
            $hasil[] = 'gambar/' . $file;
        }
    }
    sort($hasil);
    return $hasil;
}
