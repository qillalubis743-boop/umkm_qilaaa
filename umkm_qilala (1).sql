-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2025 at 10:04 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `umkm_qilala`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk`
--

CREATE TABLE `tb_produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(120) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int(11) NOT NULL,
  `gambar` varchar(120) NOT NULL,
  `jenis` enum('makanan','minuman') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_produk`
--

INSERT INTO `tb_produk` (`id_produk`, `nama_produk`, `deskripsi`, `harga`, `gambar`, `jenis`) VALUES
(1, 'Nasi Ayam Penyet Urap Sambal Terasi', 'chicken', 40, 'uploads/1757411165_WhatsApp Image 2025-09-09 at 14.59.19 (2).jpeg', 'makanan'),
(2, 'Nasi Ayam Penyet Urap Sambel Geprek', 'chicken', 35, 'uploads/1757419975_WhatsApp Image 2025-09-09 at 14.59.19.jpeg', 'makanan'),
(3, 'Nasi Ayam Penyet Urap Sambal Ijo', 'chicken', 38, 'uploads/1757420084_WhatsApp Image 2025-09-09 at 14.59.18 (2).jpeg', 'makanan'),
(4, 'Nasi Urap Telur', 'chicken', 18, 'uploads/1757420272_WhatsApp Image 2025-09-09 at 14.59.18.jpeg', 'makanan'),
(5, 'Nila Sambal Ijo', 'fish', 20, 'uploads/1757420390_WhatsApp Image 2025-09-09 at 14.59.18 (1).jpeg', 'makanan'),
(6, 'Telur Dadar Kriwil', 'chicken', 15, 'uploads/1757420568_WhatsApp Image 2025-09-09 at 14.59.19 (1).jpeg', 'makanan'),
(7, 'Udang Goreng Krispi', 'fish', 25, 'uploads/1757491658_WhatsApp Image 2025-09-09 at 14.59.17 (3).jpeg', 'makanan'),
(9, 'Cumi Goreng Crispy', 'fish', 28, 'uploads/1757488154_WhatsApp Image 2025-09-09 at 14.59.17 (2).jpeg', 'makanan'),
(10, 'Cendol Dawet', 'drink', 8, 'uploads/1757488348_WhatsApp Image 2025-09-09 at 14.59.17.jpeg', 'makanan'),
(11, 'Jus Jeruk', 'drink', 5, 'uploads/1757488478_WhatsApp Image 2025-09-09 at 14.59.17 (1).jpeg', 'minuman'),
(12, 'Lemon Teh', 'drink', 10, 'uploads/1757488560_WhatsApp Image 2025-09-09 at 19.30.24.jpeg', 'minuman'),
(13, 'Chocolate Milkshake', 'drink', 10, 'uploads/1757488969_WhatsApp Image 2025-09-10 at 14.22.22.jpeg', 'minuman');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_tlp` varchar(20) NOT NULL,
  `tgl_pesan` date NOT NULL,
  `batas_bayar` date NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id`, `nama`, `alamat`, `no_tlp`, `tgl_pesan`, `batas_bayar`, `username`) VALUES
(25, 'qillalubis', 'despak', '086754326890', '2025-09-26', '2025-09-28', ''),
(26, 'adell', 'tuu', '086754326890', '2025-09-26', '2025-09-28', '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi_detail`
--

CREATE TABLE `tb_transaksi_detail` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaksi_detail`
--

INSERT INTO `tb_transaksi_detail` (`id_detail`, `id_transaksi`, `id_produk`, `jumlah`, `harga`, `subtotal`) VALUES
(34, 25, 1, 1, 40.00, 40.00),
(35, 26, 1, 1, 40.00, 40.00);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(20) DEFAULT NULL,
  `username` varchar(25) DEFAULT NULL,
  `password` varchar(10) DEFAULT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama`, `username`, `password`, `role_id`) VALUES
(1, 'qilla', 'abc@gmail.com', '123', 1),
(2, 'qilla', 'qillalubis@gmail.com', '298', 2),
(6, 'ert', 'ai@gmail.com', '444', 2),
(7, 'dewi', 'dewi@gmail.com', '134', 2),
(8, 'adell', 'adel@gmail.com', '222', 2),
(9, 'orang lain', 'orang@gmail.com', '123', 2),
(10, '', 'diah', 'diah', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi_detail`
--
ALTER TABLE `tb_transaksi_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_produk`
--
ALTER TABLE `tb_produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tb_transaksi_detail`
--
ALTER TABLE `tb_transaksi_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_transaksi_detail`
--
ALTER TABLE `tb_transaksi_detail`
  ADD CONSTRAINT `tb_transaksi_detail_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `tb_transaksi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tb_transaksi_detail_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `tb_produk` (`id_produk`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
