-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 20, 2025 at 04:38 PM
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
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `full_name`, `created_at`, `last_login`) VALUES
(1, 'admin', '$2y$10$FBtSu.qTz3pvO9o0eGoQWe8/mdwbUvSPLvQu4xdWq9e31g8a.MjNa', 'admin@example.com', 'المسؤول الرئيسي', '2025-10-06 10:30:48', '2025-10-20 16:24:22');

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
(2, 'clients/68f662d63fa0f_1760977622.png', 'ouslim ismail', 'R145879', 'السفارة الكندية - سوريا', 'TN-2025-001', 'familiare', 'عائلي', '2025-10-20', '2025-10-20', 'processing', NULL, NULL, '', 1, 1, 1, '2025-10-20 16:27:02', '2025-10-20 16:27:02'),
(3, 'clients/68f664b425b25_1760978100.png', 'amina rachem', 'R123456', 'السفارة الكندية - سوريا', 'TN-2025-008', 'familiare', 'عائلي', '0000-00-00', '2025-10-20', 'processing', NULL, NULL, '', 1, 1, 1, '2025-10-20 16:35:00', '2025-10-20 16:35:00');

-- --------------------------------------------------------

--
-- Stand-in structure for view `clients_full_view`
-- (See below for the actual view)
--
CREATE TABLE `clients_full_view` (
`id` int(11)
,`photo` varchar(255)
,`file_name` varchar(100)
,`license_number` varchar(50)
,`diplomatic_mission` varchar(100)
,`tracking_number` varchar(50)
,`file_category` varchar(50)
,`file_type` varchar(50)
,`case_registration_date` date
,`file_open_date` date
,`file_status` enum('processing','completed','rejected')
,`final_decision_date` date
,`result` enum('accepted','rejected','info_missing')
,`notes` text
,`show_decision_date` tinyint(1)
,`show_result` tinyint(1)
,`show_notes` tinyint(1)
,`created_at` timestamp
,`updated_at` timestamp
,`full_name` varchar(100)
,`birth_date` date
,`national_passport_number` varchar(50)
,`nationality` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `client_details`
--

CREATE TABLE `client_details` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `national_passport_number` varchar(50) DEFAULT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `residence_place` varchar(100) DEFAULT NULL,
  `marital_status` varchar(30) DEFAULT NULL,
  `family_order` int(11) DEFAULT NULL,
  `education_level` varchar(50) DEFAULT NULL,
  `study_field` varchar(100) DEFAULT NULL,
  `current_job` varchar(100) DEFAULT NULL,
  `previous_workplace` varchar(100) DEFAULT NULL,
  `health_status` varchar(50) DEFAULT NULL,
  `religion_sect` varchar(50) DEFAULT NULL,
  `file_status_type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `client_details`
--

INSERT INTO `client_details` (`id`, `client_id`, `full_name`, `birth_date`, `national_passport_number`, `nationality`, `residence_place`, `marital_status`, `family_order`, `education_level`, `study_field`, `current_job`, `previous_workplace`, `health_status`, `religion_sect`, `file_status_type`) VALUES
(6, 2, 'ouslim ismail', '1999-07-04', '121115897411212112544877', 'جزاءري', 'وهران', 'أعزب', 1, 'ابتداءي', 'الكترونيك', 'مهندس برمجيات', 'لا يوجد', 'جيدة', 'الاسلام', 'مقدم طلب رئيسي'),
(7, 3, 'amina rachem', '1999-04-07', '12111589741121224244747776888', 'جزاءري', 'الجزاءر العاصمة', 'أعزب', 5, 'لا يوجد', 'اداب', '', 'لا يوجد', 'جيدة', 'الاسلام', 'زوج/زوجة');

-- --------------------------------------------------------

--
-- Table structure for table `client_statements`
--

CREATE TABLE `client_statements` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `statement_date` date NOT NULL,
  `statement_content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `client_statements`
--

INSERT INTO `client_statements` (`id`, `client_id`, `statement_date`, `statement_content`, `created_at`) VALUES
(1, 3, '2025-10-20', 'yu6ytrtynybjbrfdggggggggggggggggggggggg', '2025-10-20 16:35:18');

-- --------------------------------------------------------

--
-- Table structure for table `client_users`
--

CREATE TABLE `client_users` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `document_name_ar` varchar(100) NOT NULL,
  `document_name_en` varchar(100) DEFAULT NULL,
  `sent_date` date DEFAULT NULL,
  `entry_date` date DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `client_id`, `document_name_ar`, `document_name_en`, `sent_date`, `entry_date`, `file_path`, `created_at`, `updated_at`) VALUES
