-- Database SQL for Garage Centers Module
-- Created on June 5, 2026

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for garage_centers
-- ----------------------------
CREATE TABLE IF NOT EXISTS `garage_centers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'ຊື່ສູນສ້ອມແປງ (ອູ່ສ້ອມແປງ)',
  `location` text DEFAULT NULL COMMENT 'ທີ່ຕັ້ງຂອງສູນ',
  `phone` varchar(50) DEFAULT NULL COMMENT 'ເບີໂທລະສັບ',
  `logo` varchar(255) DEFAULT NULL COMMENT 'Path ຮູບໂລໂກ້',
  `owner_name` varchar(255) DEFAULT NULL COMMENT 'ຊື່ເຈົ້າຂອງອູ່',
  `status` enum('active','inactive') DEFAULT 'active' COMMENT 'ສະຖານະການເປີດບໍລິການ',
  `rating` decimal(2,1) DEFAULT 0.0 COMMENT 'ຄະແນນການບໍລິການ',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Sample data for garage_centers
-- ----------------------------
INSERT INTO `garage_centers` (`id`, `name`, `location`, `phone`, `owner_name`, `status`, `rating`) VALUES
(1, 'ອູ່ສ້ອມແປງລົດ ໄຊຊະນະ', 'ບ້ານສີຫອມ, ເມືອງຈັນທະບູລີ, ນະຄອນຫຼວງວຽງຈັນ', '020 55123456', 'ທ່ານ ໄຊຊະນະ', 'active', 4.5),
(2, 'ສູນບໍລິການສ້ອມແປງ ມິດຕະພາບ', 'ບ້ານດົງໂດກ, ເມືອງໄຊທານີ, ນະຄອນຫຼວງວຽງຈັນ', '020 22334455', 'ທ່ານ ສົມພອນ', 'active', 4.8),
(3, 'ອູ່ສ້ອມແປງດ່ວນ ຫຼັກ 5', 'ບ້ານທົ່ງກາງ, ເມືອງສີສັດຕະນາກ, ນະຄອນຫຼວງວຽງຈັນ', '020 99887766', 'ທ່ານ ຄຳໃສ', 'active', 4.2);

SET FOREIGN_KEY_CHECKS = 1;
