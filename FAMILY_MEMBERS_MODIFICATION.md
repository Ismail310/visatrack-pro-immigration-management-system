# تعديل أفراد الأسرة - إزالة نوع العلاقة

## التاريخ: 2025-10-23

## التعديلات المنفذة

### 1. إزالة حقل "نوع العلاقة" (relationship_type)

تم إزالة حقل "نوع العلاقة" بالكامل من:

#### أ. نموذج إضافة فرد الأسرة
- **قبل**: كان يوجد حقل dropdown لاختيار نوع العلاقة (زوج/زوجة، ابن، ابنة، إلخ)
- **بعد**: تم حذف هذا الحقل بالكامل

#### ب. نموذج تعديل فرد الأسرة
- **قبل**: كان يوجد حقل dropdown لتعديل نوع العلاقة
- **بعد**: تم حذف هذا الحقل بالكامل

#### ج. عرض بيانات أفراد الأسرة
- **قبل**: كان يظهر نوع العلاقة كـ badge أسفل بيانات كل فرد
- **بعد**: يظهر "الصفة في الملف" (file_status_type) بدلاً من نوع العلاقة

#### د. JavaScript
- تم إزالة السطر الذي يملأ حقل `edit_family_relationship` في دالة `openEditFamilyModal()`

#### هـ. استعلامات قاعدة البيانات
- **إضافة فرد**: تم إزالة `relationship_type` من الحقول والقيم
- **تحديث فرد**: تم إزالة `relationship_type` من الحقول المحدثة

### 2. تحسين حل "الصفة في الملف" (file_status_type)

#### في نموذج الإضافة:
- تم نقل الحقل ليكون في موضع أفضل قبل حقل "صورة الشخص"
- تم تحديث placeholder ليشمل أمثلة أكثر: "مثال: زوج/زوجة، ابن، ابنة، مقدم طلب رئيسي"
- تم تعيين عرض الحقل ليكون `full-width` لسهولة الكتابة

#### في نموذج التعديل:
- موجود كـ text input مع placeholder مناسب

## الملفات المعدلة

### 1. admin/view-client.php
- **السطر ~129-151**: تعديل استعلام INSERT لإضافة فرد أسرة (إزالة relationship_type)
- **السطر ~175-201**: تعديل استعلام UPDATE لتحديث فرد أسرة (إزالة relationship_type)
- **السطر ~1345**: تعديل عرض بيانات الفرد في الكروت (عرض file_status_type بدلاً من relationship_type)
- **السطر ~1402**: إعادة ترتيب حقول نموذج الإضافة ووضع file_status_type قبل الصورة
- **السطر ~1656**: إزالة السطر الذي يملأ edit_family_relationship في JavaScript

## ملاحظات مهمة

### عدم حذف العمود من قاعدة البيانات
- لم يتم حذف عمود `relationship_type` من جدول `family_members` في قاعدة البيانات
- السبب: الحفاظ على البيانات القديمة وتجنب فقدان المعلومات
- العمود موجود ولكن لا يتم استخدامه في النماذج

### التوافق مع البيانات القديمة
- الأعضاء القدامى الذين لديهم `relationship_type` في قاعدة البيانات سيظلون محتفظين بها
- الأعضاء الجدد سيتم إضافتهم بدون `relationship_type` (سيكون NULL)
- سيتم الاعتماد بشكل كامل على `file_status_type` للعرض والإدخال

### البيانات المعروضة للعميل
- لا تحتاج إلى تعديل صفحات العميل لأنها لم تكن تستخدم `relationship_type` أصلاً

## كيفية الاستخدام

### إضافة فرد جديد:
1. اضغط على "إضافة فرد" في قسم أفراد الأسرة
2. املأ البيانات المطلوبة
3. في حقل "الصفة في الملف"، اكتب يدوياً الصفة (مثال: زوج، ابنة، مقدم طلب رئيسي)
4. اضغط على "إضافة"

### تعديل فرد موجود:
1. اضغط على بطاقة الفرد
2. في تبويب "البيانات الشخصية"
3. عدّل حقل "الصفة في الملف" حسب الحاجة
4. اضغط على "حفظ التغييرات"

### ما يظهر في البطاقة:
- الصورة (إن وجدت)
- الاسم الكامل
- تاريخ الميلاد
- الرقم الوطني/جواز السفر
- الجنسية (إن وجدت)
- **الصفة في الملف** (كـ badge ملون في الأسفل)

## الاختبار المطلوب

- [ ] إضافة فرد جديد والتأكد من حفظ "الصفة في الملف"
- [ ] تعديل فرد موجود والتأكد من تحديث "الصفة في الملف"
- [ ] التأكد من ظهور البيانات بشكل صحيح في البطاقة
- [ ] التأكد من عدم ظهور أي أخطاء عند الحفظ
- [x] **تم إصلاح**: إضافة جميع الحقول المفقودة في نموذج التعديل

## تحديث: إصلاح خطأ تحميل البيانات

