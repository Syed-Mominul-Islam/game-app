-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 02, 2026 at 07:45 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 8.4.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lawsuitd_social`
--

-- --------------------------------------------------------

--
-- Table structure for table `badges`
--

CREATE TABLE `badges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `badges`
--

INSERT INTO `badges` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
(2, 'Fugiat culpa qui opt', 'badge/1774785374_69c9135e1027d.png', '2026-01-27 19:31:36', '2026-03-29 17:56:14'),
(3, '80', 'badge/1774785362_69c913525ec66.png', '2026-03-05 05:48:18', '2026-03-29 17:56:02'),
(4, 'Super Admin', 'badge/1774785351_69c91347b007a.png', '2026-03-12 10:58:48', '2026-03-29 17:55:51'),
(5, 'COINS SELLER', 'badge/1774785334_69c913361933a.png', '2026-03-15 11:57:14', '2026-03-29 17:55:34'),
(6, '5000M', 'badge/1774785323_69c9132b31969.png', '2026-03-15 11:57:43', '2026-03-29 17:55:23'),
(7, 'Shining Queen', 'badge/1774785308_69c9131c1156b.png', '2026-03-15 12:06:43', '2026-03-29 17:55:08'),
(8, 'SEASON 22  BILLIONAIRE CHALLENGE', 'badge/1774785163_69c9128b0b4b4.png', '2026-03-15 12:07:08', '2026-03-29 17:52:43'),
(9, 'Annual King Championship  TOP 2', 'badge/1774785137_69c912711b3f6.png', '2026-03-15 12:07:32', '2026-03-29 17:52:17'),
(10, 'Islamic New Year Super Rebate', 'badge/1774785117_69c9125dd9f76.png', '2026-03-15 12:07:56', '2026-03-29 17:51:57'),
(11, 'DREAM WEDDING', 'badge/1774785106_69c912521b125.png', '2026-03-15 12:08:13', '2026-03-29 17:51:46'),
(12, '120M', 'badge/1774785408_69c913806a651.png', '2026-03-29 17:56:48', '2026-03-29 17:56:48'),
(13, '100K', 'badge/1774785458_69c913b2214a3.png', '2026-03-29 17:57:38', '2026-03-29 17:57:38');

-- --------------------------------------------------------

--
-- Table structure for table `beauty_effects`
--

CREATE TABLE `beauty_effects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beauty_effects`
--

INSERT INTO `beauty_effects` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
(3, 'Flirt', 'beauty_effect/1770085265_69815b91230dc.gif', '2026-02-03 02:21:05', '2026-02-03 02:21:05');

-- --------------------------------------------------------

--
-- Table structure for table `buy_frames`
--

CREATE TABLE `buy_frames` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `frame_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('Paid','Pending') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buy_frames`
--

INSERT INTO `buy_frames` (`id`, `frame_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 7, 'Paid', '2026-01-27 19:24:37', '2026-01-27 19:24:37'),
(2, 3, 11, 'Paid', '2026-01-29 23:52:28', '2026-01-29 23:52:28'),
(3, 3, 8, 'Paid', '2026-01-30 00:28:39', '2026-01-30 00:28:39'),
(4, 21, 8, 'Paid', '2026-02-08 06:14:19', '2026-02-08 06:14:19'),
(6, 8, 8, 'Paid', '2026-02-12 13:45:45', '2026-02-12 13:45:45'),
(9, 6, 28, 'Paid', '2026-02-13 16:58:07', '2026-02-13 16:58:07'),
(10, 8, 28, 'Paid', '2026-02-13 16:59:36', '2026-02-13 16:59:36'),
(13, 31, 28, 'Paid', '2026-02-14 06:44:23', '2026-02-14 06:44:23'),
(14, 3, 28, 'Paid', '2026-02-16 08:04:52', '2026-02-16 08:04:52'),
(15, 22, 28, 'Paid', '2026-02-17 04:22:23', '2026-02-17 04:22:23'),
(16, 30, 28, 'Paid', '2026-02-17 04:46:53', '2026-02-17 04:46:53'),
(17, 32, 8, 'Paid', '2026-02-18 10:44:06', '2026-02-18 10:44:06'),
(18, 31, 33, 'Paid', '2026-02-18 12:38:08', '2026-02-18 12:38:08'),
(20, 51, 8, 'Paid', '2026-02-18 20:20:33', '2026-02-18 20:20:33'),
(21, 64, 35, 'Paid', '2026-02-22 22:34:29', '2026-02-22 22:34:29'),
(22, 21, 35, 'Paid', '2026-02-22 22:35:55', '2026-02-22 22:35:55'),
(23, 58, 35, 'Paid', '2026-02-22 22:38:10', '2026-02-22 22:38:10'),
(24, 38, 35, 'Paid', '2026-02-22 22:41:29', '2026-02-22 22:41:29'),
(25, 64, 8, 'Paid', '2026-02-22 22:41:52', '2026-02-22 22:41:52'),
(26, 54, 8, 'Paid', '2026-02-22 22:43:49', '2026-02-22 22:43:49'),
(27, 42, 8, 'Paid', '2026-02-22 22:44:59', '2026-02-22 22:44:59'),
(28, 58, 8, 'Paid', '2026-02-22 22:47:33', '2026-02-22 22:47:33'),
(29, 30, 8, 'Paid', '2026-02-22 23:01:12', '2026-02-22 23:01:12'),
(34, 28, 11, 'Paid', '2026-03-08 03:21:51', '2026-03-08 03:21:51'),
(36, 48, 11, 'Paid', '2026-03-08 10:44:48', '2026-03-08 10:44:48'),
(37, 42, 11, 'Paid', '2026-03-08 10:44:59', '2026-03-08 10:44:59'),
(38, 69, 40, 'Paid', '2026-03-08 10:45:59', '2026-03-08 10:45:59'),
(40, 30, 11, 'Paid', '2026-03-08 10:49:05', '2026-03-08 10:49:05'),
(41, 30, 40, 'Paid', '2026-03-08 10:49:35', '2026-03-08 10:49:35'),
(42, 38, 11, 'Paid', '2026-03-08 10:51:04', '2026-03-08 10:51:04'),
(43, 28, 8, 'Paid', '2026-03-08 13:20:03', '2026-03-08 13:20:03'),
(44, 52, 40, 'Paid', '2026-03-10 10:48:17', '2026-03-10 10:48:17'),
(45, 69, 28, 'Paid', '2026-03-11 09:16:21', '2026-03-11 09:16:21'),
(46, 28, 28, 'Paid', '2026-03-13 21:12:59', '2026-03-13 21:12:59'),
(47, 48, 34, 'Paid', '2026-03-21 17:25:32', '2026-03-21 17:25:32'),
(48, 64, 43, 'Paid', '2026-03-21 18:24:20', '2026-03-21 18:24:20'),
(49, 55, 34, 'Paid', '2026-03-21 19:51:26', '2026-03-21 19:51:26'),
(50, 41, 34, 'Paid', '2026-03-21 19:55:45', '2026-03-21 19:55:45'),
(51, 54, 43, 'Paid', '2026-03-22 20:16:21', '2026-03-22 20:16:21'),
(52, 52, 34, 'Paid', '2026-03-22 20:19:35', '2026-03-22 20:19:35'),
(53, 64, 28, 'Paid', '2026-03-26 19:41:02', '2026-03-26 19:41:02'),
(56, 64, 34, 'Paid', '2026-03-27 21:02:39', '2026-03-27 21:02:39'),
(57, 64, 44, 'Paid', '2026-03-27 21:13:24', '2026-03-27 21:13:24'),
(58, 49, 34, 'Paid', '2026-03-27 21:14:29', '2026-03-27 21:14:29'),
(59, 6, 40, 'Paid', '2026-03-28 17:13:35', '2026-03-28 17:13:35'),
(60, 93, 34, 'Paid', '2026-03-29 17:02:37', '2026-03-29 17:02:37'),
(63, 32, 34, 'Paid', '2026-03-29 17:05:36', '2026-03-29 17:05:36'),
(64, 52, 44, 'Paid', '2026-03-29 22:12:05', '2026-03-29 22:12:05'),
(65, 54, 34, 'Paid', '2026-03-30 21:11:36', '2026-03-30 21:11:36');

-- --------------------------------------------------------

--
-- Table structure for table `buy_rides`
--

CREATE TABLE `buy_rides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ride_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('Paid','Pending') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buy_rides`
--

INSERT INTO `buy_rides` (`id`, `ride_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(11, 52, 8, 'Paid', '2026-02-23 22:41:37', '2026-02-23 22:41:37'),
(13, 68, 8, 'Paid', '2026-03-06 10:01:44', '2026-03-06 10:01:44'),
(14, 75, 11, 'Paid', '2026-03-08 10:46:38', '2026-03-08 10:46:38'),
(15, 74, 34, 'Paid', '2026-03-22 20:17:06', '2026-03-22 20:17:06');

-- --------------------------------------------------------

--
-- Table structure for table `buy_themes`
--

CREATE TABLE `buy_themes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `theme_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('Paid','Pending') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buy_themes`
--

INSERT INTO `buy_themes` (`id`, `theme_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(8, 12, 8, 'Paid', '2026-02-18 21:42:06', '2026-02-18 21:42:06'),
(9, 10, 8, 'Paid', '2026-02-18 21:42:11', '2026-02-18 21:42:11'),
(10, 11, 8, 'Paid', '2026-02-18 21:44:41', '2026-02-18 21:44:41'),
(15, 11, 38, 'Paid', '2026-02-25 16:09:29', '2026-02-25 16:09:29'),
(18, 15, 38, 'Paid', '2026-02-27 13:56:58', '2026-02-27 13:56:58'),
(19, 15, 8, 'Paid', '2026-03-06 09:55:03', '2026-03-06 09:55:03'),
(20, 15, 11, 'Paid', '2026-03-08 03:18:55', '2026-03-08 03:18:55'),
(21, 12, 11, 'Paid', '2026-03-08 13:15:48', '2026-03-08 13:15:48'),
(22, 16, 8, 'Paid', '2026-03-10 22:50:19', '2026-03-10 22:50:19'),
(23, 21, 8, 'Paid', '2026-03-11 18:23:44', '2026-03-11 18:23:44'),
(24, 12, 34, 'Paid', '2026-03-21 17:29:05', '2026-03-21 17:29:05'),
(25, 22, 34, 'Paid', '2026-03-21 19:55:22', '2026-03-21 19:55:22'),
(26, 15, 34, 'Paid', '2026-03-24 19:49:12', '2026-03-24 19:49:12'),
(27, 16, 40, 'Paid', '2026-03-29 09:49:11', '2026-03-29 09:49:11');

-- --------------------------------------------------------

--
-- Table structure for table `buy_uniques`
--

CREATE TABLE `buy_uniques` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unique_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('Paid','Pending') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buy_uniques`
--

INSERT INTO `buy_uniques` (`id`, `unique_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(3, 10, 28, 'Paid', '2026-02-22 14:18:21', '2026-02-22 14:18:21'),
(4, 6, 35, 'Paid', '2026-02-22 16:14:24', '2026-02-22 16:14:24'),
(5, 8, 8, 'Paid', '2026-02-22 19:35:32', '2026-02-22 19:35:32'),
(7, 9, 44, 'Paid', '2026-03-27 21:15:08', '2026-03-27 21:15:08'),
(8, 5, 44, 'Paid', '2026-03-29 22:10:51', '2026-03-29 22:10:51');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vip_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `vip_id`, `image`, `created_at`, `updated_at`) VALUES
(4, 5, 'cars/1772849749_69ab8a55576d2.svga', '2026-02-14 10:26:33', '2026-03-07 08:15:49'),
(6, 7, 'cars/1772849980_69ab8b3c23697.svga', '2026-03-05 12:57:50', '2026-03-07 08:19:40'),
(7, 12, 'cars/1772745760_69a9f42067c5f.svga', '2026-03-05 21:27:49', '2026-03-06 03:22:40'),
(8, 11, 'cars/1772772696_69aa5d582d98e.svga', '2026-03-06 10:51:36', '2026-03-06 10:51:36'),
(9, 9, 'cars/1772772791_69aa5db7b94d4.svga', '2026-03-06 10:53:11', '2026-03-06 10:53:11'),
(10, 10, 'cars/1772772992_69aa5e80ef3ac.svga', '2026-03-06 10:56:32', '2026-03-06 10:56:32'),
(11, 8, 'cars/1772849282_69ab88827a72a.svga', '2026-03-06 10:59:12', '2026-03-07 08:08:02');

-- --------------------------------------------------------

--
-- Table structure for table `coin_plans`
--

CREATE TABLE `coin_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `coins` varchar(30) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `product_key` varchar(40) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coin_plans`
--

INSERT INTO `coin_plans` (`id`, `coins`, `amount`, `product_key`, `created_at`, `updated_at`) VALUES
(1, '1000000', 19.00, 'hhdfu-jdfyu-order', '2026-01-20 13:50:44', '2026-02-17 12:58:29'),
(2, '2000000', 37.00, 'hhdfu-jdfyu-order', '2026-01-28 08:39:52', '2026-02-17 12:59:08'),
(3, '3500000', 66.00, 'hhdfu-jdfyu-order', '2026-01-28 08:40:08', '2026-02-17 13:02:47'),
(4, '4000000', 76.00, 'hhdfu-jdfyu-order', '2026-02-03 15:37:05', '2026-02-17 13:03:54');

-- --------------------------------------------------------

--
-- Table structure for table `coin_topups`
--

CREATE TABLE `coin_topups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `coins` bigint(20) UNSIGNED NOT NULL,
  `amount_minor` int(10) UNSIGNED NOT NULL,
  `currency` varchar(3) NOT NULL,
  `status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `stripe_session_id` varchar(255) DEFAULT NULL,
  `stripe_payment_intent_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coin_topups`
--

INSERT INTO `coin_topups` (`id`, `user_id`, `coins`, `amount_minor`, `currency`, `status`, `stripe_session_id`, `stripe_payment_intent_id`, `created_at`, `updated_at`) VALUES
(7, 7, 99771, 123000, 'BDT', 'failed', NULL, NULL, '2026-01-27 16:16:43', '2026-01-27 16:16:43'),
(8, 7, 99771, 123000, 'BDT', 'pending', 'cs_test_a1t9ftzqEolyrhgoCY7ch8zxiS6GsMbyjYUVOfAOJip9fJdBLtIgsNLPrl', NULL, '2026-01-27 16:55:27', '2026-01-27 16:55:28'),
(9, 7, 99771, 123000, 'BDT', 'pending', 'cs_test_a1DBrILACwxhVG93FJylOOKRE7zWDmuHECmXRyP3FO9BTHeWuYvMTSHrsf', NULL, '2026-01-27 17:33:15', '2026-01-27 17:33:16'),
(10, 7, 15222, 305123, 'BDT', 'pending', 'cs_test_a1ZJFllJjnwSh3j80ow8nL5l45qnxtae9LQRllRHZnjxIe50WKSLqXIfSV', NULL, '2026-01-27 17:43:01', '2026-01-27 17:43:02'),
(11, 7, 811, 1000, 'BDT', 'failed', NULL, NULL, '2026-01-27 17:47:11', '2026-01-27 17:47:12'),
(12, 7, 8111, 10000, 'BDT', 'pending', 'cs_test_a174pojQ6m4exAKBIpbF5noLhr1mkRNnS423tItDW1ZPv2eovAA36ZgkNh', NULL, '2026-01-27 17:47:39', '2026-01-27 17:47:39'),
(13, 7, 98901, 123000, 'BDT', 'pending', 'cs_test_a1pG0npBV8Q7zNyFadZRnGdQZTEFJIyXYwPG5PApKfcjZ1ZGBnjicUzMmk', NULL, '2026-01-30 13:55:30', '2026-01-30 13:55:31'),
(14, 7, 100000, 124366, 'BDT', 'pending', 'cs_test_a1WQ03uSIhj5UMEW3wM0sL1Biq0MN8rF5NMpd6bnuXXudgZyP0YXZyaTh0', NULL, '2026-01-30 13:56:00', '2026-01-30 13:56:00'),
(15, 7, 100000, 124058, 'BDT', 'pending', 'cs_test_a1Lx9O7sKgvxBlrUFEltnvBj0Svpmft1bVVWio6chNbO6Y2zlo5OL49jE5', NULL, '2026-02-01 06:24:13', '2026-02-01 06:24:13'),
(16, 7, 99146, 123000, 'BDT', 'pending', 'cs_test_a1tqOAAAa4kOTXInb3NiiFVMXXHMcoSKvUIQexyw8WsI6n01d6nTfK2tek', NULL, '2026-02-01 06:24:29', '2026-02-01 06:24:30'),
(17, 7, 8056, 10000, 'BDT', 'pending', 'cs_test_a1ySBD4fTmNmPvvnMy61UIHIqnUMaazTJTcTOhVa32wPLpedWiNA9kMNps', NULL, '2026-02-02 16:30:37', '2026-02-02 16:30:38'),
(18, 7, 98072, 123000, 'BDT', 'pending', 'cs_test_a1RRRPKm1x81DsVmCUUhttBK1EpVhoImgoIvmc6blFJgHDWzza6Ci0XU6V', NULL, '2026-02-25 14:23:47', '2026-02-25 14:23:47'),
(19, 7, 1000000, 59574, 'BDT', 'pending', 'cs_test_a1o5wuXQgv8sPExldP5QhgSupeBzRv1x7nNIZdmlExw8cJyt8AERlpAQwy', NULL, '2026-02-25 14:24:02', '2026-02-25 14:24:02'),
(20, 28, 39866, 50000, 'BDT', 'pending', 'cs_test_a1exp3jQSA4YZsnvY8bNjudtVZgha0HdzXd1JdftVda3bRJUkLbFGL0bW8', NULL, '2026-02-25 14:33:59', '2026-02-25 14:33:59'),
(21, 28, 2903, 3600, 'BDT', 'failed', NULL, NULL, '2026-03-07 12:24:50', '2026-03-07 12:24:50'),
(22, 28, 64515, 80000, 'BDT', 'pending', 'cs_test_a1vVJCI7pFBiPse4GBEazd82lBTlI87D7Qh9cRiFDfXYv1mv9mwrlQlVvj', NULL, '2026-03-07 12:25:06', '2026-03-07 12:25:06'),
(23, 40, 21487, 20000, 'INR', 'pending', 'cs_test_a1nsv2X7UoDJvLJ7iy2YJjXmk4dOhzo9O6J6ViKLIwttQ3c4kzNTdQWnYN', NULL, '2026-03-07 23:53:36', '2026-03-07 23:53:37'),
(24, 11, 8063, 10000, 'BDT', 'pending', 'cs_test_a1UIBGRuUOaRaWFf1Ya3AsIWNVMMRUQGmO0NuAKrD6iGB9XQIGC9QNHXMv', NULL, '2026-03-08 10:59:30', '2026-03-08 10:59:31'),
(25, 8, 49064054, 500000, 'USD', 'pending', 'cs_test_a1JX415eLQMywkgICpmlJ54HmMjVT1h9bgmmZKksM9LFWsVItCvdzk3wHp', NULL, '2026-03-11 22:49:51', '2026-03-11 22:49:51'),
(26, 40, 80040, 100000, 'BDT', 'pending', 'cs_test_a1iZ1EiSSzsbqMXLly8PdUN8ZPbHIMIm9rXBdSb21KfdlRq4eoyvj6VsT1', NULL, '2026-03-13 22:28:08', '2026-03-13 22:28:08'),
(27, 40, 800409, 1000000, 'BDT', 'pending', 'cs_test_a1fYTHIroLm7XhUIokfrgY5W0HSPIyr0eDI5bQ0rUVWt77bPVDRHK57Z98', NULL, '2026-03-13 22:29:44', '2026-03-13 22:29:45'),
(28, 28, 1000000, 59274, 'BDT', 'pending', 'cs_test_a1N3FPQCHGVG7ux89yy7cWv7jCyOoTMVoYyfKFyVIFRZkdoIo6JBGMCOjz', NULL, '2026-03-14 20:54:32', '2026-03-14 20:54:32'),
(29, 8, 4006823, 5000000, 'BDT', 'pending', 'cs_test_a1iwcEmv28RAojtQrXtRXcOoYMQfse3vHsQ8YcdLEvwpOwy3Jw9NzrbVLD', NULL, '2026-03-14 20:58:42', '2026-03-14 20:58:42'),
(30, 28, 1000000, 59274, 'BDT', 'pending', 'cs_test_a1KWDWB3wXvHMkCUeMEdKASZifKmnDNAix9K2G1H5pocwskX95YRcENWE2', NULL, '2026-03-14 21:00:28', '2026-03-14 21:00:28'),
(31, 7, 1000000, 59274, 'BDT', 'pending', 'cs_test_a1WiYo9ujZxAWMBlwHDPXvskvZdxD3YBv7OJ7OzG38FWxeKICtKf0VqlzR', NULL, '2026-03-14 21:57:52', '2026-03-14 21:57:53'),
(32, 7, 1000000, 59274, 'BDT', 'pending', 'cs_test_a1CamGEv5eRZ5VV4LXOVKmEACH9aHUMVhmibYJa8s9IxclbvVjgN30FfYT', NULL, '2026-03-14 22:01:41', '2026-03-14 22:01:41'),
(33, 34, 1000000, 59181, 'BDT', 'pending', 'cs_test_a1RKQSWlR2UYD7gAYrVR96b0tAQzVPNViMG8NSwuqhKzjVHujUssLgcxKn', NULL, '2026-03-21 17:20:32', '2026-03-21 17:20:33'),
(34, 43, 1000000, 59181, 'BDT', 'pending', 'cs_test_a1KkXa1E9oERktHaoFFiY4IaguNXS0piy7vPDeXmqKq4psGFcldKM4ZurV', NULL, '2026-03-21 18:17:00', '2026-03-21 18:17:00'),
(35, 34, 1000000, 59079, 'BDT', 'pending', 'cs_test_a1TNhBuHyutj2vvwmkRtu4RGy0BssOMwNKPs9Qj1UTGxbZwvYdRnpjvMYN', NULL, '2026-03-24 19:51:28', '2026-03-24 19:51:29'),
(36, 44, 1000000, 58112, 'BDT', 'pending', 'cs_test_a1n4x3BpGyBMFqkmAimvCqAWq0JkK9KdDgfQuI8PRpy85qvMoFDLRggwQp', NULL, '2026-03-28 17:02:58', '2026-03-28 17:02:58'),
(37, 44, 1000000, 58112, 'BDT', 'pending', 'cs_test_a11cHH30mHoZ1CcyoVp3ngAAk37sePyqVEmc5WKGO97g3LhQ6oh6HzbOnb', NULL, '2026-03-28 17:03:49', '2026-03-28 17:03:50');

-- --------------------------------------------------------

--
-- Table structure for table `coin_transactions`
--

CREATE TABLE `coin_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `added_id` bigint(20) UNSIGNED DEFAULT NULL,
  `recept_id` bigint(20) UNSIGNED DEFAULT NULL,
  `send_id` bigint(20) UNSIGNED DEFAULT NULL,
  `coin` varchar(20) NOT NULL,
  `type` enum('Deducted','Income') DEFAULT NULL,
  `account_type` enum('Deducted','Added','Sent') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coin_transactions`
--

INSERT INTO `coin_transactions` (`id`, `added_id`, `recept_id`, `send_id`, `coin`, `type`, `account_type`, `created_at`, `updated_at`) VALUES
(15, 2, 36, NULL, '700', 'Income', 'Added', '2026-03-11 20:25:53', '2026-03-11 20:25:53'),
(16, 2, 36, NULL, '20', 'Deducted', 'Deducted', '2026-03-11 20:26:24', '2026-03-11 20:26:24'),
(17, 34, 40, NULL, '500000', 'Deducted', 'Deducted', '2026-03-11 22:20:47', '2026-03-11 22:20:47'),
(18, 34, 40, NULL, '500000', 'Deducted', 'Deducted', '2026-03-11 22:21:31', '2026-03-11 22:21:31'),
(19, 34, 40, NULL, '998340000', 'Deducted', 'Deducted', '2026-03-11 22:22:10', '2026-03-11 22:22:10'),
(20, 34, 11, NULL, '300000', 'Deducted', 'Deducted', '2026-03-12 05:54:01', '2026-03-12 05:54:01'),
(21, 34, 11, NULL, '270000', 'Deducted', 'Deducted', '2026-03-12 05:54:37', '2026-03-12 05:54:37'),
(22, 34, 34, NULL, '50000000', 'Income', 'Added', '2026-03-21 17:24:36', '2026-03-21 17:24:36'),
(23, 34, 43, NULL, '5000000000', 'Income', 'Added', '2026-03-21 18:03:42', '2026-03-21 18:03:42'),
(24, 34, 43, NULL, '50000000', 'Deducted', 'Deducted', '2026-03-21 18:26:15', '2026-03-21 18:26:15'),
(25, 34, 43, NULL, '655022704', 'Deducted', 'Deducted', '2026-03-21 18:26:35', '2026-03-21 18:26:35'),
(26, 34, 43, NULL, '5000000', 'Income', 'Added', '2026-03-21 18:27:34', '2026-03-21 18:27:34'),
(27, 34, 43, NULL, '500000', 'Deducted', 'Deducted', '2026-03-21 18:30:50', '2026-03-21 18:30:50'),
(28, 34, 43, NULL, '4500000', 'Deducted', 'Deducted', '2026-03-21 18:31:05', '2026-03-21 18:31:05'),
(29, 34, 43, NULL, '100000', 'Income', 'Added', '2026-03-21 18:31:39', '2026-03-21 18:31:39'),
(30, 34, 33, NULL, '50000000', 'Deducted', 'Deducted', '2026-03-21 18:39:31', '2026-03-21 18:39:31'),
(31, 34, 34, NULL, '49994000', 'Deducted', 'Deducted', '2026-03-21 18:39:54', '2026-03-21 18:39:54'),
(32, 34, 34, NULL, '100000', 'Income', 'Added', '2026-03-21 18:40:08', '2026-03-21 18:40:08'),
(33, 34, 34, NULL, '100000', 'Income', 'Added', '2026-03-21 18:44:29', '2026-03-21 18:44:29'),
(34, 34, 34, NULL, '1000000', 'Income', 'Added', '2026-03-21 19:48:36', '2026-03-21 19:48:36'),
(35, 34, 44, NULL, '500000000', 'Income', 'Added', '2026-03-27 21:11:21', '2026-03-27 21:11:21'),
(36, 34, 34, NULL, '5000000000', 'Income', 'Added', '2026-03-29 13:17:36', '2026-03-29 13:17:36');

-- --------------------------------------------------------

--
-- Table structure for table `coin_withdraws`
--

CREATE TABLE `coin_withdraws` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `coins` varchar(30) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coin_withdraws`
--

INSERT INTO `coin_withdraws` (`id`, `coins`, `amount`, `created_at`, `updated_at`) VALUES
(3, '600000', 50.00, '2026-01-28 08:27:51', '2026-02-03 15:31:58'),
(10, '1200000', 60.00, '2026-02-21 21:54:41', '2026-03-07 16:55:41'),
(11, '100000', 10.00, '2026-03-14 21:12:02', '2026-03-14 21:12:02'),
(12, '360000', 20.00, '2026-03-14 21:12:11', '2026-03-14 21:12:11');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `content_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED NOT NULL,
  `comment` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contents`
--

CREATE TABLE `contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(80) DEFAULT NULL,
  `type` enum('text','video') DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contents`
--

INSERT INTO `contents` (`id`, `title`, `image`, `type`, `content`, `user_id`, `created_at`, `updated_at`) VALUES
(2, 'Updated video title', NULL, 'video', 'content_videos/1700_xxx.mp4', 7, '2026-01-24 12:57:33', '2026-01-24 13:06:45'),
(6, 'Another post', NULL, 'text', 'Hello this is my Another post', 7, '2026-01-24 13:04:33', '2026-01-24 13:04:33'),
(7, 'title', NULL, 'video', 'content_videos/1700_xxx.mp4', 7, '2026-01-24 17:53:17', '2026-01-24 17:53:17'),
(8, 'Another post', NULL, 'text', 'Hello this is my Another post', 7, '2026-01-24 17:53:26', '2026-01-24 17:53:26'),
(13, 'hj', NULL, 'text', 'hhhh', 13, '2026-01-24 18:46:50', '2026-01-24 18:46:50'),
(16, 'ooo', '/tmp/phpa121T8', 'text', 'ooooo', 13, '2026-01-25 07:49:24', '2026-01-25 07:49:24'),
(17, 'hhj', '/tmp/phprMfWyH', 'text', 'uuj', 13, '2026-01-25 08:20:09', '2026-01-25 08:20:09'),
(18, 'hh', NULL, 'text', 'y', 13, '2026-01-25 08:21:06', '2026-01-25 08:21:06'),
(21, 'hi', '/tmp/phpmLMlgy', 'text', 'hi2', 22, '2026-01-28 17:11:50', '2026-01-28 17:11:50'),
(23, 'title', NULL, 'video', 'content_videos/1700_xxx.mp4', 7, '2026-01-29 18:27:05', '2026-01-29 18:27:05'),
(24, 'ঘহ', NULL, 'video', 'হহহু', 7, '2026-01-30 14:02:22', '2026-01-30 14:02:22'),
(26, 'title', NULL, 'video', 'social_media__video/1769802261_697d0a15a649c.mp4', 7, '2026-01-30 19:44:21', '2026-01-30 19:44:21'),
(27, 'uhuguubuvu', NULL, 'video', 'social_media__video/1769944975_697f378fdde94.mp4', 28, '2026-02-01 11:22:55', '2026-02-01 11:22:55'),
(28, '\"পবিত্র রমজান মাস আসছে 🌙 প্রস্তুত হোন ইবাদতের জন্য\"', 'social_media_image/1770006787_69802903dedde.jpg', 'text', 'পবিত্র রমজান মাস আসছে 🌙 প্রস্তুত হোন ইবাদতের জন্য\"', 8, '2026-02-02 04:33:07', '2026-02-02 04:33:07'),
(29, 'eid', 'social_media_image/1773763190_69b97a76f2df0.jpg', 'text', 'tst', 28, '2026-03-17 21:59:50', '2026-03-17 21:59:50');

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conversations`
--

INSERT INTO `conversations` (`id`, `last_message_at`, `created_at`, `updated_at`) VALUES
(1, '2026-01-29 05:13:30', '2026-01-21 14:46:30', '2026-01-29 05:13:30');

-- --------------------------------------------------------

--
-- Table structure for table `conversation_users`
--

CREATE TABLE `conversation_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conversation_users`
--

