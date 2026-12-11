<?php
// DEMO Tahap 6 (SQL Injection). Hanya bisa dibuka dari komputer ini sendiri.
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) { http_response_code(403); exit('Hanya untuk demo lokal'); }
require '../koneksi.php';
$cari = (string)($_GET['cari'] ?? '');
$data = []; $sql = ''; $galat = '';

if (strlen($cari) > 100) {            // validasi input di backend
    $galat = 'Kata kunci terlalu panjang';
} elseif ($cari !== '') {
    // AMAN: prepared statement, input dikirim terpisah dari teks SQL
    $sql = 'SELECT nama, kota FROM pelanggan WHERE nama LIKE ? LIMIT 10';
    $q = $db->prepare($sql);
    $q->execute(["%$cari%"]);
    $data = $q->fetchAll(PDO::FETCH_NUM);
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Pencarian (versi AMAN)</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="lebar">
  <h2>Pencarian (versi AMAN)</h2>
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
