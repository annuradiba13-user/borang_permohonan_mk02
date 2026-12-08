-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 08, 2026 at 05:15 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `permohonan_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `permohonan_peralatan`
--

CREATE TABLE `permohonan_peralatan` (
  `id` int(11) NOT NULL,
  `nama_pemohon` varchar(150) NOT NULL,
  `no_kp` varchar(12) NOT NULL,
  `email` varchar(150) NOT NULL,
  `nama_peralatan` varchar(150) NOT NULL,
  `catatan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permohonan_peralatan`
--

INSERT INTO `permohonan_peralatan` (`id`, `nama_pemohon`, `no_kp`, `email`, `nama_peralatan`, `catatan`) VALUES
(1, 'Annur A\'ina Adiba Binti Shafie', '060814020524', 'annuradiba13@gmail.com', 'Kabel HDMI', 'Digunakan untuk sesi pembentangan projek, pulangkan pada 11/12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `permohonan_peralatan`
--
ALTER TABLE `permohonan_peralatan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `permohonan_peralatan`
--
ALTER TABLE `permohonan_peralatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
