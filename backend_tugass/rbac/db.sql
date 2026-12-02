-- Jalankan di phpMyAdmin / mysql CLI
CREATE DATABASE IF NOT EXISTS praktikum_session CHARACTER SET utf8mb4;
USE praktikum_session;

CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,            -- hasil password_hash()
    role        ENUM('admin','editor','viewer') NOT NULL DEFAULT 'viewer',
    login_count INT NOT NULL DEFAULT 0            -- tantangan counter login versi database
);
-- Isi data user dengan membuka setup.php satu kali (password di-hash oleh PHP).
