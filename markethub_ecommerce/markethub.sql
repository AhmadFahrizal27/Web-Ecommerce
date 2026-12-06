-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 05:03 AM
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
-- Database: `markethub`
--

-- --------------------------------------------------------

--
-- Table structure for table `affiliate_commissions`
--

CREATE TABLE `affiliate_commissions` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `affiliate_user_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auctions`
--

CREATE TABLE `auctions` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `starting_price` decimal(12,2) NOT NULL,
  `current_price` decimal(12,2) NOT NULL,
  `highest_bidder_id` int(11) DEFAULT NULL,
  `end_at` datetime NOT NULL,
  `status` enum('active','closed') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auctions`
--

INSERT INTO `auctions` (`id`, `seller_id`, `title`, `description`, `starting_price`, `current_price`, `highest_bidder_id`, `end_at`, `status`, `created_at`, `image_url`) VALUES
(1, 2, 'Stone island UK', 'Hooded down jacket in Stone Island\'s Nylon Metal fabric. The evolution of this iconic material sees the use of ECONYL® regenerated yarns: the life ended nylon, pre- and post-consumer, is recycled with a complex depolymerization process to create this fibre that features the same intrinsic characteristics of nylon from virgin fossil raw material. The finished piece then undergoes an elaborate double dye procedure. RDS - Responsible Down Standard certified.', 2000000.00, 2000000.00, NULL, '2026-12-31 00:00:00', 'active', '2026-12-06 03:17:19', 'uploads/auctions/4616cb6de0b69b175d4c1446762f5b75.jpg'),
(2, 1, 'Honda Scoopy 2026', 'Tipe Mesin	4 - Langkah, SOHC, eSP\r\nTipe Pendinginan	Pendingin Udara\r\nSistem Suplai Bahan Bakar	PGM-FI (Programmed Fuel Injection)\r\nVolume Langkah	109,5 cc\r\nDiameter X Langkah	47 x 63,1 mm\r\nPerbandingan Kompresi	10,0 : 1\r\nDaya Maksimum	6,6 kW (9,0 PS) / 7.500 rpm\r\nTorsi Maksimum	9,2 Nm (0,94 kgf.m) / 6.000 rpm\r\nTipe Tranmisi	Otomatis, V-Matic\r\nTipe Starter	Elektrik & Kick Starter (Tipe Fashion) / Elektrik (Tipe Stylish & Prestige)\r\nTipe Kopling	Otomatis, Sentrifugal, Tipe Kering\r\nKapasitas Minyak Pelumas	0,65 Liter (Penggantian Periodik)\r\nTipe Pelumas	Basah', 25000000.00, 25000000.00, NULL, '2026-12-15 10:50:00', 'active', '2026-12-06 03:50:18', 'uploads/auctions/d2314338f72364647f7c9a7d4e71e77f.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `bids`
--

CREATE TABLE `bids` (
  `id` int(11) NOT NULL,
  `auction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bid_amount` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(6, 3, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `status` enum('menunggu','diproses','selesai') NOT NULL DEFAULT 'menunggu',
  `affiliate_user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `affiliate_user_id`, `created_at`) VALUES
