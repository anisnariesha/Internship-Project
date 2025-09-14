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
-- Database: `ers_db_g2r`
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
(1, 'g2r_all', 0, 'bi-people'),
(2, 'g2r_management', 0, 'bi-person-gear'),
(3, 'g2r_it', 0, 'bi-motherboard'),
(4, 'g2r_cme', 0, 'bi-diagram-3'),
(5, 'g2r_hr', 0, 'bi-person-badge'),
(6, 'g2r_dossier', 0, 'bi-folder2-open'),
(7, 'g2r_finance', 0, 'bi-cash-coin'),
(8, 'g2r_pmo', 0, 'bi-kanban'),
(9, 'g2r_ibc', 0, 'bi-broadcast'),
(10, 'g2r_admin', 0, 'bi-gear'),
(11, 'g2r_safety', 0, 'bi-shield-check'),
(12, 'enquiries', 0, 'bi-question-circle'),
(13, 'g2r_fiber', 0, 'bi-wifi'),
(14, 'g2r_slt', 0, 'bi-person-lines-fill'),
(15, 'g2r_acc', 0, 'bi-receipt'),
(16, 'g2r_central', 0, 'bi-building'),
(17, 'g2r_bd', 0, 'bi-graph-up-arrow'),
(18, 'g2r_hra', 0, 'bi-person-plus'),
(19, 'g2r_iso', 0, 'bi-award'),
(20, 'g2r_jendela', 0, 'bi-window'),
(21, 'g2r_tc', 0, 'bi-cpu'),
(22, 'helpdesk', 0, 'bi-headset'),
(23, 'procurement', 0, 'bi-cart-check'),
(24, 'yayasan.g2r', 0, 'bi-heart'),
(25, 'tulevahelpdesk', 0, 'bi-life-preserver'),
(26, 'yayasan.pma', 0, 'bi-person-check'),
(27, 'g2r_payroll', 0, 'bi-wallet'),
(28, 'g2r_payrolls', 0, 'bi-wallet2'),
(29, 'g2r_powerbi', 1, 'bi-bar-chart'),
(30, 'g2r_suratan', 1, 'bi-file-text');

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
(1, 'G2R All', 'g2r_all@g2r.com.my', 'For all staff', '2025-07-24 09:55:28', 'N/A', 'add'),
(2, 'Management Team', 'g2r_management@g2r.com.my', 'For management team', '2025-07-24 10:41:05', 'N/A', 'add'),
(3, 'IT Team', 'g2r_it@g2r.com.my', 'For IT team', '2025-07-24 10:41:05', 'N/A', 'add'),
(4, 'CME Team', 'g2r_cme@g2r.com.my', 'For Civil, Mechanical, and Electrical team\r\n', '2025-07-24 10:41:05', 'N/A', 'add'),
(5, 'HR Team', 'g2r_hr@g2r.com.my', 'For HR team', '2025-07-24 10:41:05', 'N/A', 'add'),
(6, 'Document Controller Team', 'g2r_dossier@g2r.com.my', 'For documentation team', '2025-07-24 10:41:05', 'N/A', 'add'),
(7, 'Finance team', 'g2r_finance@g2r.com.my', 'For finance team', '2025-07-24 10:41:05', 'N/A', 'add'),
(8, 'PMO Team', 'g2r_pmo@g2r.com.my', 'For project management team', '2025-07-24 10:41:05', 'N/A', 'add'),
(9, 'IBC Team', 'g2r_ibc@g2r.com.my', 'For in-building coverage team', '2025-07-24 10:41:05', 'N/A', 'add'),
(10, 'CEO Office Team', 'g2r_admin@g2r.com.my', 'For admin team', '2025-07-24 10:41:05', 'N/A', 'add'),
(11, 'Safety Team', 'g2r_safety@g2r.com.my', 'For safety team', '2025-07-24 10:41:05', 'N/A', 'add'),
(12, 'QnA', 'enquiries@g2r.com.my', 'Questions or request from outsider', '2025-07-24 10:41:05', 'N/A', 'add'),
(13, 'Fiber work team', 'g2r_fiber@g2r.com.my', 'For fiber work team', '2025-07-24 10:41:05', 'N/A', 'add'),
(14, 'SLT Team', 'g2r_slt@g2r.com.my', 'For senior leadership team', '2025-07-24 10:41:05', 'N/A', 'add'),
(15, 'PO Team', 'g2r_acc@g2r.com.my', 'Payment \"PO\" for Edotco', '2025-07-24 10:41:05', 'N/A', 'add'),
(16, 'Central Team', 'g2r_central@g2r.com.my', 'For central branch G2R', '2025-07-24 10:41:05', 'N/A', 'add'),
(17, 'BD Team', 'g2r_bd@g2r.com.my', 'For business development (person who seek sales)\r\n', '2025-07-24 10:41:05', 'N/A', 'add'),
(18, 'HR and Admin Team', 'g2r_hra@g2r.com.my', 'Merge of HR and Admin', '2025-07-24 10:41:05', 'N/A', 'add'),
(19, 'ISO team', 'g2r_iso@g2r.com.my', 'For ISO team', '2025-07-24 10:41:05', 'N/A', 'add'),
(20, 'Jendela Team', 'g2r_jendela@g2r.com.my', 'MCMC project, curtains installment at PPR', '2025-07-24 10:41:05', 'N/A', 'add'),
(21, 'TC Team', 'g2r_tc@g2r.com.my', 'For Tuleva Cube team', '2025-07-24 10:41:05', 'N/A', 'add'),
(22, 'Support team', 'helpdesk@g2r.com.my', 'For support team', '2025-07-24 10:41:05', 'N/A', 'add'),
(23, 'Procurement Team', 'procurement@g2r.com.my', 'Company\'s procurement with client, vendor, etc.', '2025-07-24 10:41:05', 'N/A', 'add'),
(24, 'Yayasan G2R', 'yayasan.g2r@g2r.com.my', 'Company\'s charity program', '2025-07-24 10:41:05', 'N/A', 'add'),
(25, 'TC Support team', 'tulevahelpdesk@g2r.com.my', 'For Tuleva Cube support team', '2025-07-24 10:41:05', 'N/A', 'add'),
(26, 'Trustee of Yayasan G2R', 'yayasan.pma@g2r.com.my', 'Top lead for Yayasan G2R (outsider)', '2025-07-24 10:41:05', 'N/A', 'add'),
(27, 'Salary Team 1', 'g2r_payroll@g2r.com.my', 'For salary management team', '2025-07-24 10:41:05', 'Amni Farihah', 'add'),
(28, 'Salary Team 2', 'g2r_payrolls@g2r.com.my', 'For salary management team', '2025-07-24 10:41:05', 'Amni Farihah', 'add');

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
(1, 29, 'create', 'Nariesha Alizan', '2025-09-11 15:33:38'),
(2, 30, 'create', 'Nariesha Alizan', '2025-09-11 16:37:41');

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
(1, 29, 'delete', 'Nariesha Alizan', '2025-09-11 16:31:29'),
(2, 30, 'delete', 'Nariesha Alizan', '2025-09-11 16:38:16');

