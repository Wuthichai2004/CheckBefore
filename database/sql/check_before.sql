-- phpMyAdmin SQL Dump
-- Clean starter database for Check Before (sanitized: no sessions, cache, or local-only photo paths)
-- Database: `check_before`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `branches` (`id`, `school_id`, `name`, `address`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'สาขาลาดพร้าว', '123 ถ.ลาดพร้าว เขตจตุจักร กรุงเทพมหานคร', 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(2, 1, 'สาขาบางนา', '456 ถ.บางนา-ตราด เขตบางนา กรุงเทพมหานคร', 1, '2026-12-20 19:22:33', '2026-12-20 20:21:01'),
(3, 2, 'สาขาเชียงใหม่', '99 ถ.ห้วยแก้ว อ.เมือง เชียงใหม่', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34');

-- --------------------------------------------------------

--
-- Table structure for table `branch_form`
--

CREATE TABLE `branch_form` (
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `form_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `branch_form` (`branch_id`, `form_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(2, 2),
(2, 3),
(3, 1),
(3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `forms`
--

CREATE TABLE `forms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `vehicle_type` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `forms` (`id`, `school_id`, `name`, `vehicle_type`, `description`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 'แบบตรวจสภาพรถยนต์มาตรฐานก่อนใช้งาน', 'รถยนต์', 'แบบฟอร์มกลางสำหรับตรวจสอบความพร้อมของรถยนต์สอนขับก่อนออกฝึกทุกครั้ง', 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33', NULL),
(2, NULL, 'แบบตรวจสภาพรถจักรยานยนต์มาตรฐานก่อนใช้งาน', 'รถจักรยานยนต์', 'แบบฟอร์มกลางสำหรับตรวจสอบความพร้อมของรถจักรยานยนต์สอนขับก่อนฝึกปฏิบัติ', 1, '2026-12-20 19:22:33', '2026-12-20 20:19:57', NULL),
(3, 1, 'แบบตรวจรถจักรยานยนต์ฝึกหัด (เฉพาะโรงเรียน)', 'รถจักรยานยนต์', NULL, 1, '2026-12-20 19:22:33', '2026-12-23 08:42:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `form_categories`
--

CREATE TABLE `form_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `form_categories` (`id`, `form_id`, `name`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'ภายนอกและยางรถ', 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(2, 1, 'ห้องเครื่องและของเหลว', 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(3, 1, 'ภายในห้องโดยสารและความปลอดภัย', 3, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(4, 2, 'ระบบบังคับเลี้ยว เบรก และยางรถ', 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(5, 2, 'ระบบไฟส่องสว่างและสัญญาณ', 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(6, 2, 'เครื่องยนต์ ระบบขับเคลื่อน และความปลอดภัย', 3, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(7, 3, 'ระบบพื้นฐานรถจักรยานยนต์', 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33');

-- --------------------------------------------------------

--
-- Table structure for table `form_items`
--

CREATE TABLE `form_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `form_category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `form_items` (`id`, `form_category_id`, `title`, `description`, `image_path`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'สภาพยางทั้ง 4 ล้อ และลมยางปกติ', NULL, NULL, 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(2, 1, 'ไฟหน้า ไฟเลี้ยว และไฟเบรกติดครบทุกดวง', NULL, NULL, 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(3, 1, 'กระจกมองข้างและกระจกมองหลังสะอาด ไม่แตกร้าว', NULL, NULL, 3, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(4, 2, 'ระดับน้ำมันเครื่องอยู่ในเกณฑ์ปกติ', NULL, NULL, 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(5, 2, 'ระดับน้ำหล่อเย็นและน้ำฉีดกระจกเพียงพอ', NULL, NULL, 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(6, 3, 'เข็มขัดนิรภัยใช้งานได้ปกติทุกที่นั่ง', NULL, NULL, 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(7, 3, 'เบรกมือและเบรกฝั่งครูฝึกทำงานปกติ', NULL, NULL, 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(8, 3, 'แตรและที่ปัดน้ำฝนใช้งานได้ปกติ', NULL, NULL, 3, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(9, 4, 'สภาพยางหน้า-หลัง ดอกยาง และลมยางปกติ', NULL, NULL, 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(10, 4, 'เบรกหน้าและเบรกหลังทำงานปกติ ไม่ติดขัด', NULL, NULL, 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(11, 4, 'แฮนด์บังคับเลี้ยวหมุนคล่อง ไม่สั่นคลอน', NULL, NULL, 3, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(12, 5, 'ไฟหน้า (สูง-ต่ำ) และไฟท้าย/ไฟเบรกติดสว่างปกติ', NULL, NULL, 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(13, 5, 'ไฟเลี้ยวซ้าย-ขวา และแตรทำงานปกติ', NULL, NULL, 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(14, 5, 'กระจกมองข้างซ้าย-ขวาครบถ้วน มองเห็นชัดเจน', NULL, NULL, 3, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(15, 6, 'โซ่/สายพานขับเคลื่อนตึงพอดีและสภาพพร้อมใช้งาน', NULL, NULL, 1, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(16, 6, 'ระดับน้ำมันเครื่องและเชื้อเพลิงเพียงพอ', NULL, NULL, 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(17, 6, 'ขาตั้งเดี่ยว-ขาตั้งคู่ และหมวกนิรภัยพร้อมใช้งาน', NULL, NULL, 3, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(18, 7, 'เบรกหน้า-หลังทำงานปกติ', NULL, NULL, 1, '2026-12-20 19:22:33', '2026-12-24 02:52:39'),
(19, 7, 'ไฟหน้า ไฟท้าย ไฟเลี้ยว และแตรทำงานปกติ', NULL, NULL, 2, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(20, 7, 'ดอกยางและลมยางพร้อมใช้งาน', NULL, NULL, 3, '2026-12-20 19:22:33', '2026-12-20 19:22:33');

-- --------------------------------------------------------

--
-- Table structure for table `inspections`
--

CREATE TABLE `inspections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `form_id` bigint(20) UNSIGNED NOT NULL,
  `vehicle_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `form_name` varchar(255) NOT NULL,
  `mileage` int(10) UNSIGNED NOT NULL,
  `note` text DEFAULT NULL,
  `pass_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `fail_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `inspected_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `inspections` (`id`, `school_id`, `branch_id`, `form_id`, `vehicle_id`, `user_id`, `form_name`, `mileage`, `note`, `pass_count`, `fail_count`, `inspected_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 4, 'แบบตรวจสภาพรถยนต์มาตรฐานก่อนใช้งาน', 45210, 'รถพร้อมใช้งานสำหรับรอบเช้า', 8, 0, '2026-12-20 17:22:34', '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(2, 1, 1, 2, 3, 4, 'แบบตรวจสภาพรถจักรยานยนต์มาตรฐานก่อนใช้งาน', 12450, 'รถจักรยานยนต์พร้อมฝึกปฏิบัติ', 9, 0, '2026-12-20 17:22:34', '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(3, 1, 1, 3, 4, 4, 'แบบตรวจรถจักรยานยนต์ฝึกหัด (เฉพาะโรงเรียน)', 10000, NULL, 3, 0, '2026-12-20 20:24:46', '2026-12-20 20:24:46', '2026-12-20 20:24:46');

-- --------------------------------------------------------

--
-- Table structure for table `inspection_answers`
--

CREATE TABLE `inspection_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `inspection_id` bigint(20) UNSIGNED NOT NULL,
  `form_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_name` varchar(255) NOT NULL,
  `item_title` varchar(255) NOT NULL,
  `result` varchar(10) NOT NULL,
  `note` text DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `inspection_answers` (`id`, `inspection_id`, `form_item_id`, `category_name`, `item_title`, `result`, `note`, `photo_path`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'ภายนอกและยางรถ', 'สภาพยางทั้ง 4 ล้อ และลมยางปกติ', 'pass', NULL, NULL, 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(2, 1, 2, 'ภายนอกและยางรถ', 'ไฟหน้า ไฟเลี้ยว และไฟเบรกติดครบทุกดวง', 'pass', NULL, NULL, 2, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(3, 1, 3, 'ภายนอกและยางรถ', 'กระจกมองข้างและกระจกมองหลังสะอาด ไม่แตกร้าว', 'pass', NULL, NULL, 3, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(4, 1, 4, 'ห้องเครื่องและของเหลว', 'ระดับน้ำมันเครื่องอยู่ในเกณฑ์ปกติ', 'pass', NULL, NULL, 4, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(5, 1, 5, 'ห้องเครื่องและของเหลว', 'ระดับน้ำหล่อเย็นและน้ำฉีดกระจกเพียงพอ', 'pass', NULL, NULL, 5, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(6, 1, 6, 'ภายในห้องโดยสารและความปลอดภัย', 'เข็มขัดนิรภัยใช้งานได้ปกติทุกที่นั่ง', 'pass', NULL, NULL, 6, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(7, 1, 7, 'ภายในห้องโดยสารและความปลอดภัย', 'เบรกมือและเบรกฝั่งครูฝึกทำงานปกติ', 'pass', NULL, NULL, 7, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(8, 1, 8, 'ภายในห้องโดยสารและความปลอดภัย', 'แตรและที่ปัดน้ำฝนใช้งานได้ปกติ', 'pass', NULL, NULL, 8, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(9, 2, 9, 'ระบบบังคับเลี้ยว เบรก และยางรถ', 'สภาพยางหน้า-หลัง ดอกยาง และลมยางปกติ', 'pass', NULL, NULL, 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(10, 2, 10, 'ระบบบังคับเลี้ยว เบรก และยางรถ', 'เบรกหน้าและเบรกหลังทำงานปกติ ไม่ติดขัด', 'pass', NULL, NULL, 2, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(11, 2, 11, 'ระบบบังคับเลี้ยว เบรก และยางรถ', 'แฮนด์บังคับเลี้ยวหมุนคล่อง ไม่สั่นคลอน', 'pass', NULL, NULL, 3, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(12, 2, 12, 'ระบบไฟส่องสว่างและสัญญาณ', 'ไฟหน้า (สูง-ต่ำ) และไฟท้าย/ไฟเบรกติดสว่างปกติ', 'pass', NULL, NULL, 4, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(13, 2, 13, 'ระบบไฟส่องสว่างและสัญญาณ', 'ไฟเลี้ยวซ้าย-ขวา และแตรทำงานปกติ', 'pass', NULL, NULL, 5, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(14, 2, 14, 'ระบบไฟส่องสว่างและสัญญาณ', 'กระจกมองข้างซ้าย-ขวาครบถ้วน มองเห็นชัดเจน', 'pass', NULL, NULL, 6, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(15, 2, 15, 'เครื่องยนต์ ระบบขับเคลื่อน และความปลอดภัย', 'โซ่/สายพานขับเคลื่อนตึงพอดีและสภาพพร้อมใช้งาน', 'pass', NULL, NULL, 7, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(16, 2, 16, 'เครื่องยนต์ ระบบขับเคลื่อน และความปลอดภัย', 'ระดับน้ำมันเครื่องและเชื้อเพลิงเพียงพอ', 'pass', NULL, NULL, 8, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(17, 2, 17, 'เครื่องยนต์ ระบบขับเคลื่อน และความปลอดภัย', 'ขาตั้งเดี่ยว-ขาตั้งคู่ และหมวกนิรภัยพร้อมใช้งาน', 'pass', NULL, NULL, 9, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(18, 3, 18, 'ระบบพื้นฐานรถจักรยานยนต์', 'เบรกหน้า-หลังทำงานปกติ', 'pass', NULL, NULL, 1, '2026-12-20 20:24:46', '2026-12-20 20:24:46'),
(19, 3, 19, 'ระบบพื้นฐานรถจักรยานยนต์', 'ไฟหน้า ไฟท้าย ไฟเลี้ยว และแตรทำงานปกติ', 'pass', NULL, NULL, 2, '2026-12-20 20:24:46', '2026-12-20 20:24:46'),
(20, 3, 20, 'ระบบพื้นฐานรถจักรยานยนต์', 'ดอกยางและลมยางพร้อมใช้งาน', 'pass', NULL, NULL, 3, '2026-12-20 20:24:46', '2026-12-20 20:24:46');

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

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_14_022227_create_permission_tables', 1),
(5, '2026_12_14_100000_create_check_before_tables', 1);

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

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 5),
(3, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 6),
(4, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 7);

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

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'dashboard.platform', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(2, 'schools.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(3, 'school-admins.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(4, 'central-forms.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(5, 'inspections.view', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(6, 'password.change-own', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(7, 'dashboard.school', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(8, 'school-forms.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(9, 'branches.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(10, 'branch-admins.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(11, 'branch-forms.assign', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(12, 'school-settings.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(13, 'reports.school', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(14, 'dashboard.branch', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(15, 'vehicles.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(16, 'inspectors.manage', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(17, 'inspections.create', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32');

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

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super-admin', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(2, 'school-admin', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(3, 'branch-admin', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32'),
(4, 'inspector', 'web', '2026-12-20 19:22:32', '2026-12-20 19:22:32');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(6, 1),
(6, 2),
(6, 3),
(6, 4),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 3),
(15, 3),
(16, 3),
(17, 4);

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `schools` (`id`, `name`, `logo_path`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'โรงเรียนสอนขับรถปลอดภัย', 'images/school-driver-logo.webp', 1, '2026-12-20 19:22:33', '2026-12-20 19:47:53'),
(2, 'โรงเรียนสอนขับรถก้าวหน้า', NULL, 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34');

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

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED DEFAULT NULL,
  `branch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `school_id`, `branch_id`, `name`, `username`, `email`, `password`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'ผู้ดูแลระบบหลัก', 'superadmin', NULL, '$2y$12$q9F3nl3Vih1V5nEpdd72Bec5NhikiDa.NeIIKwbJc1wyj4b8B4SLy', 1, NULL, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(2, 1, NULL, 'ผู้ดูแลโรงเรียนปลอดภัย', 'school1', NULL, '$2y$12$q9F3nl3Vih1V5nEpdd72Bec5NhikiDa.NeIIKwbJc1wyj4b8B4SLy', 1, NULL, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(3, 1, 1, 'หัวหน้าสาขาลาดพร้าว', 'branch1', NULL, '$2y$12$q9F3nl3Vih1V5nEpdd72Bec5NhikiDa.NeIIKwbJc1wyj4b8B4SLy', 1, NULL, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(4, 1, 1, 'ครูสมชาย ใจดี', 'inspector1', NULL, '$2y$12$q9F3nl3Vih1V5nEpdd72Bec5NhikiDa.NeIIKwbJc1wyj4b8B4SLy', 1, NULL, '2026-12-20 19:22:33', '2026-12-20 19:22:33'),
(5, 2, NULL, 'ผู้ดูแลโรงเรียนก้าวหน้า', 'school2', NULL, '$2y$12$q9F3nl3Vih1V5nEpdd72Bec5NhikiDa.NeIIKwbJc1wyj4b8B4SLy', 1, NULL, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(6, 2, 3, 'หัวหน้าสาขาเชียงใหม่', 'branch2', NULL, '$2y$12$q9F3nl3Vih1V5nEpdd72Bec5NhikiDa.NeIIKwbJc1wyj4b8B4SLy', 1, NULL, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(7, 2, 3, 'ครูวิชัย มั่นคง', 'inspector2', NULL, '$2y$12$q9F3nl3Vih1V5nEpdd72Bec5NhikiDa.NeIIKwbJc1wyj4b8B4SLy', 1, NULL, '2026-12-20 19:22:34', '2026-12-20 19:22:34');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_id` bigint(20) UNSIGNED NOT NULL,
  `branch_id` bigint(20) UNSIGNED NOT NULL,
  `plate_no` varchar(30) NOT NULL,
  `province` varchar(100) NOT NULL,
  `vehicle_type` varchar(100) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `vehicles` (`id`, `school_id`, `branch_id`, `plate_no`, `province`, `vehicle_type`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '1กข 1234', 'กรุงเทพมหานคร', 'รถยนต์เกียร์อัตโนมัติ', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(2, 1, 1, '2กค 5678', 'กรุงเทพมหานคร', 'รถยนต์เกียร์ธรรมดา', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(3, 1, 1, '1กจ 456', 'กรุงเทพมหานคร', 'รถจักรยานยนต์เกียร์อัตโนมัติ', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(4, 1, 1, '2กฉ 789', 'กรุงเทพมหานคร', 'รถจักรยานยนต์เกียร์ธรรมดา', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(5, 1, 2, '3งจ 9900', 'กรุงเทพมหานคร', 'รถยนต์เกียร์อัตโนมัติ', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(6, 1, 2, '4กช 321', 'กรุงเทพมหานคร', 'รถจักรยานยนต์', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(7, 2, 3, 'กข 8888', 'เชียงใหม่', 'รถยนต์เกียร์ธรรมดา', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34'),
(8, 2, 3, '1กต 555', 'เชียงใหม่', 'รถจักรยานยนต์', 1, '2026-12-20 19:22:34', '2026-12-20 19:22:34');

--
-- Indexes for dumped tables
--

ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branches_school_id_foreign` (`school_id`);

ALTER TABLE `branch_form`
  ADD PRIMARY KEY (`branch_id`,`form_id`),
  ADD KEY `branch_form_form_id_foreign` (`form_id`);

ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

ALTER TABLE `forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forms_school_id_foreign` (`school_id`);

ALTER TABLE `form_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_categories_form_id_foreign` (`form_id`);

ALTER TABLE `form_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_items_form_category_id_foreign` (`form_category_id`);

ALTER TABLE `inspections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inspections_form_id_foreign` (`form_id`),
  ADD KEY `inspections_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `inspections_user_id_foreign` (`user_id`),
  ADD KEY `inspections_school_id_inspected_at_index` (`school_id`,`inspected_at`),
  ADD KEY `inspections_branch_id_inspected_at_index` (`branch_id`,`inspected_at`);

ALTER TABLE `inspection_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inspection_answers_inspection_id_foreign` (`inspection_id`),
  ADD KEY `inspection_answers_form_item_id_foreign` (`form_item_id`);

ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_school_id_foreign` (`school_id`),
  ADD KEY `users_branch_id_foreign` (`branch_id`);

ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehicles_school_id_plate_no_province_unique` (`school_id`,`plate_no`,`province`),
  ADD KEY `vehicles_branch_id_foreign` (`branch_id`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `forms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `form_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `form_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

ALTER TABLE `inspections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `inspection_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `schools`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `vehicles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

ALTER TABLE `branches`
  ADD CONSTRAINT `branches_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE;

ALTER TABLE `branch_form`
  ADD CONSTRAINT `branch_form_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `branch_form_form_id_foreign` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE;

ALTER TABLE `forms`
  ADD CONSTRAINT `forms_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE;

ALTER TABLE `form_categories`
  ADD CONSTRAINT `form_categories_form_id_foreign` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE;

ALTER TABLE `form_items`
  ADD CONSTRAINT `form_items_form_category_id_foreign` FOREIGN KEY (`form_category_id`) REFERENCES `form_categories` (`id`) ON DELETE CASCADE;

ALTER TABLE `inspections`
  ADD CONSTRAINT `inspections_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inspections_form_id_foreign` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`),
  ADD CONSTRAINT `inspections_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inspections_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `inspections_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`);

ALTER TABLE `inspection_answers`
  ADD CONSTRAINT `inspection_answers_form_item_id_foreign` FOREIGN KEY (`form_item_id`) REFERENCES `form_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inspection_answers_inspection_id_foreign` FOREIGN KEY (`inspection_id`) REFERENCES `inspections` (`id`) ON DELETE CASCADE;

ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

ALTER TABLE `users`
  ADD CONSTRAINT `users_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL;

ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `vehicles_school_id_foreign` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
