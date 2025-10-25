-- =====================================================
-- CREATE MISSING family_member_documents TABLE
-- Execute this on your Hostinger database
-- =====================================================

CREATE TABLE IF NOT EXISTS `family_member_documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `family_member_id` int(11) NOT NULL,
  `document_name_ar` varchar(100) NOT NULL,
  `document_name_en` varchar(100) DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_family_member` (`family_member_id`),
  CONSTRAINT `family_member_documents_ibfk_1` FOREIGN KEY (`family_member_id`) REFERENCES `family_members` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- VERIFICATION QUERY
-- =====================================================
DESCRIBE `family_member_documents`;

-- Expected result: 7 columns
-- 1. id
-- 2. family_member_id
-- 3. document_name_ar
-- 4. document_name_en
-- 5. file_path
-- 6. uploaded_date
-- 7. created_at