-- --------------------------------------------------------

--
-- Table structure for table `staff_emails`
--

CREATE TABLE `staff_emails` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(255) NOT NULL,
  `deleted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_by` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_emails`
--

INSERT INTO `staff_emails` (`id`, `staff_id`, `name`, `email`, `created_at`, `created_by`, `deleted_at`, `deleted_by`, `status`, `department`, `region`) VALUES
(1, 'G2R0000000', 'MOHD FIRDAUS BIN IBRAHIM', 'firdaus.ibrahim@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'ITSI', 'HQ'),
(2, 'G2R2010001', 'MUHAMMAD HEZRI BIN MAHMUD	', 'hezri.mahmud@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'CEOFF', 'HQ'),
(3, 'G2R2010002', 'SYUHAIDA BINTI MUHAMAD	', 'syuhaida@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'FN', 'HQ'),
(4, 'G2R2010003	', 'ZAINAL ABIDIN BIN ABU TALIB	', 'zainal.abidin@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'SECURITY', 'HQ'),
(5, 'G2R2014006	', 'NOOR ARIFF BIN ABD AZIZ	', 'ariff.aziz@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-PMO', 'HQ'),
(6, 'G2R2015008	', 'MOHD NOOR TARMIZI BIN MOHAMED YUSOFF	', 'noor.tarmizi@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-IBC', 'HQ'),
(7, 'G2R2016014', 'MOHD AIMAN BIN MOHD HALMI	', 'aiman.halmi@g2r.com.my	', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(8, 'G2R2016017', 'MUHAMMAD SHAHIR BIN MUSIDIK	', 'shahir.musidik@g2r.com.my	', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(9, 'G2R2016018', 'MOHAMAD HAFZAN BIN MOHAMAD BAKRI', 'mohd.hafzan@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(10, 'G2R2016019	', 'MUHD ZAHIRUDDIN BIN ABD AZIZ	', 'muhd.zahiruddin@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(11, 'G2R2017021', 'MUHAMMAD IRHAM BIN NAZRI	', 'irham.nazri@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-PMO', 'HQ'),
(12, 'G2R2017022	', 'IEZUAL BIN HASHIM	', 'iezul.hashim@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(13, 'G2R2017023', 'NURUL AZLINDA BINTI AZMI	', 'nurul.azlinda@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'HR', 'HQ'),
(14, 'G2R2018028', 'EZZERIE HELMIE BIN AHMAD	', 'ezzerie.ahmad@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2025-05-30 03:10:13', 'Adam Najmee', 'Inactive', 'TECH-IBC', 'CENTRAL'),
(15, 'G2R2019033', 'MOHAMMAD FIRDAHUS BIN RAMLI	', 'firdahus.ramli@g2r.com.my	', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'SOUTHERN'),
(16, 'G2R2019035', 'MOHAMAD NAZMI NAIM BIN MOHD ARIFF	', 'nazmi.ariff@g2r.com.my	', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'ITSI', 'HQ'),
(17, 'G2R2020042	', 'MOHD KHAIRIL BIN OTHMAN	', 'mohd.khairil@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'HR', 'HQ'),
(18, 'G2R2020046', 'MUHAMMAD AMMAR BIN AZMAN	', 'ammar.azman@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2025-06-26 06:37:46', 'Nariesha Alizan', 'Inactive', 'TECH-PMO', 'HQ'),
(19, 'G2R2020048	', 'MOHD AZAR BIN OSMAN	', 'mohd.azar@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'SECURITY', 'HQ'),
(20, 'G2R2020050	', 'MUHAMMAD NASHRUL ASHRAF BIN ZULKEFLE	', 'nashrul.ashraf@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'SOUTHERN'),
(21, 'G2R2020057', 'MUHAMAD FAUZAN BIN SHARIF	', 'fauzan.sharif@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2025-07-17 02:16:01', 'Nariesha Alizan', 'Inactive', 'TECH-CME', 'HQ'),
(22, 'G2R2020058	', 'MUHAMAD HAFIZ BIN MUHAMAD SHUKRI	', 'hafiz.shukri@g2r.com.my	', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(23, 'G2R2021061', 'MUHAMMAD QAYYIM BIN ESA	', 'qayyim.esa@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-PMO', 'SOUTHERN'),
(24, 'G2R2021065	', 'KHAIRUL FAIZ BIN ISHAK	', 'khairul.faiz@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(25, 'G2R2021082', 'WAN NUR AMANINA BINTI WAN ROSNI	', 'amanina.rosni@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-IBC', 'HQ'),
(26, 'G2R2021083	', 'MOHAMAD JAMIL BIN HUSSIN	', 'jamil.hussin@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'ITSI', 'HQ'),
(27, 'G2R2021086', 'MUHAMMAD IZHAM AZIM BIN JAMAL NASIR	', 'azim.jamal@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(28, 'G2R2021088', 'MUHAMMAD RIZAL BIN OMAR	', 'rizal.omar@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2025-07-17 02:16:37', 'Nariesha Alizan', 'Inactive', 'TECH-CME', 'HQ'),
(29, 'G2R2021091	', 'NUR EMILY AYUNI BINTI MOHD BADROLNIZAN	', 'emily.ayuni@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2025-06-26 06:38:04', 'Nariesha Alizan', 'Inactive', 'TECH-PMO	', 'HQ'),
(30, 'G2R2021097	', 'ZURAIDAH BINTI SHARIFF	', 'zuraidah.shariff@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'HR', 'HQ'),
(31, 'G2R2021099', 'MUHAMAD AFIF AFHAM BIN SUHAZERI	', 'afif.suhazeri@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'SOUTHERN'),
(32, 'G2R2021112', 'FAIRUZA HUSNA BINTI JAAFAR	', 'fairuza.jaafar@g2r.com.my	', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'CEOFF', 'CENTRAL'),
(33, 'G2R2022117', 'AHMAD HAZIM BIN MOHD NADZRI	', 'hazim.nadzri@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(34, 'G2R2022131	', 'SITI KHATIJAH BINTI MOHD ZAIN	', 'khatijah.zain@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'FN', 'HQ'),
(35, 'G2R2022140	', 'NURUL SYUHADA BINTI ISMAIL	', 'nurul.syuhada@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(36, 'G2R2022154', 'MUHAMMAD AIDI SHAH NIZAM BIN JUZAINI	', 'aidi.shah@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(37, 'G2R2022155	', 'SITI NUR SYUHADAH MAULAT ROSLAN	', 'siti.syuhadah@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-IBC', 'CENTRAL'),
(38, 'G2R2022157	', 'MOHD FARRAHAIM BIN MOHD PARULAZI	', 'mohd.farrahaim@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(39, 'G2R2023165	', 'MUHAMMAD FAKHRURROZI BIN BARDAN	', 'fakhrurrozi.bardan@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2025-06-25 07:52:05', 'Ahmad Arif Aiman', 'Inactive', 'TECH-IBC	', 'CENTRAL'),
(40, 'G2R2023180	', 'SAFFA NAJLAA BINTI ZUALKPLI	', 'saffa.najlaa@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'HR', 'HQ'),
(41, 'G2R2024185	', 'MOHD AMMAR BIN AHMAD JOHARI	', 'ammar.johari@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'CEOFF', 'HQ'),
(42, 'G2R2024189	', 'MUHAMMAD ZAKWAN BIN NORDIN	', 'zakwan.nordin@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'CENTRAL'),
(43, 'G2R2024196	', 'MUHAMMAD RAFIQ BIN MOHAMAD RUSHDAN	', 'rafiq.rushdan@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'TECH-IBC', 'CENTRAL'),
(44, 'G2R2024198', 'MUHAMMAD FARIS BIN MOHD KALAM', 'faris.kalam@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'ITSI', 'HQ'),
(45, 'G2R2024199	', 'SITI HAJAR BINTI AHMAD	', 'siti.hajar@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'CEOFF', 'HQ'),
(46, 'G2R2024200', 'IZHARUDIN BIN JAAFAR	', 'izharudin.jaafar@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'FN', 'HQ'),
(47, 'G2R2024202', 'SITI NUR ALIAH BINTI FADIR	', 'nur.aliah@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', '', 'Active', 'FN', 'HQ'),
(48, 'G2R2025206	', 'NORIZATUL HUSNA BINTI MOHD RIDZUAN	', 'norizatul.husna@g2r.com.my	', '0000-00-00 00:00:00', 'Faris Kalam', '0000-00-00 00:00:00', '', 'Active', 'TECH-PMO', 'HQ'),
(49, 'G2R2023173', 'AIMEERUDDIN BIN ZAINOL ABIDIN', 'aimeer.zainol@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'TECH-PMO', 'HQ'),
(50, 'N/A', 'N/A', 'alex@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', 'N/A', 'Inactive', 'N/A', 'N/A'),
(51, 'N/A', 'N/A', 'elaine@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', 'N/A', 'Inactive', 'N/A', 'N/A'),
(52, 'G2R2015009', 'MOHD FAIZUL BIN HAMID', 'faizul.hamid@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'TECH-CME', 'HQ'),
(53, 'G2R2015010', 'FARHANA BINTI MENHURI', 'farhana.menhuri@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'HR', 'HQ'),
(54, 'G2R2023166', 'NOR FAZLIANA BINTI MOKHTAR', 'fazliana.mokhtar@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'FN', 'HQ'),
(55, 'G2R2021075', 'MUHAMMAD FAZWAN BIN AZNOR', 'fazwan.aznor@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'CEOFF', 'CENTRAL'),
(56, 'N/A', 'N/A', 'hairris.johari@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', 'N/A', 'Inactive', 'N/A', 'N/A'),
(57, 'N/A', 'N/A', 'hezal.zainal@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', 'N/A', 'Inactive', 'N/A', 'N/A'),
(58, 'G2R2020037', 'ISMAHADI BIN ISMAIL', 'ismahadi.ismail@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'G2M', 'CENTRAL'),
(59, 'N/A', 'N/A', 'mohd.faizal@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', 'N/A', 'Inactive', 'N/A', 'N/A'),
(60, 'G2R2021084', 'MUHAMMAD NAIM BIN MOHD FAUZI', 'naim.fauzi@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'FN', 'HQ'),
(61, 'G2R2023181', 'NORIZAN BINTI AZIZAN', 'norizan.azizan@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'HR', 'HQ'),
(62, 'G2R2017025', 'NUR FAZLIN ATIQAH BINTI RAMLI', 'nur.fazlin@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'TECH-IBC', 'SOUTHERN'),
(63, 'N/A', 'N/A', 'ronin@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '0000-00-00 00:00:00', 'N/A', 'Inactive', 'N/A', 'N/A'),
(64, 'G2R2024190', 'SHARIL NUHAIRI BIN MUHAMAD', 'sharil.muhamad@g2r.com.my', '0000-00-00 00:00:00', 'N/A', '2000-12-31 16:00:00', 'N/A', 'Inactive', 'TECH-PMO', 'HQ'),
(66, 'G2R2025207', 'MUHAMMAD IZZUDDIN BIN HIDZIR', 'izzuddin.hidzir@g2r.com.my', '2025-04-25 08:41:51', 'Faris Kalam', '0000-00-00 00:00:00', '', 'Active', 'FN', 'HQ'),
(67, 'G2R2025208', 'MUHAMMAD RIDZWAN AFFIQ BIN ABD MANAF', 'ridzwan.affiq@g2r.com.my', '2025-04-25 08:49:42', 'Faris Kalam', '0000-00-00 00:00:00', '', 'Active', 'IBC', 'HQ'),
(69, 'G2R2025209', 'AHMAD ARIF AIMAN BIN ABDUL RANI', 'arif.aiman@g2r.com.my', '2025-05-02 02:53:10', 'Faris Kalam', '2025-07-17 02:17:22', 'Nariesha Alizan', 'Inactive', 'ITSI', 'HQ'),
(70, 'G2R2025210', 'ROSHAEMA BINTI ABD AZIZ', 'roshaema.aziz@g2r.com.my', '2025-05-05 07:48:35', 'Nariesha Alizan & Amni Farihah', '0000-00-00 00:00:00', '', 'Active', 'TECH-CME', 'HQ'),
(71, 'G2R2025211', 'MOHD SAAD BIN MAT ISA', 'saad.isa@g2r.com.my', '2025-05-05 07:49:23', 'Nariesha Alizan & Amni Farihah', '0000-00-00 00:00:00', '', 'Active', 'HR', 'HQ'),
(72, 'G2R2024197', 'AMNI FARIHAH BINTI ROSHDI', 'amni.farihah@g2r.com.my', '2025-05-02 08:21:40', 'Nariesha Alizan', '0000-00-00 00:00:00', '', 'Active', 'ITSI', 'HQ'),
(73, 'G2R2025212', 'NUR ANIS MARHAINI BINTI AZIZAN	', 'anis.marhaini@g2r.com.my', '2025-06-10 04:00:00', 'Adam Najmee', '0000-00-00 00:00:00', '', 'Active', 'FN', 'HQ'),
(74, 'G2R2025213', 'MD LOKMAN BIN AHMAD', 'lokman.ahmad@g2r.com.my', '2025-06-16 04:08:50', 'Adam Najmee', '2025-06-16 04:08:50', '', 'Active', 'TECH-PMO', 'CENTRAL'),
(75, 'G2R2025216', 'MUHAMAD IQBAL BIN RAHIMI', 'iqbal.rahimi@g2r.com.my', '2025-07-18 07:43:38', 'Amni Farihah', '2025-07-18 07:43:38', '', 'Active', 'ITSI', 'HQ'),
(76, 'G2R2025217', 'NORNASUHA BINTI KAMARUDIN', 'nasuha.kamarudin@g2r.com.my', '2025-07-18 07:44:28', 'Amni Farihah', '2025-07-18 07:44:28', '', 'Active', 'CEOFF', 'CENTRAL'),
(77, 'G2R2025221', 'MOHAMMAD FAUZIE BIN GOLAM AHAD', 'fauzie.golam@g2r.com.my', '2025-07-31 06:40:39', 'Adam Najmee', '0000-00-00 00:00:00', '', 'Active', 'TECH-PMO', 'EASTERN'),
(78, 'G2R2025224', 'SITI SARAH BINTI MUHAMMED JAMIL', 'sarah.jamil@g2r.com.my', '2025-09-12 09:39:42', 'Nariesha Alizan', '2025-09-12 09:39:42', '', 'Active', 'CEOFF', 'CENTRAL');

-- --------------------------------------------------------

--
-- Table structure for table `staff_forwarders`
--

CREATE TABLE `staff_forwarders` (
  `id` int(50) NOT NULL,
  `staff_id` varchar(255) NOT NULL,
  `forwarders_id` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_forwarders`
