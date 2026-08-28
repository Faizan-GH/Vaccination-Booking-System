-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 11:37 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fortisvax`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','staff') DEFAULT 'admin',
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `full_name`, `email`, `password_hash`, `role`, `is_active`, `last_login`, `created_at`) VALUES
(1, 'Super Admin', 'admin@fortisvax.com', '$2y$10$9zzZDTtbDHTMUYdu7.iTduqDGYrR3rtdhJIgZx36qZWL3FLiIwKuC', 'super_admin', 1, NULL, '2026-06-19 19:26:43');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `child_id` int(11) DEFAULT NULL,
  `booking_id` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `cnic` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `vaccine` varchar(100) NOT NULL,
  `centre` varchar(200) NOT NULL,
  `hospital_id` int(11) DEFAULT NULL,
  `appointment_date` varchar(50) NOT NULL,
  `time_slot` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `booking_date` datetime NOT NULL,
  `status` enum('confirmed','completed','cancelled') DEFAULT 'confirmed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approval_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `vaccination_status` enum('pending','vaccinated','missed') DEFAULT 'pending',
  `vaccination_date` datetime DEFAULT NULL,
  `admin_approved` tinyint(1) DEFAULT 0,
  `admin_approved_at` datetime DEFAULT NULL,
  `admin_rejected` tinyint(1) DEFAULT 0,
  `admin_rejected_at` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `child_id`, `booking_id`, `full_name`, `cnic`, `email`, `phone`, `vaccine`, `centre`, `hospital_id`, `appointment_date`, `time_slot`, `notes`, `booking_date`, `status`, `created_at`, `approval_status`, `vaccination_status`, `vaccination_date`, `admin_approved`, `admin_approved_at`, `admin_rejected`, `admin_rejected_at`, `rejection_reason`) VALUES
(1, NULL, NULL, 'FORTIS-VULU5HTG', 'Moiz Ahmed', '42101-587845', 'moizahme511@gmail.com', '0315 2584884', 'Hepatitis B', 'DHA Medical Centre — Karachi', NULL, '01 July 2026', '10:30 AM', '', '2026-06-20 14:39:41', 'confirmed', '2026-06-20 09:39:41', 'approved', 'pending', NULL, 1, NULL, 0, NULL, NULL),
(2, NULL, NULL, 'FORTIS-QWF1MDQ3', 'Moiz Ahmed', '42101-587845', 'moizahme511@gmail.com', '0315 2584884', 'Hepatitis B', 'DHA Medical Centre — Karachi', NULL, '01 July 2026', '10:30 AM', '', '2026-06-20 14:39:43', 'confirmed', '2026-06-20 09:39:43', 'approved', 'pending', NULL, 1, NULL, 0, NULL, NULL),
(3, NULL, NULL, 'FORTIS-P256CM82', 'Moiz Ahmed', '42101-587845', 'moizahme511@gmail.com', '0315 2584884', 'Tetanus Booster', 'Gulshan Clinic — Karachi', NULL, '20 June 2026', '2:30 PM', '', '2026-06-20 20:55:28', 'confirmed', '2026-06-20 15:55:28', 'approved', 'pending', NULL, 1, NULL, 0, NULL, NULL),
(8, NULL, NULL, 'FORTIS-CMSD8Z65', 'Moiz Ahmed', '42101-587845', 'moizahme511@gmail.com', '0315 2584884', 'Hepatitis B', 'DHA Medical Centre — Karachi', NULL, '24 June 2026', '11:30 AM', '', '2026-06-21 00:56:48', 'confirmed', '2026-06-20 19:56:48', 'approved', 'pending', NULL, 1, '2026-06-21 01:15:17', 0, NULL, NULL),
(9, NULL, NULL, 'FORTIS-6HUXMS7X', 'med', '42101-587845', 'moizahme511@gmail.com', '0315 2584884', 'Tetanus Booster', 'Gulshan Clinic — Karachi', NULL, '10 July 2026', '2:30 PM', '', '2026-06-21 01:00:57', 'cancelled', '2026-06-20 20:00:57', 'rejected', 'pending', NULL, 0, NULL, 1, '2026-06-22 20:38:26', 'nmx'),
(10, NULL, NULL, 'FORTIS-H3FJ4LD4', 'Moiz Ahmed', '42101-587845', 'moizahme511@gmail.com', '0315 2584884', 'Hepatitis B', 'DHA Medical Centre — Karachi', NULL, '2026-06-30', '11:30 AM', '', '2026-06-21 01:15:00', 'cancelled', '2026-06-20 20:15:00', 'rejected', 'pending', NULL, 0, NULL, 1, '2026-06-22 20:38:19', 'mlk'),
(13, 23, 9, 'FORTIS-2971FZ39', 'haris', '42101-587845', 'moizahme511@gmail.com', '03152584884', 'Hepatitis B', 'Civil — Karachi', 20, '2026-06-23', '9:30 AM', ' Hospital Note:  Hospital Note: ', '2026-06-22 14:06:52', 'confirmed', '2026-06-22 09:06:52', 'approved', 'vaccinated', '2026-06-23 12:22:39', 1, '2026-06-22 14:07:16', 0, NULL, NULL),
(14, 24, NULL, 'FORTIS-OCWOM6QG', 'Gyan', '42101-587845', 'gyan@gmail.com', '03152584884', 'Hepatitis B', 'Civil — Karachi — Karachi', 20, '2026-06-22', '9:00 AM', ' Hospital Note: ', '2026-06-22 19:03:20', 'confirmed', '2026-06-22 14:03:20', 'approved', 'vaccinated', '2026-06-22 20:08:55', 1, '2026-06-22 20:04:02', 0, NULL, NULL),
(15, 24, NULL, 'FORTIS-AH57UH4E', 'Khan', '42101-587845', 'moizahme511@gmail.com', '03152584884', 'Influenza', 'Civil — Karachi — Karachi', 20, '2026-06-22', '4:30 PM', '', '2026-06-22 19:06:35', 'cancelled', '2026-06-22 14:06:35', 'rejected', 'pending', NULL, 0, NULL, 1, '2026-06-22 20:22:28', 'slot full'),
(20, 25, 10, 'FORTIS-WM960T67', 'Moiz Ahmed', '42101-587845', 'moizahme511@gmail.com', '03152584884', 'Hepatitis B', 'Jinnah — Karachi', NULL, '2026-06-23', '11:30 AM', '', '2026-06-22 20:20:40', 'cancelled', '2026-06-22 15:20:40', 'rejected', 'pending', NULL, 0, NULL, 1, '2026-06-22 20:22:50', 'no slot'),
(21, 25, 10, 'FORTIS-LK070QUI', 'Moiz Ahmed', '42101-587845', 'moizahme511@gmail.com', '03152584884', 'Influenza', 'Hanif Hospital — karachi', NULL, '2026-06-23', '9:30 AM', ' Hospital Note:  Hospital Note: ', '2026-06-22 20:37:29', 'confirmed', '2026-06-22 15:37:29', 'approved', 'missed', '2026-06-22 20:38:58', 1, '2026-06-22 20:38:14', 0, NULL, NULL),
(23, NULL, NULL, 'TEST-001', 'Ali Ahmed', '42101-1234567-1', 'ali@test.com', '0300-1111111', 'Hepatitis B', 'Civil — Karachi', 20, '2026-06-22', '10:00 AM', NULL, '2026-06-22 20:45:21', 'confirmed', '2026-06-22 15:45:21', 'approved', 'vaccinated', '2026-06-22 20:47:19', 0, NULL, 0, NULL, NULL),
(24, NULL, NULL, 'TEST-002', 'Sara Khan', '42101-1234567-2', 'sara@test.com', '0300-2222222', 'Polio', 'Civil — Karachi', 20, '2026-06-22', '11:30 AM', NULL, '2026-06-22 20:45:21', 'confirmed', '2026-06-22 15:45:21', 'approved', 'missed', '2026-06-22 20:47:24', 0, NULL, 0, NULL, NULL),
(25, NULL, NULL, 'TEST-003', 'Usman Ali', '42101-1234567-3', 'usman@test.com', '0300-3333333', 'BCG', 'Civil — Karachi', 20, '2026-06-24', '09:00 AM', NULL, '2026-06-22 20:45:21', 'confirmed', '2026-06-22 15:45:21', 'approved', 'pending', NULL, 0, NULL, 0, NULL, NULL),
(26, 27, 11, 'FORTIS-K9LVH9GA', 'Moiz Ahmed', '42101-587845', 'moizahme511@gmail.com', '03152584884', 'Hepatitis B', 'Hanif Hospital — karachi', NULL, '2026-06-23', '3:30 PM', ' Hospital Note: ', '2026-06-22 23:07:46', 'confirmed', '2026-06-22 18:07:46', 'approved', 'missed', '2026-06-22 23:25:13', 1, '2026-06-22 23:10:45', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `children`
--

CREATE TABLE `children` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) NOT NULL,
  `child_name` varchar(100) NOT NULL,
  `child_dob` date NOT NULL,
  `child_gender` enum('Male','Female','Other') NOT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `birth_weight` decimal(5,2) DEFAULT NULL,
  `birth_height` decimal(5,2) DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `medical_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `children`
