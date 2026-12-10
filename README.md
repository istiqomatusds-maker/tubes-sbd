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
3. Pilih `tubes_cek`, buka tab Import, pilih `database/schema.sql`.
4. Buka `database/seed.sql` di Notepad, salin semuanya, tempel di tab SQL, klik Go.
   Tunggu 1-2 menit. Jalankan sekali saja.
5. Buka http://localhost/tubes/login.php

Koneksi database diatur di `koneksi.php` (default: user `root`, tanpa password).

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
