-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2025 at 05:53 PM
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
-- Database: `immigration_system`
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
(1, 'admin', '$2y$10$FBtSu.qTz3pvO9o0eGoQWe8/mdwbUvSPLvQu4xdWq9e31g8a.MjNa', 'admin@example.com', 'المسؤول الرئيسي', '2025-10-06 10:30:48', '2025-10-20 14:35:36');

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
(1, 'clients/68e3aab08ec6b_1759750832.png', 'احمدج احمد', 'R123456', 'السفارة الكندية - بيروت', 'TN-2025-001', 'عائلي', 'عائلي', '2025-01-01', '2025-12-01', 'processing', NULL, NULL, '', 1, 1, 1, '2025-10-06 11:40:32', '2025-10-20 06:04:47'),
(2, 'clients/68e3f44bb997b_1759769675.png', 'اسامة مرادي', 'R123456', 'السفارة الكندية - سوريا', 'TN-2025-002', 'فردي', 'فردي', '2025-12-11', '2025-11-12', 'processing', NULL, NULL, '', 1, 1, 1, '2025-10-06 16:54:35', '2025-10-20 07:16:52'),
(7, 'clients/68f1f95f3dfca_1760688479.jpg', 'ouslim ismail', 'R123456', 'السفارة الكندية - بيروت', 'TN-2025-007', 'ffff', 'عائلي', '2025-12-12', '2025-12-10', 'processing', '2025-01-05', 'rejected', '', 0, 0, 0, '2025-10-17 08:07:59', '2025-10-19 07:08:39'),
(8, 'clients/68f2148f82be8_1760695439.png', 'amina rachem', 'R145879', 'السفارة الكندية - سوريا', 'TN-2025-008', 'فردي', 'عائلي', '2024-12-04', '2025-12-07', 'completed', NULL, 'rejected', '', 0, 0, 0, '2025-10-17 10:03:59', '2025-10-18 16:23:34'),
(11, NULL, 'zikou bikou', 'R123456', 'السفارة الكندية - بيروت', 'TN-2025-010', 'familiare', 'فردي', NULL, NULL, 'processing', NULL, NULL, '', 1, 1, 1, '2025-10-19 07:20:35', '2025-10-19 07:22:43'),
(12, 'clients/68f4934b26a0e_1760858955.png', 'mohamed ahmed', 'R12541', 'السفارة الكندية - بيروت', 'TN-2025-011', 'familiare', 'عائلي', NULL, NULL, 'processing', '2025-10-19', 'rejected', 'rrrrrrrrrrrrrrrrrrrrrrrrrrr', 0, 0, 0, '2025-10-19 07:29:15', '2025-10-20 05:04:23');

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
(1, 1, 'أحمد محمد أحمد الصالح', '1995-04-02', '123456789', 'جزاءري', 'الجزاءر العاصمة', 'متزوج', 1, 'بكالوريوس', 'هندسة معلوماتية', 'مهندس برمجيات', 'لا يوجد', 'جيدة', 'الاسلام', 'مقدم طلب رئيسي'),
(2, 2, 'اسامة مرادي', '2001-12-01', '12111589741010', 'دكر', 'وهران', 'أعزب', 4, 'ماستر 2', 'الكترونيك', 'في شركة محلية', 'لا يوجد', 'جيدة', 'الاسلام', 'مقدم طلب رئيسي'),
(6, 7, 'ouslim ismail', '1995-07-04', '1211158974112122424', 'جزاءري', 'وهران', 'متزوج', 1, 'ماستر 2', 'الكترونيك', 'مهندس برمجيات', 'لا يوجد', 'جيدة', 'الاسلام', 'زوج/زوجة'),
(7, 8, 'amina rachem', '1999-04-07', '1211158974112122424121212', 'جزاءري', 'الجزاءر العاصمة', 'متزوج', 4, 'بكالوريوس', 'لا يوجد', 'موظفة', 'لا يوجد', 'جيدة', 'الاسلام', 'زوج/زوجة'),
(10, 11, 'zikou bikou', '1999-04-07', '121115897411212242488888888', 'جزاءري', 'وهران', 'أعزب', 1, 'بكالوريوس', 'لا يوجد', 'موظفة', 'لا يوجد', 'جيدة', 'الاسلام', 'مقدم طلب رئيسي'),
(11, 12, 'mohamed ahmed', '1996-04-05', '12554568741190464654', 'جزاءري', 'الجزاءر العاصمة', 'متزوج', 2, 'لا يوجد', 'لا يوجد', 'موظف', 'لا يوجد', 'جيدة', 'الاسلام', 'مقدم طلب رئيسي');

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
(1, 1, '2025-10-07', 'u98ypijtvb dv  tg', '2025-10-07 08:55:27'),
(3, 8, '2025-10-17', 'ffffffffffffffffgg\r\ng\r\ng\r\n\r\ng\r\ng', '2025-10-17 10:05:35'),
(5, 12, '2025-05-10', '&amp;amp;amp;quot;Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit...&amp;amp;amp;quot;\r\n&amp;amp;amp;quot;There is no one who loves pain itself, who seeks after it and wants to have it, simply because it is pain...&amp;amp;amp;quot;\r\nWhat is Lorem Ipsum?\r\nLorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&amp;amp;amp;#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.\r\n\r\nWhy do we use it?\r\nIt is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using &amp;amp;amp;#039;Content here, content here&amp;amp;amp;#039;, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for &amp;amp;amp;#039;lorem ipsum&amp;amp;amp;#039; will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).\r\n\r\n\r\nWhere does it come from?\r\nContrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of &amp;amp;amp;quot;de Finibus Bonorum et Malorum&amp;amp;amp;quot; (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of', '2025-10-19 07:32:38'),
(6, 2, '2025-10-05', '&amp;quot;Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit...&amp;quot;\r\n&amp;quot;There is no one who loves pain itself, who seeks after it and wants to have it, simply because it is pain...&amp;quot;\r\nWhat is Lorem Ipsum?\r\nLorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&amp;#039;s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.\r\n\r\nWhy do we use it?\r\nIt is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using &amp;#039;Content here, content here&amp;#039;, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for &amp;#039;lorem ipsum&amp;#039; will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).\r\n\r\n\r\nWhere does it come from?\r\nContrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of &amp;quot;de Finibus Bonorum et Malorum&amp;quot; (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popul66666666666ar during the Renaissance. The first line of Lorem Ipsum, &amp;quot;Lorem ipsum dolor sit amet..&amp;quot;, comes from a line in section 1.10.32.\r\n\r\nThe standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from &amp;quot;de Finibus Bonorum et Malorum&amp;quot; by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.\r\n\r\nWhere can I get some?\r\nThere are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&amp;#039;t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn&amp;#039;t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.', '2025-10-20 07:20:26');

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
(1, 1, 'جواز السفر', 'Pasport', '2025-12-05', '2025-10-06', 'documents/68e3f27a0a0b8_1759769210.pdf', '2025-10-06 16:46:50', '2025-10-06 16:46:50'),
(2, 1, 'تننتلانتا', 'test', '2025-10-02', '2025-10-07', 'documents/68e4d682a1de9_1759827586.pdf', '2025-10-07 08:59:46', '2025-10-07 08:59:46'),
(3, 7, 'جواز السفر', 'Pasport', '2025-12-05', '2025-10-17', 'documents/68f2122a14c03_1760694826.png', '2025-10-17 09:53:46', '2025-10-17 09:53:46'),
(6, 2, 'جواز السفر', 'Pasport', '2025-10-20', '2025-10-20', 'documents/68f648d34da2c_1760970963.png', '2025-10-20 14:36:03', '2025-10-20 14:36:03');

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
  `file_status_type` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `relationship_type` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `family_members`
