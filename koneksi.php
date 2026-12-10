<?php
// koneksi ke MySQL (bawaan Laragon: user root, tanpa password)
$db = new PDO('mysql:host=localhost;dbname=tubes_cek;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
