-- Perbaikan indeks (bagian 5.9 laporan)
CREATE INDEX idx_laporan ON pesanan (status, tgl_pesan, id_produk, jumlah);
