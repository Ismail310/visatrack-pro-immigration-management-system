-- =====================================================
-- FIX HOSTINGER DATABASE - Add Missing Constraints
-- Run this in phpMyAdmin after importing the database
-- =====================================================

-- 1. ADD PRIMARY KEYS AND AUTO_INCREMENT
-- =====================================================

-- admins table
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_username` (`username`),
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

-- client_details table
ALTER TABLE `client_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`),
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

-- family_members table
ALTER TABLE `family_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`),
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- documents table
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`),
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- stages table
ALTER TABLE `stages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`),
  ADD KEY `idx_order` (`stage_order`),
  ADD KEY `idx_client_active` (`client_id`, `is_active`),
  ADD KEY `idx_client_current` (`client_id`, `is_current`),
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- stage_templates table
ALTER TABLE `stage_templates`
  ADD PRIMARY KEY (`id`),
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

-- client_statements table
ALTER TABLE `client_statements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_client` (`client_id`),
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- client_users table
ALTER TABLE `client_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `client_id` (`client_id`),
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- clients table (ensure unique tracking_number)
ALTER TABLE `clients`
  ADD UNIQUE KEY `tracking_number` (`tracking_number`),
  ADD KEY `idx_tracking` (`tracking_number`),
  ADD KEY `idx_status` (`file_status`);

-- =====================================================
-- 2. ADD FOREIGN KEY CONSTRAINTS
-- =====================================================

-- client_details foreign key
ALTER TABLE `client_details`
  ADD CONSTRAINT `client_details_ibfk_1` 
  FOREIGN KEY (`client_id`) 
  REFERENCES `clients` (`id`) 
  ON DELETE CASCADE;

-- family_members foreign key
ALTER TABLE `family_members`
  ADD CONSTRAINT `family_members_ibfk_1` 
  FOREIGN KEY (`client_id`) 
  REFERENCES `clients` (`id`) 
  ON DELETE CASCADE;

-- documents foreign key
ALTER TABLE `documents`
  ADD CONSTRAINT `documents_ibfk_1` 
  FOREIGN KEY (`client_id`) 
  REFERENCES `clients` (`id`) 
  ON DELETE CASCADE;

-- stages foreign key
ALTER TABLE `stages`
  ADD CONSTRAINT `stages_ibfk_1` 
  FOREIGN KEY (`client_id`) 
  REFERENCES `clients` (`id`) 
  ON DELETE CASCADE;

-- client_statements foreign key
ALTER TABLE `client_statements`
  ADD CONSTRAINT `client_statements_ibfk_1` 
  FOREIGN KEY (`client_id`) 
  REFERENCES `clients` (`id`) 
  ON DELETE CASCADE;

-- client_users foreign key
ALTER TABLE `client_users`
  ADD CONSTRAINT `client_users_ibfk_1` 
  FOREIGN KEY (`client_id`) 
  REFERENCES `clients` (`id`) 
  ON DELETE CASCADE;

-- =====================================================
-- 3. FIX CLIENT_DETAILS DATA ISSUE
-- =====================================================

-- Your client_details has id=0 and client_id=0, which is wrong
-- Delete the broken record
DELETE FROM `client_details` WHERE `id` = 0 AND `client_id` = 0;

-- Insert correct record for client id=1
INSERT INTO `client_details` (`client_id`, `full_name`, `birth_date`, `national_passport_number`, `nationality`, `residence_place`) 
VALUES 
(1, 'zikou bikou', '1999-12-12', '121115897411212112544877', 'جزاءري', '')
ON DUPLICATE KEY UPDATE full_name = full_name;

-- =====================================================
-- 4. CREATE 60 STAGES FOR EXISTING CLIENT
-- =====================================================

-- Delete any incomplete stages for client 1
DELETE FROM `stages` WHERE `client_id` = 1;

-- Create all 60 stages from templates for client 1
INSERT INTO `stages` 
  (`client_id`, `stage_name`, `stage_name_en`, `stage_order`, `is_completed`, `is_current`, `is_active`, `show_details`)
SELECT 
  1, 
  `stage_name`, 
  `stage_name_en`, 
  `stage_order`, 
  0, 
  0, 
  `is_active`, 
  1
FROM `stage_templates`
ORDER BY `stage_order`;

-- =====================================================
-- VERIFICATION QUERIES
-- =====================================================

-- Check that 60 stages were created for client 1
SELECT COUNT(*) as total_stages FROM `stages` WHERE `client_id` = 1;
-- Should return: 60

-- Check stage templates
SELECT COUNT(*) as total_templates FROM `stage_templates`;
-- Should return: 60

-- Check client_details is fixed
SELECT * FROM `client_details` WHERE `client_id` = 1;
-- Should show correct data with id > 0

-- =====================================================
-- COMPLETED!
-- =====================================================
-- All constraints added
-- Client data fixed
-- 60 stages created for existing client
-- System ready for use
-- =====================================================
