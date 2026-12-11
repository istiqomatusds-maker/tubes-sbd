-- Tahap 6: RBAC (3 role, 3 user, 11 pengaturan akses)
-- Jalankan sebagai root. Aman dijalankan ulang.

-- View: menyembunyikan kolom sensitif dan menampilkan ringkasan saja
CREATE OR REPLACE VIEW tubes_cek.v_pelanggan_publik AS
  SELECT id_pelanggan, nama, kota FROM tubes_cek.pelanggan;

CREATE OR REPLACE VIEW tubes_cek.v_laporan_bulanan AS
  SELECT DATE_FORMAT(tgl_pesan, '%Y-%m') AS bulan,
         COUNT(*) AS jumlah_pesanan,
         SUM(jumlah) AS total_barang
  FROM tubes_cek.pesanan
  GROUP BY bulan;

-- Role dan user
DROP USER IF EXISTS 'admin_toko'@'localhost', 'operator_toko'@'localhost', 'manajer_toko'@'localhost';
DROP ROLE IF EXISTS r_admin, r_operator, r_manajer;

CREATE ROLE r_admin, r_operator, r_manajer;
CREATE USER 'admin_toko'@'localhost'    IDENTIFIED BY 'Admin#2026';
CREATE USER 'operator_toko'@'localhost' IDENTIFIED BY 'Operator#2026';
CREATE USER 'manajer_toko'@'localhost'  IDENTIFIED BY 'Manajer#2026';

-- Admin
-- 1
GRANT SELECT, INSERT, UPDATE, DELETE ON tubes_cek.* TO r_admin;

-- Operator
-- 2
GRANT SELECT ON tubes_cek.produk TO r_operator;
-- 3 (tingkat kolom)
GRANT UPDATE (stok) ON tubes_cek.produk TO r_operator;
-- 4
GRANT SELECT, INSERT ON tubes_cek.pesanan TO r_operator;
-- 5 (tingkat kolom)
GRANT UPDATE (status) ON tubes_cek.pesanan TO r_operator;
-- 6 (tingkat kolom: no_hp, email, tgl_lahir tidak bisa dibaca)
GRANT SELECT (id_pelanggan, nama, kota) ON tubes_cek.pelanggan TO r_operator;
-- 7
GRANT INSERT ON tubes_cek.audit_log TO r_operator;

-- Manajer
-- 8 (WITH GRANT OPTION)
GRANT SELECT ON tubes_cek.v_laporan_bulanan TO r_manajer WITH GRANT OPTION;
-- 9
GRANT SELECT ON tubes_cek.v_pelanggan_publik TO r_manajer;
-- 10
GRANT SELECT ON tubes_cek.produk TO r_manajer;
-- 11 (tingkat kolom)
GRANT SELECT (id_pesanan, tgl_pesan, status) ON tubes_cek.pesanan TO r_manajer;

-- Role diberikan ke user
GRANT r_admin TO 'admin_toko'@'localhost';
GRANT r_operator TO 'operator_toko'@'localhost';
GRANT r_manajer TO 'manajer_toko'@'localhost';
SET DEFAULT ROLE ALL TO 'admin_toko'@'localhost', 'operator_toko'@'localhost', 'manajer_toko'@'localhost';

SHOW GRANTS FOR 'operator_toko'@'localhost' USING r_operator;
