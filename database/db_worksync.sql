-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 05:37 PM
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
-- Database: `db_worksync`
--

-- --------------------------------------------------------

--
-- Table structure for table `divisi`
--

CREATE TABLE `divisi` (
  `id_divisi` int(11) NOT NULL,
  `nama_divisi` varchar(100) NOT NULL,
  `id_penanggung_jawab` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `divisi`
--

INSERT INTO `divisi` (`id_divisi`, `nama_divisi`, `id_penanggung_jawab`, `created_at`) VALUES
(1, 'Research and Development', 4, '2026-12-16 00:27:34');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `id_divisi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `id_divisi`) VALUES
(1, 'Pengembangan Sistem', NULL),
(2, 'Dokumentasi & Laporan', NULL),
(3, 'Brainstorming Product', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_tugas` int(11) DEFAULT NULL,
  `judul` varchar(120) NOT NULL,
  `pesan` text NOT NULL,
  `tipe` enum('info','revisi','acc') NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengumpulan_tugas`
--

CREATE TABLE `pengumpulan_tugas` (
  `id_pengumpulan` int(11) NOT NULL,
  `id_tugas` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `catatan_kerja` text DEFAULT NULL,
  `feedback_review` text DEFAULT NULL,
  `status_review` enum('menunggu','revisi','disetujui') NOT NULL DEFAULT 'menunggu',
  `tgl_upload` datetime DEFAULT current_timestamp(),
  `tgl_review` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumpulan_tugas`
--

INSERT INTO `pengumpulan_tugas` (`id_pengumpulan`, `id_tugas`, `id_user`, `nama_file`, `catatan_kerja`, `feedback_review`, `status_review`, `tgl_upload`, `tgl_review`) VALUES
(1, 2, 2, '1796780012_881d7c40e976aa60dcea.pdf', 'mengerjakan 5 tabel', 'kurang euy', 'revisi', '2026-12-09 01:33:32', '2026-12-09 01:34:36'),
(2, 2, 2, '1796780143_431c1c83c3835492dc17.pdf', 'revisi pengerjaan sebelumnya', NULL, 'menunggu', '2026-12-09 01:35:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_status`
--

CREATE TABLE `riwayat_status` (
  `id_riwayat` int(11) NOT NULL,
  `id_tugas` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `status_lama` varchar(20) DEFAULT NULL,
  `status_baru` varchar(20) NOT NULL,
  `tanggal_perubahan` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `riwayat_status`
--

INSERT INTO `riwayat_status` (`id_riwayat`, `id_tugas`, `id_user`, `status_lama`, `status_baru`, `tanggal_perubahan`) VALUES
(1, 1, 1, NULL, 'belum', '2026-11-25 08:16:47'),
(2, 1, 2, 'belum', 'proses', '2026-11-25 08:16:47'),
(3, 1, 1, NULL, 'belum', '2026-11-25 08:44:46'),
(4, 1, 2, 'belum', 'proses', '2026-11-25 08:44:46'),
(5, 1, 2, 'proses', 'selesai', '2026-12-02 19:17:53'),
(6, 2, 1, NULL, 'belum', '2026-12-09 01:29:04'),
(7, 3, 1, NULL, 'belum', '2026-12-09 01:31:18'),
(8, 2, 2, 'belum', 'menunggu_review', '2026-12-09 01:33:32'),
(9, 2, 1, 'menunggu_review', 'revisi', '2026-12-09 01:34:37'),
(10, 2, 2, 'revisi', 'menunggu_review', '2026-12-09 01:35:44');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id_role` int(11) NOT NULL,
  `nama_role` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id_role`, `nama_role`, `deskripsi`) VALUES
(1, 'Admin', 'Mengelola seluruh data dan pengguna'),
(2, 'Anggota', 'Melaksanakan tugas yang diberikan'),
(3, 'Penanggung Jawab', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id_tugas` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `id_divisi` int(11) DEFAULT NULL,
  `id_pembuat` int(11) NOT NULL,
  `id_pelaksana` int(11) DEFAULT NULL,
  `id_penanggung_jawab` int(11) DEFAULT NULL,
  `deadline` date NOT NULL,
  `prioritas` enum('rendah','sedang','tinggi') NOT NULL DEFAULT 'sedang',
  `status` enum('belum','proses','menunggu_review','revisi','selesai') NOT NULL DEFAULT 'belum',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tugas`
--

INSERT INTO `tugas` (`id_tugas`, `judul`, `deskripsi`, `id_kategori`, `id_divisi`, `id_pembuat`, `id_pelaksana`, `id_penanggung_jawab`, `deadline`, `prioritas`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Membuat Fitur Login & Role Filter', 'Implementasi autentikasi pengguna dan pembatasan akses Admin/Anggota.', 1, NULL, 1, NULL, 2, '2026-12-02', 'tinggi', 'selesai', '2026-11-25 08:16:47', '2026-12-02 12:17:53'),
(2, 'membuat dashboard ', '', 1, NULL, 1, 2, 1, '2026-12-21', 'sedang', 'menunggu_review', '2026-12-09 08:29:04', '2026-12-09 08:35:43'),
(3, 'membuat database', '', 1, NULL, 1, 3, 2, '2026-12-30', 'tinggi', 'belum', '2026-12-09 08:31:18', '2026-12-09 08:31:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_divisi` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `id_divisi`, `created_at`) VALUES
(1, 'Admin WorkSync', 'admin@worksync.test', '$2y$10$3yAyXvNxzgesNG3eQiMaXeWgpnU1b9CQLGS5atOXDrcvXkgWFqufu', NULL, '2026-11-25 08:02:14'),
(2, 'Dina Camelia', 'dina@worksync.test', '$2y$10$wI59GDVECrg8OCl7/q5QsutAIkO3uj.o60BkaHOFFow2AQNVQoWjG', NULL, '2026-11-25 08:02:14'),
(3, 'AA Rangga', 'rangga@worksync.test', '$2y$10$lJMnMJII2o5sU/BUM6K4Gu1RSEos7zehBSN0dt3zJPUTPQ48st43m', NULL, '2026-12-09 01:29:48'),
(4, 'evelin', 'evelin@worksync.test', '$2y$10$3e5K9mLSmQ91s8.GKAwGtOvfpNOq0YrB/X9GDajx/AF4lpCQXPB5O', 1, '2026-12-15 17:26:04'),
(5, 'ketut', 'ketut@worksync.test', '$2y$10$hLbkxiD40M0JqzAQWRnIsuj42osBVG/GjEwLdSQrjP2oF9Hk2gCpS', 1, '2026-12-15 17:27:54');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id_user` int(11) NOT NULL,
  `id_role` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id_user`, `id_role`) VALUES
(1, 1),
(2, 2),
(3, 2),
(4, 3),
(5, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`id_divisi`),
  ADD KEY `fk_divisi_pj` (`id_penanggung_jawab`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD KEY `fk_kategori_divisi` (`id_divisi`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `fk_notif_user` (`id_user`),
  ADD KEY `fk_notif_tugas` (`id_tugas`);

--
-- Indexes for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  ADD PRIMARY KEY (`id_pengumpulan`),
  ADD KEY `fk_pengumpulan_tugas` (`id_tugas`),
  ADD KEY `fk_pengumpulan_user` (`id_user`);

--
-- Indexes for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_tugas` (`id_tugas`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_role`),
  ADD UNIQUE KEY `nama_role` (`nama_role`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id_tugas`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_pembuat` (`id_pembuat`),
  ADD KEY `id_penanggung_jawab` (`id_penanggung_jawab`),
  ADD KEY `fk_tugas_pelaksana` (`id_pelaksana`),
  ADD KEY `fk_tugas_divisi` (`id_divisi`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_divisi` (`id_divisi`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id_user`,`id_role`),
  ADD KEY `id_role` (`id_role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `divisi`
--
ALTER TABLE `divisi`
  MODIFY `id_divisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  MODIFY `id_pengumpulan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id_tugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `divisi`
--
ALTER TABLE `divisi`
  ADD CONSTRAINT `fk_divisi_pj` FOREIGN KEY (`id_penanggung_jawab`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `kategori`
--
ALTER TABLE `kategori`
  ADD CONSTRAINT `fk_kategori_divisi` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id_divisi`) ON DELETE CASCADE;

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `fk_notif_tugas` FOREIGN KEY (`id_tugas`) REFERENCES `tugas` (`id_tugas`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  ADD CONSTRAINT `fk_pengumpulan_tugas` FOREIGN KEY (`id_tugas`) REFERENCES `tugas` (`id_tugas`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pengumpulan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `riwayat_status`
--
ALTER TABLE `riwayat_status`
  ADD CONSTRAINT `riwayat_status_ibfk_1` FOREIGN KEY (`id_tugas`) REFERENCES `tugas` (`id_tugas`) ON DELETE CASCADE,
  ADD CONSTRAINT `riwayat_status_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `fk_tugas_divisi` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id_divisi`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tugas_pelaksana` FOREIGN KEY (`id_pelaksana`) REFERENCES `users` (`id_user`) ON DELETE SET NULL,
  ADD CONSTRAINT `tugas_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE SET NULL,
  ADD CONSTRAINT `tugas_ibfk_2` FOREIGN KEY (`id_pembuat`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `tugas_ibfk_3` FOREIGN KEY (`id_penanggung_jawab`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_divisi` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id_divisi`) ON DELETE SET NULL;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
