-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2026 at 11:49 PM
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
-- Database: `novatech_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `created_at`) VALUES
(1, 'Laptops', 'laptops', 'bi-laptop', '2026-03-23 20:18:14'),
(2, 'Headphones', 'headphones', 'bi-headphones', '2026-03-23 20:18:14'),
(3, 'Smartphones', 'smartphones', 'bi-phone', '2026-03-23 20:18:14'),
(4, 'Accessories', 'accessories', 'bi-watch', '2026-03-23 20:18:14');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','shipped','delivered') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `customer_phone`, `address`, `city`, `zip_code`, `total`, `status`, `created_at`) VALUES
(8, 'hesham', 'hisham123@gmail.com', '012316465464', 'hisham123@gmail.com', 'egypt', '1010', 5799.96, 'pending', '2026-03-30 21:43:20'),
(9, 'hesham', 'hisham123@gmail.com', '012316465464', 'hisham123@gmail.com', 'egypt', '1010', 2399.96, 'pending', '2026-03-30 21:43:46');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL DEFAULT 0,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`) VALUES
(8, 8, 0, 'NovaPro Ultrabook 15', 1299.99, 3),
(9, 8, 2, 'StealthBook Gaming 16', 1899.99, 1),
(10, 9, 3, 'AirSlim Notebook 14', 899.99, 1),
(11, 9, 6, 'PureAir Earbuds', 149.99, 2),
(12, 9, 7, 'NovaTech Titan X', 1199.99, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT 'default.jpg',
  `featured` tinyint(1) DEFAULT 0,
  `stock` int(11) DEFAULT 100,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `old_price`, `image`, `featured`, `stock`, `created_at`) VALUES
(2, 1, 'StealthBook Gaming 16', 'stealthbook-gaming-16', 'Dominate every game with the StealthBook Gaming 16. RTX 4070 graphics, AMD Ryzen 9 CPU, 16\" 240Hz display, 32GB DDR5, RGB keyboard, and advanced cooling system for sustained performance.', 1899.99, 2199.99, 'laptop-2.jpg', 0, 100, '2026-03-23 20:18:14'),
(3, 1, 'AirSlim Notebook 14', 'airslim-notebook-14', 'The perfect companion for students and professionals. 14\" IPS display, Intel Core i7, 16GB RAM, 512GB SSD, fingerprint reader, and up to 14 hours of battery life in a sleek 1.2kg body.', 899.99, NULL, 'laptop-3.jpg', 0, 100, '2026-03-23 20:18:14'),
(4, 2, 'NovaSound Pro ANC', 'novasound-pro-anc', 'Immerse yourself in pure audio with our flagship noise-cancelling headphones. 40mm custom drivers, adaptive ANC, 35-hour battery, premium leather ear cushions, and crystal-clear call quality.', 349.99, 399.99, 'headphone-1.jpg', 1, 100, '2026-03-23 20:18:14'),
(6, 2, 'PureAir Earbuds', 'pureair-earbuds', 'True wireless freedom with studio-quality sound. Hybrid ANC, 8-hour bud life + 24-hour case, IPX5 water resistance, wireless charging, and seamless device switching.', 149.99, NULL, 'headphone-3.svg', 1, 100, '2026-03-23 20:18:14'),
(7, 3, 'NovaTech Titan X', 'novatech-titan-x', 'Our most powerful smartphone ever. 6.8\" Dynamic AMOLED 120Hz, Snapdragon 8 Gen 3, 200MP camera system with 10x optical zoom, 5500mAh battery, 100W fast charging, titanium frame.', 1199.99, 1349.99, 'phone-1.svg', 1, 100, '2026-03-23 20:18:14'),
(8, 3, 'PixelLens 7 Pro', 'pixellens-7-pro', 'Photography reimagined. Triple 50MP camera array with AI enhancement, 6.7\" LTPO display, 12GB RAM, 256GB storage, wireless charging, and IP68 water resistance.', 899.99, 999.99, 'phone-2.svg', 0, 100, '2026-03-23 20:18:14'),
(9, 3, 'SwiftLine SE', 'swiftline-se', 'Premium features at an accessible price. 6.4\" OLED display, powerful octa-core processor, 8GB RAM, 48MP dual camera, 4500mAh battery, and fast charging support.', 499.99, NULL, 'phone-3.svg', 0, 100, '2026-03-23 20:18:14'),
(10, 4, 'NovaDock USB-C Hub', 'novadock-usb-c-hub', 'Expand your connectivity with our 12-in-1 USB-C hub. Dual HDMI 4K60, USB-A 3.0, SD/microSD, Ethernet, 100W PD passthrough. CNC aluminum build with integrated cable management.', 89.99, 109.99, 'accessory-1.svg', 0, 100, '2026-03-23 20:18:14'),
(11, 4, 'MagCharge Wireless Pad', 'magcharge-wireless-pad', 'Fast wireless charging made elegant. 15W Qi2 compatible, magnetic alignment, LED status ring, foreign object detection, and anti-slip silicone base.', 49.99, 59.99, 'accessory-2.svg', 1, 100, '2026-03-23 20:18:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@novatech.com', '$2y$10$oFSyRmQnt/40VymX6dJXBOXw0unoTJmoanvUegTxEuRcqspUWt0G6', 'admin', '2026-03-29 20:20:08'),
(2, 'hesham', 'hisham123@gmail.com', '$2y$10$ZZfYf4Z3eReyqiETwAIS6.ZUfuA0esOEuFTjj1kNFyHFVLAHq66M2', 'customer', '2026-03-30 21:35:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
