-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 20, 2025 at 03:54 PM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u708573121_imm_sys`
--

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `file_name` varchar(100) NOT NULL,
  `license_number` varchar(50) DEFAULT NULL,
  `diplomatic_mission` varchar(100) DEFAULT NULL,
  `tracking_number` varchar(50) NOT NULL,
  `file_category` varchar(50) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `case_registration_date` date DEFAULT NULL,
  `file_open_date` date DEFAULT NULL,
  `file_status` enum('processing','completed','rejected') DEFAULT 'processing',
  `final_decision_date` date DEFAULT NULL,
  `result` enum('accepted','rejected','info_missing') DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `show_decision_date` tinyint(1) DEFAULT 1,
  `show_result` tinyint(1) DEFAULT 1,
  `show_notes` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `photo`, `file_name`, `license_number`, `diplomatic_mission`, `tracking_number`, `file_category`, `file_type`, `case_registration_date`, `file_open_date`, `file_status`, `final_decision_date`, `result`, `notes`, `show_decision_date`, `show_result`, `show_notes`, `created_at`, `updated_at`) VALUES
(1, 'clients/68f656adc5558_1760974509.png', 'zikou bikou', 'R12541', 'السفارة الكندية - بيروت', 'TN-2025-001', 'familiare', 'عائلي', '1999-12-22', NULL, 'processing', NULL, NULL, '', 1, 1, 1, '2025-10-20 15:35:09', '2025-10-20 15:35:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
