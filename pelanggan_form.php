<?php
require 'fungsi.php';

$id = (int)($_GET['id'] ?? 0);   // 0 berarti tambah baru
$p = ['nama' => '', 'kota' => '', 'tgl_lahir' => '', 'email' => '', 'no_hp' => ''];
$kunci = env_tubes('TUBES_KEY');
$salah = '';
if ($id) {
    $q = $db->prepare('SELECT nama, kota, tgl_lahir, email,
                              CAST(AES_DECRYPT(no_hp, UNHEX(SHA2(?, 256))) AS CHAR) AS no_hp
                       FROM pelanggan WHERE id_pelanggan = ?');
    $q->execute([$kunci, $id]);
    $p = $q->fetch() ?: exit('Pelanggan tidak ditemukan');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($p as $k => $v) $p[$k] = trim($_POST[$k] ?? '');
    try {
        if (in_array('', $p, true)) throw new PDOException('ada isian kosong');
        // validasi di backend
        if (!preg_match('/^08[0-9]{8,12}$/', $p['no_hp'])) throw new PDOException('no HP tidak valid');
        $db->beginTransaction();
        $nilai = array_values($p);
        $nilai[] = $kunci;   // dipakai AES_ENCRYPT
        if ($id) {   // UBAH
            $nilai[] = $id;
            $db->prepare('UPDATE pelanggan SET nama = ?, kota = ?, tgl_lahir = ?, email = ?,
                          no_hp = AES_ENCRYPT(?, UNHEX(SHA2(?, 256)))
                          WHERE id_pelanggan = ?')->execute($nilai);
            catat($db, 'pelanggan', 'UPDATE', $id);
            $_SESSION['pesan'] = "Pelanggan #$id diubah";
        } else {     // TAMBAH
            $db->prepare('INSERT INTO pelanggan (nama, kota, tgl_lahir, email, no_hp)
                          VALUES (?, ?, ?, ?, AES_ENCRYPT(?, UNHEX(SHA2(?, 256))))')->execute($nilai);
            $baru = $db->lastInsertId();
            catat($db, 'pelanggan', 'INSERT', $baru);
            $_SESSION['pesan'] = "Pelanggan #$baru ditambahkan";
        }
        $db->commit();
        header('Location: pelanggan.php');
        exit;
    } catch (PDOException $e) {
        if ($db->inTransaction()) $db->rollBack();
        $salah = 'Gagal disimpan. Semua isian wajib, no HP diawali 08 (10-14 angka), dan email tidak boleh sama dengan pelanggan lain.';
    }
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Form Pelanggan</title><link rel="stylesheet" href="style.css"></head>
<body>
<form method="post" class="kotak">
  <p><a href="pelanggan.php">Kembali</a></p>
  <h2><?= $id ? "Ubah Pelanggan #$id" : 'Tambah Pelanggan' ?></h2>
  <p class="salah"><?= h($salah) ?></p>
  <label>Nama <input name="nama" maxlength="100" value="<?= h($p['nama']) ?>" required></label>
  <label>Kota <input name="kota" maxlength="50" value="<?= h($p['kota']) ?>" required></label>
  <label>Tanggal lahir <input type="date" name="tgl_lahir" value="<?= h($p['tgl_lahir']) ?>" required></label>
  <label>Email <input type="email" name="email" maxlength="100" value="<?= h($p['email']) ?>" required></label>
  <label>No HP <input name="no_hp" maxlength="14" pattern="08[0-9]{8,12}" value="<?= h($p['no_hp']) ?>" required></label>
  <button>Simpan</button>
</form>
</body>
</html>
