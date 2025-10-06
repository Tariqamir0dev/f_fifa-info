-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 04 أكتوبر 2025 الساعة 20:26
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fifa-v2`
--

-- --------------------------------------------------------

--
-- بنية الجدول `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `branch_number` varchar(255) NOT NULL,
  `location` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp_phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `manager_name` varchar(255) DEFAULT NULL,
  `manager_phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `branches`
--

INSERT INTO `branches` (`id`, `name`, `branch_number`, `location`, `phone`, `whatsapp_phone`, `email`, `address`, `manager_name`, `manager_phone`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Riyadh Main Branch', 'BR-001', 'Riyadh, Saudi Arabia', '0112345678', NULL, 'riyadh@company.com', 'King Fahd Street, Al Olaya', 'Ahmed Mohammed', '0501234567', 1, 1, '2025-10-02 21:44:53', '2025-10-02 21:44:53'),
(2, 'Jeddah Branch', 'BR-002', 'Jeddah, Saudi Arabia', '0123456789', '0535499779', 'jeddah@company.com', 'Tahlia Street, Al Zahra', 'Fatima Ahmed', '0507654321', 1, 2, '2025-10-02 21:45:05', '2025-10-04 08:22:54'),
(3, 'Dammam Branch', 'BR-003', 'Dammam, Saudi Arabia', '0134567890', NULL, 'dammam@company.com', 'King Abdulaziz Street, Al Faisaliyah', 'Mohammed Ali', '0509876543', 1, 3, '2025-10-02 21:45:17', '2025-10-02 21:45:17'),
(4, 'Ralph Clay', '577', NULL, '+1 (175) 123-3064', NULL, 'vowomy@mailinator.com', 'Est soluta pariatur', 'Jenna Livingston', '+1 (526) 779-8622', 1, 51, '2025-10-04 07:34:19', '2025-10-04 07:48:34'),
(5, 'Mason Allen', '946', 'Consectetur ipsam ma', NULL, NULL, 'zyvemevura@mailinator.com', 'Odio et lorem conseq', 'Kennedy Banks', '+1 (687) 135-9588', 1, 51, '2025-10-04 07:34:25', '2025-10-04 07:42:13');

-- --------------------------------------------------------

--
-- بنية الجدول `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `company_sections`
--

CREATE TABLE `company_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(255) NOT NULL,
  `contact_number` varchar(255) DEFAULT NULL,
  `whatsapp_phone` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `color` varchar(255) NOT NULL DEFAULT '#3b82f6',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `company_sections`
--

INSERT INTO `company_sections` (`id`, `name`, `description`, `icon`, `contact_number`, `whatsapp_phone`, `url`, `color`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(1, 'قسم الجملة', 'منتجات عطارة فيفا بالجمله', 'support', '0501234567', NULL, NULL, '#4e504f', 1, 1, '2025-10-02 22:01:37', '2025-10-03 17:33:43'),
(2, 'التسويق الأعلامي', 'التسويق والعلاقات العامة', 'marketing', '0502345678', NULL, NULL, '#c1f40b', 1, 2, '2025-10-02 22:01:47', '2025-10-03 17:35:11'),
(3, 'قسم المشتريات', 'لاستقبال عروض المنتجات', 'sales', '0503456789', '0503456789', NULL, '#1ed411', 1, 3, '2025-10-02 22:01:55', '2025-10-04 08:18:11'),
(4, 'الأدارة العامة', 'واتساب', 'quality', '0504567890', NULL, 'https://www.dytekojikemacy.me.uk', '#0330e2', 1, 4, '2025-10-02 22:02:06', '2025-10-04 15:23:26'),
(5, 'الموارد البشرية', 'قسم التوظيف', 'hr', '+966501234567', NULL, NULL, '#17dc09', 1, 0, '2025-10-03 17:37:14', '2025-10-03 17:37:14');

-- --------------------------------------------------------

--
-- بنية الجدول `content_mangments`
--

CREATE TABLE `content_mangments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `service1` varchar(255) DEFAULT NULL,
  `service2` varchar(255) DEFAULT NULL,
  `service3` varchar(255) DEFAULT NULL,
  `service4` varchar(255) DEFAULT NULL,
  `status` enum('draft','active') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `content_mangments`
--

