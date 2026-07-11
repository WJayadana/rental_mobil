CREATE DATABASE rental_mobil;
USE rental_mobil;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','pelanggan') DEFAULT 'pelanggan'
);

CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    merk VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    tahun YEAR NOT NULL,
    plat_nomor VARCHAR(20) NOT NULL UNIQUE,
    harga_sewa INT NOT NULL,
    status ENUM('tersedia','disewa') DEFAULT 'tersedia'
);

CREATE TABLE rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    tanggal_sewa DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    total_harga INT NOT NULL,
    status ENUM('dipesan','selesai') DEFAULT 'dipesan',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (car_id) REFERENCES cars(id)
);