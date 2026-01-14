-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 07:33 PM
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
-- Database: `galleryfoto`
--

-- --------------------------------------------------------

--
-- Table structure for table `albums`
--

CREATE TABLE `albums` (
  `AlbumID` bigint(20) UNSIGNED NOT NULL,
  `NamaAlbum` varchar(255) NOT NULL,
  `Deskripsi` text NOT NULL,
  `TanggalDibuat` date NOT NULL,
  `UserID` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `albums`
--

INSERT INTO `albums` (`AlbumID`, `NamaAlbum`, `Deskripsi`, `TanggalDibuat`, `UserID`, `created_at`, `updated_at`) VALUES
(5, 'homee', 'can we go home now? its getting late', '2026-01-14', 4, '2026-01-14 09:51:56', '2026-01-14 09:54:35'),
(6, 'aaa', 'aaee', '2026-01-14', 4, '2026-01-14 09:57:41', '2026-01-14 09:57:41'),
(8, 'rain', 'eee', '2026-01-14', 5, '2026-01-14 11:07:25', '2026-01-14 11:07:25');

-- --------------------------------------------------------

--
-- Table structure for table `fotos`
--

CREATE TABLE `fotos` (
  `FotoID` bigint(20) UNSIGNED NOT NULL,
  `JudulFoto` varchar(255) NOT NULL,
  `DeskripsiFoto` text NOT NULL,
  `TanggalUnggah` date NOT NULL,
  `LokasiFile` varchar(255) NOT NULL,
  `AlbumID` bigint(20) UNSIGNED NOT NULL,
  `UserID` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fotos`
--

INSERT INTO `fotos` (`FotoID`, `JudulFoto`, `DeskripsiFoto`, `TanggalUnggah`, `LokasiFile`, `AlbumID`, `UserID`, `created_at`, `updated_at`) VALUES
(2, 'sss', 'ssss', '2026-01-14', 'photos/1768410867_download (13).jpg', 5, 4, '2026-01-14 10:14:27', '2026-01-14 10:14:27'),
(3, 'um', 'aaaaa', '2026-01-14', 'photos/1768411693_download (13).jpg', 5, 4, '2026-01-14 10:28:14', '2026-01-14 10:34:33'),
(5, 'rainyyy', 'wew', '2026-01-14', 'photos/1768414071_download_(12).jpg', 8, 5, '2026-01-14 11:07:52', '2026-01-14 11:08:54');

-- --------------------------------------------------------

--
-- Table structure for table `komentar_fotos`
--

CREATE TABLE `komentar_fotos` (
  `KomentarID` bigint(20) UNSIGNED NOT NULL,
  `FotoID` bigint(20) UNSIGNED NOT NULL,
  `UserID` bigint(20) UNSIGNED NOT NULL,
  `IsiKomentar` text NOT NULL,
  `TanggalKomentar` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `komentar_fotos`
--

INSERT INTO `komentar_fotos` (`KomentarID`, `FotoID`, `UserID`, `IsiKomentar`, `TanggalKomentar`, `created_at`, `updated_at`) VALUES
(3, 5, 5, 'omg o.o', '2026-01-14', '2026-01-14 11:09:29', '2026-01-14 11:09:35'),
(4, 2, 4, 'll', '2026-01-14', '2026-01-14 11:10:17', '2026-01-14 11:10:17'),
(5, 5, 4, 'wow!', '2026-01-14', '2026-01-14 11:28:22', '2026-01-14 11:28:22');

-- --------------------------------------------------------

--
-- Table structure for table `like_fotos`
--

CREATE TABLE `like_fotos` (
  `LikeID` bigint(20) UNSIGNED NOT NULL,
  `FotoID` bigint(20) UNSIGNED NOT NULL,
  `UserID` bigint(20) UNSIGNED NOT NULL,
  `TanggalLike` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `like_fotos`
--

INSERT INTO `like_fotos` (`LikeID`, `FotoID`, `UserID`, `TanggalLike`, `created_at`, `updated_at`) VALUES
(1, 2, 4, '2026-01-14', '2026-01-14 10:14:40', '2026-01-14 10:14:40'),
(11, 3, 4, '2026-01-14', '2026-01-14 10:39:51', '2026-01-14 10:39:51'),
(20, 3, 5, '2026-01-14', '2026-01-14 11:05:04', '2026-01-14 11:05:04'),
(22, 2, 5, '2026-01-14', '2026-01-14 11:06:46', '2026-01-14 11:06:46'),
(25, 5, 5, '2026-01-14', '2026-01-14 11:09:18', '2026-01-14 11:09:18'),
(27, 5, 4, '2026-01-14', '2026-01-14 11:28:02', '2026-01-14 11:28:02');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '2026_01_14_054623_create_albums_table', 1),
(3, '2026_01_14_054650_create_fotos_table', 1),
(4, '2026_01_14_054716_create_komentar_fotos_table', 1),
(5, '2026_01_14_054750_create_like_fotos_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('7zLnLT0oYBl4DD7elRcrIHGgAVd7K4DlCoXNnlG1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0x6Z0JxdUV4VGtFcDZtbjR0OTU3cXdDeDRLY1N4MkVJWkNMb3dxSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1768406976),
('9M0WOgg18gxIOWgtyp3YsoReCVsUiBmKtAbHicHI', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOGlCOWQ5TmlHc29zbzZ4QUpvYWpqZlJpdUtSWlBDMVUzTzZFd0FvMCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjE6e2k6MDtzOjc6InN1Y2Nlc3MiO319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NTQ6ImxvZ2luX2dhbGxlcnlfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo0O3M6Nzoic3VjY2VzcyI7czo1MjoiUmVnaXN0cmFzaSBiZXJoYXNpbCEgU2VsYW1hdCBkYXRhbmcgZGkgR2FsbGVyeSBGb3RvLiI7fQ==', 1768408742),
('eyYsExYqr17Vlqm3PyLPYVazDUBxexAp1yBoRoI7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUkdnMGxIM3lic1VmN0NBd0VsUFlJbDllZHI4QnF6QndiZW9jR1hyTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1768407009),
('QfbZQTFrxWUqiOSwJUPjhnGjVCLH0Ehr7XUCIiKD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiSnBIdTM3ckxNc25OQWVBMGlscGptbXJwOHZ4aEhHcFdXcjVTaTU3dSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1768407360),
('TjuPb3gUW8gg1oUjX3HCgLzEytZSI95x4T6k2xkm', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3lIYWJRR2ZJMXVwNk1TMjRyaXJvVGlLNUNCNGRZblM4QTJnTktZRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1768406954),
('uVTrj60yCpXGhBhPWc8DNo9poiRq70kaGomjBvxh', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWVZJaHhBMkpsRDNsZjJwTjhiTkw3bFdyWkpYOVBPWlA3NDFOVjg1VCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9waG90b3MvNSI7czo1OiJyb3V0ZSI7czoxMToicGhvdG9zLnNob3ciO31zOjU0OiJsb2dpbl9nYWxsZXJ5XzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9', 1768415302),
('wBX0aqIbEsAhSqTUSQLB1KC5FKkeACHR8MWtRXbw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.7462', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2pPNTRIVmFKOW01R0xvaTRmZmhtTzNHYTh4M0NWaUJ0N2VUNGJNYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1768407181);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` bigint(20) UNSIGNED NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `NamaLengkap` varchar(255) NOT NULL,
  `Alamat` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserID`, `Username`, `Password`, `Email`, `NamaLengkap`, `Alamat`, `created_at`, `updated_at`) VALUES
(1, 'chelsica', '$2y$12$/QyPR23MP9apzScWIkbgoeLDbe8TNg5c0.jHC9MPOBMo7qlHdZBRa', 'chelsica@gmail.com', 'chelsica', 'a', '2026-01-14 09:11:36', '2026-01-14 09:11:36'),
(2, 'runix', '$2y$12$A4d.yKh/q.9y1o8GgjV4vOkqNDQM0qXchHer/oHUJwKEV4IMhAXai', 'runix@gmail.com', 'runix', 'a', '2026-01-14 09:20:58', '2026-01-14 09:20:58'),
(3, 'lumi', '0cad46ac316126d070bd3541c368b3d3', 'lumi@gmail.com', 'lumi', 'a', '2026-01-14 09:29:25', '2026-01-14 09:29:25'),
(4, 'monsoon', 'bb3ef7bf491cc337c3b11cd3f0e04c06', 'monsoon@gmail.com', 'monsoon', 'a', '2026-01-14 09:39:02', '2026-01-14 09:39:02'),
(5, 'rain', '11a0d406b334b40ea3eabeea4a4d7e1a', 'rain@gmail.com', 'rain', 'aaaa', '2026-01-14 10:57:48', '2026-01-14 10:57:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`AlbumID`),
  ADD KEY `albums_userid_foreign` (`UserID`);

--
-- Indexes for table `fotos`
--
ALTER TABLE `fotos`
  ADD PRIMARY KEY (`FotoID`),
  ADD KEY `fotos_albumid_foreign` (`AlbumID`),
  ADD KEY `fotos_userid_foreign` (`UserID`);

--
-- Indexes for table `komentar_fotos`
--
ALTER TABLE `komentar_fotos`
  ADD PRIMARY KEY (`KomentarID`),
  ADD KEY `komentar_fotos_fotoid_foreign` (`FotoID`),
  ADD KEY `komentar_fotos_userid_foreign` (`UserID`);

--
-- Indexes for table `like_fotos`
--
ALTER TABLE `like_fotos`
  ADD PRIMARY KEY (`LikeID`),
  ADD UNIQUE KEY `like_fotos_fotoid_userid_unique` (`FotoID`,`UserID`),
  ADD KEY `like_fotos_userid_foreign` (`UserID`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`),
  ADD UNIQUE KEY `users_email_unique` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `albums`
--
ALTER TABLE `albums`
  MODIFY `AlbumID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `fotos`
--
ALTER TABLE `fotos`
  MODIFY `FotoID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `komentar_fotos`
--
ALTER TABLE `komentar_fotos`
  MODIFY `KomentarID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `like_fotos`
--
ALTER TABLE `like_fotos`
  MODIFY `LikeID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `albums`
--
ALTER TABLE `albums`
  ADD CONSTRAINT `albums_userid_foreign` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `fotos`
--
ALTER TABLE `fotos`
  ADD CONSTRAINT `fotos_albumid_foreign` FOREIGN KEY (`AlbumID`) REFERENCES `albums` (`AlbumID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fotos_userid_foreign` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `komentar_fotos`
--
ALTER TABLE `komentar_fotos`
  ADD CONSTRAINT `komentar_fotos_fotoid_foreign` FOREIGN KEY (`FotoID`) REFERENCES `fotos` (`FotoID`) ON DELETE CASCADE,
  ADD CONSTRAINT `komentar_fotos_userid_foreign` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `like_fotos`
--
ALTER TABLE `like_fotos`
  ADD CONSTRAINT `like_fotos_fotoid_foreign` FOREIGN KEY (`FotoID`) REFERENCES `fotos` (`FotoID`) ON DELETE CASCADE,
  ADD CONSTRAINT `like_fotos_userid_foreign` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`UserID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
