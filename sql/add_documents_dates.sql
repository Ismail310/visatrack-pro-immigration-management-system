-- ============================================
-- إضافة حقول التواريخ لجدول الوثائق
-- Add Date Fields to Documents Table
-- ============================================

-- التحقق من الحقول الموجودة
-- Check existing columns
SHOW COLUMNS FROM documents;

-- إضافة حقل تاريخ الإرسال من العميل (إذا لم يكن موجوداً)
-- Add sent_date field (if not exists)
ALTER TABLE documents 
ADD COLUMN IF NOT EXISTS sent_date DATE NULL COMMENT 'تاريخ إرسال الوثيقة من العميل';

-- إضافة حقل تاريخ الإدخال في النظام (إذا لم يكن موجوداً)
-- Add entry_date field (if not exists)
ALTER TABLE documents 
ADD COLUMN IF NOT EXISTS entry_date DATE NULL COMMENT 'تاريخ إدخال الوثيقة في النظام';

-- التحقق من التغييرات
-- Verify changes
DESCRIBE documents;

-- يجب أن ترى:
-- You should see:
-- sent_date  | date | YES
-- entry_date | date | YES

-- ============================================
-- ملاحظات / Notes
-- ============================================
-- sent_date: التاريخ الذي أرسل فيه العميل الوثيقة
-- entry_date: التاريخ الذي أدخل فيه الأدمن الوثيقة في النظام
-- 
-- في جانب العميل، ستظهر هذه التواريخ بجانب كل وثيقة
-- On client side, these dates will appear next to each document
-- ============================================