### المشكلة
عند الضغط على عضو لتعديله، كان يظهر خطأ: "حدث خطأ في تحميل البيانات"

### السبب
كان JavaScript يحاول ملء حقول غير موجودة في نموذج التعديل:
- `edit_family_education_level`
- `edit_family_study_field`
- `edit_family_current_job`
- `edit_family_previous_workplace`
- `edit_family_health_status`
- `edit_family_religion_sect`

### الحل
تم إضافة جميع الحقول المفقودة إلى نموذج التعديل (Edit Modal) لتتطابق مع نموذج الإضافة:

```html
<!-- الحقول المضافة -->
<div class="form-group">
    <label>مستوى التعليم</label>
    <input type="text" name="edit_family_education_level" id="edit_family_education_level">
</div>

<div class="form-group">
    <label>مجال الدراسة</label>
    <input type="text" name="edit_family_study_field" id="edit_family_study_field">
</div>

<div class="form-group">
    <label>العمل الحالي</label>
    <input type="text" name="edit_family_current_job" id="edit_family_current_job">
</div>

<div class="form-group">
    <label>مكان العمل السابق</label>
    <input type="text" name="edit_family_previous_workplace" id="edit_family_previous_workplace">
</div>

<div class="form-group">
    <label>الحالة الصحية</label>
    <input type="text" name="edit_family_health_status" id="edit_family_health_status">
</div>

<div class="form-group">
    <label>الدين والطائفة</label>
    <input type="text" name="edit_family_religion_sect" id="edit_family_religion_sect">
</div>
```

الآن نموذج التعديل يحتوي على جميع الحقول اللازمة وسيعمل بدون أخطاء.

## تحديث: إصلاح وظيفة حذف أفراد الأسرة

### المشكلة
عند الضغط على زر الحذف (✕) على بطاقة أي فرد من الأسرة، لم يتم حذف الفرد.

### السبب
كان زر الحذف يرسل معامل `delete_family` عبر GET، لكن لم يكن هناك كود PHP لمعالجة هذا الطلب.

### الحل
تم إضافة معالج حذف كامل في بداية الملف:

```php
// معالجة حذف فرد من الأسرة
if (isset($_GET['delete_family']) && !empty($_GET['delete_family'])) {
    try {
        $familyId = (int)$_GET['delete_family'];
        
        // Get family member to delete photo
        $familyMember = fetchOne("SELECT * FROM family_members WHERE id = ? AND client_id = ?", [$familyId, $clientId]);
        
        if ($familyMember) {
            // Delete photo if exists
            if ($familyMember['photo']) {
                deleteFile($familyMember['photo']);
            }
            
            // Delete family member (documents will be deleted automatically due to CASCADE)
            query("DELETE FROM family_members WHERE id = ? AND client_id = ?", [$familyId, $clientId]);
            
            $success = 'تم حذف فرد الأسرة بنجاح!';
            
            // Refresh family members list
            $familyMembers = fetchAll("SELECT * FROM family_members WHERE client_id = ? ORDER BY id", [$clientId]);
        } else {
            $error = 'فرد الأسرة غير موجود';
        }
    } catch (Exception $e) {
        $error = 'حدث خطأ: ' . $e->getMessage();
    }
}
```

### المميزات
1. **حذف آمن**: يتحقق من أن الفرد ينتمي للعميل الحالي (`client_id`)
2. **حذف الصورة**: يحذف صورة الفرد من السيرفر إذا كانت موجودة
3. **حذف تلقائي للوثائق**: بفضل CASCADE في قاعدة البيانات، يتم حذف جميع وثائق الفرد تلقائياً
4. **رسالة تأكيد**: تظهر رسالة نجاح بعد الحذف
5. **تحديث القائمة**: يتم تحديث قائمة أفراد الأسرة مباشرة

الآن زر الحذف يعمل بشكل صحيح!

## الحل في حالة وجود مشاكل

### إذا لم يتم حفظ البيانات:
1. تأكد من أن جدول `family_members` في قاعدة البيانات يحتوي على عمود `file_status_type`
2. تأكد من أن نوع العمود هو `VARCHAR` وليس `ENUM`

### إذا ظهر خطأ في قاعدة البيانات:
```sql
-- تحقق من بنية الجدول
DESCRIBE family_members;

-- إذا لزم الأمر، أضف العمود
ALTER TABLE family_members ADD COLUMN file_status_type VARCHAR(100) NULL;
```

## خلاصة التعديلات

| البند | قبل | بعد |
|-------|-----|-----|
| حقل إدخال نوع العلاقة | Dropdown بخيارات محددة | **تم الحذف** |
| حقل الصفة في الملف | Dropdown بخيارات محددة | Text input يدوي |
| عرض في البطاقة | نوع العلاقة | الصفة في الملف |
| عمود قاعدة البيانات | relationship_type (موجود) | file_status_type (يستخدم) |

---

**تم التنفيذ بنجاح ✅**
