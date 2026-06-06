-- SQL for updating/creating garage_partners table with GPS improvements
-- Use this script to update your database for the MotoGate Garage Profiles module

CREATE TABLE IF NOT EXISTS `garage_partners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'ຊື່ສູນສ້ອມແປງ (ອູ່ສ້ອມແປງ)',
  `type` varchar(255) DEFAULT NULL COMMENT 'ປະເພດການບໍລິການ/ຈຸດເດັ່ນ',
  `phone` varchar(50) DEFAULT NULL COMMENT 'ເບີໂທລະສັບຕິດຕໍ່',
  `location` text DEFAULT NULL COMMENT 'ທີ່ຕັ້ງຂອງສູນ',
  `latitude` decimal(10,8) DEFAULT NULL COMMENT 'ພິກັດ Latitude',
  `longitude` decimal(11,8) DEFAULT NULL COMMENT 'ພິກັດ Longitude',
  `logo` varchar(255) DEFAULT NULL COMMENT 'Path ຮູບໂລໂກ້',
  `status` enum('active','inactive') DEFAULT 'active' COMMENT 'ສະຖານະໃນແອັບ',
  `contract_status` enum('normal','expiring','expired') DEFAULT 'normal' COMMENT 'ສະຖານະສັນຍາ',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO `garage_partners` (`name`, `type`, `phone`, `location`, `latitude`, `longitude`, `logo`, `status`, `contract_status`) VALUES
('ອູ່ສ້ອມແປງ ຄຳເພັດ ຈະເລີນຍົນ', 'ສ້ອມແປງທົ່ວໄປ, ເຄື່ອງຈັກ, ຊ່ວງລຸ່ມ', '020 5555xxxx', 'ບ້ານ ໂພນທັນ, ເມືອງ ໄຊເສດຖາ, ນະຄອນຫຼວງວຽງຈັນ', 17.95420000, 102.63140000, 'https://images.unsplash.com/photo-1617886322168-72b886573c35?w=100&auto=format&fit=crop&q=60', 'active', 'normal'),
('ສູນບໍລິການເຕັກນິກ ລາວ-ຈະເລີນ', 'ລະບົບໄຟຟ້າລົດໃຫຍ່, ແອລົດ', '020 9999xxxx', 'ບ້ານ ດົງໂດກ, ເມືອງ ໄຊທານີ, ນະຄອນຫຼວງວຽງຈັນ', 18.04120000, 102.64210000, 'https://images.unsplash.com/photo-1486006920555-c77dce18193b?w=100&auto=format&fit=crop&q=60', 'active', 'expiring'),
('ວຽງຈັນ ຄາແຄຣ໌ & ຊ່ຽວຊານຢາງ', 'ປ່ຽນຢາງ, ຕັ້ງສູນຖ່ວງລໍ້, ປ່ຽນນ້ຳມັນເຄື່ອງ', '020 2222xxxx', 'ບ້ານ ສີຫອມ, ເມືອງ ຈັນທະບູລີ, ນະຄອນຫຼວງວຽງຈັນ', 17.96850000, 102.60420000, 'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=100&auto=format&fit=crop&q=60', 'inactive', 'expired');
