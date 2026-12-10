<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Beranda</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="kotak">
  <h2>Halo, <?= htmlspecialchars($_SESSION['username']) ?></h2>
  <p>Kamu masuk sebagai <b><?= htmlspecialchars($_SESSION['role']) ?></b>.</p>
  <p><a href="pesanan.php">Daftar pesanan</a></p>
  <p><a href="checkout.php">Checkout</a></p>
  <?php if ($_SESSION["role"] !== "pelanggan"): ?>
  <p><a href="produk.php">Data produk</a></p>
  <p><a href="pelanggan.php">Data pelanggan</a></p>
  <p><a href="laporan.php">Laporan penjualan</a></p>
  <?php endif ?>
  <a href="logout.php">Keluar</a>
</div>
</body>
</html>
