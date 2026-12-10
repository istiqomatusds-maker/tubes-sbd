<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
require 'koneksi.php';

$nama   = trim($_GET['nama'] ?? '');
$status = $_GET['status'] ?? '';
$hal    = max(1, (int)($_GET['hal'] ?? 1));
$per    = 20;

// susun filter, semua nilai dikirim lewat parameter
$where = [];
$param = [];
if ($_SESSION['role'] === 'pelanggan') {   // pelanggan hanya melihat pesanannya sendiri
    $where[] = 'p.id_pelanggan = ?';
    $param[] = $_SESSION['id_pelanggan'];
}
if ($nama !== '') {
    $where[] = 'pl.nama LIKE ?';
    $param[] = "$nama%";
}
if ($status !== '') {
    $where[] = 'p.status = ?';
    $param[] = $status;
}

// ambil 21 baris: 20 ditampilkan, 1 untuk tahu masih ada halaman berikutnya
$sql = 'SELECT p.id_pesanan, p.tgl_pesan, pl.nama, pr.nama_produk, p.jumlah,
               p.jumlah * pr.harga AS total, p.status
        FROM pesanan p
        JOIN pelanggan pl ON pl.id_pelanggan = p.id_pelanggan
        JOIN produk pr ON pr.id_produk = p.id_produk'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . ' ORDER BY p.id_pesanan DESC LIMIT ' . ($per + 1) . ' OFFSET ' . (($hal - 1) * $per);
$q = $db->prepare($sql);
$q->execute($param);
$data = $q->fetchAll();
$adaLagi = count($data) > $per;
$data = array_slice($data, 0, $per);

function h($x) { return htmlspecialchars((string)$x); }
function link_hal($n) { return '?' . h(http_build_query(['hal' => $n] + $_GET)); }
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Daftar Pesanan</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="lebar">
  <p><a href="index.php">Beranda</a></p>
  <h2>Daftar Pesanan</h2>
  <form class="cari">
    <input name="nama" placeholder="Nama pelanggan" value="<?= h($nama) ?>">
    <select name="status">
      <option value="">Semua status</option>
      <?php foreach (['menunggu','diproses','dikirim','selesai','batal'] as $s): ?>
        <option <?= $s === $status ? 'selected' : '' ?>><?= $s ?></option>
      <?php endforeach ?>
    </select>
    <button>Cari</button>
  </form>
  <table>
    <tr><th>ID</th><th>Tanggal</th><th>Pelanggan</th><th>Produk</th><th>Jumlah</th><th>Total</th><th>Status</th></tr>
    <?php foreach ($data as $r): ?>
    <tr>
      <td><?= h($r['id_pesanan']) ?></td>
      <td><?= h($r['tgl_pesan']) ?></td>
      <td><?= h($r['nama']) ?></td>
      <td><?= h($r['nama_produk']) ?></td>
      <td><?= h($r['jumlah']) ?></td>
      <td>Rp<?= number_format($r['total'], 0, ',', '.') ?></td>
      <td><?= h($r['status']) ?></td>
    </tr>
    <?php endforeach ?>
    <?php if (!$data): ?><tr><td colspan="7">Tidak ada data</td></tr><?php endif ?>
  </table>
  <p>
    <?php if ($hal > 1): ?><a href="<?= link_hal($hal - 1) ?>">&laquo; Sebelumnya</a><?php endif ?>
    Halaman <?= $hal ?>
    <?php if ($adaLagi): ?><a href="<?= link_hal($hal + 1) ?>">Berikutnya &raquo;</a><?php endif ?>
  </p>
</div>
</body>
</html>
