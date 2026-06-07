-- ==========================================
-- DATABASE SETUP SCRIPT
-- Nama Database: db_login_sha256
-- Tabel: users
-- ==========================================

-- 1. Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS db_login_sha256;

-- Menggunakan database yang baru dibuat
USE db_login_sha256;

-- 2. Membuat tabel users
-- Field:
--   - id: Identifier unik (Auto Increment)
--   - username: Nama pengguna unik (maksimal 50 karakter)
--   - salt: Nilai acak yang digenerate per user untuk memperkuat hash (32 karakter hex dari 16 bytes)
--   - password_hash: Hasil hashing SHA-256 (64 karakter hex)
--   - created_at: Waktu pembuatan user
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    salt VARCHAR(32) NOT NULL,
    password_hash VARCHAR(64) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
