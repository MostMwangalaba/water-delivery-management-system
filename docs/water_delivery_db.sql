-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 14, 2026 at 05:31 PM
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
-- Database: `water_delivery_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_orders` int(11) NOT NULL DEFAULT 0,
  `total_spent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `loyalty_points` int(11) NOT NULL DEFAULT 0,
  `preferred_delivery_time` varchar(255) DEFAULT NULL,
  `delivery_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `total_orders`, `total_spent`, `loyalty_points`, `preferred_delivery_time`, `delivery_notes`, `created_at`, `updated_at`) VALUES
(1, 2, 0, 0.00, 0, NULL, NULL, '2026-03-31 12:34:27', '2026-03-31 12:34:27'),
(2, 3, 1, 67.50, 0, NULL, NULL, '2026-03-31 12:46:30', '2026-03-31 13:12:07'),
(3, 5, 6, 674032.00, 0, NULL, NULL, '2026-03-31 13:22:03', '2026-04-04 09:36:09'),
(4, 8, 2, 1783.50, 0, NULL, NULL, '2026-03-31 13:40:43', '2026-04-01 11:12:58'),
(5, 9, 1, 67000.00, 0, NULL, NULL, '2026-04-04 09:40:22', '2026-04-04 09:41:02');

-- --------------------------------------------------------

--
-- Table structure for table `deliveries`
--

CREATE TABLE `deliveries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `driver_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `status` enum('assigned','in_progress','completed','failed') NOT NULL DEFAULT 'assigned',
  `delivery_notes` text DEFAULT NULL,
  `proof_image` varchar(255) DEFAULT NULL,
  `distance_km` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `deliveries`
--

INSERT INTO `deliveries` (`id`, `order_id`, `driver_id`, `assigned_at`, `started_at`, `completed_at`, `status`, `delivery_notes`, `proof_image`, `distance_km`, `created_at`, `updated_at`) VALUES
(2, 4, 4, '2026-03-31 13:43:13', NULL, '2026-03-31 13:44:11', 'completed', NULL, NULL, NULL, '2026-03-31 13:43:13', '2026-03-31 13:44:11'),
(3, 3, 4, '2026-03-31 13:45:54', NULL, '2026-03-31 14:35:26', 'completed', NULL, NULL, NULL, '2026-03-31 13:45:54', '2026-03-31 14:35:26'),
(4, 5, 4, '2026-04-01 08:44:18', NULL, '2026-04-01 08:45:05', 'completed', NULL, NULL, NULL, '2026-04-01 08:44:18', '2026-04-01 08:45:05'),
(7, 9, 4, '2026-04-04 09:37:40', NULL, '2026-04-04 09:38:07', 'completed', NULL, NULL, NULL, '2026-04-04 09:37:40', '2026-04-04 09:38:07'),
(8, 10, 4, '2026-04-04 09:41:38', NULL, NULL, 'assigned', NULL, NULL, NULL, '2026-04-04 09:41:38', '2026-04-04 09:41:38');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `license_number` varchar(255) NOT NULL,
  `vehicle_type` varchar(255) NOT NULL DEFAULT 'motorcycle',
  `vehicle_plate` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `total_deliveries` int(11) NOT NULL DEFAULT 0,
  `rating` decimal(3,2) NOT NULL DEFAULT 5.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `user_id`, `license_number`, `vehicle_type`, `vehicle_plate`, `is_available`, `total_deliveries`, `rating`, `created_at`, `updated_at`) VALUES
(1, 4, '87y79u9o', 'van', 't34-75-65', 1, 6, 5.00, '2026-03-31 12:56:52', '2026-04-04 09:38:07');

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
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `order_id`, `customer_id`, `rating`, `comment`, `is_visible`, `created_at`, `updated_at`) VALUES
(1, 4, 5, 2, 'so pooor', 1, '2026-03-31 14:01:18', '2026-03-31 14:01:18'),
(2, 3, 8, 5, 'good work', 1, '2026-03-31 14:36:18', '2026-03-31 14:36:18'),
(3, 5, 5, 4, 'thskwem', 1, '2026-04-01 08:45:48', '2026-04-01 08:45:48'),
(6, 9, 5, 3, 'iujp;k0po;l', 1, '2026-04-04 09:38:58', '2026-04-04 09:38:58');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `water_type` varchar(255) NOT NULL DEFAULT 'Mineral Water',
  `stock_liters` decimal(10,2) NOT NULL DEFAULT 0.00,
  `price_per_liter` decimal(10,2) NOT NULL,
  `reorder_level` decimal(10,2) NOT NULL DEFAULT 100.00,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `water_type`, `stock_liters`, `price_per_liter`, `reorder_level`, `last_updated`, `created_at`, `updated_at`) VALUES
