-- ========================================
-- STAGES REDESIGN MIGRATION SCRIPT
-- Date: 2025-10-23
-- ========================================
-- This script adds new columns to the stages table
-- for the redesigned stages system
-- ========================================

-- Add new columns to stages table
-- Note: Run this only once. If columns exist, this will error (which is safe to ignore)

ALTER TABLE stages 
ADD COLUMN stage_status VARCHAR(50) DEFAULT 'pending' 
    COMMENT 'Values: under_review, pending, rejected, completed' AFTER is_current;

ALTER TABLE stages 
ADD COLUMN completion_date_text VARCHAR(100) NULL 
    COMMENT 'Manual text input for completion date' AFTER completed_date;

ALTER TABLE stages 
ADD COLUMN show_asylum_actions TINYINT(1) DEFAULT 1 
    COMMENT 'Show asylum seeker actions to client' AFTER asylum_seeker_actions;

ALTER TABLE stages 
ADD COLUMN show_lawyer_actions TINYINT(1) DEFAULT 1 
    COMMENT 'Show lawyer actions to client' AFTER lawyer_actions;

ALTER TABLE stages 
ADD COLUMN show_notes TINYINT(1) DEFAULT 1 
    COMMENT 'Show admin notes to client' AFTER show_lawyer_actions;

ALTER TABLE stages 
ADD COLUMN payment_entity VARCHAR(255) NULL 
    COMMENT 'Payment entity (for stage 41)' AFTER show_notes;

ALTER TABLE stages 
ADD COLUMN required_amount VARCHAR(100) NULL 
    COMMENT 'Required amount (for stage 41)' AFTER payment_entity;

-- Update existing records: Set stage_status based on is_completed
UPDATE stages 
SET stage_status = CASE 
    WHEN is_completed = 1 THEN 'completed'
    WHEN is_current = 1 THEN 'under_review'
    ELSE 'pending'
END
WHERE stage_status = 'pending';

-- Verify the changes
SELECT 'Migration completed successfully!' as status;
SELECT COUNT(*) as total_stages FROM stages;
SELECT stage_status, COUNT(*) as count FROM stages GROUP BY stage_status;

-- Show sample of updated records
SELECT id, client_id, stage_order, stage_name, is_active, stage_status, 
       show_asylum_actions, show_lawyer_actions, show_notes
FROM stages 
LIMIT 10;
