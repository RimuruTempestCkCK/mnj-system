-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Apr 2026 pada 15.31
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laporan_harian`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_editor`
--

CREATE TABLE `laporan_editor` (
  `id` int(10) UNSIGNED NOT NULL,
  `laporan_id` int(10) UNSIGNED NOT NULL,
  `nama_editor` varchar(100) NOT NULL,
  `staff_key` varchar(50) NOT NULL,
  `urutan` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `tugas` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan_editor`
--

INSERT INTO `laporan_editor` (`id`, `laporan_id`, `nama_editor`, `staff_key`, `urutan`, `tugas`, `created_at`) VALUES
(5, 1, 'Dhea', 'mimi', 1, 'Lorem', '2026-04-11 10:46:33'),
(6, 1, 'Dila', 'ulya', 1, 'Lorwem', '2026-04-11 10:46:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_harian`
--

CREATE TABLE `laporan_harian` (
  `id` int(10) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `hari` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan_harian`
--

INSERT INTO `laporan_harian` (`id`, `tanggal`, `hari`, `created_at`, `updated_at`) VALUES
(1, '2026-04-11', 'Senin', '2026-04-11 09:53:11', '2026-04-11 09:53:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_marketing`
--

CREATE TABLE `laporan_marketing` (
  `id` int(10) UNSIGNED NOT NULL,
  `laporan_id` int(10) UNSIGNED NOT NULL,
  `nama_staff` varchar(100) NOT NULL,
  `label` varchar(100) NOT NULL,
  `revenue` bigint(20) DEFAULT NULL,
  `invite` int(11) DEFAULT NULL,
  `bablast` int(11) DEFAULT NULL,
  `issn_free` int(11) DEFAULT NULL,
  `share_fb_grup` int(11) DEFAULT NULL,
  `share_fb_story` int(11) DEFAULT NULL,
  `share_feed_fb` int(11) DEFAULT NULL,
  `share_tiktok` int(11) DEFAULT NULL,
  `share_ig_story` int(11) DEFAULT NULL,
  `share_feed_ig` int(11) DEFAULT NULL,
  `share_wag` int(11) DEFAULT NULL,
  `share_story_wa` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan_marketing`
--

INSERT INTO `laporan_marketing` (`id`, `laporan_id`, `nama_staff`, `label`, `revenue`, `invite`, `bablast`, `issn_free`, `share_fb_grup`, `share_fb_story`, `share_feed_fb`, `share_tiktok`, `share_ig_story`, `share_feed_ig`, `share_wag`, `share_story_wa`, `created_at`) VALUES
(19, 1, 'mimi', 'Mimi - SII', 99999, 5, 5, 12, 52, 122, 21, 80, 51, 72, 61, 21, '2026-04-11 10:46:33'),
(20, 1, 'ulya', 'Ulya - Submit', 99999, 13, 21, 12, 10, 122, 34, 11, 15, 10, 21, 5, '2026-04-11 10:46:33'),
(21, 1, 'sarianti', 'Sarianti - Nexus', 99999, 65, 95, 112, 17, 85, 22, 121, 17, 94, 5, 151, '2026-04-11 10:46:33'),
(22, 1, 'windi', 'Windi - Felicia', 99999, 34, 122, 131, 72, 70, 13, 90, 72, 12, 11, 22, '2026-04-11 10:46:33'),
(23, 1, 'mila', 'Mila - Simu', 99999, 31, 354, 88, 64, 21, 5, 12, 66, 687, 78, 12, '2026-04-11 10:46:33'),
(24, 1, 'nala', 'Nala / PBI', 99999, 12, 12, 56, 50, 15, 6, 1000, 30, 16, 15, 45, '2026-04-11 10:46:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan_penjualan`
--

CREATE TABLE `laporan_penjualan` (
  `id` int(10) UNSIGNED NOT NULL,
  `laporan_id` int(10) UNSIGNED NOT NULL,
  `urutan` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `perusahaan` varchar(100) NOT NULL,
  `nett_profit` bigint(20) DEFAULT NULL,
  `buku_cetak` bigint(20) DEFAULT NULL,
  `buku_50pct` bigint(20) DEFAULT NULL COMMENT '50% dari buku cetak jika ada',
  `revenue` bigint(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan_penjualan`
--

INSERT INTO `laporan_penjualan` (`id`, `laporan_id`, `urutan`, `perusahaan`, `nett_profit`, `buku_cetak`, `buku_50pct`, `revenue`, `created_at`) VALUES
(28, 1, 1, 'Bravo Press', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33'),
(29, 1, 2, 'PBI', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33'),
(30, 1, 3, 'LEI', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33'),
(31, 1, 4, 'Gemilang', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33'),
(32, 1, 5, 'DPB', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33'),
(33, 1, 6, 'Langsung Terbit', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33'),
(34, 1, 7, 'Luminary Press', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33'),
(35, 1, 8, 'Nulis Hemat', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33'),
(36, 1, 9, 'Menara', 99999, 99999, 99999, 99999, '2026-04-11 10:46:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$qAqGx.4wO0z5lPRTgIONie3g93doai8o1a2k0YfD43b0IzYwZIC12', 'Administrator', 'admin', '2026-04-11 10:25:52', '2026-04-11 10:31:40');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_summary_harian`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_summary_harian` (
`id` int(10) unsigned
,`tanggal` date
,`hari` varchar(20)
,`total_nett` decimal(41,0)
,`total_revenue` decimal(41,0)
,`total_invite` decimal(32,0)
,`total_bablast` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_summary_harian`
--
DROP TABLE IF EXISTS `v_summary_harian`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_summary_harian`  AS SELECT `lh`.`id` AS `id`, `lh`.`tanggal` AS `tanggal`, `lh`.`hari` AS `hari`, coalesce(sum(`lp`.`nett_profit`),0) AS `total_nett`, coalesce(sum(`lp`.`revenue`),0) AS `total_revenue`, coalesce(sum(`lm`.`invite`),0) AS `total_invite`, coalesce(sum(`lm`.`bablast`),0) AS `total_bablast` FROM ((`laporan_harian` `lh` left join `laporan_penjualan` `lp` on(`lp`.`laporan_id` = `lh`.`id`)) left join `laporan_marketing` `lm` on(`lm`.`laporan_id` = `lh`.`id`)) GROUP BY `lh`.`id`, `lh`.`tanggal`, `lh`.`hari` ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `laporan_editor`
--
ALTER TABLE `laporan_editor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_id` (`laporan_id`);

--
-- Indeks untuk tabel `laporan_harian`
--
ALTER TABLE `laporan_harian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tanggal` (`tanggal`);

--
-- Indeks untuk tabel `laporan_marketing`
--
ALTER TABLE `laporan_marketing`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_id` (`laporan_id`);

--
-- Indeks untuk tabel `laporan_penjualan`
--
ALTER TABLE `laporan_penjualan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_id` (`laporan_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `laporan_editor`
--
ALTER TABLE `laporan_editor`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `laporan_harian`
--
ALTER TABLE `laporan_harian`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `laporan_marketing`
--
ALTER TABLE `laporan_marketing`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `laporan_penjualan`
--
ALTER TABLE `laporan_penjualan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `laporan_editor`
--
ALTER TABLE `laporan_editor`
  ADD CONSTRAINT `laporan_editor_ibfk_1` FOREIGN KEY (`laporan_id`) REFERENCES `laporan_harian` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `laporan_marketing`
--
ALTER TABLE `laporan_marketing`
  ADD CONSTRAINT `laporan_marketing_ibfk_1` FOREIGN KEY (`laporan_id`) REFERENCES `laporan_harian` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `laporan_penjualan`
--
ALTER TABLE `laporan_penjualan`
  ADD CONSTRAINT `laporan_penjualan_ibfk_1` FOREIGN KEY (`laporan_id`) REFERENCES `laporan_harian` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
