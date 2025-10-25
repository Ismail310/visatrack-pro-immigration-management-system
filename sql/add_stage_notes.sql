-- ========================================
-- ADD NOTES FIELD TO STAGES TABLE
-- Date: 2025-10-23
-- ========================================
-- This script adds a notes/observations field to stages table
-- ========================================

-- Add notes column to stages table
ALTER TABLE stages 
ADD COLUMN stage_notes TEXT NULL 
    COMMENT 'Admin notes/observations for this stage (الملاحظات)' 
    AFTER lawyer_actions;

-- Verify the change
SELECT 'Notes column added successfully!' as status;

-- Show columns
SHOW COLUMNS FROM stages LIKE '%notes%';
