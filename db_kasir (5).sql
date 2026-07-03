-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 03, 2026 at 09:49 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kasir`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `TambahStok` (IN `p_id` INT, IN `p_qty` INT)   BEGIN
  UPDATE products SET stock = stock + p_qty WHERE id = p_id;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `UpdateHargaProduk` (IN `p_id` INT, IN `p_harga_baru` DECIMAL(15,0))   BEGIN
  UPDATE products SET price = p_harga_baru WHERE id = p_id;
END$$

--
-- Functions
--
CREATE DEFINER=`root`@`localhost` FUNCTION `hitung_diskon` (`total` DECIMAL(15,0)) RETURNS DECIMAL(15,0) DETERMINISTIC BEGIN
  RETURN total * 0.1;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Makanan', '2025-11-28 08:19:48', '2025-12-01 16:02:52'),
(2, 'Minuman', '2025-11-28 08:19:55', '2025-11-30 17:19:22'),
(4, 'Kebersihan', '2025-12-14 12:45:41', '2025-12-14 12:45:41'),
(7, 'Alat Tulis', '2026-01-08 19:39:21', '2026-01-08 19:39:21'),
(8, 'Elektronik', '2026-01-08 20:28:15', '2026-01-08 20:28:15');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint UNSIGNED NOT NULL,
  `version` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(10, '2025-11-28-061213', 'App\\Database\\Migrations\\Suppliers', 'default', 'App', 1764314431, 1),
(11, '2025-11-28-061252', 'App\\Database\\Migrations\\Categories', 'default', 'App', 1764314431, 1),
(12, '2025-11-28-063649', 'App\\Database\\Migrations\\Products', 'default', 'App', 1764314431, 1),
(13, '2025-11-28-070301', 'App\\Database\\Migrations\\Users', 'default', 'App', 1764314431, 1),
(14, '2025-11-28-075719', 'App\\Database\\Migrations\\Transactions', 'default', 'App', 1764316700, 2),
(15, '2025-11-28-075757', 'App\\Database\\Migrations\\TransactionDetails', 'default', 'App', 1764316701, 2),
(16, '2025-11-28-112259', 'App\\Database\\Migrations\\AddShiftToUsers', 'default', 'App', 1764329014, 3),
(17, '2025-11-28-124657', 'App\\Database\\Migrations\\Settings', 'default', 'App', 1764334340, 4),
(18, '2025-11-30-074111', 'App\\Database\\Migrations\\ProductRestocks', 'default', 'App', 1764488689, 5),
(19, '2025-11-30-081744', 'App\\Database\\Migrations\\AddNotaToRestocks', 'default', 'App', 1764490916, 6),
(20, '2025-11-30-145922', 'App\\Database\\Migrations\\Shifts', 'default', 'App', 1764514982, 7),
(21, '2025-12-04-074610', 'App\\Database\\Migrations\\AddImageToProducts', 'default', 'App', 1764834420, 8),
(22, '2025-12-04-123314', 'App\\Database\\Migrations\\ResetRequests', 'default', 'App', 1764851626, 9),
(23, '2025-12-06-135407', 'App\\Database\\Migrations\\AddPriceToRestocks', 'default', 'App', 1765029315, 10),
(24, '2025-12-06-141158', 'App\\Database\\Migrations\\AddBuyPriceToProducts', 'default', 'App', 1765030422, 11);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED DEFAULT NULL,
  `supplier_id` int UNSIGNED DEFAULT NULL,
  `barcode` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `buy_price` decimal(15,0) DEFAULT '0',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'default.png',
  `price` decimal(10,0) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `expired_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `supplier_id`, `barcode`, `name`, `buy_price`, `image`, `price`, `stock`, `expired_date`, `created_at`, `updated_at`) VALUES