(1, 2, 250000.00, 'diproses', NULL, '2026-12-06 03:30:24');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, 250000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image_url` varchar(500) DEFAULT NULL,
  `product_type` enum('store','user') NOT NULL DEFAULT 'store',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `name`, `description`, `price`, `stock`, `image_url`, `product_type`, `status`, `created_at`) VALUES
(1, NULL, 'Headphone Wireless', 'Headphone nirkabel untuk kebutuhan sehari-hari.', 250000.00, 14, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e', 'store', 'active', '2026-12-03 14:20:24'),
(2, NULL, 'Botol Minum Stainless', 'Botol minum untuk aktivitas sehari-hari.', 85000.00, 25, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8', 'store', 'active', '2026-12-03 14:20:24'),
(3, NULL, 'Tas Ransel', 'Tas ransel kasual untuk kuliah dan bekerja.', 185000.00, 10, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62', 'store', 'active', '2026-12-03 14:20:24'),
(5, 2, 'iPhone 17 PROMAX', 'Layar Super Retina XDR\r\nLayar OLED menyeluruh 6,3 inci (diagonal)\r\nResolusi 2622 x 1206 piksel pada 460 ppi\r\nDynamic Island\r\nLayar yang Selalu Aktif\r\nTeknologi ProMotion dengan refresh rate adaptif hingga 120 Hz\r\nLayar HDR\r\nTrue Tone\r\nWarna luas (P3)\r\nHaptic Touch\r\nRasio kontras 2.000.000:1 (umum)\r\nKecerahan maks 1.000 nit (umum); kecerahan puncak 1.600 nit (HDR); kecerahan puncak 3.000 nit (luar ruangan); kecerahan minimum 1 nit\r\nLapisan oleophobic anti sidik jari\r\nLapisan anti reflektif\r\nMendukung tampilan berbagai bahasa dan karakter secara bersamaan', 22999999.00, 10, 'uploads/products/9054a25ce04bfd991d91940c70dd4787.jpg', 'user', 'active', '2026-12-06 02:59:37'),
(6, 2, 'Adidas Samba OG', 'Terinspirasi sepatu latihan sepak bola indoor orisinal, sepatu Samba OG ini masih memiliki konsep itu setelah lebih dari 70 tahun. Upper berbahan kulit, 3-Stripes bergerigi, dan bagian jari yang diperkuat mempertahankan ciri khas adidas original. Tambahkan aksen suede dan patch di bagian tumit, dan kamu memiliki desain klasik modern.', 1300000.00, 11, 'uploads/products/91d5e81d88c1c652410a5bed2ac4f1f8.jpg', 'user', 'active', '2026-12-06 03:09:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `affiliate_code` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `affiliate_code`, `created_at`) VALUES
(1, 'ahmad fahrizal', 'ahmadfahrizal@gmail.com', '$2y$10$kodjOR3Y0WkO0fZR/.jr4eWH6fgui6EsICGji3M1S4U2s04th9wNy', 'admin', 'MHCEA35F', '2026-12-03 14:34:13'),
(2, 'akun demo', 'akundemo@gmail.com', '$2y$10$MAGTZQVtmMfQWge/qnzdxOpXgoqMYDBh04b44oVUttGXV.DwGr2m.', 'user', 'MH69A045', '2026-12-06 02:45:46'),
(3, 'akun demo 2', 'akundemo2@gmail.com', '$2y$10$rty8WcdML5mhBCNKy5tmbuml8O.B.vXd1dfbDUrN3CmYxekM0Xpju', 'user', 'MH6488FE', '2026-12-06 03:52:32');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `affiliate_commissions`
--
ALTER TABLE `affiliate_commissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `affiliate_user_id` (`affiliate_user_id`);

--
-- Indexes for table `auctions`
--
ALTER TABLE `auctions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `highest_bidder_id` (`highest_bidder_id`);

--
-- Indexes for table `bids`
--
ALTER TABLE `bids`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auction_id` (`auction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cart` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `affiliate_user_id` (`affiliate_user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `affiliate_code` (`affiliate_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `affiliate_commissions`
--
ALTER TABLE `affiliate_commissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auctions`
--
ALTER TABLE `auctions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bids`
--
ALTER TABLE `bids`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `affiliate_commissions`
--
ALTER TABLE `affiliate_commissions`
  ADD CONSTRAINT `affiliate_commissions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `affiliate_commissions_ibfk_2` FOREIGN KEY (`affiliate_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `auctions`
--
ALTER TABLE `auctions`
  ADD CONSTRAINT `auctions_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `auctions_ibfk_2` FOREIGN KEY (`highest_bidder_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `bids`
--
ALTER TABLE `bids`
  ADD CONSTRAINT `bids_ibfk_1` FOREIGN KEY (`auction_id`) REFERENCES `auctions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bids_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`affiliate_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
