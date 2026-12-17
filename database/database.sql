-- Database: db_sawit
-- Sistem Informasi Manajemen Perkebunan Sawit

CREATE DATABASE IF NOT EXISTS db_sawit
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE db_sawit;

-- 1. Tabel Users (Autentikasi Petugas / Admin Kebun)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Master Komoditas & Hasil Panen Sawit
CREATE TABLE IF NOT EXISTS komoditas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_komoditas VARCHAR(20) NOT NULL UNIQUE,
    nama_komoditas VARCHAR(100) NOT NULL,
    blok_asal VARCHAR(50) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    harga_satuan INT NOT NULL,
    stok INT NOT NULL
);

-- 3. Tabel Transaksi Penjualan / Distribusi Hasil Sawit
CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(30) NOT NULL UNIQUE,
    tanggal DATE NOT NULL,
    nama_mitra VARCHAR(100) NOT NULL,
    user_id INT NOT NULL,
    total INT NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 4. Tabel Detail Transaksi (Multi-item per Transaksi)
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    komoditas_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (komoditas_id) REFERENCES komoditas(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Data Awal User (Password default untuk kedua akun: password)
INSERT INTO users (username, password, nama_lengkap, jabatan) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso', 'Administrator Kebun'),
('mandor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Slamet Riyadi', 'Mandor Panen & Timbang');

-- Data Awal Master Komoditas Sawit
INSERT INTO komoditas (kode_komoditas, nama_komoditas, blok_asal, satuan, harga_satuan, stok) VALUES
('KMD-001', 'Tandan Buah Segar (TBS) Super', 'Blok A1 - Afdeling I', 'Kg', 2850, 15000),
('KMD-002', 'Tandan Buah Segar (TBS) Reguler', 'Blok A2 - Afdeling I', 'Kg', 2600, 12500),
('KMD-003', 'Brondolan Sawit Segar', 'Blok B1 - Afdeling II', 'Kg', 3100, 4200),
('KMD-004', 'Minyak Sawit Mentah (CPO)', 'Pabrik Mini 1', 'Kg', 13500, 8000),
('KMD-005', 'Inti Sawit (Palm Kernel)', 'Pabrik Mini 1', 'Kg', 6400, 5500);

-- Data Awal Contoh Transaksi
INSERT INTO transaksi (no_transaksi, tanggal, nama_mitra, user_id, total, keterangan) VALUES
('TRX-20260101-001', '2026-01-01', 'PT Agro Nusantara Mill', 1, 9325000, 'Pengiriman armada truk 1'),
('TRX-20260102-002', '2026-01-02', 'CV Sawit Makmur Jaya', 2, 16600000, 'Pengiriman hasil panen pagi');

-- Data Awal Detail Transaksi (1 Transaksi memiliki lebih dari 1 item)
INSERT INTO detail_transaksi (transaksi_id, komoditas_id, jumlah, harga_satuan, subtotal) VALUES
(1, 1, 2000, 2850, 5700000),
(1, 3, 1169, 3100, 3625000),
(2, 4, 1000, 13500, 13500000),
(2, 3, 1000, 3100, 3100000);
