-- --------------------------------------------------------
-- SIM KEBUN SAWIT "FLORAPALMA MANAGER" DATABASE DUMP
-- CodeIgniter 4 Application Database
-- --------------------------------------------------------

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- 1. Table structure for `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `organization` varchar(255) DEFAULT 'FloraPalma Plantation',
  `role` varchar(50) NOT NULL DEFAULT 'admin',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample data for `users` (Password: password123)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `organization`, `role`) VALUES
(1, 'Flora Manager', 'admin@florapalma.com', '$2y$10$jmUjx7mZfLcjvlAKKe/57.7N2VcFm1ywmtJ7vRYequueOdfgq.rVW', '081234567890', 'FloraPalma Executive', 'admin');

-- --------------------------------------------------------
-- 2. Table structure for `farms` (Data Kebun)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `farms`;
CREATE TABLE `farms` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `area_hectares` decimal(10,2) NOT NULL DEFAULT 0.00,
  `established_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('active','inactive','maintenance') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample data for `farms`
INSERT INTO `farms` (`id`, `name`, `location`, `area_hectares`, `established_date`, `notes`, `status`) VALUES
(1, 'Kebun Roselle Utama', 'Kampar, Riau', 450.50, '2018-03-15', 'Lahan utama varietas unggul Tenera dengan produktivitas tinggi.', 'active'),
(2, 'Kebun Bloom Garden', 'Muaro Jambi, Jambi', 320.00, '2019-07-20', 'Perkebunan sawit organik dengan irigasi modern.', 'active'),
(3, 'Kebun Jasmine Hills', 'Labuhanbatu, Sumatera Utara', 280.75, '2020-11-10', 'Lokasi berbukit landai, produktivitas stabil.', 'active');

-- --------------------------------------------------------
-- 3. Table structure for `zones` (Data Blok Kebun)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `zones`;
CREATE TABLE `zones` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `farm_id` int(11) UNSIGNED NOT NULL,
  `zone_code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `area_hectares` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tree_count` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','replanting','fallow','maintenance') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `zones_farm_id_foreign` (`farm_id`),
  CONSTRAINT `zones_farm_id_foreign` FOREIGN KEY (`farm_id`) REFERENCES `farms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample data for `zones`
INSERT INTO `zones` (`id`, `farm_id`, `zone_code`, `name`, `area_hectares`, `tree_count`, `status`) VALUES
(1, 1, 'BLK-A1', 'Blok Mawar Barat', 120.00, 16200, 'active'),
(2, 1, 'BLK-A2', 'Blok Melati Timur', 150.50, 20300, 'active'),
(3, 1, 'BLK-A3', 'Blok Dahlia Selatan', 180.00, 24300, 'active'),
(4, 2, 'BLK-B1', 'Blok Lotus Utara', 160.00, 21600, 'active'),
(5, 2, 'BLK-B2', 'Blok Orchid Tengah', 160.00, 21600, 'active'),
(6, 3, 'BLK-C1', 'Blok Tulip Permai', 140.00, 18900, 'maintenance');

-- --------------------------------------------------------
-- 4. Table structure for `harvesting_records` (Data Hasil Panen)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `harvesting_records`;
CREATE TABLE `harvesting_records` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `farm_id` int(11) UNSIGNED NOT NULL,
  `zone_id` int(11) UNSIGNED NOT NULL,
  `harvest_date` date NOT NULL,
  `weight_harvested_kg` decimal(10,2) NOT NULL DEFAULT 0.00,
  `bunches_harvested` int(11) DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `harvesting_records_farm_id_foreign` (`farm_id`),
  KEY `harvesting_records_zone_id_foreign` (`zone_id`),
  CONSTRAINT `harvesting_records_farm_id_foreign` FOREIGN KEY (`farm_id`) REFERENCES `farms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `harvesting_records_zone_id_foreign` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample data for `harvesting_records`
INSERT INTO `harvesting_records` (`id`, `farm_id`, `zone_id`, `harvest_date`, `weight_harvested_kg`, `bunches_harvested`, `notes`) VALUES
(1, 1, 1, CURDATE() - INTERVAL 12 DAY, 14500.00, 725, 'Kualitas buah grade A, rendemen baik'),
(2, 1, 2, CURDATE() - INTERVAL 10 DAY, 18200.50, 910, 'Panen maksimal cuaca cerah'),
(3, 1, 3, CURDATE() - INTERVAL 8 DAY, 21000.00, 1050, 'Panen raya rotasi ke-3'),
(4, 2, 4, CURDATE() - INTERVAL 5 DAY, 16800.00, 840, 'Kualitas TBS sangat segar'),
(5, 2, 5, CURDATE() - INTERVAL 3 DAY, 17500.25, 875, 'Pengangkutan lancar ke PKS'),
(6, 3, 6, CURDATE() - INTERVAL 1 DAY, 12400.00, 620, 'Kondisi jalur blok sedikit licin'),
(7, 1, 1, CURDATE(), 15300.00, 765, 'Hasil panen terkini hari ini');

SET FOREIGN_KEY_CHECKS=1;
COMMIT;
