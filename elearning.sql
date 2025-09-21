-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2023 at 05:38 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.0.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `elearning`
--

-- --------------------------------------------------------

--
-- Table structure for table `el_brands`
--

CREATE TABLE `el_brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_categories`
--

CREATE TABLE `el_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` bigint(20) DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `el_categories`
--

INSERT INTO `el_categories` (`id`, `category_name`, `category_slug`, `sequence`, `image`, `thumbnail`, `rating`, `status`, `description`, `created_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(4, 'Banking', 'banking', 1, '1673003971_banking.jpg', '1673003971_banking.jpg', NULL, '1', 'Engineering', 1, NULL, '2023-01-06 06:26:39', '2023-01-09 04:46:56'),
(5, 'Ssc', 'ssc', 2, '1673003936_1513184861.jpg', '1673003936_1513184861.jpg', NULL, '1', 'SSC', 1, NULL, '2023-01-06 08:19:45', '2023-01-06 11:18:56'),
(6, 'Railway', 'railway', 3, '1673003402_railway.png', '1673003402_railway.png', NULL, '1', 'Indian Railway', 1, NULL, '2023-01-06 11:10:02', '2023-01-06 11:10:02'),
(7, 'Police', 'police', 4, '1673003454_police.png', '1673003454_police.png', NULL, '1', 'Indian Police', 1, NULL, '2023-01-06 11:10:54', '2023-01-06 11:10:54'),
(8, 'Civil Services', 'civil services', 5, '1673003514_upsc.png', '1673003514_upsc.png', NULL, '1', 'Indain Administrative Services', 1, NULL, '2023-01-06 11:11:54', '2023-01-06 11:11:54'),
(9, 'Defence', 'defence', 6, '1673003570_deffence.png', '1673003570_deffence.png', NULL, '1', 'Ministray of defence', 1, NULL, '2023-01-06 11:12:50', '2023-01-06 11:12:50'),
(10, 'Engineering', 'engineering', 7, '1673003727_engineering.png', '1673003727_engineering.png', NULL, '1', 'Engineering', 1, NULL, '2023-01-06 11:14:31', '2023-01-06 11:15:27');

-- --------------------------------------------------------

--
-- Table structure for table `el_failed_jobs`
--

CREATE TABLE `el_failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_migrations`
--

CREATE TABLE `el_migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `el_migrations`
--

INSERT INTO `el_migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_12_20_100316_create_permission_tables', 1),
(6, '2022_12_20_114401_create_brands_table', 1),
(7, '2022_12_21_085748_create_role_route_relations_table', 1),
(8, '2022_12_22_091546_create_stores_table', 1),
(9, '2022_12_23_043236_create_categories_table', 1),
(10, '2022_12_23_075914_create_verification_codes_table', 1),
(11, '2023_01_06_172621_create_sub_categories_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `el_model_has_permissions`
--

CREATE TABLE `el_model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_model_has_roles`
--

CREATE TABLE `el_model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_password_resets`
--

CREATE TABLE `el_password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_permissions`
--

CREATE TABLE `el_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_personal_access_tokens`
--

CREATE TABLE `el_personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_roles`
--

CREATE TABLE `el_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_role_has_permissions`
--

CREATE TABLE `el_role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_role_route_relations`
--

CREATE TABLE `el_role_route_relations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `role_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `route_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_stores`
--

CREATE TABLE `el_stores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `store_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitude` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `el_sub_categories`
--

CREATE TABLE `el_sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) DEFAULT NULL,
  `subcategory_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subcategory_slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sequence` int(11) DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` bigint(20) DEFAULT NULL,
  `status` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `el_sub_categories`
--

INSERT INTO `el_sub_categories` (`id`, `category_id`, `subcategory_name`, `subcategory_slug`, `sequence`, `image`, `rating`, `status`, `description`, `created_by`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 4, 'Sbi PO', 'sbi_po', 1, '1673242134_sbi.png', NULL, '1', 'SBI', 1, NULL, '2023-01-09 05:28:54', '2023-01-09 05:28:54'),
(2, 4, 'Rbi', 'rbi', 2, '1673242558_rbi.png', NULL, '1', 'RBI', 1, NULL, '2023-01-09 05:35:58', '2023-01-09 05:35:58'),
(3, 4, 'IBPS', 'ibps', 3, '1673242588_ibps.png', NULL, '1', 'IBPS', 1, NULL, '2023-01-09 05:36:28', '2023-01-09 05:36:28');

-- --------------------------------------------------------

--
-- Table structure for table `el_users`
--

CREATE TABLE `el_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `mobile_verified_at` enum('0','1') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `age_verified_at` enum('0','1') COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '0-Below 21',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fcm_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1 COMMENT '1-Active,2-InActive',
  `created_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `el_users`
--

INSERT INTO `el_users` (`id`, `role`, `name`, `mobile_no`, `email`, `email_verified_at`, `mobile_verified_at`, `age_verified_at`, `password`, `user_image`, `fcm_token`, `device_id`, `device_type`, `ip_address`, `remember_token`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, '1', 'Admin', '9837723397', 'admin@gmail.com', NULL, NULL, NULL, '$2y$10$LPZ4DJcJZlCVodAXUwRbM.hzYvY5X7WI3H9jSGjP31PR9YtMfLL4u', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, '2022-12-23 05:54:23', '2022-12-23 05:54:23');

-- --------------------------------------------------------

--
-- Table structure for table `el_verification_codes`
--

CREATE TABLE `el_verification_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` bigint(20) DEFAULT NULL COMMENT 'User role',
  `user_id` bigint(20) DEFAULT NULL,
  `mobile_no` bigint(20) DEFAULT NULL,
  `otp` bigint(20) DEFAULT NULL,
  `is_verified` enum('1','0') COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `expire_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `el_brands`
--
ALTER TABLE `el_brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `el_categories`
--
ALTER TABLE `el_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `el_failed_jobs`
--
ALTER TABLE `el_failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `el_failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `el_migrations`
--
ALTER TABLE `el_migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `el_model_has_permissions`
--
ALTER TABLE `el_model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `el_model_has_roles`
--
ALTER TABLE `el_model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `el_password_resets`
--
ALTER TABLE `el_password_resets`
  ADD KEY `el_password_resets_email_index` (`email`);

--
-- Indexes for table `el_permissions`
--
ALTER TABLE `el_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `el_permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `el_personal_access_tokens`
--
ALTER TABLE `el_personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `el_personal_access_tokens_token_unique` (`token`),
  ADD KEY `el_personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `el_roles`
--
ALTER TABLE `el_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `el_roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `el_role_has_permissions`
--
ALTER TABLE `el_role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `el_role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `el_role_route_relations`
--
ALTER TABLE `el_role_route_relations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `el_stores`
--
ALTER TABLE `el_stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `el_sub_categories`
--
ALTER TABLE `el_sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `el_users`
--
ALTER TABLE `el_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hh_users_email_unique` (`email`);

--
-- Indexes for table `el_verification_codes`
--
ALTER TABLE `el_verification_codes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `el_brands`
--
ALTER TABLE `el_brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `el_categories`
--
ALTER TABLE `el_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `el_failed_jobs`
--
ALTER TABLE `el_failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `el_migrations`
--
ALTER TABLE `el_migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `el_permissions`
--
ALTER TABLE `el_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `el_personal_access_tokens`
--
ALTER TABLE `el_personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `el_roles`
--
ALTER TABLE `el_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `el_role_route_relations`
--
ALTER TABLE `el_role_route_relations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `el_stores`
--
ALTER TABLE `el_stores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `el_sub_categories`
--
ALTER TABLE `el_sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `el_users`
--
ALTER TABLE `el_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `el_verification_codes`
--
ALTER TABLE `el_verification_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `el_model_has_permissions`
--
ALTER TABLE `el_model_has_permissions`
  ADD CONSTRAINT `el_model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `el_permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `el_model_has_roles`
--
ALTER TABLE `el_model_has_roles`
  ADD CONSTRAINT `el_model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `el_roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `el_role_has_permissions`
--
ALTER TABLE `el_role_has_permissions`
  ADD CONSTRAINT `el_role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `el_permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `el_role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `el_roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
