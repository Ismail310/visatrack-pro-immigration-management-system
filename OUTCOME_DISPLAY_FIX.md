# Outcome Display Fix - Information Missing

## Problem
When admin sets result to "نقص معلومة" (info_missing) in the admin panel, the outcome badge was not displaying anything on the client side. Only "Accept" (green) and "Reject" (red) were showing.

## Solution
Added support for the third outcome status "Information Missing" with orange color (#f39c12).

## Files Modified

### client/client_file_details.php

**1. Added CSS for Orange Badge (Line 191-194):**
```css
.outcome-info-missing {
    background: #f39c12;
    color: white;
}
```

**2. Added PHP Case for Info Missing (Line 736-738):**
```php
<?php elseif ($client['result'] == 'info_missing'): ?>
    <span class="outcome-badge outcome-info-missing">Information Missing</span>
<?php endif; ?>
```

## Complete Outcome Display Logic

### Admin Panel (Arabic):
- **مقبول** → `result = 'accepted'`
- **مرفوض** → `result = 'rejected'`
- **نقص معلومة** → `result = 'info_missing'`

### Client Side (English):
- **accepted** → 🟢 Green badge: "Accept"
- **rejected** → 🔴 Red badge: "Reject"
- **info_missing** → 🟠 Orange badge: "Information Missing"

## Visual Display

### When Admin Sets "نقص معلومة":

**Admin Panel:**
```
النتيجة: [نقص معلومة ▼]
```

**Client Side:**
```
Outcome: [Information Missing] ← Orange badge with white text
```

### Complete Outcome Comparison:

| Admin (Arabic) | Database Value | Client Display (English) | Badge Color |
|----------------|----------------|--------------------------|-------------|
| مقبول | accepted | Accept | Green (#27ae60) |
| مرفوض | rejected | Reject | Red (#e74c3c) |
| نقص معلومة | info_missing | Information Missing | Orange (#f39c12) |

## Additional Feature: Admin Notes

When result is "rejected" or "info_missing", admin can also show notes to the client:

**With Toggle ON (show_notes = 1):**
- **Rejected:** Red box with admin notes below the outcome badge
- **Info Missing:** Orange box with admin notes below the outcome badge

**Example:**
```
Outcome: [Information Missing] ← Orange badge

┌─────────────────────────────────────────────────┐
│ 🟠 ORANGE BOX                                   │
│ Please submit your updated passport document    │
│ and proof of residence.                         │
└─────────────────────────────────────────────────┘
```

## Testing Steps

1. **Go to Admin Panel:**
   - Navigate to `admin/view-client.php?id=X`
   - Click "✏️ تعديل"

2. **Set Info Missing:**
   - In "النتيجة" dropdown, select "نقص معلومة"
   - (Optional) Write a note in "ملاحظات"
   - (Optional) Toggle "إظهار للعميل" to show notes
   - Click "💾 حفظ التغييرات"

3. **Verify Client Side:**
   - Go to `client/client_file_details.php?client_id=X`
   - In the "Principal Applicant" section, verify:
     - ✅ "Outcome" row displays **orange badge** with "Information Missing"
     - ✅ If notes toggle was ON, an orange box appears with the notes

4. **Verify All Outcomes:**
   - Test with "مقبول" → Should show green "Accept" badge
   - Test with "مرفوض" → Should show red "Reject" badge  
   - Test with "نقص معلومة" → Should show orange "Information Missing" badge

## Summary
✅ Added orange outcome badge for "نقص معلومة" (info_missing)
✅ Displays "Information Missing" in English on client side
✅ Consistent with existing accepted/rejected badge styling
✅ Works with admin notes feature (orange box when notes are shown)
