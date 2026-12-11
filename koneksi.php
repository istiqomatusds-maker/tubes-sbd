<?php
// Koneksi MySQL. Akun dan kunci dibaca dari environment variable (diatur di .htaccess),
// bukan ditulis di kode.
function env_tubes($nama) {
    $nilai = getenv($nama) ?: ($_SERVER[$nama] ?? '');
    // skrip yang dijalankan lewat terminal tidak membaca .htaccess otomatis
    if ($nilai === '' && PHP_SAPI === 'cli' && is_file(__DIR__ . '/.htaccess')
        && preg_match('/^SetEnv\s+' . $nama . '\s+(\S+)/m', file_get_contents(__DIR__ . '/.htaccess'), $m)) {
        $nilai = $m[1];
    }
    if ($nilai === '') exit("Environment variable $nama belum diatur (lihat .htaccess.contoh)");
    return $nilai;
}

$db = new PDO('mysql:host=localhost;dbname=tubes_cek;charset=utf8mb4',
    env_tubes('TUBES_DB_USER'), env_tubes('TUBES_DB_PASS'), [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
