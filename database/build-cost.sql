-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 14, 2026 at 04:00 AM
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
-- Database: `build-cost`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(20) NOT NULL,
  `auditable_type` varchar(255) NOT NULL,
  `auditable_id` bigint(20) UNSIGNED NOT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `contractors`
--

CREATE TABLE `contractors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `registration_no` varchar(100) DEFAULT NULL,
  `phone` varchar(15) NOT NULL,
  `whatsapp` varchar(15) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `district` varchar(255) NOT NULL,
  `postcode` varchar(5) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `specializations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specializations`)),
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contractors`
--

INSERT INTO `contractors` (`id`, `user_id`, `state_id`, `company_name`, `registration_no`, `phone`, `whatsapp`, `email`, `district`, `postcode`, `latitude`, `longitude`, `bio`, `logo`, `specializations`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'Azam Bina Enterprise', 'SSM-001234567', '0139876543', '0139876543', 'azambina@email.com', 'Kota Bharu', '15000', 6.1254000, 102.2381000, 'Kontraktor binaan rumah kediaman di Kota Bharu. Berpengalaman lebih 10 tahun dalam pembinaan banglo dan rumah teres.', NULL, '[\"banglo\",\"teres\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(2, NULL, 1, 'Mutiara Bina Sdn Bhd', 'CIDB-G7-2024-0012', '0171234567', '0171234567', 'mutiara.bina@email.com', 'Machang', '18500', 5.7680000, 102.2140000, 'Pakar pembinaan rumah kampung moden dan banglo setingkat di kawasan Machang dan sekitar.', NULL, '[\"banglo\",\"rumah-kampung\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(3, NULL, 1, 'Aman Jaya Construction', NULL, '0121112233', '0121112233', NULL, 'Pasir Mas', '17000', 6.0500000, 102.1400000, 'Kontraktor berpengalaman untuk rumah semi-D dan teres di kawasan Pasir Mas.', NULL, '[\"semi-d\",\"teres\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(4, NULL, 1, 'Darul Naim Builder', NULL, '0194455667', NULL, NULL, 'Tanah Merah', '17500', 5.8100000, 102.1500000, 'Pembinaan rumah banglo dan rumah kontena.', NULL, '[\"banglo\",\"kontena\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(5, NULL, 1, 'Cahaya Timur Enterprise', NULL, '0162233445', '0162233445', NULL, 'Tumpat', '16200', 6.1960000, 102.1690000, 'Kontraktor rumah kampung moden di Tumpat dan sekitar.', NULL, '[\"rumah-kampung\",\"banglo\"]', 'pending', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(6, NULL, 1, 'Barakah Bina Corp', 'SSM-009988776', '0111223344', '0111223344', NULL, 'Kota Bharu', '15050', 6.1310000, 102.2450000, 'Kontraktor kelas G4 — rumah banglo dua tingkat dan semi-D.', NULL, '[\"banglo\",\"semi-d\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(7, NULL, 2, 'Pantai Timur Holdings', 'CIDB-G5-2023-0045', '0199887766', '0199887766', 'ptholdings@email.com', 'Kuala Terengganu', '20000', 5.3117000, 103.1324000, 'Kontraktor utama untuk pembinaan rumah kediaman di Kuala Terengganu. Mempunyai rekod projek yang terbukti.', NULL, '[\"banglo\",\"teres\",\"semi-d\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(8, NULL, 2, 'Ombak Bina Enterprise', NULL, '0131122334', '0131122334', NULL, 'Dungun', '23000', 4.7600000, 103.4200000, 'Pakar rumah banglo dan rumah kampung moden di Dungun dan kawasan selatan Terengganu.', NULL, '[\"banglo\",\"rumah-kampung\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(9, NULL, 2, 'Mega Bina Kemaman', 'SSM-005566778', '0147788990', '0147788990', NULL, 'Kemaman', '24000', 4.2300000, 103.4200000, 'Kontraktor rumah teres dan semi-D di kawasan Kemaman dan Chukai.', NULL, '[\"teres\",\"semi-d\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(10, NULL, 2, 'Idaman Bina Marang', NULL, '0166655443', NULL, NULL, 'Marang', '21600', 5.2100000, 103.2100000, 'Kontraktor rumah kontena dan rumah kampung moden di Marang.', NULL, '[\"kontena\",\"rumah-kampung\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(11, NULL, 2, 'KT Prestige Builder', NULL, '0189900112', '0189900112', NULL, 'Kuala Terengganu', '20400', 5.3200000, 103.1400000, 'Banglo mewah dan semi-D di kawasan bandar.', NULL, '[\"banglo\",\"semi-d\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(12, NULL, 2, 'Selasih Construction', NULL, '0102233445', NULL, NULL, 'Kuala Terengganu', '20100', 5.3050000, 103.1280000, 'Dalam proses kelulusan.', NULL, '[\"teres\"]', 'pending', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(13, NULL, 3, 'Kuantan Prima Sdn Bhd', 'CIDB-G6-2024-0088', '0191234567', '0191234567', 'kuantanprima@email.com', 'Kuantan', '25000', 3.8077000, 103.3260000, 'Kontraktor terkemuka di Kuantan dengan lebih 15 tahun pengalaman dalam pembinaan kediaman.', NULL, '[\"banglo\",\"teres\",\"semi-d\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(14, NULL, 3, 'Sri Pekan Builder', NULL, '0127766554', '0127766554', NULL, 'Pekan', '26600', 3.4900000, 103.3800000, 'Kontraktor tempatan untuk rumah banglo dan rumah kampung moden di Pekan.', NULL, '[\"banglo\",\"rumah-kampung\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(15, NULL, 3, 'Temerloh Gemilang Enterprise', 'SSM-003344556', '0133344556', '0133344556', NULL, 'Temerloh', '28000', 3.4500000, 102.4200000, 'Membina rumah kediaman di kawasan Temerloh dan Mentakab sejak 2010.', NULL, '[\"banglo\",\"semi-d\",\"rumah-kampung\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(16, NULL, 3, 'Bentong Bina Jaya', NULL, '0155544332', NULL, NULL, 'Bentong', '28700', 3.5200000, 101.9100000, 'Kontraktor di kawasan Bentong — rumah teres dan banglo.', NULL, '[\"teres\",\"banglo\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(17, NULL, 3, 'Inderapura Construction', NULL, '0177788990', '0177788990', NULL, 'Kuantan', '25200', 3.8150000, 103.3340000, 'Kontena dan rumah moden di Kuantan.', NULL, '[\"kontena\",\"banglo\"]', 'approved', '2026-04-12 23:04:01', '2026-04-12 23:04:01'),
(18, NULL, 3, 'Rompin Makmur Builder', NULL, '0109988776', NULL, NULL, 'Rompin', '26800', 2.8100000, 103.4900000, 'Belum diluluskan.', NULL, '[\"rumah-kampung\"]', 'pending', '2026-04-12 23:04:01', '2026-04-12 23:04:01');

-- --------------------------------------------------------

--
-- Table structure for table `cost_categories`
--

CREATE TABLE `cost_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cost_categories`
--

INSERT INTO `cost_categories` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Kerja Tanah', 'kerja-tanah', 'Earthwork, site clearing, compaction', 1, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(2, 'Struktur', 'struktur', 'Foundation, columns, beams, slab', 2, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(3, 'Dinding & Plaster', 'dinding-plaster', 'Walls, plastering, rendering', 3, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(4, 'Bumbung', 'bumbung', 'Roofing structure and sheets', 4, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(5, 'Tingkap & Pintu', 'tingkap-pintu', 'Windows and doors', 5, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(6, 'Elektrik', 'elektrik', 'Electrical wiring, switches, DB', 6, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(7, 'Paip & Sanitari', 'paip-sanitari', 'Plumbing, sanitary fittings', 7, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(8, 'Kemasan', 'kemasan', 'Tiles, paint, ceiling finishing', 8, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(9, 'Lain-lain', 'lain-lain', 'Permit, plan fees, consultant', 9, '2026-04-12 22:29:15', '2026-04-12 22:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `cost_rates`
--

CREATE TABLE `cost_rates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `cost_category_id` bigint(20) UNSIGNED NOT NULL,
  `house_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rate_per_sqft` decimal(10,2) NOT NULL,
  `effective_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cost_rates`
--

INSERT INTO `cost_rates` (`id`, `state_id`, `cost_category_id`, `house_type_id`, `rate_per_sqft`, `effective_date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 10.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(2, 2, 1, NULL, 10.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(3, 3, 1, NULL, 12.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(4, 1, 2, NULL, 55.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(5, 2, 2, NULL, 55.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(6, 3, 2, NULL, 60.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(7, 1, 3, NULL, 18.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(8, 2, 3, NULL, 18.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(9, 3, 3, NULL, 20.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(10, 1, 4, NULL, 23.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(11, 2, 4, NULL, 23.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(12, 3, 4, NULL, 25.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(13, 1, 5, NULL, 10.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(14, 2, 5, NULL, 10.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(15, 3, 5, NULL, 11.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(16, 1, 6, NULL, 10.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(17, 2, 6, NULL, 10.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(18, 3, 6, NULL, 10.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(19, 1, 7, NULL, 8.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(20, 2, 7, NULL, 8.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(21, 3, 7, NULL, 8.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(22, 1, 8, NULL, 27.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(23, 2, 8, NULL, 27.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(24, 3, 8, NULL, 30.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(25, 1, 9, NULL, 12.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(26, 2, 9, NULL, 12.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(27, 3, 9, NULL, 12.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `estimates`
--

CREATE TABLE `estimates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `session_id` varchar(100) NOT NULL,
  `house_type_id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `built_up_sqft` int(10) UNSIGNED NOT NULL,
  `floors` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `lot_width` decimal(8,2) DEFAULT NULL,
  `lot_depth` decimal(8,2) DEFAULT NULL,
  `total_cost` decimal(12,2) NOT NULL,
  `cost_breakdown` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`cost_breakdown`)),
  `material_breakdown` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`material_breakdown`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `estimates`
--

INSERT INTO `estimates` (`id`, `session_id`, `house_type_id`, `state_id`, `built_up_sqft`, `floors`, `lot_width`, `lot_depth`, `total_cost`, `cost_breakdown`, `material_breakdown`, `created_at`) VALUES
(1, 'EzlY1qLnWJcKNKySVLM2tHQktFSctdDdstMP1i9T', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 06:34:57'),
(2, 'EzlY1qLnWJcKNKySVLM2tHQktFSctdDdstMP1i9T', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 06:34:57'),
(3, 'q9mVmkT6nKRtqqcaAYUA57oWg7ITXvDh2yaueEWO', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 06:38:56'),
(4, 'l7GfytmuhYB59p2PLuPc11IZAZJ1hmI2vVQzY0u7', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 06:40:33'),
(5, 'l7GfytmuhYB59p2PLuPc11IZAZJ1hmI2vVQzY0u7', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 06:40:33'),
(6, '9VXFdXp42B8i4V8SfDGX6LGZsZN8iAWxarNBAfpy', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 07:21:22'),
(7, '9VXFdXp42B8i4V8SfDGX6LGZsZN8iAWxarNBAfpy', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 07:21:22'),
(8, 'LZM8dgYgRX8pgBvYte3IJSryjDFMhpcoUwsTqXvE', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 07:21:23'),
(9, 'LZM8dgYgRX8pgBvYte3IJSryjDFMhpcoUwsTqXvE', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 07:21:23'),
(10, 'KsG93rdT3XTlTYasYEuNc8eW1nA1FTmKJPjEUM59', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 07:32:35'),
(11, 'KsG93rdT3XTlTYasYEuNc8eW1nA1FTmKJPjEUM59', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 07:32:35'),
(12, 'CTBObcNjgbGo1erRvop7jRYQxxWqXgONp8PMZzSO', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 11:53:45'),
(13, 'CTBObcNjgbGo1erRvop7jRYQxxWqXgONp8PMZzSO', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 11:53:45'),
(14, 'anrMaENtQiG92MnXdQoTtABBKM1dbyAwj8PNxcsX', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 12:03:40'),
(15, 'anrMaENtQiG92MnXdQoTtABBKM1dbyAwj8PNxcsX', 1, 1, 1200, 1, NULL, NULL, 230340.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":12000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":66000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":22200},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":27600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":12000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":12000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":9600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":33000},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":15000}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":420,\"price_per_unit\":22,\"total_cost\":9240},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.44,\"price_per_unit\":250,\"total_cost\":360},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.2,\"price_per_unit\":280,\"total_cost\":336},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":4.8,\"price_per_unit\":3200,\"total_cost\":15360},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":9600,\"price_per_unit\":1.2,\"total_cost\":11520},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":144,\"price_per_unit\":32,\"total_cost\":4608},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":132,\"price_per_unit\":45,\"total_cost\":5940},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":30,\"price_per_unit\":65,\"total_cost\":1950},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":180,\"price_per_unit\":18,\"total_cost\":3240},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":96,\"price_per_unit\":12,\"total_cost\":1152},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":1800,\"price_per_unit\":2.5,\"total_cost\":4500}]', '2026-04-13 12:03:40'),
(16, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 2, 1, 2200, 1, NULL, NULL, 422290.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":22000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":121000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":40700},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":50600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":22000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":22000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":17600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":60500},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":27500}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":770,\"price_per_unit\":22,\"total_cost\":16940},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":2.64,\"price_per_unit\":250,\"total_cost\":660},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":2.2,\"price_per_unit\":280,\"total_cost\":616},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":8.8,\"price_per_unit\":3200,\"total_cost\":28160},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":17600,\"price_per_unit\":1.2,\"total_cost\":21120},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":264,\"price_per_unit\":32,\"total_cost\":8448},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":242,\"price_per_unit\":45,\"total_cost\":10890},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":55,\"price_per_unit\":65,\"total_cost\":3575},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":330,\"price_per_unit\":18,\"total_cost\":5940},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":176,\"price_per_unit\":12,\"total_cost\":2112},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":3300,\"price_per_unit\":2.5,\"total_cost\":8250}]', '2026-04-14 01:50:25'),
(17, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 2, 1, 2200, 1, NULL, NULL, 422290.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":22000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":121000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":40700},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":50600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":22000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":22000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":17600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":60500},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":27500}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":770,\"price_per_unit\":22,\"total_cost\":16940},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":2.64,\"price_per_unit\":250,\"total_cost\":660},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":2.2,\"price_per_unit\":280,\"total_cost\":616},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":8.8,\"price_per_unit\":3200,\"total_cost\":28160},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":17600,\"price_per_unit\":1.2,\"total_cost\":21120},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":264,\"price_per_unit\":32,\"total_cost\":8448},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":242,\"price_per_unit\":45,\"total_cost\":10890},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":55,\"price_per_unit\":65,\"total_cost\":3575},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":330,\"price_per_unit\":18,\"total_cost\":5940},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":176,\"price_per_unit\":12,\"total_cost\":2112},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":3300,\"price_per_unit\":2.5,\"total_cost\":8250}]', '2026-04-14 01:50:25'),
(18, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 2, 1, 2200, 1, NULL, NULL, 422290.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":22000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":121000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":40700},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":50600},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":22000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":22000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":17600},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":60500},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":27500}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":770,\"price_per_unit\":22,\"total_cost\":16940},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":2.64,\"price_per_unit\":250,\"total_cost\":660},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":2.2,\"price_per_unit\":280,\"total_cost\":616},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":8.8,\"price_per_unit\":3200,\"total_cost\":28160},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":17600,\"price_per_unit\":1.2,\"total_cost\":21120},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":264,\"price_per_unit\":32,\"total_cost\":8448},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":242,\"price_per_unit\":45,\"total_cost\":10890},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":55,\"price_per_unit\":65,\"total_cost\":3575},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":330,\"price_per_unit\":18,\"total_cost\":5940},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":176,\"price_per_unit\":12,\"total_cost\":2112},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":3300,\"price_per_unit\":2.5,\"total_cost\":8250}]', '2026-04-14 01:50:35'),
(19, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 6, 2, 2500, 2, NULL, NULL, 723662.50, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":25000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":220000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":78625},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":57500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":37500},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":40000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":28000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":130625},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":40625}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":1400,\"price_per_unit\":23,\"total_cost\":32200},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":4.8,\"price_per_unit\":260,\"total_cost\":1248},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":4,\"price_per_unit\":290,\"total_cost\":1160},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":16,\"price_per_unit\":3300,\"total_cost\":52800},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":32000,\"price_per_unit\":1.3,\"total_cost\":41600},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":300,\"price_per_unit\":33,\"total_cost\":9900},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":522.5,\"price_per_unit\":46,\"total_cost\":24035},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":118.75,\"price_per_unit\":65,\"total_cost\":7718.75},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":375,\"price_per_unit\":19,\"total_cost\":7125},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":260,\"price_per_unit\":12.5,\"total_cost\":3250},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":4875,\"price_per_unit\":2.6,\"total_cost\":12675}]', '2026-04-14 01:51:55'),
(20, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 6, 2, 2500, 2, NULL, NULL, 723662.50, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":25000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":220000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":78625},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":57500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":37500},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":40000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":28000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":130625},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":40625}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":1400,\"price_per_unit\":23,\"total_cost\":32200},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":4.8,\"price_per_unit\":260,\"total_cost\":1248},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":4,\"price_per_unit\":290,\"total_cost\":1160},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":16,\"price_per_unit\":3300,\"total_cost\":52800},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":32000,\"price_per_unit\":1.3,\"total_cost\":41600},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":300,\"price_per_unit\":33,\"total_cost\":9900},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":522.5,\"price_per_unit\":46,\"total_cost\":24035},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":118.75,\"price_per_unit\":65,\"total_cost\":7718.75},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":375,\"price_per_unit\":19,\"total_cost\":7125},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":260,\"price_per_unit\":12.5,\"total_cost\":3250},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":4875,\"price_per_unit\":2.6,\"total_cost\":12675}]', '2026-04-14 01:51:55'),
(21, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 1, 1, 1500, 1, NULL, NULL, 287925.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":15000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":82500},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":27750},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":34500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":15000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":15000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":12000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":41250},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":18750}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":525,\"price_per_unit\":22,\"total_cost\":11550},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.8,\"price_per_unit\":250,\"total_cost\":450},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.5,\"price_per_unit\":280,\"total_cost\":420},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":6,\"price_per_unit\":3200,\"total_cost\":19200},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":12000,\"price_per_unit\":1.2,\"total_cost\":14400},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":180,\"price_per_unit\":32,\"total_cost\":5760},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":165,\"price_per_unit\":45,\"total_cost\":7425},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":37.5,\"price_per_unit\":65,\"total_cost\":2437.5},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":225,\"price_per_unit\":18,\"total_cost\":4050},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":120,\"price_per_unit\":12,\"total_cost\":1440},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":2250,\"price_per_unit\":2.5,\"total_cost\":5625}]', '2026-04-14 01:55:19'),
(22, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 2, 1, 1500, 1, NULL, NULL, 287925.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":15000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":82500},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":27750},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":34500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":15000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":15000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":12000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":41250},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":18750}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":525,\"price_per_unit\":22,\"total_cost\":11550},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.8,\"price_per_unit\":250,\"total_cost\":450},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.5,\"price_per_unit\":280,\"total_cost\":420},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":6,\"price_per_unit\":3200,\"total_cost\":19200},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":12000,\"price_per_unit\":1.2,\"total_cost\":14400},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":180,\"price_per_unit\":32,\"total_cost\":5760},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":165,\"price_per_unit\":45,\"total_cost\":7425},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":37.5,\"price_per_unit\":65,\"total_cost\":2437.5},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":225,\"price_per_unit\":18,\"total_cost\":4050},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":120,\"price_per_unit\":12,\"total_cost\":1440},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":2250,\"price_per_unit\":2.5,\"total_cost\":5625}]', '2026-04-14 01:55:19'),
(23, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 3, 1, 1500, 1, NULL, NULL, 287925.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":15000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":82500},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":27750},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":34500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":15000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":15000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":12000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":41250},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":18750}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":525,\"price_per_unit\":22,\"total_cost\":11550},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.8,\"price_per_unit\":250,\"total_cost\":450},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.5,\"price_per_unit\":280,\"total_cost\":420},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":6,\"price_per_unit\":3200,\"total_cost\":19200},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":12000,\"price_per_unit\":1.2,\"total_cost\":14400},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":180,\"price_per_unit\":32,\"total_cost\":5760},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":165,\"price_per_unit\":45,\"total_cost\":7425},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":37.5,\"price_per_unit\":65,\"total_cost\":2437.5},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":225,\"price_per_unit\":18,\"total_cost\":4050},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":120,\"price_per_unit\":12,\"total_cost\":1440},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":2250,\"price_per_unit\":2.5,\"total_cost\":5625}]', '2026-04-14 01:55:19'),
(24, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 2, 1, 1500, 1, NULL, NULL, 287925.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":15000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":82500},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":27750},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":34500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":15000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":15000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":12000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":41250},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":18750}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":525,\"price_per_unit\":22,\"total_cost\":11550},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.8,\"price_per_unit\":250,\"total_cost\":450},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.5,\"price_per_unit\":280,\"total_cost\":420},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":6,\"price_per_unit\":3200,\"total_cost\":19200},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":12000,\"price_per_unit\":1.2,\"total_cost\":14400},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":180,\"price_per_unit\":32,\"total_cost\":5760},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":165,\"price_per_unit\":45,\"total_cost\":7425},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":37.5,\"price_per_unit\":65,\"total_cost\":2437.5},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":225,\"price_per_unit\":18,\"total_cost\":4050},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":120,\"price_per_unit\":12,\"total_cost\":1440},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":2250,\"price_per_unit\":2.5,\"total_cost\":5625}]', '2026-04-14 01:55:26'),
(25, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 2, 1, 1500, 1, NULL, NULL, 287925.00, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":15000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":82500},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":27750},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":34500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":15000},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":15000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":12000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":41250},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":18750}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":525,\"price_per_unit\":22,\"total_cost\":11550},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":1.8,\"price_per_unit\":250,\"total_cost\":450},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":1.5,\"price_per_unit\":280,\"total_cost\":420},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":6,\"price_per_unit\":3200,\"total_cost\":19200},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":12000,\"price_per_unit\":1.2,\"total_cost\":14400},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":180,\"price_per_unit\":32,\"total_cost\":5760},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":165,\"price_per_unit\":45,\"total_cost\":7425},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":37.5,\"price_per_unit\":65,\"total_cost\":2437.5},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":225,\"price_per_unit\":18,\"total_cost\":4050},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":120,\"price_per_unit\":12,\"total_cost\":1440},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":2250,\"price_per_unit\":2.5,\"total_cost\":5625}]', '2026-04-14 01:55:26');
INSERT INTO `estimates` (`id`, `session_id`, `house_type_id`, `state_id`, `built_up_sqft`, `floors`, `lot_width`, `lot_depth`, `total_cost`, `cost_breakdown`, `material_breakdown`, `created_at`) VALUES
(26, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 2, 1, 2500, 2, NULL, NULL, 723662.50, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":25000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":220000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":78625},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":57500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":37500},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":40000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":28000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":130625},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":40625}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":1400,\"price_per_unit\":22,\"total_cost\":30800},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":4.8,\"price_per_unit\":250,\"total_cost\":1200},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":4,\"price_per_unit\":280,\"total_cost\":1120},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":16,\"price_per_unit\":3200,\"total_cost\":51200},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":32000,\"price_per_unit\":1.2,\"total_cost\":38400},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":300,\"price_per_unit\":32,\"total_cost\":9600},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":522.5,\"price_per_unit\":45,\"total_cost\":23512.5},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":118.75,\"price_per_unit\":65,\"total_cost\":7718.75},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":375,\"price_per_unit\":18,\"total_cost\":6750},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":260,\"price_per_unit\":12,\"total_cost\":3120},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":4875,\"price_per_unit\":2.5,\"total_cost\":12187.5}]', '2026-04-14 01:55:43'),
(27, 'Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', 2, 1, 2500, 2, NULL, NULL, 723662.50, '[{\"name\":\"Kerja Tanah\",\"slug\":\"kerja-tanah\",\"rate\":10,\"cost\":25000},{\"name\":\"Struktur\",\"slug\":\"struktur\",\"rate\":55,\"cost\":220000},{\"name\":\"Dinding & Plaster\",\"slug\":\"dinding-plaster\",\"rate\":18.5,\"cost\":78625},{\"name\":\"Bumbung\",\"slug\":\"bumbung\",\"rate\":23,\"cost\":57500},{\"name\":\"Tingkap & Pintu\",\"slug\":\"tingkap-pintu\",\"rate\":10,\"cost\":37500},{\"name\":\"Elektrik\",\"slug\":\"elektrik\",\"rate\":10,\"cost\":40000},{\"name\":\"Paip & Sanitari\",\"slug\":\"paip-sanitari\",\"rate\":8,\"cost\":28000},{\"name\":\"Kemasan\",\"slug\":\"kemasan\",\"rate\":27.5,\"cost\":130625},{\"name\":\"Lain-lain\",\"slug\":\"lain-lain\",\"rate\":12.5,\"cost\":40625}]', '[{\"name\":\"Simen\",\"unit\":\"beg\",\"quantity\":1400,\"price_per_unit\":22,\"total_cost\":30800},{\"name\":\"Pasir\",\"unit\":\"lori\",\"quantity\":4.8,\"price_per_unit\":250,\"total_cost\":1200},{\"name\":\"Batu\",\"unit\":\"lori\",\"quantity\":4,\"price_per_unit\":280,\"total_cost\":1120},{\"name\":\"Besi\",\"unit\":\"tan\",\"quantity\":16,\"price_per_unit\":3200,\"total_cost\":51200},{\"name\":\"Bata\\/Blok\",\"unit\":\"unit\",\"quantity\":32000,\"price_per_unit\":1.2,\"total_cost\":38400},{\"name\":\"Atap\",\"unit\":\"keping\",\"quantity\":300,\"price_per_unit\":32,\"total_cost\":9600},{\"name\":\"Jubin\",\"unit\":\"kotak\",\"quantity\":522.5,\"price_per_unit\":45,\"total_cost\":23512.5},{\"name\":\"Cat\",\"unit\":\"tin\",\"quantity\":118.75,\"price_per_unit\":65,\"total_cost\":7718.75},{\"name\":\"Kayu\",\"unit\":\"batang\",\"quantity\":375,\"price_per_unit\":18,\"total_cost\":6750},{\"name\":\"Paip PVC\",\"unit\":\"batang\",\"quantity\":260,\"price_per_unit\":12,\"total_cost\":3120},{\"name\":\"Wayar Elektrik\",\"unit\":\"meter\",\"quantity\":4875,\"price_per_unit\":2.5,\"total_cost\":12187.5}]', '2026-04-14 01:55:43');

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
-- Table structure for table `floor_plans`
--

CREATE TABLE `floor_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `house_type_id` bigint(20) UNSIGNED NOT NULL,
  `variant_name` varchar(255) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `rooms` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`rooms`)),
  `sqft_min` int(10) UNSIGNED DEFAULT NULL,
  `sqft_max` int(10) UNSIGNED DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `house_types`
--

CREATE TABLE `house_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(500) DEFAULT NULL,
  `min_sqft` int(10) UNSIGNED NOT NULL DEFAULT 600,
  `max_sqft` int(10) UNSIGNED NOT NULL DEFAULT 5000,
  `default_rooms` tinyint(3) UNSIGNED NOT NULL DEFAULT 3,
  `default_bathrooms` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `floors` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `house_types`
--

INSERT INTO `house_types` (`id`, `name`, `slug`, `description`, `thumbnail`, `min_sqft`, `max_sqft`, `default_rooms`, `default_bathrooms`, `floors`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Rumah Banglo Setingkat', 'rumah-banglo-setingkat', 'Rumah banglo satu tingkat yang luas dan selesa. Sesuai untuk keluarga kecil hingga sederhana.', NULL, 800, 2500, 3, 2, 1, 1, 1, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(2, 'Rumah Banglo Dua Tingkat', 'rumah-banglo-dua-tingkat', 'Rumah banglo dua tingkat dengan ruang lebih luas. Sesuai untuk keluarga besar.', NULL, 1200, 5000, 4, 3, 2, 1, 2, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(3, 'Rumah Teres', 'rumah-teres', 'Rumah teres setingkat atau dua tingkat. Pilihan ekonomi untuk lot kecil.', NULL, 600, 1800, 3, 2, 1, 1, 3, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(4, 'Rumah Berkembar (Semi-D)', 'rumah-berkembar', 'Rumah berkembar dengan satu dinding dikongsi. Lebih luas daripada teres.', NULL, 800, 2500, 4, 2, 1, 1, 4, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(5, 'Rumah Kampung Moden', 'rumah-kampung-moden', 'Reka bentuk moden dengan sentuhan tradisional Pantai Timur. Bumbung tinggi, beranda luas.', NULL, 800, 2000, 3, 2, 1, 1, 5, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(6, 'Rumah Banglo (Bungalow)', 'rumah-banglo', 'Banglo mewah dengan rekaan kontemporari. Ruang tamu luas dan taman sekeliling.', NULL, 1500, 5000, 5, 3, 1, 1, 6, '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(7, 'Rumah Kontena', 'rumah-kontena', 'Rumah daripada kontena yang diubahsuai. Kos rendah, pembinaan cepat.', NULL, 400, 1200, 2, 1, 1, 1, 7, '2026-04-12 22:29:15', '2026-04-12 22:29:15');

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
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `name`, `slug`, `unit`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Simen', 'simen', 'beg', 'Cement 50kg bags', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(2, 'Pasir', 'pasir', 'lori', 'Sand (lorry loads)', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(3, 'Batu', 'batu', 'lori', 'Aggregate (lorry loads)', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(4, 'Besi', 'besi', 'tan', 'Steel reinforcement bars', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(5, 'Bata/Blok', 'bata-blok', 'unit', 'Bricks or concrete blocks', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(6, 'Atap', 'atap', 'keping', 'Roofing sheets (metal deck)', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(7, 'Jubin', 'jubin', 'kotak', 'Floor/wall tiles (boxes)', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(8, 'Cat', 'cat', 'tin', 'Paint (5L tins)', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(9, 'Kayu', 'kayu', 'batang', 'Timber pieces', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(10, 'Paip PVC', 'paip-pvc', 'batang', 'PVC pipes (10ft lengths)', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(11, 'Wayar Elektrik', 'wayar-elektrik', 'meter', 'Electrical wiring', '2026-04-12 22:29:15', '2026-04-12 22:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `material_formulas`
--

CREATE TABLE `material_formulas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `house_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity_per_sqft` decimal(10,4) NOT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `material_formulas`
--

INSERT INTO `material_formulas` (`id`, `material_id`, `house_type_id`, `quantity_per_sqft`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 0.3500, '~0.35 beg simen per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(2, 2, NULL, 0.0012, '~0.0012 lori pasir per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(3, 3, NULL, 0.0010, '~0.001 lori batu per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(4, 4, NULL, 0.0040, '~0.004 tan besi per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(5, 5, NULL, 8.0000, '~8 unit blok per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(6, 6, NULL, 0.1200, '~0.12 keping atap per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(7, 7, NULL, 0.1100, '~0.11 kotak jubin per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(8, 8, NULL, 0.0250, '~0.025 tin cat per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(9, 9, NULL, 0.1500, '~0.15 batang kayu per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(10, 10, NULL, 0.0800, '~0.08 batang paip per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(11, 11, NULL, 1.5000, '~1.5 meter wayar per kps', '2026-04-12 22:29:15', '2026-04-12 22:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `material_prices`
--

CREATE TABLE `material_prices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `material_id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `price_per_unit` decimal(10,2) NOT NULL,
  `effective_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `material_prices`
--

INSERT INTO `material_prices` (`id`, `material_id`, `state_id`, `price_per_unit`, `effective_date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 22.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(2, 1, 2, 23.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(3, 1, 3, 24.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(4, 2, 1, 250.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(5, 2, 2, 260.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(6, 2, 3, 280.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(7, 3, 1, 280.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(8, 3, 2, 290.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(9, 3, 3, 310.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(10, 4, 1, 3200.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(11, 4, 2, 3300.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(12, 4, 3, 3400.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(13, 5, 1, 1.20, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(14, 5, 2, 1.30, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(15, 5, 3, 1.30, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(16, 6, 1, 32.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(17, 6, 2, 33.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(18, 6, 3, 35.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(19, 7, 1, 45.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(20, 7, 2, 46.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(21, 7, 3, 48.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(22, 8, 1, 65.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(23, 8, 2, 65.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(24, 8, 3, 68.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(25, 9, 1, 18.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(26, 9, 2, 19.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(27, 9, 3, 20.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(28, 10, 1, 12.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(29, 10, 2, 12.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(30, 10, 3, 13.00, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(31, 11, 1, 2.50, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(32, 11, 2, 2.60, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(33, 11, 3, 2.70, '2026-04-01', '2026-04-12 22:29:15', '2026-04-12 22:29:15');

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
(4, '2026_04_13_000001_create_states_table', 1),
(5, '2026_04_13_000002_add_role_to_users_table', 1),
(6, '2026_04_13_000003_create_house_types_table', 1),
(7, '2026_04_13_000004_create_floor_plans_table', 1),
(8, '2026_04_13_000005_create_cost_categories_table', 1),
(9, '2026_04_13_000006_create_cost_rates_table', 1),
(10, '2026_04_13_000007_create_materials_table', 1),
(11, '2026_04_13_000008_create_material_prices_table', 1),
(12, '2026_04_13_000009_create_material_formulas_table', 1),
(13, '2026_04_13_000010_create_estimates_table', 1),
(14, '2026_04_13_100001_create_contractors_table', 2),
(15, '2026_04_13_100002_create_reviews_table', 2),
(16, '2026_04_13_100001_create_audit_logs_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `contractor_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewer_name` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('1eCnxw5Qky0pFwXaDTsk4GqWyye0LmYnrGMMtBPx', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiIyUHhncGQ4YUNXajl2ckZodm42ZnJYQzZZN1djUDhhREhMMnZaSlVIIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1776127723),
('2zA8EanhbYqJoksLhBkiSVg8eHJnA3hXRWuR87Xl', NULL, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJVb0QydzFjeFpuR3BidXdOYmJrU2JUTXZwTGFjSDBsQTBLV0RRYml0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1776127892),
('59WRYNWtunC0KHS1Ov6wczD7qJ0RedXH6C3WUnDO', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJ2M240QlBBdk5nWG45QlZoNzM0VW5pS09oTDZzUEp0SUNGMUxqd3RTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1776127730),
('5A8CCuHywmvgPL4p4QKIJT0Ku680Ui6iYgAxhT3c', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJJTk9Ha252SHpTZ0tLRUZZMkxXSzlGNWFFaEY0TUFYVUhjb09XQldHIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvY29udHJhY3RvcnNcLzFcL2VkaXQiLCJyb3V0ZSI6ImFkbWluLmNvbnRyYWN0b3JzLmVkaXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1776127853),
('9yRRROi7aCJhnj3bOScV0njMzB2SXFkYHXa9xi5G', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJkQVk5dG40THBrUGpjMjdXWXppa2dlaGdyWXd3a3ZQZFExY25hakh6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvYXVkaXQtbG9nIiwicm91dGUiOiJhZG1pbi5hdWRpdC1sb2cuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1776127708),
('Amfs0pwiSAw1SrELpVeuSxIxEFsqD7TRXQNNZeqF', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:149.0) Gecko/20100101 Firefox/149.0', 'eyJfdG9rZW4iOiJUOFNUSVRoUWNtazJBQVZRNmJZSTBydTNMNDlXQ1p5NEc0Ylc1WjVtIiwibG9jYWxlIjoiZW4iLCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2NvbnRyYWN0b3JzXC82Iiwicm91dGUiOiJjb250cmFjdG9ycy5zaG93In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1776131839),
('AXew7csAYJ7DMSYgtkoqfTHaegY5gKTZCthSZNgD', NULL, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiI4R0NrSU55MFVYOFp6blNMWVppd1lUVHQwTzBocGhnTFl4WmJiemhKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9jb250cmFjdG9ycyIsInJvdXRlIjoiY29udHJhY3RvcnMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1776127892),
('De7dPjNzlkdhYIpbXaGPxkbOho9qX9b4E0ZyVfSk', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJRWURYVzJkNlpvWW9BWnVTelFmY2JmdWtoSDBOTXVBanJ3QzdhMjJCIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvYXVkaXQtbG9nIiwicm91dGUiOiJhZG1pbi5hdWRpdC1sb2cuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1776127790),
('HejZ3w7XpnnVpXCxc9Ss5fO9S8mu5Sjj0e6HC7Ap', NULL, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJ2aHVTaUJRS05wZnBMR1ZSaEVLekQ5djBvTlo4QndoTmtPaWRwQ2p4IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMVwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1776127853),
('j80mPZdgiHkz0ImwQmmV7HycbhHyowCmXcuYfyhp', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJiS0NzSWsxeWZWWjU3SmwzeXNIZTNVYllqTkZuMmRvaFd0Q05mTzVLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvYXVkaXQtbG9nIiwicm91dGUiOiJhZG1pbi5hdWRpdC1sb2cuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1776127844),
('KkXJJebM77jZt7UTOhFTZLiVstIIBsoDaDjZGqAT', NULL, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJ5aTQ3QnJTdXUzVWlFTlMwQUJCYzF1NlJkWU9MaWhuQXNwUEJ5dWh4IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDFcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMVwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1776127696),
('rK5cQLzluM6B6ralCgAhxDuTAZoEKikZftU8na7M', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiI0NXgwZzdUR09aekF5QUkxbGJmemdjZGxka1BCS1dvdVAwYWxFYnRNIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1776127780),
('WfxsB2JbrTrdxbYTVE21BTNRPNBoBG5M2EOTxhHR', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJaWk5XUkpnRjZlZVI1UmdMTlVKMTE5SnFiWkFUME56aGcxc3p5dzNMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvaG91c2UtdHlwZXNcL3J1bWFoLWJhbmdsby1zZXRpbmdrYXRcL2VkaXQiLCJyb3V0ZSI6ImFkbWluLmhvdXNlLXR5cGVzLmVkaXQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1776127875),
('X2YQO51G8qhyqq6PZiOgmia07apEaFIH0a8uDlNE', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJjT1JpSktJRmZ0Q1dtNUN0QkJDODFyNjR6YTdWRHZKU1k5ME1IdjVXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1776127717),
('xGuitU8rn6YuBD2wyiTP8V1lXn3Iij80ylyTknGi', 1, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJNQ3JjaTNFTVFDdW1JVHJFdHlzSlNnTmxMUWdSUjIzaUhmckpkTEtvIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1776127739),
('ZlDH0y2hqD8ZdVm3QZ3wrYpcJ5WOwoJvo72vQY5f', NULL, '127.0.0.1', 'curl/8.7.1', 'eyJfdG9rZW4iOiJLeEJaMTdXQmtxMjlPMzBEZW84N3l3N2hUN0xCaXF1bFpEa05DTVdrIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAxXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1776127691);

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `name`, `code`, `created_at`, `updated_at`) VALUES
(1, 'Kelantan', 'KN', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(2, 'Terengganu', 'TG', '2026-04-12 22:29:15', '2026-04-12 22:29:15'),
(3, 'Pahang', 'PH', '2026-04-12 22:29:15', '2026-04-12 22:29:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'guest',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@bina.my', NULL, '$2y$12$5ve2zOJLmHlOTwR0HGhSJOIX..4G5p1zsDuPggz5O.JhIcgYiNyC.', 'admin', NULL, '2026-04-12 22:29:16', '2026-04-12 22:29:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`),
  ADD KEY `audit_logs_auditable_type_auditable_id_index` (`auditable_type`,`auditable_id`);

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
-- Indexes for table `contractors`
--
ALTER TABLE `contractors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contractors_user_id_foreign` (`user_id`),
  ADD KEY `contractors_state_id_status_index` (`state_id`,`status`),
  ADD KEY `contractors_postcode_index` (`postcode`),
  ADD KEY `contractors_latitude_longitude_index` (`latitude`,`longitude`);

--
-- Indexes for table `cost_categories`
--
ALTER TABLE `cost_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cost_categories_slug_unique` (`slug`);

--
-- Indexes for table `cost_rates`
--
ALTER TABLE `cost_rates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cost_rates_composite` (`state_id`,`cost_category_id`,`house_type_id`,`effective_date`),
  ADD KEY `cost_rates_cost_category_id_foreign` (`cost_category_id`),
  ADD KEY `cost_rates_house_type_id_foreign` (`house_type_id`),
  ADD KEY `idx_cost_rates_lookup` (`state_id`,`cost_category_id`,`house_type_id`,`effective_date`);

--
-- Indexes for table `estimates`
--
ALTER TABLE `estimates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estimates_state_id_foreign` (`state_id`),
  ADD KEY `idx_estimates_analytics` (`house_type_id`,`state_id`,`created_at`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `floor_plans`
--
ALTER TABLE `floor_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_floor_plans_house_type` (`house_type_id`);

--
-- Indexes for table `house_types`
--
ALTER TABLE `house_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `house_types_slug_unique` (`slug`),
  ADD KEY `idx_house_types_active_sort` (`is_active`,`sort_order`);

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
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `materials_slug_unique` (`slug`);

--
-- Indexes for table `material_formulas`
--
ALTER TABLE `material_formulas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_material_formula` (`material_id`,`house_type_id`),
  ADD KEY `material_formulas_house_type_id_foreign` (`house_type_id`);

--
-- Indexes for table `material_prices`
--
ALTER TABLE `material_prices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `material_prices_state_id_foreign` (`state_id`),
  ADD KEY `idx_material_prices_lookup` (`material_id`,`state_id`,`effective_date`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_contractor_id_status_index` (`contractor_id`,`status`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `states_code_unique` (`code`);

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
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contractors`
--
ALTER TABLE `contractors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `cost_categories`
--
ALTER TABLE `cost_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cost_rates`
--
ALTER TABLE `cost_rates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `estimates`
--
ALTER TABLE `estimates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `floor_plans`
--
ALTER TABLE `floor_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `house_types`
--
ALTER TABLE `house_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `material_formulas`
--
ALTER TABLE `material_formulas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `material_prices`
--
ALTER TABLE `material_prices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contractors`
--
ALTER TABLE `contractors`
  ADD CONSTRAINT `contractors_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contractors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cost_rates`
--
ALTER TABLE `cost_rates`
  ADD CONSTRAINT `cost_rates_cost_category_id_foreign` FOREIGN KEY (`cost_category_id`) REFERENCES `cost_categories` (`id`),
  ADD CONSTRAINT `cost_rates_house_type_id_foreign` FOREIGN KEY (`house_type_id`) REFERENCES `house_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `cost_rates_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`);

--
-- Constraints for table `estimates`
--
ALTER TABLE `estimates`
  ADD CONSTRAINT `estimates_house_type_id_foreign` FOREIGN KEY (`house_type_id`) REFERENCES `house_types` (`id`),
  ADD CONSTRAINT `estimates_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`);

--
-- Constraints for table `floor_plans`
--
ALTER TABLE `floor_plans`
  ADD CONSTRAINT `floor_plans_house_type_id_foreign` FOREIGN KEY (`house_type_id`) REFERENCES `house_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `material_formulas`
--
ALTER TABLE `material_formulas`
  ADD CONSTRAINT `material_formulas_house_type_id_foreign` FOREIGN KEY (`house_type_id`) REFERENCES `house_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `material_formulas_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`);

--
-- Constraints for table `material_prices`
--
ALTER TABLE `material_prices`
  ADD CONSTRAINT `material_prices_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`),
  ADD CONSTRAINT `material_prices_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_contractor_id_foreign` FOREIGN KEY (`contractor_id`) REFERENCES `contractors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
