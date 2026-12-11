<?php
// membuat data uji JMeter dari tabel pesanan (data besar)
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) exit('Hanya dari laptop sendiri');
require '../koneksi.php';

function tulis($file, $baris) {
    $f = fopen(__DIR__ . "/$file", 'w');
    foreach ($baris as $b) fputs($f, implode(',', $b) . "\r\n");
    fclose($f);
    echo "$file: " . count($baris) . " baris<br>";
}

// akun pelanggan yang punya pesanan
tulis('akun.csv', $db->query("SELECT u.username FROM users u
    WHERE u.role = 'pelanggan' AND EXISTS (SELECT 1 FROM pesanan p WHERE p.id_pelanggan = u.id_pelanggan)
    ORDER BY RAND() LIMIT 1000")->fetchAll(PDO::FETCH_NUM));

// kata kunci pencarian dari 1000 pesanan terbaru
tulis('cari.csv', $db->query("SELECT SUBSTRING_INDEX(pl.nama, ' ', 1), p.status
    FROM (SELECT id_pelanggan, status FROM pesanan ORDER BY id_pesanan DESC LIMIT 1000) p
    JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan")->fetchAll(PDO::FETCH_NUM));

// produk yang stoknya masih banyak, untuk checkout
tulis('produk.csv', $db->query("SELECT id_produk FROM produk WHERE stok >= 200
    ORDER BY RAND() LIMIT 1000")->fetchAll(PDO::FETCH_NUM));
