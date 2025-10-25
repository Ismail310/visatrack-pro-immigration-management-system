-- ============================================
-- تحديث البيانات القديمة للحالات الجديدة
-- Update Old Data to New Status Values
-- ============================================

-- التحقق من القيم الموجودة حالياً
-- Check current values
SELECT 
    result,
    COUNT(*) as count
FROM clients
GROUP BY result;

SELECT 
    file_status,
    COUNT(*) as count
FROM clients
GROUP BY file_status;

-- ============================================
-- تحديث النتائج القديمة / Update Old Results
-- ============================================

-- تحويل "accepted" إلى "completed"
-- Convert "accepted" to "completed"
UPDATE clients 
SET result = 'completed' 
WHERE result = 'accepted';

-- تحويل "info_missing" إلى "pending"
-- Convert "info_missing" to "pending"
UPDATE clients 
SET result = 'pending' 
WHERE result = 'info_missing';

-- ============================================
-- التحقق بعد التحديث / Verify After Update
-- ============================================

SELECT 
    result,
    COUNT(*) as count
FROM clients
GROUP BY result;

-- يجب أن ترى فقط هذه القيم:
-- You should only see these values:
-- - processing
-- - pending
-- - completed
-- - rejected

-- ============================================
-- تحديث اختياري: إضافة "معلق" للملفات القديمة
-- Optional: Add "pending" status to old files
-- ============================================

-- إذا كانت لديك ملفات قديمة بدون نتيجة وتريد تعيينها كـ "معلق"
-- If you have old files without result and want to set them as "pending"
UPDATE clients 
SET result = 'pending' 
WHERE result IS NULL OR result = '';

-- ============================================
-- ملاحظات / Notes
-- ============================================
-- القيم الجديدة للنتيجة / New result values:
-- - processing (جاري المراجعة)
-- - pending (معلق)
-- - completed (مكتمل)
-- - rejected (مرفوض)
--
-- القيم القديمة التي تم استبدالها / Old values replaced:
-- - accepted → completed
-- - info_missing → pending
-- ============================================
