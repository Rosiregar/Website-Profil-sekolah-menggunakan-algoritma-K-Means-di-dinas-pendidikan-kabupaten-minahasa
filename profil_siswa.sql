-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2025 at 06:07 AM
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
-- Database: `profil_siswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_sekolah` varchar(64) DEFAULT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `nama_sekolah` varchar(191) NOT NULL,
  `jenjang` varchar(20) DEFAULT '',
  `status` varchar(20) DEFAULT '',
  `siswa` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `guru_l` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `guru_p` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `id_sekolah`, `kecamatan`, `nama_sekolah`, `jenjang`, `status`, `siswa`, `guru_l`, `guru_p`, `created_at`) VALUES
(1, '1', 'TONDANO BARAT', 'SD INPRES MASARANG', 'SD', 'negeri', 350, 12, 10, '2025-11-05 13:22:22'),
(2, '2', 'TONDANO BARAT', 'SD NEGERI 4 TONDANO', 'SD', 'negeri', 420, 15, 13, '2025-11-05 13:22:22'),
(3, '3', 'TONDANO BARAT', 'SD NEGERI 8 TONDANO', 'SD', 'negeri', 201, 23, 10, '2025-11-05 13:22:22'),
(4, '4', 'TONDANO BARAT', 'SD INPRES TUUTU', 'SD', 'negeri', 201, 23, 10, '2025-11-05 13:22:22'),
(5, '5', 'TONDANO BARAT', 'SD INPRES ROONG', 'SD', 'negeri', 441, 17, 1, '2025-11-05 13:22:22'),
(6, '6', 'TONDANO BARAT', 'SD NEGERI 2 TONDANO', 'SD', 'negeri', 398, 13, 3, '2025-11-05 13:22:22'),
(7, '7', 'TONDANO BARAT', 'SD INPRES REREWOKAN', 'SD', 'negeri', 566, 19, 6, '2025-11-05 13:22:22'),
(8, '8', 'TONDANO BARAT', 'SD GMIM 1 TONDANO', 'SD', 'swasta', 785, 4, 43, '2025-11-05 13:22:22'),
(9, '9', 'TONDANO BARAT', 'SD GMIM 2 TONDANO', 'SD', 'swasta', 446, 14, 14, '2025-11-05 13:22:22'),
(10, '10', 'TONDANO BARAT', 'SD GMIM 4 TONDANO', 'SD', 'swasta', 748, 20, 10, '2025-11-05 13:22:22'),
(11, '11', 'TONDANO BARAT', 'SD KATOLIK TONDANO', 'SD', 'swasta', 563, 1, 35, '2025-11-05 13:22:22'),
(12, '12', 'TONDANO BARAT', 'SD ADVENT TONDANO', 'SD', 'swasta', 403, 6, 17, '2025-11-05 13:22:22'),
(13, '13', 'TONDANO BARAT', 'SD GP BEREA TONDANO', 'SD', 'swasta', 667, 23, 25, '2025-11-05 13:22:23'),
(14, '14', 'TONDANO BARAT', 'SD FAITH BAPTIST', 'SD', 'swasta', 249, 15, 1, '2025-11-05 13:22:23'),
(15, '15', 'TONDANO BARAT', 'SD STELLAR SCHOOL', 'SD', 'swasta', 585, 8, 27, '2025-11-05 13:22:23'),
(16, '16', 'TONDANO BARAT', 'SMP NEGERI 2 TONDANO', 'SMP', 'negeri', 191, 4, 4, '2025-11-05 13:22:23'),
(17, '17', 'TONDANO BARAT', 'SMP NEGERI 4 TONDANO', 'SMP', 'negeri', 556, 2, 33, '2025-11-05 13:22:23'),
(18, '18', 'TONDANO BARAT', 'SMP NEGERI 9 SATAP TONDANO', 'SMP', 'negeri', 287, 5, 18, '2025-11-05 13:22:23'),
(19, '19', 'TONDANO BARAT', 'SMP GPDI BEREA TONDANO', 'SMP', 'swasta', 243, 2, 11, '2025-11-05 13:22:23'),
(20, '20', 'TONDANO BARAT', 'SMP ADVENT TONDANO', 'SMP', 'swasta', 534, 25, 4, '2025-11-05 13:22:23'),
(21, '21', 'TONDANO BARAT', 'SMP KATOLIK ROSDEL TONDANO', 'SMP', 'swasta', 463, 12, 24, '2025-11-05 13:22:23'),
(22, '22', 'TONDANO TIMUR', 'SD NEGERI 1 TONDANO', 'SD', 'negeri', 473, 9, 21, '2025-11-05 13:22:23'),
(23, '23', 'TONDANO TIMUR', 'SD NEGERI 6 TONDANO', 'SD', 'negeri', 313, 16, 2, '2025-11-05 13:22:23'),
(24, '24', 'TONDANO TIMUR', 'SD INPRES KINIAR', 'SD', 'negeri', 767, 34, 3, '2025-11-05 13:22:23'),
(25, '25', 'TONDANO TIMUR', 'SD INPRES LININGAAN', 'SD', 'negeri', 798, 32, 5, '2025-11-05 13:22:23'),
(26, '26', 'TONDANO TIMUR', 'SD INPRES MAKALONSOUW', 'SD', 'negeri', 659, 11, 26, '2025-11-05 13:22:23'),
(27, '27', 'TONDANO TIMUR', 'SD INPRES RANOWANGKO', 'SD', 'negeri', 763, 5, 36, '2025-11-05 13:22:23'),
(28, '28', 'TONDANO TIMUR', 'SD INPRES LUAAN', 'SD', 'negeri', 673, 43, 14, '2025-11-05 13:22:23'),
(29, '29', 'TONDANO TIMUR', 'SD INPRES PAPAKELAN', 'SD', 'negeri', 334, 11, 6, '2025-11-05 13:22:23'),
(30, '30', 'TONDANO TIMUR', 'SD GMIM 3 TONDANO', 'SD', 'swasta', 704, 24, 5, '2025-11-05 13:22:23'),
(31, '31', 'TONDANO TIMUR', 'SD GMIM 5 TONDANO', 'SD', 'swasta', 451, 13, 14, '2025-11-05 13:22:23'),
(32, '32', 'TONDANO TIMUR', 'SD GMIM PAPAKELAN', 'SD', 'swasta', 447, 9, 19, '2025-11-05 13:22:23'),
(33, '33', 'TONDANO TIMUR', 'SMP KRISTEN TONDANO', 'SMP', 'swasta', 374, 5, 12, '2025-11-05 13:22:23'),
(34, '34', 'TONDANO TIMUR', 'SMP NEGERI 7 TONDANO', 'SMP', 'negeri', 471, 19, 15, '2025-11-05 13:22:23'),
(35, '35', 'TONDANO TIMUR', 'SMP NEGERI 5 TONDANO', 'SMP', 'negeri', 759, 17, 26, '2025-11-05 13:22:23'),
(36, '36', 'TONDANO TIMUR', 'SMP NEGERI 6 TONDANO', 'SMP', 'negeri', 315, 19, 1, '2025-11-05 13:22:23'),
(37, '37', 'TONDANO TIMUR', 'SMP NEGERI 1 TONDANO', 'SMP', 'negeri', 241, 6, 7, '2025-11-05 13:22:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `created_at`) VALUES
(1, 'Administrator', 'admin@example.com', '$2y$10$xaHkJhRvg7b7QeQ.VyAbxOYjBToo0jvElo/.EBB3gyrDsDna1.c9Ba', '2025-11-05 12:43:03'),
(2, 'admin', 'admin@admin.com', 'admin', '2025-11-05 12:43:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_schools_kec_nama` (`kecamatan`,`nama_sekolah`),
  ADD KEY `idx_schools_kecamatan` (`kecamatan`),
  ADD KEY `idx_schools_nama` (`nama_sekolah`),
  ADD KEY `idx_schools_id_sekolah` (`id_sekolah`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