--

INSERT INTO `children` (`id`, `parent_id`, `child_name`, `child_dob`, `child_gender`, `blood_group`, `birth_weight`, `birth_height`, `allergies`, `medical_notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'Faizan', '2025-02-15', 'Male', 'AB+', NULL, NULL, 'polio', 'yes', '2026-06-20 18:46:47', '2026-06-20 18:46:47'),
(9, 23, 'zeeshan', '2025-02-05', 'Male', 'A+', NULL, NULL, 'polio', 'yes', '2026-06-22 07:20:56', '2026-06-22 07:20:56'),
(10, 25, 'zeeshan', '2025-02-05', 'Male', 'A-', NULL, NULL, 'polio', 'yes', '2026-06-22 15:20:12', '2026-06-22 15:20:12'),
(11, 27, 'Faizan', '2026-02-22', 'Male', 'B+', NULL, NULL, 'polio', 'yes', '2026-06-22 18:07:04', '2026-06-22 18:07:04');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `registration_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `registration_date` datetime DEFAULT NULL,
  `approved_date` datetime DEFAULT NULL,
  `rejected_date` datetime DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `hospital_type` varchar(50) DEFAULT NULL,
  `registration_number` varchar(100) DEFAULT NULL,
  `website` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `name`, `address`, `city`, `phone`, `email`, `is_active`, `created_at`, `updated_at`, `registration_status`, `registration_date`, `approved_date`, `rejected_date`, `rejection_reason`, `contact_person`, `hospital_type`, `registration_number`, `website`, `description`, `password_hash`) VALUES
