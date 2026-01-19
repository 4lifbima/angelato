-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2025 at 09:47 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `angelato_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `id_menu` int NOT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_menu`, `jumlah`, `harga_satuan`) VALUES
(1, 1, 1, 1, '25000.00'),
(2, 1, 3, 1, '20000.00'),
(3, 2, 5, 1, '35000.00'),
(4, 2, 13, 2, '15000.00'),
(5, 3, 8, 1, '23000.00'),
(6, 3, 12, 1, '15000.00'),
(7, 4, 6, 2, '30000.00'),
(8, 5, 3, 1, '22000.00'),
(9, 6, 13, 1, '15000.00');

--
-- Triggers `detail_pesanan`
--
DELIMITER $$
CREATE TRIGGER `kurangi_stok_after_detail_insert` AFTER INSERT ON `detail_pesanan` FOR EACH ROW BEGIN
    UPDATE menu 
    SET stok = stok - NEW.jumlah,
        status = CASE 
            WHEN (stok - NEW.jumlah) <= 0 THEN 'Habis'
            ELSE 'Tersedia'
        END
    WHERE id_menu = NEW.id_menu;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `id_user` int DEFAULT NULL,
  `id_menu` int NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id_menu` int NOT NULL,
  `nama_menu` varchar(255) NOT NULL,
  `kategori` enum('Makanan','Minuman') NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `harga_pokok` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stok` int DEFAULT '0',
  `foto_url` varchar(255) DEFAULT NULL,
  `status` enum('Tersedia','Habis') NOT NULL DEFAULT 'Tersedia',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id_menu`, `nama_menu`, `kategori`, `harga`, `harga_pokok`, `stok`, `foto_url`, `status`, `created_at`) VALUES
(1, 'Nasi Goreng Special', 'Makanan', '25000.00', '0.00', 50, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(2, 'Mie Goreng Seafood', 'Makanan', '28000.00', '0.00', 45, 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(3, 'Ayam Geprek', 'Makanan', '22000.00', '0.00', 59, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSjtFOLUXQSCw1xr32vjt5AK8AOrniu9wdfUw&amp;s', 'Tersedia', '2025-11-21 21:22:06'),
(4, 'Soto Ayam', 'Makanan', '20000.00', '0.00', 40, 'https://images.unsplash.com/photo-1588137378633-dea1336ce1e2?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(5, 'Rendang Daging', 'Makanan', '35000.00', '0.00', 30, 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(6, 'Sate Ayam', 'Makanan', '30000.00', '0.00', 50, 'https://images.unsplash.com/photo-1529563021893-cc83c992d75d?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(7, 'Gado-Gado', 'Makanan', '18000.00', '0.00', 35, 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(8, 'Bakso Spesial', 'Makanan', '23000.00', '0.00', 55, 'https://images.unsplash.com/photo-1618874452330-b0e5cebf5c59?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(9, 'Capcay', 'Makanan', '26000.00', '0.00', 40, 'https://images.unsplash.com/photo-1569058242253-92a9c755a0ec?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(10, 'Nasi Uduk', 'Makanan', '15000.00', '0.00', 70, 'https://images.unsplash.com/photo-1596040033229-a0b2f8b36e0f?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(11, 'Es Teh Manis', 'Minuman', '5000.00', '0.00', 100, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(12, 'Es Jeruk', 'Minuman', '8000.00', '0.00', 80, 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(13, 'Jus Alpukat', 'Minuman', '15000.00', '0.00', 49, 'https://images.unsplash.com/photo-1623065422902-30a2d299bbe4?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(14, 'Cappuccino', 'Minuman', '18000.00', '0.00', 60, 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(15, 'Es Kelapa Muda', 'Minuman', '12000.00', '0.00', 40, 'https://images.unsplash.com/photo-1585932069806-009fde6dd1f5?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(16, 'Thai Tea', 'Minuman', '12000.00', '0.00', 70, 'https://images.unsplash.com/photo-1560750573-f0dbb8e8b7e3?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(17, 'Lemon Tea', 'Minuman', '10000.00', '0.00', 65, 'https://images.unsplash.com/photo-1578849278619-e73505e9610f?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(18, 'Milkshake Coklat', 'Minuman', '20000.00', '0.00', 45, 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(19, 'Kopi Hitam', 'Minuman', '10000.00', '0.00', 80, 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400', 'Tersedia', '2025-11-21 21:22:06'),
(20, 'Air Mineral', 'Minuman', '3000.00', '0.00', 150, 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400', 'Tersedia', '2025-11-21 21:22:06');

-- --------------------------------------------------------

--
-- Stand-in structure for view `menu_populer`
-- (See below for the actual view)
--
CREATE TABLE `menu_populer` (
`id_menu` int
,`nama_menu` varchar(255)
,`kategori` enum('Makanan','Minuman')
,`harga` decimal(10,2)
,`total_terjual` bigint
,`jumlah_terjual` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan_loyal`
--