(13, 2, 2, '1101', 'aqua 600 ml', 2000, '1765209032_f64abf8ded00f427f386.jpg', 3000, 104, NULL, '2025-12-08 23:50:32', '2026-01-20 09:50:19'),
(24, 2, 5, '8886008101023', 'Sprite 250ml', 4500, '1765805658_ddcb7f6c1ae47e944dba.jpg', 5500, 78, '2026-01-14', '2025-12-14 12:44:02', '2026-01-20 10:02:47'),
(29, 2, 2, '8996001600269', 'le mineral', 3000, '1766463762_221fef97a8474e998874.jpg', 5000, 22, '2026-01-01', '2025-12-23 12:22:42', '2026-05-31 22:54:34'),
(30, 8, 6, 'M6152339MX05778', 'mouse', 50000, '1767874977_fbe18ebcff4cffd8ad29.jpg', 60000, 13, NULL, '2025-12-23 12:27:00', '2026-01-08 20:28:23'),
(32, 2, 2, '8886008101091', 'Aqua 1,5L', 5500, '1767678035_0a9f48188c33fe79c060.jpg', 7000, 28, '2026-01-06', '2026-01-06 13:40:35', '2026-01-20 09:30:26'),
(34, 7, 2, '12345678', 'Pensil 2B', 1500, '1767872495_bfd4e82eae61725cb677.jpg', 1998, 22, '2026-01-08', '2026-01-08 19:41:35', '2026-01-08 20:26:21'),
(46, 4, 2, '123456789', 'Passeo', 7000, '1768872278_7302f4723d5bbcc10b1c.jpg', 8000, 22, NULL, '2026-01-20 09:24:29', '2026-01-20 09:24:38'),
(47, 8, 2, '12334', 'Mouse', 80000, '1768872309_b09379e9c00ae1b05e00.jpg', 90000, 15, NULL, '2026-01-20 09:25:09', '2026-01-20 09:25:09'),
(48, 4, 2, 'Tisu', '987654321', 10000, '1768873541_3c7d45a127097d9a5706.jpg', 11000, 21, '2026-01-12', '2026-01-20 09:45:41', '2026-01-20 10:12:55'),
(49, 2, 3, '12345678', 'sprite', 7000, '1768873623_3d290c102f48f1b04b57.jpg', 8000, 20, '2026-01-23', '2026-01-20 09:47:03', '2026-01-20 10:26:41'),
(50, 2, 5, '321', 'Bintag 250 ml', 25000, '1768873968_caf72270675848ae18ec.jpg', 27000, 12, '2026-01-18', '2026-01-20 09:52:48', '2026-01-20 09:52:48'),
(51, 1, 4, '123456', 'Citato', 5000, '1768875962_9d144bb5b1bfb579c6fc.jpg', 6000, 9, '2026-01-13', '2026-01-20 10:26:02', '2026-01-20 10:26:02');

-- --------------------------------------------------------

--
-- Table structure for table `product_restocks`
--