--

INSERT INTO `family_members` (`id`, `client_id`, `full_name`, `birth_date`, `national_number`, `nationality`, `residence_place`, `marital_status`, `family_order`, `education_level`, `study_field`, `current_job`, `previous_workplace`, `health_status`, `religion_sect`, `file_status_type`, `photo`, `relationship_type`, `created_at`, `updated_at`) VALUES
(1, 1, 'امينة', '1999-12-02', '1234567897441', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'clients/68e3efdcb3a57_1759768540.png', 'زوج/زوجة', '2025-10-06 16:35:40', '2025-10-18 16:55:17'),
(4, 2, 'امينة', '1996-01-02', '1234567897441', '', '', NULL, NULL, '', '', '', '', '', '', NULL, 'clients/68f5e2eaaffb5_1760944874.jpeg', 'ابن', '2025-10-07 08:58:02', '2025-10-20 07:21:14'),
(5, 7, 'ouslim amina', '2000-04-02', '123456789744112', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'clients/68f2126302694_1760694883.jpg', 'زوج/زوجة', '2025-10-17 09:54:43', '2025-10-18 16:55:17'),
(8, 12, 'امينة مراجدس', '1994-10-10', '45646054984646465464654654', 'اردني', 'بيروت', 'متزوج', 12, 'لا يوجد', 'لا يوجد', 'لا يوجد', 'لا يوجد', 'جيدة', 'الاسلام', 'زوج/زوجة', 'clients/68f4938bb16c0_1760859019.png', 'زوج/زوجة', '2025-10-19 07:30:19', '2025-10-19 07:30:19');

-- --------------------------------------------------------

--
-- Table structure for table `family_member_documents`
--

