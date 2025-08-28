-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 25 Apr 2025 pada 10.28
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
-- Database: `waspas`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `waspas_alternatives`
--

CREATE TABLE `waspas_alternatives` (
  `id_alternative` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `waspas_alternatives`
--

INSERT INTO `waspas_alternatives` (`id_alternative`, `name`) VALUES
(1, 'SVRXMugiwara'),
(2, 'SuperBoy'),
(3, 'DeBay'),
(4, 'Monex'),
(5, 'Nob7z'),
(6, 'AEL969'),
(7, 'Xiper'),
(8, 'AERafiq'),
(9, 'RevZzA7x');

-- --------------------------------------------------------

--
-- Struktur dari tabel `waspas_criterias`
--

CREATE TABLE `waspas_criterias` (
  `id_criteria` tinyint(3) UNSIGNED NOT NULL,
  `criteria` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `weight` float NOT NULL,
  `attribute` enum('benefit','cost') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `waspas_criterias`
--

INSERT INTO `waspas_criterias` (`id_criteria`, `criteria`, `description`, `weight`, `attribute`) VALUES
(1, 'KDA (Kill/Death/Assist)', '>7 memiliki nilai = 3.\r\n5 - 7 memiliki nilai = 2.\r\n< 5 memiliki nilai = 1.', 0.3, 'benefit'),
(2, 'Pengalaman Turnamen', '> 10 memiliki nilai = 3.\r\n5 - 10 memiliki nilai = 2.\r\n< 5 memiliki nilai = 1.\r\n', 0.25, 'benefit'),
(3, 'Rank Season Terakhir', '>Ace memiliki nilai = 3.\r\nDiamond - Crown memiliki nilai = 2.\r\n<Platinum memiliki nilai = 1.', 0.2, 'benefit'),
(4, 'Jumlah Match (pertandingan) Rank Terakhir', '>500 memiliki nilai = 3.\r\n300 - 500 memiliki nilai = 2.\r\n<300 memiliki nilai = 1.', 0.25, 'benefit');

-- --------------------------------------------------------

--
-- Struktur dari tabel `waspas_evaluations`
--

CREATE TABLE `waspas_evaluations` (
  `id_alternative` smallint(5) UNSIGNED NOT NULL,
  `id_criteria` tinyint(3) UNSIGNED NOT NULL,
  `value` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `waspas_evaluations`
--

INSERT INTO `waspas_evaluations` (`id_alternative`, `id_criteria`, `value`) VALUES
(1, 1, 3),
(1, 2, 2),
(1, 3, 3),
(1, 4, 1),
(2, 1, 2),
(2, 2, 2),
(2, 3, 3),
(2, 4, 1),
(3, 1, 2),
(3, 2, 3),
(3, 3, 2),
(3, 4, 1),
(4, 1, 1),
(4, 2, 1),
(4, 3, 3),
(4, 4, 2),
(5, 1, 2),
(5, 2, 3),
(5, 3, 3),
(5, 4, 3),
(6, 1, 2),
(6, 2, 2),
(6, 3, 2),
(6, 4, 2),
(7, 1, 1),
(7, 2, 3),
(7, 3, 3),
(7, 4, 3),
(8, 1, 3),
(8, 2, 3),
(8, 3, 3),
(8, 4, 1),
(9, 1, 1),
(9, 2, 3),
(9, 3, 3),
(9, 4, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `waspas_laporan`
--

CREATE TABLE `waspas_laporan` (
  `id_report` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `final_score` decimal(10,6) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `id_alternative` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `waspas_laporan`
--

INSERT INTO `waspas_laporan` (`id_report`, `nama`, `final_score`, `created_at`, `id_alternative`) VALUES
(64, 'SVRXMugiwara', 0.718300, '2025-04-25 15:27:00', 1),
(65, 'SuperBoy', 0.629000, '2025-04-25 15:27:00', 2),
(66, 'DeBay', 0.643600, '2025-04-25 15:27:00', 3),
(67, 'Monex', 0.521900, '2025-04-25 15:27:00', 4),
(68, 'Nob7z', 0.892800, '2025-04-25 15:27:00', 5),
(69, 'AEL969', 0.666700, '2025-04-25 15:27:00', 6),
(70, 'Xiper', 0.759600, '2025-04-25 15:27:00', 7),
(71, 'AERafiq', 0.796600, '2025-04-25 15:27:00', 8),
(72, 'RevZzA7x', 0.683300, '2025-04-25 15:27:00', 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `waspas_results`
--

CREATE TABLE `waspas_results` (
  `id_result` int(11) NOT NULL,
  `id_alternative` int(10) UNSIGNED NOT NULL,
  `q1_score` decimal(10,6) DEFAULT NULL,
  `q2_score` decimal(10,6) DEFAULT NULL,
  `final_score` decimal(10,6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `waspas_results`
--

INSERT INTO `waspas_results` (`id_result`, `id_alternative`, `q1_score`, `q2_score`, `final_score`) VALUES
(65, 1, 0.750000, 0.686600, 0.718300),
(66, 2, 0.650000, 0.608000, 0.629000),
(67, 3, 0.666700, 0.620400, 0.643600),
(68, 4, 0.550000, 0.493800, 0.521900),
(69, 5, 0.900000, 0.885500, 0.892800),
(70, 6, 0.666700, 0.666700, 0.666700),
(71, 7, 0.800000, 0.719200, 0.759600),
(72, 8, 0.833300, 0.759800, 0.796600),
(73, 9, 0.716700, 0.649900, 0.683300);

-- --------------------------------------------------------

--
-- Struktur dari tabel `waspas_subcriterias`
--

CREATE TABLE `waspas_subcriterias` (
  `id_sub_kriteria` int(11) NOT NULL,
  `id_kriteria` tinyint(3) UNSIGNED NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `waspas_subcriterias`
--

INSERT INTO `waspas_subcriterias` (`id_sub_kriteria`, `id_kriteria`, `nama`, `nilai`) VALUES
(28, 1, '> 7', 3),
(29, 1, '5 - 6', 2),
(30, 1, '< 5', 1),
(31, 2, '> 10', 3),
(32, 2, '5 - 9', 2),
(33, 2, '< 5', 1),
(34, 3, 'Ace - Conqueror', 3),
(35, 3, 'Diamond - Crown', 2),
(36, 3, '< Platinum', 1),
(37, 4, '> 500', 3),
(38, 4, '300 - 500', 2),
(39, 4, '< 300', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `waspas_users`
--

CREATE TABLE `waspas_users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(150) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `waspas_users`
--

INSERT INTO `waspas_users` (`id_user`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$zsD581zLeeKr6.nghaPR.ubrVJB1meu.aXQgzzoOB1l50/C5ZIp52', 'admin'),
(2, 'user', '$2y$10$KLt.Zkv9JjzRgsxUENA7CucCOF522zW5GPnJ4Kym6vghTYd2v9a7C', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `waspas_alternatives`
--
ALTER TABLE `waspas_alternatives`
  ADD PRIMARY KEY (`id_alternative`);

--
-- Indeks untuk tabel `waspas_criterias`
--
ALTER TABLE `waspas_criterias`
  ADD PRIMARY KEY (`id_criteria`);

--
-- Indeks untuk tabel `waspas_evaluations`
--
ALTER TABLE `waspas_evaluations`
  ADD PRIMARY KEY (`id_alternative`,`id_criteria`),
  ADD UNIQUE KEY `id_alternative` (`id_alternative`,`id_criteria`);

--
-- Indeks untuk tabel `waspas_laporan`
--
ALTER TABLE `waspas_laporan`
  ADD PRIMARY KEY (`id_report`),
  ADD UNIQUE KEY `id_alternative` (`id_alternative`);

--
-- Indeks untuk tabel `waspas_results`
--
ALTER TABLE `waspas_results`
  ADD PRIMARY KEY (`id_result`),
  ADD KEY `id_alternative` (`id_alternative`);

--
-- Indeks untuk tabel `waspas_subcriterias`
--
ALTER TABLE `waspas_subcriterias`
  ADD PRIMARY KEY (`id_sub_kriteria`),
  ADD KEY `id_kriteria` (`id_kriteria`);

--
-- Indeks untuk tabel `waspas_users`
--
ALTER TABLE `waspas_users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `waspas_alternatives`
--
ALTER TABLE `waspas_alternatives`
  MODIFY `id_alternative` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `waspas_criterias`
--
ALTER TABLE `waspas_criterias`
  MODIFY `id_criteria` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `waspas_laporan`
--
ALTER TABLE `waspas_laporan`
  MODIFY `id_report` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT untuk tabel `waspas_results`
--
ALTER TABLE `waspas_results`
  MODIFY `id_result` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT untuk tabel `waspas_subcriterias`
--
ALTER TABLE `waspas_subcriterias`
  MODIFY `id_sub_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `waspas_users`
--
ALTER TABLE `waspas_users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `waspas_results`
--
ALTER TABLE `waspas_results`
  ADD CONSTRAINT `waspas_results_ibfk_1` FOREIGN KEY (`id_alternative`) REFERENCES `waspas_alternatives` (`id_alternative`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `waspas_subcriterias`
--
ALTER TABLE `waspas_subcriterias`
  ADD CONSTRAINT `waspas_subcriterias_ibfk_1` FOREIGN KEY (`id_kriteria`) REFERENCES `waspas_criterias` (`id_criteria`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