CREATE TABLE `product_restocks` (
  `id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `supplier_id` int UNSIGNED NOT NULL,
  `qty` int NOT NULL,
  `buy_price` decimal(15,0) DEFAULT '0',
  `date` date NOT NULL,
  `nota_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_restocks`
--

INSERT INTO `product_restocks` (`id`, `product_id`, `supplier_id`, `qty`, `buy_price`, `date`, `nota_image`, `created_at`, `updated_at`) VALUES
(39, 24, 5, 20, 23000, '2025-12-15', '1765805478_70b5fbac70096eaa1b30.jpg', '2025-12-15 21:31:18', '2025-12-15 21:31:18'),
(40, 24, 5, 5, 4500, '2025-12-15', '1765805700_2254cba5dac7994dd90f.jpg', '2025-12-15 21:35:00', '2025-12-15 21:35:00'),
(47, 34, 2, 12, 1500, '2026-01-08', '1767875181_442a04eeb65c45037388.jpg', '2026-01-08 20:26:21', '2026-01-08 20:26:21'),
(50, 32, 2, 20, 5500, '2026-01-20', '1768872626_6add21ee5cb4caec33b5.jpg', '2026-01-20 09:30:26', '2026-01-20 09:30:26'),
(52, 13, 2, 12, 2000, '2026-01-20', '1768872855_f77638bc47290cee2b33.jpg', '2026-01-20 09:34:15', '2026-01-20 09:34:15'),
(53, 24, 5, 12, 4500, '2026-01-20', '1768872995_324ab01b7533ffd24045.jpg', '2026-01-20 09:36:35', '2026-01-20 09:36:35'),
(54, 13, 2, 12, 2000, '2026-01-20', '1768873138_2ffeee6925e3f8571ded.jpg', '2026-01-20 09:38:58', '2026-01-20 09:38:58'),
(55, 13, 2, 12, 2000, '2026-01-20', '1768873444_88ba397ef761491d7dbe.jpg', '2026-01-20 09:44:04', '2026-01-20 09:44:04'),
(56, 13, 2, 10, 2000, '2026-01-20', '1768873819_f3d377d59e6137369cf2.jpg', '2026-01-20 09:50:19', '2026-01-20 09:50:19'),
(57, 24, 5, 12, 4500, '2026-01-20', '1768874567_a8a8ba3f208348b9b5df.jpg', '2026-01-20 10:02:47', '2026-01-20 10:02:47'),
(58, 48, 2, 12, 10000, '2026-01-20', '1768875174_bf8e7027e273cd542e57.jpg', '2026-01-20 10:12:54', '2026-01-20 10:12:54'),
(59, 29, 2, 12, 3000, '2026-01-20', '1768875204_cab24570d799c5ee5f0a.jpg', '2026-01-20 10:13:24', '2026-01-20 10:13:24'),
(60, 49, 3, 10, 7000, '2026-01-20', '1768876001_b8475d55e284ce20e61c.jpg', '2026-01-20 10:26:41', '2026-01-20 10:26:41');

-- --------------------------------------------------------

--
-- Table structure for table `reset_requests`
--

CREATE TABLE `reset_requests` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `status` enum('pending','completed') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reset_requests`
--

INSERT INTO `reset_requests` (`id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(4, 3, 'completed', '2025-12-04 21:25:59', '2025-12-04 21:26:18'),
(11, 3, 'completed', '2025-12-06 13:19:17', '2025-12-06 13:19:51'),
(13, 5, 'completed', '2025-12-23 13:25:18', '2025-12-23 13:26:03'),
(14, 3, 'pending', '2026-01-20 08:58:34', '2026-01-20 08:58:34'),
(15, 8, 'pending', '2026-07-02 22:31:55', '2026-07-02 22:31:55');

-- --------------------------------------------------------

--
-- Table structure for table `restock_requests`
--

CREATE TABLE `restock_requests` (
  `id` int NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `status` enum('pending','completed','rejected') DEFAULT 'pending',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `restock_requests`
--

INSERT INTO `restock_requests` (`id`, `product_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(14, 32, 3, 'completed', '2026-01-20 09:28:30', '2026-01-20 09:30:26'),
(15, 49, 3, 'completed', '2026-01-20 10:24:49', '2026-01-20 10:26:41'),
(16, 51, 5, 'pending', '2026-06-01 20:13:03', '2026-06-01 20:13:03');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int UNSIGNED NOT NULL,
  `key` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`) VALUES
(4, 'store_name', 'KASIRKU.id'),
(5, 'store_address', 'Jln.Sawo Kabeh, Desa Dawan Kaler, Kec. Dawan, Kab. Klungkung, Bali.'),
(6, 'store_phone', '088245182690');

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`id`, `name`, `start_time`, `end_time`) VALUES
(1, 'Shift Pagi', '08:00:00', '16:00:00'),
(10, 'Shift Sore', '16:00:00', '23:00:00'),
(15, 'Sore 2', '16:00:00', '01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(2, 'PT. Putra Sentosa', '+6285942952037', 'Br. Petapan Dusun swelagiri Desa Aan Kecamatab, Aan, Kec. Banjarangkan, Kabupaten Klungkung, Bali 80752', '2025-12-08 23:46:09', '2025-12-08 23:46:09'),
(3, 'CV. PETANI', '089509376567', 'Gianyar', '2025-12-09 11:58:39', '2025-12-09 11:58:39'),
(4, 'PT. Angkasa Makanan Indo', '081226227456', 'Badung', '2025-12-14 12:17:57', '2025-12-14 12:17:57'),
(5, 'PT. Multi Bintang Indonesia', '081345678234', 'Jalan Kebo Iwa, Denpasar.', '2025-12-14 12:40:08', '2025-12-14 12:40:08'),
(6, 'PT.Bali Hai Brewery Indonesia', '089509897687', 'Jalan Raya Kampus Unud, Jimbaran.', '2025-12-14 12:41:08', '2025-12-14 12:41:08');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int UNSIGNED NOT NULL,
  `invoice_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `total_price` decimal(15,0) NOT NULL,
  `pay_amount` decimal(15,0) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `invoice_no`, `user_id`, `total_price`, `pay_amount`, `created_at`, `updated_at`) VALUES
(37, 'TRX-20251209122306', 5, 3500, 4000, '2025-12-09 12:23:06', '2025-12-09 12:23:06'),
(38, 'TRX-20251209122328', 5, 3000, 10000, '2025-12-09 12:23:28', '2025-12-09 12:23:28'),
(39, 'TRX-20251209205930', 5, 42000, 50000, '2025-12-09 20:59:30', '2025-12-09 20:59:30'),
(40, 'TRX-20251210112626', 5, 87500, 100000, '2025-12-10 11:26:26', '2025-12-10 11:26:26'),
(41, 'TRX-20251210112813', 5, 420000, 500000, '2025-12-10 11:28:13', '2025-12-10 11:28:13'),
(42, 'TRX-20251211140525', 6, 10000, 10000, '2025-12-11 14:05:25', '2025-12-11 14:05:25'),
(43, 'TRX-20251211173607', 5, 3500, 5000, '2025-12-11 17:36:07', '2025-12-11 17:36:07'),
(44, 'TRX-20251211173651', 5, 7000, 7000, '2025-12-11 17:36:51', '2025-12-11 17:36:51'),
(45, 'TRX-20251211173942', 5, 7000, 7000, '2025-12-11 17:39:42', '2025-12-11 17:39:42'),
(46, 'TRX-20251214121008', 5, 52500, 55000, '2025-12-14 12:10:08', '2025-12-14 12:10:08'),
(47, 'TRX-20251215215537', 5, 17000, 17000, '2025-12-15 21:55:37', '2025-12-15 21:55:37'),
(48, 'TRX-20251215234733', 5, 4000, 5000, '2025-12-15 23:47:33', '2025-12-15 23:47:33'),
(49, 'TRX-20251215234751', 5, 8000, 10000, '2025-12-15 23:47:51', '2025-12-15 23:47:51'),
(50, 'TRX-20251216000504', 5, 15000, 15000, '2025-12-16 00:05:04', '2025-12-16 00:05:04'),
(51, 'TRX-20251217182738', 5, 3000, 5000, '2025-12-17 18:27:38', '2025-12-17 18:27:38'),
(52, 'TRX-20251217184038', 5, 21000, 1200000000000, '2025-12-17 18:40:38', '2025-12-17 18:40:38'),
(53, 'TRX-20251218180609', 5, 256000, 260000, '2025-12-18 18:06:09', '2025-12-18 18:06:09'),
(54, 'TRX-20251218180640', 5, 80000, 80000, '2025-12-18 18:06:40', '2025-12-18 18:06:40'),
(55, 'TRX-20251219091523', 5, 8000, 8000, '2025-12-19 09:15:23', '2025-12-19 09:15:23'),
(56, 'TRX-20251221115200', 5, 4000, 5000, '2025-12-21 11:52:00', '2025-12-21 11:52:00'),
(57, 'TRX-20251221115208', 5, 4000, 5000, '2025-12-21 11:52:08', '2025-12-21 11:52:08'),
(58, 'TRX-20251221115218', 5, 4000, 4000, '2025-12-21 11:52:18', '2025-12-21 11:52:18'),
(59, 'TRX-20251222111328', 3, 139000, 140000, '2025-12-22 11:13:28', '2025-12-22 11:13:28'),
(60, 'TRX-20251223122445', 3, 35000, 50000, '2025-12-23 12:24:45', '2025-12-23 12:24:45'),
(61, 'TRX-20251223122732', 3, 120000, 120000, '2025-12-23 12:27:32', '2025-12-23 12:27:32'),
(62, 'TRX-20251223125247', 3, 400000, 400000, '2025-12-23 12:52:47', '2025-12-23 12:52:47'),
(63, 'TRX-20251223134637', 3, 5000, 5000, '2025-12-23 13:46:37', '2025-12-23 13:46:37'),
(64, 'TRX-20251223134736', 3, 5000, 5000, '2025-12-23 13:47:36', '2025-12-23 13:47:36'),
(65, 'TRX-20260104203318', 5, 4000, 4000, '2026-01-04 20:33:18', '2026-01-04 20:33:18'),
(66, 'TRX-20260104203903', 5, 4000, 5000, '2026-01-04 20:39:03', '2026-01-04 20:39:03'),
(67, 'TRX-20260104203920', 5, 4000, 5000, '2026-01-04 20:39:20', '2026-01-04 20:39:20'),
(68, 'TRX-20260104204038', 5, 7500, 10000, '2026-01-04 20:40:38', '2026-01-04 20:40:38'),
(69, 'TRX-20260104204145', 5, 8000, 10000, '2026-01-04 20:41:45', '2026-01-04 20:41:45'),
(70, 'TRX-20260104204152', 5, 4000, 5000, '2026-01-04 20:41:52', '2026-01-04 20:41:52'),
(71, 'TRX-20260105103817', 3, 8000, 5008783, '2026-01-05 10:38:17', '2026-01-05 10:38:17'),
(72, 'TRX-20260105103842', 3, 4000, 4000, '2026-01-05 10:38:42', '2026-01-05 10:38:42'),
(73, 'TRX-20260105103924', 3, 3500, 4000, '2026-01-05 10:39:24', '2026-01-05 10:39:24'),
(74, 'TRX-20260106134301', 3, 452000, 999999999999999, '2026-01-06 13:43:01', '2026-01-06 13:43:01'),
(75, 'TRX-20260119213104', 5, 5500, 10000, '2026-01-19 21:31:04', '2026-01-19 21:31:04'),
(76, 'TRX-20260120092827', 3, 21000, 21000, '2026-01-20 09:28:27', '2026-01-20 09:28:27'),
(77, 'TRX-20260531225434', 5, 5000, 5000, '2026-05-31 22:54:34', '2026-05-31 22:54:34');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_details`
--

CREATE TABLE `transaction_details` (
  `id` int UNSIGNED NOT NULL,
  `transaction_id` int UNSIGNED NOT NULL,
  `product_id` int UNSIGNED NOT NULL,
  `qty` int NOT NULL,
  `price` decimal(15,0) NOT NULL,
  `subtotal` decimal(15,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_details`
--

INSERT INTO `transaction_details` (`id`, `transaction_id`, `product_id`, `qty`, `price`, `subtotal`) VALUES
(40, 38, 13, 1, 3000, 3000),
(45, 42, 13, 1, 3000, 3000),
(68, 60, 29, 7, 5000, 35000),
(69, 61, 30, 2, 60000, 120000),
(71, 63, 29, 1, 5000, 5000),
(72, 64, 29, 1, 5000, 5000),
(84, 74, 32, 1, 7000, 7000),
(86, 75, 24, 1, 5500, 5500),
(87, 76, 32, 3, 7000, 21000),
(88, 77, 29, 1, 5000, 5000);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fullname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','kasir') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'kasir',
  `shift_start` time DEFAULT NULL,
  `shift_end` time DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `fullname`, `role`, `shift_start`, `shift_end`, `created_at`, `updated_at`) VALUES
