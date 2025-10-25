-- ============================================
-- احفظ هذا فقط! (JUST RUN THIS!)
-- ============================================

-- الخطوة 1: تغيير نوع حقل result (السبب الرئيسي!)
-- Step 1: Change result field type (MAIN CAUSE!)
ALTER TABLE clients 
MODIFY COLUMN result VARCHAR(50) NULL;

-- الخطوة 2: تغيير نوع حقل final_decision_date
-- Step 2: Change final_decision_date field type
ALTER TABLE clients 
MODIFY COLUMN final_decision_date VARCHAR(100) NULL;

-- تم! الآن جرب الحفظ في Admin Panel
-- Done! Now try saving in Admin Panel