--

INSERT INTO `staff_forwarders` (`id`, `staff_id`, `forwarders_id`) VALUES
(1, 'G2R0000000', 1),
(2, 'G2R0000000', 3),
(3, 'G2R0000000', 21),
(4, 'G2R2010001', 1),
(5, 'G2R2010001', 2),
(6, 'G2R2010001', 14),
(7, 'G2R2010001', 17),
(8, 'G2R2010001', 23),
(9, 'G2R2010002', 1),
(10, 'G2R2010002', 2),
(11, 'G2R2010002', 7),
(12, 'G2R2010002', 10),
(13, 'G2R2010002', 14),
(14, 'G2R2010002', 23),
(15, 'G2R2010002', 27),
(16, 'G2R2010002', 28),
(17, 'G2R2010003	', 1),
(18, 'G2R2010003	', 4),
(19, 'G2R2010003	', 11),
(20, 'G2R2010003	', 12),
(21, 'G2R2010003	', 14),
(22, 'G2R2010003	', 15),
(23, 'G2R2010003	', 20),
(24, 'G2R2010003	', 21),
(25, 'G2R2010003	', 23),
(26, 'G2R2014006	', 1),
(27, 'G2R2014006	', 4),
(28, 'G2R2014006	', 12),
(29, 'G2R2014006	', 15),
(30, 'G2R2014006	', 19),
(31, 'G2R2014006	', 21),
(32, 'G2R2014006	', 22),
(33, 'G2R2014006	', 23),
(34, 'G2R2015008	', 1),
(35, 'G2R2015008	', 9),
(36, 'G2R2015008	', 21),
(37, 'G2R2016014', 1),
(38, 'G2R2016017', 1),
(39, 'G2R2016017', 21),
(40, 'G2R2016019	', 1),
(41, 'G2R2016019	', 4),
(42, 'G2R2016018', 1),
(43, 'G2R2017021', 1),
(44, 'G2R2017021', 8),
(45, 'G2R2017021', 9),
(46, 'G2R2017021', 13),
(47, 'G2R2017021', 15),
(48, 'G2R2017021', 19),
(49, 'G2R2017021', 20),
(50, 'G2R2017021', 21),
(51, 'G2R2017021', 23),
(52, 'G2R2017022	', 1),
(53, 'G2R2018028', 1),
(54, 'G2R2018028', 9),
(55, 'G2R2018028', 15),
(56, 'G2R2018028', 16),
(57, 'G2R2017023', 1),
(58, 'G2R2017023', 5),
(59, 'G2R2017023', 19),
(60, 'G2R2017023', 27),
(61, 'G2R2017023', 28),
(62, 'G2R2019033', 1),
(63, 'G2R2019035', 1),
(64, 'G2R2019035', 3),
(65, 'G2R2019035', 19),
(66, 'G2R2019035', 21),
(67, 'G2R2020042	', 1),
(68, 'G2R2020042	', 2),
(69, 'G2R2020042	', 14),
(70, 'G2R2020042	', 19),
(71, 'G2R2020042	', 21),
(72, 'G2R2020048	', 1),
(73, 'G2R2020048	', 11),
(74, 'G2R2020048	', 20),
(75, 'G2R2020048	', 21),
(76, 'G2R2020050	', 1),
(77, 'G2R2020050	', 4),
(78, 'G2R2020057', 1),
(79, 'G2R2020058	', 1),
(80, 'G2R2021061', 1),
(81, 'G2R2021061', 4),
(82, 'G2R2021061', 8),
(83, 'G2R2021061', 13),
(84, 'G2R2021061', 15),
(85, 'G2R2021061', 20),
(86, 'G2R2021061', 21),
(87, 'G2R2021061', 23),
(88, 'G2R2021065	', 1),
(89, 'G2R2021065	', 4),
(90, 'G2R2021065	', 15),
(91, 'G2R2021082', 1),
(92, 'G2R2021082', 9),
(93, 'G2R2021082', 15),
(94, 'G2R2021083	', 1),
(95, 'G2R2021083	', 3),
(96, 'G2R2021083	', 11),
(97, 'G2R2021083	', 21),
(98, 'G2R2021083	', 24),
(99, 'G2R2021083	', 25),
(100, 'G2R2021086', 1),
(101, 'G2R2021088', 1),
(102, 'G2R2021097	', 1),
(103, 'G2R2021099', 1),
(104, 'G2R2021112', 1),
(105, 'G2R2021112', 10),
(106, 'G2R2021112', 19),
(107, 'G2R2021112', 21),
(108, 'G2R2021112', 24),
(109, 'G2R2022117', 1),
(110, 'G2R2022131	', 1),
(111, 'G2R2022131	', 7),
(112, 'G2R2022140	', 1),
(113, 'G2R2022140	', 4),
(114, 'G2R2022140	', 6),
(115, 'G2R2022140	', 20),
(116, 'G2R2022154', 1),
(117, 'G2R2022155	', 1),
(118, 'G2R2022155	', 9),
(119, 'G2R2022155	', 15),
(120, 'G2R2022157	', 1),
(121, 'G2R2023165	', 1),
(122, 'G2R2023165	', 9),
(123, 'G2R2023165	', 15),
(124, 'G2R2023166', 1),
(125, 'G2R2023166', 7),
(126, 'G2R2023180	', 1),
(127, 'G2R2023180	', 5),
(128, 'G2R2020046', 1),
(129, 'G2R2020046', 6),
(130, 'G2R2024185	', 1),
(131, 'G2R2024185	', 10),
(132, 'G2R2024189	', 1),
(133, 'G2R2024189	', 4),
(134, 'G2R2024189	', 9),
(135, 'G2R2024189	', 16),
(136, 'G2R2024196	', 1),
(137, 'G2R2024196	', 9),
(138, 'G2R2024197', 1),
(139, 'G2R2024197', 3),
(140, 'G2R2024198', 1),
(141, 'G2R2024198', 3),
(142, 'G2R2024199	', 1),
(143, 'G2R2024199	', 10),
(144, 'G2R2024200', 1),
(145, 'G2R2024200', 7),
(146, 'G2R2024202', 1),
(147, 'G2R2024202', 7),
(148, 'G2R2025206	', 1),
(149, 'G2R2025206	', 6),
(150, 'G2R2025206	', 8),
(151, 'G2R2025206	', 15),
(152, 'G2R2025206	', 23),
(153, 'G2R2025207', 1),
(154, 'G2R2025207', 7),
(155, 'G2R2025208', 1),
(156, 'G2R2025208', 9),
(157, 'G2R2025209', 1),
(158, 'G2R2025209', 3),
(159, 'G2R2025210', 1),
(160, 'G2R2025210', 4),
(161, 'G2R2025211', 1),
(162, 'G2R2025211', 5),
(163, 'G2R2025211', 14),
(164, 'G2R2025212', 1),
(165, 'G2R2025212', 7),
(166, 'G2R2025213', 1),
(167, 'G2R2025213', 8),
(168, 'G2R2025216', 1),
(169, 'G2R2025216', 3),
(170, 'G2R2025217', 1),
(171, 'G2R2025217', 10),
(172, 'G2R2024197', 3),
(173, 'G2R2024197', 3),
(174, 'G2R2024197', 3),
(175, 'G2R2024197', 6),
(176, 'G2R2025221', 1),
(177, 'G2R2025221', 8),
(178, 'G2R2025224', 10),
(179, 'G2R2025224', 1);

