# Toko Online (Tugas Besar Sistem Basis Data)

Aplikasi toko online dengan PHP (PDO) dan MySQL 8. Tabel pesanan berisi 1.000.000 baris.

## Anggota
1. Istiqomatus Dewi Safira (108072500061)
2. Keyza Ghea Revalina (108072500114)
3. Charlie Aparel Ramjatri Ricardo (108072500166)

## Yang dibutuhkan
Laragon (Apache, PHP, MySQL 8) dan phpMyAdmin.

## Cara menjalankan
1. Salin folder `tubes` ke `C:\laragon\www`, lalu nyalakan Laragon.
2. Buka phpMyAdmin dan buat database bernama `tubes_cek`.
3. Pilih `tubes_cek`, tab Import, pilih `database/schema.sql`.
4. Buka `database/seed.sql` di Notepad, salin semuanya, tempel di tab SQL, klik Go.
   Tunggu 1-2 menit. Jalankan sekali saja.
5. Buka `database/akun_app.sql`, ganti password, jalankan di tab SQL (membuat akun `app_toko`).
6. Salin `.htaccess.contoh` menjadi `.htaccess`, isi password `app_toko` dan kunci enkripsi (string acak).
7. Buka http://localhost/tubes/login.php

Opsional: `database/keamanan_rbac.sql` membuat view, role, dan user untuk uji hak akses.
`.htaccess` berisi rahasia, jangan di-commit.

## Isi folder
| Folder | Isi |
|---|---|
| `database/` | schema, generator 1 juta baris, RBAC, akun aplikasi |
| `jmeter/` | rencana uji `rencana.jmx`, `run_test.bat`, pembuat CSV |
| `skrip/` | `backup.bat`, `binlog_backup.bat`, `recovery.bat`, `uji_akses.bat` |
| `sqli/` | demo SQL injection (halaman rentan dan aman, hanya dari localhost) |
| `docs/` | ERD, arsitektur, grafik, laporan PDF |

## Akun uji (data fiktif)
| Username | Password | Role |
|---|---|---|
| admin | password123 | admin |
| operator1 | password123 | operator |
| user1@example.com | password123 | pelanggan |

## Fitur
- Login dengan 3 role
- Daftar pesanan: cari nama, filter status, 20 baris per halaman
- Checkout (stok, pesanan, dan log audit dalam satu transaksi)
- Kelola produk dan pelanggan (admin dan operator)
- Laporan penjualan per bulan dan 10 produk terlaris (admin dan operator)

## Link video
https://drive.google.com/drive/folders/1WW_S923OzYnI_koA2F1wasLZWjqHuCfa