(1, 'admin@gmail.com', '$2y$10$aPUbWcbr6j004K5qE8KJrO9zur0zwpg94L8KvFZnoUAP/B.esZyie', 'Administrator Utama', 'admin', NULL, NULL, '2025-11-28 07:24:11', NULL),
(3, 'adit@gmail.com', '$2y$10$buidN1XOtd/GtlKaHuMqyunRfc688QMWY0nuuO8VyUEVZVrkpUUR.', 'I Made Dwi Raditya', 'kasir', '08:00:00', '16:00:00', '2025-11-28 07:46:31', '2025-12-22 11:08:32'),
(5, 'sita@gmail.com', '$2y$10$/pHj/7P06F76QPQd1TuKBu1h5sua9RVFW.cxrXdFe44ymVE8gdmsO', 'Sita', 'kasir', '16:00:00', '23:00:00', '2025-12-09 12:08:13', '2025-12-23 13:26:03'),
(6, 'bahlil@gmail.com', '$2y$10$d6XtMhxX7m3s7UQkDALFaunvOVjwoN9ulW/Hmw5ZCy5Z/wKZ5cdda', 'Made Pandawa', 'kasir', '08:00:00', '16:00:00', '2025-12-11 13:55:37', '2025-12-15 21:48:55'),
(7, 'ryan@gmail.com', '$2y$10$8XGJF9UzyMT.pGcKpZkSUeaaLaaZA/rmhRooEyVnO.2dIM/kjRhdK', 'I Komang Ryan Astra Sanjaya', 'kasir', NULL, NULL, '2025-12-22 11:17:22', '2025-12-22 11:17:22'),
(8, 'gungwah@gmail.com', '$2y$10$xwiZGfin.uPO8QgQ.DVovudTU5LazFpsppBf0RbaMSDGxJBVvssjW', 'gongwah', 'kasir', NULL, NULL, '2025-12-23 11:59:07', '2025-12-23 11:59:07');