(1, 3, 'جواز السفر', 'Pasport', '2025-10-10', '2025-10-20', 'documents/68f664f582f05_1760978165.pdf', '2025-10-20 16:36:05', '2025-10-20 16:36:05');

-- --------------------------------------------------------

--
-- Table structure for table `family_members`
--

CREATE TABLE `family_members` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `national_number` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `relationship_type` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stages`
--

CREATE TABLE `stages` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `stage_name` varchar(100) NOT NULL,
  `stage_name_en` varchar(200) DEFAULT NULL COMMENT 'اسم المرحلة بالإنجليزية',
  `stage_order` int(11) NOT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `is_current` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1 COMMENT '1 = نشطة، 0 = معطلة',
  `show_details` tinyint(1) DEFAULT 1,
  `details` text DEFAULT NULL,
  `stage_description` text DEFAULT NULL COMMENT 'وصف المرحلة للعميل',
  `responsible_authority` varchar(255) DEFAULT NULL COMMENT 'الجهة المسؤولة',
  `stage_info` varchar(255) DEFAULT NULL COMMENT 'معلومات المرحلة',
  `stage_status_text` varchar(100) DEFAULT NULL COMMENT 'حالة المرحلة (نص)',
  `internal_ref_number` varchar(100) DEFAULT NULL COMMENT 'رقم المرجع الداخلي',
  `temp_tracking_number` varchar(100) DEFAULT NULL COMMENT 'رقم التتبع المؤقت',
  `start_date` date DEFAULT NULL COMMENT 'تاريخ البدء',
  `completion_date_custom` date DEFAULT NULL COMMENT 'تاريخ الإكمال المخصص',
  `authorized_by` varchar(255) DEFAULT NULL COMMENT 'مصرح من قبل',
  `asylum_seeker_actions` text DEFAULT NULL COMMENT 'إجراءات طالب اللجوء',
  `lawyer_actions` text DEFAULT NULL COMMENT 'إجراءات المحامي',
  `completed_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stages`
--

INSERT INTO `stages` (`id`, `client_id`, `stage_name`, `stage_name_en`, `stage_order`, `is_completed`, `is_current`, `is_active`, `show_details`, `details`, `stage_description`, `responsible_authority`, `stage_info`, `stage_status_text`, `internal_ref_number`, `temp_tracking_number`, `start_date`, `completion_date_custom`, `authorized_by`, `asylum_seeker_actions`, `lawyer_actions`, `completed_date`, `created_at`) VALUES
(64, 2, 'جاري إعداد الملف', NULL, 1, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(65, 2, 'تم إعداد الملف', NULL, 2, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(66, 2, 'جاري تقديم القضية', NULL, 3, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(67, 2, 'تم تقديم القضية', NULL, 4, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(68, 2, 'جاري مراجعة القضية', NULL, 5, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(69, 2, 'تم قبول القضية', NULL, 6, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(70, 2, 'جاري تقديم الطلب إلى IRCC', NULL, 7, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(71, 2, 'تم تقديم الطلب إلى IRCC', NULL, 8, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(72, 2, 'جاري إحالة الملف إلى السفارة', NULL, 9, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(73, 2, 'تم إحالة الملف إلى السفارة', NULL, 10, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(74, 2, 'جاري الاتصال بالعميل', NULL, 11, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(75, 2, 'تم الاتصال بالعميل', NULL, 12, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(76, 2, 'في انتظار وثائق إضافية', NULL, 13, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(77, 2, 'تم استلام الوثائق', NULL, 14, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(78, 2, 'جاري ترجمة المستندات', NULL, 15, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(79, 2, 'تم ترجمة المستندات', NULL, 16, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(80, 2, 'جاري إضافة المستندات المترجمة إلى الملف', NULL, 17, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(81, 2, 'تم إضافة المستندات إلى الملف', NULL, 18, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(82, 2, 'جاري مراجعة الملف لدى CBSA', NULL, 19, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(83, 2, 'تمت المراجعة', NULL, 20, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(84, 2, 'جاري الدراسة لدى CSIS', NULL, 21, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(85, 2, 'تمت الدراسة', NULL, 22, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(86, 2, 'جاري فحص الملف لدى RCMP', NULL, 23, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(87, 2, 'تم الفحص', NULL, 24, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(88, 2, 'جاري تقييم الملف لدى IOM', NULL, 25, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(89, 2, 'تم تقييم الملف', NULL, 26, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(90, 2, 'جاري المعالجة لدى UN', NULL, 27, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(91, 2, 'تم معالجة الملف', NULL, 28, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(92, 2, 'جاري اتخاذ القرار من المقاطعة', NULL, 29, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(93, 2, 'تم اتخاذ القرار', NULL, 30, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(94, 2, 'جاري إصدار القرار النهائي', NULL, 31, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(95, 2, 'صدر القرار', NULL, 32, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(96, 2, 'جاري إرسال النتيجة إلى السفارة', NULL, 33, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(97, 2, 'تم إرسال النتيجة إلى السفارة', NULL, 34, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(98, 2, 'جاري تحديد الموعد', NULL, 35, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(99, 2, 'تم تحديد الموعد', NULL, 36, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(100, 2, 'جاري الاتصال بالعميل', NULL, 37, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(101, 2, 'تم الاتصال بالعميل', NULL, 38, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(102, 2, 'جاري حجز الفندق', NULL, 39, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(103, 2, 'تم حجز الفندق', NULL, 40, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(104, 2, 'جاري تثبيت الملف', NULL, 41, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(105, 2, 'تم تثبيت الملف', NULL, 42, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(106, 2, 'في انتظار تسجيل دخول العميل إلى الفندق', NULL, 43, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(107, 2, 'قام العميل بتسجيل الدخول', NULL, 44, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(108, 2, 'جاري تنفيذ إجراءات السفر', NULL, 45, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(109, 2, 'اكتملت الإجراءات', NULL, 46, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(110, 2, 'في انتظار نتائج التحاليل الطبية', NULL, 47, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(111, 2, 'صدرت نتائج التحاليل', NULL, 48, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(112, 2, 'جاري إصدار جواز السفر الكندي', NULL, 49, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(113, 2, 'تم تسليم الجواز للعميل', NULL, 50, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(114, 2, 'جاري تحديد موعد السفر', NULL, 51, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(115, 2, 'تم تحديد موعد السفر', NULL, 52, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(116, 2, 'في انتظار رحلة المغادرة', NULL, 53, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(117, 2, 'غادرت الرحلة', NULL, 54, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(118, 2, 'إجراءات مطار كندا', NULL, 55, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(119, 2, 'اكتملت الإجراءات', NULL, 56, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(120, 2, 'في انتظار نقل العميل إلى الفندق', NULL, 57, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(121, 2, 'وصل العميل إلى الفندق', NULL, 58, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(122, 2, 'جاري تخصيص منزل', NULL, 59, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(123, 2, 'تم تخصيص المنزل', NULL, 60, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:33:09'),
(124, 3, 'جاري إعداد الملف', 'File preparation in progress', 1, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(125, 3, 'تم إعداد الملف', 'File prepared', 2, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(126, 3, 'جاري تقديم القضية', 'Case submission in progress', 3, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(127, 3, 'تم تقديم القضية', 'Case submitted', 4, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(128, 3, 'جاري مراجعة القضية', 'Case review in progress', 5, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(129, 3, 'تم قبول القضية', 'Case accepted', 6, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(130, 3, 'جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(131, 3, 'تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(132, 3, 'جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(133, 3, 'تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(134, 3, 'جاري الاتصال بالعميل', 'Client contact in progress', 11, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(135, 3, 'تم الاتصال بالعميل', 'Client contacted', 12, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(136, 3, 'في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(137, 3, 'تم استلام الوثائق', 'Documents received', 14, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(138, 3, 'جاري ترجمة المستندات', 'Document translation in progress', 15, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(139, 3, 'تم ترجمة المستندات', 'Documents translated', 16, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(140, 3, 'جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(141, 3, 'تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(142, 3, 'جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(143, 3, 'تمت المراجعة', 'Review completed', 20, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(144, 3, 'جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(145, 3, 'تمت الدراسة', 'Study completed', 22, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(146, 3, 'جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(147, 3, 'تم الفحص', 'Examination completed', 24, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(148, 3, 'جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(149, 3, 'تم تقييم الملف', 'File assessed', 26, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(150, 3, 'جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(151, 3, 'تم معالجة الملف', 'File processed', 28, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(152, 3, 'جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(153, 3, 'تم اتخاذ القرار', 'Decision made', 30, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(154, 3, 'جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(155, 3, 'صدر القرار', 'Decision issued', 32, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(156, 3, 'جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(157, 3, 'تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(158, 3, 'جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(159, 3, 'تم تحديد الموعد', 'Appointment scheduled', 36, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(160, 3, 'جاري الاتصال بالعميل', 'Client contact in progress', 37, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(161, 3, 'تم الاتصال بالعميل', 'Client contacted', 38, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(162, 3, 'جاري حجز الفندق', 'Hotel booking in progress', 39, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(163, 3, 'تم حجز الفندق', 'Hotel booked', 40, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(164, 3, 'جاري تثبيت الملف', 'File confirmation in progress', 41, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(165, 3, 'تم تثبيت الملف', 'File confirmed', 42, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(166, 3, 'في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(167, 3, 'قام العميل بتسجيل الدخول', 'Client checked in', 44, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(168, 3, 'جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(169, 3, 'اكتملت الإجراءات', 'Procedures completed', 46, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(170, 3, 'في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(171, 3, 'صدرت نتائج التحاليل', 'Medical test results issued', 48, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(172, 3, 'جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(173, 3, 'تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(174, 3, 'جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(175, 3, 'تم تحديد موعد السفر', 'Travel date scheduled', 52, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(176, 3, 'في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(177, 3, 'غادرت الرحلة', 'Flight departed', 54, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(178, 3, 'إجراءات مطار كندا', 'Canada airport procedures', 55, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(179, 3, 'اكتملت الإجراءات', 'Procedures completed', 56, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(180, 3, 'في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(181, 3, 'وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(182, 3, 'جاري تخصيص منزل', 'House allocation in progress', 59, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00'),
(183, 3, 'تم تخصيص المنزل', 'House allocated', 60, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-20 16:35:00');

-- --------------------------------------------------------

--
-- Table structure for table `stage_templates`
--

CREATE TABLE `stage_templates` (
  `id` int(11) NOT NULL,
  `stage_name` varchar(100) NOT NULL,
  `stage_name_en` varchar(200) DEFAULT NULL COMMENT 'اسم المرحلة بالإنجليزية',
  `stage_order` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stage_templates`
