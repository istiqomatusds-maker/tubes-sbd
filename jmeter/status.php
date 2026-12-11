<?php
// mencatat kondisi MySQL dan konsistensi data ke status_mysql.txt
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) exit('Hanya dari laptop sendiri');
require '../koneksi.php';

$isi = '=== ' . preg_replace('/[^a-z0-9_]/i', '', $_GET['tahap'] ?? '') . ' (' . date('H:i:s') . ") ===\n";
foreach (['Threads_connected', 'Max_used_connections', 'Innodb_row_lock_waits', 'Slow_queries'] as $v) {
    $r = $db->query("SHOW GLOBAL STATUS LIKE '$v'")->fetch();
    $isi .= "$v: {$r['Value']}\n";
}
$r = $db->query("SELECT SUM(stok) total, SUM(stok < 0) minus FROM produk")->fetch();
$isi .= "total_stok: {$r['total']}\nproduk_stok_minus: {$r['minus']}\n";
$r = $db->query("SELECT COUNT(*) n, COALESCE(SUM(p.jumlah), 0) jml FROM audit_log a
                 JOIN pesanan p ON p.id_pesanan = a.id_data
                 WHERE a.nama_tabel = 'pesanan' AND a.keterangan = 'checkout'")->fetch();
$isi .= "pesanan_checkout: {$r['n']}\nbarang_terjual_checkout: {$r['jml']}\n\n";
file_put_contents(__DIR__ . '/status_mysql.txt', $isi, FILE_APPEND);
echo nl2br($isi);
