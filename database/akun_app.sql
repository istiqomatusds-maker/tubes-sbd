-- Akun database khusus aplikasi (least privilege). Ganti password sebelum dijalankan.
CREATE USER IF NOT EXISTS 'app_toko'@'localhost' IDENTIFIED BY 'ganti_dengan_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON tubes_cek.produk    TO 'app_toko'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON tubes_cek.pelanggan TO 'app_toko'@'localhost';
GRANT SELECT, INSERT ON tubes_cek.pesanan   TO 'app_toko'@'localhost';
GRANT SELECT         ON tubes_cek.users     TO 'app_toko'@'localhost';
GRANT INSERT         ON tubes_cek.audit_log TO 'app_toko'@'localhost';
FLUSH PRIVILEGES;
