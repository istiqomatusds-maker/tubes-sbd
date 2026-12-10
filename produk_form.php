<?php
require 'fungsi.php';

$id = (int)($_GET['id'] ?? 0);   // 0 berarti tambah baru
$p = ['nama_produk' => '', 'kategori' => 'Fashion', 'harga' => '', 'stok' => 0];
$salah = '';
if ($id) {
    $q = $db->prepare('SELECT * FROM produk WHERE id_produk = ?');
    $q->execute([$id]);
    $p = $q->fetch() ?: exit('Produk tidak ditemukan');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = [
        'nama_produk' => trim($_POST['nama_produk'] ?? ''),
        'kategori'    => $_POST['kategori'] ?? '',
        'harga'       => (int)($_POST['harga'] ?? 0),
        'stok'        => (int)($_POST['stok'] ?? 0),
    ];
    try {
        if ($p['nama_produk'] === '') throw new PDOException('nama kosong');
        $db->beginTransaction();
        $nilai = array_values($p);
        if ($id) {   // UBAH
            $nilai[] = $id;
            $db->prepare('UPDATE produk SET nama_produk = ?, kategori = ?, harga = ?, stok = ?
                          WHERE id_produk = ?')->execute($nilai);
            catat($db, 'produk', 'UPDATE', $id);
            $_SESSION['pesan'] = "Produk #$id diubah";
        } else {     // TAMBAH
            $db->prepare('INSERT INTO produk (nama_produk, kategori, harga, stok)
                          VALUES (?, ?, ?, ?)')->execute($nilai);
            $baru = $db->lastInsertId();
            catat($db, 'produk', 'INSERT', $baru);
            $_SESSION['pesan'] = "Produk #$baru ditambahkan";
        }
        $db->commit();
        header('Location: produk.php');
        exit;
    } catch (PDOException $e) {
        if ($db->inTransaction()) $db->rollBack();
        $salah = 'Gagal disimpan. Cek isian: harga harus lebih dari 0 dan stok tidak boleh minus.';
    }
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Form Produk</title><link rel="stylesheet" href="style.css"></head>
<body>
<form method="post" class="kotak">
  <p><a href="produk.php">Kembali</a></p>
  <h2><?= $id ? "Ubah Produk #$id" : 'Tambah Produk' ?></h2>
  <p class="salah"><?= h($salah) ?></p>
  <label>Nama <input name="nama_produk" maxlength="100" value="<?= h($p['nama_produk']) ?>" required></label>
  <label>Kategori
    <select name="kategori">
      <?php foreach (['Fashion','Elektronik','Makanan','Kecantikan','Rumah Tangga','Olahraga'] as $k): ?>
        <option <?= $k === $p['kategori'] ? 'selected' : '' ?>><?= $k ?></option>
      <?php endforeach ?>
    </select>
  </label>
  <label>Harga <input type="number" name="harga" min="1" value="<?= h($p['harga']) ?>" required></label>
  <label>Stok <input type="number" name="stok" min="0" value="<?= h($p['stok']) ?>" required></label>
  <button>Simpan</button>
</form>
</body>
</html>
