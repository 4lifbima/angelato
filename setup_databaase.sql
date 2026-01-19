-- =============================================
-- DATABASE SCHEMA UNTUK SISTEM E-BISNIS ANGELATO
-- =============================================

-- Buat Database
CREATE DATABASE IF NOT EXISTS angelato_db;
USE angelato_db;

-- =============================================
-- 1. TABEL USERS
-- =============================================
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir') NOT NULL DEFAULT 'kasir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 2. TABEL MENU
-- =============================================
CREATE TABLE menu (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(255) NOT NULL,
    kategori ENUM('Makanan', 'Minuman') NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    stok INT DEFAULT 0,
    foto_url VARCHAR(255),
    status ENUM('Tersedia', 'Habis') NOT NULL DEFAULT 'Tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 3. TABEL KERANJANG
-- =============================================
CREATE TABLE keranjang (
    id_keranjang INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    id_user INT NULL,
    id_menu INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_menu) REFERENCES menu(id_menu) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 4. TABEL PESANAN
-- =============================================
CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NULL,
    nama_pelanggan VARCHAR(255) NOT NULL,
    nomor_telepon VARCHAR(20) NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    ppn DECIMAL(10,2) NOT NULL,
    total_bayar DECIMAL(10,2) NOT NULL,
    jenis_pemesanan ENUM('Dine-in', 'Take Away', 'Catering') NOT NULL,
    nomor_meja VARCHAR(10) NULL,
    status ENUM('Diproses', 'Selesai', 'Dibatalkan') NOT NULL DEFAULT 'Diproses',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 5. TABEL DETAIL_PESANAN
-- =============================================
CREATE TABLE detail_pesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_menu INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES menu(id_menu) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 6. TABEL PEMBAYARAN
-- =============================================
CREATE TABLE pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    metode ENUM('Cash', 'Transfer Bank', 'QRIS', 'E-Wallet') NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- 7. TABEL ULASAN
-- =============================================
CREATE TABLE ulasan (
    id_ulasan INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    komentar TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- DATA DUMMY
-- =============================================

-- Insert Users (Password: admin123 dan kasir123 - sudah di-hash dengan password_hash)
INSERT INTO users (nama, email, password, role) VALUES
('Admin Angelato', 'admin@angelato.com', '$2y$10$/63UaDL4gG.TplFjQ6FlqeI8l45ILxQIZEzFZgvyyzNT3Syy1eCBK', 'admin'),
('Kasir 1', 'kasir1@angelato.com', '$2y$10$/63UaDL4gG.TplFjQ6FlqeI8l45ILxQIZEzFZgvyyzNT3Syy1eCBK', 'kasir'),
('Kasir 2', 'kasir2@angelato.com', '$2y$10$/63UaDL4gG.TplFjQ6FlqeI8l45ILxQIZEzFZgvyyzNT3Syy1eCBK', 'kasir');

-- Insert Menu Makanan
INSERT INTO menu (nama_menu, kategori, harga, stok, foto_url, status) VALUES
('Nasi Goreng Special', 'Makanan', 25000.00, 50, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', 'Tersedia'),
('Mie Goreng Seafood', 'Makanan', 28000.00, 45, 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', 'Tersedia'),
('Ayam Geprek', 'Makanan', 22000.00, 60, 'https://images.unsplash.com/photo-1633964913295-ceb43826e36b?w=400', 'Tersedia'),
('Soto Ayam', 'Makanan', 20000.00, 40, 'https://images.unsplash.com/photo-1588137378633-dea1336ce1e2?w=400', 'Tersedia'),
('Rendang Daging', 'Makanan', 35000.00, 30, 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400', 'Tersedia'),
('Sate Ayam', 'Makanan', 30000.00, 50, 'https://images.unsplash.com/photo-1529563021893-cc83c992d75d?w=400', 'Tersedia'),
('Gado-Gado', 'Makanan', 18000.00, 35, 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400', 'Tersedia'),
('Bakso Spesial', 'Makanan', 23000.00, 55, 'https://images.unsplash.com/photo-1618874452330-b0e5cebf5c59?w=400', 'Tersedia'),
('Capcay', 'Makanan', 26000.00, 40, 'https://images.unsplash.com/photo-1569058242253-92a9c755a0ec?w=400', 'Tersedia'),
('Nasi Uduk', 'Makanan', 15000.00, 70, 'https://images.unsplash.com/photo-1596040033229-a0b2f8b36e0f?w=400', 'Tersedia');

-- Insert Menu Minuman
INSERT INTO menu (nama_menu, kategori, harga, stok, foto_url, status) VALUES
('Es Teh Manis', 'Minuman', 5000.00, 100, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', 'Tersedia'),
('Es Jeruk', 'Minuman', 8000.00, 80, 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=400', 'Tersedia'),
('Jus Alpukat', 'Minuman', 15000.00, 50, 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?w=400', 'Tersedia'),
('Cappuccino', 'Minuman', 18000.00, 60, 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400', 'Tersedia'),
('Es Kelapa Muda', 'Minuman', 12000.00, 40, 'https://images.unsplash.com/photo-1585932069806-009fde6dd1f5?w=400', 'Tersedia'),
('Thai Tea', 'Minuman', 12000.00, 70, 'https://images.unsplash.com/photo-1560750573-f0dbb8e8b7e3?w=400', 'Tersedia'),
('Lemon Tea', 'Minuman', 10000.00, 65, 'https://images.unsplash.com/photo-1578849278619-e73505e9610f?w=400', 'Tersedia'),
('Milkshake Coklat', 'Minuman', 20000.00, 45, 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400', 'Tersedia'),
('Kopi Hitam', 'Minuman', 10000.00, 80, 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', 'Tersedia'),
('Air Mineral', 'Minuman', 3000.00, 150, 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400', 'Tersedia');

-- Insert Sample Pesanan
INSERT INTO pesanan (id_user, nama_pelanggan, nomor_telepon, total_harga, ppn, total_bayar, jenis_pemesanan, nomor_meja, status, created_at) VALUES
(2, 'Budi Santoso', '081234567890', 45000.00, 4500.00, 49500.00, 'Dine-in', '5', 'Selesai', '2025-11-22 10:30:00'),
(2, 'Siti Nurhaliza', '081234567891', 63000.00, 6300.00, 69300.00, 'Take Away', NULL, 'Selesai', '2025-11-22 11:45:00'),
(2, 'Ahmad Ridwan', '081234567892', 38000.00, 3800.00, 41800.00, 'Dine-in', '3', 'Diproses', '2025-11-22 12:15:00'),
(3, 'Dewi Lestari', '081234567893', 55000.00, 5500.00, 60500.00, 'Catering', NULL, 'Diproses', '2025-11-22 13:00:00');

-- Insert Detail Pesanan untuk pesanan pertama (Budi Santoso)
INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan) VALUES
(1, 1, 1, 25000.00),  -- Nasi Goreng Special
(1, 3, 1, 20000.00);  -- Soto Ayam

-- Insert Detail Pesanan untuk pesanan kedua (Siti Nurhaliza)
INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan) VALUES
(2, 5, 1, 35000.00),  -- Rendang Daging
(2, 13, 2, 15000.00); -- Jus Alpukat (2x)

-- Insert Detail Pesanan untuk pesanan ketiga (Ahmad Ridwan)
INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan) VALUES
(3, 8, 1, 23000.00),  -- Bakso Spesial
(3, 12, 1, 15000.00); -- Es Jeruk

-- Insert Detail Pesanan untuk pesanan keempat (Dewi Lestari)
INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan) VALUES
(4, 6, 2, 30000.00);  -- Sate Ayam (2x)

-- Insert Pembayaran
INSERT INTO pembayaran (id_pesanan, metode, jumlah, tanggal) VALUES
(1, 'Cash', 49500.00, '2025-11-22'),
(2, 'QRIS', 69300.00, '2025-11-22'),
(3, 'Transfer Bank', 41800.00, '2025-11-22'),
(4, 'E-Wallet', 60500.00, '2025-11-22');

-- Insert Ulasan
INSERT INTO ulasan (id_pesanan, rating, komentar) VALUES
(1, 5, 'Makanan sangat enak! Pelayanan cepat dan ramah. Pasti akan kembali lagi!'),
(2, 4, 'Rendangnya mantap, tapi porsinya bisa lebih banyak. Overall bagus!');

-- =============================================
-- TRIGGER: Update Stok Otomatis
-- =============================================

-- Trigger untuk mengurangi stok saat pesanan dibuat
DELIMITER //
CREATE TRIGGER kurangi_stok_after_detail_insert
AFTER INSERT ON detail_pesanan
FOR EACH ROW
BEGIN
    UPDATE menu 
    SET stok = stok - NEW.jumlah,
        status = CASE 
            WHEN (stok - NEW.jumlah) <= 0 THEN 'Habis'
            ELSE 'Tersedia'
        END
    WHERE id_menu = NEW.id_menu;
END//
DELIMITER ;

-- Trigger untuk mengembalikan stok saat pesanan dibatalkan
DELIMITER //
CREATE TRIGGER kembalikan_stok_after_pesanan_update
AFTER UPDATE ON pesanan
FOR EACH ROW
BEGIN
    IF NEW.status = 'Dibatalkan' AND OLD.status != 'Dibatalkan' THEN
        UPDATE menu m
        INNER JOIN detail_pesanan dp ON m.id_menu = dp.id_menu
        SET m.stok = m.stok + dp.jumlah,
            m.status = 'Tersedia'
        WHERE dp.id_pesanan = NEW.id_pesanan;
    END IF;
END//
DELIMITER ;

-- =============================================
-- VIEW UNTUK LAPORAN
-- =============================================

-- View untuk statistik harian
CREATE VIEW statistik_harian AS
SELECT 
    DATE(p.created_at) as tanggal,
    COUNT(p.id_pesanan) as total_pesanan,
    SUM(p.total_bayar) as total_pendapatan,
    COUNT(CASE WHEN p.status = 'Selesai' THEN 1 END) as pesanan_selesai,
    COUNT(CASE WHEN p.status = 'Diproses' THEN 1 END) as pesanan_diproses
FROM pesanan p
GROUP BY DATE(p.created_at);

-- View untuk menu populer
CREATE VIEW menu_populer AS
SELECT 
    m.id_menu,
    m.nama_menu,
    m.kategori,
    m.harga,
    COUNT(dp.id_detail) as total_terjual,
    SUM(dp.jumlah) as jumlah_terjual
FROM menu m
LEFT JOIN detail_pesanan dp ON m.id_menu = dp.id_menu
GROUP BY m.id_menu
ORDER BY total_terjual DESC;
