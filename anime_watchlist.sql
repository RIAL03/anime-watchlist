CREATE DATABASE IF NOT EXISTS anime_watchlist_db;

USE anime_watchlist_db;

-- Tabel baru untuk menyimpan data pengguna
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Password akan di-hash
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- tabel anime
CREATE TABLE IF NOT EXISTS anime (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    genre VARCHAR(100),
    rating DECIMAL(3,1) CHECK (rating >= 0 AND rating <= 10),
    status ENUM('Watching', 'Completed', 'On-Hold', 'Dropped', 'Plan to Watch') NOT NULL,
    review TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE -- Menghubungkan ke tabel users
);