CREATE TABLE `pelanggan_loyal` (
  `id_pelanggan` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `total_pembelian` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `metode` enum('Cash','Transfer Bank','QRIS','E-Wallet') NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `metode`, `jumlah`, `tanggal`, `created_at`) VALUES
(1, 1, 'Cash', '49500.00', '2025-11-22', '2025-11-21 21:22:06'),
(2, 2, 'QRIS', '69300.00', '2025-11-22', '2025-11-21 21:22:06'),
(3, 3, 'Transfer Bank', '41800.00', '2025-11-22', '2025-11-21 21:22:06'),
(4, 4, 'E-Wallet', '60500.00', '2025-11-22', '2025-11-21 21:22:06'),
(5, 5, 'Transfer Bank', '24200.00', '2025-11-23', '2025-11-23 16:40:06'),
(6, 6, 'Transfer Bank', '16500.00', '2025-11-24', '2025-11-24 02:55:17');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id_pengaturan` int NOT NULL,
  `kunci` varchar(50) NOT NULL,
  `nilai` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id_pengaturan`, `kunci`, `nilai`, `created_at`) VALUES
(1, 'nama_restoran', 'ANGELATO', '2025-12-04 21:24:23');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `nama_pelanggan` varchar(255) NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `diskon` decimal(10,2) DEFAULT '0.00',
  `ppn` decimal(10,2) NOT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `jenis_pemesanan` enum('Dine-in','Take Away','Catering') NOT NULL,
  `nomor_meja` varchar(10) DEFAULT NULL,
  `status` enum('Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Diproses',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `id_user`, `nama_pelanggan`, `nomor_telepon`, `total_harga`, `diskon`, `ppn`, `total_bayar`, `jenis_pemesanan`, `nomor_meja`, `status`, `created_at`) VALUES
(1, 2, 'Budi Santoso', '081234567890', '45000.00', '0.00', '4500.00', '49500.00', 'Dine-in', '5', 'Selesai', '2025-11-22 02:30:00'),
(2, 2, 'Siti Nurhaliza', '081234567891', '63000.00', '0.00', '6300.00', '69300.00', 'Take Away', NULL, 'Selesai', '2025-11-22 03:45:00'),
(3, 2, 'Ahmad Ridwan', '081234567892', '38000.00', '0.00', '3800.00', '41800.00', 'Dine-in', '3', 'Diproses', '2025-11-22 04:15:00'),
(4, 3, 'Dewi Lestari', '081234567893', '55000.00', '0.00', '5500.00', '60500.00', 'Catering', NULL, 'Diproses', '2025-11-22 05:00:00'),
(5, NULL, 'Adrian', '0898060094', '22000.00', '0.00', '2200.00', '24200.00', 'Dine-in', '2', 'Selesai', '2025-11-23 16:40:06'),
(6, NULL, 'yuni', '082291383797', '15000.00', '0.00', '1500.00', '16500.00', 'Take Away', NULL, 'Diproses', '2025-11-24 02:55:17');

--
-- Triggers `pesanan`
--
DELIMITER $$
CREATE TRIGGER `kembalikan_stok_after_pesanan_update` AFTER UPDATE ON `pesanan` FOR EACH ROW BEGIN
    IF NEW.status = 'Dibatalkan' AND OLD.status != 'Dibatalkan' THEN
        UPDATE menu m
        INNER JOIN detail_pesanan dp ON m.id_menu = dp.id_menu
        SET m.stok = m.stok + dp.jumlah,
            m.status = 'Tersedia'
        WHERE dp.id_pesanan = NEW.id_pesanan;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `statistik_harian`
