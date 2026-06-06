-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql308.infinityfree.com
-- Generation Time: Jun 04, 2026 at 10:44 PM
-- Server version: 11.4.12-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41997737_v1`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank_settings`
--

CREATE TABLE `bank_settings` (
  `id` int(11) NOT NULL,
  `bank_code` varchar(10) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `fee_percent` decimal(5,2) DEFAULT 1.00,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bank_settings`
--

INSERT INTO `bank_settings` (`id`, `bank_code`, `bank_name`, `fee_percent`, `created_at`, `updated_at`) VALUES
(1, 'BCEL', '????????????????????????? (BCEL)', '1.00', '2026-06-05 02:40:56', '2026-06-05 02:40:56'),
(2, 'LDB', '?????????????? ??? (LDB)', '1.00', '2026-06-05 02:40:56', '2026-06-05 02:40:56'),
(3, 'APB', '??????? ????? ??????? (APB)', '1.00', '2026-06-05 02:40:56', '2026-06-05 02:40:56'),
(4, 'JDB', '??????? ???? (JDB)', '1.00', '2026-06-05 02:40:56', '2026-06-05 02:40:56'),
(5, 'LVB', '????????????? (LVB)', '1.00', '2026-06-05 02:40:56', '2026-06-05 02:40:56');

-- --------------------------------------------------------

--
-- Table structure for table `company_settings`
--

CREATE TABLE `company_settings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `tax_id` varchar(50) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `company_settings`
--

INSERT INTO `company_settings` (`id`, `name`, `phone`, `email`, `address`, `tax_id`, `logo_path`, `created_at`, `updated_at`) VALUES
(1, 'MotoGate Laos Co., Ltd.', '+856 20 5555 8888', 'contact@motogate.la', 'd', 'L-123456789', NULL, '2026-06-05 02:40:56', '2026-06-05 02:41:24');

-- --------------------------------------------------------

--
-- Table structure for table `inspection_centers`
--

CREATE TABLE `inspection_centers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'ຊື່ສູນກວດກາເຕັກນິກ',
  `location` text DEFAULT NULL COMMENT 'ທີ່ຕັ້ງຂອງສູນ',
  `phone` varchar(50) DEFAULT NULL COMMENT 'ເບີໂທລະສັບ',
  `logo` varchar(255) DEFAULT NULL COMMENT 'Path ຮູບໂລໂກ້',
  `status` enum('active','inactive') DEFAULT 'active' COMMENT 'ສະຖານະການເປີດບໍລິການ',
  `capacity_per_day` int(11) DEFAULT 0 COMMENT 'ຄວາມສາມາດໃນການຮອງຮັບລົດ/ວັນ',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inspection_centers`
--

INSERT INTO `inspection_centers` (`id`, `name`, `location`, `phone`, `logo`, `status`, `capacity_per_day`, `created_at`, `updated_at`) VALUES
(1, 'ສູນກວດກາເຕັກນິກ ວຽງຈັນ (ຫຼັກ 20)', 'ບ້ານດົງໂພສີ, ເມືອງຫາດຊາຍຟອງ, ນະຄອນຫຼວງວຽງຈັນ', '021 812345', 'https://via.placeholder.com/120', 'active', 100, '2026-05-27 07:31:52', '2026-05-27 07:31:52'),
(2, 'ສູນກວດກາເຕັກນິກ ຫຼວງພະບາງ', 'ເມືອງຫຼວງພະບາງ, ແຂວງຫຼວງພະບາງ', '071 212345', 'https://via.placeholder.com/120', 'active', 50, '2026-05-27 07:31:52', '2026-05-27 07:31:52'),
(3, 'ສູນກວດກາເຕັກນິກ ສະຫວັນນະເຂດ', 'ເມືອງໄກສອນ ພົມວິຫານ, ແຂວງສະຫວັນນະເຂດ', '041 212345', 'https://via.placeholder.com/120', 'active', 80, '2026-05-27 07:31:52', '2026-05-27 07:31:52'),
(4, 'ສູນກວດກາເຕັກນິກ ວຽງຈັນ (ຫຼັກ 20)', 'ນະຄອນຫຼວງວຽງຈັນ', '021 812345', NULL, 'active', 100, '2026-05-27 07:45:25', '2026-05-27 07:45:25');

-- --------------------------------------------------------

--
-- Table structure for table `inspection_services`
--

CREATE TABLE `inspection_services` (
  `id` int(11) NOT NULL,
  `center_id` int(11) NOT NULL COMMENT 'ID ຂອງສູນກວດກາ',
  `name` varchar(255) NOT NULL COMMENT 'ຊື່ລາຍການກວດກາ (ແພັກເກັດ)',
  `min_cc` int(11) DEFAULT 0 COMMENT 'ຊີຊີຕໍ່າສຸດ',
  `max_cc` int(11) DEFAULT 10000 COMMENT 'ຊີຊີສູງສຸດ',
  `vehicle_type` enum('Vehicle','Motorcycle','Truck') DEFAULT 'Vehicle' COMMENT 'ປະເພດພາຫານະ',
  `price` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'ຄ່າທຳນຽມກວດກາ',
  `status` enum('active','inactive') DEFAULT 'active' COMMENT 'ສະຖານະການໃຊ້ງານ',
  `detail` text DEFAULT NULL COMMENT 'ລາຍລະອຽດການກວດກາ',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inspection_services`
--

INSERT INTO `inspection_services` (`id`, `center_id`, `name`, `min_cc`, `max_cc`, `vehicle_type`, `price`, `status`, `detail`, `created_at`, `updated_at`) VALUES
(1, 1, 'ກວດກາລົດຈັກທົ່ວໄປ', 0, 150, 'Motorcycle', '50000.00', 'active', 'ກວດກາລະບົບເບກ, ໄຟ, ແລະ ສະພາບທົ່ວໄປ', '2026-05-27 07:31:52', '2026-05-27 07:31:52'),
(2, 1, 'ກວດກາລົດເກັງ/SUV', 1001, 3000, 'Vehicle', '150000.00', 'active', 'ກວດກາລະບົບຈັກ, ຊ່ວງລ່າງ, ແລະ ອາຍພິດ', '2026-05-27 07:31:52', '2026-05-27 07:31:52'),
(3, 2, 'ກວດກາລົດຈັກ (ຫຼວງພະບາງ)', 0, 150, 'Motorcycle', '45000.00', 'active', 'ບໍລິການກວດກາລົດຈັກທຸກຍີ່ຫໍ້', '2026-05-27 07:31:52', '2026-05-27 07:31:52'),
(4, 3, 'ກວດກາລົດບັນທຸກ 6 ລໍ້', 3001, 8000, 'Truck', '250000.00', 'active', 'ກວດກາຄວາມປອດໄພ ແລະ ລະບົບຫ້າມລໍ້', '2026-05-27 07:31:52', '2026-05-27 07:31:52');

-- --------------------------------------------------------

--
-- Table structure for table `notification_settings`
--

CREATE TABLE `notification_settings` (
  `id` int(11) NOT NULL,
  `email_new_customer` tinyint(1) DEFAULT 1,
  `email_insurance_exp` tinyint(1) DEFAULT 1,
  `email_tech_due` tinyint(1) DEFAULT 0,
  `sms_new_customer` tinyint(1) DEFAULT 0,
  `sms_insurance_exp` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `notification_settings`
--

INSERT INTO `notification_settings` (`id`, `email_new_customer`, `email_insurance_exp`, `email_tech_due`, `sms_new_customer`, `sms_insurance_exp`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 0, 0, 1, '2026-06-05 02:40:56', '2026-06-05 02:40:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `role` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `is_online` tinyint(1) DEFAULT 0,
  `chat_limit` int(11) DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `email`, `phone`, `avatar`, `status`, `role`, `created_at`, `is_online`, `chat_limit`) VALUES
(1, 'admin', '$2y$10$t3virpZzhFti./vTNEL2Yu4kyWa2t9rKzv84ZHXY1eu1VXDfpNsb2', 'Admin MotoGate', 'admin@gmail.com', '+856 20 9999 1111', 'avatar_1779788890.jpeg', 'active', 'superadmin', '2026-05-26 08:42:20', 0, 10);

-- --------------------------------------------------------

--
-- Table structure for table `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `module_name` varchar(50) NOT NULL,
  `can_create` tinyint(1) DEFAULT 0,
  `can_read` tinyint(1) DEFAULT 0,
  `can_update` tinyint(1) DEFAULT 0,
  `can_delete` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_permissions`
--

INSERT INTO `user_permissions` (`id`, `user_id`, `module_name`, `can_create`, `can_read`, `can_update`, `can_delete`) VALUES
(93, 1, 'users', 1, 1, 1, 1),
(94, 1, 'vehicles', 1, 1, 1, 1),
(95, 1, 'brands', 1, 1, 1, 1),
(96, 1, 'announce', 1, 1, 1, 1),
(97, 1, 'ads', 1, 1, 1, 1),
(98, 1, 'ins_company', 1, 1, 1, 1),
(99, 1, 'insurance', 1, 1, 1, 1),
(100, 1, 'tech_center', 1, 1, 1, 1),
(101, 1, 'tech_check', 1, 1, 1, 1),
(102, 1, 'roadtax', 1, 1, 1, 1),
(103, 1, 'tax_period', 1, 1, 1, 1),
(104, 1, 'invoice', 1, 1, 1, 1),
(105, 1, 'settings', 1, 1, 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bank_settings`
--
ALTER TABLE `bank_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bank_code` (`bank_code`);

--
-- Indexes for table `company_settings`
--
ALTER TABLE `company_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inspection_centers`
--
ALTER TABLE `inspection_centers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inspection_services`
--
ALTER TABLE `inspection_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `center_id` (`center_id`);

--
-- Indexes for table `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_module` (`user_id`,`module_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bank_settings`
--
ALTER TABLE `bank_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `company_settings`
--
ALTER TABLE `company_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inspection_centers`
--
ALTER TABLE `inspection_centers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inspection_services`
--
ALTER TABLE `inspection_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notification_settings`
--
ALTER TABLE `notification_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inspection_services`
--
ALTER TABLE `inspection_services`
  ADD CONSTRAINT `inspection_services_ibfk_1` FOREIGN KEY (`center_id`) REFERENCES `inspection_centers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
