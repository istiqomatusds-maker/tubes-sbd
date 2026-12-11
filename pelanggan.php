<?php
require 'fungsi.php';

// HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['hapus'] ?? 0);
    try {
        $db->beginTransaction();
        $q = $db->prepare('DELETE FROM pelanggan WHERE id_pelanggan = ?');
        $q->execute([$id]);
        if ($q->rowCount()) catat($db, 'pelanggan', 'DELETE', $id);
        $db->commit();
        $_SESSION['pesan'] = "Pelanggan #$id dihapus";
    } catch (PDOException $e) {
        $db->rollBack();
        // foreign key menolak kalau pelanggan punya pesanan atau akun
        $_SESSION['pesan'] = "Pelanggan #$id tidak bisa dihapus karena punya pesanan atau akun";
    }
    header('Location: pelanggan.php');
    exit;
}

// TAMPIL
$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
$cari = trim($_GET['cari'] ?? '');
$hal  = max(1, (int)($_GET['hal'] ?? 1));
// no_hp tersimpan terenkripsi, dibuka dengan kunci dari environment variable
$q = $db->prepare('SELECT *, CAST(AES_DECRYPT(no_hp, UNHEX(SHA2(?, 256))) AS CHAR) AS hp
                   FROM pelanggan WHERE nama LIKE ?
                   ORDER BY id_pelanggan DESC LIMIT 21 OFFSET ' . (($hal - 1) * 20));
$q->execute([env_tubes('TUBES_KEY'), "%$cari%"]);
$data = $q->fetchAll();
$adaLagi = count($data) > 20;
$data = array_slice($data, 0, 20);
function link_hal($n) { return '?' . h(http_build_query(['hal' => $n] + $_GET)); }
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Pelanggan</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="lebar">
  <p><a href="index.php">Beranda</a></p>
  <h2>Data Pelanggan</h2>
  <p><b><?= h($pesan) ?></b></p>
  <p><a href="pelanggan_form.php">+ Tambah pelanggan</a></p>
  <form class="cari">
    <input name="cari" placeholder="Nama pelanggan" value="<?= h($cari) ?>">
    <button>Cari</button>
  </form>
  <table>
    <tr><th>ID</th><th>Nama</th><th>Kota</th><th>Tanggal lahir</th><th>Email</th><th>No HP</th><th>Aksi</th></tr>
    <?php foreach ($data as $r): ?>
    <tr>
      <td><?= h($r['id_pelanggan']) ?></td>
      <td><?= h($r['nama']) ?></td>
      <td><?= h($r['kota']) ?></td>
      <td><?= h($r['tgl_lahir']) ?></td>
      <td><?= h($r['email']) ?></td>
      <td><?= h($r['hp']) ?></td>
      <td>
        <a href="pelanggan_form.php?id=<?= h($r['id_pelanggan']) ?>">Ubah</a>
        <form method="post" class="aksi" onsubmit="return confirm('Hapus pelanggan ini?')">
          <button class="hapus" name="hapus" value="<?= h($r['id_pelanggan']) ?>">Hapus</button>
        </form>
      </td>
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