INSERT INTO `content_mangments` (`id`, `title`, `description`, `image`, `service1`, `service2`, `service3`, `service4`, `status`, `created_at`, `updated_at`) VALUES
(1, 'شركة عطارة فيفا التجارية', 'عطارة فيفا - أكثر من 45 عامًا من الخبرة في تقديم أفضل الأعشاب، البهارات، والمنتجات الغذائية. نختار بعناية لنضمن لكم الجودة والتميز، ونفخر بأننا الأفضل في المملكة.', 'images/1759455480_68df28f83ef7b.jpeg', '45+ سنة خبرة', 'جودة مضمونة', 'رضا العملاء', 'دفع آمن', 'active', '2025-10-02 21:18:25', '2025-10-03 17:07:57');

-- --------------------------------------------------------

--
-- بنية الجدول `failed_jobs`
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
-- بنية الجدول `jobs`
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
-- بنية الجدول `job_batches`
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
-- بنية الجدول `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_10_03_000528_create_content_mangments_table', 2),
(5, '2025_10_03_002326_add_status_to_content_mangments_table', 3),
(6, '2025_10_03_002706_create_social_media_table', 4),
(7, '2025_10_03_003919_create_branches_table', 5),
(8, '2025_10_03_005214_create_company_sections_table', 6),
(9, '2025_10_04_104429_make_location_nullable_in_branches_table', 7),
(10, '2025_10_04_111611_add_whatsapp_phone_to_company_sections_table', 8),
(11, '2025_10_04_112104_add_whatsapp_phone_to_branches_table', 9),
(12, '2025_10_04_181820_add_url_to_company_sections_table', 10);

-- --------------------------------------------------------

--
-- بنية الجدول `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `sessions`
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
-- إرجاع أو استيراد بيانات الجدول `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('iLlS7kkPBNt4lAfAdYqMwJyVC6mRbzWISvfk9ciw', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVE5CT2t2U3F2VnRaU2VFcEdUdmRVdlp5UDdaUElGN3NvN1RTZGhXbCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1759602210),
('jtb6uT4f4rveCW6wjngIInsIkdrrZvo8TKGCyykN', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoib1NmU3VzY1JnZFJUT0JGaUh2VXBFTUpub1Nic3JnNXJIbWFOamtTUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9jb21wYW55LXNlY3Rpb25zLzUvZWRpdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1759577249);

-- --------------------------------------------------------

--
-- بنية الجدول `social_media`
--

CREATE TABLE `social_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL DEFAULT '#3b82f6',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `social_media`
--

INSERT INTO `social_media` (`id`, `name`, `icon`, `url`, `color`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(5, 'instagram', 'Obcaecati id commodo', 'https://www.bypabovoke.org.au', '#e4405f', 1, 1, '2025-10-02 22:45:02', '2025-10-03 17:10:32'),
(6, 'facebook', 'Eaque quis qui labor', 'https://www.wivixorabefis.mobi', '#2c12f3', 1, 4, '2025-10-03 17:11:41', '2025-10-03 17:11:41'),
(7, 'Twitter', 'X', 'https://www.bypabovoke.org.au', '#1877f2', 1, 9, '2025-10-03 17:12:45', '2025-10-03 17:16:36'),
(8, 'tiktok', 'tiktok', 'https://www.dytekojikemacy.me.uk', '#1877f2', 1, 3, '2025-10-03 17:13:28', '2025-10-03 17:13:28'),
(9, 'خرائط', 'google', 'https://www.dytekojikemacy.me.uk', '#1877f2', 1, 5, '2025-10-03 17:17:46', '2025-10-03 17:17:46'),
(10, 'snapchat', 'snapchat', 'https://www.dytekojikemacy.me.uk', '#e5ff61', 1, 0, '2025-10-03 17:18:14', '2025-10-03 17:18:14');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'amr alsalahi', 'amralsalahi77@gmail.com', NULL, '$2y$12$QtanVw2pGbed/2Mdif0SmOxXkFvmyjiQZWL80jqrGrcM.BnhlO3pK', NULL, '2025-10-02 20:30:00', '2025-10-02 20:30:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branches_branch_number_unique` (`branch_number`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `company_sections`
--
ALTER TABLE `company_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content_mangments`
--
ALTER TABLE `content_mangments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `company_sections`
--
ALTER TABLE `company_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `content_mangments`
--
ALTER TABLE `content_mangments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
