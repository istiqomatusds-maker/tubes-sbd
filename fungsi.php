<?php
// dipakai halaman yang hanya boleh dibuka admin dan operator
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['role'] === 'pelanggan') {
    http_response_code(403);
    exit('Akses ditolak');
}
require 'koneksi.php';

function h($x) { return htmlspecialchars((string)$x); }

function catat($db, $tabel, $aksi, $id) {
    $q = $db->prepare('INSERT INTO audit_log (nama_tabel, aksi, id_data, pelaku) VALUES (?, ?, ?, ?)');
    $q->execute([$tabel, $aksi, $id, $_SESSION['username']]);
}
