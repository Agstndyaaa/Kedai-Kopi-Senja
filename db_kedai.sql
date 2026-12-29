-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 29 Des 2026 pada 12.58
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
-- Database: `db_kedai`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `menu_id`, `harga_satuan`, `jumlah`, `subtotal`) VALUES
(1, 1, 2, 15000, 1, 15000),
(2, 1, 7, 22000, 1, 22000),
(3, 1, 6, 14000, 1, 14000),
(4, 2, 1, 18000, 1, 18000),
(5, 2, 8, 15000, 1, 15000),
(6, 2, 9, 25000, 1, 25000),
(7, 3, 5, 16000, 1, 16000),
(8, 3, 6, 14000, 1, 14000),
(9, 4, 3, 20000, 1, 20000),
(10, 5, 14, 20000, 2, 40000),
(11, 5, 6, 14000, 1, 14000),
(12, 5, 10, 20000, 1, 20000),
(13, 6, 3, 20000, 1, 20000),
(14, 6, 6, 14000, 1, 14000),
(15, 6, 10, 20000, 1, 20000),
(16, 7, 14, 20000, 1, 20000),
(17, 7, 13, 10000, 1, 10000),
(18, 7, 9, 25000, 1, 25000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `nama_menu` varchar(100) NOT NULL,
  `kategori` enum('Kopi','Non-Kopi','Makanan') NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `nama_menu`, `kategori`, `harga`, `stok`, `foto`) VALUES
(1, 'Kopi Susu Senja', 'Kopi', 18000, 49, 'menu_265aace453498333.jpg'),
(2, 'Americano', 'Kopi', 30000, 49, 'menu_b16c1f024612528c.jpg'),
(3, 'Cappuccino', 'Kopi', 25000, 38, 'menu_c8a13f5387695d7e.jpg'),
(4, 'Teh Tarik', 'Non-Kopi', 12000, 40, 'menu_5cbc0d0d204d9fb9.jpg'),
(5, 'Coklat Panas', 'Non-Kopi', 16000, 29, 'menu_aba611c3a89255f5.jpg'),
(6, 'Roti Bakar Coklat', 'Makanan', 14000, 21, 'menu_ec8b38ed153f452c.jpg'),
(7, 'Nasi Goreng Senja', 'Makanan', 22000, 19, 'menu_5426a0cc972e1ab3.jpg'),
(8, 'Ice Cream Matcha', 'Makanan', 15000, 99, 'menu_caf074f4fffab3ed.jpg'),
(9, 'Nasi Chicken Sambal Matah', 'Makanan', 25000, 48, 'menu_312f12fc3dd8fb8f.jpg'),
(10, 'Spageti Bolognaise', 'Makanan', 20000, 28, 'menu_cef12e2e356690a2.jpg'),
(11, 'Caramel Machiato', 'Kopi', 28000, 100, 'menu_4ae6b014d990989b.jpg'),
(12, 'Kentang Goreng', 'Makanan', 12000, 50, 'menu_a7837cad44e73e10.jpg'),
(13, 'Sosis Goreng', 'Makanan', 17000, 99, 'menu_5c90e7b623e0f23c.jpg'),
(14, 'Milk Tea', 'Non-Kopi', 20000, 97, 'menu_89e6f12233a0daef.jpg'),
(15, 'Tahu Cabai Garam', 'Makanan', 17000, 50, 'menu_858117432b3b3ed3.jpg'),
(16, 'Es Jeruk', 'Non-Kopi', 12000, 50, 'menu_3de2d6553146b130.jpg'),
(17, 'Matcha Latte', 'Non-Kopi', 25000, 30, 'menu_236f0349f5d58411.jpg'),
(18, 'Mie Ayam Pangsit', 'Makanan', 20000, 50, 'menu_6f1bd4807b48be0f.jpg'),
(19, 'Bakso', 'Makanan', 25000, 50, 'menu_45add316efb82239.jpg'),
(20, 'Air Mineral', 'Non-Kopi', 10000, 200, 'menu_2681d7b8c3ce67be.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kode_transaksi` varchar(20) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `total_bayar` int(11) NOT NULL,
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp(),
  `kasir_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `nama_pelanggan`, `total_bayar`, `tanggal_transaksi`, `kasir_id`) VALUES
(1, 'TRX-20261207-001', 'Didik', 51000, '2026-12-07 12:14:14', NULL),
(2, 'TRX-20261207-002', 'Nadiyaaa', 58000, '2026-12-07 12:17:51', NULL),
(3, 'TRX-20261207-003', 'Cici', 30000, '2026-12-07 12:21:51', NULL),
(4, 'TRX-20261207-004', 'Vestran', 20000, '2026-12-07 12:24:26', NULL),
(5, 'TRX-20261207-005', 'caca', 74000, '2026-12-07 12:46:22', NULL),
(6, 'TRX-20261222-001', 'didik', 54000, '2026-12-22 12:32:49', 3),
(7, 'TRX-20261222-002', 'nadiyaaa', 55000, '2026-12-22 12:38:10', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Owner','Admin','Kasir') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `password`, `role`) VALUES
(1, 'Pimpinan Kedai', 'owner', '$2y$10$Rxfa2wWsLOYDXluJXg4FGeBh75gm0pvPy8jFPB6WoyRxTQQdhLhj.', 'Owner'),
(2, 'Admin Kedai', 'admin', '$2y$10$6/ST1w5Zp0rvN6Ii3hOujeduhCFp.f91gxlc09R5z1C5iZs0j03yq', 'Admin'),
(3, 'Kasir Kedai', 'kasir', '$2y$10$pd1EHeEXzseuFkV5Zu1P1eUP4UEfek6I2U3KwB5zP5svArGZjEW56', 'Kasir');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_id` (`transaksi_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `fk_transaksi_kasir` (`kasir_id`);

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
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_kasir` FOREIGN KEY (`kasir_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
