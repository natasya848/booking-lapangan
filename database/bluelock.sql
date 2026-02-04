-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2026 at 05:55 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bluelock`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `id_customer` int(11) NOT NULL,
  `id_lapangan` int(11) NOT NULL,
  `tanggal_booking` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status_booking` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `catatan` text DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id_booking`, `id_customer`, `id_lapangan`, `tanggal_booking`, `jam_mulai`, `jam_selesai`, `total_harga`, `status_booking`, `catatan`, `bukti_pembayaran`, `created_at`, `updated_at`) VALUES
(1, 53, 1, '2026-02-15', '08:00:00', '10:00:00', 300000.00, 'confirmed', 'Booking untuk pertandingan persahabatan', NULL, '2026-02-02 13:31:00', '2026-02-02 13:31:00'),
(2, 10, 4, '2026-02-04', '10:45:00', '12:45:00', 700000.00, 'pending', 'okk', '1770216084_bd2c47a3a35c2f291bfe.jpg', '2026-02-03 09:40:48', '2026-02-04 14:41:24');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id_customer` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_customer` varchar(100) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `alamat` text DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tanggal_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id_customer`, `id_user`, `nama_customer`, `no_telepon`, `alamat`, `jenis_kelamin`, `tanggal_lahir`) VALUES
(10, 53, 'Engeline Chairine', '085668499103', 'Baloi Raya Blok B 8', 'P', '2008-10-16');

-- --------------------------------------------------------

--
-- Table structure for table `form`
--

