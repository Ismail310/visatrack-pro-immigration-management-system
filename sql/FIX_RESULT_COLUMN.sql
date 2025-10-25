-- ============================================
-- إصلاح حقل result - السبب الحقيقي للمشكلة!
-- Fix result column - The Real Cause!
-- ============================================

-- المشكلة: حقل result له قيم محددة (ENUM أو قديمة)
-- Problem: result field has predefined values (ENUM or old values)

-- الحل 1: تحقق من نوع الحقل الحالي
-- Solution 1: Check current field type
SHOW COLUMNS FROM clients WHERE Field = 'result';

-- الحل 2: غيّر نوع الحقل إلى VARCHAR ليقبل أي قيمة
-- Solution 2: Change field type to VARCHAR to accept any value
ALTER TABLE clients 
MODIFY COLUMN result VARCHAR(50) NULL;

-- الحل 3: غيّر نوع final_decision_date أيضاً (إذا لم تقم بذلك)
-- Solution 3: Also change final_decision_date type (if you haven't)
ALTER TABLE clients 
MODIFY COLUMN final_decision_date VARCHAR(100) NULL;

-- التحقق من التغيير
-- Verify changes
SHOW COLUMNS FROM clients WHERE Field IN ('result', 'final_decision_date');

-- يجب أن ترى:
-- You should see:
-- result              | varchar(50)  | YES
-- final_decision_date | varchar(100) | YES

-- ============================================
-- اختبار بعد التغيير
-- Test after change
-- ============================================

-- اختبار 1: تحديث يدوي
UPDATE clients 
SET result = 'processing'
WHERE id = 1;

-- اختبار 2: التحقق
SELECT id, result, final_decision_date, notes, show_notes
FROM clients 
WHERE id = 1;

-- يجب أن ترى result = 'processing'
-- You should see result = 'processing'
