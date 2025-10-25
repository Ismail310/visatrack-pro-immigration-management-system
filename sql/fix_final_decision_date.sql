-- ============================================
-- تحويل حقل final_decision_date إلى نص
-- Convert final_decision_date to VARCHAR
-- ============================================

-- IMPORTANT: هذا التغيير ضروري للسماح بإدخال نصوص مثل "لا يوجد" أو "قريباً"
-- This change is necessary to allow text input like "Not Available" or "Soon"

-- 1. التحقق من البيانات الحالية / Check current data
SELECT 
    id,
    file_name,
    final_decision_date,
    result
FROM clients
WHERE final_decision_date IS NOT NULL
LIMIT 10;

-- 2. تغيير نوع الحقل من DATE إلى VARCHAR(100)
-- Change field type from DATE to VARCHAR(100)
ALTER TABLE clients 
MODIFY COLUMN final_decision_date VARCHAR(100) NULL;

-- 3. التحقق من التغيير / Verify the change
DESCRIBE clients;

-- يجب أن ترى final_decision_date الآن من نوع varchar(100)
-- You should see final_decision_date is now varchar(100)

-- ============================================
-- ملاحظات / Notes
-- ============================================
-- - البيانات الموجودة (التواريخ) ستبقى كما هي
--   Existing data (dates) will remain unchanged
-- 
-- - الآن يمكنك كتابة:
--   Now you can write:
--   - تاريخ: "2024-01-15"
--   - نص: "لا يوجد", "قريباً", "Not Available"
--
-- - في جانب العميل، سيتم التحقق:
--   On client side, it will check:
--   - إذا كان تاريخ صحيح → عرضه منسقاً
--     If valid date → display formatted
--   - إذا كان نص → عرضه كما هو
--     If text → display as is
-- ============================================