CREATE TABLE `form` (
  `id_form` int(11) NOT NULL,
  `deskripsi` varchar(50) DEFAULT NULL,
  `route` varchar(50) DEFAULT NULL,
  `jenis_form` varchar(50) DEFAULT NULL,
  `status_delete` int(11) NOT NULL DEFAULT 0,
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `form`
--

INSERT INTO `form` (`id_form`, `deskripsi`, `route`, `jenis_form`, `status_delete`, `icon`) VALUES
(1, 'Booking Lapangan', 'pengaduan', 'input', 0, 'bi-calendar-plus'),
(2, 'List Booking', 'manage-booking', 'table', 0, 'bi-calendar-check'),
(3, 'Hak Akses', 'hak-akses', 'input', 0, 'bi-shield-lock'),
(14, 'My Logs', 'my-logs', 'table', 0, 'bi-person-lines-fill'),
(15, 'Log Activity', 'log-activity', 'table', 0, 'bi-activity'),
(18, 'Data Lapangan', 'lapangan', 'table', 0, 'bi bi-geo-alt'),
(20, 'Data User', 'user', 'table', 0, 'bi-bi person');

-- --------------------------------------------------------

--
-- Table structure for table `group_form`
--

CREATE TABLE `group_form` (
  `id_form` varchar(50) NOT NULL,
  `id_level` varchar(50) NOT NULL,
  `can_read` bit(1) DEFAULT NULL,
  `can_create` bit(1) DEFAULT NULL,
  `can_approve` bit(1) DEFAULT NULL,
  `status_delete` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `group_form`
--

INSERT INTO `group_form` (`id_form`, `id_level`, `can_read`, `can_create`, `can_approve`, `status_delete`) VALUES
('1', '3', b'0', b'0', b'0', 0),
('14', '1', b'1', b'1', b'1', 0),
('14', '11', b'1', b'1', b'1', 0),
('14', '2', b'1', b'1', b'1', 0),
('14', '3', b'1', b'1', b'1', 0),
('15', '1', b'1', b'1', b'1', 0),
('18', '1', b'1', b'1', b'1', 0),
('2', '1', b'1', b'1', b'1', 0),
('2', '11', b'0', b'0', b'1', 0),
('2', '2', b'0', b'1', b'0', 0),
('2', '3', b'1', b'0', b'0', 0),
('20', '1', b'1', b'1', b'1', 0),
('3', '1', b'0', b'0', b'0', 0);

-- --------------------------------------------------------

--
-- Table structure for table `hak_akses_user`
--

CREATE TABLE `hak_akses_user` (
  `id_hak_akses` int(11) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `id_level` varchar(50) NOT NULL,
  `status_delete` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `hak_akses_user`
--

INSERT INTO `hak_akses_user` (`id_hak_akses`, `id_user`, `id_level`, `status_delete`) VALUES
(1, '51', '1', 0),
(5, '52', '2', 0),
(6, '53', '3', 0),
(7, '54', '11', 0);

-- --------------------------------------------------------

--
-- Table structure for table `lapangan`
--

CREATE TABLE `lapangan` (
  `id_lapangan` int(11) NOT NULL,
  `nama_lapangan` varchar(100) NOT NULL,
  `jenis_lapangan` enum('futsal','mini soccer','full soccer') NOT NULL,
  `harga_per_jam` decimal(10,2) NOT NULL,
  `status_lapangan` enum('tersedia','dalam perbaikan','tidak tersedia') NOT NULL DEFAULT 'tersedia',
  `deskripsi` text DEFAULT NULL,
  `foto_lapangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `lapangan`
--

INSERT INTO `lapangan` (`id_lapangan`, `nama_lapangan`, `jenis_lapangan`, `harga_per_jam`, `status_lapangan`, `deskripsi`, `foto_lapangan`) VALUES
(1, 'Lapangan Futsal A', 'futsal', 150000.00, 'tersedia', 'Lapangan futsal standar dengan rumput sintetis berkualitas', NULL),
(2, 'Lapangan Mini Soccer B', 'mini soccer', 200000.00, 'tersedia', 'Lapangan mini soccer untuk 7 vs 7', NULL),
(3, 'Lapangan Full Soccer C', 'full soccer', 350000.00, 'tersedia', 'Lapangan sepak bola full size dengan rumput alami', NULL),
(4, 'dih', 'full soccer', 350000.00, 'tersedia', 'ok', '1770085990_4a3591569f0aab56517c.png');

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id_level` int(11) NOT NULL,
  `nama_level` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id_level`, `nama_level`) VALUES
(1, 'Admin'),
(2, 'Operator'),
(3, 'Customer'),
(11, 'Manager');

-- --------------------------------------------------------

--
-- Table structure for table `log_activity`
--

CREATE TABLE `log_activity` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `what_happen` text NOT NULL,
  `happens_at` datetime NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_activity`
--

INSERT INTO `log_activity` (`id_log`, `id_user`, `what_happen`, `happens_at`, `ip_address`) VALUES
(21, 51, 'User KF logged in successfully', '2026-02-02 13:31:00', '::1'),
(57, 51, 'User admin logged in successfully', '2026-02-03 09:04:45', '::1'),
(58, 51, 'Menambahkan form baru: Data Lapangan', '2026-02-03 09:11:03', '::1'),
(59, 51, 'Edit level 1: Admin dengan permissions', '2026-02-03 09:11:49', '::1'),
(60, 51, 'User admin logged out', '2026-02-03 09:36:29', '::1'),
(61, 53, 'User customer logged in successfully', '2026-02-03 09:36:38', '::1'),
(62, 53, 'User customer made a new booking for field ID: 4 on 2026-02-03', '2026-02-03 09:40:48', '::1'),
(63, 53, 'User customer logged in successfully', '2026-02-03 12:31:12', '::1'),
(64, 51, 'User admin logged in successfully', '2026-02-04 19:55:03', '::1'),
(65, 51, 'User admin logged in successfully', '2026-02-04 19:59:29', '::1'),
(66, 51, 'Edit level 1: Admin dengan permissions', '2026-02-04 21:59:36', '::1'),
(67, 51, 'Menambahkan form baru: m', '2026-02-04 22:12:08', '::1'),
(68, 51, 'Edit form 19: m', '2026-02-04 22:12:19', '::1'),
(69, 51, 'Hapus form: m', '2026-02-04 22:12:23', '::1'),
(70, 51, 'Edit level 1: Admin dengan permissions', '2026-02-04 22:13:27', '::1'),
(71, 51, 'Edit level 1: Admin dengan permissions', '2026-02-04 22:13:36', '::1'),
(72, 51, 'User admin logged out', '2026-02-04 22:19:23', '::1'),
(73, 51, 'User admin logged in successfully', '2026-02-04 22:19:32', '::1'),
(74, 51, 'User admin logged out', '2026-02-04 22:22:01', '::1'),
(75, 52, 'User operator logged in successfully', '2026-02-04 22:22:12', '::1'),
(76, 52, 'User operator logged out', '2026-02-04 22:22:27', '::1'),
(77, 54, 'User manager logged in successfully', '2026-02-04 22:22:35', '::1'),
(78, 54, 'User manager logged out', '2026-02-04 22:22:40', '::1'),
(79, 53, 'User customer logged in successfully', '2026-02-04 22:22:48', '::1'),
(80, 53, 'User customer logged out', '2026-02-04 22:35:44', '::1'),
(81, 51, 'User admin logged in successfully', '2026-02-04 22:35:51', '::1'),
(82, 51, 'Edit form 1: Booking Lapangan', '2026-02-04 22:36:17', '::1'),
(83, 51, 'Hapus form: All Data', '2026-02-04 22:36:56', '::1'),
(84, 51, 'Hapus form: Input Data', '2026-02-04 22:37:01', '::1'),
(85, 51, 'Menambahkan form baru: Data User', '2026-02-04 22:37:14', '::1'),
(86, 51, 'Edit level 1: Admin dengan permissions', '2026-02-04 22:37:27', '::1'),
(87, 51, 'Edit form 1: Booking Lapangan', '2026-02-04 22:38:04', '::1'),
(88, 51, 'Edit form 2: List Booking', '2026-02-04 22:38:19', '::1'),
(89, 51, 'Edit form 3: Hak Akses', '2026-02-04 22:38:30', '::1'),
(90, 51, 'Edit form 14: My Logs', '2026-02-04 22:38:40', '::1'),
(91, 51, 'Edit form 15: Log Activity', '2026-02-04 22:38:52', '::1'),
(92, 51, 'User admin deleted user ID: 55', '2026-02-04 22:59:53', '::1'),
(93, 51, 'User admin logged out', '2026-02-04 23:00:16', '::1'),
(94, 56, 'User mangga logged in successfully', '2026-02-04 23:51:13', '::1'),
(95, 56, 'User mangga logged out', '2026-02-04 23:51:22', '::1'),
(96, 51, 'User admin logged in successfully', '2026-02-04 23:51:34', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `level` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`, `level`, `foto`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`, `token`, `expiry`) VALUES
(51, 'admin', 'admin@soccer.com', 'c4ca4238a0b923820dcc509a6f75849b', 1, NULL, '2026-02-02 13:31:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(52, 'operator', 'operator@soccer.com', 'c4ca4238a0b923820dcc509a6f75849b', 2, NULL, '2026-02-02 13:31:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(53, 'customer', 'customer@soccer.com', 'c4ca4238a0b923820dcc509a6f75849b', 3, NULL, '2026-02-02 13:31:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(54, 'manager', 'manager@soccer.com', 'c4ca4238a0b923820dcc509a6f75849b', 11, NULL, '2026-02-02 13:31:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(56, 'mangga', 'nami@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b', 3, NULL, '2026-02-04 23:50:32', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `id_customer` (`id_customer`),
  ADD KEY `id_lapangan` (`id_lapangan`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id_customer`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `form`
--
ALTER TABLE `form`
  ADD PRIMARY KEY (`id_form`) USING BTREE;

--
-- Indexes for table `group_form`
--
ALTER TABLE `group_form`
  ADD PRIMARY KEY (`id_form`,`id_level`) USING BTREE;

--
-- Indexes for table `hak_akses_user`
--
ALTER TABLE `hak_akses_user`
  ADD PRIMARY KEY (`id_hak_akses`) USING BTREE;

--
-- Indexes for table `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id_lapangan`) USING BTREE;

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id_level`) USING BTREE;

--
-- Indexes for table `log_activity`
--
ALTER TABLE `log_activity`
  ADD PRIMARY KEY (`id_log`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `form`
--
ALTER TABLE `form`
  MODIFY `id_form` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `hak_akses_user`
--
ALTER TABLE `hak_akses_user`
  MODIFY `id_hak_akses` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id_lapangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `id_level` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `log_activity`
--
ALTER TABLE `log_activity`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
