CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL DEFAULT '',
  role VARCHAR(10) NOT NULL DEFAULT 'user'
);
CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS data_barang (
  id_barang INT AUTO_INCREMENT PRIMARY KEY,
  kategori VARCHAR(30) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  harga_beli INT NOT NULL,
  harga_jual INT NOT NULL,
  stok INT NOT NULL
);
INSERT INTO data_barang (kategori, nama, harga_beli, harga_jual, stok) VALUES
('Hand Phone', 'HP Contoh', 2000000, 2400000, 5),
('Komputer', 'Laptop Contoh', 6000000, 7000000, 3);
