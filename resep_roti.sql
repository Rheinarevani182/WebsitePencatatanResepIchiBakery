CREATE DATABASE resep_roti;
USE resep_roti;

CREATE TABLE recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_roti VARCHAR(255),
    bahan TEXT,
    langkah TEXT,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
