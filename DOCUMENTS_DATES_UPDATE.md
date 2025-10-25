# تحديث تواريخ الوثائق
# Documents Dates Update

## 📋 الهدف / Objective

إضافة وعرض تاريخين للوثائق:
1. **تاريخ الإرسال من العميل** (`sent_date`) - التاريخ الذي أرسل فيه العميل الوثيقة
2. **تاريخ الإدخال في النظام** (`entry_date`) - التاريخ الذي أدخل فيه الأدمن الوثيقة

---

## ✅ التعديلات المنفذة / Changes Made

### 1. جانب الأدمن / Admin Side

#### ملف: `admin/documents.php`

**الوضع الحالي:**
- ✅ يوجد بالفعل حقول `sent_date` و `entry_date` في الفورم
- ✅ يتم حفظهما في قاعدة البيانات
- ✅ يمكن تعديلهما

**النموذج موجود:**
```php
// عند إضافة وثيقة جديدة
<label>تاريخ الإرسال من العميل</label>
<input type="date" name="sent_date">

<label>تاريخ الإدخال في النظام</label>
<input type="date" name="entry_date" value="<?= date('Y-m-d') ?>">
```

---

### 2. جانب العميل / Client Side

#### ملف: `client/client_details_full.php`

**قبل التعديل:**
```php
<div class="document-name">اسم الوثيقة</div>
<div class="document-date">15-01-2024</div> <!-- فقط created_at -->
```

**بعد التعديل:**
```php
<div class="document-name">اسم الوثيقة</div>

<!-- تاريخ الإرسال من العميل -->
<?php if ($document['sent_date']): ?>
    <div class="document-meta">
        <span class="meta-icon">📤</span>
        <span class="meta-label">Sent:</span>
        <span class="meta-value">15-01-2024</span>
    </div>
<?php endif; ?>

<!-- تاريخ الإدخال في النظام -->
<?php if ($document['entry_date']): ?>
    <div class="document-meta">
        <span class="meta-icon">📋</span>
        <span class="meta-label">Entered:</span>
        <span class="meta-value">20-01-2024</span>
    </div>
<?php endif; ?>
```

---

## 🎨 التصميم / Design

### CSS المضاف:
```css
.document-meta {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    color: #666;
    margin-top: 5px;
}

.meta-icon {
    font-size: 12px;
}

.meta-label {
    color: #888;
    font-weight: 500;
}

.meta-value {
    color: #333;
    font-weight: 600;
}
```

---

## 🗄️ قاعدة البيانات / Database

### التحقق من وجود الحقول:

```sql
SHOW COLUMNS FROM documents;
```

**إذا لم تكن الحقول موجودة، شغّل:**
```sql
ALTER TABLE documents 
ADD COLUMN IF NOT EXISTS sent_date DATE NULL;

ALTER TABLE documents 
ADD COLUMN IF NOT EXISTS entry_date DATE NULL;
```

**أو استخدم الملف:** `sql/add_documents_dates.sql`

---

## 🧪 الاختبار / Testing

### 1. في Admin Panel:

1. افتح: `admin/documents.php?id=1`
2. اضغط "➕ إضافة وثيقة جديدة"
3. املأ البيانات:
   - اسم الوثيقة بالعربي: "جواز السفر"
   - اسم الوثيقة بالإنجليزي: "Passport"
   - **تاريخ الإرسال من العميل:** `2024-01-15`
   - **تاريخ الإدخال في النظام:** `2024-01-20` (يتعين تلقائياً على اليوم)
4. ارفع ملف PDF
5. احفظ

### 2. في Client Portal:

1. افتح: `client/client_details_full.php?client_id=1`
2. انزل إلى قسم "Personal Documents"
3. يجب أن ترى:

```
┌─────────────────────────┐
│  [PDF]                  │
│  جواز السفر             │
│  📤 Sent: 15-01-2024    │
│  📋 Entered: 20-01-2024 │
└─────────────────────────┘
```

---

## 📊 مثال مرئي / Visual Example

### قبل التعديل:
```
┌──────────────────┐
│  [PDF]           │
│  جواز السفر      │
│  20-01-2024      │  ← فقط تاريخ الإنشاء
└──────────────────┘
```

### بعد التعديل:
```
┌──────────────────────┐
│  [PDF]               │
│  جواز السفر          │
│  📤 Sent: 15-01-2024 │  ← تاريخ الإرسال
│  📋 Entered: 20-01-2024 │  ← تاريخ الإدخال
└──────────────────────┘
```

---

## 💡 ملاحظات / Notes

### متى تظهر التواريخ؟

1. **تاريخ الإرسال (Sent):**
   - يظهر فقط إذا قام الأدمن بإدخاله
   - إذا فارغ، لن يظهر

2. **تاريخ الإدخال (Entered):**
   - يظهر فقط إذا قام الأدمن بإدخاله
   - يتعين تلقائياً على تاريخ اليوم عند إضافة وثيقة
   - إذا فارغ، لن يظهر

### مرونة النظام:

- ✅ يمكن ترك الحقول فارغة
- ✅ يمكن ملء حقل واحد فقط
- ✅ يمكن ملء الحقلين معاً
- ✅ يمكن تعديلهما لاحقاً

---

## 🔄 تعديل وثيقة موجودة / Edit Existing Document

### في Admin Panel:

1. افتح: `admin/documents.php?id=1`
2. اضغط على الوثيقة التي تريد تعديلها
3. اضغط "✏️ تعديل"
4. عدّل التواريخ:
   - **تاريخ الإرسال من العميل:** يمكن تغييره
   - **تاريخ الإدخال في النظام:** يمكن تغييره
5. احفظ

التغييرات ستظهر مباشرة في جانب العميل!

---

## 📁 الملفات المعدلة / Modified Files

1. ✅ `client/client_details_full.php`
   - تحديث عرض الوثائق
   - إضافة CSS للتواريخ
   - عرض `sent_date` و `entry_date`

2. ✅ `sql/add_documents_dates.sql`
   - سكريبت SQL لإضافة الحقول (إذا لم تكن موجودة)

3. ✅ `DOCUMENTS_DATES_UPDATE.md`
   - توثيق كامل

---

## ✅ الخلاصة / Summary

### ما تم تنفيذه:
- ✅ عرض تاريخ الإرسال من العميل في جانب العميل
- ✅ عرض تاريخ الإدخال في النظام في جانب العميل
- ✅ تصميم جميل ومنظم للتواريخ
- ✅ مرونة في عرض التواريخ (تظهر فقط إذا موجودة)

### جانب الأدمن:
- ✅ موجود مسبقاً ويعمل بشكل صحيح
- ✅ يمكن إدخال التواريخ عند إضافة وثيقة
- ✅ يمكن تعديل التواريخ لاحقاً

### جانب العميل:
- ✅ يعرض التواريخ بشكل واضح
- ✅ تصميم احترافي مع أيقونات
- ✅ يعمل على جميع الأجهزة (responsive)

**كل شيء جاهز للاستخدام!** 🎉
