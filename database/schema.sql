-- Tugas Besar Sistem Basis Data: toko online (MySQL 8, InnoDB)

CREATE TABLE pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama         VARCHAR(100) NOT NULL,
  kota         VARCHAR(50)  NOT NULL,
  tgl_lahir    DATE         NOT NULL,
  email        VARCHAR(100) NOT NULL UNIQUE,
  no_hp        VARBINARY(255) NULL   -- disimpan terenkripsi (Tahap 6)
) ENGINE=InnoDB;

CREATE TABLE produk (
  id_produk   INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100) NOT NULL,
  kategori    VARCHAR(50)  NOT NULL,
  harga       INT NOT NULL,
  stok        INT NOT NULL DEFAULT 0,
  CONSTRAINT chk_harga CHECK (harga > 0),
  CONSTRAINT chk_stok  CHECK (stok >= 0),
  INDEX idx_kategori (kategori)
) ENGINE=InnoDB;

CREATE TABLE pesanan (
  id_pesanan   INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT NOT NULL,
  id_produk    INT NOT NULL,
  tgl_pesan    DATE NOT NULL,
  jumlah       INT  NOT NULL,
  status       VARCHAR(20) NOT NULL,
  CONSTRAINT chk_jumlah CHECK (jumlah > 0),
  CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (id_pelanggan)
    REFERENCES pelanggan (id_pelanggan),
  CONSTRAINT fk_pesanan_produk FOREIGN KEY (id_produk)
    REFERENCES produk (id_produk),
  INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE users (
  id_user       INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','operator','pelanggan') NOT NULL,
  id_pelanggan  INT NULL UNIQUE,   -- kosong untuk admin dan operator
  CONSTRAINT fk_users_pelanggan FOREIGN KEY (id_pelanggan)
    REFERENCES pelanggan (id_pelanggan)
) ENGINE=InnoDB;

CREATE TABLE audit_log (
  id_log     BIGINT AUTO_INCREMENT PRIMARY KEY,
  nama_tabel VARCHAR(50) NOT NULL,
  aksi       ENUM('INSERT','UPDATE','DELETE') NOT NULL,
  id_data    INT NOT NULL,
  pelaku     VARCHAR(100) NOT NULL,
  waktu      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  keterangan VARCHAR(255) NULL
) ENGINE=InnoDB;
