-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2023 at 08:54 AM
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
-- Database: `php_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(250) NOT NULL,
  `admin_email` text NOT NULL,
  `admin_password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'admin', 'admin@email.com', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_cost` decimal(6,2) NOT NULL,
  `order_status` varchar(100) NOT NULL DEFAULT 'on_hold',
  `user_id` int(11) NOT NULL,
  `user_phone` int(11) NOT NULL,
  `user_city` varchar(255) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_cost`, `order_status`, `user_id`, `user_phone`, `user_city`, `user_address`, `order_date`) VALUES
(4, 3600.00, 'on_hold', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-10 15:13:51'),
(5, 3600.00, 'on_hold', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-10 15:15:47'),
(6, 1200.00, 'on_hold', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-10 15:46:15'),
(7, 2400.00, 'on_hold', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-10 16:03:00'),
(8, 2400.00, 'on_hold', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-10 16:04:19'),
(9, 1200.00, 'not paid', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 03:18:02'),
(10, 1200.00, 'paid', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 03:18:47'),
(11, 1200.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 03:25:14'),
(12, 1200.00, 'delivery', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 03:34:43'),
(13, 1200.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 04:04:18'),
(14, 2900.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 12:27:02'),
(15, 1200.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 12:28:52'),
(16, 2400.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 12:43:22'),
(17, 2400.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 13:09:08'),
(18, 2400.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 13:12:18'),
(19, 1200.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 14:07:44'),
(20, 600.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-11 15:36:46'),
(21, 500.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 14:56:23'),
(22, 600.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 16:26:31'),
(23, 1200.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 16:27:27'),
(24, 1200.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 16:28:36'),
(25, 500.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 16:29:17'),
(26, 1700.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 16:30:22'),
(27, 1700.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 17:24:13'),
(28, 1700.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 17:26:07'),
(29, 1700.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 17:27:00'),
(30, 1700.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 17:53:08'),
(31, 500.00, 'not paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 18:59:47'),
(32, 500.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 19:06:13'),
(33, 500.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 19:07:35'),
(34, 500.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 19:14:53'),
(35, 1000.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 19:17:05'),
(36, 1500.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 19:27:48'),
(37, 1500.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 19:39:25'),
(38, 1500.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-12 19:41:19'),
(39, 600.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-13 21:41:54'),
(40, 600.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-14 06:13:32'),
(41, 1200.00, 'paid', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-14 06:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(6,0) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `product_name`, `product_image`, `product_price`, `product_quantity`, `user_id`, `order_date`) VALUES
(9, 9, '1', 'Black Electric Guitar', 'featured1.jpg', 1200, 1, 1, '2023-12-11 03:18:02'),
(10, 10, '1', 'Black Electric Guitar', 'featured1.jpg', 1200, 1, 1, '2023-12-11 03:18:47'),
(11, 11, '1', 'Black Electric Guitar', 'featured1.jpg', 1200, 1, 2, '2023-12-11 03:25:14'),
(12, 12, '2', 'DRUM', 'featured2.jpg', 1200, 1, 2, '2023-12-11 03:34:43'),
(13, 13, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-11 04:04:18'),
(14, 14, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-11 12:27:02'),
(15, 14, '2', 'DRUM', 'featured2.jpg', 1200, 1, 2, '2023-12-11 12:27:02'),
(16, 14, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-11 12:27:02'),
(17, 15, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-11 12:28:52'),
(18, 16, '3', 'DRUM', 'featured3.jpg', 1200, 2, 2, '2023-12-11 12:43:22'),
(19, 17, '3', 'DRUM', 'featured3.jpg', 1200, 2, 2, '2023-12-11 13:09:08'),
(20, 18, '3', 'DRUM', 'featured3.jpg', 1200, 2, 2, '2023-12-11 13:12:18'),
(21, 19, '4', 'DRUM', 'featured4.jpg', 1200, 1, 2, '2023-12-11 14:07:44'),
(22, 20, '2', 'DRUM', 'featured2.jpg', 600, 1, 2, '2023-12-11 15:36:46'),
(23, 21, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 14:56:23'),
(24, 22, '2', 'DRUM', 'featured2.jpg', 600, 1, 2, '2023-12-12 16:26:31'),
(25, 23, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-12 16:27:27'),
(26, 24, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-12 16:28:36'),
(27, 25, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 16:29:17'),
(28, 26, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 16:30:22'),
(29, 26, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-12 16:30:22'),
(30, 27, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 17:24:13'),
(31, 27, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-12 17:24:13'),
(32, 28, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 17:26:07'),
(33, 28, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-12 17:26:07'),
(34, 29, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 17:27:00'),
(35, 29, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-12 17:27:00'),
(36, 30, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 17:53:08'),
(37, 30, '3', 'DRUM', 'featured3.jpg', 1200, 1, 2, '2023-12-12 17:53:08'),
(38, 31, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 18:59:47'),
(39, 32, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 19:06:13'),
(40, 33, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 19:07:35'),
(41, 34, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 1, 2, '2023-12-12 19:14:53'),
(42, 35, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 2, 2, '2023-12-12 19:17:05'),
(43, 36, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 3, 2, '2023-12-12 19:27:48'),
(44, 37, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 3, 2, '2023-12-12 19:39:25'),
(45, 38, '1', 'Black Electric Guitar', 'featured1.jpg', 500, 3, 2, '2023-12-12 19:41:19'),
(46, 39, '2', 'Marshal Amplifier', 'featured2.jpg', 600, 1, 2, '2023-12-13 21:41:54'),
(47, 40, '2', 'Marshal Amplifier', 'featured2.jpg', 600, 1, 2, '2023-12-14 06:13:32'),
(48, 41, '2', 'Marshal Amplifier', 'featured2.jpg', 600, 1, 2, '2023-12-14 06:19:21'),
(49, 41, '4', 'Keyboard', 'featured4.jpg', 1200, 1, 2, '2023-12-14 06:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(6,2) NOT NULL,
  `payment_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `user_id`, `amount`, `payment_date`) VALUES
(1, 0, 2, 0.00, '2023-12-13 00:00:00'),
(2, 0, 2, 0.00, '2023-12-13 00:00:00'),
(3, 0, 2, 0.00, '2023-12-13 00:00:00'),
(4, 0, 2, 500.00, '2023-12-13 00:00:00'),
(5, 0, 2, 500.00, '2023-12-13 00:00:00'),
(6, 0, 2, 500.00, '2023-12-13 00:00:00'),
(7, 0, 2, 500.00, '2023-12-13 00:00:00'),
(8, 0, 2, 500.00, '2023-12-13 00:00:00'),
(9, 0, 2, 500.00, '2023-12-13 00:00:00'),
(10, 0, 2, 500.00, '2023-12-13 00:00:00'),
(11, 0, 2, 600.00, '2023-12-13 00:00:00'),
(12, 0, 2, 500.00, '2023-12-13 00:00:00'),
(13, 0, 2, 500.00, '2023-12-13 00:00:00'),
(14, 0, 2, 500.00, '2023-12-13 00:00:00'),
(15, 0, 2, 1200.00, '2023-12-13 00:00:00'),
(16, 0, 2, 2400.00, '2023-12-13 00:00:00'),
(17, 22, 2, 0.00, '2023-12-13 00:00:00'),
(18, 0, 2, 2400.00, '2023-12-13 00:00:00'),
(19, 24, 2, 0.00, '2023-12-13 00:00:00'),
(20, 0, 2, 500.00, '2023-12-13 00:00:00'),
(21, 0, 2, 500.00, '2023-12-13 00:00:00'),
(22, 26, 2, 0.00, '2023-12-13 00:00:00'),
(23, 0, 2, 500.00, '2023-12-13 00:00:00'),
(24, 0, 2, 500.00, '2023-12-13 00:00:00'),
(25, 0, 2, 500.00, '2023-12-13 00:00:00'),
(26, 0, 2, 500.00, '2023-12-13 00:00:00'),
(27, 28, 2, 0.00, '2023-12-13 00:00:00'),
(28, 30, 2, 0.00, '2023-12-13 00:00:00'),
(29, 32, 2, 0.00, '2023-12-13 02:06:14'),
(30, 33, 2, 0.00, '2023-12-13 02:07:36'),
(31, 34, 2, 0.00, '2023-12-12 19:14:57'),
(32, 35, 2, 0.00, '2023-12-12 19:17:07'),
(33, 0, 2, 1700.00, '2023-12-12 19:34:33'),
(34, 0, 2, 1700.00, '2023-12-12 19:35:10'),
(35, 0, 2, 1700.00, '2023-12-12 19:36:00'),
(36, 0, 2, 1500.00, '2023-12-12 19:40:27'),
(37, 38, 2, 0.00, '2023-12-12 19:41:21'),
(38, 0, 2, 1500.00, '2023-12-13 21:34:13'),
(39, 0, 2, 1500.00, '2023-12-13 21:34:24'),
(40, 39, 2, 0.00, '2023-12-13 21:41:56'),
(41, 0, 2, 1500.00, '2023-12-14 06:10:01'),
(42, 40, 2, 0.00, '2023-12-14 06:15:46'),
(43, 40, 2, 1500.00, '2023-12-14 06:17:03'),
(44, 41, 2, 0.00, '2023-12-14 06:19:24'),
(45, 37, 2, 1500.00, '2023-12-14 06:22:37'),
(46, 10, 1, 1200.00, '2023-12-14 06:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_category` varchar(100) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_image2` varchar(255) NOT NULL,
  `product_image3` varchar(255) NOT NULL,
  `product_image4` varchar(255) NOT NULL,
  `product_price` decimal(6,2) NOT NULL,
  `product_special_offer` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_description`, `product_image`, `product_image2`, `product_image3`, `product_image4`, `product_price`, `product_special_offer`) VALUES
(2, 'Marshal Amplifier', 'Amplifier', 'description will add later', 'featured2.jpg', 'featured2.jpg', 'featured2.jpg', 'featured2.jpg', 600.00, 60),
(3, 'Electric Drum', 'Piano', 'description will add later', 'featured3.jpg', 'featured3.jpg', 'featured3.jpg', 'featured3.jpg', 1200.00, 60),
(4, 'Keyboard', 'Piano', 'description will add later', 'featured4.jpg', 'featured4.jpg', 'featured4.jpg', 'featured4.jpg', 1200.00, 60),
(5, 'Red Electric Guitar', 'Guitar', 'the description will add later', 'guitar1.jpg', 'guitar1.jpg', 'guitar1.jpg', 'guitar1.jpg', 800.00, 60),
(6, 'Acoustic Guitar', 'Guitar', 'the description will add later', 'guitar2.jpg', 'guitar2.jpg', 'guitar2.jpg', 'guitar2.jpg', 800.00, 60),
(7, 'Bass Guitar', 'Guitar', 'the description will add later', 'guitar3.jpg', 'guitar3.jpg', 'guitar3.jpg', 'guitar3.jpg', 800.00, 60),
(8, 'Ukulele', 'Guitar', 'the description will add later', 'guitar4.jpg', 'guitar4.jpg', 'guitar4.jpg', 'guitar4.jpg', 800.00, 60),
(9, 'try add ', 'Guitar', 'barang baik punya', 'try add 1.jpg', 'try add 2.jpg', 'try add 3.jpg', 'try add 4.jpg', 2500.00, 2),
(10, 'testing', 'Piano', 'barang lawa', 'testing1.jpg', 'testing2.jpg', 'testing3.jpg', 'testing4.jpg', 2300.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`) VALUES
(1, 'Iman Tugiman', 'iman@gmail.com', 'e10adc3949ba59abbe56e057f20f883e'),
(2, 'Filzah nur iman', 'itugiman14@yahoo.com', 'e10adc3949ba59abbe56e057f20f883e');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `wishlist_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`wishlist_id`, `product_id`, `user_id`, `timestamp`) VALUES
(0, 3, 2, '2023-12-14 05:25:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `UX_Constraint` (`user_email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`wishlist_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
