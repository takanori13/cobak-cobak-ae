-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 09, 2026 at 01:41 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `proyek`
--

-- --------------------------------------------------------

--
-- Table structure for table `dinas`
--

CREATE TABLE `dinas` (
  `kode_dinas` varchar(10) NOT NULL,
  `nama_dinas` varchar(100) NOT NULL,
  `nama_penjabat` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dinas`
--

INSERT INTO `dinas` (`kode_dinas`, `nama_dinas`, `nama_penjabat`) VALUES
('D001', 'Dinas Komunikasi, Informatika dan Statistik Kota Banda Aceh', 'Alizar, S.Sos., M.Si'),
('D002', 'Dinas Pendidikan dan Kebudayaan Kota Banda Aceh', 'Sulaiman Bakri, S.Pd., M.Pd'),
('D003', 'Dinas Kesehatan Kota Banda Aceh', 'dr. Lukman'),
('D004', 'Dinas Kependudukan dan Pencatatan Sipil Kota Banda Aceh', 'Iskandar, S.STP'),
('D005', 'Dinas Pekerjaan Umum dan Penataan Ruang Kota Banda Aceh', 'Ir. Syahrizal, M.T'),
('D006', 'Dinas Perhubungan Kota Banda Aceh', 'Wahyudi, S.STP'),
('D007', 'Dinas Sosial Kota Banda Aceh', 'Zulkifli, S.Sos'),
('D008', 'Dinas Lingkungan Hidup, Kebersihan dan Keindahan Kota Banda Aceh', 'Ir. Fadhil'),
('D009', 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kota Banda Aceh', 'M. Ridwan, S.STP'),
('D010', 'Dinas Perpustakaan dan Kearsipan Kota Banda Aceh', 'Nurlaila, S.Sos');

-- --------------------------------------------------------

--
-- Table structure for table `pentest`
--

CREATE TABLE `pentest` (
  `kode_pentest` varchar(20) NOT NULL,
  `nama_pentest` varchar(150) NOT NULL,
  `kode_dinas` varchar(10) NOT NULL,
  `bahasa_pemrograman` varchar(100) DEFAULT NULL,
  `database_pakai` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `penanggung_jawab` varchar(100) DEFAULT NULL,
  `nip` varchar(30) DEFAULT NULL,
  `hp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `hight` int DEFAULT '0',
  `mid` int DEFAULT '0',
  `low` int DEFAULT '0',
  `ket` text,
  `surat` varchar(255) NOT NULL,
  `laporan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pentest`
--

INSERT INTO `pentest` (`kode_pentest`, `nama_pentest`, `kode_dinas`, `bahasa_pemrograman`, `database_pakai`, `tanggal`, `penanggung_jawab`, `nip`, `hp`, `email`, `hight`, `mid`, `low`, `ket`, `surat`, `laporan`, `created_at`) VALUES
('PT-2026-001', 'Audit Keamanan Aplikasi E-Arsip Banda Aceh', 'D001', 'PHP (Laravel 10), JavaScript (Vue.js)', 'MySQL 8.0 & Redis', '2026-07-09', 'Budi Setiawan, S.Kom', '198905122015041002', '081234567890', 'budi.setiawan@bandaacehkota.go.id', 2, 5, 10, 'Pengujian penetrasi dilakukan pada lingkungan pementasan (staging). Ditemukan beberapa celah keamanan pada enkripsi cookie dan modifikasi parameter URL. Rekomendasi perbaikan telah dilampirkan dalam dokumen laporan.', '1783591164_jabir 23146027 DST.pdf', '1783591164_jabir 23146027 UTS IMK.pdf', '2026-07-09 09:59:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dinas`
--
ALTER TABLE `dinas`
  ADD PRIMARY KEY (`kode_dinas`);

--
-- Indexes for table `pentest`
--
ALTER TABLE `pentest`
  ADD PRIMARY KEY (`kode_pentest`),
  ADD KEY `fk_pentest_dinas` (`kode_dinas`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pentest`
--
ALTER TABLE `pentest`
  ADD CONSTRAINT `fk_pentest_dinas` FOREIGN KEY (`kode_dinas`) REFERENCES `dinas` (`kode_dinas`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
