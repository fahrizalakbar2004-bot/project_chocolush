-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Nov 2026 pada 07.53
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
-- Database: `chocolush`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `blog_berita`
--

CREATE TABLE `blog_berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `kategori` varchar(100) NOT NULL DEFAULT 'Artikel',
  `ringkasan` text DEFAULT NULL,
  `isi` longtext DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `tanggal_publikasi` datetime DEFAULT current_timestamp(),
  `status` enum('Draft','Terbit') NOT NULL DEFAULT 'Draft'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `blog_berita`
--

INSERT INTO `blog_berita` (`id`, `judul`, `kategori`, `ringkasan`, `isi`, `gambar`, `tanggal_publikasi`, `status`) VALUES
(1, 'ChocoLush, Pilihan Manis untuk Menemani Waktu Santai', 'Berita', 'ChocoLush hadir sebagai pilihan bagi pecinta dessert cokelat dengan berbagai pilihan camilan manis yang cocok menemani aktivitas sehari-hari.', 'Waktu santai menjadi lebih menyenangkan ketika ditemani camilan favorit. Bagi para pecinta cokelat, dessert menjadi salah satu pilihan yang tidak pernah membosankan. ChocoLush hadir untuk memberikan pengalaman menikmati berbagai pilihan dessert dengan cita rasa cokelat yang menggugah selera. Kami menghadirkan berbagai pilihan menu yang dapat dinikmati saat belajar, bekerja, berkumpul bersama teman, maupun ketika ingin memanjakan diri. Dengan tampilan produk yang menarik dan pilihan menu yang beragam, ChocoLush ingin menjadi bagian dari momen manis pelanggan. Terima kasih telah menjadi bagian dari perjalanan ChocoLush. Mari ciptakan lebih banyak momen manis bersama ChocoLush!', '6cd4fe3d580c7a6b1f79fc54.png', '2026-11-18 18:57:38', 'Terbit');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `alamat` text NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status` enum('Menunggu','Diproses','Dikirim','Selesai','Dibatalkan') DEFAULT 'Menunggu',
  `tanggal_pesanan` datetime DEFAULT current_timestamp(),
  `metode_pengiriman` varchar(50) DEFAULT 'Ambil di Toko',
  `nomor_hp_penerima` varchar(20) DEFAULT NULL,
  `ongkir` int(11) DEFAULT 0,
  `nama_penerima` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `alamat`, `metode_pembayaran`, `total_harga`, `status`, `tanggal_pesanan`, `metode_pengiriman`, `nomor_hp_penerima`, `ongkir`, `nama_penerima`) VALUES
