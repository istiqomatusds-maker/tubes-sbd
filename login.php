<?php
session_start();
require 'koneksi.php';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // prepared statement: input tidak digabung ke teks SQL (aman dari SQL Injection)
    $q = $db->prepare('SELECT * FROM users WHERE username = ?');
    $q->execute([$_POST['username'] ?? '']);
    $user = $q->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['id_pelanggan'] = $user['id_pelanggan'];
        header('Location: index.php');
        exit;
    }
    $pesan = 'Username atau password salah';
}
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
<form method="post" class="kotak">
  <h2>Toko Online</h2>
  <p class="salah"><?= htmlspecialchars($pesan) ?></p>
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Masuk</button>
</form>
</body>
</html>
