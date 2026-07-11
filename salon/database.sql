CREATE DATABASE salon_db;
USE salon_db;

-- Tabel 1: Users (auth)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','pelanggan') DEFAULT 'pelanggan'
);

-- Tabel 2: Layanan (jenis perawatan salon)
CREATE TABLE layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga INT NOT NULL,
    durasi INT NOT NULL COMMENT 'dalam menit',
    status ENUM('tersedia','tidak_tersedia') DEFAULT 'tersedia'
);

-- Tabel 3: Pemesanan (booking perawatan)
CREATE TABLE pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    layanan_id INT NOT NULL,
    tanggal_booking DATE NOT NULL,
    jam_booking TIME NOT NULL,
    total_harga INT NOT NULL,
    catatan TEXT,
    status ENUM('dipesan','dikonfirmasi','selesai','dibatalkan') DEFAULT 'dipesan',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (layanan_id) REFERENCES layanan(id)
);