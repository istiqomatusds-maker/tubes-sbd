<?php
// DEMO Tahap 6 (SQL Injection). Hanya bisa dibuka dari komputer ini sendiri.
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) { http_response_code(403); exit('Hanya untuk demo lokal'); }
require '../koneksi.php';
$cari = (string)($_GET['cari'] ?? '');
$data = []; $sql = ''; $galat = '';

if ($cari !== '') {
    // RENTAN: input pengguna digabung langsung ke teks SQL
    $sql = "SELECT nama, kota FROM pelanggan WHERE nama LIKE '%$cari%' LIMIT 10";
    try { $data = $db->query($sql)->fetchAll(PDO::FETCH_NUM); }
    catch (PDOException $e) { $galat = $e->getMessage(); }
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Pencarian (versi RENTAN)</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="lebar">
  <h2>Pencarian (versi RENTAN)</h2>
  <form class="cari">
    <input name="cari" size="70" placeholder="Nama pelanggan" value="<?= htmlspecialchars($cari) ?>">
    <button>Cari</button>
  </form>
  <p><code><?= htmlspecialchars($sql) ?></code></p>
  <p class="salah"><?= htmlspecialchars($galat) ?></p>
  <p>Hasil: <?= count($data) ?> baris</p>
  <table>
    <tr><th>Nama</th><th>Kota</th></tr>
    <?php foreach ($data as $r): ?>
    <tr><td><?= htmlspecialchars($r[0]) ?></td><td><?= htmlspecialchars($r[1]) ?></td></tr>
    <?php endforeach ?>
  </table>
</div>
</body>
</html>
