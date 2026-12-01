-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 26, 2026 at 03:28 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_inventaris`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id_barang` int NOT NULL,
  `kategori_id` int NOT NULL,
  `kode_alat` varchar(20) NOT NULL,
  `nama_alat` varchar(100) NOT NULL,
  `stok_tersedia` int NOT NULL DEFAULT '0',
  `stok_minimum` int NOT NULL DEFAULT '0',
  `kondisi` enum('Baik','Perlu Perawatan') NOT NULL DEFAULT 'Baik'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id_barang`, `kategori_id`, `kode_alat`, `nama_alat`, `stok_tersedia`, `stok_minimum`, `kondisi`) VALUES
(1, 1, 'STD-CAM-01', 'Sony A6400 Body', 3, 1, 'Baik'),
(2, 1, 'STD-CAM-02', 'Lensa Sigma 30mm f/1.4', 2, 1, 'Baik'),
(3, 2, 'STD-AUD-01', 'Rode Wireless GO II', 2, 1, 'Baik'),
(4, 3, 'STD-LGT-01', 'Godox SL60W LED', 1, 1, 'Perlu Perawatan'),
(5, 4, 'STD-BAT-02', 'Baterai Sony NP-FW50', 1, 2, 'Baik'),
(6, 4, 'STD-ACC-01', 'Tripod Manfrotto Compact', 4, 1, 'Baik'),
(7, 4, 'STD-ACC-02', 'SD Card SanDisk 128GB', 5, 2, 'Baik');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `keterangan`) VALUES
(1, 'Kamera & Lensa', 'Kamera mirrorless, DSLR, dan lensa produksi'),
(2, 'Audio', 'Mikrofon wireless, recorder, dan perlengkapan suara'),
(3, 'Lighting', 'Lampu studio LED, softbox, dan light stand'),
(4, 'Aksesoris & Daya', 'Baterai, tripod, gimbal, dan media penyimpanan');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_barang`
--

CREATE TABLE `transaksi_barang` (
  `id_transaksi` int NOT NULL,
  `user_id` int NOT NULL,
  `barang_id` int NOT NULL,
  `jenis_transaksi` enum('Masuk','Keluar') NOT NULL,
  `jumlah` int NOT NULL,
  `keperluan` varchar(200) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak','Dikembalikan') NOT NULL DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi_barang`
--

INSERT INTO `transaksi_barang` (`id_transaksi`, `user_id`, `barang_id`, `jenis_transaksi`, `jumlah`, `keperluan`, `tanggal_transaksi`, `status`) VALUES
(1, 1, 6, 'Masuk', 2, 'Pengadaan Rutin Studio', '2026-11-15', 'Disetujui'),
(2, 2, 3, 'Keluar', 1, 'Liputan Seminar Kampus', '2026-11-18', 'Disetujui'),
(3, 2, 1, 'Keluar', 1, 'Dokumentasi Dies Natalis', '2026-11-20', 'Menunggu'),
(4, 2, 5, 'Keluar', 2, 'Produksi Video Profil Prodi', '2026-11-21', 'Menunggu'),
(5, 2, 2, 'Keluar', 1, 'Sesi Foto Wisuda Mahasiswa', '2026-11-10', 'Dikembalikan'),
(25, 1, 7, 'Masuk', 5, 'pengadaan rutin studio', '2026-11-26', 'Disetujui');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`) VALUES
(1, 'Koordinator INV', 'admin', '$2y$10$vsc.4LKAxaivWwAxrZYZUuSu0P4stlKEW0C30rIEkQZpFvaBkm2S6', 'admin'),
(2, 'User Mahasiswa', 'user', '$2y$10$7oKhMoRosvKzOi3A79sAp.O.vi4UJ6BmWhMAKjmLl6U/4W7XgJ2VW', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD UNIQUE KEY `kode_alat` (`kode_alat`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `transaksi_barang`
--
ALTER TABLE `transaksi_barang`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `barang_id` (`barang_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `transaksi_barang`
--
ALTER TABLE `transaksi_barang`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang`
--
ALTER TABLE `barang`
  ADD CONSTRAINT `barang_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT;

--
-- Constraints for table `transaksi_barang`
--
ALTER TABLE `transaksi_barang`
  ADD CONSTRAINT `transaksi_barang_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_barang_ibfk_2` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
