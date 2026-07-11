CREATE DATABASE klinik_db;
USE klinik_db;

-- Tabel 1: Users (auth)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','dokter','pasien') DEFAULT 'pasien'
);

-- Tabel 2: Dokter (data dokter)
CREATE TABLE dokter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_dokter VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    jadwal_praktek TEXT NOT NULL,
    status ENUM('aktif','tidak_aktif') DEFAULT 'aktif'
);

-- Tabel 3: Pendaftaran (pendaftaran pasien)
CREATE TABLE pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dokter_id INT NOT NULL,
    nama_pasien VARCHAR(100) NOT NULL,
    keluhan TEXT NOT NULL,
    tanggal_daftar DATE NOT NULL,
    nomor_antrian INT NOT NULL,
    status ENUM('menunggu','diperiksa','selesai') DEFAULT 'menunggu',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (dokter_id) REFERENCES dokter(id)
);