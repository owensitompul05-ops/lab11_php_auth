CREATE DATABASE IF NOT EXISTS latihan1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan1;

-- Tabel data_barang (dari Praktikum 8 & 9)
CREATE TABLE IF NOT EXISTS data_barang (
    id_barang INT(10) AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(30) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    gambar VARCHAR(100) DEFAULT '',
    harga_beli DECIMAL(12,0) NOT NULL DEFAULT 0,
    harga_jual DECIMAL(12,0) NOT NULL DEFAULT 0,
    stok INT(4) NOT NULL DEFAULT 0
);

INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok)
SELECT * FROM (
    SELECT 'Elektronik' AS kategori, 'HP Samsung Android' AS nama, 'hp_samsung.jpg' AS gambar, 2000000 AS harga_beli, 2400000 AS harga_jual, 5 AS stok
    UNION ALL
    SELECT 'Elektronik', 'HP Xiaomi Android', 'hp_xiaomi.jpg', 1000000, 1400000, 5
    UNION ALL
    SELECT 'Elektronik', 'HP OPPO Android', 'hp_oppo.jpg', 1800000, 2300000, 5
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM data_barang LIMIT 1);

-- Tabel users (Praktikum 10 & diperluas di Praktikum 11 untuk Autentikasi & Role)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jika tabel users sudah ada dari Praktikum 10 tanpa password_hash/role:
-- ALTER TABLE users
--     ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--     ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
