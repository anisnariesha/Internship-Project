-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 14, 2025 at 08:57 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ers_db_iw`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(3) NOT NULL,
  `admin_id` varchar(200) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_id`, `password`) VALUES
(1, 'admin123', '$2b$12$pQY48.97ZOn1fcAR2./0iOd30uTaHCGKMy28HQEE1jLu/N3ZGJ1te');

-- --------------------------------------------------------

--
-- Table structure for table `forwarders`
--

CREATE TABLE `forwarders` (
  `id` int(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `deleted` tinyint(1) DEFAULT 0,
  `icon_class` varchar(100) DEFAULT 'bi-envelope'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forwarders`
--

INSERT INTO `forwarders` (`id`, `name`, `deleted`, `icon_class`) VALUES
(1, 'finance', 0, 'bi-cash-coin'),
(2, 'procurement', 0, 'bi-cart-check'),
(31, 'payroll', 1, 'bi-wallet-fill');

-- --------------------------------------------------------

--
-- Table structure for table `forwarders_list`
--

CREATE TABLE `forwarders_list` (
  `id` int(11) NOT NULL,
  `forwarder_name` varchar(100) NOT NULL,
  `forwarder_email` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `created_by` varchar(100) DEFAULT NULL,
  `action` enum('add','remove') DEFAULT 'add'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forwarders_list`
--

INSERT INTO `forwarders_list` (`id`, `forwarder_name`, `forwarder_email`, `description`, `created_at`, `created_by`, `action`) VALUES
(1, 'Finance IW', 'finance@inerwave.com.my', 'For finance team', '2025-07-24 09:55:28', 'N/A', 'add'),
(2, 'Procurement IW', 'procurement@inerwave.com.my', 'Company\'s procurement with client, vendor, etc.', '2025-07-24 10:41:05', 'N/A', 'add');

-- --------------------------------------------------------

--
-- Table structure for table `forwarder_creation_logs`
--

CREATE TABLE `forwarder_creation_logs` (
  `id` int(11) NOT NULL,
  `forwarder_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `acted_by` varchar(255) NOT NULL,
  `timestamp` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forwarder_creation_logs`
--

INSERT INTO `forwarder_creation_logs` (`id`, `forwarder_id`, `action`, `acted_by`, `timestamp`) VALUES
(3, 31, 'create', 'Nariesha Alizan', '2025-09-14 14:45:21');

-- --------------------------------------------------------

--
-- Table structure for table `forwarder_deletion_logs`
--

CREATE TABLE `forwarder_deletion_logs` (
  `id` int(11) NOT NULL,
  `forwarder_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `acted_by` varchar(255) NOT NULL,
  `timestamp` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forwarder_deletion_logs`
--

INSERT INTO `forwarder_deletion_logs` (`id`, `forwarder_id`, `action`, `acted_by`, `timestamp`) VALUES
(3, 31, 'delete', 'Nariesha Alizan', '2025-09-14 14:45:45');

-- --------------------------------------------------------

--
-- Table structure for table `staff_emails`
--

CREATE TABLE `staff_emails` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(255) NOT NULL,
  `deleted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_by` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_emails`
--

INSERT INTO `staff_emails` (`id`, `email`, `created_at`, `created_by`, `deleted_at`, `deleted_by`) VALUES
(1, 'admin@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(2, 'amni.farihah@inerwave.com.my', '0000-00-00 00:00:00', 'Nariesha Alizan', '0000-00-00 00:00:00', ''),
(3, 'anismarhaini@inerwave.com.my', '0000-00-00 00:00:00', 'Nariesha Alizan', '0000-00-00 00:00:00', ''),
(4, 'fairuza@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(5, 'fazliana@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(6, 'faris.kalam@inerwave.com.my', '0000-00-00 00:00:00', 'Nariesha Alizan', '0000-00-00 00:00:00', ''),
(7, 'fazliana@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(8, 'felice.felix@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(9, 'finance@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(10, 'hezri@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(11, 'iqbal.rahimi@inerwave.com.my', '0000-00-00 00:00:00', 'Nariesha Alizan', '0000-00-00 00:00:00', ''),
(12, 'irham@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(13, 'izharudin@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(14, 'izzuddin.hidzir@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(15, 'lokman.ahmad@inerwave.com.my', '0000-00-00 00:00:00', 'Nariesha Alizan', '0000-00-00 00:00:00', ''),
(16, 'nazmi@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(17, 'procurement@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(18, 'roshaema.aziz@inerwave.com.my', '0000-00-00 00:00:00', 'Nariesha Alizan', '0000-00-00 00:00:00', ''),
(19, 'syuhaida@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(20, 'bizdev@inerwave.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', ''),
(79, 'farihah@inerwave.com.my', '2025-09-14 02:45:32', 'Nariesha Alizan', '2025-09-14 03:28:21', 'Nariesha Alizan');

-- --------------------------------------------------------

--
-- Table structure for table `staff_forwarders`
--

CREATE TABLE `staff_forwarders` (
  `id` int(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `forwarders_id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_forwarders`
--

INSERT INTO `staff_forwarders` (`id`, `email`, `forwarders_id`) VALUES
(1, 'izharudin@inerwave.com.my', 1),
(2, 'syuhaida@inerwave.com.my', 1),
(3, 'irham@inerwave.com.my', 2),
(4, 'nazmi@inerwave.com.my', 2),
(5, 'faris.kalam@inerwave.com.my', 2),
(181, 'anismarhaini@inerwave.com.my', 1);

-- --------------------------------------------------------

--
-- Table structure for table `staff_forwarder_logs`
--

CREATE TABLE `staff_forwarder_logs` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `forwarders_id` int(11) NOT NULL,
  `action` enum('add','remove') NOT NULL,
  `acted_by` varchar(100) DEFAULT NULL,
  `acted_at` datetime DEFAULT current_timestamp(),
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_forwarder_logs`
--

INSERT INTO `staff_forwarder_logs` (`id`, `email`, `forwarders_id`, `action`, `acted_by`, `acted_at`, `timestamp`) VALUES
(1, 'faris.kalam@inerwave.com.my', 2, 'add', 'Nariesha Alizan', '2025-09-14 12:22:57', '2025-09-14 12:22:57'),
(2, 'faris.kalam@inerwave.com.my', 2, 'remove', 'Nariesha Alizan', '2025-09-14 12:23:23', '2025-09-14 12:23:23'),
(200, 'anismarhaini@inerwave.com.my', 1, 'add', 'Nariesha Alizan', '2025-09-14 12:42:21', '2025-09-14 12:42:21'),
(201, 'anismarhaini@inerwave.com.my', 1, 'remove', 'Nariesha Alizan', '2025-09-14 12:42:39', '2025-09-14 12:42:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forwarders`
--
ALTER TABLE `forwarders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forwarders_list`
--
ALTER TABLE `forwarders_list`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `forwarder_name` (`forwarder_name`),
  ADD UNIQUE KEY `forwarder_email` (`forwarder_email`);

--
-- Indexes for table `forwarder_creation_logs`
--
ALTER TABLE `forwarder_creation_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forwarder_id` (`forwarder_id`);

--
-- Indexes for table `forwarder_deletion_logs`
--
ALTER TABLE `forwarder_deletion_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forwarder_id` (`forwarder_id`);

--
-- Indexes for table `staff_emails`
--
ALTER TABLE `staff_emails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_forwarders`
--
ALTER TABLE `staff_forwarders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_forwarder_logs`
--
ALTER TABLE `staff_forwarder_logs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `forwarders`
--
ALTER TABLE `forwarders`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `forwarders_list`
--
ALTER TABLE `forwarders_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `forwarder_creation_logs`
--
ALTER TABLE `forwarder_creation_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `forwarder_deletion_logs`
--
ALTER TABLE `forwarder_deletion_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `staff_emails`
--
ALTER TABLE `staff_emails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `staff_forwarders`
--
ALTER TABLE `staff_forwarders`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=182;

--
-- AUTO_INCREMENT for table `staff_forwarder_logs`
--
ALTER TABLE `staff_forwarder_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=202;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `forwarder_creation_logs`
--
ALTER TABLE `forwarder_creation_logs`
  ADD CONSTRAINT `forwarder_creation_logs_ibfk_1` FOREIGN KEY (`forwarder_id`) REFERENCES `forwarders` (`id`);

--
-- Constraints for table `forwarder_deletion_logs`
--
ALTER TABLE `forwarder_deletion_logs`
  ADD CONSTRAINT `forwarder_deletion_logs_ibfk_1` FOREIGN KEY (`forwarder_id`) REFERENCES `forwarders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