-- --------------------------------------------------------

--
-- Stand-in structure for view `view_stok_kritis`
-- (See below for the actual view)
--
CREATE TABLE `view_stok_kritis` (
`name` varchar(100)
,`stock` int
,`price` decimal(10,0)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `product_restocks`
--
ALTER TABLE `product_restocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_restocks_product_id_foreign` (`product_id`),
  ADD KEY `product_restocks_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `reset_requests`
--
ALTER TABLE `reset_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reset_requests_user_id_foreign` (`user_id`);

--
-- Indexes for table `restock_requests`
--
ALTER TABLE `restock_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_req_product` (`product_id`),
  ADD KEY `fk_req_user` (`user_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_no` (`invoice_no`),
  ADD KEY `transactions_user_id_foreign` (`user_id`);

--
-- Indexes for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_details_transaction_id_foreign` (`transaction_id`),
  ADD KEY `transaction_details_product_id_foreign` (`product_id`);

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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `product_restocks`
--
ALTER TABLE `product_restocks`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `reset_requests`
--
ALTER TABLE `reset_requests`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `restock_requests`
--
ALTER TABLE `restock_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

-- --------------------------------------------------------

--
-- Structure for view `view_stok_kritis`
--
DROP TABLE IF EXISTS `view_stok_kritis`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_stok_kritis`  AS SELECT `products`.`name` AS `name`, `products`.`stock` AS `stock`, `products`.`price` AS `price` FROM `products` WHERE (`products`.`stock` < 10) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `products_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE ON UPDATE SET NULL;

--
-- Constraints for table `product_restocks`
--
ALTER TABLE `product_restocks`
  ADD CONSTRAINT `product_restocks_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `product_restocks_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reset_requests`
--
ALTER TABLE `reset_requests`
  ADD CONSTRAINT `reset_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `restock_requests`
--
ALTER TABLE `restock_requests`
  ADD CONSTRAINT `fk_req_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_req_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD CONSTRAINT `transaction_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `transaction_details_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
