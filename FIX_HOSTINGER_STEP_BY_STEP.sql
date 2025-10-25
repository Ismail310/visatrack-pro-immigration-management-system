-- =====================================================
-- FIX HOSTINGER DATABASE - CORRECTED ORDER
-- Run STEP 1 first, then STEP 2, then STEP 3
-- =====================================================

-- =====================================================
-- STEP 1: FIX DATA PROBLEMS FIRST (Run this first!)
-- =====================================================

-- Delete broken client_details record (id=0, client_id=0)
DELETE FROM `client_details` WHERE `client_id` = 0;

-- Insert correct record for client id=1
INSERT INTO `client_details` (`client_id`, `full_name`, `birth_date`, `national_passport_number`, `nationality`, `residence_place`) 
VALUES (1, 'zikou bikou', '1999-12-12', '121115897411212112544877', 'جزاءري', '');

-- =====================================================
-- STEP 2: ADD PRIMARY KEYS AND AUTO_INCREMENT
-- =====================================================

-- admins table
ALTER TABLE `admins` ADD PRIMARY KEY (`id`);
ALTER TABLE `admins` ADD UNIQUE KEY `username` (`username`);
ALTER TABLE `admins` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- client_details table
ALTER TABLE `client_details` ADD PRIMARY KEY (`id`);
ALTER TABLE `client_details` ADD KEY `idx_client` (`client_id`);
ALTER TABLE `client_details` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- family_members table
ALTER TABLE `family_members` ADD PRIMARY KEY (`id`);
ALTER TABLE `family_members` ADD KEY `idx_client` (`client_id`);
ALTER TABLE `family_members` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- documents table
ALTER TABLE `documents` ADD PRIMARY KEY (`id`);
ALTER TABLE `documents` ADD KEY `idx_client` (`client_id`);
ALTER TABLE `documents` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- stages table
ALTER TABLE `stages` ADD PRIMARY KEY (`id`);
ALTER TABLE `stages` ADD KEY `idx_client` (`client_id`);
ALTER TABLE `stages` ADD KEY `idx_order` (`stage_order`);
ALTER TABLE `stages` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- stage_templates table
ALTER TABLE `stage_templates` ADD PRIMARY KEY (`id`);
ALTER TABLE `stage_templates` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- client_statements table
ALTER TABLE `client_statements` ADD PRIMARY KEY (`id`);
ALTER TABLE `client_statements` ADD KEY `idx_client` (`client_id`);
ALTER TABLE `client_statements` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- client_users table
ALTER TABLE `client_users` ADD PRIMARY KEY (`id`);
ALTER TABLE `client_users` ADD UNIQUE KEY `username` (`username`);
ALTER TABLE `client_users` ADD KEY `client_id` (`client_id`);
ALTER TABLE `client_users` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- clients table
ALTER TABLE `clients` ADD UNIQUE KEY `tracking_number` (`tracking_number`);
ALTER TABLE `clients` ADD KEY `idx_tracking` (`tracking_number`);
ALTER TABLE `clients` ADD KEY `idx_status` (`file_status`);

-- =====================================================
-- STEP 3: ADD FOREIGN KEY CONSTRAINTS
-- =====================================================

ALTER TABLE `client_details` ADD CONSTRAINT `client_details_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;
ALTER TABLE `family_members` ADD CONSTRAINT `family_members_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;
ALTER TABLE `documents` ADD CONSTRAINT `documents_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;
ALTER TABLE `stages` ADD CONSTRAINT `stages_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;
ALTER TABLE `client_statements` ADD CONSTRAINT `client_statements_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;
ALTER TABLE `client_users` ADD CONSTRAINT `client_users_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

-- =====================================================
-- STEP 4: CREATE 60 STAGES FOR CLIENT
-- =====================================================

DELETE FROM `stages` WHERE `client_id` = 1;

INSERT INTO `stages` (`client_id`, `stage_name`, `stage_name_en`, `stage_order`, `is_completed`, `is_current`, `is_active`, `show_details`)
SELECT 1, `stage_name`, `stage_name_en`, `stage_order`, 0, 0, `is_active`, 1
FROM `stage_templates` ORDER BY `stage_order`;

-- =====================================================
-- VERIFICATION
-- =====================================================
SELECT COUNT(*) as stages_created FROM `stages` WHERE `client_id` = 1;
