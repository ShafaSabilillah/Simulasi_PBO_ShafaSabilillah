-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 17, 2026 at 02:57 AM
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
-- Database: `db_simulasi_pbo_ti1c_shafasabilillah`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_pendaftaran`
--

CREATE TABLE `tabel_pendaftaran` (
  `id_pendaftaran` int NOT NULL,
  `nama_calon` varchar(100) NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `nilai_ujian` decimal(5,2) NOT NULL,
  `biaya_pendaftaran_dasar` decimal(10,2) NOT NULL,
  `jalur_pendaftaran` enum('reguler','prestasi','kedinasan') NOT NULL,
  `pilihan_prodi` varchar(50) DEFAULT NULL,
  `lokasi_kampus` varchar(50) DEFAULT NULL,
  `jenis_prestasi` varchar(50) DEFAULT NULL,
  `tingkat_prestasi` varchar(30) DEFAULT NULL,
  `sk_ikatan_dinas` varchar(50) DEFAULT NULL,
  `instansi_sponsor` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_pendaftaran`
--

INSERT INTO `tabel_pendaftaran` (`id_pendaftaran`, `nama_calon`, `asal_sekolah`, `nilai_ujian`, `biaya_pendaftaran_dasar`, `jalur_pendaftaran`, `pilihan_prodi`, `lokasi_kampus`, `jenis_prestasi`, `tingkat_prestasi`, `sk_ikatan_dinas`, `instansi_sponsor`) VALUES
(1, 'Shafa Sabilillah', 'SMAN 1 Jakarta', '88.50', '250000.00', 'reguler', 'Teknik Informatika', 'Kampus Utama', NULL, NULL, NULL, NULL),
(2, 'Budi Santoso', 'SMKN 2 Bandung', '79.25', '250000.00', 'reguler', 'Sistem Informasi', 'Kampus Utama', NULL, NULL, NULL, NULL),
(3, 'Siti Aminah', 'SMA Kristen Yusuf', '85.00', '250000.00', 'reguler', 'Teknik Elektro', 'Kampus B', NULL, NULL, NULL, NULL),
(4, 'Rian Hidayat', 'MAN 1 Yogyakarta', '91.10', '250000.00', 'reguler', 'Teknik Informatika', 'Kampus Utama', NULL, NULL, NULL, NULL),
(5, 'Dewi Lestari', 'SMAN 3 Semarang', '76.80', '250000.00', 'reguler', 'Manajemen Informatika', 'Kampus B', NULL, NULL, NULL, NULL),
(6, 'Eko Prasetyo', 'SMKN 1 Surabaya', '82.45', '250000.00', 'reguler', 'Sistem Informasi', 'Kampus Utama', NULL, NULL, NULL, NULL),
(7, 'Amalia Putri', 'SMA Al-Azhar', '89.00', '250000.00', 'reguler', 'Teknik Informatika', 'Kampus B', NULL, NULL, NULL, NULL),
(8, 'Fajar Nugroho', 'SMAN 1 Surakarta', '95.00', '150000.00', 'prestasi', NULL, NULL, 'Olimpiade Matematika', 'Nasional', NULL, NULL),
(9, 'Gita Gutawa', 'SMA Katolik Santo Paulus', '92.50', '150000.00', 'prestasi', NULL, NULL, 'Futsal Putri', 'Provinsi', NULL, NULL),
(10, 'Hendra Wijaya', 'SMAN 2 Malang', '88.00', '150000.00', 'prestasi', NULL, NULL, 'Karya Ilmiah Remaja', 'Internasional', NULL, NULL),
(11, 'Indah Permata', 'MAN 2 Kota Bogor', '90.15', '150000.00', 'prestasi', NULL, NULL, 'Hafizh Al-Qur\'an 20 Juz', 'Nasional', NULL, NULL),
(12, 'Joko Widodo', 'SMAN 6 Surakarta', '86.50', '150000.00', 'prestasi', NULL, NULL, 'Bulutangkis', 'Kabupaten', NULL, NULL),
(13, 'Kartika Sari', 'SMK Taruna Nusantara', '94.20', '150000.00', 'prestasi', NULL, NULL, 'Debat Bahasa Inggris', 'Nasional', NULL, NULL),
(14, 'Lutfi Hakim', 'SMA Labschool', '91.00', '150000.00', 'prestasi', NULL, NULL, 'Robotika', 'Internasional', NULL, NULL),
(15, 'Muhammad Rizky', 'SMAN 1 Medan', '84.00', '300000.00', 'kedinasan', NULL, NULL, NULL, NULL, 'SK-990/KEDINASAN/2026', 'Kementerian Perhubungan'),
(16, 'Nadia Utami', 'SMAN 3 Palembang', '87.30', '300000.00', 'kedinasan', NULL, NULL, NULL, NULL, 'SK-112/DISDIK/2026', 'Dinas Pendidikan Daerah'),
(17, 'Oki Setiawan', 'MAN 1 Banjarmasin', '80.50', '300000.00', 'kedinasan', NULL, NULL, NULL, NULL, 'SK-404/KOMINFO/2026', 'Kementerian Kominfo'),
(18, 'Putri Ayu', 'SMAN 1 Makassar', '89.90', '300000.00', 'kedinasan', NULL, NULL, NULL, NULL, 'SK-771/BUMN-PLN/2026', 'PT. PLN (Persero)'),
(19, 'Rendra Pramudya', 'SMK Pertiwi Kuningan', '83.15', '300000.00', 'kedinasan', NULL, NULL, NULL, NULL, 'SK-005/DISPERIN/2026', 'Dinas Perindustrian'),
(20, 'Siti Nurhaliza', 'SMAN 1 Pontianak', '92.00', '300000.00', 'kedinasan', NULL, NULL, NULL, NULL, 'SK-882/BUMN-TEL/2026', 'PT. Telkom Indonesia');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_pendaftaran`
--
ALTER TABLE `tabel_pendaftaran`
  ADD PRIMARY KEY (`id_pendaftaran`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_pendaftaran`
--
ALTER TABLE `tabel_pendaftaran`
  MODIFY `id_pendaftaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
