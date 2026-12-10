<?php
require 'fungsi.php';

// total penjualan per bulan, 12 bulan terakhir (pesanan batal tidak dihitung)
$perBulan = $db->query("
    SELECT DATE_FORMAT(p.tgl_pesan, '%Y-%m') AS bulan,
           COUNT(*) AS jumlah_pesanan,
           SUM(p.jumlah * pr.harga) AS total
    FROM pesanan p
    JOIN produk pr ON pr.id_produk = p.id_produk
    WHERE p.status <> 'batal'
      AND p.tgl_pesan >= DATE_FORMAT(CURDATE() - INTERVAL 11 MONTH, '%Y-%m-01')
    GROUP BY bulan
    ORDER BY bulan DESC")->fetchAll();

// 10 produk terlaris: dijumlah dulu di pesanan, baru digabung dengan produk
$terlaris = $db->query("
    SELECT pr.nama_produk, pr.kategori, t.terjual, t.terjual * pr.harga AS total
    FROM (SELECT id_produk, SUM(jumlah) AS terjual
          FROM pesanan
          WHERE status <> 'batal'
          GROUP BY id_produk
          ORDER BY terjual DESC
          LIMIT 10) t
    JOIN produk pr ON pr.id_produk = t.id_produk
    ORDER BY t.terjual DESC")->fetchAll();

function rp($x) { return 'Rp' . number_format($x, 0, ',', '.'); }
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Laporan</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="lebar">
  <p><a href="index.php">Beranda</a></p>
  <h2>Penjualan per Bulan</h2>
  <table>
    <tr><th>Bulan</th><th>Jumlah pesanan</th><th>Total penjualan</th></tr>
    <?php foreach ($perBulan as $r): ?>
    <tr><td><?= h($r['bulan']) ?></td><td><?= number_format($r['jumlah_pesanan'], 0, ',', '.') ?></td><td><?= rp($r['total']) ?></td></tr>
    <?php endforeach ?>
  </table>
  <h2>10 Produk Terlaris</h2>
  <table>
    <tr><th>Produk</th><th>Kategori</th><th>Terjual</th><th>Total</th></tr>
    <?php foreach ($terlaris as $r): ?>
    <tr><td><?= h($r['nama_produk']) ?></td><td><?= h($r['kategori']) ?></td><td><?= number_format($r['terjual'], 0, ',', '.') ?></td><td><?= rp($r['total']) ?></td></tr>
    <?php endforeach ?>
  </table>
</div>
</body>
</html>
