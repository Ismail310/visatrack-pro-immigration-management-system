-- ============================================
-- الحل الكامل لمشكلة عدم حفظ النتيجة
-- Complete Fix for Result Not Saving Issue
-- ============================================

-- الخطوة 1: تغيير نوع حقل final_decision_date
-- Step 1: Change final_decision_date field type
ALTER TABLE clients 
MODIFY COLUMN final_decision_date VARCHAR(100) NULL;

-- الخطوة 2: التحقق من التغيير
-- Step 2: Verify the change
DESCRIBE clients;

-- الخطوة 3: اختبار الحفظ
-- Step 3: Test saving
-- جرب الآن الحفظ في Admin Panel
-- Try saving now in Admin Panel

-- ============================================
-- إذا لم يعمل، استخدم هذا الحل البديل
-- If it doesn't work, use this alternative
-- ============================================

-- حل بديل: تحديث يدوي لاختبار
-- Alternative: Manual update for testing
UPDATE clients 
SET 
    result = 'pending',
    final_decision_date = 'قريباً',
    notes = 'اختبار الملاحظات',
    show_notes = 1
WHERE id = 1;

-- التحقق من النتيجة
-- Verify result
SELECT 
    id,
    file_name,
    result,
    final_decision_date,
    notes,
    show_notes
FROM clients 
WHERE id = 1;
