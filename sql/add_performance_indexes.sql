-- ============================================
-- PERFORMANCE OPTIMIZATION INDEXES
-- Immigration Case Management System
-- ============================================
-- Purpose: Add missing indexes to improve query performance
-- Estimated improvement: 10-100x faster queries on large datasets
-- ============================================

-- ============================================
-- 1. FAMILY MEMBERS TABLE
-- ============================================
-- Add index on client_id (foreign key)
-- This speeds up queries like: SELECT * FROM family_members WHERE client_id = ?

ALTER TABLE family_members 
ADD INDEX idx_client_id (client_id);

-- ============================================
-- 2. CLIENT DETAILS TABLE
-- ============================================
-- Add index on client_id (foreign key)
-- This speeds up JOIN operations with clients table

ALTER TABLE client_details 
ADD INDEX idx_client_id (client_id);

-- ============================================
-- 3. STAGES TABLE
-- ============================================
-- Add index on client_id (foreign key)
-- This speeds up queries like: SELECT * FROM stages WHERE client_id = ?

ALTER TABLE stages 
ADD INDEX idx_client_id (client_id);

-- Add composite index for common query patterns
-- This speeds up queries like: SELECT * FROM stages WHERE client_id = ? AND is_current = 1

ALTER TABLE stages 
ADD INDEX idx_client_current (client_id, is_current);

-- Add composite index for stage ordering
-- This speeds up queries like: SELECT * FROM stages WHERE client_id = ? ORDER BY stage_order

ALTER TABLE stages 
ADD INDEX idx_client_order (client_id, stage_order);

-- ============================================
-- 4. DOCUMENTS TABLE
-- ============================================
-- Add index on client_id (foreign key)
-- This speeds up queries like: SELECT * FROM documents WHERE client_id = ?

ALTER TABLE documents 
ADD INDEX idx_client_id (client_id);

-- ============================================
-- 5. FAMILY MEMBER DOCUMENTS TABLE
-- ============================================
-- Add index on family_member_id (foreign key)
-- This speeds up queries like: SELECT * FROM family_member_documents WHERE family_member_id = ?

ALTER TABLE family_member_documents 
ADD INDEX idx_family_member_id (family_member_id);

-- ============================================
-- 6. CLIENT STATEMENTS TABLE
-- ============================================
-- Add index on client_id (foreign key)
-- This speeds up queries like: SELECT * FROM client_statements WHERE client_id = ?

ALTER TABLE client_statements 
ADD INDEX idx_client_id (client_id);

-- ============================================
-- 7. CLIENTS TABLE (Additional Indexes)
-- ============================================
-- Add index on tracking_number for faster lookups
-- This speeds up queries like: SELECT * FROM clients WHERE tracking_number = ?

ALTER TABLE clients 
ADD INDEX idx_tracking_number (tracking_number);

-- Add index on result for faster filtering
-- This speeds up queries like: SELECT * FROM clients WHERE result = 'accepted'

ALTER TABLE clients 
ADD INDEX idx_result (result);

-- Add index on file_status for faster filtering
-- This speeds up queries like: SELECT * FROM clients WHERE file_status = 'processing'

ALTER TABLE clients 
ADD INDEX idx_file_status (file_status);

-- ============================================
-- VERIFY INDEXES WERE CREATED
-- ============================================

-- Show all indexes for family_members
SHOW INDEX FROM family_members;

-- Show all indexes for client_details
SHOW INDEX FROM client_details;

-- Show all indexes for stages
SHOW INDEX FROM stages;

-- Show all indexes for documents
SHOW INDEX FROM documents;

-- Show all indexes for clients
SHOW INDEX FROM clients;

-- ============================================
-- ANALYZE TABLES TO UPDATE INDEX STATISTICS
-- ============================================
-- This helps MySQL optimize query execution plans

ANALYZE TABLE clients;
ANALYZE TABLE client_details;
ANALYZE TABLE family_members;
ANALYZE TABLE stages;
ANALYZE TABLE documents;
ANALYZE TABLE family_member_documents;
ANALYZE TABLE client_statements;

-- ============================================
-- EXPECTED RESULTS
-- ============================================
-- After running this script, you should see:
-- 1. Each table has indexes on foreign key columns
-- 2. Composite indexes on frequently queried column combinations
-- 3. Faster query execution times (check with EXPLAIN)
--
-- Example: Test query performance before and after
-- EXPLAIN SELECT * FROM family_members WHERE client_id = 1;
-- 
-- Before: type=ALL, rows=1000 (full table scan)
-- After: type=ref, rows=5 (index lookup)
-- ============================================

-- ============================================
-- NOTES
-- ============================================
-- 1. If you see "Duplicate key name" errors, that's OK! It means indexes already exist
-- 2. Indexes improve SELECT speed but slightly slow INSERT/UPDATE
-- 3. For this application, SELECT is much more common, so worth it
-- 4. Monitor disk space - indexes take additional storage
-- 5. Run ANALYZE TABLE periodically to keep statistics updated
-- ============================================