-- --------------------------------------------------------

--
-- Table structure for table `staff_forwarder_logs`
--

CREATE TABLE `staff_forwarder_logs` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(50) NOT NULL,
  `forwarders_id` int(11) NOT NULL,
  `action` enum('add','remove') NOT NULL,
  `acted_by` varchar(100) DEFAULT NULL,
  `acted_at` datetime DEFAULT current_timestamp(),
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_forwarder_logs`
--

INSERT INTO `staff_forwarder_logs` (`id`, `staff_id`, `forwarders_id`, `action`, `acted_by`, `acted_at`, `timestamp`) VALUES
(1, 'G2R0000000', 1, 'add', 'N/A', '2025-07-15 17:29:54', '2025-07-15 17:29:54'),
(2, 'G2R0000000', 3, 'add', 'N/A', '2025-07-15 17:29:54', '2025-07-15 17:29:54'),
(3, 'G2R0000000', 21, 'add', 'N/A', '2025-07-15 17:29:54', '2025-07-15 17:29:54'),
(4, 'G2R2010001', 1, 'add', 'N/A', '2025-07-15 17:31:15', '2025-07-15 17:31:15'),
(5, 'G2R2010001', 2, 'add', 'N/A', '2025-07-15 17:31:15', '2025-07-15 17:31:15'),
(6, 'G2R2010001', 14, 'add', 'N/A', '2025-07-15 17:31:15', '2025-07-15 17:31:15'),
(7, 'G2R2010001', 17, 'add', 'N/A', '2025-07-15 17:31:15', '2025-07-15 17:31:15'),
(8, 'G2R2010001', 23, 'add', 'N/A', '2025-07-15 17:31:15', '2025-07-15 17:31:15'),
(9, 'G2R2010002', 1, 'add', 'N/A', '2025-07-15 17:32:21', '2025-07-15 17:32:21'),
(10, 'G2R2010002', 2, 'add', 'N/A', '2025-07-15 17:32:21', '2025-07-15 17:32:21'),
(11, 'G2R2010002', 7, 'add', 'N/A', '2025-07-15 17:32:21', '2025-07-15 17:32:21'),
(12, 'G2R2010002', 10, 'add', 'N/A', '2025-07-15 17:32:21', '2025-07-15 17:32:21'),
(13, 'G2R2010002', 14, 'add', 'N/A', '2025-07-15 17:32:21', '2025-07-15 17:32:21'),
(14, 'G2R2010002', 23, 'add', 'N/A', '2025-07-15 17:32:21', '2025-07-15 17:32:21'),
(15, 'G2R2010002', 27, 'add', 'N/A', '2025-07-15 17:32:21', '2025-07-15 17:32:21'),
(16, 'G2R2010002', 28, 'add', 'N/A', '2025-07-15 17:32:21', '2025-07-15 17:32:21'),
(17, 'G2R2010003	', 1, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(18, 'G2R2010003	', 4, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(19, 'G2R2010003	', 11, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(20, 'G2R2010003	', 12, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(21, 'G2R2010003	', 14, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(22, 'G2R2010003	', 15, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(23, 'G2R2010003	', 20, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(24, 'G2R2010003	', 21, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(25, 'G2R2010003	', 23, 'add', 'N/A', '2025-07-15 17:33:14', '2025-07-15 17:33:14'),
(26, 'G2R2014006	', 1, 'add', 'N/A', '2025-07-15 17:34:38', '2025-07-15 17:34:38'),
(27, 'G2R2014006	', 4, 'add', 'N/A', '2025-07-15 17:34:38', '2025-07-15 17:34:38'),
(28, 'G2R2014006	', 12, 'add', 'N/A', '2025-07-15 17:34:38', '2025-07-15 17:34:38'),
(29, 'G2R2014006	', 15, 'add', 'N/A', '2025-07-15 17:34:38', '2025-07-15 17:34:38'),
(30, 'G2R2014006	', 19, 'add', 'N/A', '2025-07-15 17:34:38', '2025-07-15 17:34:38'),
(31, 'G2R2014006	', 21, 'add', 'N/A', '2025-07-15 17:34:38', '2025-07-15 17:34:38'),
(32, 'G2R2014006	', 22, 'add', 'N/A', '2025-07-15 17:34:38', '2025-07-15 17:34:38'),
(33, 'G2R2014006	', 23, 'add', 'N/A', '2025-07-15 17:34:38', '2025-07-15 17:34:38'),
(34, 'G2R2015008	', 1, 'add', 'N/A', '2025-07-15 17:35:07', '2025-07-15 17:35:07'),
(35, 'G2R2015008	', 9, 'add', 'N/A', '2025-07-15 17:35:07', '2025-07-15 17:35:07'),
(36, 'G2R2015008	', 21, 'add', 'N/A', '2025-07-15 17:35:07', '2025-07-15 17:35:07'),
(37, 'G2R2016014', 1, 'add', 'N/A', '2025-07-16 11:33:30', '2025-07-16 11:33:30'),
(38, 'G2R2016017', 1, 'add', 'N/A', '2025-07-16 11:33:53', '2025-07-16 11:33:53'),
(39, 'G2R2016017', 21, 'add', 'N/A', '2025-07-16 11:33:54', '2025-07-16 11:33:54'),
(40, 'G2R2016019	', 1, 'add', 'N/A', '2025-07-16 11:34:53', '2025-07-16 11:34:53'),
(41, 'G2R2016019	', 4, 'add', 'N/A', '2025-07-16 11:34:53', '2025-07-16 11:34:53'),
(42, 'G2R2016018', 1, 'add', 'N/A', '2025-07-16 11:35:30', '2025-07-16 11:35:30'),
(43, 'G2R2017021', 1, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(44, 'G2R2017021', 8, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(45, 'G2R2017021', 9, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(46, 'G2R2017021', 13, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(47, 'G2R2017021', 15, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(48, 'G2R2017021', 19, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(49, 'G2R2017021', 20, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(50, 'G2R2017021', 21, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(51, 'G2R2017021', 24, 'add', 'N/A', '2025-07-16 11:50:40', '2025-07-16 11:50:40'),
(52, 'G2R2017022	', 1, 'add', 'N/A', '2025-07-16 12:53:49', '2025-07-16 12:53:49'),
(53, 'G2R2018028', 1, 'add', 'N/A', '2025-07-16 12:54:35', '2025-07-16 12:54:35'),
(54, 'G2R2018028', 9, 'add', 'N/A', '2025-07-16 12:54:35', '2025-07-16 12:54:35'),
(55, 'G2R2018028', 15, 'add', 'N/A', '2025-07-16 12:54:35', '2025-07-16 12:54:35'),
(56, 'G2R2018028', 16, 'add', 'N/A', '2025-07-16 12:54:35', '2025-07-16 12:54:35'),
(57, 'G2R2017023', 1, 'add', 'N/A', '2025-07-16 12:56:27', '2025-07-16 12:56:27'),
(58, 'G2R2017023', 5, 'add', 'N/A', '2025-07-16 12:56:27', '2025-07-16 12:56:27'),
(59, 'G2R2017023', 19, 'add', 'N/A', '2025-07-16 12:56:27', '2025-07-16 12:56:27'),
(60, 'G2R2017023', 27, 'add', 'N/A', '2025-07-16 12:56:27', '2025-07-16 12:56:27'),
(61, 'G2R2017023', 28, 'add', 'N/A', '2025-07-16 12:56:27', '2025-07-16 12:56:27'),
(62, 'G2R2019033', 1, 'add', 'N/A', '2025-07-17 11:19:09', '2025-07-17 11:19:09'),
(63, 'G2R2019035', 1, 'add', 'N/A', '2025-07-17 11:20:04', '2025-07-17 11:20:04'),
(64, 'G2R2019035', 3, 'add', 'N/A', '2025-07-17 11:20:04', '2025-07-17 11:20:04'),
(65, 'G2R2019035', 19, 'add', 'N/A', '2025-07-17 11:20:04', '2025-07-17 11:20:04'),
(66, 'G2R2019035', 21, 'add', 'N/A', '2025-07-17 11:20:04', '2025-07-17 11:20:04'),
(67, 'G2R2020042	', 1, 'add', 'N/A', '2025-07-17 11:21:56', '2025-07-17 11:21:56'),
(68, 'G2R2020042	', 2, 'add', 'N/A', '2025-07-17 11:21:56', '2025-07-17 11:21:56'),
(69, 'G2R2020042	', 14, 'add', 'N/A', '2025-07-17 11:21:56', '2025-07-17 11:21:56'),
(70, 'G2R2020042	', 19, 'add', 'N/A', '2025-07-17 11:21:56', '2025-07-17 11:21:56'),
(71, 'G2R2020042	', 21, 'add', 'N/A', '2025-07-17 11:21:56', '2025-07-17 11:21:56'),
(72, 'G2R2020048	', 1, 'add', 'N/A', '2025-07-17 11:22:47', '2025-07-17 11:22:47'),
(73, 'G2R2020048	', 11, 'add', 'N/A', '2025-07-17 11:22:47', '2025-07-17 11:22:47'),
(74, 'G2R2020048	', 20, 'add', 'N/A', '2025-07-17 11:22:47', '2025-07-17 11:22:47'),
(75, 'G2R2020048	', 21, 'add', 'N/A', '2025-07-17 11:22:47', '2025-07-17 11:22:47'),
(76, 'G2R2020050	', 1, 'add', 'N/A', '2025-07-17 11:25:04', '2025-07-17 11:25:04'),
(77, 'G2R2020050	', 4, 'add', 'N/A', '2025-07-17 11:25:04', '2025-07-17 11:25:04'),
(78, 'G2R2020057', 1, 'add', 'N/A', '2025-07-17 12:43:07', '2025-07-17 12:43:07'),
(79, 'G2R2020058	', 1, 'add', 'N/A', '2025-07-17 12:43:21', '2025-07-17 12:43:21'),
(80, 'G2R2021061', 1, 'add', 'N/A', '2025-07-17 15:58:57', '2025-07-17 15:58:57'),
(81, 'G2R2021061', 4, 'add', 'N/A', '2025-07-17 15:58:57', '2025-07-17 15:58:57'),
(82, 'G2R2021061', 8, 'add', 'N/A', '2025-07-17 15:58:57', '2025-07-17 15:58:57'),
(83, 'G2R2021061', 13, 'add', 'N/A', '2025-07-17 15:58:57', '2025-07-17 15:58:57'),
(84, 'G2R2021061', 15, 'add', 'N/A', '2025-07-17 15:58:57', '2025-07-17 15:58:57'),
(85, 'G2R2021061', 20, 'add', 'N/A', '2025-07-17 15:58:57', '2025-07-17 15:58:57'),
(86, 'G2R2021061', 21, 'add', 'N/A', '2025-07-17 15:58:57', '2025-07-17 15:58:57'),
(87, 'G2R2021061', 23, 'add', 'N/A', '2025-07-17 15:58:57', '2025-07-17 15:58:57'),
(88, 'G2R2021065	', 1, 'add', 'N/A', '2025-07-17 17:42:21', '2025-07-17 17:42:21'),
(89, 'G2R2021065	', 4, 'add', 'N/A', '2025-07-17 17:42:21', '2025-07-17 17:42:21'),
(90, 'G2R2021065	', 15, 'add', 'N/A', '2025-07-17 17:42:21', '2025-07-17 17:42:21'),
(91, 'G2R2021082', 1, 'add', 'N/A', '2025-07-17 17:43:14', '2025-07-17 17:43:14'),
(92, 'G2R2021082', 9, 'add', 'N/A', '2025-07-17 17:43:14', '2025-07-17 17:43:14'),
(93, 'G2R2021082', 15, 'add', 'N/A', '2025-07-17 17:43:14', '2025-07-17 17:43:14'),
(94, 'G2R2021083	', 1, 'add', 'N/A', '2025-07-17 17:44:24', '2025-07-17 17:44:24'),
(95, 'G2R2021083	', 3, 'add', 'N/A', '2025-07-17 17:44:24', '2025-07-17 17:44:24'),
(96, 'G2R2021083	', 11, 'add', 'N/A', '2025-07-17 17:44:24', '2025-07-17 17:44:24'),
(97, 'G2R2021083	', 21, 'add', 'N/A', '2025-07-17 17:44:24', '2025-07-17 17:44:24'),
(98, 'G2R2021083	', 24, 'add', 'N/A', '2025-07-17 17:44:24', '2025-07-17 17:44:24'),
(99, 'G2R2021083	', 25, 'add', 'N/A', '2025-07-17 17:44:24', '2025-07-17 17:44:24'),
(100, 'G2R2021086', 1, 'add', 'N/A', '2025-07-17 17:58:48', '2025-07-17 17:58:48'),
(101, 'G2R2021088', 1, 'add', 'N/A', '2025-07-17 17:58:58', '2025-07-17 17:58:58'),
(102, 'G2R2021097	', 1, 'add', 'N/A', '2025-07-17 17:59:14', '2025-07-17 17:59:14'),
(103, 'G2R2021099', 1, 'add', 'N/A', '2025-07-17 17:59:28', '2025-07-17 17:59:28'),
(104, 'G2R2021112', 1, 'add', 'N/A', '2025-07-17 18:00:23', '2025-07-17 18:00:23'),
(105, 'G2R2021112', 10, 'add', 'N/A', '2025-07-17 18:00:23', '2025-07-17 18:00:23'),
(106, 'G2R2021112', 19, 'add', 'N/A', '2025-07-17 18:00:23', '2025-07-17 18:00:23'),
(107, 'G2R2021112', 21, 'add', 'N/A', '2025-07-17 18:00:23', '2025-07-17 18:00:23'),
(108, 'G2R2021112', 24, 'add', 'N/A', '2025-07-17 18:00:23', '2025-07-17 18:00:23'),
(109, 'G2R2022117', 1, 'add', 'N/A', '2025-07-17 18:00:46', '2025-07-17 18:00:46'),
(110, 'G2R2022131	', 1, 'add', 'N/A', '2025-07-17 18:01:07', '2025-07-17 18:01:07'),
(111, 'G2R2022131	', 7, 'add', 'N/A', '2025-07-17 18:01:07', '2025-07-17 18:01:07'),
(112, 'G2R2022140	', 1, 'add', 'N/A', '2025-07-18 11:41:43', '2025-07-18 11:41:43'),
(113, 'G2R2022140	', 4, 'add', 'N/A', '2025-07-18 11:41:43', '2025-07-18 11:41:43'),
(114, 'G2R2022140	', 6, 'add', 'N/A', '2025-07-18 11:41:43', '2025-07-18 11:41:43'),
(115, 'G2R2022140	', 20, 'add', 'N/A', '2025-07-18 11:41:43', '2025-07-18 11:41:43'),
(116, 'G2R2022154', 1, 'add', 'N/A', '2025-07-18 11:43:02', '2025-07-18 11:43:02'),
(117, 'G2R2022155	', 1, 'add', 'N/A', '2025-07-18 11:43:52', '2025-07-18 11:43:52'),
(118, 'G2R2022155	', 9, 'add', 'N/A', '2025-07-18 11:43:52', '2025-07-18 11:43:52'),
(119, 'G2R2022155	', 15, 'add', 'N/A', '2025-07-18 11:43:52', '2025-07-18 11:43:52'),
(120, 'G2R2022157	', 1, 'add', 'N/A', '2025-07-18 11:44:11', '2025-07-18 11:44:11'),
(121, 'G2R2023165	', 1, 'add', 'N/A', '2025-07-18 11:44:38', '2025-07-18 11:44:38'),
(122, 'G2R2023165	', 9, 'add', 'N/A', '2025-07-18 11:44:38', '2025-07-18 11:44:38'),
(123, 'G2R2023165	', 15, 'add', 'N/A', '2025-07-18 11:44:38', '2025-07-18 11:44:38'),
(124, 'G2R2023166', 1, 'add', 'N/A', '2025-07-18 11:45:09', '2025-07-18 11:45:09'),
(125, 'G2R2023166', 7, 'add', 'N/A', '2025-07-18 11:45:09', '2025-07-18 11:45:09'),
(126, 'G2R2023180	', 1, 'add', 'N/A', '2025-07-18 11:49:02', '2025-07-18 11:49:02'),
(127, 'G2R2023180	', 5, 'add', 'N/A', '2025-07-18 11:49:02', '2025-07-18 11:49:02'),
(128, 'G2R2020046', 1, 'add', 'N/A', '2025-07-18 12:10:24', '2025-07-18 12:10:24'),
(129, 'G2R2020046', 6, 'add', 'N/A', '2025-07-18 12:10:24', '2025-07-18 12:10:24'),
(130, 'G2R2024185	', 1, 'add', 'N/A', '2025-07-18 12:12:42', '2025-07-18 12:12:42'),
(131, 'G2R2024185	', 10, 'add', 'N/A', '2025-07-18 12:12:42', '2025-07-18 12:12:42'),
(132, 'G2R2024189	', 1, 'add', 'N/A', '2025-07-18 12:13:55', '2025-07-18 12:13:55'),
(133, 'G2R2024189	', 4, 'add', 'N/A', '2025-07-18 12:13:55', '2025-07-18 12:13:55'),
(134, 'G2R2024189	', 9, 'add', 'N/A', '2025-07-18 12:13:55', '2025-07-18 12:13:55'),
(135, 'G2R2024189	', 16, 'add', 'N/A', '2025-07-18 12:13:55', '2025-07-18 12:13:55'),
(136, 'G2R2024196	', 1, 'add', 'N/A', '2025-07-18 12:21:41', '2025-07-18 12:21:41'),
(137, 'G2R2024196	', 9, 'add', 'N/A', '2025-07-18 12:21:41', '2025-07-18 12:21:41'),
(138, 'G2R2024197', 1, 'add', 'N/A', '2025-07-18 12:22:27', '2025-07-18 12:22:27'),
(139, 'G2R2024197', 3, 'add', 'N/A', '2025-07-18 12:22:27', '2025-07-18 12:22:27'),
(140, 'G2R2024198', 1, 'add', 'N/A', '2025-07-18 12:35:52', '2025-07-18 12:35:52'),
(141, 'G2R2024198', 3, 'add', 'N/A', '2025-07-18 12:35:52', '2025-07-18 12:35:52'),
(142, 'G2R2024199	', 1, 'add', 'N/A', '2025-07-18 15:31:48', '2025-07-18 15:31:48'),
(143, 'G2R2024199	', 10, 'add', 'N/A', '2025-07-18 15:31:48', '2025-07-18 15:31:48'),
(144, 'G2R2024200', 1, 'add', 'N/A', '2025-07-18 15:32:24', '2025-07-18 15:32:24'),
(145, 'G2R2024200', 7, 'add', 'N/A', '2025-07-18 15:32:24', '2025-07-18 15:32:24'),
(146, 'G2R2024202', 1, 'add', 'N/A', '2025-07-18 15:32:46', '2025-07-18 15:32:46'),
(147, 'G2R2024202', 7, 'add', 'N/A', '2025-07-18 15:32:46', '2025-07-18 15:32:46'),
(148, 'G2R2025206	', 1, 'add', 'N/A', '2025-07-18 15:33:42', '2025-07-18 15:33:42'),
(149, 'G2R2025206	', 6, 'add', 'N/A', '2025-07-18 15:33:42', '2025-07-18 15:33:42'),
(150, 'G2R2025206	', 8, 'add', 'N/A', '2025-07-18 15:33:42', '2025-07-18 15:33:42'),
(151, 'G2R2025206	', 15, 'add', 'N/A', '2025-07-18 15:33:42', '2025-07-18 15:33:42'),
(152, 'G2R2025206	', 23, 'add', 'N/A', '2025-07-18 15:33:42', '2025-07-18 15:33:42'),
(153, 'G2R2025207', 1, 'add', 'N/A', '2025-07-18 15:34:40', '2025-07-18 15:34:40'),
(154, 'G2R2025207', 7, 'add', 'N/A', '2025-07-18 15:34:40', '2025-07-18 15:34:40'),
(155, 'G2R2025208', 1, 'add', 'N/A', '2025-07-18 15:35:01', '2025-07-18 15:35:01'),
(156, 'G2R2025208', 9, 'add', 'N/A', '2025-07-18 15:35:01', '2025-07-18 15:35:01'),
(157, 'G2R2025209', 1, 'add', 'N/A', '2025-07-18 15:38:24', '2025-07-18 15:38:24'),
(158, 'G2R2025209', 3, 'add', 'N/A', '2025-07-18 15:38:24', '2025-07-18 15:38:24'),
(159, 'G2R2025210', 1, 'add', 'N/A', '2025-07-18 15:39:13', '2025-07-18 15:39:13'),
(160, 'G2R2025210', 4, 'add', 'N/A', '2025-07-18 15:39:13', '2025-07-18 15:39:13'),
(161, 'G2R2025211', 1, 'add', 'N/A', '2025-07-18 15:40:27', '2025-07-18 15:40:27'),
(162, 'G2R2025211', 5, 'add', 'N/A', '2025-07-18 15:40:27', '2025-07-18 15:40:27'),
(163, 'G2R2025211', 14, 'add', 'N/A', '2025-07-18 15:40:27', '2025-07-18 15:40:27'),
(164, 'G2R2025212', 1, 'add', 'N/A', '2025-07-18 15:40:42', '2025-07-18 15:40:42'),
(165, 'G2R2025212', 7, 'add', 'N/A', '2025-07-18 15:40:42', '2025-07-18 15:40:42'),
(166, 'G2R2025213', 1, 'add', 'N/A', '2025-07-18 15:41:21', '2025-07-18 15:41:21'),
(167, 'G2R2025213', 8, 'add', 'N/A', '2025-07-18 15:41:21', '2025-07-18 15:41:21'),
(168, 'G2R2025216', 1, 'add', 'N/A', '2025-07-18 15:44:46', '2025-07-18 15:44:46'),
(169, 'G2R2025216', 3, 'add', 'N/A', '2025-07-18 15:44:46', '2025-07-18 15:44:46'),
(170, 'G2R2025217', 1, 'add', 'N/A', '2025-07-18 15:45:00', '2025-07-18 15:45:00'),
(171, 'G2R2025217', 10, 'add', 'N/A', '2025-07-18 15:45:00', '2025-07-18 15:45:00'),
(172, 'G2R2024197', 3, 'remove', 'N/A', '2025-07-24 11:56:47', '2025-07-24 11:56:47'),
(173, 'G2R2024197', 3, 'add', 'Nariesha Alizan', '2025-07-24 17:35:39', '2025-07-24 17:35:39'),
(174, 'G2R2024197', 3, 'add', 'Nariesha Alizan', '2025-07-24 17:36:42', '2025-07-24 17:36:42'),
(175, 'G2R2025209', 1, 'remove', 'Nariesha Alizan', '2025-07-24 17:45:44', '2025-07-24 17:45:44'),
(176, 'G2R2025209', 3, 'remove', 'Nariesha Alizan', '2025-07-24 17:45:44', '2025-07-24 17:45:44'),
(177, 'G2R2021088', 1, 'remove', 'Nariesha Alizan', '2025-07-25 10:25:55', '2025-07-25 10:25:55'),
(178, 'G2R2020057', 1, 'remove', 'Nariesha Alizan', '2025-07-25 10:43:55', '2025-07-25 10:43:55'),
(179, 'G2R2018028', 1, 'remove', 'Nariesha Alizan', '2025-07-25 11:45:48', '2025-07-25 11:45:48'),
(180, 'G2R2018028', 9, 'remove', 'Nariesha Alizan', '2025-07-25 11:45:48', '2025-07-25 11:45:48'),
(181, 'G2R2018028', 15, 'remove', 'Nariesha Alizan', '2025-07-25 11:45:48', '2025-07-25 11:45:48'),
(182, 'G2R2018028', 16, 'remove', 'Nariesha Alizan', '2025-07-25 11:45:48', '2025-07-25 11:45:48'),
(183, 'G2R2024197', 3, 'remove', 'Nariesha Alizan', '2025-07-28 10:35:28', '2025-07-28 10:35:28'),
(184, 'G2R2024197', 3, 'add', 'Nariesha Alizan', '2025-07-28 10:35:42', '2025-07-28 10:35:42'),
(185, 'G2R2024197', 6, 'add', 'Nariesha Alizan', '2025-07-28 16:06:48', '2025-07-28 16:06:48'),
(186, 'G2R2024197', 6, 'remove', 'Nariesha Alizan', '2025-07-28 16:07:25', '2025-07-28 16:07:25'),
(187, 'G2R2025221', 1, 'add', 'Nariesha Alizan', '2025-08-13 12:36:55', '2025-08-13 12:36:55'),
(188, 'G2R2025221', 8, 'add', 'Nariesha Alizan', '2025-08-13 12:36:55', '2025-08-13 12:36:55'),
(189, 'G2R2025224', 10, 'add', 'Nariesha Alizan', '2025-09-12 17:41:24', '2025-09-12 17:41:24'),
(190, 'G2R2025224', 1, 'add', 'Nariesha Alizan', '2025-09-12 17:41:24', '2025-09-12 17:41:24'),
(191, 'G2R2020046', 1, 'remove', 'Nariesha Alizan', '2025-09-13 23:23:43', '2025-09-13 23:23:43'),
(192, 'G2R2020046', 6, 'remove', 'Nariesha Alizan', '2025-09-13 23:23:43', '2025-09-13 23:23:43'),
(193, 'G2R2023165	', 1, 'remove', 'Nariesha Alizan', '2025-09-13 23:24:07', '2025-09-13 23:24:07'),
(194, 'G2R2023165	', 9, 'remove', 'Nariesha Alizan', '2025-09-13 23:24:07', '2025-09-13 23:24:07'),
(195, 'G2R2023165	', 15, 'remove', 'Nariesha Alizan', '2025-09-13 23:24:07', '2025-09-13 23:24:07'),
(196, 'G2R2023166', 1, 'remove', 'Nariesha Alizan', '2025-09-13 23:26:13', '2025-09-13 23:26:13'),
(197, 'G2R2023166', 7, 'remove', 'Nariesha Alizan', '2025-09-13 23:26:13', '2025-09-13 23:26:13');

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
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `forwarders_list`
--
ALTER TABLE `forwarders_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `forwarder_creation_logs`
--
ALTER TABLE `forwarder_creation_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `forwarder_deletion_logs`
--
ALTER TABLE `forwarder_deletion_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `staff_emails`
--
ALTER TABLE `staff_emails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `staff_forwarders`
--
ALTER TABLE `staff_forwarders`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=180;

--
-- AUTO_INCREMENT for table `staff_forwarder_logs`
--
ALTER TABLE `staff_forwarder_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=198;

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
