-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 26, 2024 at 04:53 PM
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
(1, 'admin', 'admin@email.com', '827ccb0eea8a706c4c34a16891f84e7b'),
(2, 'admin1', 'admin1@email.com', '1234');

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
(46, 1500.00, 'shipped', 2, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-18 08:50:42'),
(47, 3000.00, 'paid', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-19 04:24:37'),
(48, 3000.00, 'paid', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-19 04:25:03'),
(49, 1019.00, 'paid', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-19 08:14:08'),
(50, 300.00, 'paid', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-19 08:23:47'),
(51, 300.00, 'paid', 1, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-19 08:46:58'),
(52, 2500.00, 'paid', 6, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-19 09:52:20'),
(53, 1019.00, 'paid', 7, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-19 12:25:02'),
(54, 300.00, 'paid', 7, 1121670562, 'Johor', 'No.57 Jalan Kejayaan 47, No 57', '2023-12-19 12:25:39');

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
(49, 41, '4', 'Keyboard', 'featured4.jpg', 1200, 1, 2, '2023-12-14 06:19:21'),
(50, 42, '5', 'Red Electric Guitar', 'guitar1.jpg', 800, 1, 2, '2023-12-14 10:55:45'),
(51, 43, '2', 'Marshal Amplifier', 'featured2.jpg', 600, 1, 2, '2023-12-14 12:48:04'),
(52, 44, '16', 'Yamaha FG800 Acoustic Guitar', 'Yamaha FG800 Acoustic Guitar1.jpg', 1500, 1, 1, '2023-12-17 02:02:19'),
(53, 45, '19', 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar ', 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar 1.jpg', 2500, 1, 5, '2023-12-17 04:35:12'),
(54, 46, '16', 'Yamaha FG800 Acoustic Guitar', 'Yamaha FG800 Acoustic Guitar1.jpg', 1500, 1, 2, '2023-12-18 08:50:42'),
(55, 47, '16', 'Yamaha FG800 Acoustic Guitar', 'Yamaha FG800 Acoustic Guitar1.jpg', 1500, 2, 1, '2023-12-19 04:24:37'),
(56, 48, '16', 'Yamaha FG800 Acoustic Guitar', 'Yamaha FG800 Acoustic Guitar1.jpg', 1500, 2, 1, '2023-12-19 04:25:03'),
(57, 49, '20', 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER', 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER1.jpg', 1019, 1, 1, '2023-12-19 08:14:08'),
(58, 50, '18', 'Electric Guitar Strat Basswood Body Rosewood', 'Electric Guitar Strat Basswood Body Rosewood1.jpg', 300, 1, 1, '2023-12-19 08:23:47'),
(59, 51, '18', 'Electric Guitar Strat Basswood Body Rosewood', 'Electric Guitar Strat Basswood Body Rosewood1.jpg', 300, 1, 1, '2023-12-19 08:46:58'),
(60, 52, '19', 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar ', 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar 1.jpg', 2500, 1, 6, '2023-12-19 09:52:20'),
(61, 53, '20', 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER', 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER1.jpg', 1019, 1, 7, '2023-12-19 12:25:02'),
(62, 54, '18', 'Electric Guitar Strat Basswood Body Rosewood', 'Electric Guitar Strat Basswood Body Rosewood1.jpg', 300, 1, 7, '2023-12-19 12:25:39');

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
(46, 10, 1, 1200.00, '2023-12-14 06:27:52'),
(47, 42, 2, 0.00, '2023-12-14 10:55:53'),
(48, 21, 2, 500.00, '2023-12-14 10:56:03'),
(49, 11, 2, 1200.00, '2023-12-14 10:56:15'),
(50, 43, 2, 0.00, '2023-12-14 12:48:09'),
(51, 15, 1, 1200.00, '2023-12-16 20:50:16'),
(52, 44, 1, 0.00, '2023-12-17 02:02:22'),
(53, 45, 5, 2500.00, '2023-12-17 04:35:32'),
(54, 46, 2, 0.00, '2023-12-18 08:50:48'),
(55, 47, 1, 0.00, '2023-12-19 04:24:41'),
(56, 48, 1, 3000.00, '2023-12-19 04:25:18'),
(57, 49, 1, 0.00, '2023-12-19 08:14:09'),
(58, 50, 1, 0.00, '2023-12-19 08:23:49'),
(59, 52, 6, 0.00, '2023-12-19 09:52:26'),
(60, 53, 7, 0.00, '2023-12-19 12:25:07'),
(61, 54, 7, 300.00, '2023-12-19 12:25:57'),
(62, 51, 1, 300.00, '2023-12-20 06:28:22');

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
(18, 'YAMAHA Electric Guitar Strat Basswood Body Rosewood', 'Guitar', 'The body is made of solid basswood, and the fingerboard is made of Maple, maple neck.  5-way selector switch, single tremolo bridge, 3 single-coil pickups, 1 master volume control, 2 tone controls. ', 'Electric Guitar Strat Basswood Body Rosewood1.jpg', 'Electric Guitar Strat Basswood Body Rosewood2.jpg', 'Electric Guitar Strat Basswood Body Rosewood3.jpg', 'Electric Guitar Strat Basswood Body Rosewood4.jpg', 1300.00, 0),
(19, 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar ', 'Guitar', 'Since their original release, Yamaha BB basses have offered players the traditional tones they crave with a feel and character all their own. This BB235 5-string electric bass guitar puts all the legendary attributes of the originals into a straightforwar', 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar 1.jpg', 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar 2.jpg', 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar 3.jpg', 'Yamaha BB235 5 String Alder SS Pickup Electric Bass Guitar 4.jpg', 2500.00, 0),
(20, 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER', 'Amplifier', '- 30-WATTS OFFERS ENOUGH POWER FOR REHEARSAL AND STUDIO - CUSTOM 10', 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER1.jpg', 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER2.jpg', 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER3.jpg', 'MARSHALL MG30GFX 30W ELECTRIC GUITAR COMBO AMPLIFIER4.jpg', 1019.00, 0),
(21, 'GST Full Size Adult 5-Piece Acoustic Drum Set with Cymbals Stands and Drumsticks', 'Drum', 'Description will be add later', 'GST Full Size Adult 5-Piece Acoustic Drum Set with Cymbals Stands and Drumsticks1.jpg', 'GST Full Size Adult 5-Piece Acoustic Drum Set with Cymbals Stands and Drumsticks2.jpg', 'GST Full Size Adult 5-Piece Acoustic Drum Set with Cymbals Stands and Drumsticks3.jpg', 'GST Full Size Adult 5-Piece Acoustic Drum Set with Cymbals Stands and Drumsticks4.jpg', 1380.00, 0),
(22, 'Evo 5 Piece Full Size Acoustic Drum Set with Cymbals Stands, Stool Kit, Rug and Drumsticks - Red, Bl', 'Drum', 'Description will be add later', 'Evo 5 Piece Full Size Acoustic Drum Set with Cymbals Stands, Stool Kit, Rug and Drumsticks - Red, Blue and Black1.jpg', 'Evo 5 Piece Full Size Acoustic Drum Set with Cymbals Stands, Stool Kit, Rug and Drumsticks - Red, Blue and Black2.jpg', 'Evo 5 Piece Full Size Acoustic Drum Set with Cymbals Stands, Stool Kit, Rug and Drumsticks - Red, Blue and Black3.jpg', 'Evo 5 Piece Full Size Acoustic Drum Set with Cymbals Stands, Stool Kit, Rug and Drumsticks - Red, Blue and Black4.jpg', 1090.10, 0),
(23, 'Yamaha Stage Custom Birch 5 Piece Acoustic Drum Set Full Package with Double Pedal (Natural)', 'Drum', 'Description will be add later', 'Yamaha Stage Custom Birch 5 Piece Acoustic Drum Set Full Package with Double Pedal (Natural)1.jpg', 'Yamaha Stage Custom Birch 5 Piece Acoustic Drum Set Full Package with Double Pedal (Natural)2.jpg', 'Yamaha Stage Custom Birch 5 Piece Acoustic Drum Set Full Package with Double Pedal (Natural)3.jpg', 'Yamaha Stage Custom Birch 5 Piece Acoustic Drum Set Full Package with Double Pedal (Natural)4.jpg', 4850.00, 0),
(24, 'Bright Moon 23 inch Carbon Fiber Matte Colour Ukulele', 'Guitar', 'Description will be add later', 'Bright Moon 23 inch Carbon Fiber Matte Colour Ukulele1.jpg', 'Bright Moon 23 inch Carbon Fiber Matte Colour Ukulele2.jpg', 'Bright Moon 23 inch Carbon Fiber Matte Colour Ukulele3.jpg', 'Bright Moon 23 inch Carbon Fiber Matte Colour Ukulele4.jpg', 300.00, 0),
(25, 'WORLDE KS49C 49-Key USB MIDI Keyboard Controller Built-in Sound Source ', 'Piano', 'Description will be add later', 'WORLDE KS49C 49-Key USB MIDI Keyboard Controller Built-in Sound Source 1.jpg', 'WORLDE KS49C 49-Key USB MIDI Keyboard Controller Built-in Sound Source 2.jpg', 'WORLDE KS49C 49-Key USB MIDI Keyboard Controller Built-in Sound Source 3.jpg', 'WORLDE KS49C 49-Key USB MIDI Keyboard Controller Built-in Sound Source 4.jpg', 100.00, 0),
(28, 'Yamaha DGX-670 Digital Piano 88 keys', 'Piano', 'Graded Hammer Standard (GHS) Keyboard 630 high quality Voices including CFX Grand Piano & 29 Drum-/SFX-kits 256-note polyphony Super Articulation Voices', 'Yamaha DGX-670 Digital Piano 88 keys1.jpg', 'Yamaha DGX-670 Digital Piano 88 keys2.jpg', 'Yamaha DGX-670 Digital Piano 88 keys3.jpg', 'Yamaha DGX-670 Digital Piano 88 keys4.jpg', 4000.00, 0),
(29, 'drum', 'Drum', 'Description will be add later', 'drum1.jpg', 'drum2.jpg', 'drum3.jpg', 'drum4.jpg', 4000.00, 0),
(30, 'marshall amplifier', 'Amplifier', 'Crafted with precision and passion, the Yamaha FG800 acoustic guitar embodies Yamaha\'s legacy of quality and innovation. Take your music to new heights with this exceptional instrument. Order now and let the Yamaha FG800 be your companion in crafting beau', 'marshall amplifier1.jpg', 'marshall amplifier2.jpg', 'marshall amplifier3.jpg', 'marshall amplifier4.jpg', 1019.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `description`, `created_at`) VALUES
(15, 1, 'BARANG BAIK', '2023-12-17 09:46:03'),
(16, 2, 'SAYA PUAS HATI', '2023-12-17 09:46:38'),
(17, 5, 'tak bagus', '2023-12-17 09:47:25'),
(18, 2, 'sayasuka sayasuka', '2023-12-18 11:58:50'),
(19, 6, 'barang bagus\r\n', '2023-12-19 16:53:20'),
(20, 7, 'the product quality is good', '2023-12-19 19:26:23');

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
(2, 'Filzah nur iman', 'itugiman14@yahoo.com', 'e10adc3949ba59abbe56e057f20f883e'),
(4, 'user', 'user@email.com', 'e10adc3949ba59abbe56e057f20f883e'),
(5, 'user testing', 'test@email.com', '3210f4cecdd2332c4121d73abdb57d1c'),
(7, 'filzah', 'filzah@email.com', '3210f4cecdd2332c4121d73abdb57d1c');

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
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