(1, 'Mineral Water', 29.00, 1000.00, 100.00, '2026-04-04 09:41:02', '2026-03-31 11:28:09', '2026-04-04 09:41:02');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_03_31_115737_create_customers_table', 1),
(5, '2026_03_31_115755_create_drivers_table', 1),
(6, '2026_03_31_115833_create_orders_table', 1),
(7, '2026_03_31_115856_create_deliveries_table', 1),
(8, '2026_03_31_115916_create_inventory_table', 1),
(9, '2026_03_31_115936_create_feedbacks_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `driver_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity_liters` int(11) NOT NULL,
  `price_per_liter` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `delivery_address` text NOT NULL,
  `delivery_phone` varchar(255) NOT NULL,
  `special_instructions` text DEFAULT NULL,
  `status` enum('pending','confirmed','assigned','picked_up','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivered_at` timestamp NULL DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `driver_id`, `quantity_liters`, `price_per_liter`, `total_amount`, `delivery_address`, `delivery_phone`, `special_instructions`, `status`, `order_date`, `delivered_at`, `cancellation_reason`, `created_at`, `updated_at`) VALUES
(3, 'ORD-WTKOJOCL', 8, 4, 189, 1.50, 283.50, 'mbeya', '0691870886', 'cold water', 'delivered', '2026-03-31 13:41:02', '2026-03-31 14:35:26', NULL, '2026-03-31 13:41:02', '2026-03-31 14:35:26'),
(4, 'ORD-UUKIECAW', 5, 4, 188, 1.50, 282.00, 'dodoma Udom', '0749669103', 'njoeni', 'delivered', '2026-03-31 13:42:41', '2026-03-31 13:44:11', NULL, '2026-03-31 13:42:41', '2026-03-31 13:44:11'),
(5, 'ORD-KNQJEOSX', 5, 4, 188, 1500.00, 282000.00, 'dodoma Udom', '0749669103', '923ierfp9el', 'delivered', '2026-04-01 08:43:29', '2026-04-01 08:45:05', NULL, '2026-04-01 08:43:29', '2026-04-01 08:45:05'),
(9, 'ORD-UFIDJOCC', 5, 4, 100, 1000.00, 100000.00, 'dodoma Udom', '0749669103', 'ya baridi', 'delivered', '2026-04-04 09:36:08', '2026-04-04 09:38:07', NULL, '2026-04-04 09:36:08', '2026-04-04 09:38:07'),
(10, 'ORD-DGDQLMP2', 9, 4, 67, 1000.00, 67000.00, 'TABORA', '2769669102', NULL, 'assigned', '2026-04-04 09:41:02', NULL, NULL, '2026-04-04 09:41:02', '2026-04-04 09:41:38');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('TgczaEFgzjdTI8bnJHcbSQg7ICDHoXoa0rGbBr8x', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ0S1owVm1jTHNLNzl2aENaQ0c4dk1QMXg4MFk5dEt2RlZGaGhNWTc3IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1777460548);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer','driver') NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@water.com', '255712345678', 'Dar es Salaam', NULL, '$2y$12$ujjFX3ub5feUO2328/WsfuI1nvpYpZohJVL/pdc43f2Ll2dLv5MBW', 'admin', 1, NULL, '2026-03-31 11:28:32', '2026-03-31 11:28:32'),
(2, 'MUSSAH WILLEY', 'mo@gmail.com', '2769669102', 'ikombe', NULL, '$2y$12$IN9jm4MVKARPIp6tGCFne.s6fs3b4Ps25tJIEKVvjY519.b2F.xpS', 'customer', 1, NULL, '2026-03-31 12:34:27', '2026-03-31 12:34:27'),
(3, 'MWAMBELEKO ISSAH', 'mii@gmail.com', '0749669103', 'IKOMBE MBEYA', NULL, '$2y$12$msBp3JeB97y5lIbPbYBUO.NI0uLSvIyKzHpmoOq5KPbqSmdmZ.lGm', 'customer', 1, NULL, '2026-03-31 12:46:30', '2026-03-31 12:46:30'),
(4, 'INJIRI', 'mooo@gmail.com', '0749669103', 'mbeya', NULL, '$2y$12$HRfr08vXPtuGVRPmsUCZM.GjwjYOOqxp9DEO//g1MfNw26XS3ycJi', 'driver', 1, NULL, '2026-03-31 12:56:52', '2026-03-31 12:56:52'),
(5, 'MOST MWANGALABA', 'ha@gmail.com', '0749669103', 'dodoma Udom', NULL, '$2y$12$N.4s4r2Hyb.2cWmquzPCpucJpARGJi347e8WXn5cltUkarLUHmt8G', 'customer', 1, NULL, '2026-03-31 13:22:03', '2026-03-31 13:22:03'),
(8, 'ayub', 'ayub@gmail.com', '0691870886', 'mbeya', NULL, '$2y$12$DMEvMVdcBR5rZmHrwLzgCeNgJL08oGCIQyTaUkgATeFL4VmPPXxRy', 'customer', 1, NULL, '2026-03-31 13:40:43', '2026-03-31 13:40:43'),
(9, 'ZAKAYO', 'zak@gmail.com', '2769669102', 'TABORA', NULL, '$2y$12$w9gIPeowl3Y4EvKgzfLIH.a4ZMkgjG7WWRm0MxYGduV.xytXhZ5/i', 'customer', 1, NULL, '2026-04-04 09:40:22', '2026-04-04 09:40:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customers_user_id_foreign` (`user_id`);

--
-- Indexes for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `deliveries_order_id_foreign` (`order_id`),
  ADD KEY `deliveries_driver_id_foreign` (`driver_id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `drivers_license_number_unique` (`license_number`),
  ADD KEY `drivers_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `feedbacks_order_id_foreign` (`order_id`),
  ADD KEY `feedbacks_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_driver_id_foreign` (`driver_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `deliveries`
--
ALTER TABLE `deliveries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `deliveries`
--
ALTER TABLE `deliveries`
  ADD CONSTRAINT `deliveries_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `deliveries_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `drivers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD CONSTRAINT `feedbacks_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedbacks_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
