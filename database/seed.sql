-- Tahap 2: generator data (MySQL 8, recursive CTE)
SET SESSION cte_max_recursion_depth = 1000000;
SET @mulai = NOW();

-- 10.000 pelanggan
INSERT INTO tubes_cek.pelanggan (id_pelanggan, nama, kota, tgl_lahir, email)
WITH RECURSIVE s(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM s WHERE n < 10000)
SELECT n,
  CONCAT(ELT(1+FLOOR(RAND()*16),'Andi','Budi','Citra','Dewi','Eka','Fajar','Gita','Hadi','Indah','Joko','Kartika','Lina','Made','Nanda','Putri','Rizky'),' ',
         ELT(1+FLOOR(RAND()*12),'Saputra','Wijaya','Lestari','Pratama','Utami','Santoso','Maharani','Hidayat','Nugroho','Permata','Ramadhan','Kusuma')),
  ELT(1+FLOOR(POW(RAND(),2)*8),'Surabaya','Jakarta','Bandung','Sidoarjo','Gresik','Malang','Semarang','Yogyakarta'),
  DATE_ADD('1975-01-01', INTERVAL FLOOR(RAND()*11000) DAY),
  CONCAT('user', n, '@example.com')
FROM s;

-- 10.000 produk
INSERT INTO tubes_cek.produk (id_produk, nama_produk, kategori, harga, stok)
WITH RECURSIVE s(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM s WHERE n < 10000)
SELECT n, CONCAT('Produk ', n),
  ELT(1+FLOOR(POW(RAND(),2)*6),'Fashion','Elektronik','Makanan','Kecantikan','Rumah Tangga','Olahraga'),
  1000 * (5 + FLOOR(POW(RAND(),3)*2000)),
  FLOOR(RAND()*500)
FROM s;

-- 1.000.000 pesanan (sebagian produk dan pelanggan lebih sering muncul)
INSERT INTO tubes_cek.pesanan (id_pesanan, id_pelanggan, id_produk, tgl_pesan, jumlah, status)
WITH RECURSIVE s(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM s WHERE n < 1000000)
SELECT n,
  1 + FLOOR(POW(RAND(),2)*10000),
  1 + FLOOR(POW(RAND(),2)*10000),
  DATE_SUB('2026-12-01', INTERVAL FLOOR(POW(RAND(),1.5)*1095) DAY),
  1 + FLOOR(POW(RAND(),3)*10),
  ELT(1+FLOOR(RAND()*20),'selesai','selesai','selesai','selesai','selesai','selesai','selesai','selesai','selesai','selesai','selesai','selesai','selesai','selesai','dikirim','dikirim','diproses','diproses','menunggu','batal')
FROM s;

-- akun: 1 admin, 2 operator, 5.000 pelanggan (password dummy: password123)
INSERT INTO tubes_cek.users (username, password_hash, role) VALUES
 ('admin','$2y$10$M4JFmwYYliTkY1Fn3Qaz5OwiZOTd0E0oBo.dHRqc7.BiP83gX0zQ2','admin'), ('operator1','$2y$10$M4JFmwYYliTkY1Fn3Qaz5OwiZOTd0E0oBo.dHRqc7.BiP83gX0zQ2','operator'), ('operator2','$2y$10$M4JFmwYYliTkY1Fn3Qaz5OwiZOTd0E0oBo.dHRqc7.BiP83gX0zQ2','operator');
INSERT INTO tubes_cek.users (username, password_hash, role, id_pelanggan)
SELECT email, '$2y$10$M4JFmwYYliTkY1Fn3Qaz5OwiZOTd0E0oBo.dHRqc7.BiP83gX0zQ2', 'pelanggan', id_pelanggan FROM tubes_cek.pelanggan WHERE id_pelanggan <= 5000;

-- 5.000 baris log awal
INSERT INTO tubes_cek.audit_log (nama_tabel, aksi, id_data, pelaku, waktu, keterangan)
SELECT 'pesanan', 'INSERT', id_pesanan, 'seeder', tgl_pesan, 'data awal'
FROM tubes_cek.pesanan WHERE id_pesanan <= 5000;

SELECT TIMESTAMPDIFF(SECOND, @mulai, NOW()) AS waktu_proses_detik;