-- (See below for the actual view)
--
CREATE TABLE `statistik_harian` (
`tanggal` date
,`total_pesanan` bigint
,`total_pendapatan` decimal(32,2)
,`pesanan_selesai` bigint
,`pesanan_diproses` bigint
);

-- --------------------------------------------------------

--
-- Table structure for table `ulasan`
--

CREATE TABLE `ulasan` (
  `id_ulasan` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `rating` tinyint NOT NULL,
  `komentar` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `ulasan`
--

INSERT INTO `ulasan` (`id_ulasan`, `id_pesanan`, `rating`, `komentar`, `created_at`) VALUES
(1, 1, 5, 'Makanan sangat enak! Pelayanan cepat dan ramah. Pasti akan kembali lagi!', '2025-11-21 21:22:06'),
(2, 2, 4, 'Rendangnya mantap, tapi porsinya bisa lebih banyak. Overall bagus!', '2025-11-21 21:22:06'),
(3, 5, 5, 'Makannanya enak ada kerupuk', '2025-11-23 16:44:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir') NOT NULL DEFAULT 'kasir',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Angelato', 'admin@angelato.com', '$2y$10$/63UaDL4gG.TplFjQ6FlqeI8l45ILxQIZEzFZgvyyzNT3Syy1eCBK', 'admin', '2025-11-21 21:22:06'),
(2, 'Kasir 1', 'kasir1@angelato.com', '$2y$10$/63UaDL4gG.TplFjQ6FlqeI8l45ILxQIZEzFZgvyyzNT3Syy1eCBK', 'kasir', '2025-11-21 21:22:06'),
(3, 'Kasir 2', 'kasir2@angelato.com', '$2y$10$/63UaDL4gG.TplFjQ6FlqeI8l45ILxQIZEzFZgvyyzNT3Syy1eCBK', 'kasir', '2025-11-21 21:22:06');

-- --------------------------------------------------------

--
-- Structure for view `menu_populer`
--
DROP TABLE IF EXISTS `menu_populer`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `menu_populer`  AS SELECT `m`.`id_menu` AS `id_menu`, `m`.`nama_menu` AS `nama_menu`, `m`.`kategori` AS `kategori`, `m`.`harga` AS `harga`, count(`dp`.`id_detail`) AS `total_terjual`, sum(`dp`.`jumlah`) AS `jumlah_terjual` FROM (`menu` `m` left join `detail_pesanan` `dp` on((`m`.`id_menu` = `dp`.`id_menu`))) GROUP BY `m`.`id_menu` ORDER BY `total_terjual` AS `DESCdesc` ASC  ;

-- --------------------------------------------------------

--
-- Structure for view `statistik_harian`
--
DROP TABLE IF EXISTS `statistik_harian`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `statistik_harian`  AS SELECT cast(`p`.`created_at` as date) AS `tanggal`, count(`p`.`id_pesanan`) AS `total_pesanan`, sum(`p`.`total_bayar`) AS `total_pendapatan`, count((case when (`p`.`status` = 'Selesai') then 1 end)) AS `pesanan_selesai`, count((case when (`p`.`status` = 'Diproses') then 1 end)) AS `pesanan_diproses` FROM `pesanan` AS `p` GROUP BY cast(`p`.`created_at` as date)  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_menu` (`id_menu`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indexes for table `pelanggan_loyal`
--
ALTER TABLE `pelanggan_loyal`
  ADD PRIMARY KEY (`id_pelanggan`),
  ADD UNIQUE KEY `unique_customer` (`nama`,`nomor_telepon`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id_pengaturan`),
  ADD UNIQUE KEY `kunci` (`kunci`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD PRIMARY KEY (`id_ulasan`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pelanggan_loyal`
--
ALTER TABLE `pelanggan_loyal`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id_pengaturan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `ulasan`
--
ALTER TABLE `ulasan`
  MODIFY `id_ulasan` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE;

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `ulasan`
--
ALTER TABLE `ulasan`
  ADD CONSTRAINT `ulasan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
