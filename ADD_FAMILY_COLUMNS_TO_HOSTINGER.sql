-- =====================================================
-- ADD MISSING COLUMNS TO family_members TABLE
-- Execute this on your Hostinger database
-- =====================================================

-- This will add 10 missing columns to match the localhost structure
-- Current columns: id, client_id, full_name, birth_date, national_number, photo, relationship_type (7 columns)
-- After running: Will have 17 columns total

ALTER TABLE `family_members` 
ADD COLUMN `nationality` varchar(50) DEFAULT NULL AFTER `relationship_type`,
ADD COLUMN `residence_place` varchar(100) DEFAULT NULL AFTER `nationality`,
ADD COLUMN `marital_status` varchar(30) DEFAULT NULL AFTER `residence_place`,
ADD COLUMN `family_order` int(11) DEFAULT NULL AFTER `marital_status`,
ADD COLUMN `education_level` varchar(50) DEFAULT NULL AFTER `family_order`,
ADD COLUMN `study_field` varchar(100) DEFAULT NULL AFTER `education_level`,
ADD COLUMN `current_job` varchar(100) DEFAULT NULL AFTER `study_field`,
ADD COLUMN `previous_workplace` varchar(100) DEFAULT NULL AFTER `current_job`,
ADD COLUMN `health_status` varchar(50) DEFAULT NULL AFTER `previous_workplace`,
ADD COLUMN `religion_sect` varchar(50) DEFAULT NULL AFTER `health_status`,
ADD COLUMN `file_status_type` varchar(50) DEFAULT NULL AFTER `religion_sect`;

-- =====================================================
-- VERIFICATION QUERY
-- Run this to verify all columns were added successfully
-- =====================================================
DESCRIBE `family_members`;

-- Expected result: You should see 17 columns:
-- 1.  id
-- 2.  client_id
-- 3.  full_name
-- 4.  birth_date
-- 5.  national_number
-- 6.  photo
-- 7.  relationship_type
-- 8.  nationality (NEW)
-- 9.  residence_place (NEW)
-- 10. marital_status (NEW)
-- 11. family_order (NEW)
-- 12. education_level (NEW)
-- 13. study_field (NEW)
-- 14. current_job (NEW)
-- 15. previous_workplace (NEW)
-- 16. health_status (NEW)
-- 17. religion_sect (NEW)
-- 18. file_status_type (NEW)
-- Plus: created_at (if exists)
