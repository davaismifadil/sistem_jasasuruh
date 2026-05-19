-- ============================================
-- DATABASE: SISTEM INFORMASI JASA SURUH
-- Import file ini ke phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS jasa_suruh;
USE jasa_suruh;

-- Tabel Master Pelanggan
CREATE TABLE IF NOT EXISTS pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL DEFAULT 'Laki-laki',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Master Layanan
CREATE TABLE IF NOT EXISTS layanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga DECIMAL(10,0) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Transaksi Pesanan
CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelanggan_id INT NOT NULL,
    layanan_id INT NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    tanggal DATE NOT NULL,
    alamat_tujuan TEXT,
    status ENUM('Menunggu','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
    catatan TEXT,
    total DECIMAL(10,0) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE CASCADE,
    FOREIGN KEY (layanan_id) REFERENCES layanan(id) ON DELETE CASCADE
);

-- Data contoh Pelanggan
INSERT INTO pelanggan (nama, hp, alamat, jenis_kelamin) VALUES
('Budi Santoso', '081234567890', 'Jl. Melati No. 5, Bandar Lampung', 'Laki-laki'),
('Siti Rahayu', '082345678901', 'Jl. Mawar No. 12, Bandar Lampung', 'Perempuan');

-- Data contoh Layanan
INSERT INTO layanan (nama, kategori, harga, deskripsi) VALUES
('Belanja Kebutuhan Dapur', 'Belanja', 25000, 'Belanja kebutuhan dapur ke pasar terdekat'),
('Antar Dokumen', 'Antar Barang', 20000, 'Mengantarkan dokumen ke alamat tujuan');
