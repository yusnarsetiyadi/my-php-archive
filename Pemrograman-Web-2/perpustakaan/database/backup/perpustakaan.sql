-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Apr 29, 2024 at 11:04 PM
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
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbanggota`
--

CREATE TABLE `tbanggota` (
  `idanggota` varchar(5) NOT NULL,
  `nama` varchar(30) DEFAULT NULL,
  `jeniskelamin` varchar(10) DEFAULT NULL,
  `alamat` varchar(40) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbanggota`
--

INSERT INTO `tbanggota` (`idanggota`, `nama`, `jeniskelamin`, `alamat`, `status`, `is_delete`) VALUES
('AG001', 'Yusnar Setiyadi', 'Pria', 'Jakarta', 'Active', 0),
('AG002', 'Nurul Evita Romadhona', 'Wanita', 'Tangerang', 'Active', 0),
('AG003', 'Ilham Abdul Hakim', 'Pria', 'Depok', 'Inactive', 0),
('AG004', 'Muhammad Syahdan', 'Pria', 'Jakarta', 'Inactive', 0),
('AG005', 'Asha Riska Amalia', 'Wanita', 'Depok', 'Active', 0),
('AG006', 'Bangkit Sunarno', 'Pria', 'Tangerang', 'Inactive', 0),
('AG007', 'Vinawanda Khodijah', 'Wanita', 'Tangerang', 'Inactive', 0),
('AG008', 'Azis Firdaus', 'Pria', 'Jakarta', 'Inactive', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbbuku`
--

CREATE TABLE `tbbuku` (
  `idbuku` varchar(10) NOT NULL,
  `judulbuku` varchar(64) DEFAULT NULL,
  `kategori` varchar(64) DEFAULT NULL,
  `pengarang` varchar(64) DEFAULT NULL,
  `penerbit` varchar(64) DEFAULT NULL,
  `is_delete` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbbuku`
--

INSERT INTO `tbbuku` (`idbuku`, `judulbuku`, `kategori`, `pengarang`, `penerbit`, `is_delete`) VALUES
('BK001', 'Pemrograman Web 2', 'Ilmu Komputer', 'Fajar Agung Nugroho', 'Erlangga', 0),
('BK002', 'Kerja Praktek', 'Ilmu Komputer', 'Hardiansyah', 'Gramedia', 0),
('BK003', 'Teknik Kompilasi', 'Ilmu Komputer', 'Kussigit Santosa', 'Deepublish', 0),
('BK004', 'Rekayasa Perangkat Lunak', 'Ilmu Komputer', 'Joko Suwarno', 'Bukunesia', 0),
('BK005', 'Sistem Informasi Manajemen', 'Ilmu Komputer', 'Ines Heidiani Ikasari', 'Grasindo', 0),
('BK006', 'Kecerdasan Buatan', 'Ilmu Komputer', 'Aries Saifudin', 'Gramedia', 0),
('BK007', 'Mobile Programming', 'Ilmu Komputer', 'Edi Mariyanto', 'Erlangga', 0),
('BK008', 'Komputer Grafik 1', 'Ilmu Komputer', 'Eka Yuni Titik Artaningsih', 'Deepublish', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbpeminjaman`
--

CREATE TABLE `tbpeminjaman` (
  `idtransaksi` varchar(20) NOT NULL,
  `idanggota` varchar(5) DEFAULT NULL,
  `idbuku` varchar(10) DEFAULT NULL,
  `tglpeminjaman` date DEFAULT NULL,
  `tglpengembalian` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbpeminjaman`
--

INSERT INTO `tbpeminjaman` (`idtransaksi`, `idanggota`, `idbuku`, `tglpeminjaman`, `tglpengembalian`) VALUES
('TR001', 'AG001', 'BK001', '2024-04-05', NULL),
('TR002', 'AG002', 'BK002', '2024-04-05', NULL),
('TR003', 'AG003', 'BK003', '2024-04-05', '2024-04-06'),
('TR005', 'AG003', 'BK007', '2024-04-07', '2024-04-07'),
('TR006', 'AG006', 'BK006', '2024-04-06', '2024-04-06'),
('TR008', 'AG003', 'BK001', '2024-04-18', '2024-04-18'),
('TR009', 'AG003', 'BK008', '2024-04-21', '2024-04-21'),
('TR010', 'AG005', 'BK001', '2024-04-26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbuser`
--

CREATE TABLE `tbuser` (
  `iduser` varchar(5) NOT NULL,
  `nama` varchar(30) DEFAULT NULL,
  `alamat` varchar(40) DEFAULT NULL,
  `username` varchar(8) DEFAULT NULL,
  `password` varchar(8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbuser`
--

INSERT INTO `tbuser` (`iduser`, `nama`, `alamat`, `username`, `password`) VALUES
('U001', 'Yusnar Setiyadi', 'Tangerang', 'admin', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbanggota`
--
ALTER TABLE `tbanggota`
  ADD PRIMARY KEY (`idanggota`);

--
-- Indexes for table `tbbuku`
--
ALTER TABLE `tbbuku`
  ADD PRIMARY KEY (`idbuku`);

--
-- Indexes for table `tbpeminjaman`
--
ALTER TABLE `tbpeminjaman`
  ADD PRIMARY KEY (`idtransaksi`),
  ADD KEY `fk_anggota_peminjaman` (`idanggota`),
  ADD KEY `fk_buku_peminjaman` (`idbuku`);

--
-- Indexes for table `tbuser`
--
ALTER TABLE `tbuser`
  ADD PRIMARY KEY (`iduser`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbpeminjaman`
--
ALTER TABLE `tbpeminjaman`
  ADD CONSTRAINT `fk_anggota_peminjaman` FOREIGN KEY (`idanggota`) REFERENCES `tbanggota` (`idanggota`),
  ADD CONSTRAINT `fk_buku_peminjaman` FOREIGN KEY (`idbuku`) REFERENCES `tbbuku` (`idbuku`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