(1, 2, 'condet', 'COD', 20000, 'Menunggu', '2026-09-23 18:04:38', 'Ambil di Toko', NULL, 0, NULL),
(2, 2, 'condet', 'COD', 35000, 'Menunggu', '2026-09-23 18:31:12', 'Ambil di Toko', NULL, 0, NULL),
(3, 2, 'condet', 'COD', 28000, 'Menunggu', '2026-09-24 16:51:54', 'Ambil di Toko', NULL, 0, NULL),
(4, 3, 'rizal', 'COD', 22000, 'Menunggu', '2026-10-02 13:35:26', 'Ambil di Toko', NULL, 0, NULL),
(5, 4, 'jaktim', 'COD', 22000, 'Menunggu', '2026-10-02 15:35:05', 'Ambil di Toko', NULL, 0, NULL),
(6, 2, 'condet', 'COD', 22000, 'Menunggu', '2026-10-07 11:31:27', 'Ambil di Toko', NULL, 0, NULL),
(7, 2, 'condet', 'COD', 28000, 'Menunggu', '2026-10-07 11:44:42', 'Ambil di Toko', NULL, 0, NULL),
(8, 2, 'condet', 'Transfer Bank', 28000, 'Menunggu', '2026-10-07 16:24:43', 'Ambil di Toko', NULL, 0, NULL),
(9, 2, 'depok', 'Transfer Bank - BCA', 30000, 'Menunggu', '2026-10-07 20:58:19', 'Ambil di Toko', NULL, 0, NULL),
(10, 2, 'condett', 'E-Wallet - GoPay', 22000, 'Diproses', '2026-10-08 12:15:54', 'Ambil di Toko', NULL, 0, NULL),
(11, 2, 'depok', 'Transfer Bank - BCA', 25000, 'Menunggu', '2026-11-13 11:59:51', 'Ambil di Toko', NULL, 0, NULL),
(12, 2, 'condet', 'E-Wallet - GoPay', 28000, 'Menunggu', '2026-11-17 11:26:06', 'Ambil di Toko', NULL, 0, NULL),
(13, 2, 'condet', 'E-Wallet - GoPay', 25000, 'Menunggu', '2026-11-17 12:16:04', 'Ambil di Toko', NULL, 0, NULL),
(14, 2, 'kampung tengah', 'Transfer Bank - BNI', 22000, 'Menunggu', '2026-11-17 12:21:24', 'Ambil di Toko', NULL, 0, NULL),
(15, 2, 'depok', 'Transfer Bank - BCA', 30000, 'Menunggu', '2026-11-17 21:37:00', 'Ambil di Toko', NULL, 0, NULL),
(16, 2, 'depok', 'E-Wallet - DANA', 25000, 'Menunggu', '2026-11-17 21:41:16', 'Ambil di Toko', NULL, 0, NULL),
(17, 2, 'gunung putri', 'COD', 25000, 'Menunggu', '2026-11-17 21:43:57', 'Ambil di Toko', NULL, 0, NULL),
(18, 2, 'depok', 'Transfer Bank - BCA', 28000, 'Menunggu', '2026-11-17 21:50:41', 'Ojek Online', '089649915656', 10000, 'Reva Destiya'),
(19, 2, 'condet', 'COD', 30000, 'Selesai', '2026-11-17 22:10:48', 'Ambil di Toko', '081234567890', 0, 'veriska'),
(20, 2, 'kampung tengah', 'COD', 22000, 'Dikirim', '2026-11-18 16:37:59', 'Ojek Online', '081234567890', 10000, 'veriska'),
(21, 2, 'perumahan paspampres kelapa dua depok', 'COD', 25000, 'Selesai', '2026-11-19 11:16:36', 'Ambil di Toko', '087772209130', 0, 'fahrizal');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `jumlah`, `harga`, `subtotal`) VALUES
(1, 1, 2, 1, 20000, 20000),
(2, 2, 3, 1, 35000, 35000),
(3, 3, 6, 1, 28000, 28000),
(4, 4, 7, 1, 22000, 22000),
(5, 5, 7, 1, 22000, 22000),
(6, 6, 7, 1, 22000, 22000),
(7, 7, 6, 1, 28000, 28000),
(8, 8, 4, 1, 28000, 28000),
(9, 9, 5, 1, 30000, 30000),
(10, 10, 7, 1, 22000, 22000),
(11, 11, 9, 1, 25000, 25000),
(12, 12, 4, 1, 28000, 28000),
(13, 13, 9, 1, 25000, 25000),
(14, 14, 7, 1, 22000, 22000),
(15, 15, 5, 1, 30000, 30000),
(16, 16, 9, 1, 25000, 25000),
(17, 17, 9, 1, 25000, 25000),
(18, 18, 6, 1, 28000, 28000),
(19, 19, 5, 1, 30000, 30000),
(20, 20, 7, 1, 22000, 22000),
(21, 21, 9, 1, 25000, 25000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `harga`, `stok`, `gambar`, `deskripsi`) VALUES
(4, 'Strawberry Choco Kunafa', 28000, 18, '1790164750_01_kunafa.png', 'Strawberry + lelehan coklat tambah kunafa crispy'),
(5, 'Mix Berry Choco Kunafa', 30000, 17, '1790164901_03_kunafa.png', 'strawberry, blueberry, dan raspberry + coklat + kunafa'),
(6, 'Grape Choco Kunafa', 28000, 17, '1790165001_05_kunafa.png', 'anggur + coklat + kunafa'),
(7, 'strawberry.choco cup', 22000, 14, '1790165057_06_kunafa.png', 'strawberry.+ coklat tanpa kunafa'),
(9, 'choco brownis', 25000, 15, '1791437499_10_kunafa.png', 'enakkk');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promos`
--

CREATE TABLE `promos` (
  `id` int(11) NOT NULL,
  `nama_promo` varchar(100) NOT NULL,
  `jenis_diskon` enum('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai_diskon` decimal(12,2) NOT NULL DEFAULT 0.00,
  `product_id` int(11) DEFAULT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_berakhir` date NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `promos`
--

INSERT INTO `promos` (`id`, `nama_promo`, `jenis_diskon`, `nilai_diskon`, `product_id`, `tanggal_mulai`, `tanggal_berakhir`, `status`, `created_at`) VALUES
(1, '10.10', 'persen', 5.00, NULL, '2026-10-10', '2026-11-10', 'Aktif', '2026-10-08 06:15:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `nama_customer` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL,
  `komentar` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `nama_customer`, `rating`, `komentar`, `created_at`) VALUES
(1, 2, 9, 'cani', 5, 'josjis', '2026-11-19 05:11:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`) VALUES
(1, 'Admin ChocoLush', 'admin@chocolush.com', '0192023a7bbd73250516f069df18b500', 'admin'),
(2, 'cani', 'cani@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'customer'),
(3, 'rizal', 'rizal@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'customer'),
(4, 'puput ', 'puput@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'customer'),
(5, 'Reva', 'Reva@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'customer'),
(6, 'eti', 'eti@gmail.com', '202cb962ac59075b964b07152d234b70', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `blog_berita`
--
ALTER TABLE `blog_berita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_review` (`user_id`,`product_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `blog_berita`
--
ALTER TABLE `blog_berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `promos`
--
ALTER TABLE `promos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