INSERT INTO `conversation_users` (`id`, `conversation_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 7, '2026-01-21 14:46:30', '2026-01-21 14:46:30'),
(2, 1, 5, '2026-01-21 14:46:30', '2026-01-21 14:46:30');

-- --------------------------------------------------------

--
-- Table structure for table `elements`
--

CREATE TABLE `elements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(40) DEFAULT NULL,
  `animation` varchar(100) DEFAULT NULL,
  `sound` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `elements`
--

INSERT INTO `elements` (`id`, `title`, `animation`, `sound`, `created_at`, `updated_at`) VALUES
(7, 'lion entry 2.svga', 'element_files/animations/1769865320_697e00685abcc.png', 'element_files/sounds/1769865320_697e00685b118.mp4', '2026-01-30 01:19:15', '2026-01-31 13:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `entrance_effects`
--

CREATE TABLE `entrance_effects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vip_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `entrance_effects`
--

INSERT INTO `entrance_effects` (`id`, `vip_id`, `image`, `created_at`, `updated_at`) VALUES
(4, 5, 'entrance/1774100494_69bea00e22fc1.svga', '2026-02-14 10:26:33', '2026-03-21 19:41:34'),
(6, 7, 'entrance/1774100291_69be9f4329d06.svga', '2026-03-05 12:57:49', '2026-03-21 19:38:11'),
(7, 11, 'entrance/1772698332_69a93adc6cc13.svga', '2026-03-05 14:12:12', '2026-03-05 14:12:12'),
(8, 12, 'entrance/1774025713_69bd7bf1e61b2.svga', '2026-03-05 20:57:44', '2026-03-20 22:55:13'),
(9, 10, 'entrance/1774099078_69be9a8646ac2.svga', '2026-03-21 00:07:14', '2026-03-21 19:17:58'),
(10, 9, 'entrance/1774071172_69be2d8473dcb.svga', '2026-03-21 11:32:52', '2026-03-21 11:32:52'),
(11, 8, 'entrance/1774099961_69be9df9f307f.svga', '2026-03-21 19:30:31', '2026-03-21 19:32:41');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flying_messages`
--

CREATE TABLE `flying_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vip_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `flying_messages`
--

INSERT INTO `flying_messages` (`id`, `vip_id`, `image`, `created_at`, `updated_at`) VALUES
(4, 5, 'flying/1774100494_69bea00e2400f.svga', '2026-02-14 10:26:33', '2026-03-21 19:41:34'),
(6, 7, 'flying/1774100291_69be9f432ac66.svga', '2026-03-05 12:57:50', '2026-03-21 19:38:11'),
(7, 12, 'flying/1774025824_69bd7c6001f3f.svga', '2026-03-05 21:23:31', '2026-03-20 22:57:04'),
(8, 11, 'flying/1774028582_69bd87268e143.svga', '2026-03-20 23:43:02', '2026-03-20 23:43:02'),
(9, 10, 'flying/1774099150_69be9ace1855a.svga', '2026-03-21 19:19:10', '2026-03-21 19:19:10'),
(10, 9, 'flying/1774099446_69be9bf62f65a.svga', '2026-03-21 19:24:06', '2026-03-21 19:24:06'),
(11, 8, 'flying/1774099890_69be9db213510.svga', '2026-03-21 19:31:30', '2026-03-21 19:31:30');

-- --------------------------------------------------------

--
-- Table structure for table `frames`
--

CREATE TABLE `frames` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `frame_name` varchar(30) NOT NULL,
  `coins` varchar(255) NOT NULL,
  `validity_type` varchar(40) NOT NULL,
  `validity` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `frames`
--

INSERT INTO `frames` (`id`, `frame_name`, `coins`, `validity_type`, `validity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(3, '3D3', '250', 'Days', '1', 'frame/1769178052_697383c454593.webp', 'active', '2026-01-23 14:20:52', '2026-03-18 22:13:37'),
(6, '3D2', '100', 'Days', '1', 'frame/1769961061_697f766507ec7.webp', 'active', '2026-01-30 16:18:55', '2026-03-18 22:13:13'),
(8, '3D', '100', 'Days', '1', 'frame/1769961142_697f76b614173.webp', 'active', '2026-02-01 15:02:07', '2026-03-18 22:12:27'),
(21, '1V1', '3000', 'Days', '7', 'frame/1770526908_698818bc03390.svga', 'active', '2026-02-08 05:01:48', '2026-03-18 22:10:48'),
(22, 'Love', '20000', 'Days', '7', 'frame/1770652836_698a04a4cdf98.svga', 'active', '2026-02-09 16:00:36', '2026-03-18 22:09:21'),
(28, 'Coin Seller', '100000000', 'Years', '1', 'frame/1771086339_6990a2031a3bd.svga', 'active', '2026-02-14 06:33:40', '2026-03-18 22:07:57'),
(29, 'Agency', '500000', 'Days', '30', 'frame/1771051488_699019e0a1073.svga', 'active', '2026-02-14 06:38:58', '2026-03-18 22:06:48'),
(30, 'HOST', '100', 'Days', '30', 'frame/1771051275_6990190b4f801.svga', 'active', '2026-02-14 06:41:15', '2026-03-18 22:06:10'),
(31, 'ADMIN', '1000000000000', 'Months', '30', 'frame/1771051340_6990194c8259b.svga', 'active', '2026-02-14 06:42:20', '2026-02-19 09:23:04'),
(32, 'Super admin', '1000000', 'Days', '7', 'frame/1771051712_69901ac06fd27.svga', 'active', '2026-02-14 06:48:32', '2026-03-18 22:04:56'),
(33, 'BD', '5000000', 'Days', '7', 'frame/1771051759_69901aef8d1c8.svga', 'active', '2026-02-14 06:49:19', '2026-03-18 22:04:17'),
(38, 'TOP 1', '10000', 'Days', '7', 'frame/1771419983_6995b94f60838.svga', 'active', '2026-02-18 19:06:23', '2026-03-18 22:03:09'),
(39, 'Badge frame', '10000', 'Days', '7', 'frame/1771420207_6995ba2f77a72.svga', 'active', '2026-02-18 19:10:07', '2026-03-18 22:02:12'),
(40, 'Topi 2', '15000', 'Days', '7', 'frame/1771420253_6995ba5d8d769.svga', 'active', '2026-02-18 19:10:53', '2026-03-18 22:01:08'),
(41, 'Topi', '10000', 'Days', '7', 'frame/1771420289_6995ba81575dd.svga', 'active', '2026-02-18 19:11:29', '2026-03-18 22:00:19'),
(42, 'Flying snake', '10000', 'Days', '7', 'frame/1771420321_6995baa121806.svga', 'active', '2026-02-18 19:12:01', '2026-03-18 21:59:26'),
(44, 'Gem-1', '8000', 'Days', '7', 'frame/1771420784_6995bc708a407.svga', 'active', '2026-02-18 19:19:44', '2026-03-18 21:57:49'),
(45, '2026', '2026', 'Days', '7', 'frame/1771420904_6995bce899d3f.svga', 'active', '2026-02-18 19:21:44', '2026-03-18 21:56:47'),
(47, 'TOP 1', '6000', 'Days', '7', 'frame/1771421272_6995be58389af.svga', 'active', '2026-02-18 19:27:52', '2026-03-18 21:56:01'),
(48, 'TOP 2', '6000', 'Days', '7', 'frame/1771421553_6995bf71b9d36.svga', 'active', '2026-02-18 19:32:33', '2026-03-18 21:55:17'),
(49, 'Dollar Arabian', '5000', 'Days', '7', 'frame/1771421614_6995bfae8f4b8.svga', 'active', '2026-02-18 19:33:34', '2026-03-18 21:54:11'),
(50, 'Gold box', '5000', 'Days', '7', 'frame/1771421683_6995bff3f3897.svga', 'active', '2026-02-18 19:34:44', '2026-03-18 21:52:25'),
(51, 'Mr. TANZIL.', '500000000', 'Years', '5', 'frame/1771421745_6995c0310e62a.svga', 'active', '2026-02-18 19:35:45', '2026-03-18 21:51:26'),
(52, 'pink Yue Live', '600000', 'Days', '15', 'frame/1771421842_6995c092613de.svga', 'active', '2026-02-18 19:37:22', '2026-03-18 21:50:14'),
(54, 'Golden car', '10000', 'Days', '7', 'frame/1771423040_6995c540b4fa6.svga', 'active', '2026-02-18 19:57:20', '2026-03-18 21:49:05'),
(55, 'Gemstone', '20000', 'Days', '7', 'frame/1771423097_6995c579c099d.svga', 'active', '2026-02-18 19:58:17', '2026-03-10 22:39:02'),
(58, 'Bag of gold', '15000', 'Days', '3', 'frame/1771425211_6995cdbb55c96.svga', 'active', '2026-02-18 20:33:31', '2026-03-10 22:30:55'),
(64, 'Light source', '10000', 'Days', '3', 'frame/1771450264_69962f986d3aa.svga', 'active', '2026-02-19 03:31:04', '2026-03-10 22:25:19'),
(69, 'India', '5000', 'Days', '7', 'frame/1771510525_69971afd36201.svga', 'active', '2026-02-19 20:15:25', '2026-03-10 22:27:42'),
(93, '1', '500', 'Days', '7', 'frame/1774785537_69c91401ac0b0.png', 'active', '2026-03-29 17:01:14', '2026-03-29 17:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `friend_requests`
--

CREATE TABLE `friend_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `requester_id` bigint(20) UNSIGNED NOT NULL,
  `addressee_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `friend_requests`
--

INSERT INTO `friend_requests` (`id`, `requester_id`, `addressee_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 7, 5, 'pending', '2026-01-21 15:10:58', '2026-01-21 15:10:58'),
(7, 7, 10, 'pending', '2026-01-23 17:36:59', '2026-01-23 17:36:59'),
(8, 11, 14, 'pending', '2026-01-24 14:39:57', '2026-01-24 14:39:57'),
(9, 13, 15, 'pending', '2026-01-24 18:48:09', '2026-01-24 18:48:09'),
(10, 11, 5, 'pending', '2026-01-26 13:51:15', '2026-01-26 13:51:15'),
(11, 11, 19, 'pending', '2026-01-26 23:51:43', '2026-01-26 23:51:43'),
(12, 11, 3, 'pending', '2026-01-27 14:57:14', '2026-01-27 14:57:14'),
(13, 7, 26, 'pending', '2026-01-31 17:18:35', '2026-01-31 17:18:35'),
(14, 7, 24, 'pending', '2026-01-31 17:18:57', '2026-01-31 17:18:57'),
(15, 7, 23, 'pending', '2026-01-31 17:19:01', '2026-01-31 17:19:01'),
(16, 7, 22, 'pending', '2026-01-31 17:19:03', '2026-01-31 17:19:03'),
(17, 7, 21, 'pending', '2026-01-31 17:19:04', '2026-01-31 17:19:04'),
(18, 7, 27, 'pending', '2026-01-31 17:34:11', '2026-01-31 17:34:11'),
(19, 28, 27, 'accepted', '2026-02-01 10:55:42', '2026-02-01 11:59:10'),
(20, 8, 31, 'pending', '2026-02-11 05:14:31', '2026-02-11 05:14:31'),
(21, 28, 30, 'pending', '2026-02-17 09:57:39', '2026-02-17 09:57:39'),
(22, 8, 33, 'pending', '2026-02-21 22:16:03', '2026-02-21 22:16:03'),
(23, 8, 32, 'pending', '2026-02-21 22:16:13', '2026-02-21 22:16:13'),
(24, 8, 34, 'accepted', '2026-02-22 10:49:00', '2026-03-21 17:32:57'),
(25, 8, 35, 'pending', '2026-02-22 18:23:43', '2026-02-22 18:23:43'),
(30, 38, 16, 'pending', '2026-02-26 21:55:31', '2026-02-26 21:55:31'),
(31, 38, 8, 'accepted', '2026-02-26 22:00:30', '2026-03-04 13:01:33'),
(32, 39, 28, 'accepted', '2026-02-27 16:20:12', '2026-02-27 16:21:09'),
(33, 28, 39, 'pending', '2026-02-28 13:13:13', '2026-02-28 13:38:19'),
(34, 7, 39, 'pending', '2026-03-01 15:16:51', '2026-03-01 15:16:51'),
(35, 10, 39, 'pending', '2026-03-03 00:58:10', '2026-03-03 00:58:10'),
(36, 10, 34, 'accepted', '2026-03-03 00:58:18', '2026-03-03 01:13:03'),
(37, 34, 40, 'accepted', '2026-03-21 17:33:23', '2026-03-28 17:12:16'),
(38, 34, 43, 'accepted', '2026-03-21 20:03:29', '2026-03-21 22:55:31'),
(39, 34, 39, 'pending', '2026-03-22 20:18:12', '2026-03-22 20:18:12'),
(40, 44, 43, 'pending', '2026-03-27 21:24:34', '2026-03-27 21:24:34'),
(41, 40, 28, 'pending', '2026-03-29 09:42:22', '2026-03-29 09:42:22'),
(42, 40, 44, 'accepted', '2026-03-29 09:42:52', '2026-03-29 22:12:47'),
(43, 40, 5, 'pending', '2026-03-29 09:48:14', '2026-03-29 09:48:14');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `game_name` varchar(30) NOT NULL,
  `game_link` varchar(255) NOT NULL,
  `minimum_win` varchar(40) NOT NULL,
  `max_win` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `game_name`, `game_link`, `minimum_win`, `max_win`, `image`, `created_at`, `updated_at`) VALUES
(2, 'Teen Pattie', 'https://teenpatti.digicean.com/', '25', '100', 'game/1770298356_69849bf48fbfb.jpg', '2026-01-24 08:41:21', '2026-02-05 13:33:53');

-- --------------------------------------------------------

--
-- Table structure for table `game_banners`
--

CREATE TABLE `game_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `link_url` varchar(100) DEFAULT NULL,
  `image` varchar(80) DEFAULT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `added_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `game_banners`
--

INSERT INTO `game_banners` (`id`, `link_url`, `image`, `status`, `added_id`, `created_at`, `updated_at`) VALUES
(1, 'https://www.google.com/', 'game_banners/1771250014_6993215e7660c.png', 'active', NULL, '2026-01-11 17:44:50', '2026-02-16 13:53:34');

-- --------------------------------------------------------

--
-- Table structure for table `gifts`
--

CREATE TABLE `gifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gift_name` varchar(100) DEFAULT NULL,
  `coin` varchar(20) DEFAULT NULL,
  `type` enum('Image','GIF','SVGA') DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `gift_category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gifts`
--

INSERT INTO `gifts` (`id`, `gift_name`, `coin`, `type`, `image`, `status`, `gift_category_id`, `created_at`, `updated_at`) VALUES
(5, 'Dhaka', '5000', 'GIF', 'gift_files/1769164267_69734deb387f4.png', 'active', 4, '2026-01-23 10:31:07', '2026-01-23 10:33:28'),
(6, 'Couple_Party1', '50000', 'GIF', 'gift_files/1769164378_69734e5a91a81.png', 'active', 4, '2026-01-23 10:32:58', '2026-01-23 10:32:58'),
(8, 'Cat cake', '5000', 'GIF', 'gift_files/1769164642_69734f6270417.png', 'active', 4, '2026-01-23 10:36:28', '2026-01-23 10:38:03'),
(9, 'Love Dubai', '50000', 'GIF', 'gift_files/1769164866_6973504226a9e.png', 'active', 4, '2026-01-23 10:41:06', '2026-01-23 10:41:06'),
(10, 'Bangladesh', '5000', 'GIF', 'gift_files/1769166457_69735679bcb18.png', 'active', 8, '2026-01-23 11:07:37', '2026-01-23 11:07:37'),
(11, 'Spirit', '30', 'GIF', 'gift_files/1769235451_697463fb2ffce.png', 'active', 4, '2026-01-24 06:17:31', '2026-01-24 06:17:31'),
(12, 'Caneda', '5000', 'GIF', 'gift_files/1769235752_697465286832d.gif', 'active', 8, '2026-01-24 06:22:32', '2026-01-24 06:22:32'),
(13, 'Magic', '50000', 'GIF', 'gift_files/1769272609_6974f5210021c.png', 'active', 4, '2026-01-24 16:36:49', '2026-01-24 16:36:49'),
(14, 'Heart Kiss', '50000', 'GIF', 'gift_files/1769272827_6974f5fb7cdc4.png', 'active', 4, '2026-01-24 16:39:55', '2026-01-24 16:40:45'),
(15, 'Couple', '50000', 'GIF', 'gift_files/1769273005_6974f6ad497ed.png', 'active', 4, '2026-01-24 16:43:25', '2026-01-24 16:43:25'),
(16, 'Warriors', '100000', 'GIF', 'gift_files/1769327163_6975ca3b8e83d.png', 'active', 4, '2026-01-25 07:46:03', '2026-01-25 07:46:03'),
(17, 'Turkey_Royal', '100000', 'GIF', 'gift_files/1769327224_6975ca78e99ff.png', 'active', 4, '2026-01-25 07:47:04', '2026-01-25 07:47:26'),
(18, 'Cupid', '200000', 'GIF', 'gift_files/1769327371_6975cb0b86e38.png', 'active', 4, '2026-01-25 07:48:55', '2026-01-25 07:49:31'),
(19, 'Fireworks', '200000', 'GIF', 'gift_files/1769327458_6975cb6265d39.png', 'active', 4, '2026-01-25 07:50:58', '2026-01-25 07:50:58'),
(20, 'Lighthouse', '200000', 'GIF', 'gift_files/1769327588_6975cbe481644.png', 'active', 4, '2026-01-25 07:53:08', '2026-01-25 07:53:08'),
(21, 'Fairy Tales', '500000', 'GIF', 'gift_files/1769327661_6975cc2d06a4d.png', 'active', 4, '2026-01-25 07:54:21', '2026-01-25 07:54:21'),
(22, 'Panama', '100000', 'GIF', 'gift_files/1769327691_6975cc4b79cfa.png', 'active', 4, '2026-01-25 07:54:51', '2026-01-25 07:54:51'),
(23, 'Cat cake', '100000', 'GIF', 'gift_files/1769327732_6975cc74432f6.png', 'active', 4, '2026-01-25 07:55:32', '2026-01-25 07:55:32'),
(24, 'Meteor shower', '200000', 'GIF', 'gift_files/1769327783_6975cca7a02f1.png', 'active', 4, '2026-01-25 07:56:23', '2026-01-25 07:56:23'),
(25, 'War', '200000', 'GIF', 'gift_files/1769327816_6975ccc82b5f5.png', 'active', 4, '2026-01-25 07:56:56', '2026-01-25 07:56:56'),
(27, 'Deer Fairy', '500000', 'GIF', 'gift_files/1769327889_6975cd116e78b.png', 'active', 4, '2026-01-25 07:58:09', '2026-01-25 07:58:09'),
(29, 'Sweet Heart', '200000', 'GIF', 'gift_files/1769327932_6975cd3c23c79.png', 'active', 4, '2026-01-25 07:58:52', '2026-01-25 07:58:52'),
(30, 'Waltz', '200000', 'GIF', 'gift_files/1769327990_6975cd76507d9.png', 'active', 4, '2026-01-25 07:59:50', '2026-01-25 07:59:50'),
(31, 'Couple', '00', 'GIF', 'gift_files/1769328055_6975cdb761c62.png', 'active', 4, '2026-01-25 08:00:55', '2026-02-08 16:33:35'),
(32, 'Wedding_Ring', '300000', 'GIF', 'gift_files/1769328100_6975cde42ed36.png', NULL, 4, '2026-01-25 08:01:40', '2026-01-25 08:01:40'),
(33, 'Moonlight', '400000', 'GIF', 'gift_files/1769328138_6975ce0a229eb.png', 'active', 4, '2026-01-25 08:02:18', '2026-01-26 12:13:08'),
(34, 'Scorpio baby', '600000', 'GIF', 'gift_files/1769328183_6975ce374471a.png', 'active', 4, '2026-01-25 08:03:03', '2026-01-25 08:03:03'),
(35, 'Lovesea', '700000', 'GIF', 'gift_files/1769328222_6975ce5edf934.png', 'active', 4, '2026-01-25 08:03:42', '2026-01-25 08:03:42'),
(36, 'Balloon love', '800000', 'GIF', 'gift_files/1769328264_6975ce88722de.png', 'active', 4, '2026-01-25 08:04:24', '2026-01-25 08:04:24'),
(37, 'Poetic charm', '5000', 'SVGA', 'gift_files/1769328321_6975cec15b629.png', 'active', 4, '2026-01-25 08:05:21', '2026-02-09 02:33:46'),
(40, 'Mega Carousel', '000', 'SVGA', 'gift_files/1769328622_6975cfee62630.png', 'active', 4, '2026-01-25 08:10:22', '2026-02-08 16:36:01'),
(41, 'Love Box', '5000', 'GIF', 'gift_files/1769681997_697b344d3a1b8.png', NULL, 13, '2026-01-29 10:19:57', '2026-01-29 10:20:42'),
(42, 'Be Mine', '5000', 'GIF', 'gift_files/1769682128_697b34d069984.png', NULL, 13, '2026-01-29 10:22:08', '2026-01-29 10:22:08'),
(43, 'Rose & Teddy', '2', 'GIF', 'gift_files/1769682178_697b350288345.png', 'active', 13, '2026-01-29 10:22:58', '2026-02-01 16:06:07'),
(45, 'Cake', '5000', 'GIF', 'gift_files/1770084529_698158b1b4c19.gif', NULL, 13, '2026-02-03 02:08:49', '2026-02-03 02:09:06'),
(54, 'Love', '5000', 'GIF', 'gift_files/1770515791_6987ed4f0748c.gif', 'active', 13, '2026-02-08 01:56:31', '2026-02-08 16:40:27'),
(55, 'Love', '5000', 'GIF', 'gift_files/1770515838_6987ed7e71606.gif', NULL, 13, '2026-02-08 01:57:18', '2026-02-08 01:57:18'),
(59, '40 funny entry gift', '5000', 'SVGA', 'gift_files/1770548847_69886e6f4ec19.svga', NULL, 13, '2026-02-08 11:07:27', '2026-02-08 11:07:27'),
(62, 'Dhaka', '5000', 'SVGA', 'gift_files/1770595889_698926311d1fa.svga', 'active', 2, '2026-02-09 00:11:29', '2026-02-09 00:11:29'),
(70, 'Flirt', '10', 'GIF', 'gift_files/1771212681_69928f89a3fed.gif', 'active', 2, '2026-02-16 03:31:21', '2026-02-16 03:33:45'),
(71, 'Sleepy', '20', 'GIF', 'gift_files/1771212925_6992907dc89a3.gif', 'active', 2, '2026-02-16 03:35:25', '2026-02-16 03:35:25'),
(72, 'Wow', '30', 'GIF', 'gift_files/1771213005_699290cd1257c.gif', 'active', 2, '2026-02-16 03:36:45', '2026-02-16 03:36:45'),
(73, 'Romantic', '40', 'GIF', 'gift_files/1771213242_699291ba1765d.gif', 'active', 2, '2026-02-16 03:40:42', '2026-02-16 03:40:42'),
(74, 'Emotional', '50', 'GIF', 'gift_files/1771213350_69929226a839f.gif', 'active', 2, '2026-02-16 03:42:30', '2026-02-16 03:42:30'),
(75, 'Laugh', '60', 'GIF', 'gift_files/1771213389_6992924d3c397.gif', 'active', 2, '2026-02-16 03:43:09', '2026-02-16 03:43:09'),
(76, 'Angry', '70', 'GIF', 'gift_files/1771213452_6992928c671bc.gif', 'active', 2, '2026-02-16 03:44:12', '2026-02-16 03:44:12'),
(77, 'Upset', '80', 'GIF', 'gift_files/1771213523_699292d34ec85.gif', 'active', 2, '2026-02-16 03:45:23', '2026-02-16 03:45:23'),
(78, 'Naughty', '90', 'GIF', 'gift_files/1771213576_699293086ecb3.gif', 'active', 2, '2026-02-16 03:46:16', '2026-02-16 03:46:16'),
(79, 'happy', '100', 'GIF', 'gift_files/1771213650_69929352e9e9e.gif', 'active', 2, '2026-02-16 03:47:30', '2026-02-16 03:47:30'),
(80, 'Party', '110', 'GIF', 'gift_files/1771213699_69929383b26f1.gif', 'active', 2, '2026-02-16 03:48:19', '2026-02-16 03:48:19'),
(81, 'Think', '120', 'GIF', 'gift_files/1771213746_699293b247dbe.gif', 'active', 2, '2026-02-16 03:49:06', '2026-02-16 03:49:06'),
(82, 'Coin', '150', 'GIF', 'gift_files/1771213993_699294a9535ae.gif', 'active', 2, '2026-02-16 03:53:13', '2026-02-16 03:53:13'),
(83, 'lion entry', '200000', 'SVGA', 'gift_files/1771230617_6992d599e6e40.svga', 'active', 14, '2026-02-16 08:30:17', '2026-02-16 08:30:17'),
(108, 'V', '200000', 'SVGA', 'gift_files/1771420602_6995bbba3597f.svga', 'active', 14, '2026-02-18 19:16:42', '2026-02-18 19:16:42'),
(113, 'H', '5000', 'SVGA', 'gift_files/1771682299_6999b9fb72e3c.svga', 'active', 14, '2026-02-21 19:58:19', '2026-02-21 19:58:19'),
(114, 'Uruguay', '5000', 'GIF', 'gift_files/1771689722_6999d6faa06fc.gif', 'active', 8, '2026-02-21 22:02:02', '2026-02-21 22:02:02'),
(115, 'China', '100', 'GIF', 'gift_files/1771689768_6999d728a732f.gif', 'active', 8, '2026-02-21 22:02:48', '2026-02-21 22:02:48'),
(116, 'Bulgaria', '200', 'GIF', 'gift_files/1771689825_6999d76185048.gif', 'active', 8, '2026-02-21 22:03:45', '2026-02-21 22:03:45'),
(117, 'Sweden', '200', 'GIF', 'gift_files/1771689867_6999d78be1283.gif', 'active', 8, '2026-02-21 22:04:27', '2026-02-21 22:04:27'),
(118, 'Switzerland', '5000', 'GIF', 'gift_files/1771689911_6999d7b7d11a6.gif', 'active', 8, '2026-02-21 22:05:11', '2026-02-21 22:05:11'),
(119, 'Philippines', '5000', 'GIF', 'gift_files/1771689949_6999d7dd89114.gif', 'active', 8, '2026-02-21 22:05:49', '2026-02-21 22:05:49'),
(120, 'United Kingdom', '5000', 'GIF', 'gift_files/1771690000_6999d810ce003.gif', 'active', 8, '2026-02-21 22:06:40', '2026-02-21 22:06:40'),
(121, 'Caneda', '5000', 'GIF', 'gift_files/1771690044_6999d83c91bbd.gif', 'active', 8, '2026-02-21 22:07:24', '2026-02-21 22:07:24'),
(122, 'F', '5000', 'SVGA', 'gift_files/1771812916_699bb8341f94a.svga', 'active', 14, '2026-02-23 08:15:16', '2026-02-23 08:15:16'),
(124, 'Dhaka', '5000', 'SVGA', 'gift_files/1771862478_699c79ceb389e.svga', 'active', 13, '2026-02-23 22:01:18', '2026-02-23 22:01:18'),
(126, 'V', '5000', 'SVGA', 'gift_files/1771862715_699c7abb23339.svga', 'active', 13, '2026-02-23 22:05:15', '2026-02-23 22:05:15'),
(127, 'V', '5000', 'SVGA', 'gift_files/1771862988_699c7bcc2cc8c.svga', 'active', 13, '2026-02-23 22:09:48', '2026-02-23 22:09:48'),
(128, 'F', '5000', 'SVGA', 'gift_files/1771864734_699c829e21c92.svga', 'active', 13, '2026-02-23 22:38:54', '2026-02-23 22:38:54'),
(129, 'V', '5000', 'SVGA', 'gift_files/1772120883_69a06b3320aa5.svga', 'active', 14, '2026-02-26 21:48:03', '2026-02-26 21:48:03'),
(146, '1', '200000', 'SVGA', 'gift_files/1772227896_69a20d38b0fe5.svga', 'active', 13, '2026-02-28 03:31:36', '2026-02-28 03:31:36'),
(147, '2', '200000', 'SVGA', 'gift_files/1772227948_69a20d6cb462c.svga', 'active', 13, '2026-02-28 03:32:28', '2026-02-28 03:32:28'),
(148, '3', '200000', 'SVGA', 'gift_files/1772227993_69a20d9942595.svga', 'active', 13, '2026-02-28 03:33:13', '2026-02-28 03:33:13'),
(149, '4', '200000', 'SVGA', 'gift_files/1772228028_69a20dbcee4eb.svga', 'active', 13, '2026-02-28 03:33:48', '2026-02-28 03:33:48'),
(153, '3', '5000', 'SVGA', 'gift_files/1772754597_69aa16a5e3074.svga', 'active', 14, '2026-03-06 05:49:57', '2026-03-06 05:49:57'),
(155, 'V', '50', 'SVGA', 'gift_files/1773404914_69b402f2c7243.svga', 'active', 14, '2026-03-13 18:28:06', '2026-03-13 18:28:34'),
(156, '10.svga', '200000', 'SVGA', 'gift_files/1773406018_69b40742df6f3.svga', 'active', 14, '2026-03-13 18:44:21', '2026-03-13 18:46:58'),
(157, 'Dhaka', '5000', 'SVGA', 'gift_files/1773637991_69b791675dc9e.svga', 'active', 14, '2026-03-16 11:13:11', '2026-03-16 11:13:11'),
(162, '3', '5000', 'SVGA', 'gift_files/1773852334_69bad6ae45131.svga', 'active', 14, '2026-03-18 22:45:34', '2026-03-18 22:45:34'),
(164, '3', '5000', 'SVGA', 'gift_files/1773852832_69bad8a0196c7.svga', 'active', 14, '2026-03-18 22:53:52', '2026-03-18 22:53:52'),
(165, 'T', '5000', 'SVGA', 'gift_files/1774791547_69c92b7b32905.svga', 'active', 14, '2026-03-29 19:04:38', '2026-03-29 19:39:07');

-- --------------------------------------------------------

--
-- Table structure for table `gift_banners`
--

CREATE TABLE `gift_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `link_url` varchar(100) DEFAULT NULL,
  `image` varchar(80) DEFAULT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `added_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gift_banners`
--

INSERT INTO `gift_banners` (`id`, `link_url`, `image`, `status`, `added_id`, `created_at`, `updated_at`) VALUES
(2, 'https://www.google.com/', 'gift_banners/1771249896_699320e8c004c.png', 'active', NULL, '2026-01-24 07:18:42', '2026-02-16 13:51:36'),
(3, 'https://www.google.com/', 'gift_banners/1774619214_69c68a4ed103a.webp', 'active', 34, '2026-03-27 19:46:54', '2026-03-27 19:46:54'),
(4, 'https://www.google.com/', 'gift_banners/1774619282_69c68a9231651.webp', 'active', 34, '2026-03-27 19:48:02', '2026-03-27 19:48:02');

-- --------------------------------------------------------

--
-- Table structure for table `gift_categories`
--

CREATE TABLE `gift_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gift_categories`
--

INSERT INTO `gift_categories` (`id`, `category_name`, `created_at`, `updated_at`) VALUES
(2, '🤑 Emoji', '2026-01-11 21:27:46', '2026-01-11 21:27:46'),
(4, 'Luxury', '2026-01-21 15:47:32', '2026-01-25 07:41:44'),
(6, 'Events', '2026-01-21 16:52:20', '2026-01-21 16:52:20'),
(8, '🎌Country', '2026-01-21 16:53:17', '2026-02-21 22:00:01'),
(12, 'Relation', '2026-01-21 16:55:28', '2026-02-08 04:12:52'),
(13, 'Love Box', '2026-01-29 10:19:15', '2026-01-29 10:19:15'),
(14, 'SVIP', '2026-02-07 03:48:45', '2026-02-07 03:48:45');

-- --------------------------------------------------------

--
-- Table structure for table `home_banners`
--

CREATE TABLE `home_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `link_url` varchar(100) DEFAULT NULL,
  `image` varchar(80) DEFAULT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `added_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_banners`
--

INSERT INTO `home_banners` (`id`, `link_url`, `image`, `status`, `added_id`, `created_at`, `updated_at`) VALUES
(1, 'https://www.qus.net', 'home_banners/1774620013_69c68d6d13d29.jpg', 'active', NULL, '2026-01-11 09:57:54', '2026-03-27 20:00:13'),
(6, 'https://www.qus.net', 'home_banners/1774619991_69c68d571244e.jpg', 'active', NULL, '2026-01-25 15:44:16', '2026-03-27 19:59:51'),
(7, NULL, 'home_banners/1774619856_69c68cd0a7b09.jpg', 'active', 34, '2026-03-23 19:53:06', '2026-03-27 19:57:36');

-- --------------------------------------------------------

--
-- Table structure for table `host_requests`
--

CREATE TABLE `host_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `note` text DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `host_requests`
--

INSERT INTO `host_requests` (`id`, `user_id`, `status`, `note`, `approved_by`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 42, 'approved', NULL, 2, '2026-03-18 16:23:44', '2026-03-18 15:55:55', '2026-03-18 16:23:44'),
(2, 28, 'pending', NULL, NULL, NULL, '2026-03-19 11:20:57', '2026-03-19 11:20:57'),
(3, 43, 'pending', NULL, NULL, NULL, '2026-03-21 18:07:30', '2026-03-21 18:07:30'),
(4, 34, 'pending', NULL, NULL, NULL, '2026-03-26 23:06:23', '2026-03-26 23:06:23'),
(5, 44, 'pending', NULL, NULL, NULL, '2026-03-30 17:32:36', '2026-03-30 17:32:36');

-- --------------------------------------------------------

--
-- Table structure for table `level_ups`
--

CREATE TABLE `level_ups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `level_name` varchar(40) NOT NULL,
  `level_number` varchar(20) NOT NULL,
  `coin_threshold` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `level_ups`
--

INSERT INTO `level_ups` (`id`, `level_name`, `level_number`, `coin_threshold`, `image`, `created_at`, `updated_at`) VALUES
(13, 'Lv.1', '1', 0, 'level_up/1773766956_69b9892cea86e.webp', '2026-01-31 15:14:14', '2026-03-18 22:25:19'),
(15, 'Lv.2', '2', 3000, 'level_up/1769872518_697e1c860e589.webp', '2026-01-31 15:15:18', '2026-02-01 03:32:49'),
(17, 'Lv.3', '3', 6000, 'level_up/1769876174_697e2ace2268d.webp', '2026-01-31 16:16:14', '2026-02-01 03:36:02'),
(18, 'Lv.4', '4', 16000, 'level_up/1769876204_697e2aec80ef7.webp', '2026-01-31 16:16:44', '2026-02-01 07:25:26'),
(19, 'Lv.5', '5', 66000, 'level_up/1769876227_697e2b035537e.webp', '2026-01-31 16:17:07', '2026-02-01 07:25:58'),
(20, 'Lv.6', '6', 166000, 'level_up/1769876407_697e2bb71fdf4.webp', '2026-01-31 16:20:07', '2026-02-01 07:31:32'),
(21, 'Lv.7', '7', 330000, 'level_up/1769876441_697e2bd980d8f.webp', '2026-01-31 16:20:41', '2026-02-01 07:32:25'),
(22, 'Lv.8', '8', 500000, 'level_up/1769876464_697e2bf034ac7.webp', '2026-01-31 16:21:04', '2026-02-01 07:35:07'),
(23, 'Lv.9', '9', 700000, 'level_up/1769876489_697e2c091a462.webp', '2026-01-31 16:21:29', '2026-02-01 07:33:52'),
(25, 'Lv.10', '10', 100000, 'level_up/1769876734_697e2cfe79e32.webp', '2026-01-31 16:25:34', '2026-02-24 15:43:02'),
(26, 'Lv.11', '11', 1100000, 'level_up/1769876784_697e2d304fb7a.webp', '2026-01-31 16:26:24', '2026-02-01 07:19:25'),
(27, 'Lv.12', '12', 1300000, 'level_up/1769876868_697e2d84ec18b.webp', '2026-01-31 16:27:48', '2026-02-01 07:19:46'),
(28, 'Lv.13', '13', 1600000, 'level_up/1769876894_697e2d9ef2ebe.webp', '2026-01-31 16:28:15', '2026-02-01 07:20:08'),
(29, 'Lv.14', '14', 2000000, 'level_up/1769876922_697e2dba67b6e.webp', '2026-01-31 16:28:42', '2026-02-01 07:20:31'),
(30, 'Lv.15', '15', 2600000, 'level_up/1769876961_697e2de134a86.webp', '2026-01-31 16:29:21', '2026-02-01 07:21:06'),
(31, 'Lv.16', '16', 3400000, 'level_up/1769876984_697e2df84586b.webp', '2026-01-31 16:29:44', '2026-02-01 07:21:24'),
(32, 'Lv.17', '17', 4400000, 'level_up/1769877010_697e2e12a8345.webp', '2026-01-31 16:30:10', '2026-02-01 07:21:54'),
(33, 'Lv.18', '18', 5600000, 'level_up/1769877039_697e2e2f5535d.webp', '2026-01-31 16:30:39', '2026-02-01 07:22:32'),
(34, 'Lv.19', '19', 7000000, 'level_up/1769877064_697e2e48bd18f.webp', '2026-01-31 16:31:04', '2026-02-01 07:22:55'),
(36, 'Lv.20', '20', 70000000, 'level_up/1769877274_697e2f1a10fc1.webp', '2026-01-31 16:34:34', '2026-02-01 07:23:38'),
(37, 'Lv.21', '21', 10500000, 'level_up/1769877332_697e2f54b24c0.webp', '2026-01-31 16:35:32', '2026-02-01 12:16:38'),
(38, 'Lv.22', '22', 11500000, 'level_up/1769877351_697e2f67cd3aa.webp', '2026-01-31 16:35:51', '2026-02-01 12:17:03'),
(39, 'Lv.23', '23', 130000000, 'level_up/1769877376_697e2f8047878.webp', '2026-01-31 16:36:16', '2026-02-01 12:17:31'),
(40, 'Lv.24', '24', 150000000, 'level_up/1769877396_697e2f94d85e1.webp', '2026-01-31 16:36:36', '2026-02-01 12:19:13'),
(41, 'Lv.25', '25', 180000000, 'level_up/1769877437_697e2fbdbf7ed.webp', '2026-01-31 16:37:17', '2026-02-01 12:19:38'),
(42, 'Lv.26', '26', 220000000, 'level_up/1769877463_697e2fd789812.webp', '2026-01-31 16:37:43', '2026-02-01 12:21:32'),
(43, 'Lv.27', '27', 270000000, 'level_up/1769877486_697e2feeb943c.webp', '2026-01-31 16:38:06', '2026-02-01 12:21:58'),
(44, 'Lv.28', '29', 8833, 'level_up/1769877505_697e3001e8d96.webp', '2026-01-31 16:38:25', '2026-01-31 16:38:25'),
(45, 'Lv.29', '29', 400000000, 'level_up/1769877531_697e301bd0eff.webp', '2026-01-31 16:38:51', '2026-02-01 12:23:37'),
(46, 'Lv.30', '30', 50000000, 'level_up/1769877560_697e3038b4bfc.webp', '2026-01-31 16:39:20', '2026-02-01 12:26:56'),
(47, 'Lv.31', '31', 520000000, 'level_up/1769877682_697e30b2c4739.webp', '2026-01-31 16:41:22', '2026-02-01 12:25:12'),
(48, 'Lv.32', '32', 550000000, 'level_up/1769877757_697e30fde5197.webp', '2026-01-31 16:42:37', '2026-02-01 12:25:50'),
(49, 'Lv.33', '33', 600000000, 'level_up/1769902876_697e931c70598.webp', '2026-01-31 23:41:16', '2026-02-01 12:27:41'),
(50, 'Lv.34', '34', 680000000, 'level_up/1769902906_697e933ae85c2.webp', '2026-01-31 23:41:46', '2026-02-01 12:28:08'),
(51, 'Lv.35', '35', 790000000, 'level_up/1769902943_697e935fba7de.webp', '2026-01-31 23:42:23', '2026-02-01 12:29:01'),
(52, 'Lv.36', '36', 950000000, 'level_up/1769902987_697e938b13c61.webp', '2026-01-31 23:43:07', '2026-02-01 12:29:32'),
(53, 'Lv.37', '37', 1140000000, 'level_up/1769903124_697e9414e0151.webp', '2026-01-31 23:45:24', '2026-02-01 12:29:58'),
(54, 'Lv.38', '38', 1370000000, 'level_up/1769903153_697e943169e30.webp', '2026-01-31 23:45:53', '2026-02-01 12:30:39'),
(55, 'Lv.39', '39', 1630000000, 'level_up/1769903193_697e9459c3495.webp', '2026-01-31 23:46:33', '2026-02-01 12:31:16'),
(56, 'Lv.28', '28', 330000000, 'level_up/1769903619_697e9603212df.webp', '2026-01-31 23:53:39', '2026-02-01 12:22:54'),
(57, 'Lv.40', '40', 2000000000, 'level_up/1769903728_697e9670751d3.webp', '2026-01-31 23:55:28', '2026-02-01 12:31:57'),
(58, 'Lv.41', '41', 2040000000, 'level_up/1769903752_697e96884145b.webp', '2026-01-31 23:55:52', '2026-02-01 12:32:38'),
(59, 'Lv.42', '42', 2100000000, 'level_up/1769903777_697e96a1ac5d6.webp', '2026-01-31 23:56:17', '2026-02-01 12:33:25'),
(60, 'Lv.43', '43', 2200000000, 'level_up/1769903814_697e96c65ce0a.webp', '2026-01-31 23:56:54', '2026-02-01 12:33:59'),
(61, 'Lv.44', '44', 2360000000, 'level_up/1769903893_697e97155e9dc.webp', '2026-01-31 23:58:13', '2026-02-01 12:34:31'),
(62, 'Lv.45', '45', 2580000000, 'level_up/1769903931_697e973b7bfb5.webp', '2026-01-31 23:58:51', '2026-02-01 12:35:07'),
(63, 'Lv.46', '46', 2900000000, 'level_up/1769903961_697e97593e1cf.webp', '2026-01-31 23:59:21', '2026-02-01 12:35:49'),
(64, 'Lv.47', '47', 3280000000, 'level_up/1769904331_697e98cba1067.webp', '2026-02-01 00:05:31', '2026-02-01 12:37:30'),
(65, 'Lv.48', '48', 3750000000, 'level_up/1769904357_697e98e55aa87.webp', '2026-02-01 00:05:57', '2026-02-01 12:38:11'),
(66, 'Lv.49', '49', 42800000000, 'level_up/1769904398_697e990e001a8.webp', '2026-02-01 00:06:38', '2026-02-01 12:38:42'),
(67, 'Lv.50', '50', 5000000000, 'level_up/1769904438_697e9936d9aa0.webp', '2026-02-01 00:07:18', '2026-02-01 12:39:30'),
(68, 'Lv.51', '51', 50600000000, 'level_up/1769904532_697e9994aedaf.webp', '2026-02-01 00:08:52', '2026-02-01 12:40:34'),
(69, 'Lv.52', '52', 51600000000, 'level_up/1769904556_697e99aca7d49.webp', '2026-02-01 00:09:16', '2026-02-01 12:41:05'),
(70, 'Lv.53', '53', 53500000000, 'level_up/1769904580_697e99c493fbb.webp', '2026-02-01 00:09:40', '2026-02-01 12:41:53'),
(71, 'Lv.54', '54', 56000000000, 'level_up/1769904607_697e99df89189.webp', '2026-02-01 00:10:07', '2026-02-01 12:42:37'),
(72, 'Lv.55', '55', 59800000000, 'level_up/1769904630_697e99f676918.webp', '2026-02-01 00:10:30', '2026-02-01 12:43:22'),
(73, 'Lv.56', '56', 64800000000, 'level_up/1769904661_697e9a1554f0f.webp', '2026-02-01 00:11:01', '2026-02-01 12:43:58'),
(74, 'Lv.57', '57', 78500000000, 'level_up/1769904687_697e9a2f58158.webp', '2026-02-01 00:11:27', '2026-02-01 12:44:45'),
(75, 'Lv.58', '58', 785000000500, 'level_up/1769904709_697e9a455c608.webp', '2026-02-01 00:11:49', '2026-02-01 12:46:40'),
(76, 'Lv.59', '59', 87000000000, 'level_up/1769904749_697e9a6d50b7a.webp', '2026-02-01 00:12:29', '2026-02-01 12:47:27'),
(77, 'Lv.60', '60', 100000000000, 'level_up/1769904772_697e9a84bb31e.webp', '2026-02-01 00:12:52', '2026-02-01 12:48:14'),
(78, 'Lv.61', '61', 102000000000, 'level_up/1769906880_697ea2c0d7178.webp', '2026-02-01 00:48:00', '2026-02-01 12:49:12'),
(79, 'Lv.62', '62', 1060000000000, 'level_up/1769906942_697ea2fe6e3d7.webp', '2026-02-01 00:49:02', '2026-02-01 12:50:03'),
(80, 'Lv.63', '63', 1120000000000, 'level_up/1769906964_697ea3140cfbe.webp', '2026-02-01 00:49:24', '2026-02-01 12:50:40'),
(81, 'Lv.64', '64', 1220000000000, 'level_up/1769907012_697ea34470db9.webp', '2026-02-01 00:49:36', '2026-02-01 12:51:23'),
(82, 'Lv.65', '65', 1360000000000, 'level_up/1769907034_697ea35a93102.webp', '2026-02-01 00:50:34', '2026-02-01 12:51:51'),
(83, '66', '66', 156000000000, 'level_up/1769907064_697ea378d2238.webp', '2026-02-01 00:51:04', '2026-02-01 12:52:18'),
(84, 'Lv.67', '67', 180000000000, 'level_up/1769907092_697ea394bd70b.webp', '2026-02-01 00:51:32', '2026-02-01 12:53:37'),
(85, 'Lv.68', '68', 210000000000, 'level_up/1769907119_697ea3af421ff.webp', '2026-02-01 00:51:59', '2026-02-01 12:54:20'),
(86, 'Lv.69', '69', 2440000000000, 'level_up/1769907146_697ea3caf127c.webp', '2026-02-01 00:52:26', '2026-02-01 12:55:24'),
(87, 'Lv.70', '70', 300000000000, 'level_up/1769907192_697ea3f85f69f.webp', '2026-02-01 00:53:12', '2026-02-01 12:56:13'),
(88, 'Lv.71', '71', 302000000000, 'level_up/1769907218_697ea412a1735.webp', '2026-02-01 00:53:38', '2026-02-01 12:58:25'),
(89, 'Lv.72', '72', 306000000000, 'level_up/1769907245_697ea42d20e7c.webp', '2026-02-01 00:54:05', '2026-02-01 12:59:03'),
(90, 'Lv.73', '73', 312000000000, 'level_up/1769907269_697ea445481d3.webp', '2026-02-01 00:54:29', '2026-02-01 12:59:33'),
(91, 'Lv.74', '74', 322000000000, 'level_up/1769907289_697ea4598a6ad.webp', '2026-02-01 00:54:49', '2026-02-01 13:00:01'),
(92, 'Lv.75', '75', 336000000000, 'level_up/1769907362_697ea4a2c94e1.webp', '2026-02-01 00:55:04', '2026-02-01 13:00:29'),
(93, 'Lv.76', '76', 356000000000, 'level_up/1769907389_697ea4bdd9f9d.webp', '2026-02-01 00:56:29', '2026-02-01 13:01:03'),
(94, 'Lv.77', '77', 3560000000000, 'level_up/1769907419_697ea4db71964.webp', '2026-02-01 00:56:59', '2026-02-01 13:11:24'),
(95, 'Lv.78', '78', 410000000000, 'level_up/1769907445_697ea4f549080.webp', '2026-02-01 00:57:25', '2026-02-01 13:11:59'),
(96, 'Lv.79', '79', 444000000000, 'level_up/1769907467_697ea50be141e.webp', '2026-02-01 00:57:47', '2026-02-01 16:09:59'),
(97, 'Lv.80', '80', 500000000000, 'level_up/1769907525_697ea545dd2df.webp', '2026-02-01 00:58:45', '2026-02-01 16:10:55'),
(98, 'Lv.81', '81', 5050000000000, 'level_up/1769907571_697ea57348476.webp', '2026-02-01 00:59:31', '2026-02-01 16:11:40'),
(99, 'Lv.82', '82', 5150000000000, 'level_up/1769907595_697ea58b10b82.webp', '2026-02-01 00:59:55', '2026-02-01 16:12:24'),
(100, 'Lv.83', '83', 530000000000, 'level_up/1769907628_697ea5aceb5c4.webp', '2026-02-01 01:00:28', '2026-02-01 16:13:21'),
(101, 'Lv.84', '84', 555000000000, 'level_up/1769907653_697ea5c54e196.webp', '2026-02-01 01:00:53', '2026-02-01 16:14:17'),
(102, 'Lv.85', '85', 59000000000000, 'level_up/1769907679_697ea5dfe4416.webp', '2026-02-01 01:01:19', '2026-02-01 16:16:01'),
(103, 'Lv.86', '86', 644000000050000, 'level_up/1769907708_697ea5fc18e52.webp', '2026-02-01 01:01:48', '2026-02-01 16:16:43'),
(104, 'Lv.87', '87', 7000000000000, 'level_up/1769907756_697ea62c141d1.webp', '2026-02-01 01:02:36', '2026-02-01 16:17:25'),
(105, 'Lv.88', '88', 775000000065656, 'level_up/1769907786_697ea64a1b44b.webp', '2026-02-01 01:03:06', '2026-02-01 16:17:59'),
(106, 'Lv.89', '89', 6800000000065656, 'level_up/1769907812_697ea664da8ea.webp', '2026-02-01 01:03:32', '2026-02-01 16:19:04'),
(107, 'Lv.90', '90', 100000000000000, 'level_up/1769907849_697ea689271f9.webp', '2026-02-01 01:04:09', '2026-02-01 16:19:55'),
(108, 'Lv.91', '91', 101000000006500065, 'level_up/1769907871_697ea69f8c202.webp', '2026-02-01 01:04:31', '2026-02-01 16:20:56'),
(109, 'Lv.92', '92', 10300000000656005, 'level_up/1769907904_697ea6c042876.webp', '2026-02-01 01:05:04', '2026-02-01 16:23:00'),
(110, 'Lv.93', '93', 106000000006560005, 'level_up/1769907929_697ea6d95dadd.webp', '2026-02-01 01:05:29', '2026-02-01 16:35:20'),
(111, 'Lv.94', '94', 1110000000065600886, 'level_up/1769907966_697ea6fed90e2.webp', '2026-02-01 01:06:06', '2026-02-01 16:36:12'),
(112, 'Lv.95', '95', 118000000006560585, 'level_up/1769907995_697ea71b82e02.webp', '2026-02-01 01:06:35', '2026-02-01 16:38:20'),
(113, 'Lv.96', '96', 1280000000061656653, 'level_up/1769908026_697ea73a3d64c.webp', '2026-02-01 01:07:06', '2026-02-01 16:38:50'),
(114, 'Lv.97', '97', 140000000000656856, 'level_up/1769908049_697ea7514e7d4.webp', '2026-02-01 01:07:29', '2026-02-01 16:39:31'),
(115, 'Lv.98', '98', 1550000000068685668, 'level_up/1769908080_697ea7703d514.webp', '2026-02-01 01:08:00', '2026-02-01 16:40:31'),
(116, 'Lv.99', '99', 1720000000066565868, 'level_up/1769908109_697ea78d355bc.webp', '2026-02-01 01:08:29', '2026-02-01 16:41:18'),
(117, 'Lv.100', '100', 2000000000, 'level_up/1769908134_697ea7a6ee12e.webp', '2026-02-01 01:08:54', '2026-03-18 22:31:56');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('text','image','audio','video','file') NOT NULL DEFAULT 'text',
  `message` text DEFAULT NULL,
  `reply_to_id` bigint(20) UNSIGNED DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `type`, `message`, `reply_to_id`, `read_at`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 'text', 'Hello 👋', NULL, NULL, '2026-01-21 14:50:36', '2026-01-21 14:50:36'),
(2, 1, 7, 'text', 'Hello 👋', NULL, NULL, '2026-01-21 14:50:46', '2026-01-21 14:50:46'),
(3, 1, 7, 'text', 'Replying to your message', 1, NULL, '2026-01-21 14:52:18', '2026-01-21 14:52:18'),
(4, 1, 7, 'text', 'Replying to your message', 1, NULL, '2026-01-23 09:30:59', '2026-01-23 09:30:59'),
(5, 1, 7, 'text', 'Hello 👋', NULL, NULL, '2026-01-23 09:31:11', '2026-01-23 09:31:11'),
(6, 1, 7, 'text', 'hi', NULL, NULL, '2026-01-24 05:10:45', '2026-01-24 05:10:45'),
(7, 1, 7, 'text', 'Hello 👋', NULL, NULL, '2026-01-28 17:17:18', '2026-01-28 17:17:18'),
(8, 1, 7, 'text', 'Hello 👋', NULL, NULL, '2026-01-28 17:17:57', '2026-01-28 17:17:57'),
(9, 1, 7, 'text', 'Replying to your message', 1, NULL, '2026-01-28 17:18:47', '2026-01-28 17:18:47'),
(10, 1, 7, 'text', 'hi', NULL, NULL, '2026-01-29 05:13:30', '2026-01-29 05:13:30');

-- --------------------------------------------------------

--
-- Table structure for table `message_attachments`
--

CREATE TABLE `message_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `message_id` bigint(20) UNSIGNED NOT NULL,
  `kind` enum('image','audio','video','file') NOT NULL,
  `path` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `size` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2016_06_01_000001_create_oauth_auth_codes_table', 1),
(5, '2016_06_01_000002_create_oauth_access_tokens_table', 1),
(6, '2016_06_01_000003_create_oauth_refresh_tokens_table', 1),
(7, '2016_06_01_000004_create_oauth_clients_table', 1),
(8, '2016_06_01_000005_create_oauth_personal_access_clients_table', 1),
(9, '2019_08_19_000000_create_failed_jobs_table', 1),
(10, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(11, '2025_08_12_181743_create_permission_tables', 1),
(12, '2025_09_08_025752_create_notifications_table', 2),
(13, '2026_01_11_032745_create_home_banners_table', 3),
(14, '2026_01_11_034003_create_gift_banners_table', 4),
(15, '2026_01_11_175144_create_splash_banners_table', 5),
(16, '2026_01_11_184112_create_contents_table', 6),
(17, '2026_01_11_192610_create_comments_table', 6),
(18, '2026_01_11_192619_create_reactions_table', 6),
(19, '2026_01_11_224253_create_game_banners_table', 7),
(20, '2026_01_12_012445_create_gift_categories_table', 8),
(21, '2026_01_12_012503_create_gifts_table', 8),
(22, '2026_03_18_153713_create_host_requests_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(7, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 5),
(7, 'App\\Models\\User', 5),
(4, 'App\\Models\\User', 6),
(6, 'App\\Models\\User', 6),
(6, 'App\\Models\\User', 7),
(6, 'App\\Models\\User', 9),
(6, 'App\\Models\\User', 10),
(7, 'App\\Models\\User', 11),
(6, 'App\\Models\\User', 12),
(6, 'App\\Models\\User', 13),
(6, 'App\\Models\\User', 14),
(6, 'App\\Models\\User', 15),
(6, 'App\\Models\\User', 16),
(6, 'App\\Models\\User', 17),
(6, 'App\\Models\\User', 18),
(6, 'App\\Models\\User', 19),
(6, 'App\\Models\\User', 20),
(6, 'App\\Models\\User', 21),
(6, 'App\\Models\\User', 22),
(6, 'App\\Models\\User', 23),
(6, 'App\\Models\\User', 24),
(6, 'App\\Models\\User', 25),
(6, 'App\\Models\\User', 26),
(6, 'App\\Models\\User', 27),
(6, 'App\\Models\\User', 28),
(6, 'App\\Models\\User', 29),
(6, 'App\\Models\\User', 30),
(1, 'App\\Models\\User', 31),
(1, 'App\\Models\\User', 32),
(1, 'App\\Models\\User', 33),
(7, 'App\\Models\\User', 33),
(5, 'App\\Models\\User', 34),
(7, 'App\\Models\\User', 34),
(6, 'App\\Models\\User', 35),
(6, 'App\\Models\\User', 36),
(7, 'App\\Models\\User', 36),
(6, 'App\\Models\\User', 38),
(6, 'App\\Models\\User', 39),
(2, 'App\\Models\\User', 40),
(6, 'App\\Models\\User', 41),
(2, 'App\\Models\\User', 42),
(5, 'App\\Models\\User', 42),
(6, 'App\\Models\\User', 42),
(6, 'App\\Models\\User', 43),
(6, 'App\\Models\\User', 44),
(7, 'App\\Models\\User', 44);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_access_tokens`
--

INSERT INTO `oauth_access_tokens` (`id`, `user_id`, `client_id`, `name`, `scopes`, `revoked`, `created_at`, `updated_at`, `expires_at`) VALUES
('00ddab22bf4361f9e157b65281d34377bdcd48b04dbc296ae4e8b7260d493c33e31375d4a1103793', 7, 1, 'YourAppName', '[]', 0, '2026-01-28 17:46:06', '2026-01-28 17:46:06', '2027-01-28 23:46:06'),
('01e252aa3eda4d566a824fe27a28899e491b2e18b09b50c69b22946ded2990effaead24bc9d462ab', 7, 1, 'YourAppName', '[]', 0, '2026-01-19 17:25:17', '2026-01-19 17:25:17', '2027-01-19 23:25:17'),
('0227431276bf25dbe33c38deabeec476a463895b602c5ca0ed77dd4b5a08a593d871e363c30c31fe', 11, 1, 'YourAppName', '[]', 0, '2026-01-23 23:35:03', '2026-01-23 23:35:03', '2027-01-24 05:35:03'),
('02a728509fb1aaa9cf9044ca4f5a8c36fca24bc71ee66153fd418fcd1f19694fe474343a6dffebf0', 41, 1, 'YourAppName', '[]', 1, '2026-03-08 20:52:27', '2026-03-08 20:56:49', '2027-03-08 20:52:27'),
('02afdd2f12eb5ca37cfd45a419ffb57037a1cf93386b85b9bd5e33da9596b65df64b3ba40534cc35', 15, 1, 'YourAppName', '[]', 0, '2026-01-24 16:00:47', '2026-01-24 16:00:47', '2027-01-24 22:00:47'),
('04671b89ea49300034fc8454cb45a701669933ccd627a153d41e16946fde3b1b26193cc7e06bcc87', 7, 1, 'YourAppName', '[]', 0, '2026-01-27 06:20:50', '2026-01-27 06:20:50', '2027-01-27 12:20:50'),
('0518c68680a35af1293e998ca0a7b9248670f4e15f721de43672c17f82c06b50e70487013df35660', 43, 1, 'YourAppName', '[]', 1, '2026-03-21 18:33:46', '2026-03-22 20:25:31', '2027-03-21 18:33:46'),
('0727cb7a073533d55145b3130eda0c8f44207d1c3aaf5137674a76e3c26f6e08a8d4f33778f4d9e2', 25, 1, 'YourAppName', '[]', 0, '2026-01-28 08:39:14', '2026-01-28 08:39:14', '2027-01-28 14:39:14'),
('07b7cbde30c81f762785e4ba75eb07deca710b39550d4918fadb84f30b2308ab99820fb6b33e423c', 43, 1, 'YourAppName', '[]', 1, '2026-03-21 18:00:15', '2026-03-21 18:33:07', '2027-03-21 18:00:15'),
('09e92e4f0bd6fc64d2fea3b5e6fa55f2c30ad44e2e20c3b73a88113366bdca9619cb085d9de8c18c', 13, 1, 'YourAppName', '[]', 0, '2026-01-24 05:23:59', '2026-01-24 05:23:59', '2027-01-24 11:23:59'),
('0a3b63e221fa968495de7e26394e38cc1e0e7ee8c86cb2e0e53d46889f7d082b900cac1beacc2391', 7, 1, 'YourAppName', '[]', 1, '2026-01-19 17:23:32', '2026-01-19 17:26:42', '2027-01-19 23:23:32'),
('0a3cd8d251efe17bdd1df387957725252a6f882007d771a89b274a9b3695a1e50d6f9c1100344f2e', 22, 1, 'YourAppName', '[]', 0, '2026-01-27 10:08:35', '2026-01-27 10:08:35', '2027-01-27 16:08:35'),
('0dd56ffd32589821b1e678b414fcc0a057d62a41704209013360ce79aa6e520c796d62bc57e5b060', 16, 1, 'YourAppName', '[]', 0, '2026-01-25 11:32:25', '2026-01-25 11:32:25', '2027-01-25 17:32:25'),
('10da1ff94902da8f5202aeae343996e172ace80432e874cd1191de3a8089950afd238be91f58f65b', 7, 1, 'YourAppName', '[]', 1, '2026-01-18 20:46:40', '2026-01-18 21:11:00', '2027-01-19 02:46:40'),
('1104d9004f293aac7ae50839c35adba989fbd036da35ca82801b4be6f044a88df14e0126a26a3f70', 18, 1, 'YourAppName', '[]', 0, '2026-01-25 16:13:02', '2026-01-25 16:13:02', '2027-01-25 22:13:02'),
('11cb0995508228d5b99362d0c04730b744e35cddce11139274b33dc551f7c6a24f2042b9165b24d8', 7, 1, 'YourAppName', '[]', 0, '2026-03-07 22:37:05', '2026-03-07 22:37:05', '2027-03-07 22:37:05'),
('12908ec6b7a9afa493f6d951bf922e7644c7d246c882712c0de2a42227a525f0d74e85e5ef4e3a47', 7, 1, 'YourAppName', '[]', 0, '2026-01-23 08:01:07', '2026-01-23 08:01:07', '2027-01-23 14:01:07'),
('1316bb31653aa18dc81c3eab72361cbe8aba61d7bdaef4e55b3a23732391abc2c5a425898cf277f5', 24, 1, 'YourAppName', '[]', 0, '2026-01-28 04:55:53', '2026-01-28 04:55:53', '2027-01-28 10:55:53'),
('1362e8e0d8a46a95222a97cf5ed38aef9bc11f4d86dab8dc8d934f3cd0dfa45e11c492da4414b4ab', 41, 1, 'YourAppName', '[]', 0, '2026-03-08 20:49:15', '2026-03-08 20:49:15', '2027-03-08 20:49:15'),
('14a837c1a7efb113fc0c425c0bd2371c37dc46006be31601fba3f9c32cf29f9262d8d3ac15d7c077', 34, 1, 'YourAppName', '[]', 1, '2026-03-21 17:11:38', '2026-03-21 18:41:35', '2027-03-21 17:11:38'),
('161d5527c1282ffa9ddb77a2f4f71f48eea82d0bc414ee03c62d3f5bf9358bc643752d14e4b65b67', 7, 1, 'YourAppName', '[]', 0, '2026-02-04 16:47:19', '2026-02-04 16:47:19', '2027-02-04 22:47:19'),
('1b2848913d549bf7a924ef8ac14e9c3296caa55d3b9bdb563ed8cad20a2ff1d1c8f8d0adbee1dd81', 33, 1, 'YourAppName', '[]', 0, '2026-02-18 12:08:59', '2026-02-18 12:08:59', '2027-02-18 12:08:59'),
('2203fa219a79c39f428399b5114e661f9b060de5dbb6fe954b767c1b85cca8a7c09b5ae817d912bc', 12, 1, 'YourAppName', '[]', 0, '2026-01-24 05:22:54', '2026-01-24 05:22:54', '2027-01-24 11:22:54'),
('225737385ceeae671df921a5e51f4d1f6fdd363dd4d349d3bfbd7ad17f89a6aa63a360c8aa24898c', 19, 1, 'YourAppName', '[]', 0, '2026-01-25 16:47:17', '2026-01-25 16:47:17', '2027-01-25 22:47:17'),
('22f76dce080ce3897bdd15aef468edc908d447ef3fdd83e95a90e8c304efcd9949f75684422c0de0', 28, 1, 'YourAppName', '[]', 0, '2026-03-07 22:24:42', '2026-03-07 22:24:42', '2027-03-07 22:24:42'),
('24c2ee61609583c579b64728d2c0ada8c4cce22ddc2fae42beb19b27605df62c59e6861cfe85b7ae', 43, 1, 'YourAppName', '[]', 1, '2026-03-22 20:24:09', '2026-03-22 20:25:44', '2027-03-22 20:24:09'),
('255c092aec3832620811e99a21daea7ac50cbed84274bed3923fbc3fccf70ae498d0fe47a939c1aa', 42, 1, 'YourAppName', '[]', 0, '2026-03-18 15:53:44', '2026-03-18 15:53:44', '2027-03-18 15:53:44'),
('25f8b590fd56375ca63aafbd01d26f0582e2e2a8306afed25a7fb8eca4ba9be1921d9c31d268d605', 10, 1, 'YourAppName', '[]', 0, '2026-01-23 15:43:35', '2026-01-23 15:43:35', '2027-01-23 21:43:35'),
('275a0725cde22ae9985b7d2a6ae4a23f59f2fe5293b311ecb9fd445cf06b0a8196173a60039f3928', 28, 1, 'YourAppName', '[]', 0, '2026-03-07 13:30:23', '2026-03-07 13:30:23', '2027-03-07 13:30:23'),
('2a9609d1961a03e9dd0072cc5d4740821cb766c4522098c538494c1ec35b0344730b26985c36aac5', 34, 1, 'YourAppName', '[]', 1, '2026-03-21 20:23:12', '2026-03-22 20:24:00', '2027-03-21 20:23:12'),
('2bb16fd96c3cba3d6d9f39559da9526fa40f12be1f5934e3f404411fa38efb64d32ca627585f3ab0', 7, 1, 'YourAppName', '[]', 0, '2026-01-28 07:56:35', '2026-01-28 07:56:35', '2027-01-28 13:56:35'),
('2c90cf4b8e8b4a66972605e92a10047bf2c492af286d4e623639fe1e79c5643eb4c18e8c8106bc30', 7, 1, 'YourAppName', '[]', 0, '2026-01-28 18:06:10', '2026-01-28 18:06:10', '2027-01-29 00:06:10'),
('2d9596519a3e7818aa1991ecf170618a6ccff7fc814edaf3a1594ad9745d875df05aebd06539cc0e', 28, 1, 'YourAppName', '[]', 1, '2026-02-28 19:06:32', '2026-03-07 14:42:38', '2027-02-28 19:06:32'),
('2dc2591d2fbbb1b6f6b6342c39f6a31e7aeaead2f2238e1b3112c1441d64e31c11cf6916b4acfb7a', 11, 1, 'YourAppName', '[]', 0, '2026-01-23 23:34:33', '2026-01-23 23:34:33', '2027-01-24 05:34:33'),
('2e08be3afea0ab213378535e3ad34068c7e12b45410224d1df680285431766d181d92a398b485997', 10, 1, 'YourAppName', '[]', 0, '2026-03-03 00:55:36', '2026-03-03 00:55:36', '2027-03-03 00:55:36'),
('301d7a42df32efbd56d8517465495d2c8765156917b98159c1c2499a13ffd394a0961a501e113dea', 8, 1, 'YourAppName', '[]', 0, '2026-02-23 08:22:10', '2026-02-23 08:22:10', '2027-02-23 08:22:10'),
('318b33280a96406bf5478ef2fcb61539683743405a2f0bc9ccecb56253f6b189afcb8f8e43384fb0', 7, 1, 'YourAppName', '[]', 0, '2026-01-29 16:29:57', '2026-01-29 16:29:57', '2027-01-29 22:29:57'),
('33d78804512cee112e8ed99085b3a52a00cb6e37ae61f5937137e5290c21c0982e05da452ea93ba2', 9, 1, 'YourAppName', '[]', 0, '2026-01-20 10:51:45', '2026-01-20 10:51:45', '2027-01-20 16:51:45'),
('352376bef0c57fb100feb4068d42db9b274ebf14d6c4557bae9fb9207ecccf01073112cf450b8f69', 30, 1, 'YourAppName', '[]', 0, '2026-02-11 04:44:53', '2026-02-11 04:44:53', '2027-02-11 10:44:53'),
('3590c33b6679faa020419ad67c15792ade0bb372b05c7614048c73ef4200309b281b82fcbc508839', 8, 1, 'YourAppName', '[]', 0, '2026-03-08 22:56:51', '2026-03-08 22:56:51', '2027-03-08 22:56:51'),
('38102f67ba88cc56e9d769100eefbae9aa70859a883847c3e42fdf9078437808787539ba088e8772', 31, 1, 'YourAppName', '[]', 0, '2026-02-11 04:51:25', '2026-02-11 04:51:25', '2027-02-11 10:51:25'),
('399aded25853dee61d8760e1ed827ad3ad93f8c6269cd6d40b60306967a832247df1ed103ed0e781', 28, 1, 'YourAppName', '[]', 0, '2026-03-07 15:06:01', '2026-03-07 15:06:01', '2027-03-07 15:06:01'),
('39b330cca51d193d870b48684d4554ec395cceb7560b4b10089b09ea05346b4c11e03113ba13df6b', 40, 1, 'YourAppName', '[]', 1, '2026-03-29 09:40:42', '2026-03-29 18:46:21', '2027-03-29 09:40:42'),
('3ab53aa0fc0ddb6485a0680d68ee5fe28640e427cab2d8bcb6d418fc0d2f2082c0671aaa0f777936', 40, 1, 'YourAppName', '[]', 0, '2026-03-07 23:45:29', '2026-03-07 23:45:29', '2027-03-07 23:45:29'),
('3b0e44a1c35a062cd50dc73808c1e606ac42c3b2f535da7ea8a3b8ca73a1fe832d75ca3d05d719b5', 35, 1, 'YourAppName', '[]', 0, '2026-02-22 16:01:14', '2026-02-22 16:01:14', '2027-02-22 16:01:14'),
('3b5ca099810017bf1513240c9d2302843a0673c896b5956f65faad8b3c36a171f701259d73e21a3b', 36, 1, 'YourAppName', '[]', 0, '2026-02-23 08:14:51', '2026-02-23 08:14:51', '2027-02-23 08:14:51'),
('3dc8fdacf0f6dd59a3a6306d67b5e20c546d7dabe8a987c14642dc9030f68a672097d02de1b2068c', 18, 1, 'YourAppName', '[]', 0, '2026-01-25 16:36:46', '2026-01-25 16:36:46', '2027-01-25 22:36:46'),
('3e2833989558e7608d7d946518c52d8fb5c85f42a8e920d2b196eb4d397f6989f3269be2b4935fed', 28, 1, 'YourAppName', '[]', 1, '2026-03-26 19:57:46', '2026-03-26 20:15:14', '2027-03-26 19:57:46'),
('3ff649f6195c5f7e85915673611a1ea7bfaaf94e85fb5bd57dc73f9973c30a5fbc5b5934777612eb', 19, 1, 'YourAppName', '[]', 0, '2026-01-25 16:55:39', '2026-01-25 16:55:39', '2027-01-25 22:55:39'),
('41789d871b0de45ba61d4237e3bfb706e279de4c131b8854d7bbb2f1000edce11bc949d64d62c6d3', 8, 1, 'YourAppName', '[]', 1, '2026-03-08 13:55:00', '2026-03-08 20:11:21', '2027-03-08 13:55:00'),
('425b02cf4f21eb78d930ec9f703c093245c1438b582e4cfcad29cf78331e87b57413e3ce2dfbcbbb', 28, 1, 'YourAppName', '[]', 0, '2026-02-10 16:30:24', '2026-02-10 16:30:24', '2027-02-10 22:30:24'),
('4292eb22d7d46a30869afaa3285cef0bd103e217216f906c78d26f316b811634cce70f32f1e43ed2', 29, 1, 'YourAppName', '[]', 1, '2026-02-06 09:50:10', '2026-02-06 09:58:12', '2027-02-06 15:50:10'),
('437d7ed3be539ab9e4fa3be22b0b78e9c60d2ab028d0dd9812f6a3ce23a283f2103cd0665c13b28d', 22, 1, 'YourAppName', '[]', 0, '2026-01-27 10:09:03', '2026-01-27 10:09:03', '2027-01-27 16:09:03'),
('447d8d8ce3b4b16edf304ecf6be9e55eab95d1bbaab19df456c0b2c4d0464a891ac432a30131dc85', 7, 1, 'YourAppName', '[]', 0, '2026-01-30 13:45:45', '2026-01-30 13:45:45', '2027-01-30 19:45:45'),
('470cd439cb4f82ecd6a9ee576eb78b4b19c18a955fda9c5f27a67e988b7c10699e79c6ce1ab1460b', 8, 1, 'YourAppName', '[]', 0, '2026-02-23 08:22:30', '2026-02-23 08:22:30', '2027-02-23 08:22:30'),
('471d88bca0f188f080131116b515438aaf1cf5a502cdb0004a536e23df26d99112e6033795b4af85', 10, 1, 'YourAppName', '[]', 0, '2026-01-23 16:22:25', '2026-01-23 16:22:25', '2027-01-23 22:22:25'),
('48b68d41f9197b4810ab0ef0fa34a477c7c41ef31bdf2a95dcad46495fa864926d0e24fa8046ccf0', 34, 1, 'YourAppName', '[]', 1, '2026-03-27 21:06:05', '2026-03-27 21:47:17', '2027-03-27 21:06:05'),
('4983fab487594a3574bfc2bb9000092e8e9a1849c41154a5e459d6d6905cce4e3717563717c07be2', 21, 1, 'YourAppName', '[]', 0, '2026-01-27 10:00:28', '2026-01-27 10:00:28', '2027-01-27 16:00:28'),
('4b3b8182b733d5955685798f44577af3d538d664817bfded57d10fafeac4947efb7fce1015c1b69e', 44, 1, 'YourAppName', '[]', 0, '2026-03-27 21:09:01', '2026-03-27 21:09:01', '2027-03-27 21:09:01'),
('4d098b983104b12e055e428dd5fbdf07492353c07c88351511f944bf63641124963ef2f53b222a8f', 35, 1, 'YourAppName', '[]', 0, '2026-02-22 16:01:48', '2026-02-22 16:01:48', '2027-02-22 16:01:48'),
('4d8ce5923cbbaf23ac34640fe4eb2a5c9a171a2da94c7c9d67f46c1d33f91aa87dfe6c308cc12fe0', 7, 1, 'YourAppName', '[]', 0, '2026-01-20 16:23:45', '2026-01-20 16:23:45', '2027-01-20 22:23:45'),
('501924ca595bb44a4d1b59dfa1299b067509d2f58aaf28397382ae9614147f69c42edb4d51ff6033', 28, 1, 'YourAppName', '[]', 0, '2026-02-27 16:18:17', '2026-02-27 16:18:17', '2027-02-27 16:18:17'),
('5051deee1d7da709cb2b64c24429a921e3a5c4d459c0cb02e3ce7317d35537e146d595197a048543', 2, 1, 'YourAppName', '[]', 1, '2026-02-25 10:54:14', '2026-02-25 12:24:39', '2027-02-25 10:54:14'),
('506a205b89bb1446d3bdee2f01838e2ebdfc730ef0d8fcfaaa63aa889bd291a56379b9cb36577bf6', 8, 1, 'YourAppName', '[]', 0, '2026-01-19 23:47:10', '2026-01-19 23:47:10', '2027-01-20 05:47:10'),
('53bffb8dc7fef2000d0664ac93ab6598ac26d742d7d19683c044b75c6a7dee41caee9dab2828ea92', 29, 1, 'YourAppName', '[]', 0, '2026-02-06 09:49:37', '2026-02-06 09:49:37', '2027-02-06 15:49:37'),
('53fbf7ea0ff922c0b11ebd28aa29991cbef7172217bc93405586a50fc5bfe5a96769adc9d9978fa3', 2, 1, 'YourAppName', '[]', 0, '2026-02-25 12:12:41', '2026-02-25 12:12:41', '2027-02-25 12:12:41'),
('57322c3ff8bf12dca3d8c4bcc7d5ca22a0de6cc72288cf08669fb02b1629ff753f0d37f58e3de739', 34, 1, 'YourAppName', '[]', 0, '2026-02-22 00:09:16', '2026-02-22 00:09:16', '2027-02-22 00:09:16'),
('58a8bead35f61c688e6dc9edbc6e185029cdc10fb296c4bdcee5fe96020bb5592cbf52ef57bb0b20', 11, 1, 'YourAppName', '[]', 0, '2026-01-26 23:38:15', '2026-01-26 23:38:16', '2027-01-27 05:38:15'),
('5a01581703a5f4e27923f47c08423d79e66ad53f5597861b1956a2ecda62a7a3e7680ac542296bba', 13, 1, 'YourAppName', '[]', 0, '2026-01-24 05:23:44', '2026-01-24 05:23:44', '2027-01-24 11:23:44'),
('5ab9471ee41a7a6e54a16427025ed8e4cd027df9bbfa92b5ab52696301fb0c1cb9d4a6c4e549f2ed', 7, 1, 'YourAppName', '[]', 0, '2026-01-20 16:31:42', '2026-01-20 16:31:42', '2027-01-20 22:31:42'),
('5b8866379a9a39d981c883e59401aad91b287f0d71e6318509067987243b81749d4bbc4dd4119e70', 3, 1, 'YourAppName', '[]', 1, '2026-02-26 14:03:13', '2026-02-26 14:05:17', '2027-02-26 14:03:13'),
('5b9fbadee1e915cf1ea14f6434c916b265903b707ff2928ccd4541298ee97aad46853ae2c5737255', 7, 1, 'YourAppName', '[]', 0, '2026-01-19 17:38:38', '2026-01-19 17:38:38', '2027-01-19 23:38:38'),
('5bbeb0f4497463daae796222a6f8df18bb42c84c5432982287ad9086d16583bf6901fb364a20628a', 2, 1, 'YourAppName', '[]', 0, '2026-02-28 18:34:05', '2026-02-28 18:34:05', '2027-02-28 18:34:05'),
('5be0cc5219c451d5d915c1029055886e466b314658838181cfd1d54f3046f663883214dc1794554f', 7, 1, 'YourAppName', '[]', 0, '2026-01-19 16:50:54', '2026-01-19 16:50:54', '2027-01-19 22:50:54'),
('5bfeb971c0fcdc2216838f6e4d31158223faba65efceb9d8c17727360233cd6ac2c1fc76f3e96886', 24, 1, 'YourAppName', '[]', 0, '2026-01-28 04:56:13', '2026-01-28 04:56:13', '2027-01-28 10:56:13'),
('5f1bff0659bb7d4bc38baed18daf0a4a977e27dc8de5db54400131b557577853a3e136b75936c2ce', 41, 1, 'YourAppName', '[]', 0, '2026-03-08 20:49:33', '2026-03-08 20:49:33', '2027-03-08 20:49:33'),
('628bd1846a1f927927e189fae1f374c9d8b8b8532665233f48beb3ff17b50adda8eb00b589fc5eaf', 28, 1, 'YourAppName', '[]', 1, '2026-02-25 13:08:40', '2026-02-26 14:02:53', '2027-02-25 13:08:40'),
('630216b5592e5de709d5f9584c8de644cff0752b9fab05dfc32043ef5c083e438fa32a6044e003aa', 28, 1, 'YourAppName', '[]', 0, '2026-03-20 20:15:53', '2026-03-20 20:15:53', '2027-03-20 20:15:53'),
('65fcf82f627ff54f926aaa0fc545eaf71bcead4a2f8c67e2b131d1be921a11c65eb8157fdf1d8bde', 7, 1, 'YourAppName', '[]', 0, '2026-01-27 19:02:08', '2026-01-27 19:02:08', '2027-01-28 01:02:08'),
('66b9810b08ff9cb4ea4328234f0778dea09063adff5f1c07f88892947dfb99009a6b4b329d03eb33', 8, 1, 'YourAppName', '[]', 0, '2026-02-10 23:35:11', '2026-02-10 23:35:11', '2027-02-11 05:35:11'),
('672df36657690f4c0ef6c337aee4664f4f9b357f52d0385ee6eefe95dd6f467d39a309e88f97ecf7', 28, 1, 'YourAppName', '[]', 1, '2026-02-16 08:04:07', '2026-02-24 14:46:02', '2027-02-16 14:04:07'),
('681b19d1764232b5905d272688fe81f133bf9e6cbd754209cb705c191b5ca1138b48299f023d05f5', 7, 1, 'YourAppName', '[]', 0, '2026-01-25 16:09:35', '2026-01-25 16:09:35', '2027-01-25 22:09:35'),
('6da7e3a488f420039c9041c70436909fd78eaee0b8af7bc9315c06bcd481f5a1d149474549ac5845', 2, 1, 'YourAppName', '[]', 1, '2026-03-08 15:47:19', '2026-03-08 20:36:48', '2027-03-08 15:47:19'),
('6dcab354e282b014e2c110036b1169f225975e95b91377498fb4da1dc69c9277e05e4ca7116c5c44', 8, 1, 'YourAppName', '[]', 0, '2026-02-27 20:00:21', '2026-02-27 20:00:21', '2027-02-27 20:00:21'),
('6e6785a2b8597da336d04484ea0233f40b9912a76631ffd256b489897fce9c4e02843fcdbf42427b', 14, 1, 'YourAppName', '[]', 0, '2026-01-27 05:32:49', '2026-01-27 05:32:49', '2027-01-27 11:32:49'),
('6ef52aa99dd772f1f2bf2082c87d46e806b39e5f831cac7a7f92941c38a5cd6879199a50a9313c22', 34, 1, 'YourAppName', '[]', 0, '2026-03-03 00:56:29', '2026-03-03 00:56:29', '2027-03-03 00:56:29'),
('6ff56cdfed65ea6d64fe4749552dfe4a7cbe1e58d1e27d0cf35b762382af9c368d46b59d55767932', 7, 1, 'YourAppName', '[]', 0, '2026-01-21 14:29:38', '2026-01-21 14:29:38', '2027-01-21 20:29:38'),
('71507c996d5c073664ffb60ecbf4905ed74fc671004de6f7cd138531f67b33984fba0ddd39104cb9', 8, 1, 'YourAppName', '[]', 1, '2026-03-08 13:18:51', '2026-03-08 13:51:41', '2027-03-08 13:18:51'),
('71b15ac89f466463cd22a35c40c01d38e1c5b4fa1d452a54c231a1e1e624f2141621def6501ed783', 26, 1, 'YourAppName', '[]', 0, '2026-01-30 03:19:51', '2026-01-30 03:19:51', '2027-01-30 09:19:51'),
('737ad5aed03391d80acf290eeaa2ae5b614bc4b5155fbd78f06ea8d3a20b81da7370e1fefe60e0f7', 7, 1, 'YourAppName', '[]', 1, '2026-01-19 17:31:24', '2026-01-19 17:38:10', '2027-01-19 23:31:24'),
('74c9125c1f9f1340e0ebe756f1a90789fb21c94643477985fcf7f82463167febd73587b088c5fc1b', 28, 1, 'YourAppName', '[]', 1, '2026-03-11 20:28:21', '2026-03-19 16:27:31', '2027-03-11 20:28:21'),
('75b3ab565ac65323e007a164f11f2349c4ca468c72caa0b3b12406f6d472a5b2aeac72bab398f98a', 7, 1, 'YourAppName', '[]', 0, '2026-01-20 17:04:43', '2026-01-20 17:04:43', '2027-01-20 23:04:43'),
('77ef41fd11ea05fc3984bdeea18adee7314ce0db462dd4aebffc958678d7f6ac37a5d2fb0051c86e', 32, 1, 'YourAppName', '[]', 0, '2026-02-18 11:28:40', '2026-02-18 11:28:40', '2027-02-18 11:28:40'),
('78b3154226acf04178add83cd5daeb01dd13b4efdbcacaa98d140e6c11a7221cbe2b6a579a879220', 28, 1, 'YourAppName', '[]', 1, '2026-02-24 20:00:30', '2026-02-24 20:08:41', '2027-02-24 20:00:30'),
('79820c1f0dcb60b30883ac04ba3ee55d7bb38cecc5e97cd9a77a2355ec46c6cb7a8699e5d33c2a08', 28, 1, 'YourAppName', '[]', 1, '2026-03-26 19:41:47', '2026-03-26 19:57:24', '2027-03-26 19:41:47'),
('7b25c6054ce5e81a009df46305bf26253671876257f8fc959f6a888ca4418c402a90815ab2b8dd22', 18, 1, 'YourAppName', '[]', 0, '2026-01-25 16:41:19', '2026-01-25 16:41:19', '2027-01-25 22:41:19'),
('7bce007c9a3de7924dba16d0f0fa2337f7d89d08cf815ce5788011535bda33f1f2d9711929d32fee', 7, 1, 'YourAppName', '[]', 0, '2026-01-20 16:23:00', '2026-01-20 16:23:00', '2027-01-20 22:23:00'),
('7c3e7fc0569e020105a932ebe7b17ebe9ca50c1a73783a449a6e38e96480bd7d9be36704b3557dba', 7, 1, 'YourAppName', '[]', 0, '2026-01-30 14:08:20', '2026-01-30 14:08:21', '2027-01-30 20:08:20'),
('7d0f84c780aa918a0c457b1ff50e6025145dd5a2baeb19bc5e424f5ab22024cbf083daacb88132b6', 7, 1, 'YourAppName', '[]', 0, '2026-01-30 12:52:47', '2026-01-30 12:52:47', '2027-01-30 18:52:47'),
('7d9d5408c37ed4e1fbb66dbaea316f7b10057a84c560b9cf486e26814c1e532ec06f66d399c5b547', 8, 1, 'YourAppName', '[]', 1, '2026-02-06 09:34:20', '2026-02-06 09:47:34', '2027-02-06 15:34:20'),
('7e706ef4824a34cb393ed74b588c753b54c015cb8eca294c30782117cd01b9e35b42d846340d7d5e', 8, 1, 'YourAppName', '[]', 1, '2026-01-30 00:24:11', '2026-01-30 03:54:33', '2027-01-30 06:24:11'),
('7e9b5af4871b7b86b21c26880ac8eb2ff713b278f17d17c1f99beeddf4e0b5c0d289c62b33c80838', 40, 1, 'YourAppName', '[]', 1, '2026-03-09 22:38:14', '2026-03-11 21:57:33', '2027-03-09 22:38:14'),
('7f20ba0ff8ade5371d00ac71393b12960f2f9cc281a43f6c745c68fe27b9ede08b8ffeba19e26a24', 26, 1, 'YourAppName', '[]', 0, '2026-01-30 03:19:13', '2026-01-30 03:19:13', '2027-01-30 09:19:13'),
('8025dc83cfb81c85c2f5f7d087f27b7f23da55ec9c5f123988560fa698cb183266987fa2cabb2fff', 39, 1, 'YourAppName', '[]', 0, '2026-02-27 16:19:19', '2026-02-27 16:19:19', '2027-02-27 16:19:19'),
('80759ac89ac05c54f9c05e1af770cfa8c9ca59c52e12606e303ba69ddd97205d02bc04f40a860f90', 7, 1, 'YourAppName', '[]', 0, '2026-01-30 16:39:45', '2026-01-30 16:39:45', '2027-01-30 22:39:45'),
('80c93dbc0f6c487c6bd59730831f22a00f3c9dab4b1dad86d5aa8a704357b9a621841bc5b6210128', 2, 1, 'YourAppName', '[]', 0, '2026-01-30 13:45:09', '2026-01-30 13:45:09', '2027-01-30 19:45:09'),
('80ebd8cf625e191625fc3dd3d4390595c8b04f4a6666e6a43df820104bbcba4ab99867f980078013', 31, 1, 'YourAppName', '[]', 0, '2026-02-11 04:51:45', '2026-02-11 04:51:45', '2027-02-11 10:51:45'),
('8433b8e1ea2c73b6de31ad5d7a5eb5f542b2e10f04d7b483ab9e27839c8d5081e1b5a9a9d219ad2a', 44, 1, 'YourAppName', '[]', 1, '2026-03-27 21:09:29', '2026-03-28 17:10:29', '2027-03-27 21:09:29'),
('8662864e57e2f511dfbef912d8a3f3b3e0974ad9f4a65365e09ca12241725ed97cf4207a17fafed5', 32, 1, 'YourAppName', '[]', 0, '2026-02-18 11:28:10', '2026-02-18 11:28:10', '2027-02-18 11:28:10'),
('86c1e40393ebb803f0637b6f7d48c7ae11094a7d5537ceb513f3dfa7057af76d8fcd14afdb9a7e21', 2, 1, 'YourAppName', '[]', 0, '2026-03-06 20:07:58', '2026-03-06 20:07:58', '2027-03-06 20:07:58'),
('896389564f26b5a6799dce595adb593e9aaffbff274a15d8ff29ee68d71e95fcb4ac3b323e9b2ac5', 28, 1, 'YourAppName', '[]', 0, '2026-03-08 20:57:06', '2026-03-08 20:57:06', '2027-03-08 20:57:06'),
('8af181376a9880619a4b09e8d5be9bc6c3469d40d33f26c2a3cb27afdb7cdd7d0e5ae93a157fdf76', 34, 1, 'YourAppName', '[]', 1, '2026-02-25 10:51:34', '2026-02-25 10:53:12', '2027-02-25 10:51:34'),
('8b5b8fb469417dda84f5d528dc0aefb2f1888cd3ff358588a7f34e1f17887ebe93a3d953361c7d5c', 43, 1, 'YourAppName', '[]', 0, '2026-03-22 20:30:48', '2026-03-22 20:30:48', '2027-03-22 20:30:48'),
('8c2ade0a3104bd450849f69a482382bd567d14689a0b8a5810612caa41dd38b8656e3f4c4a117a40', 43, 1, 'YourAppName', '[]', 1, '2026-03-22 20:26:09', '2026-03-22 20:30:54', '2027-03-22 20:26:09'),
('92f474db8a430b8786e2d2d086a6c4cef5d5ff08b59bee16c6e30e9b2d02f02ff1a3412197b00df5', 28, 1, 'YourAppName', '[]', 0, '2026-03-07 22:26:05', '2026-03-07 22:26:05', '2027-03-07 22:26:05'),
('9494b691f16aad97542946fb60f0456219fe00295894828a041e04c3823519a6b1ca149806d91ade', 28, 1, 'YourAppName', '[]', 0, '2026-03-27 20:05:40', '2026-03-27 20:05:40', '2027-03-27 20:05:40'),
('94e74a4cd85e05141f57a1d9212c9a71e996cf4399d6f89ce492085ccd5802f2bb1b0ed12f5bdfa1', 7, 1, 'YourAppName', '[]', 0, '2026-01-23 07:59:23', '2026-01-23 07:59:23', '2027-01-23 13:59:23'),
('955f73495084df6373e8d4c48e9abd4c70c239b76fa43ba6fae5c827ba6cdabfecc573df8501f6f0', 19, 1, 'YourAppName', '[]', 0, '2026-01-25 16:47:36', '2026-01-25 16:47:37', '2027-01-25 22:47:36'),
('957b8b631d64cfb2af39e9364fe2397500c7c10d82690dabec6ce0dd430d56e5815a80af7f07aef5', 7, 1, 'YourAppName', '[]', 0, '2026-01-28 10:19:13', '2026-01-28 10:19:13', '2027-01-28 16:19:13'),
('9752e1384e281dd3139e2e0e10f974de90d983d177dbc39d81406c46d12d8e1712570ed2a51a4b1e', 8, 1, 'YourAppName', '[]', 1, '2026-01-30 11:25:49', '2026-02-06 09:16:42', '2027-01-30 17:25:49'),
('97dd86a50caafce0fe1a5a0cbbf1843fc91e6a1cbe67b4218a70b9e4d3a49daab3bc9900b1294068', 27, 1, 'YourAppName', '[]', 0, '2026-01-31 17:26:42', '2026-01-31 17:26:42', '2027-01-31 23:26:42'),
('991a5c4dbf3787d8dcbf87e46176e5aa298a485dd3fc7747492d854febaa9487b00fa7439a3ad4f2', 34, 1, 'YourAppName', '[]', 1, '2026-03-21 18:46:58', '2026-03-21 20:22:26', '2027-03-21 18:46:58'),
('992f062fe665da44edf658b9247c56b1586082d8cf28cf3ee1d320226565e6676057f689d1f4f9b0', 43, 1, 'YourAppName', '[]', 1, '2026-03-22 20:31:26', '2026-03-22 20:31:44', '2027-03-22 20:31:26'),
('99d7d1f1801bde9922ed014e3291faa12c2b95440c78f40f12f0cf3dccac3f0ba3418f50fd7c2cc5', 39, 1, 'YourAppName', '[]', 0, '2026-02-27 16:18:53', '2026-02-27 16:18:53', '2027-02-27 16:18:53'),
('9a82f17232635cb3443c5d687d1284986f915eca1415004e68d00242d3606989e77071090abe390f', 7, 1, 'YourAppName', '[]', 0, '2026-02-01 16:00:34', '2026-02-01 16:00:34', '2027-02-01 22:00:34'),
('9b8e278399576db0f4570ff1bb5d812ce60c33cf71313abac29ffe319c7409e283734de6233962f8', 28, 1, 'YourAppName', '[]', 1, '2026-02-01 10:54:22', '2026-02-10 16:28:30', '2027-02-01 16:54:22'),
('9e66a5e18e02a59a043f12f776357d21f2a603a911c1cc54187f7b7423ea919a2bc8b19b83776077', 7, 1, 'YourAppName', '[]', 0, '2026-01-28 16:16:03', '2026-01-28 16:16:03', '2027-01-28 22:16:03'),
('9ea71b9daa1ae97466bcea80d3c35c9c8068ba7ed351799b963890a57b46656c8be5da07ef65aff0', 21, 1, 'YourAppName', '[]', 0, '2026-01-27 09:59:55', '2026-01-27 09:59:55', '2027-01-27 15:59:55'),
('9f10d2192c26fcd73cc30d648504322684a5700888fad926d189b1bafa3623fbb6160f2b5affe745', 28, 1, 'YourAppName', '[]', 1, '2026-03-07 14:53:48', '2026-03-08 15:46:22', '2027-03-07 14:53:48'),
('a2869204a64f56b0dbc131e191991dedabc0796781d037547b8c6ab346b4eb12b47f3b4e01b3f6b0', 7, 1, 'YourAppName', '[]', 0, '2026-01-24 12:45:51', '2026-01-24 12:45:51', '2027-01-24 18:45:51'),
('a40f4a3869c6d744a4676374a73def6792f5e68eba47faa772b1442b424c7e23711f68d95c4565f1', 44, 1, 'YourAppName', '[]', 0, '2026-03-30 15:38:40', '2026-03-30 15:38:40', '2027-03-30 15:38:40'),
('a4301da16f39a679aa039dfbbe75f3aaa659670c08491d204da9cdad32fc0722169c6846461a4e7e', 14, 1, 'YourAppName', '[]', 0, '2026-01-24 14:28:31', '2026-01-24 14:28:31', '2027-01-24 20:28:31'),
('a80edfd31703fac6a23c76a67fcf03f1c135b82d40cbc0ccc4cffaa83dfbab20e27108b24ca00f71', 8, 1, 'YourAppName', '[]', 1, '2026-02-23 08:29:08', '2026-02-24 21:44:41', '2027-02-23 08:29:08'),
('a861dd83406e1463c6122a09c612b2fe4fd59799c360ee060c87139d536d64e6cf086f6bfa13d097', 16, 1, 'YourAppName', '[]', 0, '2026-01-25 11:31:52', '2026-01-25 11:31:52', '2027-01-25 17:31:52'),
('a90f5a2033604b9d58cda2b50bcf5f0b44e23cb67e02634724829b754e1f37b260f27e2c9367abf7', 28, 1, 'YourAppName', '[]', 0, '2026-03-08 21:35:21', '2026-03-08 21:35:21', '2027-03-08 21:35:21'),
('a942823112e218c12327e8470a72628527a9238e40fdae351318c809b11086884ac20aa15a4c8c2c', 10, 1, 'YourAppName', '[]', 1, '2026-01-23 16:28:14', '2026-01-23 16:44:12', '2027-01-23 22:28:14'),
('aa3fbf0cfa0c5268cb369c6e885b3d4e1eb6e856c83073c4b8f2cc26a4077303d10f7e3d2b523393', 34, 1, 'YourAppName', '[]', 1, '2026-03-27 21:00:52', '2026-03-27 21:05:50', '2027-03-27 21:00:52'),
('aa41d60e7dc57de0c35a24dfc394e7e3c96eabd99275bdaa555d4c5493d57b3d26e421fd11dacf1d', 43, 1, 'YourAppName', '[]', 1, '2026-03-22 20:29:10', '2026-03-22 20:30:22', '2027-03-22 20:29:10'),
('aaeea4c4e2b9d2f955817a738897b707936dde52968360d3b83ea06c5fd41b15738fd28c64159439', 28, 1, 'YourAppName', '[]', 0, '2026-02-14 03:40:14', '2026-02-14 03:40:14', '2027-02-14 09:40:14'),
('ab84d095fc10316e7ec0f292e986db4c3a25e2471ce26db48a098595ae6b82398dd4ac577782562a', 40, 1, 'YourAppName', '[]', 1, '2026-03-28 17:16:54', '2026-03-29 09:39:53', '2027-03-28 17:16:54'),
('ac3ec49eeb329e650cec511cb646fb73bfd4bade0124a31048807efefd09559e654e807a83afd010', 7, 1, 'YourAppName', '[]', 0, '2026-01-29 16:27:28', '2026-01-29 16:27:28', '2027-01-29 22:27:28'),
('accfe1054d49efaa4e93bd4b7c4fb11ab777385be15413bb83641fa671fea766787ec600bed59409', 28, 1, 'YourAppName', '[]', 1, '2026-03-19 22:15:43', '2026-03-20 10:26:09', '2027-03-19 22:15:43'),
('ad73ea774923234e95e00c527464d66b3ecc6769ac973618311f62e990d54ac502d796975ed6b515', 20, 1, 'YourAppName', '[]', 0, '2026-01-27 05:37:56', '2026-01-27 05:37:56', '2027-01-27 11:37:56'),
('b29de746be37d4c89b1ca42d5be761704fa107aa8f86644a6128243847bcc836a3436c1c97a794fa', 11, 1, 'YourAppName', '[]', 0, '2026-01-26 23:44:56', '2026-01-26 23:44:56', '2027-01-27 05:44:56'),
('b31dc88ef1df77a25d5c6d3cd0fc07bb1da0e84834fead47007a324ab0b129ca743a51262b2e2e00', 7, 1, 'YourAppName', '[]', 0, '2026-01-30 12:51:27', '2026-01-30 12:51:27', '2027-01-30 18:51:27'),
('b3345dd976a87dc4a052a5a07f9afa83c0eee36c9120efb8aba6839ab232007cb1bb27fec11c6dfa', 17, 1, 'YourAppName', '[]', 0, '2026-01-25 12:49:35', '2026-01-25 12:49:35', '2027-01-25 18:49:35'),
('b435dc83c9ffa0b72e73ae447bc9e4f3fc3da38247cf931c8fcff6f7d482199797eef9b694be7de7', 34, 1, 'YourAppName', '[]', 0, '2026-03-27 21:47:53', '2026-03-27 21:47:53', '2027-03-27 21:47:53'),
('b87d8a360bb43a983d38ca4e70a014beedd943f80c1b030fc7aec28717bf056688cb7989b368dd17', 8, 1, 'YourAppName', '[]', 0, '2026-02-08 01:22:11', '2026-02-08 01:22:11', '2027-02-08 07:22:11'),
('b8a5414c435eafa5e114afcb94409898ddc7d5a694a60ec1c1168f83beb977276d9c6f97e5e41ebb', 34, 1, 'YourAppName', '[]', 0, '2026-03-23 19:53:58', '2026-03-23 19:53:58', '2027-03-23 19:53:58'),
('b9eb771d95fcdad527673d2b93b5aa0748a27d794411927e75cd340bd2daa725faedbb54b3954a87', 7, 1, 'YourAppName', '[]', 0, '2026-01-24 13:02:47', '2026-01-24 13:02:47', '2027-01-24 19:02:47'),
('bb67ccd2629f01454f147a32f016d8b2defd2f31efe2afb77e08e65254db448b2fa58e5f6af1c551', 40, 1, 'YourAppName', '[]', 1, '2026-03-07 23:45:40', '2026-03-09 22:33:15', '2027-03-07 23:45:40'),
('c10da5b50afd61fd6147ba091f1e273ead241b70897d3f1cf6b82bb4abdddc7194f5faab76801df4', 14, 1, 'YourAppName', '[]', 0, '2026-01-30 02:32:04', '2026-01-30 02:32:04', '2027-01-30 08:32:04'),
('c2329b52cb7f6ad103e220f18fe9445a9fd28459760e71ba8b6596cb681c3fee6c1362f4c5d12f16', 28, 1, 'YourAppName', '[]', 0, '2026-02-01 10:53:54', '2026-02-01 10:53:54', '2027-02-01 16:53:54'),
('c2a685a194c22ebb4300fd5adc64facd0575a34a1d01d9d93c0ab40f68c406879571b7916c73a8ea', 28, 1, 'YourAppName', '[]', 1, '2026-03-19 21:04:21', '2026-03-19 22:13:38', '2027-03-19 21:04:21'),
('c883674a58e22b386983a5e507ede3ed2119c914184822dc032bbfcff320097c115bd7a3d1f241c2', 28, 1, 'YourAppName', '[]', 1, '2026-03-26 20:15:27', '2026-03-27 20:05:24', '2027-03-26 20:15:27'),
('c88b1e0880545bdf4ccb1cca83957e6ce8ed7dd9895397ca0456d6efbd11b53919307dd73818c9e9', 44, 1, 'YourAppName', '[]', 0, '2026-03-29 22:08:37', '2026-03-29 22:08:37', '2027-03-29 22:08:37'),
('c9c4446763185ac2d994e16040455860b55be5416ba74fd9dce2eabd604a44fc574b193497a703d8', 28, 1, 'YourAppName', '[]', 0, '2026-03-07 22:37:36', '2026-03-07 22:37:36', '2027-03-07 22:37:36'),
('cbfccdc3936413b6a44de247629c2d3d2ec161fa0f70828702d5831afa02ffd957c85e0ac79d7587', 15, 1, 'YourAppName', '[]', 0, '2026-01-24 16:01:30', '2026-01-24 16:01:30', '2027-01-24 22:01:30'),
('cc646e671e9d4d407722094cde9b0d1c8d35848f69e6a08753dc52d8c0eda1950910a6dd5f0807b3', 8, 1, 'YourAppName', '[]', 0, '2026-02-11 04:37:56', '2026-02-11 04:37:56', '2027-02-11 10:37:56'),
('cd6939d891d38e9d35b265ade57ff9c1b33340466dd456d694048af48f9a5fded630abc2ac3e387a', 28, 1, 'YourAppName', '[]', 0, '2026-03-07 12:22:16', '2026-03-07 12:22:16', '2027-03-07 12:22:16'),
('cf6e9a007b7c4762ef74cd7cbe7fe5d0814881d27c53e6331113aaeb566281a6975ccc132a7d2b63', 28, 1, 'YourAppName', '[]', 0, '2026-03-07 14:56:04', '2026-03-07 14:56:04', '2027-03-07 14:56:04'),
('cfac4d0e499dacea0475658dac2c3e9afa8c5b7efa45c35a1291add96c903cc57af5ec87a9f08523', 23, 1, 'YourAppName', '[]', 0, '2026-01-28 04:53:24', '2026-01-28 04:53:24', '2027-01-28 10:53:24'),
('d0a47e342eb9d5bf3322b3c82fbd18e7c58b1c2f02e7cdea44cf15cffdb01d4162457f6a25eddd1a', 7, 1, 'YourAppName', '[]', 1, '2026-01-19 17:28:01', '2026-01-19 17:30:50', '2027-01-19 23:28:01'),
('d1597a335f79dbd12d8b1af1b0023af6d0721152502c332c8eac35d50f311bf0304ee6c7c40531c2', 28, 1, 'YourAppName', '[]', 1, '2026-03-20 20:07:20', '2026-03-26 19:41:30', '2027-03-20 20:07:20'),
('d29a9ac3baefbc2b57027049612df78b138aef93e85727eead55706a6f80b131c6ebc5eeefa26a9e', 27, 1, 'YourAppName', '[]', 0, '2026-01-31 17:26:18', '2026-01-31 17:26:18', '2027-01-31 23:26:18'),
('d78a00afe6c359afd43b70f8da7506cc6c8de8e977056f7d27e1d4823b06d01b474e13916ff0d788', 7, 1, 'YourAppName', '[]', 0, '2026-01-23 16:45:03', '2026-01-23 16:45:03', '2027-01-23 22:45:03'),
('d9d0c8dd933aac94c0988c8ace3659d06e06c7809fa6fa67ffd83a4b83c022010561237fb890f091', 11, 1, 'YourAppName', '[]', 1, '2026-03-07 23:19:49', '2026-03-08 13:18:03', '2027-03-07 23:19:49'),
('d9fd887c1e4e8d23151042dfff06a7cfbef404769e7cc1649a667a13eac311022fb160107716a5f8', 20, 1, 'YourAppName', '[]', 0, '2026-01-27 05:38:24', '2026-01-27 05:38:24', '2027-01-27 11:38:24'),
('dbc404a9f1d7f2b2fe0e5fee5e192de3a9b64d5f567cc4f8ef418d0cfaf86da54702443fa554db5b', 28, 1, 'YourAppName', '[]', 0, '2026-03-19 11:53:33', '2026-03-19 11:53:33', '2027-03-19 11:53:33'),
('de9549a9b8728e173fd213216609d3dbd52bb7409b56d970533219e0054472f95c96f0e81ac8114a', 8, 1, 'YourAppName', '[]', 1, '2026-02-22 15:48:20', '2026-02-23 08:21:56', '2027-02-22 15:48:20'),
('defbf28cccfd6d217c9c89becfdd75753b96c7bd976681f9c940a1b20edada58d3246bd18c39fe80', 38, 1, 'YourAppName', '[]', 1, '2026-02-24 21:46:49', '2026-02-27 19:59:48', '2027-02-24 21:46:49'),
('df0bf3b491c865ca29e98e69777dab7c9e404a683cdbc039c1706bad0bd2aa74464874670aaae5db', 40, 1, 'YourAppName', '[]', 0, '2026-03-11 21:58:23', '2026-03-11 21:58:23', '2027-03-11 21:58:23'),
('e10cea12f41c045eef42b22aad65a0c2477c2eef7d46ef2141da06d125198463a78683d2dbd3f4cc', 7, 1, 'YourAppName', '[]', 0, '2026-01-19 12:03:26', '2026-01-19 12:03:26', '2027-01-19 18:03:26'),
('e5f2b17c63d12107c5320ecf7d53634403ffd904353197fd415552c8d541d5a2ae544b0761dd828e', 18, 1, 'YourAppName', '[]', 0, '2026-01-25 16:12:41', '2026-01-25 16:12:41', '2027-01-25 22:12:41'),
('e7e52f7b7d57d29e9c13390e4fac69c7da1af534af08b31543fdec80aaeb43ffeab180b5dfaf8486', 7, 1, 'YourAppName', '[]', 0, '2026-01-24 12:52:39', '2026-01-24 12:52:39', '2027-01-24 18:52:39'),
('eb7a618b21fb70bf036f50d6f82aad3a335bdca923bb195305a63d92260e6f76c5318ec18f46dd8d', 38, 1, 'YourAppName', '[]', 0, '2026-02-24 21:46:31', '2026-02-24 21:46:31', '2027-02-24 21:46:31'),
('ecc297540111fa87042dce4dabe2f460b5c163f0406ab6709c0f97985d1183b9b3a19247a501bccf', 17, 1, 'YourAppName', '[]', 1, '2026-01-25 12:49:49', '2026-01-25 16:14:23', '2027-01-25 18:49:49'),
('ecfc7d3640ea96256afe37db973d693f803a8dcca4876792fd67b4afbebbd2a908bbd7d81c0dbbfd', 7, 1, 'YourAppName', '[]', 0, '2026-01-20 10:43:47', '2026-01-20 10:43:47', '2027-01-20 16:43:47'),
('eed48185d189fc5393ad94665035cd9d0502572d54f32f657dbdc359046aa93cc9483d6404b6601f', 10, 1, 'YourAppName', '[]', 0, '2026-01-23 15:45:00', '2026-01-23 15:45:00', '2027-01-23 21:45:00'),
('f04668da33d15597f2919be41d9512943fefc28e3fb94040253e54d77710f2306508a7455cb5ed4f', 6, 1, 'YourAppName', '[]', 0, '2026-02-21 14:46:16', '2026-02-21 14:46:16', '2027-02-21 14:46:16'),
('f0ac9e9d49d6be9697026c8a7314c85fdc8733df822680c508f6773d91f52416b3a09421e52639aa', 14, 1, 'YourAppName', '[]', 0, '2026-01-24 14:27:57', '2026-01-24 14:27:57', '2027-01-24 20:27:57'),
('f0e0033647116def89a5eb87013b11063d1e29e2b1076d665c394a81ce228b03066a496dfd242e71', 7, 1, 'YourAppName', '[]', 0, '2026-01-24 21:14:55', '2026-01-24 21:14:55', '2027-01-25 03:14:55'),
('f1e2cd904cb2fd2a0b109db87e5408e207a66ec543acc91e1f294721745e67876031233b6122458a', 8, 1, 'YourAppName', '[]', 0, '2026-01-30 14:56:30', '2026-01-30 14:56:30', '2027-01-30 20:56:30'),
('f319c95a179797a4710dff540941e33f471ebb77a46ab48118b2d9c071dbc5fe5a1777d0e7650696', 7, 1, 'YourAppName', '[]', 0, '2026-01-18 21:11:58', '2026-01-18 21:11:59', '2027-01-19 03:11:58'),
('f3ab6811a35b97934f61c95095d7775dad8164e88fdf1e98ad38717e26f3314550960901b0f61702', 11, 1, 'YourAppName', '[]', 1, '2026-01-29 23:41:34', '2026-01-30 00:21:44', '2027-01-30 05:41:34'),
('f5bee8d2faee5c23b6cee76a4e67f1372a8c6cc7a8793331e09cf6bb8ddf94d28a5568c0b028b0f8', 7, 1, 'YourAppName', '[]', 0, '2026-02-17 12:08:58', '2026-02-17 12:08:58', '2027-02-17 18:08:58'),
('f884b353ad8deee004a92f81fcfb1ea781ebad8f9568a2e2491fad7054b563810514af3c5bdb9b45', 34, 1, 'YourAppName', '[]', 1, '2026-03-21 18:42:41', '2026-03-21 18:46:35', '2027-03-21 18:42:41'),
('f9e31fc2776406aa2df9763ddaa38eb41391b94b701d621ee63e7c8af9c5d0058a3a452d2bd3c6b3', 8, 1, 'YourAppName', '[]', 0, '2026-02-18 10:42:04', '2026-02-18 10:42:04', '2027-02-18 10:42:04'),
('faaf4184f0f033b96c14cf098e99d0b0bb03a2f7c9dc4cc42b2f25ae7acf16ce2fd95d1b0a5cd362', 8, 1, 'YourAppName', '[]', 0, '2026-01-19 23:47:34', '2026-01-19 23:47:34', '2027-01-20 05:47:34'),
('faf55bb676c9cdc67a9fa1bce4aa70c68916f9e7ffd29f7267959d678bc97bac83bd247a2b374e6a', 43, 1, 'YourAppName', '[]', 0, '2026-03-21 18:00:06', '2026-03-21 18:00:06', '2027-03-21 18:00:06'),
('fc34c827af5d5583dd3efadc68333395f0d88e4a8fd1655edd904ec3d5105983b48b2dbd9a3b8579', 33, 1, 'YourAppName', '[]', 0, '2026-02-18 12:08:36', '2026-02-18 12:08:36', '2027-02-18 12:08:36'),
('fd7dfc875079a0bde4f0ad149d58e863c4af5a71d3e3a17afe0e50dec6e248a5cdf9baf89077d262', 42, 1, 'YourAppName', '[]', 0, '2026-03-19 13:42:37', '2026-03-19 13:42:37', '2027-03-19 13:42:37'),
('fdcd283a65bbd1fa3f95df4976cfc8eb024655c9c697fab922a5cf047e6bcb4b6e6dabd8e28be206', 28, 1, 'YourAppName', '[]', 1, '2026-03-19 16:27:51', '2026-03-19 20:29:29', '2027-03-19 16:27:51'),
('ff2385dc91d4aa128b0bb9fb68265ff45c29540de5e046124eb688d8dc04c7a7f7c0f18a59be790e', 40, 1, 'YourAppName', '[]', 1, '2026-03-28 17:11:01', '2026-03-28 17:16:03', '2027-03-28 17:11:01'),
('ff5ae86f322f1f8c72951bf95540d94eac8167128d739cfb88eb62dae0e12f8a33baf33985263895', 8, 1, 'YourAppName', '[]', 1, '2026-02-06 09:59:34', '2026-02-08 01:21:30', '2027-02-06 15:59:34');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `secret` varchar(100) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `redirect` text NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `provider`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Live Personal Access Client', 'U4COCDoKDsIxqBomzJIJ0S4eQKMzfDAefUCh5MFZ', NULL, 'https://social.alephorax.com/', 1, 0, 0, '2026-01-18 15:17:41', '2026-01-18 15:17:41'),
(2, NULL, 'Live Password Grant Client', 'eefSyvkj4KsE9ngxYRd86R5ri2jfmNIpmtLUy8CV', 'users', 'https://social.alephorax.com/', 0, 1, 0, '2026-01-18 15:17:41', '2026-01-18 15:17:41');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-01-18 15:17:16', '2026-01-18 15:17:16');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) NOT NULL,
  `access_token_id` varchar(100) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_codes`
--

CREATE TABLE `password_reset_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `code_hash` varchar(255) NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('msumun250@gmail.com', '$2y$10$ClPNO8.uPw/GFC2IwrWBoeDew6ToQPMauN303O25xHXgJh7xtIRDS', '2026-02-06 09:18:14'),
('testuser@gmail.com', '$2y$10$4Wfk4MTJwkCvwtuj1BgpXugyliwLorYvEl7wPN3YnuS5RNdJ3Kb0G', '2026-03-08 20:10:22'),
('walton@gmail.com', '$2y$10$0ar1bZSuhZGVo73QXr2BsOIaP.gstf4ufVzLePMe/qUHlvm5W2Bde', '2026-03-08 20:48:40');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `image`, `details`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Bkash', 'payment_methods/1771940757_699dab958a0eb.jpg', '{\"bkash_number\":\"Bkash Number\"}', 1, '2026-02-24 19:45:57', '2026-02-24 19:45:57'),
(3, 'Bank', 'payment_methods/1772189381_69a176c50ed91.jpg', '{\"bank_name\":\"Bank Name\",\"branch_name\":\"Branch Name\",\"swift_code\":\"Swift Code\",\"account_number\":\"Account Number\"}', 1, '2026-02-27 16:49:41', '2026-02-27 16:49:41');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Manager Dashboard', 'web', '2026-02-18 14:49:19', '2026-02-26 12:52:57'),
(2, 'Host create', 'web', '2026-02-18 23:20:48', '2026-02-26 12:59:24'),
(3, 'Super admin / Admin Management', 'web', '2026-02-26 13:00:06', '2026-02-26 13:00:06'),
(4, 'Super admin Create', 'web', '2026-02-26 13:00:56', '2026-02-26 13:00:56'),
(5, 'Admin Creat', 'web', '2026-02-26 13:01:08', '2026-02-26 13:01:08'),
(6, 'Agency Create', 'web', '2026-02-26 13:01:22', '2026-02-26 13:01:22'),
(7, 'Transfer Management', 'web', '2026-02-26 13:02:31', '2026-02-26 13:02:31'),
(8, 'Transfer Host', 'web', '2026-02-26 13:03:17', '2026-02-26 13:03:17'),
(9, 'Coin Management', 'web', '2026-02-26 13:04:10', '2026-02-26 13:04:10'),
(10, 'Transfer Coin Super admin', 'web', '2026-02-26 13:04:30', '2026-02-26 13:04:30'),
(11, 'Transfer Coin  admin', 'web', '2026-02-26 13:04:42', '2026-02-26 13:04:42'),
(12, 'Coin Transfer coin Agency', 'web', '2026-02-26 13:06:23', '2026-02-26 13:06:23'),
(13, 'All coin History Super admin / Admin / Agency / Coin Agency  / User', 'web', '2026-02-26 13:06:36', '2026-02-26 13:06:36'),
(14, 'Approve / Reject', 'web', '2026-02-26 13:08:30', '2026-02-26 13:08:30'),
(15, 'Transfer Agency', 'web', '2026-02-26 13:09:29', '2026-02-26 13:09:29'),
(16, 'Transfer admin', 'web', '2026-02-26 13:09:45', '2026-02-26 13:09:45'),
(17, 'Block User', 'web', '2026-02-26 13:10:32', '2026-02-26 13:10:32'),
(18, 'Admin Dashboard', 'web', '2026-02-26 13:11:38', '2026-02-26 13:11:38'),
(19, 'Agency Dashboard', 'web', '2026-02-26 13:11:54', '2026-02-26 13:11:54'),
(20, 'Host Dashboard', 'web', '2026-02-26 13:12:12', '2026-02-26 13:12:12'),
(21, 'Super admin  Dashboard', 'web', '2026-02-26 13:12:31', '2026-02-26 13:12:31'),
(23, 'Coin agency Dashboard', 'web', '2026-02-26 13:13:49', '2026-02-26 13:13:49'),
(24, 'Withdraw', 'web', '2026-02-26 13:14:31', '2026-02-26 13:14:31'),
(25, 'History of coin Agency', 'web', '2026-02-26 13:16:08', '2026-02-26 13:16:08'),
(26, 'History of coin User', 'web', '2026-02-26 13:16:24', '2026-02-26 13:16:24'),
(27, 'All cuntry Income', 'web', '2026-02-26 13:23:05', '2026-02-26 13:23:05'),
(28, 'All Agency Income', 'web', '2026-02-26 13:23:36', '2026-02-26 13:23:36'),
(29, 'All Admin Income', 'web', '2026-02-26 13:23:55', '2026-02-26 13:23:55'),
(30, 'All Super admin Income', 'web', '2026-02-26 13:24:16', '2026-02-26 13:24:16'),
(31, 'All User Income', 'web', '2026-02-26 13:24:36', '2026-02-26 13:24:36'),
(32, 'MY Income', 'web', '2026-02-26 13:25:10', '2026-02-26 13:25:10'),
(33, 'MY Agency Income', 'web', '2026-02-26 13:26:30', '2026-02-26 13:26:30'),
(34, 'MY Admin Income', 'web', '2026-02-26 13:26:41', '2026-02-26 13:26:41'),
(35, 'withdraw check All Host', 'web', '2026-02-26 13:28:20', '2026-02-26 13:28:20'),
(36, 'Withdraw Agency', 'web', '2026-02-26 13:28:32', '2026-02-26 13:28:32'),
(37, 'MY Super admin Income', 'web', '2026-02-26 13:32:33', '2026-02-26 13:32:33'),
(38, 'All User Recherg', 'web', '2026-02-26 13:45:21', '2026-02-26 13:45:21'),
(39, 'Join agency Now', 'web', '2026-02-26 13:46:49', '2026-02-26 13:46:49'),
(41, 'Admin code Apply Agency', 'web', '2026-02-26 13:49:07', '2026-02-26 13:49:07'),
(42, 'User band / 1 day / 3 day / Divice band  Unband', 'web', '2026-02-26 14:41:45', '2026-02-26 14:41:45'),
(43, 'Live band / 1 day / 3 day / Divice bsnd  Unband', 'web', '2026-02-26 14:41:57', '2026-02-26 14:41:57'),
(44, 'Edit All User', 'web', '2026-02-26 14:42:07', '2026-02-26 14:42:07'),
(45, 'Filter', 'web', '2026-02-26 14:42:23', '2026-02-26 14:42:23'),
(46, 'User search', 'web', '2026-02-26 14:43:17', '2026-02-26 14:43:17'),
(47, 'Invite Host', 'web', '2026-02-26 14:50:00', '2026-02-26 14:50:00'),
(48, 'Join Reqest agency', 'web', '2026-02-26 14:50:13', '2026-02-26 14:50:13'),
(49, 'Host approve / Reject', 'web', '2026-02-26 14:56:29', '2026-02-26 14:56:29'),
(50, 'Agency Approve / Reject', 'web', '2026-02-26 15:00:22', '2026-02-26 15:00:22'),
(51, 'Super admin / Admin / Approve / Reject', 'web', '2026-02-26 15:00:35', '2026-02-26 15:00:35'),
(52, 'Coing agency  Approve / Reject', 'web', '2026-02-26 15:00:46', '2026-02-26 15:00:46'),
(53, 'All User coin Retain', 'web', '2026-02-26 15:00:56', '2026-02-26 15:00:56'),
(54, 'Deactived Agency', 'web', '2026-02-26 20:14:19', '2026-02-26 20:14:19'),
(55, 'Deactived Super Admin', 'web', '2026-02-26 20:14:34', '2026-02-26 20:14:34'),
(56, 'Deactived Admin', 'web', '2026-02-26 20:15:03', '2026-02-26 20:15:03'),
(57, 'Deactived Coin Agency', 'web', '2026-02-26 20:15:15', '2026-02-26 20:15:15'),
(58, 'Deactived Host', 'web', '2026-02-26 20:15:25', '2026-02-26 20:15:25'),
(59, 'Host Cancel', 'web', '2026-02-26 20:15:40', '2026-02-26 20:15:40'),
(60, 'Coin Futures', 'web', '2026-03-07 13:42:41', '2026-03-07 13:42:41');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reactions`
--

CREATE TABLE `reactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reactions`
--

INSERT INTO `reactions` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
(3, 'Flirt', 'reaction/1770085226_69815b6a6641b.gif', '2026-02-03 02:20:26', '2026-02-03 02:20:26');

-- --------------------------------------------------------

--
-- Table structure for table `rides`
--

CREATE TABLE `rides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ride_name` varchar(30) NOT NULL,
  `coins` varchar(255) NOT NULL,
  `validity_type` varchar(40) NOT NULL,
  `validity` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `ride_type` varchar(100) DEFAULT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rides`
--

INSERT INTO `rides` (`id`, `ride_name`, `coins`, `validity_type`, `validity`, `image`, `ride_type`, `status`, `created_at`, `updated_at`) VALUES
(41, 'Running tiger', '100000', 'Days', '30', 'ride/1771839313_699c1f51f0aba.svga', NULL, 'active', '2026-02-23 15:35:13', '2026-03-10 22:46:48'),
(46, 'Couple', '200000', 'Days', '30', 'ride/1771862157_699c788d3bc33.svga', NULL, 'active', '2026-02-23 21:55:57', '2026-03-10 22:46:30'),
(47, 'Blue fairy', '100000', 'Days', '30', 'ride/1771862189_699c78ad79684.svga', NULL, 'active', '2026-02-23 21:56:29', '2026-03-10 22:46:12'),
(50, 'Peacock', '100000', 'Days', '30', 'ride/1771863892_699c7f54af5ae.svga', NULL, 'active', '2026-02-23 22:24:52', '2026-03-10 22:45:47'),
(51, 'Ice lion', '200000', 'Days', '15', 'ride/1771864116_699c80341d530.svga', NULL, 'active', '2026-02-23 22:28:36', '2026-03-10 22:45:00'),
(52, 'Roaring lion', '100000', 'Days', '7', 'ride/1771864278_699c80d6ee658.svga', NULL, 'active', '2026-02-23 22:31:18', '2026-03-10 22:44:40'),
(53, 'Ass', '20000', 'Days', '30', 'ride/1771864639_699c823f9a7f9.svga', NULL, 'active', '2026-02-23 22:37:19', '2026-03-10 22:44:23'),
(61, 'Yha Yha Car', '50000', 'Days', '30', 'ride/1772615610_69a7f7ba82b82.svga', NULL, 'active', '2026-03-04 15:13:30', '2026-03-10 22:44:02'),
(63, 'Chameleon', '30000', 'Days', '30', 'ride/1772728658_69a9b152e973c.svga', NULL, 'active', '2026-03-05 22:37:38', '2026-03-10 22:43:50'),
(64, 'Golden snake', '50000', 'Days', '30', 'ride/1772729201_69a9b3715d76b.svga', NULL, 'active', '2026-03-05 22:46:41', '2026-03-10 22:43:33'),
(65, 'Dragon Tanzil', '200000', 'Days', '7', 'ride/1772729236_69a9b394d3747.svga', NULL, 'active', '2026-03-05 22:47:16', '2026-03-10 22:43:08'),
(66, 'Golden horse', '120000', 'Days', '30', 'ride/1772729277_69a9b3bd5cc8f.svga', NULL, 'active', '2026-03-05 22:47:57', '2026-03-10 22:42:55'),
(67, 'Eagle', '150000', 'Days', '30', 'ride/1772729403_69a9b43b2d2a8.svga', NULL, 'active', '2026-03-05 22:50:03', '2026-03-10 22:42:39'),
(68, 'Tiger', '100000', 'Days', '7', 'ride/1772729440_69a9b46090c69.svga', NULL, 'active', '2026-03-05 22:50:40', '2026-03-10 22:42:23'),
(72, 'Uncle Fox', '100000', 'Days', '30', 'ride/1772770707_69aa55935e552.svga', NULL, 'active', '2026-03-06 10:18:27', '2026-03-10 22:39:54'),
(73, 'King', '150000', 'Days', '30', 'ride/1772780972_69aa7dac6a9df.svga', NULL, 'active', '2026-03-06 13:09:32', '2026-03-10 22:27:09'),
(74, 'Gorilla', '100000', 'Days', '15', 'ride/1772849590_69ab89b6dc294.svga', NULL, 'active', '2026-03-07 08:13:11', '2026-03-10 22:27:01'),
(75, 'Lione', '100000', 'Days', '15', 'ride/1772849859_69ab8ac35445e.svga', NULL, 'active', '2026-03-07 08:17:39', '2026-03-10 22:26:53'),
(81, 'Yeye', '100000', 'Months', '10', 'ride/1773404556_69b4018c24a46.svga', NULL, 'active', '2026-03-13 18:22:36', '2026-03-13 18:22:36');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'web', '2026-01-10 20:51:05', '2026-01-10 20:51:05'),
(2, 'Admin', 'web', '2026-01-10 20:51:05', '2026-01-10 20:51:05'),
(3, 'Manager', 'web', '2026-01-10 20:51:05', '2026-01-10 20:51:05'),
(4, 'Agency', 'web', '2026-01-10 20:51:05', '2026-01-10 20:51:05'),
(5, 'Host', 'web', '2026-01-10 20:51:05', '2026-01-10 20:51:05'),
(6, 'User', 'web', '2026-01-10 20:51:05', '2026-01-10 20:51:05'),
(7, 'Coin Trader', 'web', '2026-01-12 15:34:54', '2026-01-12 15:34:54'),
(9, 'Gold Verified', 'web', '2026-03-16 19:04:16', '2026-03-16 19:04:16'),
(10, 'Verified', 'web', '2026-03-16 19:07:32', '2026-03-16 19:07:32'),
(11, 'VIP', 'web', '2026-03-20 22:37:59', '2026-03-20 22:37:59');

-- --------------------------------------------------------

--
-- Table structure for table `role_features`
--

CREATE TABLE `role_features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `feature_name` varchar(255) NOT NULL,
  `status` enum('enable','disable') NOT NULL DEFAULT 'enable',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_features`
--

INSERT INTO `role_features` (`id`, `role_id`, `feature_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Video Live', 'enable', '2026-02-21 11:21:47', '2026-02-21 11:26:24'),
(2, 1, 'Audio Live', 'enable', '2026-02-28 19:20:05', '2026-02-28 19:20:05'),
(3, 2, 'Audio Live', 'enable', '2026-02-28 19:21:42', '2026-02-28 19:21:42');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(5, 1),
(6, 1),
(9, 1),
(12, 1),
(21, 1),
(25, 1),
(26, 1),
(32, 1),
(33, 1),
(34, 1),
(37, 1),
(45, 1),
(46, 1),
(50, 1),
(2, 2),
(6, 2),
(18, 2),
(32, 2),
(33, 2),
(45, 2),
(46, 2),
(50, 2),
(1, 3),
(2, 3),
(3, 3),
(4, 3),
(5, 3),
(6, 3),
(7, 3),
(8, 3),
(9, 3),
(10, 3),
(11, 3),
(12, 3),
(13, 3),
(14, 3),
(15, 3),
(16, 3),
(17, 3),
(24, 3),
(27, 3),
(28, 3),
(29, 3),
(30, 3),
(31, 3),
(35, 3),
(36, 3),
(37, 3),
(42, 3),
(43, 3),
(44, 3),
(45, 3),
(46, 3),
(50, 3),
(51, 3),
(52, 3),
(53, 3),
(54, 3),
(55, 3),
(56, 3),
(57, 3),
(58, 3),
(59, 3),
(2, 4),
(19, 4),
(32, 4),
(33, 4),
(35, 4),
(45, 4),
(46, 4),
(47, 4),
(49, 4),
(14, 5),
(20, 5),
(24, 5),
(48, 5),
(39, 6),
(41, 6),
(23, 7),
(26, 7),
(38, 7);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `host_id` bigint(20) UNSIGNED NOT NULL,
  `visibility` enum('public','private') NOT NULL DEFAULT 'public',
  `room_name` varchar(255) DEFAULT NULL,
  `room_topic` varchar(255) DEFAULT NULL,
  `type` enum('audio','video') NOT NULL DEFAULT 'audio',
  `status` enum('live','closed','banned') NOT NULL DEFAULT 'live',
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `host_id`, `visibility`, `room_name`, `room_topic`, `type`, `status`, `password`, `created_at`, `updated_at`) VALUES
(1, 7, 'public', 'My First Room', 'General Talk', 'audio', 'closed', NULL, '2026-01-21 14:37:11', '2026-01-21 14:42:31'),
(2, 7, 'public', 'My First Room', 'General Talk', 'audio', 'live', NULL, '2026-01-21 16:42:06', '2026-01-21 16:42:06'),
(33, 19, 'public', 'special', 'ok124', 'audio', 'closed', NULL, '2026-01-25 17:46:42', '2026-01-25 17:47:49'),
(34, 19, 'public', 'hhj', 'bbnjj', 'audio', 'closed', NULL, '2026-01-25 17:53:09', '2026-01-25 17:53:43'),
(35, 19, 'public', 'jvjv', NULL, 'audio', 'closed', NULL, '2026-01-25 17:56:32', '2026-01-25 17:57:06'),
(36, 19, 'public', 'ok2', 'ok2', 'audio', 'closed', NULL, '2026-01-25 18:01:48', '2026-01-25 18:02:01'),
(37, 19, 'public', 'bnnk', 'nnnj', 'audio', 'closed', NULL, '2026-01-25 18:05:26', '2026-01-25 18:05:44'),
(38, 19, 'public', 'hhh', 'bbbj', 'audio', 'closed', NULL, '2026-01-25 18:10:44', '2026-01-25 18:11:17'),
(39, 19, 'public', 'vbhhj', 'bbnjjjjh', 'audio', 'live', NULL, '2026-01-25 18:17:20', '2026-01-25 18:17:20'),
(40, 10, 'public', 'test2', 'test2', 'audio', 'live', NULL, '2026-01-26 15:08:58', '2026-01-26 15:08:58'),
(41, 11, 'public', 'dum', 'Live Stream', 'audio', 'closed', NULL, '2026-01-26 23:40:09', '2026-01-26 23:40:24'),
(42, 11, 'public', 'sumun', 'Live Stream', 'audio', 'closed', NULL, '2026-01-26 23:46:03', '2026-01-26 23:46:20'),
(43, 11, 'public', 'dg', 'Live Stream', 'audio', 'closed', NULL, '2026-01-26 23:51:18', '2026-01-26 23:51:25'),
(44, 11, 'public', 'sumun', 'Live Stream', 'audio', 'closed', NULL, '2026-01-26 23:57:22', '2026-01-26 23:57:26'),
(45, 11, 'public', 'uru', 'bxh', 'audio', 'closed', NULL, '2026-01-27 02:02:16', '2026-03-07 23:20:28'),
(46, 14, 'public', 'welcome', 'welcome', 'audio', 'live', NULL, '2026-01-27 05:35:45', '2026-01-27 05:35:45'),
(47, 21, 'public', 'test5', 'test5', 'audio', 'live', NULL, '2026-01-27 10:07:27', '2026-01-27 10:07:27'),
(48, 22, 'public', 'jjj', 'Live Stream', 'video', 'closed', NULL, '2026-01-27 10:26:55', '2026-01-27 10:27:28'),
(49, 22, 'public', 'test6', 'test6', 'audio', 'live', NULL, '2026-01-27 10:43:04', '2026-01-27 10:43:04'),
(50, 11, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-01-27 15:00:09', '2026-01-27 15:00:34'),
(51, 11, 'public', 'sr', 'Live Stream', 'audio', 'closed', NULL, '2026-01-27 15:03:06', '2026-01-27 15:03:10'),
(52, 11, 'public', 'sumun', 'Live Stream', 'audio', 'closed', NULL, '2026-01-28 03:19:19', '2026-01-28 03:19:24'),
(53, 22, 'public', 'ইইই', 'Live Stream', 'video', 'closed', NULL, '2026-01-28 11:36:09', '2026-01-28 11:37:11'),
(54, 7, 'public', 'hj', 'Live Stream', 'video', 'closed', NULL, '2026-01-29 05:12:37', '2026-01-29 05:13:19'),
(55, 26, 'public', 'BM', 'BM', 'audio', 'live', NULL, '2026-01-30 03:22:08', '2026-01-30 03:22:08'),
(56, 7, 'public', 'জ্ঞগ', 'Live Stream', 'video', 'closed', NULL, '2026-01-30 14:17:45', '2026-01-30 14:18:26'),
(57, 7, 'public', 'ন্ন', 'Live Stream', 'video', 'closed', NULL, '2026-01-30 14:34:19', '2026-01-30 14:34:31'),
(58, 8, 'public', 'sum', 'sum', 'audio', 'closed', NULL, '2026-01-30 14:59:26', '2026-02-18 10:47:56'),
(59, 7, 'public', 'জ্জ', 'Live Stream', 'video', 'closed', NULL, '2026-01-30 15:13:01', '2026-01-30 15:13:21'),
(60, 7, 'public', 'ok', 'Live Stream', 'video', 'closed', NULL, '2026-01-31 17:19:40', '2026-01-31 17:20:00'),
(61, 27, 'public', 'ri', 'Live Stream', 'video', 'closed', NULL, '2026-01-31 17:27:10', '2026-01-31 17:28:15'),
(62, 27, 'public', 'ok', 'Live Stream', 'video', 'closed', NULL, '2026-01-31 17:28:25', '2026-01-31 17:30:10'),
(63, 27, 'public', 'riad', 'ri room', 'audio', 'live', NULL, '2026-01-31 17:30:52', '2026-01-31 17:30:52'),
(64, 27, 'public', 'ok', 'Live Stream', 'video', 'closed', NULL, '2026-01-31 17:40:29', '2026-01-31 17:41:11'),
(65, 27, 'public', 'bhhh', 'Live Stream', 'video', 'closed', NULL, '2026-01-31 17:54:42', '2026-01-31 17:55:36'),
(66, 7, 'public', 'hji', 'Live Stream', 'video', 'closed', NULL, '2026-01-31 18:04:46', '2026-01-31 18:05:42'),
(67, 27, 'public', 'jjj', 'Live Stream', 'video', 'live', NULL, '2026-01-31 18:05:51', '2026-01-31 18:05:51'),
(68, 27, 'public', 'jjj', 'Live Stream', 'video', 'closed', NULL, '2026-02-01 05:53:52', '2026-02-01 05:54:15'),
(69, 27, 'public', 'okgg', 'Live Stream', 'video', 'closed', NULL, '2026-02-01 05:54:23', '2026-02-01 05:55:46'),
(70, 28, 'public', 'জক্ক', 'Live Stream', 'video', 'closed', NULL, '2026-02-04 17:09:53', '2026-02-04 17:10:26'),
(71, 28, 'public', 'jjjyyhuu', 'Live Stream', 'video', 'closed', NULL, '2026-02-04 17:36:50', '2026-02-04 17:37:19'),
(72, 28, 'public', 'hbb', 'Live Stream', 'video', 'closed', NULL, '2026-02-04 17:43:13', '2026-02-04 17:43:53'),
(73, 28, 'public', 'jj', 'Live Stream', 'video', 'closed', NULL, '2026-02-04 18:05:29', '2026-02-24 13:28:34'),
(74, 28, 'public', 'bbbbnnjj', 'Live Stream', 'video', 'closed', NULL, '2026-02-04 18:09:02', '2026-02-24 13:16:07'),
(75, 28, 'public', 'hhjiii', 'Live Stream', 'video', 'closed', NULL, '2026-02-04 18:27:55', '2026-02-24 13:07:49'),
(76, 28, 'public', 'jjnnnjk', 'Live Stream', 'video', 'closed', NULL, '2026-02-04 18:37:16', '2026-02-04 18:38:39'),
(77, 28, 'public', 'jjk', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 03:40:37', '2026-02-24 12:44:41'),
(78, 28, 'public', 'hjjji', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 04:34:54', '2026-02-06 04:35:13'),
(79, 28, 'public', 'ghjj', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 06:42:55', '2026-02-06 06:43:32'),
(80, 28, 'public', 'jjjs', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 12:58:07', '2026-02-06 12:58:34'),
(81, 28, 'public', 'jjkkk', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 12:58:53', '2026-02-06 12:59:25'),
(82, 28, 'public', 'jkk', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 14:36:12', '2026-02-22 14:31:05'),
(83, 28, 'public', 'bnnn', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 14:39:09', '2026-02-22 14:05:32'),
(84, 28, 'public', 'bbbn', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 16:47:43', '2026-02-06 16:48:05'),
(85, 28, 'public', 'jjjk', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 17:05:42', '2026-02-20 13:58:17'),
(86, 28, 'public', 'bbn', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 17:46:40', '2026-02-19 15:20:15'),
(87, 28, 'public', 'bnnn', 'Live Stream', 'video', 'closed', NULL, '2026-02-06 17:47:31', '2026-02-06 17:49:06'),
(88, 28, 'public', 'জ্জজ', 'Live Stream', 'video', 'closed', NULL, '2026-02-07 08:07:05', '2026-02-07 08:07:14'),
(89, 28, 'public', 'জ্ঞজ্ঞগ', 'Live Stream', 'video', 'closed', NULL, '2026-02-07 08:07:24', '2026-02-07 08:11:07'),
(90, 28, 'public', 'hhjjjjj', 'Live Stream', 'video', 'closed', NULL, '2026-02-07 16:50:36', '2026-02-19 15:18:10'),
(91, 28, 'public', 'okjft', 'Live Stream', 'video', 'closed', NULL, '2026-02-07 17:20:11', '2026-02-07 17:21:04'),
(92, 28, 'public', 'huiioo', 'Live Stream', 'video', 'closed', NULL, '2026-02-08 06:25:48', '2026-02-08 06:27:12'),
(93, 28, 'public', 'ন্নন্নন', 'Live Stream', 'video', 'closed', NULL, '2026-02-10 01:47:32', '2026-02-18 12:21:08'),
(94, 28, 'public', 'জ্জক্কক্ক', 'Live Stream', 'video', 'closed', NULL, '2026-02-10 01:58:23', '2026-02-10 01:58:51'),
(95, 8, 'public', 'sumun', 'Live Stream', 'audio', 'closed', NULL, '2026-02-10 10:18:13', '2026-02-10 10:18:16'),
(96, 28, 'public', 'jjjjkkk', 'Live Stream', 'video', 'closed', NULL, '2026-02-10 16:25:43', '2026-02-18 12:16:45'),
(97, 28, 'public', 'nnm', 'Live Stream', 'video', 'closed', NULL, '2026-02-10 16:46:53', '2026-02-17 13:13:05'),
(98, 28, 'public', 'nnnn', 'Live Stream', 'video', 'closed', NULL, '2026-02-10 16:47:15', '2026-02-10 16:47:53'),
(99, 8, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-02-11 04:42:39', '2026-02-11 04:42:52'),
(100, 8, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-02-11 04:45:30', '2026-02-11 04:46:06'),
(101, 8, 'public', 'su', 'Live Stream', 'video', 'closed', NULL, '2026-02-11 05:15:32', '2026-02-11 05:16:10'),
(102, 8, 'public', 'sum', 'Live Stream', 'video', 'closed', NULL, '2026-02-11 07:02:13', '2026-02-11 07:04:56'),
(103, 8, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-02-11 09:23:26', '2026-02-11 09:23:33'),
(104, 8, 'public', 'g', 'Live Stream', 'video', 'closed', NULL, '2026-02-11 09:24:15', '2026-02-11 09:25:21'),
(105, 8, 'public', 's', 'Live Stream', 'video', 'closed', NULL, '2026-02-11 14:06:34', '2026-02-11 14:07:43'),
(106, 28, 'public', 'ন্নন', 'Live Stream', 'video', 'closed', NULL, '2026-02-13 13:35:08', '2026-02-13 13:36:03'),
(107, 8, 'public', 'st', 'Live Stream', 'video', 'closed', NULL, '2026-02-13 13:53:02', '2026-02-13 13:53:29'),
(108, 31, 'public', 'babu', 'singer', 'audio', 'live', NULL, '2026-02-14 05:13:02', '2026-02-14 05:13:02'),
(109, 31, 'public', 'u', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 05:14:49', '2026-02-14 05:16:13'),
(110, 28, 'public', 'cvvvg', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 07:02:14', '2026-02-14 07:02:31'),
(111, 28, 'public', 'vbbn', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 07:02:35', '2026-02-17 09:00:52'),
(112, 28, 'public', 'জক্কক্কক', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 14:58:48', '2026-02-14 14:59:02'),
(113, 28, 'public', 'জ্জক্ক', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 15:02:32', '2026-02-17 09:00:46'),
(114, 28, 'public', 'বঞ্জ্জক', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 15:04:00', '2026-02-14 15:04:21'),
(115, 28, 'public', 'জ্জক', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 15:06:43', '2026-02-14 15:08:09'),
(116, 28, 'public', 'jjajka', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 15:47:25', '2026-02-14 15:48:28'),
(117, 28, 'public', 'nnnooo', 'Live Stream', 'video', 'closed', NULL, '2026-02-14 16:05:38', '2026-02-14 16:05:49'),
(118, 31, 'public', 'Babu', 'Live Stream', 'video', 'closed', NULL, '2026-02-16 15:59:25', '2026-02-16 16:01:49'),
(119, 31, 'public', 'b', 'Live Stream', 'video', 'closed', NULL, '2026-02-16 16:02:43', '2026-02-16 16:04:11'),
(120, 28, 'public', 'ok', 'Live Stream', 'video', 'closed', NULL, '2026-02-17 13:13:12', '2026-02-17 13:13:35'),
(121, 8, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-02-18 10:53:00', '2026-02-18 10:53:17'),
(122, 8, 'public', 'g', 'Live Stream', 'video', 'closed', NULL, '2026-02-18 10:53:30', '2026-02-18 10:54:05'),
(123, 8, 'public', 'h', 'f', 'audio', 'closed', NULL, '2026-02-18 10:58:25', '2026-02-18 10:58:39'),
(124, 8, 'public', 'v', NULL, 'audio', 'closed', NULL, '2026-02-18 11:03:06', '2026-02-18 11:03:40'),
(125, 8, 'public', 'h', 'h', 'audio', 'closed', NULL, '2026-02-18 11:13:17', '2026-02-18 11:13:34'),
(126, 8, 'public', 'h', 'v', 'audio', 'closed', NULL, '2026-02-18 11:18:54', '2026-02-18 11:30:44'),
(127, 8, 'public', 'yg', 'g', 'audio', 'closed', NULL, '2026-02-18 12:27:33', '2026-02-18 12:31:10'),
(128, 28, 'public', 'hjj', 'Live Stream', 'video', 'closed', NULL, '2026-02-18 12:54:16', '2026-02-18 12:55:37'),
(129, 28, 'public', 'ok', 'Live Stream', 'video', 'closed', NULL, '2026-02-18 13:20:26', '2026-02-18 13:20:56'),
(130, 8, 'public', 'h', 'g', 'audio', 'closed', NULL, '2026-02-18 20:50:11', '2026-02-18 20:51:14'),
(131, 8, 'public', 'f', 'v', 'audio', 'closed', NULL, '2026-02-18 20:53:25', '2026-02-18 20:54:50'),
(132, 8, 'public', 'vg', 'v', 'audio', 'closed', NULL, '2026-02-18 21:32:39', '2026-02-18 21:32:53'),
(133, 8, 'public', 'h', 'h', 'audio', 'closed', NULL, '2026-02-18 21:42:50', '2026-02-18 21:43:16'),
(134, 8, 'public', 'sumun', 'sumun', 'audio', 'closed', NULL, '2026-02-18 21:44:17', '2026-02-18 21:44:29'),
(135, 33, 'public', 'ব', NULL, 'audio', 'closed', NULL, '2026-02-19 05:48:30', '2026-02-19 05:48:43'),
(136, 28, 'public', 'ok', 'Live Stream', 'video', 'closed', NULL, '2026-02-22 14:03:50', '2026-02-22 14:04:17'),
(137, 8, 'public', 't', 'g', 'audio', 'closed', NULL, '2026-02-22 15:54:08', '2026-02-22 15:55:30'),
(138, 8, 'public', 'v', 'v', 'audio', 'closed', NULL, '2026-02-22 15:59:30', '2026-02-22 16:00:04'),
(139, 35, 'public', 'Hi', 'Hi', 'audio', 'closed', NULL, '2026-02-22 16:05:45', '2026-02-22 16:20:17'),
(140, 8, 'public', 'sumun', 'sumun', 'audio', 'closed', NULL, '2026-02-22 16:22:33', '2026-02-22 16:26:22'),
(141, 35, 'public', 'Ratul', 'Ratul', 'audio', 'closed', NULL, '2026-02-22 16:29:47', '2026-02-22 16:30:15'),
(142, 8, 'public', 'd', 'Live Stream', 'video', 'closed', NULL, '2026-02-22 18:24:14', '2026-02-22 18:24:36'),
(143, 8, 'public', 'v', 'Live Stream', 'video', 'closed', NULL, '2026-02-22 18:24:42', '2026-02-22 18:25:10'),
(144, 8, 'public', 'g', 'g', 'audio', 'closed', NULL, '2026-02-22 19:51:54', '2026-02-22 19:52:33'),
(145, 35, 'public', 'g', 'g', 'audio', 'closed', NULL, '2026-02-22 20:43:25', '2026-02-22 20:43:52'),
(146, 35, 'public', 'g', 'g', 'audio', 'closed', NULL, '2026-02-22 22:30:17', '2026-02-22 22:33:10'),
(147, 8, 'public', 'd', 'f', 'audio', 'closed', NULL, '2026-02-22 22:48:34', '2026-02-22 22:48:49'),
(148, 8, 'public', 'g', 'g', 'audio', 'closed', NULL, '2026-02-23 03:49:42', '2026-02-23 03:52:29'),
(149, 8, 'public', 'sumun', 'sumun', 'audio', 'closed', NULL, '2026-02-23 21:45:04', '2026-02-23 21:45:24'),
(150, 8, 'public', 'g', 'g', 'audio', 'closed', NULL, '2026-02-23 22:02:12', '2026-02-23 22:42:54'),
(151, 35, 'public', 'h', 'g', 'audio', 'closed', NULL, '2026-02-24 10:29:36', '2026-02-24 10:29:43'),
(152, 28, 'public', 'Walton', NULL, 'audio', 'closed', NULL, '2026-02-24 13:49:46', '2026-02-24 13:50:30'),
(153, 28, 'public', 'new', NULL, 'audio', 'closed', NULL, '2026-02-24 14:09:09', '2026-02-24 14:09:54'),
(154, 35, 'public', 'h', 'h', 'audio', 'closed', NULL, '2026-02-24 14:16:44', '2026-02-24 14:18:18'),
(155, 28, 'public', 'উহুউ', NULL, 'audio', 'closed', NULL, '2026-02-24 14:25:56', '2026-02-24 14:26:21'),
(156, 28, 'public', 'হহহজ', NULL, 'audio', 'closed', NULL, '2026-02-24 14:33:26', '2026-02-24 14:34:25'),
(157, 28, 'public', 'উ৭৭', NULL, 'audio', 'closed', NULL, '2026-02-24 14:41:44', '2026-02-24 14:44:00'),
(158, 8, 'public', 'g', 'g', 'audio', 'closed', NULL, '2026-02-24 15:43:48', '2026-02-24 15:45:30'),
(162, 28, 'public', 'jjjjk', NULL, 'audio', 'closed', NULL, '2026-02-24 20:01:38', '2026-02-24 20:02:30'),
(167, 38, 'public', 'sumun', 'sumun', 'audio', 'closed', NULL, '2026-02-25 08:13:05', '2026-02-25 08:14:08'),
(173, 38, 'public', 'sugjt', 'sum', 'audio', 'closed', NULL, '2026-02-25 16:10:04', '2026-02-26 21:52:06'),
(174, 38, 'public', 'cfyy', '445', 'audio', 'closed', NULL, '2026-02-27 03:32:46', '2026-02-27 03:33:19'),
(175, 38, 'public', 'hbiu', 'ghfy', 'audio', 'closed', NULL, '2026-02-27 13:57:22', '2026-02-27 13:58:17'),
(176, 39, 'public', 'vivo', NULL, 'audio', 'live', NULL, '2026-02-27 16:22:05', '2026-02-27 16:22:05'),
(177, 38, 'public', 'sun', 'su8n', 'audio', 'closed', NULL, '2026-02-27 16:52:15', '2026-02-27 16:52:51'),
(178, 38, 'public', 'tjh', 'dhu', 'audio', 'closed', NULL, '2026-02-27 17:07:24', '2026-02-27 17:07:38'),
(179, 38, 'public', 'ydh', 'hxhx', 'audio', 'closed', NULL, '2026-02-27 19:54:52', '2026-02-27 19:55:11'),
(180, 8, 'public', 'hhhbj', 'yhhh', 'audio', 'closed', NULL, '2026-02-28 03:39:14', '2026-02-28 03:41:22'),
(181, 8, 'public', 'sumun', 'sumun', 'audio', 'closed', NULL, '2026-02-28 08:04:31', '2026-02-28 08:05:24'),
(182, 35, 'public', 'Akish', 'Akish', 'audio', 'closed', NULL, '2026-03-04 12:25:38', '2026-03-04 12:26:05'),
(183, 8, 'public', 'ghu', 'duny', 'audio', 'closed', NULL, '2026-03-04 12:27:56', '2026-03-04 12:28:18'),
(184, 35, 'public', 'akish', 'Live Stream', 'video', 'closed', NULL, '2026-03-04 12:40:32', '2026-03-04 12:41:04'),
(185, 8, 'public', 'sumun', 'sumun', 'audio', 'closed', NULL, '2026-03-04 13:02:10', '2026-03-04 13:04:39'),
(186, 8, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-03-04 13:05:02', '2026-03-04 13:06:11'),
(187, 28, 'public', 'ok', NULL, 'audio', 'closed', NULL, '2026-03-04 13:10:46', '2026-03-04 13:13:24'),
(188, 8, 'public', 'sumun', 'sumun', 'audio', 'closed', NULL, '2026-03-06 09:58:18', '2026-03-06 09:59:21'),
(189, 34, 'public', 'My First Room', 'General Talk', 'audio', 'closed', NULL, '2026-03-07 15:24:22', '2026-03-21 17:32:20'),
(190, 34, 'public', 'My First Room', 'General Talk', 'audio', 'closed', NULL, '2026-03-07 15:26:02', '2026-03-21 17:16:16'),
(191, 11, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-07 23:25:03', '2026-03-07 23:25:24'),
(192, 11, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-07 23:26:43', '2026-03-07 23:29:09'),
(193, 40, 'public', 'Akish', NULL, 'audio', 'closed', NULL, '2026-03-07 23:56:11', '2026-03-08 10:22:55'),
(194, 40, 'public', 'Gako', 'Live Stream', 'video', 'closed', NULL, '2026-03-07 23:58:11', '2026-03-08 10:21:44'),
(195, 11, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-03-08 03:13:06', '2026-03-08 03:24:21'),
(196, 11, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-03-08 03:13:43', '2026-03-08 03:17:23'),
(197, 11, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-08 03:33:29', '2026-03-08 07:51:15'),
(198, 40, 'public', 'Hiii', NULL, 'audio', 'closed', NULL, '2026-03-08 10:23:29', '2026-03-08 10:25:17'),
(199, 11, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-08 10:25:35', '2026-03-08 10:28:48'),
(200, 11, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-08 10:39:56', '2026-03-08 10:40:58'),
(201, 11, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-08 13:14:52', '2026-03-08 13:15:16'),
(202, 11, 'public', 'sumin', NULL, 'audio', 'closed', NULL, '2026-03-08 13:16:06', '2026-03-08 13:17:41'),
(203, 8, 'public', 'মরথণ', NULL, 'audio', 'closed', NULL, '2026-03-08 13:30:10', '2026-03-08 13:30:49'),
(204, 8, 'public', 'তবথভথ', NULL, 'audio', 'closed', NULL, '2026-03-08 13:31:11', '2026-03-08 13:36:57'),
(205, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-08 19:00:46', '2026-03-08 19:01:23'),
(206, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-08 19:23:03', '2026-03-08 19:23:15'),
(207, 41, 'public', 'new riad', NULL, 'audio', 'live', NULL, '2026-03-08 20:49:51', '2026-03-08 20:49:51'),
(208, 28, 'public', 'hihjh', NULL, 'audio', 'closed', NULL, '2026-03-08 21:20:43', '2026-03-08 21:21:17'),
(209, 28, 'public', 'bhhh', NULL, 'audio', 'closed', NULL, '2026-03-08 21:29:03', '2026-03-08 21:29:15'),
(210, 28, 'public', 'jjjj', NULL, 'audio', 'closed', NULL, '2026-03-08 21:35:40', '2026-03-08 21:35:55'),
(211, 28, 'public', 'হহ্নন', NULL, 'audio', 'closed', NULL, '2026-03-08 21:58:32', '2026-03-08 21:58:42'),
(212, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-08 23:05:10', '2026-03-08 23:06:31'),
(213, 40, 'public', 'Akib', 'Live Stream', 'video', 'closed', NULL, '2026-03-09 13:58:18', '2026-03-09 14:09:13'),
(214, 40, 'public', 'gggg', NULL, 'audio', 'closed', NULL, '2026-03-09 14:12:53', '2026-03-28 17:17:35'),
(215, 40, 'public', 'Djjj', 'Live Stream', 'video', 'closed', NULL, '2026-03-09 14:14:16', '2026-03-09 14:19:46'),
(216, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-09 16:18:40', '2026-03-09 16:19:49'),
(217, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-09 22:55:54', '2026-03-09 22:56:44'),
(218, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-10 22:50:51', '2026-03-10 22:51:31'),
(219, 28, 'private', 'bnnn', NULL, 'audio', 'closed', '$2y$10$fknLQusdHAytodQ/Gc7ToO.hhoOcC5/Woes49xM4.9asEycIpGF7W', '2026-03-11 09:05:56', '2026-03-11 09:06:24'),
(220, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-11 18:23:59', '2026-03-11 18:24:09'),
(221, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-11 18:24:46', '2026-03-11 18:25:39'),
(222, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-11 18:26:05', '2026-03-11 22:35:25'),
(223, 8, 'public', 'sumun', 'Live Stream', 'video', 'closed', NULL, '2026-03-11 22:36:19', '2026-03-11 22:36:23'),
(224, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-11 22:52:47', '2026-03-11 22:54:37'),
(225, 8, 'public', 'মযথতত', NULL, 'audio', 'closed', NULL, '2026-03-13 18:47:26', '2026-03-13 18:47:48'),
(226, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-15 05:50:50', '2026-03-15 05:53:00'),
(227, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-16 14:39:25', '2026-03-16 14:40:41'),
(228, 8, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-18 20:48:55', '2026-03-18 20:52:01'),
(229, 28, 'public', 'ijjj', NULL, 'audio', 'closed', NULL, '2026-03-20 00:00:39', '2026-03-20 00:02:23'),
(230, 28, 'public', 'nnn', NULL, 'audio', 'closed', NULL, '2026-03-20 20:07:38', '2026-03-20 20:08:26'),
(231, 28, 'public', 'bnn', NULL, 'audio', 'closed', NULL, '2026-03-20 21:07:27', '2026-03-20 21:07:54'),
(232, 28, 'public', 'jjjj', NULL, 'audio', 'closed', NULL, '2026-03-20 22:17:07', '2026-03-20 22:17:25'),
(233, 34, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-21 17:34:31', '2026-03-21 17:34:43'),
(234, 34, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-21 20:33:46', '2026-03-21 20:33:56'),
(235, 43, 'public', 'Djj', NULL, 'audio', 'closed', NULL, '2026-03-23 12:38:41', '2026-03-24 20:59:27'),
(236, 28, 'public', 'জ্জজ', NULL, 'audio', 'closed', NULL, '2026-03-24 10:22:21', '2026-03-24 10:23:21'),
(237, 28, 'public', 'মি.মি.', NULL, 'audio', 'closed', NULL, '2026-03-24 10:32:14', '2026-03-24 21:44:43'),
(238, 34, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-24 19:44:21', '2026-03-24 19:50:30'),
(239, 34, 'public', 'bhd', NULL, 'audio', 'closed', NULL, '2026-03-24 19:52:20', '2026-03-24 19:52:36'),
(240, 34, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-24 19:53:58', '2026-03-24 19:54:29'),
(241, 28, 'private', 'hhb', NULL, 'audio', 'closed', '$2y$10$4i4UagtoY4YDHebdVc9Xp.ekl3bipfrkoLOy3pTYiD.9HAjFLpdF2', '2026-03-26 20:29:53', '2026-03-26 20:30:51'),
(242, 34, 'public', 'sumun1', NULL, 'audio', 'closed', NULL, '2026-03-26 20:33:53', '2026-03-26 20:35:05'),
(243, 34, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-27 21:08:01', '2026-03-27 21:08:11'),
(244, 34, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-27 21:15:59', '2026-03-27 21:17:25'),
(245, 44, 'private', 'Akor', NULL, 'audio', 'closed', '$2y$10$NMLPFjBtEHxQr0xLg2MjEuSVyFSnvo1qeNS92IGB7iQU46razB/fe', '2026-03-27 21:17:18', '2026-03-27 21:18:14'),
(246, 34, 'private', 'sumun', NULL, 'audio', 'closed', '$2y$10$hoV5B0djxAfeeYOtjTlSHOe7Te5Q8CXMiqnFiLR/Ioa.06k3Nyb6G', '2026-03-27 21:18:12', '2026-03-27 21:25:46'),
(247, 34, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-28 09:40:40', '2026-03-28 09:41:21'),
(248, 34, 'public', 'sum7n', NULL, 'audio', 'closed', NULL, '2026-03-28 09:42:01', '2026-03-28 09:43:57'),
(249, 44, 'public', 'Home', NULL, 'audio', 'closed', NULL, '2026-03-28 12:07:15', '2026-03-28 12:09:29'),
(250, 44, 'public', 'Ashib', NULL, 'audio', 'closed', NULL, '2026-03-28 17:01:48', '2026-03-28 17:02:04'),
(251, 40, 'private', 'Hiaop', NULL, 'audio', 'closed', '$2y$10$UixmOF2t2/OjN3wBGo4Mxu/O6LorPPiHHdLD0Hcdyyz4cp3j6WC5O', '2026-03-29 09:49:26', '2026-03-29 18:46:12'),
(252, 34, 'public', 'sumun', NULL, 'audio', 'closed', NULL, '2026-03-29 19:44:26', '2026-03-29 19:46:18'),
(253, 44, 'public', 'ggg', NULL, 'audio', 'closed', NULL, '2026-03-30 15:50:03', '2026-03-30 17:34:48');

-- --------------------------------------------------------

--
-- Table structure for table `room_members`
--

CREATE TABLE `room_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `is_muted` tinyint(1) NOT NULL DEFAULT 0,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `room_members`
--

INSERT INTO `room_members` (`id`, `room_id`, `user_id`, `is_muted`, `joined_at`, `created_at`, `updated_at`) VALUES
(2, 2, 7, 0, '2026-01-21 16:42:06', '2026-01-21 16:42:06', '2026-01-21 16:42:06'),
(13, 2, 13, 0, '2026-01-25 08:23:38', '2026-01-25 08:23:38', '2026-01-25 08:23:38'),
(18, 2, 10, 0, '2026-01-25 11:21:26', '2026-01-25 11:21:26', '2026-01-25 11:21:26'),
(24, 2, 17, 0, '2026-01-25 12:50:11', '2026-01-25 12:50:11', '2026-01-25 12:50:11'),
(54, 39, 19, 0, '2026-01-25 18:17:20', '2026-01-25 18:17:20', '2026-01-25 18:17:20'),
(55, 39, 10, 0, '2026-01-26 15:08:06', '2026-01-26 15:08:06', '2026-01-26 15:08:06'),
(56, 40, 10, 0, '2026-01-26 15:08:58', '2026-01-26 15:08:58', '2026-01-26 15:08:58'),
(57, 40, 19, 0, '2026-01-26 15:09:10', '2026-01-26 15:09:10', '2026-01-26 15:09:10'),
(62, 40, 11, 0, '2026-01-26 23:47:02', '2026-01-26 23:47:02', '2026-01-26 23:47:02'),
(70, 46, 14, 0, '2026-01-27 05:35:45', '2026-01-27 05:35:45', '2026-01-27 05:35:45'),
(71, 46, 11, 0, '2026-01-27 05:36:05', '2026-01-27 05:36:05', '2026-01-27 05:36:05'),
(72, 2, 14, 0, '2026-01-27 05:44:09', '2026-01-27 05:44:09', '2026-01-27 05:44:09'),
(75, 46, 20, 0, '2026-01-27 05:46:57', '2026-01-27 05:46:57', '2026-01-27 05:46:57'),
(76, 2, 20, 0, '2026-01-27 05:47:36', '2026-01-27 05:47:36', '2026-01-27 05:47:36'),
(77, 47, 21, 0, '2026-01-27 10:07:27', '2026-01-27 10:07:27', '2026-01-27 10:07:27'),
(79, 46, 21, 0, '2026-01-27 10:25:43', '2026-01-27 10:25:43', '2026-01-27 10:25:43'),
(81, 47, 22, 0, '2026-01-27 10:27:57', '2026-01-27 10:27:57', '2026-01-27 10:27:57'),
(82, 49, 22, 0, '2026-01-27 10:43:04', '2026-01-27 10:43:04', '2026-01-27 10:43:04'),
(83, 49, 21, 0, '2026-01-27 10:43:13', '2026-01-27 10:43:13', '2026-01-27 10:43:13'),
(90, 2, 11, 0, '2026-01-28 09:28:57', '2026-01-28 09:28:57', '2026-01-28 09:28:57'),
(95, 47, 7, 0, '2026-01-29 17:24:24', '2026-01-29 17:24:24', '2026-01-29 17:24:24'),
(96, 49, 7, 0, '2026-01-29 17:24:52', '2026-01-29 17:24:52', '2026-01-29 17:24:52'),
(97, 46, 8, 0, '2026-01-30 00:48:23', '2026-01-30 00:48:23', '2026-01-30 00:48:23'),
(99, 47, 8, 0, '2026-01-30 00:49:01', '2026-01-30 00:49:01', '2026-01-30 00:49:01'),
(102, 40, 8, 0, '2026-01-30 00:52:43', '2026-01-30 00:52:43', '2026-01-30 00:52:43'),
(103, 49, 8, 0, '2026-01-30 01:05:47', '2026-01-30 01:05:47', '2026-01-30 01:05:47'),
(104, 55, 26, 0, '2026-01-30 03:22:08', '2026-01-30 03:22:08', '2026-01-30 03:22:08'),
(107, 49, 14, 0, '2026-01-30 13:00:49', '2026-01-30 13:00:49', '2026-01-30 13:00:49'),
(109, 55, 7, 0, '2026-01-30 14:18:30', '2026-01-30 14:18:30', '2026-01-30 14:18:30'),
(110, 39, 7, 0, '2026-01-30 14:18:54', '2026-01-30 14:18:54', '2026-01-30 14:18:54'),
(120, 63, 27, 0, '2026-01-31 17:30:52', '2026-01-31 17:30:52', '2026-01-31 17:30:52'),
(121, 63, 7, 0, '2026-01-31 17:31:10', '2026-01-31 17:31:10', '2026-01-31 17:31:10'),
(129, 67, 27, 0, '2026-01-31 18:05:51', '2026-01-31 18:05:51', '2026-01-31 18:05:51'),
(132, 63, 8, 0, '2026-02-01 01:57:45', '2026-02-01 01:57:45', '2026-02-01 01:57:45'),
(138, 63, 28, 0, '2026-02-01 10:57:23', '2026-02-01 10:57:24', '2026-02-01 10:57:24'),
(142, 55, 8, 0, '2026-02-04 14:09:25', '2026-02-04 14:09:25', '2026-02-04 14:09:25'),
(152, 39, 8, 0, '2026-02-05 10:23:53', '2026-02-05 10:23:53', '2026-02-05 10:23:53'),
(194, 108, 31, 0, '2026-02-14 05:13:02', '2026-02-14 05:13:02', '2026-02-14 05:13:02'),
(198, 108, 28, 0, '2026-02-14 05:31:39', '2026-02-14 05:31:39', '2026-02-14 05:31:39'),
(208, 49, 28, 0, '2026-02-14 16:22:58', '2026-02-14 16:22:58', '2026-02-14 16:22:58'),
(209, 67, 28, 0, '2026-02-14 16:38:43', '2026-02-14 16:38:43', '2026-02-14 16:38:43'),
(211, 108, 8, 0, '2026-02-16 15:44:21', '2026-02-16 15:44:21', '2026-02-16 15:44:21'),
(227, 40, 28, 0, '2026-02-18 13:48:08', '2026-02-18 13:48:08', '2026-02-18 13:48:08'),
(230, 2, 8, 0, '2026-02-18 21:23:54', '2026-02-18 21:23:54', '2026-02-18 21:23:54'),
(237, 2, 28, 0, '2026-02-19 15:18:14', '2026-02-19 15:18:14', '2026-02-19 15:18:14'),
(240, 47, 28, 0, '2026-02-22 14:05:38', '2026-02-22 14:05:38', '2026-02-22 14:05:38'),
(248, 63, 35, 0, '2026-02-22 16:28:04', '2026-02-22 16:28:04', '2026-02-22 16:28:04'),
(280, 108, 38, 0, '2026-02-25 08:10:27', '2026-02-25 08:10:27', '2026-02-25 08:10:27'),
(281, 46, 38, 0, '2026-02-25 08:11:37', '2026-02-25 08:11:37', '2026-02-25 08:11:37'),
(295, 55, 38, 0, '2026-02-26 21:53:12', '2026-02-26 21:53:12', '2026-02-26 21:53:12'),
(296, 63, 38, 0, '2026-02-26 21:53:22', '2026-02-26 21:53:22', '2026-02-26 21:53:22'),
(297, 47, 38, 0, '2026-02-26 21:53:30', '2026-02-26 21:53:30', '2026-02-26 21:53:30'),
(298, 49, 38, 0, '2026-02-26 21:53:57', '2026-02-26 21:53:57', '2026-02-26 21:53:57'),
(299, 2, 38, 0, '2026-02-26 21:54:32', '2026-02-26 21:54:32', '2026-02-26 21:54:32'),
(300, 40, 38, 0, '2026-02-26 21:54:51', '2026-02-26 21:54:51', '2026-02-26 21:54:51'),
(303, 176, 39, 0, '2026-02-27 16:22:05', '2026-02-27 16:22:05', '2026-02-27 16:22:05'),
(304, 176, 28, 1, '2026-02-27 16:22:23', '2026-02-27 16:22:23', '2026-02-27 16:23:46'),
(308, 67, 38, 0, '2026-02-27 19:56:01', '2026-02-27 19:56:01', '2026-02-27 19:56:01'),
(309, 176, 38, 0, '2026-02-27 19:59:06', '2026-02-27 19:59:06', '2026-02-27 19:59:06'),
(312, 176, 8, 0, '2026-03-01 17:02:34', '2026-03-01 17:02:34', '2026-03-01 17:02:34'),
(313, 108, 35, 0, '2026-03-04 12:23:53', '2026-03-04 12:23:53', '2026-03-04 12:23:53'),
(334, 67, 40, 0, '2026-03-08 00:03:33', '2026-03-08 00:03:33', '2026-03-08 00:03:33'),
(338, 39, 11, 0, '2026-03-08 03:28:02', '2026-03-08 03:28:02', '2026-03-08 03:28:02'),
(341, 108, 11, 0, '2026-03-08 10:19:58', '2026-03-08 10:19:58', '2026-03-08 10:19:58'),
(344, 176, 11, 0, '2026-03-08 10:24:08', '2026-03-08 10:24:08', '2026-03-08 10:24:08'),
(354, 207, 41, 0, '2026-03-08 20:49:51', '2026-03-08 20:49:51', '2026-03-08 20:49:51'),
(361, 207, 8, 0, '2026-03-09 08:14:36', '2026-03-09 08:14:36', '2026-03-09 08:14:36'),
(366, 67, 8, 0, '2026-03-09 17:17:04', '2026-03-09 17:17:04', '2026-03-09 17:17:04'),
(367, 67, 8, 0, '2026-03-09 17:17:04', '2026-03-09 17:17:04', '2026-03-09 17:17:04'),
(372, 207, 28, 0, '2026-03-11 09:34:51', '2026-03-11 09:34:51', '2026-03-11 09:34:51'),
(387, 108, 34, 0, '2026-03-21 17:46:08', '2026-03-21 17:46:08', '2026-03-21 17:46:08'),
(388, 176, 34, 0, '2026-03-21 17:46:53', '2026-03-21 17:46:53', '2026-03-21 17:46:53'),
(389, 49, 34, 0, '2026-03-21 17:47:15', '2026-03-21 17:47:15', '2026-03-21 17:47:15'),
(395, 2, 34, 0, '2026-03-24 10:29:47', '2026-03-24 10:29:47', '2026-03-24 10:29:47'),
(405, 63, 34, 0, '2026-03-26 23:05:24', '2026-03-26 23:05:24', '2026-03-26 23:05:24'),
(406, 67, 34, 0, '2026-03-27 20:05:06', '2026-03-27 20:05:06', '2026-03-27 20:05:06'),
(412, 207, 44, 0, '2026-03-27 21:23:04', '2026-03-27 21:23:04', '2026-03-27 21:23:04'),
(418, 207, 34, 0, '2026-03-29 13:19:32', '2026-03-29 13:19:32', '2026-03-29 13:19:32'),
(419, 207, 40, 0, '2026-03-29 18:42:35', '2026-03-29 18:42:35', '2026-03-29 18:42:35');

-- --------------------------------------------------------

--
-- Table structure for table `special_frames`
--

CREATE TABLE `special_frames` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vip_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `special_frames`
--

INSERT INTO `special_frames` (`id`, `vip_id`, `image`, `created_at`, `updated_at`) VALUES
(5, 5, 'frame/1772772527_69aa5caf15241.svga', '2026-02-14 10:32:37', '2026-03-06 10:48:47'),
(6, 7, 'frame/1772772466_69aa5c729fcb4.svga', '2026-03-05 12:57:49', '2026-03-06 10:47:46'),
(7, 12, 'frame/1772722579_69a999935932c.svga', '2026-03-05 20:56:19', '2026-03-05 20:56:19'),
(8, 11, 'frame/1772771913_69aa5a496778e.svga', '2026-03-06 10:38:33', '2026-03-06 10:38:33'),
(9, 10, 'frame/1772772009_69aa5aa9e5322.svga', '2026-03-06 10:40:09', '2026-03-06 10:40:09'),
(10, 9, 'frame/1772772147_69aa5b33b1acc.svga', '2026-03-06 10:42:27', '2026-03-06 10:42:27'),
(11, 8, 'frame/1772772207_69aa5b6f87584.svga', '2026-03-06 10:43:27', '2026-03-06 10:43:27');

-- --------------------------------------------------------

--
-- Table structure for table `special_gifts`
--

CREATE TABLE `special_gifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vip_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `special_gifts`
--

INSERT INTO `special_gifts` (`id`, `vip_id`, `image`, `status`, `created_at`, `updated_at`) VALUES
(16, 12, 'gift_images/1774027912_69bd8488908a1.svga', 'active', '2026-03-20 23:31:52', '2026-03-20 23:31:52'),
(23, 11, 'gift_images/1774029075_69bd89132242e.svga', 'active', '2026-03-20 23:51:15', '2026-03-20 23:51:15'),
(25, 10, 'gift_images/1774099324_69be9b7c58e2e.svga', 'active', '2026-03-21 19:22:04', '2026-03-21 19:22:04'),
(28, 9, 'gift_images/1774099676_69be9cdc8791e.svga', 'active', '2026-03-21 19:27:56', '2026-03-21 19:27:56'),
(29, 8, 'gift_images/1774100043_69be9e4b953b6.svga', 'active', '2026-03-21 19:34:03', '2026-03-21 19:34:03'),
(30, 7, 'gift_images/1774100291_69be9f432cea0.svga', 'active', '2026-03-21 19:38:11', '2026-03-21 19:38:11'),
(31, 5, 'gift_images/1774100494_69bea00e26177.svga', 'active', '2026-03-21 19:41:34', '2026-03-21 19:41:34');

-- --------------------------------------------------------

--
-- Table structure for table `special_users`
--

CREATE TABLE `special_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(20) NOT NULL,
  `coin_threshold` varchar(20) NOT NULL,
  `vip_icon` varchar(120) NOT NULL,
  `vip_image` varchar(120) NOT NULL,
  `validity` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `special_users`
--

INSERT INTO `special_users` (`id`, `name`, `coin_threshold`, `vip_icon`, `vip_image`, `validity`, `created_at`, `updated_at`) VALUES
(5, 'VIP7', '10000000', 'vip/icons/1774073666_69be374249d9d.svga', 'vip/images/1774073561_69be36d9759ff.svga', '90', '2026-02-14 10:26:33', '2026-03-21 12:14:26'),
(7, 'VIP6', '8000000', 'vip/icons/1774073308_69be35dc2f35e.svga', 'vip/images/1774073397_69be3635597dc.svga', '30', '2026-03-05 12:57:49', '2026-03-21 12:09:57'),
(8, 'VIP5', '6000000', 'vip/icons/1774073153_69be354197daf.svga', 'vip/images/1774073019_69be34bbe6347.svga', '30', '2026-03-05 13:00:37', '2026-03-21 12:05:53'),
(9, 'VIP4', '4000000', 'vip/icons/1774071021_69be2ced2ea99.svga', 'vip/images/1774072219_69be319bed06a.svga', '30', '2026-03-05 13:01:39', '2026-03-21 11:50:19'),
(10, 'VIP3', '2000000', 'vip/icons/1774029815_69bd8bf7661ff.svga', 'vip/images/1774029312_69bd8a0083b49.svga', '30', '2026-03-05 13:02:27', '2026-03-21 00:03:35'),
(11, 'VIP2', '1000000', 'vip/icons/1774022810_69bd709a1a310.svga', 'vip/images/1774028165_69bd8585a8b16.svga', '30', '2026-03-05 13:03:20', '2026-03-20 23:36:05'),
(12, 'VIP1', '5000', 'vip/icons/1774025080_69bd7978d26d2.svga', 'vip/images/1774025466_69bd7afa0538e.png', '30', '2026-03-05 13:04:22', '2026-03-20 22:51:06');

-- --------------------------------------------------------

--
-- Table structure for table `splash_banners`
--

CREATE TABLE `splash_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `link_url` varchar(100) DEFAULT NULL,
  `image` varchar(80) DEFAULT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `added_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `splash_banners`
--

INSERT INTO `splash_banners` (`id`, `link_url`, `image`, `status`, `added_id`, `created_at`, `updated_at`) VALUES
(1, 'https://www.google.com/', 'splash_banners/1771249772_6993206c60ed6.jpg', 'active', NULL, '2026-01-11 12:39:04', '2026-02-16 13:49:32'),
(3, 'https://www.google.com/', 'splash_banners/1774619720_69c68c4887c7b.png', 'active', 34, '2026-03-27 19:55:20', '2026-03-27 19:55:58'),
(4, 'https://www.google.com/', 'splash_banners/1774619807_69c68c9fdb044.png', 'active', 34, '2026-03-27 19:56:47', '2026-03-27 19:56:47');

-- --------------------------------------------------------

--
-- Table structure for table `supports`
--

CREATE TABLE `supports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `subheading` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `phone_number2` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `whatsapp_number2` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supports`
--

INSERT INTO `supports` (`id`, `heading`, `subheading`, `phone_number`, `phone_number2`, `whatsapp_number`, `whatsapp_number2`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Contact For Any Issue', 'We are Available 24/7 for your support', NULL, NULL, NULL, NULL, 'pinkyuelive@gmail.com', '2026-03-07 16:24:37', '2026-03-21 23:02:52');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `title`, `image`, `created_at`, `updated_at`) VALUES
(10, 'OFFICIAL', 'tag/1773586258_69b6c75225590.png', '2026-02-15 03:24:42', '2026-03-15 20:50:58'),
(11, 'MANAGER', 'tag/1773588945_69b6d1d1046f1.png', '2026-02-15 03:25:02', '2026-03-15 21:35:45'),
(12, 'Reseller', 'tag/1773586198_69b6c7163ec0f.png', '2026-02-15 03:26:43', '2026-03-15 20:59:21'),
(15, 'ADMIN', 'tag/1773585996_69b6c64c07706.png', '2026-02-15 03:30:09', '2026-03-15 20:46:36'),
(16, 'AGENCY', 'tag/1773586086_69b6c6a6ad4d1.png', '2026-02-15 03:32:14', '2026-03-15 20:48:06'),
(19, 'HOST', 'tag/1773588059_69b6ce5bb3645.png', '2026-02-15 03:34:01', '2026-03-15 21:20:59'),
(20, 'SUPER ADMIN', 'tag/1773585884_69b6c5dca3150.png', '2026-03-07 17:17:53', '2026-03-15 20:44:44'),
(21, 'Verified', 'tag/1773671345_69b813b1b664b.png', '2026-03-16 20:29:05', '2026-03-16 20:29:05'),
(22, 'Gold Verified', 'tag/1773671361_69b813c11c8c1.png', '2026-03-16 20:29:21', '2026-03-16 20:29:21');

-- --------------------------------------------------------

--
-- Table structure for table `themes`
--

CREATE TABLE `themes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `theme_name` varchar(30) NOT NULL,
  `coins` varchar(255) NOT NULL,
  `validity_type` varchar(40) NOT NULL,
  `validity` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `status` enum('active','deactivated') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `themes`
--

INSERT INTO `themes` (`id`, `theme_name`, `coins`, `validity_type`, `validity`, `image`, `status`, `created_at`, `updated_at`) VALUES
(10, 'Jade Combs', '91', 'Days', '21', 'theme/1774168377_69bfa939e8d3f.jpg', 'active', '2026-02-15 00:28:37', '2026-03-22 14:32:57'),
(11, 'R', '100000', 'Months', '30', 'theme/1773645295_69b7adefe16d9.svga', 'active', '2026-02-16 12:34:40', '2026-03-16 13:14:55'),
(12, 'svga', '00', 'Months', '30', 'theme/1773468864_69b4fcc0e77c3.gif', 'active', '2026-02-16 16:29:53', '2026-03-14 12:14:24'),
(15, 'Ramadan', '0', 'Months', '30', 'theme/1774168345_69bfa919d1250.jpg', 'active', '2026-02-17 13:50:39', '2026-03-22 14:32:25'),
(16, 'V', '0', 'Months', '30', 'theme/1774168400_69bfa950ef9ad.jpg', 'active', '2026-02-17 13:51:18', '2026-03-22 14:33:20'),
(21, 'S', '0', 'Months', '30', 'theme/1773231753_69b15e8971b2d.gif', 'active', '2026-03-11 18:22:33', '2026-03-11 18:22:33'),
(22, 'India', '100000', 'Months', '30', 'theme/1773408925_69b4129da3c65.gif', 'active', '2026-03-13 19:35:25', '2026-03-13 19:35:25');

-- --------------------------------------------------------

--
-- Table structure for table `unique_numbers`
--

CREATE TABLE `unique_numbers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unique_number` varchar(30) NOT NULL,
  `coin_value` bigint(20) UNSIGNED NOT NULL,
  `validity_type` enum('Day','Week','Month','Year','Permanent') NOT NULL,
  `validity` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unique_numbers`
--

INSERT INTO `unique_numbers` (`id`, `unique_number`, `coin_value`, `validity_type`, `validity`, `created_at`, `updated_at`) VALUES
(4, '7777', 500000, 'Day', '30', '2026-01-28 08:24:28', '2026-03-18 22:24:42'),
(5, '9999', 500000, 'Day', '30', '2026-01-28 08:43:21', '2026-03-18 22:24:35'),
(6, '1111', 500000, 'Day', '30', '2026-01-28 08:43:47', '2026-03-18 22:24:29'),
(7, '8888', 50000, 'Day', '30', '2026-02-02 05:11:42', '2026-03-18 22:24:22'),
(8, '2026', 500000, 'Day', '30', '2026-02-02 05:12:00', '2026-03-18 22:24:17'),
(9, '2222', 500000, 'Day', '30', '2026-02-17 06:58:18', '2026-03-18 22:24:09'),
(10, '8080', 500000, 'Day', '30', '2026-02-20 15:31:14', '2026-03-18 22:24:03'),
(11, '4747', 500000, 'Day', '30', '2026-02-20 15:31:37', '2026-03-18 22:23:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bio` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `logo` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `commission` varchar(20) DEFAULT NULL,
  `user_type` enum('Normal','VIP','VVIP') DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `unique_id` varchar(50) DEFAULT NULL,
  `follower` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `following` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `coin` varchar(200) DEFAULT NULL,
  `coin_spent` varchar(200) DEFAULT NULL,
  `point` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `earning` decimal(12,2) NOT NULL DEFAULT 0.00,
  `host_earning` decimal(12,2) NOT NULL DEFAULT 0.00,
  `last_login` timestamp NULL DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `device` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive','deactivated','terminated','approved','pending','cancel') NOT NULL DEFAULT 'active',
  `agency_id` bigint(20) UNSIGNED DEFAULT NULL,
  `host_id` bigint(20) UNSIGNED DEFAULT NULL,
  `block` tinyint(1) NOT NULL DEFAULT 0,
  `agency` varchar(255) DEFAULT NULL,
  `host` varchar(255) DEFAULT NULL,
  `frame_id` bigint(20) DEFAULT NULL,
  `ride_id` bigint(20) DEFAULT NULL,
  `theme_id` bigint(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `profile_hide` tinyint(1) DEFAULT 0,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone_number`, `user_name`, `photo`, `bio`, `dob`, `logo`, `description`, `commission`, `user_type`, `gender`, `country`, `unique_id`, `follower`, `following`, `coin`, `coin_spent`, `point`, `earning`, `host_earning`, `last_login`, `ip`, `device`, `status`, `agency_id`, `host_id`, `block`, `agency`, `host`, `frame_id`, `ride_id`, `theme_id`, `email_verified_at`, `profile_hide`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Admin User', 'admin@example.com', '0172468210', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Normal', NULL, NULL, NULL, 0, 0, '200000', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$Xbo9NHwenJnuSVJrWStB4.cNVgcdUGWZ3Sw2Z9y8q/R6WIftJ18EO', 'ukAbinexrPpIoJipelMVco49D8NzSRpXvuK54wNv2c1b7HLnjheDgqiS7KeK', '2026-01-10 20:51:05', '2026-02-18 15:04:10'),
(3, 'Manager User', 'manager@example.com', '8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$PsDVOZ84swiC59oaKFmofOYJgxKnFd7yVI5bSlKvQ/eQZbaj6QMrW', NULL, '2026-01-10 20:51:05', '2026-02-19 00:06:05'),
(5, NULL, 'owner@example.com', 'msumun283@gmail.com', NULL, NULL, NULL, NULL, 'logo/1768229910_69650c169d392.jpeg', 'dfdfd', '8', 'Normal', NULL, NULL, 'AG-69650C1679E28', 0, 0, '5500', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, 'cvcdv', NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$4SpWq6aSOy6zkdYtJofT7uTEezptkLNL96zll7FQhSxf7jks5efUy', NULL, '2026-01-10 20:51:05', '2026-02-24 21:55:47'),
(6, NULL, 'terraitzone@gmail.com', '5464564', NULL, NULL, NULL, NULL, NULL, NULL, '15', 'Normal', NULL, 'AL', 'AG-69836E1EA58B7', 0, 0, '50', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, 'User', NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$oOkCrKybn0VtQEiybe0SJO2g52nGNUEKEQGAVDpO2HbS2eL4Awipi', NULL, '2026-01-10 20:51:05', '2026-03-15 05:54:58'),
(7, 'Sumon Saheb', 'testuser@gmail.com', NULL, NULL, 'profile/1768844266_696e6bea47685.jpg', 'This is my Official Profile', '1995-06-11', NULL, NULL, NULL, NULL, 'Male', 'UK', NULL, 0, 0, '49856220', '195480', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, 3, NULL, 5, NULL, 0, '$2y$10$h437GAUj.9flfZMYeaX0eeEWCP/YRATsf2.K5QLNLCFc/L2WB1wJy', NULL, '2026-01-18 20:46:40', '2026-02-01 16:06:03'),
(8, 'HUANG XINXIN', 'msumun2831@gmail.com', '01531952395', NULL, 'profile/1773247727_69b19cef48bb9.jpg', 'Mr. TANZIL.', '2008-01-01', NULL, NULL, NULL, 'Normal', 'Male', '🇧🇩 Bangladesh', '8', 0, 0, '4857950', '5860842', 0, 0.00, 0.00, NULL, NULL, NULL, 'deactivated', NULL, NULL, 0, NULL, NULL, 54, NULL, 6, NULL, 0, '$2y$10$i7UDHk5fkeJoEUAFVRMJHeBAvhuPs5GXMhOPCavXP58PKvPA5k5dC', '1WuIReoy9ko8vZOCaSOPyD1YTLBMalx6uBaTEg9IHYLMa0q7Tk1DGhNpAS6e', '2026-01-19 23:47:10', '2026-03-15 05:54:58'),
(9, 'Test User', 'testuser1@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '50', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$fXeyvarHtlFBaZP64mNN9uP2g5N2ccNPp5p1fU/KgZwAndGvMj0sm', NULL, '2026-01-20 10:51:45', '2026-02-13 12:27:41'),
(10, 'Test User-2', 'testuser2@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '6500', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2a$12$NKlw0/4C5Io31Jn..XwvUuZLcUCy0R0E5BYJRjzw8BrvnpRekx3DC', NULL, '2026-01-23 15:43:35', '2026-01-28 17:32:36'),
(11, 'sumun', 'etaee37@gmail.com', NULL, NULL, 'profile/1772918316_69ac962cac426.jpg', 'Hey there! I\'m new here 👋', '2001-01-01', NULL, NULL, NULL, 'Normal', 'Other', '🇲🇾 Malaysia', NULL, 0, 0, '2430000', '2000000', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$kDvFz/qeV8z/nAIC6upd7e5e38qg4tOC0S/cN8dCJXJivH6bmwLUK', NULL, '2026-01-23 23:34:33', '2026-03-12 05:54:37'),
(12, 'kk', 'test1@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$jIVWm1wmzy5Y3GxmgnE46.1HpL6CZwpjGFmust8scPnC21ZiK927K', NULL, '2026-01-24 05:22:54', '2026-01-24 05:22:54'),
(13, 'kk', 'kk@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '100', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$sMp0pTKUOEUv/CsBnWLP0efMbksUhgmdqFVYmqgNSh84b6MflNrCK', NULL, '2026-01-24 05:23:44', '2026-02-13 13:49:41'),
(14, 'Kamal', 'mdkamal920727@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$Ilslk6oU2jjRwecr2xj9aODci6XLV1mZpzjvKGvahfA9xfvycxYlG', NULL, '2026-01-24 14:27:57', '2026-01-24 14:27:57'),
(15, 'অশিক্ষিত', 'sumun202@gmial.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$qb/Q/YAnQVCEEzxLdKc98O/rBNU/felQ5YAr51AxuaubTbjKIkl0y', NULL, '2026-01-24 16:00:47', '2026-01-24 16:00:47'),
(16, 'user3', 'user3@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$czb7Q657Xzp3Z1IhvnWhVOYBJduNgU99SvLLCqVuyWqO/UBuhiF5y', NULL, '2026-01-25 11:31:52', '2026-01-25 11:31:52'),
(17, 'user2', 'user2@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$IJLEXZCY/nh/hRohAXI11exawrv/AJ01n0LxHVKkAXPvUwa5o6mgq', NULL, '2026-01-25 12:49:35', '2026-01-25 12:49:35'),
(18, 'Test User', 'user4@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$9WepmigvQYOodit8HwmJG.lS0tTMpZU7cbPEcNUz1XrjuE2Vxxp/u', NULL, '2026-01-25 16:12:41', '2026-01-25 16:12:41'),
(19, 'NT', 'newtest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$vCRa2LIxCW7CcJ7f8HyhaO9tazWyfAQFE6e1DKgqqFj0iHzvRoo/u', NULL, '2026-01-25 16:47:16', '2026-01-25 16:47:16'),
(20, 'বান্টু', 'abal0202@gmial.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '0', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$VoQevrOPLMLsvmBQxwWxFucI0c891sYMz/IVnNbOOCwACmJsNaU6q', NULL, '2026-01-27 05:37:56', '2026-01-27 05:37:56'),
(21, 'user5', 'user5@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '132080', '700', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$7VlJh68mjKnzP/asJFENSuY.UnSF/SgfTf.IT1HCrixZ9QPPC9R.W', NULL, '2026-01-27 09:59:55', '2026-01-28 18:12:20'),
(22, 'test6', 'test6@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '3200', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$ZtXj7cEUHvrE/mTBWy/T2eJFXQIPvz8l1RvWuGjlI0nq.Q4BH1w1e', NULL, '2026-01-27 10:08:35', '2026-01-28 18:07:44'),
(23, 'Test User', 'testuser10@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$gaHjQmkBE4OkOEsS/M7M/uzNbWTiV/8eQmzwH1PP8vULBqtl/Lt8y', NULL, '2026-01-28 04:53:24', '2026-01-28 04:53:24'),
(24, 'user17', 'user17@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$pRPoFFGbdVM5lsTfCQrIvuuFhm46Uw4U4nmIfq7qwaOJWf7yxMgLS', NULL, '2026-01-28 04:55:53', '2026-01-28 04:55:53'),
(25, 'Test User', 'testuser11@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Normal', NULL, NULL, NULL, 0, 0, '100000', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$5kBGO7pddFIkYTTgSzQmP.HMNfAqLk/9q/6MnzJfTR7m6/g3jakyG', NULL, '2026-01-28 08:39:14', '2026-02-13 13:04:20'),
(26, 'Ratul', 'beneficialwallet@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$S4X67DBQerrYzGEsP89tjORibvXqjehBB6BleF6OafchPxiS/vrfK', NULL, '2026-01-30 03:19:13', '2026-01-30 03:19:13'),
(27, 'riad', 'riad@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '2000', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$YnLo7O47EHmG.f5YP/bCd.4KXs7FDzUBznjbd7Fvq/81Egqq.2lUq', NULL, '2026-01-31 17:26:18', '2026-01-31 18:03:41'),
(28, 'walton', 'walton@gmail.com', 'walton@gmail.com', NULL, 'profile/1771399409_699568f19a0bf.png', 'Hey there! I\'m new here.', '1990-01-01', NULL, NULL, NULL, 'Normal', 'Male', '🇦🇹 Austria', '10', 0, 0, '704912704', '681027', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$ZTG7Hi7Hi60T7YoQ8M2FkuHV97HzpSVajDlDS9693I7HjDCvotO2a', NULL, '2026-02-01 10:53:54', '2026-03-26 20:00:17'),
(29, 'Master Agency', 'sumunvlogs7@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '50', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$fmLufsbGBpEeH3jbC64LGul1wcYCbhO.7yUUyRUNftBRt.GfcfeF6', NULL, '2026-02-06 09:49:37', '2026-02-19 13:50:40'),
(30, 'Adnan', 'ratul65@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$1ECcHhXUtxaSZ/x5tqoEaeaVXb.4FhOGZWfUSiLKngBJ.AKhZ8eX2', NULL, '2026-02-11 04:44:53', '2026-02-11 04:44:53'),
(31, 'Babu', 'akash7654@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Normal', NULL, NULL, NULL, 0, 0, '100', '100000', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$.d5.sw6QEM.4zj6GylV5oegw12zyG85qBQQgdBiswCoLQ9YklwokW', NULL, '2026-02-11 04:51:25', '2026-02-18 11:06:25'),
(32, 'Ratul', 'ratul@gmail.com', NULL, NULL, 'profile/1771392802_69954f2260d05.jpg', 'welcome', '2001-01-01', NULL, NULL, NULL, 'Normal', 'Male', '🇧🇩 Bangladesh', NULL, 0, 0, '5505000', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$PEBc.geMkzz22yMBzcnEPOX3m1aVvJcmoZV7Wud3PJG6C8H74t/yG', NULL, '2026-02-18 11:28:10', '2026-02-22 10:17:41'),
(33, 'Ratul', 'babu5324@gmail.com', 'ID 40', NULL, NULL, 'welcome', '1997-01-01', NULL, NULL, NULL, 'Normal', 'Male', '🇧🇩 Bangladesh', NULL, 0, 0, '0', '100000', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$BYkS1W0d9bslNPLQArhQfe0CV3NOK/2wE13bfyZCnHT/ul3BlIQOC', NULL, '2026-02-18 12:08:36', '2026-03-21 18:39:31'),
(34, 'SuperAdmin', 'msumun283@gmail.com', NULL, NULL, 'profile/1774582874_69c5fc5a8a51a.png', 'Hey there! I\'m new here 👋', '2001-01-01', NULL, NULL, NULL, 'Normal', 'Male', '🇲🇾 Malaysia', NULL, 0, 0, '703912204', '1971500', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$PZRSliv2Zola1GpylfnkC.eC8XgXutBLFqscqruKGo4E0PM.Lps/K', 'Qq3KaqS4p0Ly3AKhLI5nURzKpyGzT1FVAciqwbzaFym2PzJF2aiaQwr4AnwS', '2026-02-21 23:49:41', '2026-03-30 21:11:36'),
(35, 'Ratul', 'ratulhasan5335@gmail.com', NULL, NULL, 'profile/1771778397_699b315d5b303.jpg', 'welcome 💗', '2001-01-01', NULL, NULL, NULL, 'Normal', 'Female', '🇧🇩 Bangladesh', '6', 0, 0, '495199885', '4800115', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$RjT5AOKIJWPkaiga29Bog.l.vHMAVTPVJ8HGgrAVPszzn0zTEBb3S', NULL, '2026-02-22 16:01:14', '2026-02-22 22:41:29'),
(36, '能参与打榜', 'm3290556@gmali.com', '01531952399', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '1180', NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$/XVJVhiQsU0MgnuxtR3Xz.N9VSZWa4JMDIxaa8Gc1BcsOWATjjHsG', NULL, '2026-02-23 08:14:51', '2026-03-11 20:26:24'),
(38, 'su', 'sumunvlogs8@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Normal', NULL, NULL, NULL, 0, 0, '9999500', '400005', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$lzNg3UXZaynIzCVJNV7nBOId92s8KZR5jHnCdqS2vJah4gMwdT26K', NULL, '2026-02-24 21:46:31', '2026-02-27 19:58:33'),
(39, 'vivo', 'vivo@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$7DS3y2KehbNUWz5urIZxF.P0/eoQrBZBDrZObN2UGuqAqF.v8tBeC', NULL, '2026-02-27 16:18:53', '2026-02-27 16:18:53'),
(40, 'Ratul', 'ratulvai5353@gmail.com', NULL, NULL, 'profile/1773043780_69ae80445d70a.jpg', 'welcome🫠', '2001-01-01', NULL, NULL, NULL, 'Normal', 'Male', '🇧🇩 Bangladesh', NULL, 0, 0, '102000', '800100', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$XNjx1SYyoqzLhlHlCsbpj.siQAA1/jFDTvsiyy8Ex7.F1Rii41Syy', NULL, '2026-03-07 23:45:29', '2026-03-30 17:28:48'),
(41, 'walton2', 'riadrayhan111@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, NULL, NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$E0WePqSD0uo9..ni8JCzSOCFn2.WMUZ3lQNeuZgx51UPffncD8c5K', '7IoLaHsop5hchE8M6FU4qCqNSLHHuLHYDEzCSqDwAQMmT3eniw3mFFf0OjYo', '2026-03-08 20:49:15', '2026-03-08 20:51:57'),
(42, 'MY user', 'my1@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Male', NULL, NULL, 0, 0, NULL, NULL, 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$zrJXobSFccoa1kwvil73uu0KSg0DH7bOhKDwv959/H67iymLQFXMq', NULL, '2026-03-18 15:53:44', '2026-03-18 15:53:44'),
(43, 'Galib', 'galib6543@gmail.com', NULL, NULL, 'profile/1774095885_69be8e0dc946d.jpg', 'Hey there! I\'m new here 👋', '2001-01-01', NULL, NULL, NULL, 'Normal', NULL, '🇧🇩 Bangladesh', NULL, 0, 0, '90000', '20000', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$EshivY4CD.B/bPuCJ0VlMOsg6rUgk7Mq0wNgQ0o2VtNLqEHZFNQZe', NULL, '2026-03-21 18:00:06', '2026-03-22 20:22:18'),
(44, 'Babai', 'babai1212@gmail.com', NULL, NULL, 'profile/1774624230_69c69de65a4ca.jpg', 'welcome', '1995-01-01', NULL, NULL, NULL, NULL, 'Male', '🇧🇩 Bangladesh', '5', 0, 0, '498289900', '1710100', 0, 0.00, 0.00, NULL, NULL, NULL, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$T6lzZ0KQflMtZGjy3duYHe6EcsrRd9vCSV0c/trgUHEc0SpzFJ91a', NULL, '2026-03-27 21:09:00', '2026-03-30 17:28:48');

-- --------------------------------------------------------

--
-- Table structure for table `user_badges`
--

CREATE TABLE `user_badges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `badge_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_badges`
--

INSERT INTO `user_badges` (`id`, `badge_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 2, 7, '2026-01-27 19:35:17', '2026-01-27 19:35:17');

-- --------------------------------------------------------

--
-- Table structure for table `user_follows`
--

CREATE TABLE `user_follows` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `follower_id` bigint(20) UNSIGNED NOT NULL,
  `following_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_follows`
--

INSERT INTO `user_follows` (`id`, `follower_id`, `following_id`, `created_at`, `updated_at`) VALUES
(7, 10, 9, '2026-01-23 16:30:24', '2026-01-23 16:30:24'),
(8, 7, 10, '2026-01-23 17:36:56', '2026-01-23 17:36:56'),
(9, 11, 6, '2026-01-24 04:27:47', '2026-01-24 04:27:47'),
(10, 11, 5, '2026-01-24 14:39:31', '2026-01-24 14:39:31'),
(11, 11, 14, '2026-01-24 14:39:51', '2026-01-24 14:39:51'),
(12, 13, 15, '2026-01-24 18:48:08', '2026-01-24 18:48:08'),
(13, 11, 15, '2026-01-25 07:38:17', '2026-01-25 07:38:17'),
(14, 10, 16, '2026-01-25 11:34:23', '2026-01-25 11:34:23'),
(15, 11, 16, '2026-01-25 11:37:18', '2026-01-25 11:37:18'),
(16, 11, 19, '2026-01-26 23:51:47', '2026-01-26 23:51:47'),
(17, 22, 24, '2026-01-28 17:14:10', '2026-01-28 17:14:10'),
(18, 8, 25, '2026-01-30 01:41:54', '2026-01-30 01:41:54'),
(19, 7, 21, '2026-01-31 17:19:10', '2026-01-31 17:19:10'),
(20, 7, 22, '2026-01-31 17:19:15', '2026-01-31 17:19:15'),
(21, 7, 23, '2026-01-31 17:19:18', '2026-01-31 17:19:18'),
(22, 7, 27, '2026-01-31 17:34:43', '2026-01-31 17:34:43'),
(23, 8, 9, '2026-02-04 12:17:55', '2026-02-04 12:17:55'),
(24, 8, 15, '2026-02-04 12:18:22', '2026-02-04 12:18:22'),
(25, 8, 10, '2026-02-04 12:18:25', '2026-02-04 12:18:25'),
(26, 8, 14, '2026-02-08 04:28:17', '2026-02-08 04:28:17'),
(27, 8, 31, '2026-02-11 05:14:25', '2026-02-11 05:14:25'),
(28, 28, 26, '2026-02-16 09:20:24', '2026-02-16 09:20:24'),
(29, 8, 17, '2026-02-18 21:33:02', '2026-02-18 21:33:02'),
(30, 8, 32, '2026-02-21 22:16:20', '2026-02-21 22:16:20'),
(31, 35, 34, '2026-02-22 16:17:21', '2026-02-22 16:17:21'),
(32, 8, 35, '2026-02-22 18:23:49', '2026-02-22 18:23:49'),
(33, 35, 8, '2026-02-22 20:52:57', '2026-02-22 20:52:57'),
(35, 38, 12, '2026-02-26 21:55:50', '2026-02-26 21:55:50'),
(36, 38, 8, '2026-02-26 21:56:08', '2026-02-26 21:56:08'),
(37, 39, 28, '2026-02-27 16:20:31', '2026-02-27 16:20:31'),
(38, 28, 39, '2026-02-28 13:38:30', '2026-02-28 13:38:30'),
(39, 34, 40, '2026-03-21 17:33:16', '2026-03-21 17:33:16'),
(40, 34, 42, '2026-03-26 21:18:38', '2026-03-26 21:18:38'),
(41, 40, 28, '2026-03-29 09:42:19', '2026-03-29 09:42:19'),
(42, 40, 44, '2026-03-29 09:42:43', '2026-03-29 09:42:43');

-- --------------------------------------------------------

--
-- Table structure for table `user_likes`
--

CREATE TABLE `user_likes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `liker_id` bigint(20) UNSIGNED NOT NULL,
  `liked_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_tags`
--

CREATE TABLE `user_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `fields` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`fields`)),
  `status` enum('pending','approved','cancel') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `withdrawals`
--

INSERT INTO `withdrawals` (`id`, `user_id`, `payment_method_id`, `amount`, `fields`, `status`, `created_at`, `updated_at`) VALUES
(1, 34, 3, 500.00, '{\"bank_name\":\"DBBL\",\"branch_name\":\"Dhaka Branch\",\"swift_code\":\"DBBLBDDH\",\"account_number\":\"123456789\"}', 'approved', '2026-03-06 23:53:24', '2026-03-07 14:18:56'),
(2, 34, 3, 500.00, '{\"bank_name\":\"DBBL\",\"branch_name\":\"Dhaka Branch\",\"swift_code\":\"DBBLBDDH\",\"account_number\":\"123456789\"}', 'approved', '2026-03-07 12:25:47', '2026-03-07 14:28:40'),
(3, 28, 3, 366.00, '{\"bank_name\":\"hhh\",\"branch_name\":\"huuu\",\"swift_code\":\"77887777\",\"account_number\":\"255852266662\"}', 'cancel', '2026-03-07 12:39:35', '2026-03-07 14:28:49'),
(4, 28, 2, 366.00, '{\"bkash_number\":\"01566666666\"}', 'approved', '2026-03-07 13:00:21', '2026-03-07 16:50:51'),
(5, 28, 3, 666.00, '{\"bank_name\":\"DBBL\",\"branch_name\":\"gulshan\",\"swift_code\":\"dbblbddh\",\"account_number\":\"6777667777556\"}', 'approved', '2026-03-07 13:16:45', '2026-03-09 18:01:53'),
(6, 11, 2, 5000.00, '{\"bkash_number\":\"05557453555\"}', 'approved', '2026-03-08 03:29:26', '2026-03-08 03:30:16'),
(7, 40, 2, 2000000.00, '{\"bkash_number\":\"01949870976\"}', 'approved', '2026-03-08 10:55:04', '2026-03-08 10:55:58'),
(8, 11, 2, 10000.00, '{\"bkash_number\":\"01700000000\"}', 'approved', '2026-03-08 10:57:21', '2026-03-08 10:57:47'),
(9, 11, 3, 1000.00, '{\"bank_name\":\"hdhd\",\"branch_name\":\"hdhd\",\"swift_code\":\"geydy\",\"account_number\":\"hshx\"}', 'approved', '2026-03-08 11:00:40', '2026-03-08 11:01:15'),
(10, 34, 3, 500.00, '{\"bank_name\":\"DBBL\",\"branch_name\":\"Dhaka Branch\",\"swift_code\":\"DBBLBDDH\",\"account_number\":\"123456789\"}', 'pending', '2026-03-14 22:04:58', '2026-03-14 22:04:58'),
(11, 43, 2, 10.00, '{\"bkash_number\":\"01949870976\"}', 'pending', '2026-03-21 18:21:21', '2026-03-21 18:21:21'),
(12, 43, 2, 10.00, '{\"bkash_number\":\"01949870976\"}', 'pending', '2026-03-21 18:28:56', '2026-03-21 18:28:56'),
(13, 43, 2, 10.00, '{\"bkash_number\":\"01949870976\"}', 'pending', '2026-03-21 18:32:56', '2026-03-21 18:32:56'),
(14, 34, 2, 10.00, '{\"bkash_number\":\"01762543215\"}', 'approved', '2026-03-21 18:41:20', '2026-03-21 18:49:02'),
(15, 34, 2, 20.00, '{\"bkash_number\":\"01725463251\"}', 'approved', '2026-03-21 18:45:43', '2026-03-21 18:49:11'),
(16, 34, 2, 10.00, '{\"bkash_number\":\"017251542158\"}', 'approved', '2026-03-21 18:46:24', '2026-03-21 18:48:57'),
(17, 34, 2, 500000000.00, '{\"bkash_number\":\"017226466464\"}', 'pending', '2026-03-27 22:40:17', '2026-03-27 22:40:17'),
(18, 34, 2, 10.00, '{\"bkash_number\":\"017254325865\"}', 'pending', '2026-03-28 15:56:52', '2026-03-28 15:56:52'),
(19, 44, 2, 10.00, '{\"bkash_number\":\"01949870976\"}', 'pending', '2026-03-30 17:28:07', '2026-03-30 17:28:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `badges`
--
ALTER TABLE `badges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `beauty_effects`
--
ALTER TABLE `beauty_effects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buy_frames`
--
ALTER TABLE `buy_frames`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buy_frames_frame_id_foreign` (`frame_id`),
  ADD KEY `buy_frames_user_id_foreign` (`user_id`);

--
-- Indexes for table `buy_rides`
--
ALTER TABLE `buy_rides`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buy_rides_ride_id_foreign` (`ride_id`),
  ADD KEY `buy_rides_user_id_foreign` (`user_id`);

--
-- Indexes for table `buy_themes`
--
ALTER TABLE `buy_themes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buy_themes_theme_id_foreign` (`theme_id`),
  ADD KEY `buy_themes_user_id_foreign` (`user_id`);

--
-- Indexes for table `buy_uniques`
--
ALTER TABLE `buy_uniques`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buy_uniques_unique_id_foreign` (`unique_id`),
  ADD KEY `buy_uniques_user_id_foreign` (`user_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cars_vip_id_foreign` (`vip_id`);

--
-- Indexes for table `coin_plans`
--
ALTER TABLE `coin_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coin_topups`
--
ALTER TABLE `coin_topups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `coin_topups_user_id_foreign` (`user_id`);

--
-- Indexes for table `coin_transactions`
--
ALTER TABLE `coin_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `coin_transactions_added_id_foreign` (`added_id`),
  ADD KEY `coin_transactions_recept_id_foreign` (`recept_id`),
  ADD KEY `coin_transactions_send_id_foreign` (`send_id`);

--
-- Indexes for table `coin_withdraws`
--
ALTER TABLE `coin_withdraws`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_content_id_foreign` (`content_id`),
  ADD KEY `comments_user_id_foreign` (`user_id`),
  ADD KEY `comments_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `contents`
--
ALTER TABLE `contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contents_user_id_foreign` (`user_id`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `conversation_users`
--
ALTER TABLE `conversation_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `conversation_users_conversation_id_foreign` (`conversation_id`),
  ADD KEY `conversation_users_user_id_foreign` (`user_id`);

--
-- Indexes for table `elements`
--
ALTER TABLE `elements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `entrance_effects`
--
ALTER TABLE `entrance_effects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `entrance_effects_vip_id_foreign` (`vip_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `flying_messages`
--
ALTER TABLE `flying_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flying_messages_vip_id_foreign` (`vip_id`);

--
-- Indexes for table `frames`
--
ALTER TABLE `frames`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `friend_requests`
--
ALTER TABLE `friend_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `friend_requests_requester_id_addressee_id_unique` (`requester_id`,`addressee_id`),
  ADD KEY `friend_requests_addressee_id_status_index` (`addressee_id`,`status`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `game_banners`
--
ALTER TABLE `game_banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `game_banners_added_id_foreign` (`added_id`);

--
-- Indexes for table `gifts`
--
ALTER TABLE `gifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gifts_gift_category_id_foreign` (`gift_category_id`);

--
-- Indexes for table `gift_banners`
--
ALTER TABLE `gift_banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gift_banners_added_id_foreign` (`added_id`);

--
-- Indexes for table `gift_categories`
--
ALTER TABLE `gift_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_banners`
--
ALTER TABLE `home_banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_banners_added_id_foreign` (`added_id`);

--
-- Indexes for table `host_requests`
--
ALTER TABLE `host_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `host_requests_user_id_foreign` (`user_id`),
  ADD KEY `host_requests_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `level_ups`
--
ALTER TABLE `level_ups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_sender_id_foreign` (`sender_id`),
  ADD KEY `messages_reply_to_id_foreign` (`reply_to_id`),
  ADD KEY `messages_conversation_id_created_at_index` (`conversation_id`,`created_at`);

--
-- Indexes for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `message_attachments_message_id_foreign` (`message_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `password_reset_codes_email_unique` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `reactions`
--
ALTER TABLE `reactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rides`
--
ALTER TABLE `rides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_features`
--
ALTER TABLE `role_features`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_features_role_id_feature_name_unique` (`role_id`,`feature_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rooms_host_id_foreign` (`host_id`);

--
-- Indexes for table `room_members`
--
ALTER TABLE `room_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_members_room_id_foreign` (`room_id`),
  ADD KEY `room_members_user_id_foreign` (`user_id`);

--
-- Indexes for table `special_frames`
--
ALTER TABLE `special_frames`
  ADD PRIMARY KEY (`id`),
  ADD KEY `special_frames_vip_id_foreign` (`vip_id`);

--
-- Indexes for table `special_gifts`
--
ALTER TABLE `special_gifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `special_gifts_vip_id_foreign` (`vip_id`);

--
-- Indexes for table `special_users`
--
ALTER TABLE `special_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `splash_banners`
--
ALTER TABLE `splash_banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `splash_banners_added_id_foreign` (`added_id`);

--
-- Indexes for table `supports`
--
ALTER TABLE `supports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `themes`
--
ALTER TABLE `themes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `unique_numbers`
--
ALTER TABLE `unique_numbers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_number_unique` (`phone_number`),
  ADD UNIQUE KEY `users_user_name_unique` (`user_name`),
  ADD UNIQUE KEY `users_unique_id_unique` (`unique_id`),
  ADD KEY `users_agency_id_foreign` (`agency_id`),
  ADD KEY `users_host_id_foreign` (`host_id`);

--
-- Indexes for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_badges_badge_id_foreign` (`badge_id`),
  ADD KEY `user_badges_user_id_foreign` (`user_id`);

--
-- Indexes for table `user_follows`
--
ALTER TABLE `user_follows`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_follows_follower_id_following_id_unique` (`follower_id`,`following_id`),
  ADD KEY `user_follows_following_id_index` (`following_id`);

--
-- Indexes for table `user_likes`
--
ALTER TABLE `user_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_likes_liker_id_liked_id_unique` (`liker_id`,`liked_id`),
  ADD KEY `user_likes_liked_id_index` (`liked_id`);

--
-- Indexes for table `user_tags`
--
ALTER TABLE `user_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_tags_tag_id_foreign` (`tag_id`),
  ADD KEY `user_tags_user_id_foreign` (`user_id`);

--
-- Indexes for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `withdrawals_user_id_foreign` (`user_id`),
  ADD KEY `withdrawals_payment_method_id_foreign` (`payment_method_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `badges`
--
ALTER TABLE `badges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `beauty_effects`
--
ALTER TABLE `beauty_effects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `buy_frames`
--
ALTER TABLE `buy_frames`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `buy_rides`
--
ALTER TABLE `buy_rides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `buy_themes`
--
ALTER TABLE `buy_themes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `buy_uniques`
--
ALTER TABLE `buy_uniques`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `coin_plans`
--
ALTER TABLE `coin_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `coin_topups`
--
ALTER TABLE `coin_topups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `coin_transactions`
--
ALTER TABLE `coin_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `coin_withdraws`
--
ALTER TABLE `coin_withdraws`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contents`
--
ALTER TABLE `contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `conversation_users`
--
ALTER TABLE `conversation_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `elements`
--
ALTER TABLE `elements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `entrance_effects`
--
ALTER TABLE `entrance_effects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flying_messages`
--
ALTER TABLE `flying_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `frames`
--
ALTER TABLE `frames`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `friend_requests`
--
ALTER TABLE `friend_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `game_banners`
--
ALTER TABLE `game_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gifts`
--
ALTER TABLE `gifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=168;

--
-- AUTO_INCREMENT for table `gift_banners`
--
ALTER TABLE `gift_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gift_categories`
--
ALTER TABLE `gift_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `home_banners`
--
ALTER TABLE `home_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `host_requests`
--
ALTER TABLE `host_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `level_ups`
--
ALTER TABLE `level_ups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `message_attachments`
--
ALTER TABLE `message_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `password_reset_codes`
--
ALTER TABLE `password_reset_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reactions`
--
ALTER TABLE `reactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rides`
--
ALTER TABLE `rides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `role_features`
--
ALTER TABLE `role_features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=254;

--
-- AUTO_INCREMENT for table `room_members`
--
ALTER TABLE `room_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=422;

--
-- AUTO_INCREMENT for table `special_frames`
--
ALTER TABLE `special_frames`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `special_gifts`
--
ALTER TABLE `special_gifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `special_users`
--
ALTER TABLE `special_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `splash_banners`
--
ALTER TABLE `splash_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `supports`
--
ALTER TABLE `supports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `themes`
--
ALTER TABLE `themes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `unique_numbers`
--
ALTER TABLE `unique_numbers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `user_badges`
--
ALTER TABLE `user_badges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_follows`
--
ALTER TABLE `user_follows`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `user_likes`
--
ALTER TABLE `user_likes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_tags`
--
ALTER TABLE `user_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buy_frames`
--
ALTER TABLE `buy_frames`
  ADD CONSTRAINT `buy_frames_frame_id_foreign` FOREIGN KEY (`frame_id`) REFERENCES `frames` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `buy_frames_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `buy_rides`
--
ALTER TABLE `buy_rides`
  ADD CONSTRAINT `buy_rides_ride_id_foreign` FOREIGN KEY (`ride_id`) REFERENCES `rides` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `buy_rides_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `buy_themes`
--
ALTER TABLE `buy_themes`
  ADD CONSTRAINT `buy_themes_theme_id_foreign` FOREIGN KEY (`theme_id`) REFERENCES `themes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `buy_themes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `buy_uniques`
--
ALTER TABLE `buy_uniques`
  ADD CONSTRAINT `buy_uniques_unique_id_foreign` FOREIGN KEY (`unique_id`) REFERENCES `unique_numbers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `buy_uniques_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `cars_vip_id_foreign` FOREIGN KEY (`vip_id`) REFERENCES `special_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coin_topups`
--
ALTER TABLE `coin_topups`
  ADD CONSTRAINT `coin_topups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `coin_transactions`
--
ALTER TABLE `coin_transactions`
  ADD CONSTRAINT `coin_transactions_added_id_foreign` FOREIGN KEY (`added_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coin_transactions_recept_id_foreign` FOREIGN KEY (`recept_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `coin_transactions_send_id_foreign` FOREIGN KEY (`send_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_content_id_foreign` FOREIGN KEY (`content_id`) REFERENCES `contents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contents`
--
ALTER TABLE `contents`
  ADD CONSTRAINT `contents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `conversation_users`
--
ALTER TABLE `conversation_users`
  ADD CONSTRAINT `conversation_users_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversation_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `entrance_effects`
--
ALTER TABLE `entrance_effects`
  ADD CONSTRAINT `entrance_effects_vip_id_foreign` FOREIGN KEY (`vip_id`) REFERENCES `special_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `flying_messages`
--
ALTER TABLE `flying_messages`
  ADD CONSTRAINT `flying_messages_vip_id_foreign` FOREIGN KEY (`vip_id`) REFERENCES `special_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `friend_requests`
--
ALTER TABLE `friend_requests`
  ADD CONSTRAINT `friend_requests_addressee_id_foreign` FOREIGN KEY (`addressee_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `friend_requests_requester_id_foreign` FOREIGN KEY (`requester_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `game_banners`
--
ALTER TABLE `game_banners`
  ADD CONSTRAINT `game_banners_added_id_foreign` FOREIGN KEY (`added_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `gifts`
--
ALTER TABLE `gifts`
  ADD CONSTRAINT `gifts_gift_category_id_foreign` FOREIGN KEY (`gift_category_id`) REFERENCES `gift_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `gift_banners`
--
ALTER TABLE `gift_banners`
  ADD CONSTRAINT `gift_banners_added_id_foreign` FOREIGN KEY (`added_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `home_banners`
--
ALTER TABLE `home_banners`
  ADD CONSTRAINT `home_banners_added_id_foreign` FOREIGN KEY (`added_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `host_requests`
--
ALTER TABLE `host_requests`
  ADD CONSTRAINT `host_requests_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `host_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_reply_to_id_foreign` FOREIGN KEY (`reply_to_id`) REFERENCES `messages` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `message_attachments`
--
ALTER TABLE `message_attachments`
  ADD CONSTRAINT `message_attachments_message_id_foreign` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_features`
--
ALTER TABLE `role_features`
  ADD CONSTRAINT `role_features_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_host_id_foreign` FOREIGN KEY (`host_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_members`
--
ALTER TABLE `room_members`
  ADD CONSTRAINT `room_members_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `room_members_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `special_frames`
--
ALTER TABLE `special_frames`
  ADD CONSTRAINT `special_frames_vip_id_foreign` FOREIGN KEY (`vip_id`) REFERENCES `special_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `special_gifts`
--
ALTER TABLE `special_gifts`
  ADD CONSTRAINT `special_gifts_vip_id_foreign` FOREIGN KEY (`vip_id`) REFERENCES `special_users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `splash_banners`
--
ALTER TABLE `splash_banners`
  ADD CONSTRAINT `splash_banners_added_id_foreign` FOREIGN KEY (`added_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_agency_id_foreign` FOREIGN KEY (`agency_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_host_id_foreign` FOREIGN KEY (`host_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD CONSTRAINT `user_badges_badge_id_foreign` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_badges_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_follows`
--
ALTER TABLE `user_follows`
  ADD CONSTRAINT `user_follows_follower_id_foreign` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_follows_following_id_foreign` FOREIGN KEY (`following_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_likes`
--
ALTER TABLE `user_likes`
  ADD CONSTRAINT `user_likes_liked_id_foreign` FOREIGN KEY (`liked_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_likes_liker_id_foreign` FOREIGN KEY (`liker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_tags`
--
ALTER TABLE `user_tags`
  ADD CONSTRAINT `user_tags_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_tags_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD CONSTRAINT `withdrawals_payment_method_id_foreign` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `withdrawals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
