CREATE DATABASE IF NOT EXISTS latihan1;
USE latihan1;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kategori VARCHAR(30),
    nama VARCHAR(30),
    gambar VARCHAR(100),
    harga_beli DECIMAL(10,0),
    harga_jual DECIMAL(10,0),
    stok INT(4)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Jika tabel users sudah ada dari Praktikum 10 tanpa password_hash & role, jalankan perintah ini:
-- ALTER TABLE users
-- ADD COLUMN password_hash VARCHAR(255) NOT NULL,
-- ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Untuk mengubah akun uji menjadi admin setelah registrasi:
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