CREATE TABLE `family_member_documents` (
  `id` int(11) NOT NULL,
  `family_member_id` int(11) NOT NULL,
  `document_name_ar` varchar(100) NOT NULL,
  `document_name_en` varchar(100) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `family_member_documents`
--

INSERT INTO `family_member_documents` (`id`, `family_member_id`, `document_name_ar`, `document_name_en`, `file_path`, `uploaded_date`, `created_at`) VALUES
(1, 5, 'جواز السفر', 'Pasport', 'family_documents/68f3cbcd84383_1760807885.png', '2025-10-18', '2025-10-18 17:18:05'),
(3, 8, 'جواز السفر', 'Pasport', 'family_documents/68f4939b87322_1760859035.png', '2025-10-19', '2025-10-19 07:30:35'),
(4, 8, 'شهادة مدرسية', 'attestation school', 'family_documents/68f49b60844e9_1760861024.png', '2025-12-10', '2025-10-19 08:03:44'),
(5, 8, 'تننتلانتا', 'certaficat', 'family_documents/68f49be095a58_1760861152.pdf', '2025-01-12', '2025-10-19 08:05:52'),
(6, 4, 'جواز السفر', 'Pasport', 'family_documents/68f5e2fed806a_1760944894.jpg', '2025-10-20', '2025-10-20 07:21:34');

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
(71, 1, 'جاري إعداد الملف', 'File preparation in progress', 1, 1, 0, 1, 1, 'ddddddddrrrrrrrrrrrdddddeeeeeeeeeeeeeeeee', 'rrrrrrreeeeeeerrrrrrr', 'rrrrrrrrrr', '', 'progress', '', 'rrrrr', '0000-00-00', '0000-00-00', '', 'rrrrrrrrrrrrrr', 'eeeeeeeeeee', '2025-10-12 16:13:58', '2025-10-07 08:12:17'),
(72, 1, 'تم إعداد الملف', 'File prepared', 2, 1, 0, 1, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 10:03:23', '2025-10-07 08:12:17'),
(73, 1, 'جاري تقديم القضية', 'Case submission in progress', 3, 1, 0, 1, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 10:03:43', '2025-10-07 08:12:17'),
(74, 1, 'تم تقديم القضية', 'Case submitted', 4, 1, 0, 1, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-08 17:14:34', '2025-10-07 08:12:17'),
(75, 1, 'جاري مراجعة القضية', 'Case review in progress', 5, 1, 0, 1, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-10 10:51:04', '2025-10-07 08:12:17'),
(76, 1, 'تم قبول القضية', 'Case accepted', 6, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(77, 1, 'جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(78, 1, 'تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(79, 1, 'جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(80, 1, 'تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(81, 1, 'جاري الاتصال بالعميل', 'Client contact in progress', 11, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(82, 1, 'تم الاتصال بالعميل', 'Client contacted', 12, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(83, 1, 'في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(84, 1, 'تم استلام الوثائق', 'Documents received', 14, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(85, 1, 'جاري ترجمة المستندات', 'Document translation in progress', 15, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(86, 1, 'تم ترجمة المستندات', 'Documents translated', 16, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(87, 1, 'جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(88, 1, 'تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(89, 1, 'جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(90, 1, 'تمت المراجعة', 'Review completed', 20, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(91, 1, 'جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(92, 1, 'تمت الدراسة', 'Study completed', 22, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(93, 1, 'جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(94, 1, 'تم الفحص', 'Examination completed', 24, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(95, 1, 'جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(96, 1, 'تم تقييم الملف', 'File assessed', 26, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(97, 1, 'جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(98, 1, 'تم معالجة الملف', 'File processed', 28, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(99, 1, 'جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(100, 1, 'تم اتخاذ القرار', 'Decision made', 30, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(101, 1, 'جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(102, 1, 'صدر القرار', 'Decision issued', 32, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(103, 1, 'جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(104, 1, 'تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(105, 1, 'جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(106, 1, 'تم تحديد الموعد', 'Appointment scheduled', 36, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(107, 1, 'جاري الاتصال بالعميل', 'Client contact in progress', 37, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(108, 1, 'تم الاتصال بالعميل', 'Client contacted', 38, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(109, 1, 'جاري حجز الفندق', 'Hotel booking in progress', 39, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(110, 1, 'تم حجز الفندق', 'Hotel booked', 40, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(111, 1, 'جاري تثبيت الملف', 'File confirmation in progress', 41, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(112, 1, 'تم تثبيت الملف', 'File confirmed', 42, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(113, 1, 'في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(114, 1, 'قام العميل بتسجيل الدخول', 'Client checked in', 44, 0, 0, 0, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(115, 1, 'جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(116, 1, 'اكتملت الإجراءات', 'Procedures completed', 46, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(117, 1, 'في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(118, 1, 'صدرت نتائج التحاليل', 'Medical test results issued', 48, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(119, 1, 'جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(120, 1, 'تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(121, 1, 'جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(122, 1, 'تم تحديد موعد السفر', 'Travel date scheduled', 52, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(123, 1, 'في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(124, 1, 'غادرت الرحلة', 'Flight departed', 54, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(125, 1, 'إجراءات مطار كندا', 'Canada airport procedures', 55, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(126, 1, 'اكتملت الإجراءات', 'Procedures completed', 56, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(127, 1, 'في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(128, 1, 'وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(129, 1, 'جاري تخصيص منزل', 'House allocation in progress', 59, 1, 0, 1, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-10 10:51:49', '2025-10-07 08:12:17'),
(130, 1, 'تم تخصيص المنزل', 'House allocated', 60, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:17'),
(131, 2, 'جاري إعداد الملف', 'File preparation in progress', 1, 1, 0, 1, 1, 'iuuu', 'wwwwwwwwwwwwwwwwwwwwwwwwwwwwwww', 'w', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', '2025-10-12 16:07:06', '2025-10-07 08:12:38'),
(132, 2, 'تم إعداد الملف', 'File prepared', 2, 1, 0, 1, 1, 'jhgcfhg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-09 09:20:10', '2025-10-07 08:12:38'),
(133, 2, 'جاري تقديم القضية', 'Case submission in progress', 3, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(134, 2, 'تم تقديم القضية', 'Case submitted', 4, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(135, 2, 'جاري مراجعة القضية', 'Case review in progress', 5, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(136, 2, 'تم قبول القضية', 'Case accepted', 6, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(137, 2, 'جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(138, 2, 'تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(139, 2, 'جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(140, 2, 'تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(141, 2, 'جاري الاتصال بالعميل', 'Client contact in progress', 11, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(142, 2, 'تم الاتصال بالعميل', 'Client contacted', 12, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(143, 2, 'في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(144, 2, 'تم استلام الوثائق', 'Documents received', 14, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(145, 2, 'جاري ترجمة المستندات', 'Document translation in progress', 15, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(146, 2, 'تم ترجمة المستندات', 'Documents translated', 16, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(147, 2, 'جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(148, 2, 'تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(149, 2, 'جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(150, 2, 'تمت المراجعة', 'Review completed', 20, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(151, 2, 'جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(152, 2, 'تمت الدراسة', 'Study completed', 22, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(153, 2, 'جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(154, 2, 'تم الفحص', 'Examination completed', 24, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(155, 2, 'جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(156, 2, 'تم تقييم الملف', 'File assessed', 26, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(157, 2, 'جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(158, 2, 'تم معالجة الملف', 'File processed', 28, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(159, 2, 'جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(160, 2, 'تم اتخاذ القرار', 'Decision made', 30, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(161, 2, 'جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(162, 2, 'صدر القرار', 'Decision issued', 32, 1, 0, 1, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-11 17:19:19', '2025-10-07 08:12:38'),
(163, 2, 'جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(164, 2, 'تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(165, 2, 'جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(166, 2, 'تم تحديد الموعد', 'Appointment scheduled', 36, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(167, 2, 'جاري الاتصال بالعميل', 'Client contact in progress', 37, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(168, 2, 'تم الاتصال بالعميل', 'Client contacted', 38, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(169, 2, 'جاري حجز الفندق', 'Hotel booking in progress', 39, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(170, 2, 'تم حجز الفندق', 'Hotel booked', 40, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(171, 2, 'جاري تثبيت الملف', 'File confirmation in progress', 41, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(172, 2, 'تم تثبيت الملف', 'File confirmed', 42, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(173, 2, 'في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(174, 2, 'قام العميل بتسجيل الدخول', 'Client checked in', 44, 0, 0, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', NULL, '2025-10-07 08:12:38'),
(175, 2, 'جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0, 0, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', NULL, '2025-10-07 08:12:38'),
(176, 2, 'اكتملت الإجراءات', 'Procedures completed', 46, 0, 0, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', NULL, '2025-10-07 08:12:38'),
(177, 2, 'في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(178, 2, 'صدرت نتائج التحاليل', 'Medical test results issued', 48, 0, 0, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', NULL, '2025-10-07 08:12:38'),
(179, 2, 'جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0, 0, 1, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(180, 2, 'تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(181, 2, 'جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(182, 2, 'تم تحديد موعد السفر', 'Travel date scheduled', 52, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(183, 2, 'في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(184, 2, 'غادرت الرحلة', 'Flight departed', 54, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(185, 2, 'إجراءات مطار كندا', 'Canada airport procedures', 55, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(186, 2, 'اكتملت الإجراءات', 'Procedures completed', 56, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(187, 2, 'في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(188, 2, 'وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(189, 2, 'جاري تخصيص منزل', 'House allocation in progress', 59, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(190, 2, 'تم تخصيص المنزل', 'House allocated', 60, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-07 08:12:38'),
(322, 7, 'جاري إعداد الملف', 'File preparation in progress', 1, 1, 0, 1, 1, 'قققققققققققققققققققققققققققققققققققققققققققققققققققققققققققققللللللللللللل', 'اهلا بك يا اسماعيل بمننتىا هلهتناىلا ه هل', 'مرحبا بك في موقهنا للتتبع اتت', 'مكتملة', 'progress', '', '', '2025-12-10', '0000-00-00', 'legal lower', 'شهادة مكدرسية', 'يلزمني يومين و نصف', '2025-10-18 08:01:04', '2025-10-17 08:20:36'),
(323, 7, 'تم إعداد الملف', 'File prepared', 2, 1, 0, 1, 1, '', 'قققققققققققققققققققققق', 'ققققققق', 'ققققققققققق', 'ققققققققق', 'ققققققققق', 'ققققق', '0000-00-00', '0000-00-00', '', 'ققققققققققققق', 'ققققققققققققققق', '2025-10-17 10:58:26', '2025-10-17 08:20:36'),
(324, 7, 'جاري تقديم القضية', 'Case submission in progress', 3, 0, 1, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', NULL, '2025-10-17 08:20:36'),
(325, 7, 'تم تقديم القضية', 'Case submitted', 4, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(326, 7, 'جاري مراجعة القضية', 'Case review in progress', 5, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(327, 7, 'تم قبول القضية', 'Case accepted', 6, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(328, 7, 'جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(329, 7, 'تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(330, 7, 'جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(331, 7, 'تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(332, 7, 'جاري الاتصال بالعميل', 'Client contact in progress', 11, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(333, 7, 'تم الاتصال بالعميل', 'Client contacted', 12, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(334, 7, 'في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(335, 7, 'تم استلام الوثائق', 'Documents received', 14, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(336, 7, 'جاري ترجمة المستندات', 'Document translation in progress', 15, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(337, 7, 'تم ترجمة المستندات', 'Documents translated', 16, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(338, 7, 'جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(339, 7, 'تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(340, 7, 'جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(341, 7, 'تمت المراجعة', 'Review completed', 20, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(342, 7, 'جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(343, 7, 'تمت الدراسة', 'Study completed', 22, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(344, 7, 'جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(345, 7, 'تم الفحص', 'Examination completed', 24, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(346, 7, 'جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(347, 7, 'تم تقييم الملف', 'File assessed', 26, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(348, 7, 'جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(349, 7, 'تم معالجة الملف', 'File processed', 28, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(350, 7, 'جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(351, 7, 'تم اتخاذ القرار', 'Decision made', 30, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(352, 7, 'جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(353, 7, 'صدر القرار', 'Decision issued', 32, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(354, 7, 'جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(355, 7, 'تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(356, 7, 'جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(357, 7, 'تم تحديد الموعد', 'Appointment scheduled', 36, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(358, 7, 'جاري الاتصال بالعميل', 'Client contact in progress', 37, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(359, 7, 'تم الاتصال بالعميل', 'Client contacted', 38, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(360, 7, 'جاري حجز الفندق', 'Hotel booking in progress', 39, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(361, 7, 'تم حجز الفندق', 'Hotel booked', 40, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(362, 7, 'جاري تثبيت الملف', 'File confirmation in progress', 41, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(363, 7, 'تم تثبيت الملف', 'File confirmed', 42, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(364, 7, 'في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(365, 7, 'قام العميل بتسجيل الدخول', 'Client checked in', 44, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(366, 7, 'جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(367, 7, 'اكتملت الإجراءات', 'Procedures completed', 46, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(368, 7, 'في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(369, 7, 'صدرت نتائج التحاليل', 'Medical test results issued', 48, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(370, 7, 'جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(371, 7, 'تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(372, 7, 'جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(373, 7, 'تم تحديد موعد السفر', 'Travel date scheduled', 52, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(374, 7, 'في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(375, 7, 'غادرت الرحلة', 'Flight departed', 54, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(376, 7, 'إجراءات مطار كندا', 'Canada airport procedures', 55, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(377, 7, 'اكتملت الإجراءات', 'Procedures completed', 56, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(378, 7, 'في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(379, 7, 'وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(380, 7, 'جاري تخصيص منزل', 'House allocation in progress', 59, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(381, 7, 'تم تخصيص المنزل', 'House allocated', 60, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 08:20:36'),
(393, 8, 'جاري إعداد الملف', 'File preparation in progress', 1, 1, 0, 1, 1, 'oihkbvbc  fyvchgvhj b f yftghg vbn', 'bjvjhgbhgkjhoj', 'fff', 'fff', 'fff', 'fff', 'fff', '0000-00-00', '0000-00-00', '', 'fff', '', '2025-10-17 11:07:06', '2025-10-17 10:04:14'),
(394, 8, 'تم إعداد الملف', 'File prepared', 2, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(395, 8, 'جاري تقديم القضية', 'Case submission in progress', 3, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(396, 8, 'تم تقديم القضية', 'Case submitted', 4, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(397, 8, 'جاري مراجعة القضية', 'Case review in progress', 5, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(398, 8, 'تم قبول القضية', 'Case accepted', 6, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(399, 8, 'جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(400, 8, 'تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(401, 8, 'جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(402, 8, 'تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(403, 8, 'جاري الاتصال بالعميل', 'Client contact in progress', 11, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(404, 8, 'تم الاتصال بالعميل', 'Client contacted', 12, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(405, 8, 'في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(406, 8, 'تم استلام الوثائق', 'Documents received', 14, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(407, 8, 'جاري ترجمة المستندات', 'Document translation in progress', 15, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(408, 8, 'تم ترجمة المستندات', 'Documents translated', 16, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(409, 8, 'جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(410, 8, 'تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(411, 8, 'جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(412, 8, 'تمت المراجعة', 'Review completed', 20, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(413, 8, 'جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(414, 8, 'تمت الدراسة', 'Study completed', 22, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(415, 8, 'جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(416, 8, 'تم الفحص', 'Examination completed', 24, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(417, 8, 'جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(418, 8, 'تم تقييم الملف', 'File assessed', 26, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(419, 8, 'جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(420, 8, 'تم معالجة الملف', 'File processed', 28, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(421, 8, 'جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(422, 8, 'تم اتخاذ القرار', 'Decision made', 30, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(423, 8, 'جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(424, 8, 'صدر القرار', 'Decision issued', 32, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(425, 8, 'جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(426, 8, 'تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(427, 8, 'جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(428, 8, 'تم تحديد الموعد', 'Appointment scheduled', 36, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(429, 8, 'جاري الاتصال بالعميل', 'Client contact in progress', 37, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(430, 8, 'تم الاتصال بالعميل', 'Client contacted', 38, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(431, 8, 'جاري حجز الفندق', 'Hotel booking in progress', 39, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(432, 8, 'تم حجز الفندق', 'Hotel booked', 40, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(433, 8, 'جاري تثبيت الملف', 'File confirmation in progress', 41, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(434, 8, 'تم تثبيت الملف', 'File confirmed', 42, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(435, 8, 'في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(436, 8, 'قام العميل بتسجيل الدخول', 'Client checked in', 44, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(437, 8, 'جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(438, 8, 'اكتملت الإجراءات', 'Procedures completed', 46, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(439, 8, 'في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(440, 8, 'صدرت نتائج التحاليل', 'Medical test results issued', 48, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(441, 8, 'جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(442, 8, 'تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(443, 8, 'جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(444, 8, 'تم تحديد موعد السفر', 'Travel date scheduled', 52, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(445, 8, 'في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(446, 8, 'غادرت الرحلة', 'Flight departed', 54, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(447, 8, 'إجراءات مطار كندا', 'Canada airport procedures', 55, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(448, 8, 'اكتملت الإجراءات', 'Procedures completed', 56, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(449, 8, 'في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(450, 8, 'وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(451, 8, 'جاري تخصيص منزل', 'House allocation in progress', 59, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(452, 8, 'تم تخصيص المنزل', 'House allocated', 60, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-17 10:04:14'),
(513, 11, 'جاري إعداد الملف', 'File preparation in progress', 1, 1, 0, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', '2025-10-19 08:22:59', '2025-10-19 07:22:53'),
(514, 11, 'تم إعداد الملف', 'File prepared', 2, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(515, 11, 'جاري تقديم القضية', 'Case submission in progress', 3, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(516, 11, 'تم تقديم القضية', 'Case submitted', 4, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(517, 11, 'جاري مراجعة القضية', 'Case review in progress', 5, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(518, 11, 'تم قبول القضية', 'Case accepted', 6, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(519, 11, 'جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 1, 0, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', '2025-10-20 15:35:46', '2025-10-19 07:22:53'),
(520, 11, 'تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(521, 11, 'جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(522, 11, 'تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(523, 11, 'جاري الاتصال بالعميل', 'Client contact in progress', 11, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(524, 11, 'تم الاتصال بالعميل', 'Client contacted', 12, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(525, 11, 'في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(526, 11, 'تم استلام الوثائق', 'Documents received', 14, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(527, 11, 'جاري ترجمة المستندات', 'Document translation in progress', 15, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(528, 11, 'تم ترجمة المستندات', 'Documents translated', 16, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(529, 11, 'جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(530, 11, 'تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(531, 11, 'جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(532, 11, 'تمت المراجعة', 'Review completed', 20, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(533, 11, 'جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(534, 11, 'تمت الدراسة', 'Study completed', 22, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(535, 11, 'جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(536, 11, 'تم الفحص', 'Examination completed', 24, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(537, 11, 'جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(538, 11, 'تم تقييم الملف', 'File assessed', 26, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(539, 11, 'جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(540, 11, 'تم معالجة الملف', 'File processed', 28, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(541, 11, 'جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(542, 11, 'تم اتخاذ القرار', 'Decision made', 30, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(543, 11, 'جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(544, 11, 'صدر القرار', 'Decision issued', 32, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(545, 11, 'جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(546, 11, 'تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(547, 11, 'جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53');
INSERT INTO `stages` (`id`, `client_id`, `stage_name`, `stage_name_en`, `stage_order`, `is_completed`, `is_current`, `is_active`, `show_details`, `details`, `stage_description`, `responsible_authority`, `stage_info`, `stage_status_text`, `internal_ref_number`, `temp_tracking_number`, `start_date`, `completion_date_custom`, `authorized_by`, `asylum_seeker_actions`, `lawyer_actions`, `completed_date`, `created_at`) VALUES
(548, 11, 'تم تحديد الموعد', 'Appointment scheduled', 36, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(549, 11, 'جاري الاتصال بالعميل', 'Client contact in progress', 37, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(550, 11, 'تم الاتصال بالعميل', 'Client contacted', 38, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(551, 11, 'جاري حجز الفندق', 'Hotel booking in progress', 39, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(552, 11, 'تم حجز الفندق', 'Hotel booked', 40, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(553, 11, 'جاري تثبيت الملف', 'File confirmation in progress', 41, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(554, 11, 'تم تثبيت الملف', 'File confirmed', 42, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(555, 11, 'في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(556, 11, 'قام العميل بتسجيل الدخول', 'Client checked in', 44, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(557, 11, 'جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(558, 11, 'اكتملت الإجراءات', 'Procedures completed', 46, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(559, 11, 'في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(560, 11, 'صدرت نتائج التحاليل', 'Medical test results issued', 48, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(561, 11, 'جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(562, 11, 'تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(563, 11, 'جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(564, 11, 'تم تحديد موعد السفر', 'Travel date scheduled', 52, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(565, 11, 'في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(566, 11, 'غادرت الرحلة', 'Flight departed', 54, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(567, 11, 'إجراءات مطار كندا', 'Canada airport procedures', 55, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(568, 11, 'اكتملت الإجراءات', 'Procedures completed', 56, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(569, 11, 'في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(570, 11, 'وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(571, 11, 'جاري تخصيص منزل', 'House allocation in progress', 59, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(572, 11, 'تم تخصيص المنزل', 'House allocated', 60, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:22:53'),
(573, 12, 'جاري إعداد الملف', 'File preparation in progress', 1, 1, 0, 1, 1, 'لتنلل', 'لفللللللا   لللل بللب', 'هةةهلقشفهخى ىيثحشقفةثىف', 'هى حقخلقثسس', 'progress', '414420.001', '12012365410', '0000-00-00', '0000-00-00', 'legal lower', 'جواز السفر ناقص', '', '2025-10-19 08:36:03', '2025-10-19 07:32:14'),
(574, 12, 'تم إعداد الملف', 'File prepared', 2, 1, 0, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', '2025-10-19 09:10:09', '2025-10-19 07:32:14'),
(575, 12, 'جاري تقديم القضية', 'Case submission in progress', 3, 1, 0, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', '2025-10-19 10:29:32', '2025-10-19 07:32:14'),
(576, 12, 'تم تقديم القضية', 'Case submitted', 4, 0, 1, 1, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', NULL, '2025-10-19 07:32:14'),
(577, 12, 'جاري مراجعة القضية', 'Case review in progress', 5, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(578, 12, 'تم قبول القضية', 'Case accepted', 6, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(579, 12, 'جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(580, 12, 'تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(581, 12, 'جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(582, 12, 'تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(583, 12, 'جاري الاتصال بالعميل', 'Client contact in progress', 11, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(584, 12, 'تم الاتصال بالعميل', 'Client contacted', 12, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(585, 12, 'في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(586, 12, 'تم استلام الوثائق', 'Documents received', 14, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(587, 12, 'جاري ترجمة المستندات', 'Document translation in progress', 15, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(588, 12, 'تم ترجمة المستندات', 'Documents translated', 16, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(589, 12, 'جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(590, 12, 'تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(591, 12, 'جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(592, 12, 'تمت المراجعة', 'Review completed', 20, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(593, 12, 'جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(594, 12, 'تمت الدراسة', 'Study completed', 22, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(595, 12, 'جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(596, 12, 'تم الفحص', 'Examination completed', 24, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(597, 12, 'جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(598, 12, 'تم تقييم الملف', 'File assessed', 26, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(599, 12, 'جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(600, 12, 'تم معالجة الملف', 'File processed', 28, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(601, 12, 'جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(602, 12, 'تم اتخاذ القرار', 'Decision made', 30, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(603, 12, 'جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(604, 12, 'صدر القرار', 'Decision issued', 32, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(605, 12, 'جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(606, 12, 'تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(607, 12, 'جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(608, 12, 'تم تحديد الموعد', 'Appointment scheduled', 36, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(609, 12, 'جاري الاتصال بالعميل', 'Client contact in progress', 37, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(610, 12, 'تم الاتصال بالعميل', 'Client contacted', 38, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(611, 12, 'جاري حجز الفندق', 'Hotel booking in progress', 39, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(612, 12, 'تم حجز الفندق', 'Hotel booked', 40, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(613, 12, 'جاري تثبيت الملف', 'File confirmation in progress', 41, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(614, 12, 'تم تثبيت الملف', 'File confirmed', 42, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(615, 12, 'في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 0, 0, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(616, 12, 'قام العميل بتسجيل الدخول', 'Client checked in', 44, 0, 0, 1, 0, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', NULL, '2025-10-19 07:32:14'),
(617, 12, 'جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(618, 12, 'اكتملت الإجراءات', 'Procedures completed', 46, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(619, 12, 'في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(620, 12, 'صدرت نتائج التحاليل', 'Medical test results issued', 48, 0, 0, 0, 1, '', '', '', '', '', '', '', '0000-00-00', '0000-00-00', '', '', '', NULL, '2025-10-19 07:32:14'),
(621, 12, 'جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(622, 12, 'تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(623, 12, 'جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(624, 12, 'تم تحديد موعد السفر', 'Travel date scheduled', 52, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(625, 12, 'في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(626, 12, 'غادرت الرحلة', 'Flight departed', 54, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(627, 12, 'إجراءات مطار كندا', 'Canada airport procedures', 55, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(628, 12, 'اكتملت الإجراءات', 'Procedures completed', 56, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(629, 12, 'في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(630, 12, 'وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(631, 12, 'جاري تخصيص منزل', 'House allocation in progress', 59, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14'),
(632, 12, 'تم تخصيص المنزل', 'House allocated', 60, 0, 0, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-19 07:32:14');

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

-- --------------------------------------------------------

--
-- Structure for view `clients_full_view`
--
DROP TABLE IF EXISTS `clients_full_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `clients_full_view`  AS SELECT `c`.`id` AS `id`, `c`.`photo` AS `photo`, `c`.`file_name` AS `file_name`, `c`.`license_number` AS `license_number`, `c`.`diplomatic_mission` AS `diplomatic_mission`, `c`.`tracking_number` AS `tracking_number`, `c`.`file_category` AS `file_category`, `c`.`file_type` AS `file_type`, `c`.`case_registration_date` AS `case_registration_date`, `c`.`file_open_date` AS `file_open_date`, `c`.`file_status` AS `file_status`, `c`.`final_decision_date` AS `final_decision_date`, `c`.`result` AS `result`, `c`.`notes` AS `notes`, `c`.`show_decision_date` AS `show_decision_date`, `c`.`show_result` AS `show_result`, `c`.`show_notes` AS `show_notes`, `c`.`created_at` AS `created_at`, `c`.`updated_at` AS `updated_at`, `cd`.`full_name` AS `full_name`, `cd`.`birth_date` AS `birth_date`, `cd`.`national_passport_number` AS `national_passport_number`, `cd`.`nationality` AS `nationality` FROM (`clients` `c` left join `client_details` `cd` on(`c`.`id` = `cd`.`client_id`)) ;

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
-- Indexes for table `family_member_documents`
--
ALTER TABLE `family_member_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_family_member` (`family_member_id`);

--
-- Indexes for table `stages`
--
ALTER TABLE `stages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`),
  ADD KEY `idx_order` (`stage_order`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `client_details`
--
ALTER TABLE `client_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `client_statements`
--
ALTER TABLE `client_statements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `client_users`
--
ALTER TABLE `client_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `family_members`
--
ALTER TABLE `family_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `family_member_documents`
--
ALTER TABLE `family_member_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `stages`
--
ALTER TABLE `stages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=633;

--
-- AUTO_INCREMENT for table `stage_templates`
--
ALTER TABLE `stage_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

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
-- Constraints for table `family_member_documents`
--
ALTER TABLE `family_member_documents`
  ADD CONSTRAINT `family_member_documents_ibfk_1` FOREIGN KEY (`family_member_id`) REFERENCES `family_members` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stages`
--
ALTER TABLE `stages`
  ADD CONSTRAINT `stages_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
