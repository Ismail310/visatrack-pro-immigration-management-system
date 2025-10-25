-- =====================================================
-- IMMIGRATION SYSTEM - PRODUCTION DATABASE
-- For Hostinger Deployment
-- Database: u708573121_imm_sys (or your Hostinger DB name)
-- Generated: 2025-10-20
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- =====================================================
-- 1. ADMINS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin user (username: admin, password: admin123)
INSERT INTO `admins` (`id`, `username`, `password`, `email`, `full_name`, `created_at`, `last_login`) VALUES
(1, 'admin', '$2y$10$FBtSu.qTz3pvO9o0eGoQWe8/mdwbUvSPLvQu4xdWq9e31g8a.MjNa', 'admin@example.com', 'المسؤول الرئيسي', CURRENT_TIMESTAMP, NULL);

-- =====================================================
-- 2. CLIENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `tracking_number` (`tracking_number`),
  KEY `idx_tracking` (`tracking_number`),
  KEY `idx_status` (`file_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. CLIENT_DETAILS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `client_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `file_status_type` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_client` (`client_id`),
  CONSTRAINT `client_details_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. FAMILY_MEMBERS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `family_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `national_number` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `relationship_type` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_client` (`client_id`),
  CONSTRAINT `family_members_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. DOCUMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `document_name_ar` varchar(100) NOT NULL,
  `document_name_en` varchar(100) DEFAULT NULL,
  `sent_date` date DEFAULT NULL,
  `entry_date` date DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_client` (`client_id`),
  CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. CLIENT_STATEMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS `client_statements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `statement_date` date NOT NULL,
  `statement_content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_client` (`client_id`),
  CONSTRAINT `client_statements_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. CLIENT_USERS TABLE (Future use for client login)
-- =====================================================
CREATE TABLE IF NOT EXISTS `client_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `client_users_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. STAGE_TEMPLATES TABLE (Master template for 60 stages)
-- =====================================================
CREATE TABLE IF NOT EXISTS `stage_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `stage_name` varchar(100) NOT NULL,
  `stage_name_en` varchar(200) DEFAULT NULL,
  `stage_order` int(11) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert 60 stage templates
INSERT INTO `stage_templates` (`stage_name`, `stage_name_en`, `stage_order`, `is_active`) VALUES
('جاري إعداد الملف', 'File preparation in progress', 1, 1),
('تم إعداد الملف', 'File prepared', 2, 1),
('جاري تقديم القضية', 'Case submission in progress', 3, 1),
('تم تقديم القضية', 'Case submitted', 4, 1),
('جاري مراجعة القضية', 'Case review in progress', 5, 1),
('تم قبول القضية', 'Case accepted', 6, 1),
('جاري تقديم الطلب إلى IRCC', 'Application to IRCC in progress', 7, 1),
('تم تقديم الطلب إلى IRCC', 'Application submitted to IRCC', 8, 1),
('جاري إحالة الملف إلى السفارة', 'Referral to embassy in progress', 9, 1),
('تم إحالة الملف إلى السفارة', 'File referred to embassy', 10, 1),
('جاري الاتصال بالعميل', 'Client contact in progress', 11, 1),
('تم الاتصال بالعميل', 'Client contacted', 12, 1),
('في انتظار وثائق إضافية', 'Awaiting additional documents', 13, 1),
('تم استلام الوثائق', 'Documents received', 14, 1),
('جاري ترجمة المستندات', 'Document translation in progress', 15, 1),
('تم ترجمة المستندات', 'Documents translated', 16, 1),
('جاري إضافة المستندات المترجمة إلى الملف', 'Adding translated documents to file in progress', 17, 1),
('تم إضافة المستندات إلى الملف', 'Documents added to file', 18, 1),
('جاري مراجعة الملف لدى CBSA', 'File review at CBSA in progress', 19, 1),
('تمت المراجعة', 'Review completed', 20, 1),
('جاري الدراسة لدى CSIS', 'Study at CSIS in progress', 21, 1),
('تمت الدراسة', 'Study completed', 22, 1),
('جاري فحص الملف لدى RCMP', 'File examination at RCMP in progress', 23, 1),
('تم الفحص', 'Examination completed', 24, 1),
('جاري تقييم الملف لدى IOM', 'File assessment at IOM in progress', 25, 1),
('تم تقييم الملف', 'File assessed', 26, 1),
('جاري المعالجة لدى UN', 'Processing at UN in progress', 27, 1),
('تم معالجة الملف', 'File processed', 28, 1),
('جاري اتخاذ القرار من المقاطعة', 'Provincial decision in progress', 29, 1),
('تم اتخاذ القرار', 'Decision made', 30, 1),
('جاري إصدار القرار النهائي', 'Final decision issuance in progress', 31, 1),
('صدر القرار', 'Decision issued', 32, 1),
('جاري إرسال النتيجة إلى السفارة', 'Result transmission to embassy in progress', 33, 1),
('تم إرسال النتيجة إلى السفارة', 'Result sent to embassy', 34, 1),
('جاري تحديد الموعد', 'Appointment scheduling in progress', 35, 1),
('تم تحديد الموعد', 'Appointment scheduled', 36, 1),
('جاري الاتصال بالعميل', 'Client contact in progress', 37, 1),
('تم الاتصال بالعميل', 'Client contacted', 38, 1),
('جاري حجز الفندق', 'Hotel booking in progress', 39, 1),
('تم حجز الفندق', 'Hotel booked', 40, 1),
('جاري تثبيت الملف', 'File confirmation in progress', 41, 1),
('تم تثبيت الملف', 'File confirmed', 42, 1),
('في انتظار تسجيل دخول العميل إلى الفندق', 'Awaiting client hotel check-in', 43, 1),
('قام العميل بتسجيل الدخول', 'Client checked in', 44, 0),
('جاري تنفيذ إجراءات السفر', 'Travel procedures in progress', 45, 0),
('اكتملت الإجراءات', 'Procedures completed', 46, 0),
('في انتظار نتائج التحاليل الطبية', 'Awaiting medical test results', 47, 0),
('صدرت نتائج التحاليل', 'Medical test results issued', 48, 0),
('جاري إصدار جواز السفر الكندي', 'Canadian passport issuance in progress', 49, 0),
('تم تسليم الجواز للعميل', 'Passport delivered to client', 50, 0),
('جاري تحديد موعد السفر', 'Travel date scheduling in progress', 51, 0),
('تم تحديد موعد السفر', 'Travel date scheduled', 52, 0),
('في انتظار رحلة المغادرة', 'Awaiting departure flight', 53, 0),
('غادرت الرحلة', 'Flight departed', 54, 0),
('إجراءات مطار كندا', 'Canada airport procedures', 55, 0),
('اكتملت الإجراءات', 'Procedures completed', 56, 0),
('في انتظار نقل العميل إلى الفندق', 'Awaiting client transfer to hotel', 57, 0),
('وصل العميل إلى الفندق', 'Client arrived at hotel', 58, 0),
('جاري تخصيص منزل', 'House allocation in progress', 59, 0),
('تم تخصيص المنزل', 'House allocated', 60, 0);

-- =====================================================
-- 9. STAGES TABLE (Client-specific stages - auto-created)
-- =====================================================
CREATE TABLE IF NOT EXISTS `stages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `stage_name` varchar(100) NOT NULL,
  `stage_name_en` varchar(200) DEFAULT NULL,
  `stage_order` int(11) NOT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `is_current` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `show_details` tinyint(1) DEFAULT 1,
  `details` text DEFAULT NULL,
  `completed_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `stage_description` text DEFAULT NULL,
  `responsible_authority` varchar(255) DEFAULT NULL,
  `stage_info` varchar(255) DEFAULT NULL,
  `stage_status_text` varchar(255) DEFAULT NULL,
  `internal_ref_number` varchar(100) DEFAULT NULL,
  `temp_tracking_number` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `completion_date_custom` date DEFAULT NULL,
  `authorized_by` varchar(255) DEFAULT NULL,
  `asylum_seeker_actions` text DEFAULT NULL,
  `lawyer_actions` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_client` (`client_id`),
  KEY `idx_order` (`stage_order`),
  KEY `idx_client_active` (`client_id`, `is_active`),
  KEY `idx_client_current` (`client_id`, `is_current`),
  CONSTRAINT `stages_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10. VIEW: CLIENTS_FULL_VIEW
-- =====================================================
CREATE OR REPLACE VIEW `clients_full_view` AS
SELECT 
    `c`.`id` AS `id`,
    `c`.`photo` AS `photo`,
    `c`.`file_name` AS `file_name`,
    `c`.`license_number` AS `license_number`,
    `c`.`diplomatic_mission` AS `diplomatic_mission`,
    `c`.`tracking_number` AS `tracking_number`,
    `c`.`file_category` AS `file_category`,
    `c`.`file_type` AS `file_type`,
    `c`.`case_registration_date` AS `case_registration_date`,
    `c`.`file_open_date` AS `file_open_date`,
    `c`.`file_status` AS `file_status`,
    `c`.`final_decision_date` AS `final_decision_date`,
    `c`.`result` AS `result`,
    `c`.`notes` AS `notes`,
    `c`.`show_decision_date` AS `show_decision_date`,
    `c`.`show_result` AS `show_result`,
    `c`.`show_notes` AS `show_notes`,
    `c`.`created_at` AS `created_at`,
    `c`.`updated_at` AS `updated_at`,
    `cd`.`full_name` AS `full_name`,
    `cd`.`birth_date` AS `birth_date`,
    `cd`.`national_passport_number` AS `national_passport_number`,
    `cd`.`nationality` AS `nationality`
FROM (`clients` `c` 
LEFT JOIN `client_details` `cd` ON(`c`.`id` = `cd`.`client_id`));

-- =====================================================
-- COMPLETED!
-- =====================================================
-- All tables created successfully
-- Default admin created: username=admin, password=admin123
-- 60 stage templates inserted
-- Ready for production use on Hostinger
-- =====================================================

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