(1, 'Clifton Health Centre', 'Plot 12, Block 4, Clifton', 'Karachi', '+92 21 0000 0001', 'clifton@fortisvax.com', 1, '2026-06-20 08:12:26', '2026-06-20 08:12:26', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'Gulshan Clinic', 'Gulshan-e-Iqbal, Block 5', 'Karachi', '+92 21 0000 0002', 'gulshan@fortisvax.com', 1, '2026-06-20 08:12:26', '2026-06-20 08:12:26', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'DHA Medical Centre', 'Phase 6, DHA', 'Karachi', '+92 21 0000 0003', 'dha@fortisvax.com', 1, '2026-06-20 08:12:26', '2026-06-20 08:12:26', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 'Civil — Karachi', 'Saddar, near Urdu bazar, Karachi, Pakistan', 'Karachi', '+923152584884', 'for@gmail.com', 1, '2026-06-22 06:44:17', '2026-06-22 13:45:15', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(22, 'Hanif Hospital', 'saddar', 'karachi', '03125879355', 'faki@gmail.com', 1, '2026-06-22 15:33:16', '2026-06-22 15:36:55', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, 'Saife Hospital', 'Saddar, near Urdu bazar, Karachi, Pakistan', 'Karachi', '+923152584884', 'qs@gmail.com', 1, '2026-06-22 18:20:12', '2026-06-22 18:20:12', 'pending', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hospital_requests`
--

CREATE TABLE `hospital_requests` (
  `id` int(11) NOT NULL,
  `hospital_name` varchar(200) NOT NULL,
  `contact_person` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `hospital_type` varchar(50) DEFAULT 'private',
  `registration_number` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `rejection_reason` text DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hospital_requests`
--

INSERT INTO `hospital_requests` (`id`, `hospital_name`, `contact_person`, `email`, `phone`, `password_hash`, `address`, `city`, `hospital_type`, `registration_number`, `website`, `description`, `status`, `rejection_reason`, `approved_at`, `rejected_at`, `created_at`, `updated_at`) VALUES
(3, 'Abbasi', 'hopi', 'hos@gmail.com', '+923152584884', '$2y$10$8Q5VR.tp2V.kToZSIz/gruLE7/8n2rBf4TPU4KWGY168DEG9JcjgK', 'Saddar, near Urdu bazar, Karachi, Pakistan', 'Karachi', 'government', '', '', '', 'rejected', 'no need', NULL, '2026-06-22 11:31:08', '2026-06-22 06:29:40', '2026-06-22 06:31:08'),
(4, 'Civil', 'Moiz Ahmed', 'for@gmail.com', '+923152584884', '$2y$10$V3IKntVVMPKHrk5aRuPmLO9HurtN7I4OF82q5h1TJ77C6ROK/5Xu.', 'Saddar, near Urdu bazar, Karachi, Pakistan', 'Karachi', 'ngo', '', '', '', 'approved', NULL, '2026-06-22 11:44:17', NULL, '2026-06-22 06:42:22', '2026-06-22 06:44:17'),
(5, 'Jinnah', 'Moiz Ahmed', 'ws@gmail.com', '+923152584884', '$2y$10$XaEW9zRfCdifVYbJMqHxt.EzoUZmwwOXFCUUlm7xV7f2yDu87qmEi', 'Saddar, near Urdu bazar, Karachi, Pakistan', 'Karachi', 'government', '', '', '', 'rejected', 'c', NULL, '2026-06-22 12:26:19', '2026-06-22 07:24:37', '2026-06-22 07:26:19'),
(6, 'Jinnah', 'Ali', 'ali@gmail.com', '+923152584884', '$2y$10$AtnMtA/EP9xGI.UM2e.tIOO/HppogO3H6NXAkatSGRQE73RjSJ7jS', 'Saddar, near Urdu bazar, Karachi, Pakistan', 'Karachi', 'community', '', '', '', 'approved', NULL, '2026-06-22 20:15:24', NULL, '2026-06-22 15:13:53', '2026-06-22 15:15:24'),
(7, 'Hanif', 'fakhir', 'faki@gmail.com', '03125879355', '$2y$10$4krEW6DXLCcW9q8eSm2o7u8N4mRvN2tFztlPwTM40nXFo4ryYKq3S', 'saddar', 'karachi', 'government', '', '', '', 'approved', NULL, '2026-06-22 20:33:16', NULL, '2026-06-22 15:32:41', '2026-06-22 15:33:16'),
(8, 'Saife Hospital', 'qasim', 'qs@gmail.com', '+923152584884', '$2y$10$I7z4yW.piHfx1uWp/P/uAu3UStzKmMqqv79iAy0wJ2Pzl8vEh/MmK', 'Saddar, near Urdu bazar, Karachi, Pakistan', 'Karachi', 'private', '', '', '', 'approved', NULL, '2026-06-22 23:20:12', NULL, '2026-06-22 18:18:08', '2026-06-22 18:20:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `is_active` tinyint(1) DEFAULT 1,
  `failed_attempts` int(11) DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `address`, `password_hash`, `role`, `is_active`, `failed_attempts`, `locked_until`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@fortisvax.com', '+92 300 0000000', NULL, '$2y$10$Bz.jfahkfqrNbyebEUKWo.pwL6AVC5HBogP1mVuXa0fmubzhlVX0q', 'admin', 1, 0, NULL, '2026-06-21 10:09:22', '2026-06-20 08:12:26', '2026-06-21 05:09:22'),
(22, 'Moiz Ahmed', 'for@gmail.com', '+923152584884', NULL, '$2y$10$V3IKntVVMPKHrk5aRuPmLO9HurtN7I4OF82q5h1TJ77C6ROK/5Xu.', '', 1, 0, NULL, NULL, '2026-06-22 06:44:17', '2026-06-22 06:44:17'),
(23, 'Moiz Ahmed', 'wa@gmail.com', '+923152584884', NULL, '$2y$10$CADxk5HmL/6RTI0PVB/SneFODAsYoNdl3ZSjJEDTiyiAO1yVMJD52', 'user', 1, 0, NULL, NULL, '2026-06-22 07:18:53', '2026-06-22 07:18:53'),
(24, 'gyan', 'gyan@gmail.com', '+923152584884', NULL, '$2y$10$SbIGra5oVcSMiBqBkE/Hi.sUX1QynKgeiJC9bSoMpNAPkt.kwLafS', 'user', 1, 0, NULL, NULL, '2026-06-22 14:02:22', '2026-06-22 14:02:22'),
(25, 'Ali', 'ali@gmail.com', '+923152584884', NULL, '$2y$10$AtnMtA/EP9xGI.UM2e.tIOO/HppogO3H6NXAkatSGRQE73RjSJ7jS', '', 1, 0, NULL, NULL, '2026-06-22 15:15:24', '2026-06-22 15:15:24'),
(26, 'fakhir', 'faki@gmail.com', '03125879355', NULL, '$2y$10$4krEW6DXLCcW9q8eSm2o7u8N4mRvN2tFztlPwTM40nXFo4ryYKq3S', '', 1, 0, NULL, NULL, '2026-06-22 15:33:16', '2026-06-22 15:33:16'),
(27, 'qasim', 'qa@gmail.com', '+923152584884', NULL, '$2y$10$JEaMGPglQHxgvstSd..dI.8G8h9Tn0UO3XMFbPGkM5wm5RFIEFtF.', 'user', 1, 0, NULL, NULL, '2026-06-22 18:05:34', '2026-06-22 18:05:34'),
(28, 'qasim', 'qs@gmail.com', '+923152584884', NULL, '$2y$10$I7z4yW.piHfx1uWp/P/uAu3UStzKmMqqv79iAy0wJ2Pzl8vEh/MmK', '', 1, 0, NULL, NULL, '2026-06-22 18:20:12', '2026-06-22 18:20:12');

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

CREATE TABLE `vaccines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `dosage` varchar(50) NOT NULL,
  `doses_required` int(11) DEFAULT 1,
  `interval_days` int(11) DEFAULT 0,
  `is_available` tinyint(1) DEFAULT 1,
  `hospital_id` int(11) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `price` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `age_group` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`id`, `name`, `description`, `dosage`, `doses_required`, `interval_days`, `is_available`, `hospital_id`, `stock_quantity`, `price`, `created_at`, `updated_at`, `age_group`) VALUES
(1, 'Hepatitis B', 'Protects against Hepatitis B virus. 3-dose course required.', '0.5ml', 3, 30, 1, NULL, 100, 500.00, '2026-06-20 08:12:26', '2026-06-20 08:12:26', NULL),
(2, 'Tetanus Booster', 'Protects against tetanus. Single dose booster.', '0.5ml', 1, 0, 1, NULL, 200, 300.00, '2026-06-20 08:12:26', '2026-06-20 08:12:26', NULL),
(3, 'Influenza', 'Annual flu vaccine.', '0.5ml', 1, 0, 1, NULL, 50, 400.00, '2026-06-20 08:12:26', '2026-06-20 08:12:26', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_parent_id` (`parent_id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospital_requests`
--
ALTER TABLE `hospital_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hospital_id` (`hospital_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `hospital_requests`
--
ALTER TABLE `hospital_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `vaccines`
--
ALTER TABLE `vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `children`
--
ALTER TABLE `children`
  ADD CONSTRAINT `children_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD CONSTRAINT `vaccines_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE SET NULL;
COMMIT;
