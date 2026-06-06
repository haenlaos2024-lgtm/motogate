-- Database SQL for Technical Inspection Centers Module
-- Created on May 27, 2026

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for inspection_centers
-- ----------------------------
CREATE TABLE IF NOT EXISTS `inspection_centers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'ຊື່ສູນກວດກາເຕັກນິກ',
  `location` text DEFAULT NULL COMMENT 'ທີ່ຕັ້ງຂອງສູນ',
  `phone` varchar(50) DEFAULT NULL COMMENT 'ເບີໂທລະສັບ',
  `logo` varchar(255) DEFAULT NULL COMMENT 'Path ຮູບໂລໂກ້',
  `status` enum('active','inactive') DEFAULT 'active' COMMENT 'ສະຖານະການເປີດບໍລິການ',
  `capacity_per_day` int(11) DEFAULT 0 COMMENT 'ຄວາມສາມາດໃນການຮອງຮັບລົດ/ວັນ',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Table structure for inspection_services
-- ----------------------------
CREATE TABLE IF NOT EXISTS `inspection_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `center_id` int(11) NOT NULL COMMENT 'ID ຂອງສູນກວດກາ',
  `name` varchar(255) NOT NULL COMMENT 'ຊື່ລາຍການກວດກາ (ແພັກເກັດ)',
  `min_cc` int(11) DEFAULT 0 COMMENT 'ຊີຊີຕໍ່າສຸດ',
  `max_cc` int(11) DEFAULT 10000 COMMENT 'ຊີຊີສູງສຸດ',
  `vehicle_type` enum('Vehicle','Motorcycle','Truck') DEFAULT 'Vehicle' COMMENT 'ປະເພດພາຫານະ',
  `price` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'ຄ່າທຳນຽມກວດກາ',
  `status` enum('active','inactive') DEFAULT 'active' COMMENT 'ສະຖານະການໃຊ້ງານ',
  `detail` text DEFAULT NULL COMMENT 'ລາຍລະອຽດການກວດກາ',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `center_id` (`center_id`),
  CONSTRAINT `inspection_services_ibfk_1` FOREIGN KEY (`center_id`) REFERENCES `inspection_centers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Sample data for inspection_centers
-- ----------------------------
INSERT INTO `inspection_centers` (`id`, `name`, `location`, `phone`, `logo`, `status`, `capacity_per_day`) VALUES
(1, 'ສູນກວດກາເຕັກນິກ ວຽງຈັນ (ຫຼັກ 20)', 'ບ້ານດົງໂພສີ, ເມືອງຫາດຊາຍຟອງ, ນະຄອນຫຼວງວຽງຈັນ', '021 812345', 'https://via.placeholder.com/120', 'active', 100),
(2, 'ສູນກວດກາເຕັກນິກ ຫຼວງພະບາງ', 'ເມືອງຫຼວງພະບາງ, ແຂວງຫຼວງພະບາງ', '071 212345', 'https://via.placeholder.com/120', 'active', 50),
(3, 'ສູນກວດກາເຕັກນິກ ສະຫວັນນະເຂດ', 'ເມືອງໄກສອນ ພົມວິຫານ, ແຂວງສະຫວັນນະເຂດ', '041 212345', 'https://via.placeholder.com/120', 'active', 80);

-- ----------------------------
-- Sample data for inspection_services
-- ----------------------------
INSERT INTO `inspection_services` (`center_id`, `name`, `min_cc`, `max_cc`, `vehicle_type`, `price`, `status`, `detail`) VALUES
(1, 'ກວດກາລົດຈັກທົ່ວໄປ', 0, 150, 'Motorcycle', 50000.00, 'active', 'ກວດກາລະບົບເບກ, ໄຟ, ແລະ ສະພາບທົ່ວໄປ'),
(1, 'ກວດກາລົດເກັງ/SUV', 1001, 3000, 'Vehicle', 150000.00, 'active', 'ກວດກາລະບົບຈັກ, ຊ່ວງລ່າງ, ແລະ ອາຍພິດ'),
(2, 'ກວດກາລົດຈັກ (ຫຼວງພະບາງ)', 0, 150, 'Motorcycle', 45000.00, 'active', 'ບໍລິການກວດກາລົດຈັກທຸກຍີ່ຫໍ້'),
(3, 'ກວດກາລົດບັນທຸກ 6 ລໍ້', 3001, 8000, 'Truck', 250000.00, 'active', 'ກວດກາຄວາມປອດໄພ ແລະ ລະບົບຫ້າມລໍ້');

SET FOREIGN_KEY_CHECKS = 1;
