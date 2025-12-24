-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2023 at 06:27 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `adis`
--

-- --------------------------------------------------------

--
-- Table structure for table `d_akun`
--

CREATE TABLE `d_akun` (
  `noakun` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `passwordakun` varchar(50) NOT NULL,
  `hakakses` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `d_akun`
--

INSERT INTO `d_akun` (`noakun`, `nama`, `username`, `passwordakun`, `hakakses`) VALUES
(31, 'agus', 'agus', 'agus', 'Super Admin'),
(58, 'ifan', 'ifan', 'ifan', 'Super Admin'),
(59, 'ujang', 'ujang', 'ujang', 'User'),
(60, 'asep', 'asep', 'asep', 'Admin'),
(63, 'saepul', 'ipul', '123', 'Super Admin');

-- --------------------------------------------------------

--
-- Table structure for table `d_lainlain`
--

CREATE TABLE `d_lainlain` (
  `nomorurutlainlain` int(11) NOT NULL,
  `iddokumenlainlain` int(11) NOT NULL,
  `jenisdokumenlainlain` varchar(50) NOT NULL,
  `nodokumenlainlain` varchar(50) NOT NULL,
  `namadokumenlainlain` varchar(50) NOT NULL,
  `tanggallainlain` date NOT NULL,
  `keteranganlainlain` varchar(50) NOT NULL,
  `periodeawallainlain` date NOT NULL,
  `periodeakhirlainlain` date NOT NULL,
  `notransaksilainlain` int(11) NOT NULL,
  `namapeminjamlainlain` varchar(50) NOT NULL,
  `tanggalpinjamlainlain` date NOT NULL,
  `tanggalpengembalianlainlain` date NOT NULL,
  `keteranganpinjamlainlain` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `d_lainlain`
--

INSERT INTO `d_lainlain` (`nomorurutlainlain`, `iddokumenlainlain`, `jenisdokumenlainlain`, `nodokumenlainlain`, `namadokumenlainlain`, `tanggallainlain`, `keteranganlainlain`, `periodeawallainlain`, `periodeakhirlainlain`, `notransaksilainlain`, `namapeminjamlainlain`, `tanggalpinjamlainlain`, `tanggalpengembalianlainlain`, `keteranganpinjamlainlain`) VALUES
(11, 1, 'Retail', 'cvb', 'Intan Kusumawardani_1201174423_TI-41-05 (4).pdf', '2023-09-27', 'Dipinjam', '2023-09-15', '2025-09-15', 1, 'gh', '2023-09-27', '2023-09-29', 'sdf'),
(12, 2, 'Retail', '345', 'UML GOJEK BASIS DATA (6).pdf', '2023-10-01', 'Dipinjam', '2023-09-05', '2025-09-05', 2, 'asd', '2023-10-01', '2023-10-18', 'asd'),
(14, 3, 'Retail', 'sgweh', 'Intan Kusumawardani_1201174423_TI-41-05 (3).pdf', '2023-09-27', 'Dipinjam', '2023-08-30', '2025-08-30', 4, 'wefwef', '2023-09-27', '2023-09-30', 'wedw');

-- --------------------------------------------------------

--
-- Table structure for table `d_legalitas`
--

CREATE TABLE `d_legalitas` (
  `nomorurutlegalitas` int(11) NOT NULL,
  `iddokumenlegalitas` int(11) NOT NULL,
  `jenisdokumenlegalitas` varchar(50) NOT NULL,
  `nodokumenlegalitas` varchar(50) NOT NULL,
  `namadokumenlegalitas` varchar(50) NOT NULL,
  `tanggallegalitas` date NOT NULL,
  `keteranganlegalitas` varchar(50) NOT NULL,
  `periodeawallegalitas` date NOT NULL,
  `periodeakhirlegalitas` date NOT NULL,
  `notransaksilegalitas` int(11) NOT NULL,
  `namapeminjamlegalitas` varchar(50) NOT NULL,
  `tanggalpinjamlegalitas` date NOT NULL,
  `tanggalpengembalianlegalitas` date NOT NULL,
  `keteranganpinjamlegalitas` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `d_legalitas`
--

INSERT INTO `d_legalitas` (`nomorurutlegalitas`, `iddokumenlegalitas`, `jenisdokumenlegalitas`, `nodokumenlegalitas`, `namadokumenlegalitas`, `tanggallegalitas`, `keteranganlegalitas`, `periodeawallegalitas`, `periodeakhirlegalitas`, `notransaksilegalitas`, `namapeminjamlegalitas`, `tanggalpinjamlegalitas`, `tanggalpengembalianlegalitas`, `keteranganpinjamlegalitas`) VALUES
(204, 1, 'Administrasi', 'yukl', 'UML GOJEK BASIS DATA (5) (1).pdf', '2023-10-03', 'Dipinjam', '2023-10-11', '2025-10-11', 1, 'yuk', '2023-10-03', '2023-10-12', 'yuk'),
(205, 2, 'Jasa', 'vb', 'Contoh UML (1) (1).pdf', '2023-10-03', 'Dipinjam', '2023-10-25', '2025-10-25', 2, 'vb', '2023-10-03', '2023-10-19', 'vb'),
(206, 3, 'Administrasi', 'asd123', 'Contoh UML (1) (1) (1).pdf', '2023-10-04', 'Dipinjam', '2023-10-17', '2023-10-21', 3, 'asas', '2023-10-04', '2023-10-13', 'asas'),
(207, 4, 'Usp', 'asas', 'Intan Kusumawardani_1201174423_TI-41-05 (4).pdf', '2023-10-04', 'Ready', '2023-10-04', '2023-10-06', 0, '', '0000-00-00', '0000-00-00', '');

-- --------------------------------------------------------

--
-- Table structure for table `d_operasional`
--

CREATE TABLE `d_operasional` (
  `nomorurutoperasional` int(11) NOT NULL,
  `iddokumenoperasional` int(11) NOT NULL,
  `jenisdokumenoperasional` varchar(50) NOT NULL,
  `nodokumenoperasional` varchar(50) NOT NULL,
  `namadokumenoperasional` varchar(50) NOT NULL,
  `tanggaloperasional` date NOT NULL,
  `keteranganoperasional` varchar(50) NOT NULL,
  `periodeawaloperasional` date NOT NULL,
  `periodeakhiroperasional` date NOT NULL,
  `notransaksioperasional` int(11) NOT NULL,
  `namapeminjamoperasional` varchar(50) NOT NULL,
  `tanggalpinjamoperasional` date NOT NULL,
  `tanggalpengembalianoperasional` date NOT NULL,
  `keteranganpinjamoperasional` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `d_operasional`
--

INSERT INTO `d_operasional` (`nomorurutoperasional`, `iddokumenoperasional`, `jenisdokumenoperasional`, `nodokumenoperasional`, `namadokumenoperasional`, `tanggaloperasional`, `keteranganoperasional`, `periodeawaloperasional`, `periodeakhiroperasional`, `notransaksioperasional`, `namapeminjamoperasional`, `tanggalpinjamoperasional`, `tanggalpengembalianoperasional`, `keteranganpinjamoperasional`) VALUES
(7, 1, 'Usp', '11221054', '002 Surat Undangan Keluarga Besar HIMATIF UNSERA.p', '2023-10-01', 'Dipinjam', '2023-10-01', '2025-10-01', 1, 'asd', '2023-10-18', '2023-10-25', ''),
(8, 2, 'Usp', 'qq', 'KELOMPOK.pdf', '2023-10-05', 'Hilang', '2023-10-05', '2025-10-05', 0, '', '0000-00-00', '0000-00-00', ''),
(10, 3, 'Administrasi', 'q1', 'Contoh UML (1) (2).pdf', '2023-10-05', 'Ready', '2023-10-03', '2023-10-19', 0, '', '0000-00-00', '0000-00-00', ''),
(11, 4, 'Administrasi', '1122122', 'UML GOJEK BASIS DATA.pdf', '2023-10-05', 'Dipinjam', '2023-10-28', '2023-10-27', 4, 'saepul', '2023-10-05', '2023-10-31', 'buat mancing');

-- --------------------------------------------------------

--
-- Table structure for table `d_suratmenyurat`
--

CREATE TABLE `d_suratmenyurat` (
  `nomorurutsuratmenyurat` int(11) NOT NULL,
  `iddokumensuratmenyurat` int(11) NOT NULL,
  `jenisdokumensuratmenyurat` varchar(50) NOT NULL,
  `nodokumensuratmenyurat` varchar(50) NOT NULL,
  `namadokumensuratmenyurat` varchar(50) NOT NULL,
  `tanggalsuratmenyurat` date NOT NULL,
  `keterangansuratmenyurat` varchar(50) NOT NULL,
  `periodeawalsuratmenyurat` date NOT NULL,
  `periodeakhirsuratmenyurat` date NOT NULL,
  `notransaksisuratmenyurat` int(11) NOT NULL,
  `namapeminjamsuratmenyurat` varchar(50) NOT NULL,
  `tanggalpinjamsuratmenyurat` date NOT NULL,
  `tanggalpengembaliansuratmenyurat` date NOT NULL,
  `keteranganpinjamsuratmenyurat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `d_suratmenyurat`
--

INSERT INTO `d_suratmenyurat` (`nomorurutsuratmenyurat`, `iddokumensuratmenyurat`, `jenisdokumensuratmenyurat`, `nodokumensuratmenyurat`, `namadokumensuratmenyurat`, `tanggalsuratmenyurat`, `keterangansuratmenyurat`, `periodeawalsuratmenyurat`, `periodeakhirsuratmenyurat`, `notransaksisuratmenyurat`, `namapeminjamsuratmenyurat`, `tanggalpinjamsuratmenyurat`, `tanggalpengembaliansuratmenyurat`, `keteranganpinjamsuratmenyurat`) VALUES
(1, 1, 'Retail', 'weg2h', 'Intan Kusumawardani_1201174423_TI-41-05 (4).pdf', '2023-09-27', 'Ready', '2023-09-08', '2025-09-08', 0, '', '0000-00-00', '0000-00-00', ''),
(2, 2, 'Usp', 'wehh', 'UML GOJEK BASIS DATA (4) (1).pdf', '2023-10-01', 'Dipinjam', '2023-09-23', '2025-09-23', 2, 'asd', '2023-10-01', '2023-10-26', 'asd');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `d_akun`
--
ALTER TABLE `d_akun`
  ADD PRIMARY KEY (`noakun`);

--
-- Indexes for table `d_lainlain`
--
ALTER TABLE `d_lainlain`
  ADD PRIMARY KEY (`nomorurutlainlain`);

--
-- Indexes for table `d_legalitas`
--
ALTER TABLE `d_legalitas`
  ADD PRIMARY KEY (`nomorurutlegalitas`);

--
-- Indexes for table `d_operasional`
--
ALTER TABLE `d_operasional`
  ADD PRIMARY KEY (`nomorurutoperasional`);

--
-- Indexes for table `d_suratmenyurat`
--
ALTER TABLE `d_suratmenyurat`
  ADD PRIMARY KEY (`nomorurutsuratmenyurat`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `d_akun`
--
ALTER TABLE `d_akun`
  MODIFY `noakun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `d_lainlain`
--
ALTER TABLE `d_lainlain`
  MODIFY `nomorurutlainlain` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `d_legalitas`
--
ALTER TABLE `d_legalitas`
  MODIFY `nomorurutlegalitas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `d_operasional`
--
ALTER TABLE `d_operasional`
  MODIFY `nomorurutoperasional` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `d_suratmenyurat`
--
ALTER TABLE `d_suratmenyurat`
  MODIFY `nomorurutsuratmenyurat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