--

INSERT INTO `stage_templates` (`id`, `stage_name`, `stage_name_en`, `stage_order`, `is_active`, `created_at`) VALUES
(1, 'جاري إعداد الملف', 'File preparation in progress', 1, 1, '2025-10-07 17:15:10'),
(2, 'تم إعداد الملف', 'File prepared', 2, 1, '2025-10-07 17:15:10'),
(3, 'جاري تقديم القضية', 'Case submission in progress', 3, 1, '2025-10-07 17:15:10'),
(4, 'تم تقديم القضية', 'Case submitted', 4, 1, '2025-10-07 17:15:10'),
(5, 'جاري مراجعة القضية', 'Case review in progress', 5, 1, '2025-10-07 17:15:10'),
(6, 'تم قبول القضية', 'Case accepted', 6, 1, '2025-10-07 17:15:10'),
(7, 'جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 1, '2025-10-07 17:15:10'),
(8, 'تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 1, '2025-10-07 17:15:10'),
(9, 'جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 1, '2025-10-07 17:15:10'),
(10, 'تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 1, '2025-10-07 17:15:10'),
(11, 'جاري الاتصال بالعميل', 'Client contact in progress', 11, 1, '2025-10-07 17:15:10'),
(12, 'تم الاتصال بالعميل', 'Client contacted', 12, 1, '2025-10-07 17:15:10'),
(13, 'في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 1, '2025-10-07 17:15:10'),
(14, 'تم استلام الوثائق', 'Documents received', 14, 1, '2025-10-07 17:15:10'),
(15, 'جاري ترجمة المستندات', 'Document translation in progress', 15, 1, '2025-10-07 17:15:10'),
(16, 'تم ترجمة المستندات', 'Documents translated', 16, 1, '2025-10-07 17:15:10'),
(17, 'جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 1, '2025-10-07 17:15:10'),
(18, 'تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 1, '2025-10-07 17:15:10'),
(19, 'جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 1, '2025-10-07 17:15:10'),
(20, 'تمت المراجعة', 'Review completed', 20, 1, '2025-10-07 17:15:10'),
(21, 'جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 1, '2025-10-07 17:15:10'),
(22, 'تمت الدراسة', 'Study completed', 22, 1, '2025-10-07 17:15:10'),
(23, 'جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 1, '2025-10-07 17:15:10'),
(24, 'تم الفحص', 'Examination completed', 24, 1, '2025-10-07 17:15:10'),
(25, 'جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 1, '2025-10-07 17:15:10'),
(26, 'تم تقييم الملف', 'File assessed', 26, 1, '2025-10-07 17:15:10'),
(27, 'جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 1, '2025-10-07 17:15:10'),
(28, 'تم معالجة الملف', 'File processed', 28, 1, '2025-10-07 17:15:10'),
(29, 'جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 1, '2025-10-07 17:15:10'),
(30, 'تم اتخاذ القرار', 'Decision made', 30, 1, '2025-10-07 17:15:10'),
(31, 'جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 1, '2025-10-07 17:15:10'),
(32, 'صدر القرار', 'Decision issued', 32, 1, '2025-10-07 17:15:10'),
(33, 'جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 1, '2025-10-07 17:15:10'),
(34, 'تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 1, '2025-10-07 17:15:10'),
(35, 'جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 1, '2025-10-07 17:15:10'),
(36, 'تم تحديد الموعد', 'Appointment scheduled', 36, 1, '2025-10-07 17:15:10'),
(37, 'جاري الاتصال بالعميل', 'Client contact in progress', 37, 1, '2025-10-07 17:15:10'),
(38, 'تم الاتصال بالعميل', 'Client contacted', 38, 1, '2025-10-07 17:15:10'),
(39, 'جاري حجز الفندق', 'Hotel booking in progress', 39, 1, '2025-10-07 17:15:10'),
(40, 'تم حجز الفندق', 'Hotel booked', 40, 1, '2025-10-07 17:15:10'),
(41, 'جاري تثبيت الملف', 'File confirmation in progress', 41, 1, '2025-10-07 17:15:10'),
(42, 'تم تثبيت الملف', 'File confirmed', 42, 1, '2025-10-07 17:15:10'),
(43, 'في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 1, '2025-10-07 17:15:10'),
(44, 'قام العميل بتسجيل الدخول', 'Client checked in', 44, 0, '2025-10-07 17:15:10'),
(45, 'جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0, '2025-10-07 17:15:10'),
(46, 'اكتملت الإجراءات', 'Procedures completed', 46, 0, '2025-10-07 17:15:10'),
(47, 'في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0, '2025-10-07 17:15:10'),
(48, 'صدرت نتائج التحاليل', 'Medical test results issued', 48, 0, '2025-10-07 17:15:10'),
(49, 'جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0, '2025-10-07 17:15:10'),
(50, 'تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0, '2025-10-07 17:15:10'),
(51, 'جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0, '2025-10-07 17:15:10'),
(52, 'تم تحديد موعد السفر', 'Travel date scheduled', 52, 0, '2025-10-07 17:15:10'),
(53, 'في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0, '2025-10-07 17:15:10'),
(54, 'غادرت الرحلة', 'Flight departed', 54, 0, '2025-10-07 17:15:10'),
(55, 'إجراءات مطار كندا', 'Canada airport procedures', 55, 0, '2025-10-07 17:15:10'),
(56, 'اكتملت الإجراءات', 'Procedures completed', 56, 0, '2025-10-07 17:15:10'),
(57, 'في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0, '2025-10-07 17:15:10'),
(58, 'وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0, '2025-10-07 17:15:10'),
(59, 'جاري تخصيص منزل', 'House allocation in progress', 59, 0, '2025-10-07 17:15:10'),
(60, 'تم تخصيص المنزل', 'House allocated', 60, 0, '2025-10-07 17:15:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tracking_number` (`tracking_number`),
  ADD KEY `idx_tracking` (`tracking_number`),
  ADD KEY `idx_status` (`file_status`);

--
-- Indexes for table `client_details`
--
ALTER TABLE `client_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`);

--
-- Indexes for table `client_statements`
--
ALTER TABLE `client_statements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`);

--
-- Indexes for table `client_users`
--
ALTER TABLE `client_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`);

--
-- Indexes for table `family_members`
--
ALTER TABLE `family_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`);

--
-- Indexes for table `stages`
--
ALTER TABLE `stages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`),
  ADD KEY `idx_order` (`stage_order`),
  ADD KEY `idx_client_active` (`client_id`,`is_active`),
  ADD KEY `idx_client_current` (`client_id`,`is_current`);

--
-- Indexes for table `stage_templates`
--
ALTER TABLE `stage_templates`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `client_details`
--
ALTER TABLE `client_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `client_statements`
--
ALTER TABLE `client_statements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `client_users`
--
ALTER TABLE `client_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `family_members`
--
ALTER TABLE `family_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stages`
--
ALTER TABLE `stages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `stage_templates`
--
ALTER TABLE `stage_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

-- --------------------------------------------------------

--
-- Structure for view `clients_full_view`
--
DROP TABLE IF EXISTS `clients_full_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`u708573121_lawyer_db`@`127.0.0.1` SQL SECURITY DEFINER VIEW `clients_full_view`  AS SELECT `c`.`id` AS `id`, `c`.`photo` AS `photo`, `c`.`file_name` AS `file_name`, `c`.`license_number` AS `license_number`, `c`.`diplomatic_mission` AS `diplomatic_mission`, `c`.`tracking_number` AS `tracking_number`, `c`.`file_category` AS `file_category`, `c`.`file_type` AS `file_type`, `c`.`case_registration_date` AS `case_registration_date`, `c`.`file_open_date` AS `file_open_date`, `c`.`file_status` AS `file_status`, `c`.`final_decision_date` AS `final_decision_date`, `c`.`result` AS `result`, `c`.`notes` AS `notes`, `c`.`show_decision_date` AS `show_decision_date`, `c`.`show_result` AS `show_result`, `c`.`show_notes` AS `show_notes`, `c`.`created_at` AS `created_at`, `c`.`updated_at` AS `updated_at`, `cd`.`full_name` AS `full_name`, `cd`.`birth_date` AS `birth_date`, `cd`.`national_passport_number` AS `national_passport_number`, `cd`.`nationality` AS `nationality` FROM (`clients` `c` join `client_details` `cd` on(`c`.`id` = `cd`.`client_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `client_details`
--
ALTER TABLE `client_details`
  ADD CONSTRAINT `client_details_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `client_statements`
--
ALTER TABLE `client_statements`
  ADD CONSTRAINT `client_statements_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `client_users`
--
ALTER TABLE `client_users`
  ADD CONSTRAINT `client_users_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `family_members`
--
ALTER TABLE `family_members`
  ADD CONSTRAINT `family_members_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stages`
--
ALTER TABLE `stages`
  ADD CONSTRAINT `stages_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
