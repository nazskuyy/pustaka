-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Apr 2026 pada 06.10
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pustaka`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`id`, `judul`, `penulis`, `stok`) VALUES
(5, 'aku bisa pasang  kopling supra sendiri ( for babies )', 'tidak dikenal', 49),
(6, 'kisah ambarukmo', 'amba', 5),
(7, 'kisah ambarukmo season 2', 'amba', 11),
(8, 'laut bercerita', 'Leila S. Chudori', 10),
(10, 'kitab rongawi', 'reza auditore', 90),
(18, 'madilog', 'tan malaka', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `tanggal_dikembalikan` date DEFAULT NULL,
  `denda` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `loans`
--

INSERT INTO `loans` (`id`, `student_id`, `book_id`, `tanggal_pinjam`, `tanggal_kembali`, `status`, `tanggal_dikembalikan`, `denda`) VALUES
(6, 1, 4, '2026-04-14', '2026-04-21', 'kembali', '2026-04-14', 0),
(7, 0, 0, '0000-00-00', '0000-00-00', 'dipinjam', NULL, 0),
(8, 1, 6, '2026-04-14', '2026-04-21', 'dipinjam', NULL, 0),
(9, 2, 5, '2026-04-14', '2026-04-21', 'dipinjam', NULL, 0),
(10, 1, 5, '2026-04-15', '2026-04-16', 'kembali', '2026-04-15', 0),
(11, 3, 5, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(12, 3, 7, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(13, 4, 5, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(14, 4, 7, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(15, 4, 5, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(16, 4, 5, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(17, 4, 6, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(18, 4, 5, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(19, 4, 6, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(20, 4, 7, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(21, 7, 6, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(22, 4, 5, '2026-04-15', '2026-04-16', 'kembali', '2026-04-15', 0),
(23, 4, 8, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(24, 4, 7, '2026-04-01', '2026-04-06', 'kembali', '2026-04-15', 9000),
(25, 4, 8, '2026-04-15', '2026-04-22', 'kembali', '2026-04-15', 0),
(26, 7, 8, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(27, 7, 10, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(28, 7, 10, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(29, 8, 5, '2026-04-12', '2026-04-16', 'kembali', '2026-04-16', 0),
(30, 7, 7, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(31, 7, 5, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(32, 7, 8, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(33, 7, 10, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(34, 7, 8, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(35, 7, 5, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(36, 7, 7, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(37, 7, 8, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(38, 7, 10, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(39, 7, 10, '2026-04-16', '2026-04-23', 'kembali', '2026-04-16', 0),
(40, 4, 5, '2026-04-01', '2026-04-07', 'kembali', '2026-04-16', 9000),
(41, 7, 10, '2026-04-17', '2026-04-24', 'kembali', '2026-04-17', 0),
(42, 7, 10, '2026-04-17', '2026-04-24', 'kembali', '2026-04-17', 0),
(43, 7, 8, '2026-04-17', '2026-04-24', 'kembali', '2026-04-17', 0),
(44, 7, 8, '2026-04-17', '2026-04-24', 'kembali', '2026-04-17', 0),
(45, 7, 8, '2026-04-17', '2026-04-24', 'kembali', '2026-04-17', 0),
(46, 7, 10, '2026-04-17', '2026-04-24', 'kembali', '2026-04-17', 0),
(47, 7, 8, '2026-04-17', '2026-04-24', 'kembali', '2026-04-17', 0),
(48, 4, 6, '2026-04-16', '2026-04-17', 'kembali', '2026-04-17', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nis` varchar(50) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `students`
--

INSERT INTO `students` (`id`, `nama`, `nis`, `kelas`) VALUES
(4, 'lionel messi andreas', '007765', 'xii'),
(7, 'nazar', '00876', 'xii'),
(8, 'cristiano ronaldo do santos aveiro', '224243', 'xii'),
(16, 'agus', '2132413', 'xii');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `student_id`) VALUES
(1, 'admin', '123', 'admin', NULL),
(13, 'messi', 'messi5', 'siswa', 4),
(16, 'nazar', 'nazar123', 'siswa', 7),
(17, 'ronaldo', '777', 'siswa', 8),
(25, 'agus', '123456', 'siswa', 16);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`);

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
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT untuk tabel `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
