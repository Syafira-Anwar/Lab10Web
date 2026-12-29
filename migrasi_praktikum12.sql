-- Hanya jika tabel users dari Praktikum 10 (tanpa password) sudah ada.
-- Jalankan SEBELUM database.sql. Lewati kolom yang sudah ada.
USE latihan_oop;
ALTER TABLE users ADD password VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE users ADD role VARCHAR(10) NOT NULL DEFAULT 'user';
