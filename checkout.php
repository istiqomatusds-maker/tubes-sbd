<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
require 'koneksi.php';
$pelanggan = $_SESSION['role'] === 'pelanggan';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProduk    = (int)($_POST['id_produk'] ?? 0);
    $jumlah      = (int)($_POST['jumlah'] ?? 0);
    // pelanggan hanya bisa memesan untuk dirinya sendiri
    $idPelanggan = $pelanggan ? $_SESSION['id_pelanggan'] : (int)($_POST['id_pelanggan'] ?? 0);

    try {
        if ($jumlah < 1) throw new RuntimeException('Jumlah minimal 1');

        $db->beginTransaction();

        // 1. kurangi stok, hanya kalau stoknya cukup (baris produk ikut terkunci)
        $q = $db->prepare('UPDATE produk SET stok = stok - ? WHERE id_produk = ? AND stok >= ?');
        $q->execute([$jumlah, $idProduk, $jumlah]);
        if ($q->rowCount() === 0) throw new RuntimeException('Stok tidak cukup atau produk tidak ada');

        // 2. buat pesanan
        $q = $db->prepare("INSERT INTO pesanan (id_pelanggan, id_produk, tgl_pesan, jumlah, status)
                           VALUES (?, ?, CURDATE(), ?, 'menunggu')");
        $q->execute([$idPelanggan, $idProduk, $jumlah]);
        $idPesanan = $db->lastInsertId();

        // 3. catat di log audit
        $q = $db->prepare("INSERT INTO audit_log (nama_tabel, aksi, id_data, pelaku, keterangan)
                           VALUES ('pesanan', 'INSERT', ?, ?, 'checkout')");
        $q->execute([$idPesanan, $_SESSION['username']]);

        $db->commit();   // ketiganya disimpan sekaligus
        $_SESSION['pesan'] = "Pesanan #$idPesanan berhasil dibuat";
    } catch (Exception $e) {
        if ($db->inTransaction()) $db->rollBack();   // gagal satu, batal semua
        $_SESSION['pesan'] = 'Gagal: ' . ($e instanceof PDOException ? 'data tidak valid' : $e->getMessage());
    }
    header('Location: checkout.php?id_produk=' . $idProduk);
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$produk = null;
$idProduk = (int)($_GET['id_produk'] ?? 0);
if ($idProduk) {
    $q = $db->prepare('SELECT * FROM produk WHERE id_produk = ?');
    $q->execute([$idProduk]);
    $produk = $q->fetch();
}
function h($x) { return htmlspecialchars((string)$x); }
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Checkout</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="kotak">
  <p><a href="index.php">Beranda</a> | <a href="pesanan.php">Daftar pesanan</a></p>
  <h2>Checkout</h2>
  <p><b><?= h($pesan) ?></b></p>
  <form>
    <label>ID produk (1 - 10000) <input type="number" name="id_produk" min="1" value="<?= $idProduk ?: '' ?>" required></label>
    <button>Cek produk</button>
  </form>
  <?php if ($produk): ?>
    <p><b><?= h($produk['nama_produk']) ?></b> (<?= h($produk['kategori']) ?>)<br>
       Harga: Rp<?= number_format($produk['harga'], 0, ',', '.') ?><br>
       Stok: <?= h($produk['stok']) ?></p>
    <form method="post">
      <input type="hidden" name="id_produk" value="<?= h($produk['id_produk']) ?>">
      <?php if (!$pelanggan): ?>
        <label>ID pelanggan <input type="number" name="id_pelanggan" min="1" required></label>
      <?php endif ?>
      <label>Jumlah <input type="number" name="jumlah" min="1" value="1" required></label>
      <button>Pesan</button>
    </form>
  <?php elseif ($idProduk): ?>
    <p class="salah">Produk tidak ditemukan</p>
  <?php endif ?>
</div>
</body>
</html>
