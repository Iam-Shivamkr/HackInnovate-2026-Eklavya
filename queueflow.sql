-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 10:13 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `queueflow`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `mobile` varchar(25) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `company_id`, `full_name`, `email`, `mobile`, `password_hash`, `status`, `created_at`) VALUES
(1, 1, 'Demo Company Admin', 'admin@demoservice.test', '+91-9000000002', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', 'active', '2026-12-13 08:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_code` varchar(30) NOT NULL,
  `company_name` varchar(180) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `company_code`, `company_name`, `email`, `phone`, `address`, `status`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'DEMO001', 'Demo Service Centre', 'contact@demoservice.test', '+91-9000000001', 'Demo Address, India', 'active', 1, '2026-12-13 08:40:10', '2026-12-13 08:40:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `company_settings`
--

CREATE TABLE `company_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `average_service_minutes` smallint(5) UNSIGNED NOT NULL DEFAULT 5,
  `token_prefix` varchar(10) NOT NULL DEFAULT 'QF',
  `allow_public_tokens` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `company_settings`
--

INSERT INTO `company_settings` (`id`, `company_id`, `average_service_minutes`, `token_prefix`, `allow_public_tokens`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'QF', 1, '2026-12-13 08:40:10', '2026-12-13 08:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(180) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied','archived') NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `full_name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Shivam', 'ihgv@gmail.com', '7410852963', 'cvbhnj', 'bnm,.', 'new', '2026-12-13 08:52:51');

-- --------------------------------------------------------

--
-- Table structure for table `counters`
--

CREATE TABLE `counters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `counter_name` varchar(100) NOT NULL,
  `counter_code` varchar(30) NOT NULL,
  `status` enum('active','inactive','closed') NOT NULL DEFAULT 'active',
  `assignment_weight` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `last_assigned_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `counters`
--

INSERT INTO `counters` (`id`, `company_id`, `department_id`, `counter_name`, `counter_code`, `status`, `assignment_weight`, `last_assigned_at`, `created_at`) VALUES
(1, 1, 1, 'General Counter 1', 'GEN-01', 'active', 1, NULL, '2026-12-13 08:40:10'),
(2, 1, 1, 'General Counter 2', 'GEN-02', 'active', 1, NULL, '2026-12-13 08:40:10'),
(3, 1, 2, 'Verification Counter 1', 'DOC-01', 'active', 1, '2026-12-13 14:34:37', '2026-12-13 08:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `department_name` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `company_id`, `department_name`, `description`, `status`, `created_at`) VALUES
(1, 1, 'General Service', 'General customer services', 'active', '2026-12-13 08:40:10'),
(2, 1, 'Document Verification', 'Document checking and verification', 'active', '2026-12-13 08:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `notification_logs`
--

CREATE TABLE `notification_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `channel` enum('whatsapp','sms','email') NOT NULL,
  `recipient` varchar(30) NOT NULL,
  `event_type` varchar(60) NOT NULL,
  `payload` text NOT NULL,
  `delivery_status` enum('queued','sent','failed','skipped') NOT NULL DEFAULT 'queued',
  `provider_response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `queue_events`
--

CREATE TABLE `queue_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `token_id` bigint(20) UNSIGNED NOT NULL,
  `actor_type` enum('super_admin','admin','staff','customer','system') NOT NULL DEFAULT 'system',
  `actor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event_type` enum('created','counter_assigned','called','serving','completed','skipped','cancelled','no_show','reordered') NOT NULL,
  `old_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `queue_events`
--

INSERT INTO `queue_events` (`id`, `company_id`, `token_id`, `actor_type`, `actor_id`, `event_type`, `old_status`, `new_status`, `notes`, `created_at`) VALUES
(1, 1, 1, 'system', NULL, 'created', NULL, 'pending', 'Demo token created', '2026-12-13 08:40:10'),
(2, 1, 1, 'staff', NULL, 'completed', 'serving', 'completed', 'Demo token completed', '2026-12-13 08:40:10'),
(3, 1, 2, 'system', NULL, 'created', NULL, 'pending', 'Demo token created', '2026-12-13 08:40:10'),
(4, 1, 2, 'staff', NULL, 'serving', 'called', 'serving', 'Demo token is being served', '2026-12-13 08:40:10'),
(5, 1, 3, 'system', NULL, 'created', NULL, 'pending', 'Demo token created', '2026-12-13 08:40:10'),
(6, 1, 4, 'system', NULL, 'created', NULL, 'pending', 'Demo token created', '2026-12-13 08:40:10'),
(7, 1, 5, 'system', NULL, 'created', NULL, 'pending', 'Demo token created', '2026-12-13 08:40:10'),
(8, 1, 5, 'staff', NULL, 'skipped', 'pending', 'skipped', 'Demo skipped token; active queue position should recalculate', '2026-12-13 08:40:10'),
(9, 1, 6, 'system', NULL, 'created', NULL, 'pending', 'Demo token created', '2026-12-13 08:40:10'),
(10, 1, 7, 'customer', NULL, 'created', NULL, 'pending', 'Public token registration', '2026-12-13 08:43:37'),
(11, 1, 7, 'system', NULL, 'counter_assigned', NULL, NULL, 'Automatically assigned to Verification Counter 1', '2026-12-13 08:43:37'),
(12, 1, 3, 'staff', 1, 'called', 'pending', 'called', 'Called by counter staff', '2026-12-13 08:50:46'),
(13, 1, 3, 'staff', 1, 'serving', 'called', 'serving', 'Updated by counter staff', '2026-12-13 08:50:56'),
(14, 1, 3, 'staff', 1, 'completed', 'serving', 'completed', 'Updated by counter staff', '2026-12-13 08:50:58'),
(15, 1, 8, 'customer', NULL, 'created', NULL, 'pending', 'Public token registration', '2026-12-13 09:04:37'),
(16, 1, 8, 'system', NULL, 'counter_assigned', NULL, NULL, 'Automatically assigned to Verification Counter 1', '2026-12-13 09:04:37');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `counter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `mobile` varchar(25) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `company_id`, `department_id`, `counter_id`, `full_name`, `email`, `mobile`, `password_hash`, `status`, `created_at`) VALUES
(1, 1, 1, 1, 'Demo Staff One', 'staff1@demoservice.test', '+91-9000000003', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', 'active', '2026-12-13 08:40:10'),
(2, 1, 1, 2, 'Demo Staff Two', 'staff2@demoservice.test', '+91-9000000004', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', 'active', '2026-12-13 08:40:10'),
(3, 1, 2, 3, 'Demo Verification Staff', 'staff3@demoservice.test', '+91-9000000005', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', 'active', '2026-12-13 08:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `super_admins`
--

CREATE TABLE `super_admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `mobile` varchar(25) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `super_admins`
--

INSERT INTO `super_admins` (`id`, `full_name`, `username`, `email`, `mobile`, `password_hash`, `avatar_path`, `status`, `created_at`) VALUES
(1, 'QueueFlow Super Admin', 'superadmin', 'superadmin@queueflow.test', '+919876543210', '$2y$12$fFhL0/BFGLE0HjJpXT7JBu.NyHLr.oGZtM061UsB5vS2zWG8N7/AO', NULL, 'active', '2026-12-13 08:40:10');

-- --------------------------------------------------------

--
-- Table structure for table `tokens`
--

CREATE TABLE `tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `counter_id` bigint(20) UNSIGNED DEFAULT NULL,
  `token_number` varchar(40) NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `customer_mobile` varchar(25) NOT NULL,
  `customer_email` varchar(190) DEFAULT NULL,
  `customer_message` varchar(500) DEFAULT NULL,
  `status` enum('pending','called','serving','completed','skipped','cancelled','no_show') NOT NULL DEFAULT 'pending',
  `queue_priority` int(11) NOT NULL DEFAULT 100,
  `queue_sequence` bigint(20) UNSIGNED NOT NULL,
  `estimated_wait_minutes` smallint(5) UNSIGNED DEFAULT NULL,
  `called_at` datetime DEFAULT NULL,
  `serving_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `skipped_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `no_show_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tokens`
--

INSERT INTO `tokens` (`id`, `company_id`, `department_id`, `counter_id`, `token_number`, `customer_name`, `customer_mobile`, `customer_email`, `customer_message`, `status`, `queue_priority`, `queue_sequence`, `estimated_wait_minutes`, `called_at`, `serving_at`, `completed_at`, `skipped_at`, `cancelled_at`, `no_show_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'QF-100', 'Aarav Kumar', '+919111111100', NULL, 'Application status enquiry', 'completed', 100, 100, 0, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-13 07:45:10', '2026-12-13 08:40:10'),
(2, 1, 1, 2, 'QF-101', 'Priya Singh', '+919111111101', NULL, 'Please verify my submitted documents', 'serving', 100, 101, 0, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-13 08:05:10', '2026-12-13 08:40:10'),
(3, 1, 1, 1, 'QF-102', 'Rahul Verma', '+919111111102', NULL, 'New service request', 'completed', 100, 102, 10, '2026-12-13 14:20:46', '2026-12-13 14:20:56', '2026-12-13 14:20:58', NULL, NULL, NULL, '2026-12-13 08:20:10', '2026-12-13 08:50:58'),
(4, 1, 1, 2, 'QF-103', 'Neha Sharma', '+919111111103', NULL, 'Need help with an application', 'pending', 100, 103, 15, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-13 08:25:10', '2026-12-13 08:40:10'),
(5, 1, 1, 1, 'QF-104', 'Kabir Das', '+919111111104', NULL, 'Please call me again', 'skipped', 100, 104, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-13 08:30:10', '2026-12-13 08:40:10'),
(6, 1, 2, 3, 'QF-201', 'Meera Patel', '+919222222201', NULL, 'Document verification', 'pending', 100, 201, 5, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-13 08:32:10', '2026-12-13 08:40:10'),
(7, 1, 2, 3, 'QF-1-261213-0202', 'Shivam', '+918235727105', NULL, NULL, 'pending', 100, 202, 5, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-13 08:43:37', '2026-12-13 08:43:37'),
(8, 1, 2, 3, 'QF-1-261213-0203', 'Ahiva', '+918235727105', NULL, NULL, 'pending', 100, 203, 10, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-13 09:04:37', '2026-12-13 09:04:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_email` (`email`),
  ADD KEY `idx_admin_company` (`company_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_code` (`company_code`),
  ADD KEY `fk_companies_creator` (`created_by`),
  ADD KEY `idx_companies_status` (`status`,`deleted_at`);

--
-- Indexes for table `company_settings`
--
ALTER TABLE `company_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `company_id` (`company_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_status_created` (`status`,`created_at`);

--
-- Indexes for table `counters`
--
ALTER TABLE `counters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_counter_company_code` (`company_id`,`counter_code`),
  ADD KEY `fk_counter_department` (`department_id`),
  ADD KEY `idx_counter_assignment` (`company_id`,`department_id`,`status`,`last_assigned_at`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_department_company_name` (`company_id`,`department_name`),
  ADD KEY `idx_department_company_status` (`company_id`,`status`);

--
-- Indexes for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notification_status` (`delivery_status`,`created_at`);

--
-- Indexes for table `queue_events`
--
ALTER TABLE `queue_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_event_company` (`company_id`),
  ADD KEY `idx_event_token_time` (`token_id`,`created_at`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_staff_email` (`email`),
  ADD KEY `fk_staff_department` (`department_id`),
  ADD KEY `fk_staff_counter` (`counter_id`),
  ADD KEY `idx_staff_company` (`company_id`);

--
-- Indexes for table `super_admins`
--
ALTER TABLE `super_admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_token_company_number` (`company_id`,`token_number`),
  ADD UNIQUE KEY `uq_token_company_sequence` (`company_id`,`department_id`,`queue_sequence`),
  ADD KEY `fk_token_department` (`department_id`),
  ADD KEY `fk_token_counter` (`counter_id`),
  ADD KEY `idx_token_live_queue` (`company_id`,`department_id`,`status`,`queue_priority`,`queue_sequence`),
  ADD KEY `idx_token_counter_queue` (`company_id`,`counter_id`,`status`,`queue_priority`,`queue_sequence`),
  ADD KEY `idx_token_customer_lookup` (`company_id`,`customer_mobile`,`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `company_settings`
--
ALTER TABLE `company_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `counters`
--
ALTER TABLE `counters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notification_logs`
--
ALTER TABLE `notification_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `queue_events`
--
ALTER TABLE `queue_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `super_admins`
--
ALTER TABLE `super_admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `fk_admin_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `fk_companies_creator` FOREIGN KEY (`created_by`) REFERENCES `super_admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `company_settings`
--
ALTER TABLE `company_settings`
  ADD CONSTRAINT `fk_settings_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `counters`
--
ALTER TABLE `counters`
  ADD CONSTRAINT `fk_counter_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_counter_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `fk_department_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `queue_events`
--
ALTER TABLE `queue_events`
  ADD CONSTRAINT `fk_event_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_event_token` FOREIGN KEY (`token_id`) REFERENCES `tokens` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `fk_staff_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_staff_counter` FOREIGN KEY (`counter_id`) REFERENCES `counters` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_staff_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tokens`
--
ALTER TABLE `tokens`
  ADD CONSTRAINT `fk_token_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_token_counter` FOREIGN KEY (`counter_id`) REFERENCES `counters` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_token_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
