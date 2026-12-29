-- Database: db_umkm_2511102441255  (Katalog & Pemesanan UMKM)
CREATE DATABASE IF NOT EXISTS db_umkm_2511102441255 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_umkm_2511102441255;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  nama_produk VARCHAR(150) NOT NULL,
  deskripsi TEXT,
  harga DECIMAL(12,2) NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  foto VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
) ENGINE=InnoDB;

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produk_id INT NOT NULL,
  user_id INT NULL,
  nama_pemesan VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  jumlah INT NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  status ENUM('Baru','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (produk_id) REFERENCES produk(id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Akun demo admin: username "admin", password "admin123"
INSERT INTO users (nama, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$.F83vR6dQtirUcJ.ldPI..IRgSNK5kh6okOtu3EqRU/ftLS2DvbLG', 'admin');

INSERT INTO kategori (nama_kategori) VALUES
('Makanan Ringan'), ('Minuman'), ('Kerajinan'), ('Fesyen');

INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, stok, foto) VALUES
(1, 'Keripik Pisang Madu', 'Keripik pisang kepok renyah dengan balutan madu. Kemasan 200 gram, tanpa pengawet.', 18000, 50, 'keripik-pisang-madu.jpg'),
(1, 'Amplang Ikan Tenggiri', 'Amplang khas Kalimantan dari ikan tenggiri pilihan. Kemasan 250 gram.', 25000, 40, 'amplang-tenggiri.jpg'),
(2, 'Kopi Robusta Sangrai', 'Biji kopi robusta sangrai medium dari petani lokal. Kemasan 250 gram.', 45000, 30, 'kopi-robusta.jpg'),
(2, 'Teh Rosella Kering', 'Bunga rosella kering untuk diseduh. Kemasan 100 gram.', 20000, 0, 'teh-rosella.jpg'),
(3, 'Tas Anyaman Rotan', 'Tas anyaman rotan buatan tangan, ukuran sedang, tahan lama.', 150000, 8, 'tas-rotan.jpg'),
(4, 'Kain Batik Cap 2 Meter', 'Kain batik cap motif tradisional, bahan katun primisima.', 120000, 15, 'kain-batik.jpg');
