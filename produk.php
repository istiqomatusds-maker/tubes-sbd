<?php
require 'fungsi.php';

// HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['hapus'] ?? 0);
    try {
        $db->beginTransaction();
        $q = $db->prepare('DELETE FROM produk WHERE id_produk = ?');
        $q->execute([$id]);
        if ($q->rowCount()) catat($db, 'produk', 'DELETE', $id);
        $db->commit();
        $_SESSION['pesan'] = "Produk #$id dihapus";
    } catch (PDOException $e) {
        $db->rollBack();
        // foreign key menolak kalau produk sudah pernah dipesan
        $_SESSION['pesan'] = "Produk #$id tidak bisa dihapus karena sudah ada pesanannya";
    }
    header('Location: produk.php');
    exit;
}

// TAMPIL
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
$cari = trim($_GET['cari'] ?? '');
$hal  = max(1, (int)($_GET['hal'] ?? 1));
$q = $db->prepare('SELECT * FROM produk WHERE nama_produk LIKE ?
                   ORDER BY id_produk DESC LIMIT 21 OFFSET ' . (($hal - 1) * 20));
$q->execute(["%$cari%"]);
$data = $q->fetchAll();
$adaLagi = count($data) > 20;
$data = array_slice($data, 0, 20);
function link_hal($n) { return '?' . h(http_build_query(['hal' => $n] + $_GET)); }
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Produk</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="lebar">
  <p><a href="index.php">Beranda</a></p>
  <h2>Data Produk</h2>
  <p><b><?= h($pesan) ?></b></p>
  <p><a href="produk_form.php">+ Tambah produk</a></p>
  <form class="cari">
    <input name="cari" placeholder="Nama produk" value="<?= h($cari) ?>">
    <button>Cari</button>
  </form>
  <table>
    <tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    <?php foreach ($data as $r): ?>
    <tr>
      <td><?= h($r['id_produk']) ?></td>
      <td><?= h($r['nama_produk']) ?></td>
      <td><?= h($r['kategori']) ?></td>
      <td>Rp<?= number_format($r['harga'], 0, ',', '.') ?></td>
      <td><?= h($r['stok']) ?></td>
      <td>
        <a href="produk_form.php?id=<?= h($r['id_produk']) ?>">Ubah</a>
        <form method="post" class="aksi" onsubmit="return confirm('Hapus produk ini?')">
          <button class="hapus" name="hapus" value="<?= h($r['id_produk']) ?>">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach ?>
    <?php if (!$data): ?><tr><td colspan="6">Tidak ada data</td></tr><?php endif ?>
  </table>
  <p>
    <?php if ($hal > 1): ?><a href="<?= link_hal($hal - 1) ?>">&laquo; Sebelumnya</a><?php endif ?>
    Halaman <?= $hal ?>
    <?php if ($adaLagi): ?><a href="<?= link_hal($hal + 1) ?>">Berikutnya &raquo;</a><?php endif ?>
  </p>
</div>
</body>
</html>
