-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2024 at 01:43 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sertificate`
--

-- --------------------------------------------------------

--
-- Table structure for table `acara`
--

CREATE TABLE `acara` (
  `ID` int NOT NULL,
  `Nama_Acara` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `acara`
--

INSERT INTO `acara` (`ID`, `Nama_Acara`) VALUES
(1, 'LKS UI/UX Designer'),
(2, 'LKS Cloud Computing'),
(5, 'LKS Cyber Security'),
(6, 'Lomba anime');

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `ID` int NOT NULL,
  `Username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `PW` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Gambar` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Level` enum('Admin','User') COLLATE utf8mb4_general_ci NOT NULL,
  `Token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Status` enum('ON','OFF') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`ID`, `Username`, `Email`, `PW`, `Gambar`, `Level`, `Token`, `Status`) VALUES
(2, 'Satriaa', 'Farel@gmail.com', '123', '67205eec669fb.jpg', 'User', NULL, 'OFF'),
(8, 'admin', 'Admin@gmail.com', '1357', '6721deecb4ff5.jpg', 'Admin', NULL, 'OFF'),
(9, 'Nabila Hajizah', 'nabila@gmail.com', '123', '672060cf2475e.jpg', 'User', 'f152b62d3ebed47faa106afe127fb12d', 'ON'),
(10, 'Raihan adilio', 'Raihan@gmail.com', '123', '6721df2d05ce3.jpg', 'User', '', 'OFF'),
(11, 'Raka Anugrah', 'raka@gmail.ocm', '123', '67486faaae071.png', 'User', '', 'OFF'),
(12, 'Muhammad Fachri', 'fachri@gmail.com', '123', '674fa7dec6e75.jpg', 'User', '', 'OFF');

-- --------------------------------------------------------

--
-- Table structure for table `sertificate`
--

CREATE TABLE `sertificate` (
  `ID_Sertificate` int NOT NULL,
  `ID_Template` int NOT NULL,
  `ID_Peserta` int NOT NULL,
  `ID_Acara` int NOT NULL,
  `Nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Pelatih` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sertificate`
--

INSERT INTO `sertificate` (`ID_Sertificate`, `ID_Template`, `ID_Peserta`, `ID_Acara`, `Nama`, `Pelatih`, `Tanggal`) VALUES
(3, 1, 9, 2, 'Nabila Hajizah', 'Nurhayatul Fadillah S.Pd', '2024-10-26'),
(6, 1, 10, 5, 'Raihan adilio', 'Jennyf', '2024-10-30'),
(9, 1, 2, 1, 'Satria Farel', 'Nurhayatul Fadillah S.Pd', '2024-11-26'),
(10, 1, 11, 5, 'Raka Anugrah', 'Jenadodh', '2024-12-04'),
(11, 2, 2, 1, 'Satria', 'fsljfsf', '2024-12-04'),
(12, 1, 12, 6, 'Muhammad Fachri', 'Ai Kano', '2024-12-04'),
(13, 1, 12, 2, 'Muhammad Fachri', 'Ai Kano', '2024-12-05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `acara`
--
ALTER TABLE `acara`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `sertificate`
--
ALTER TABLE `sertificate`
  ADD PRIMARY KEY (`ID_Sertificate`),
  ADD KEY `ID_Peserta` (`ID_Peserta`),
  ADD KEY `ID_Acara` (`ID_Acara`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `acara`
--
ALTER TABLE `acara`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `akun`
--
ALTER TABLE `akun`
  MODIFY `ID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sertificate`
--
ALTER TABLE `sertificate`
  MODIFY `ID_Acara` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sertificate`
--
ALTER TABLE `sertificate`
  ADD CONSTRAINT `sertificate_ibfk_1` FOREIGN KEY (`ID_Peserta`) REFERENCES `akun` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `sertificate_ibfk_2` FOREIGN KEY (`ID_Acara`) REFERENCES `acara` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
