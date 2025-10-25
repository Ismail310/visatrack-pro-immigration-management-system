# Stage 41 Payment Fields - Client Display
**Date:** 2025-10-23

## 📋 Overview

Stage 41 has two special payment-related fields that are **only displayed for stage 41** on the client side:
1. **جهة الدفع (Payment Entity)**
2. **المبلغ المطلوب (Required Amount)**

## ✨ Implementation

### Modified File: `client/stage-details.php`

#### Added PHP Variables (Line ~52):
```php
// Stage 41 special fields
$paymentEntity = !empty($stage['payment_entity']) ? $stage['payment_entity'] : '';
$requiredAmount = !empty($stage['required_amount']) ? $stage['required_amount'] : '';
```

#### Added Display Logic (After "Authorized by" field):
```php
<?php if ($stageOrder == 41): ?>
    <?php if (!empty($paymentEntity)): ?>
    <div class="info-row">
        <div class="info-label">جهة الدفع - Payment Entity</div>
        <div class="info-value"><?= htmlspecialchars($paymentEntity) ?></div>
    </div>
    <?php endif; ?>
    <?php if (!empty($requiredAmount)): ?>
    <div class="info-row">
        <div class="info-label">المبلغ المطلوب - Required Amount</div>
        <div class="info-value"><?= htmlspecialchars($requiredAmount) ?></div>
    </div>
    <?php endif; ?>
<?php endif; ?>
```

## 🎯 How It Works

### For Admin (`admin/stages.php`):
1. Edit Stage 41
2. Scroll to the bottom - you'll see special section: **💰 حقول خاصة بالمرحلة 41**
3. Fill in:
   - **Payment Entity** (e.g., "Immigration Office")
   - **Required Amount** (e.g., "$500 CAD")
4. Save

### For Client (`client/stage-details.php`):
1. When viewing **Stage 41 ONLY**, the client will see these fields **IF** admin filled them
2. They appear after "Authorized by" field
3. Format:
   ```
   Authorized by          Legal Advisor
   جهة الدفع - Payment Entity    Immigration Office
   المبلغ المطلوب - Required Amount    $500 CAD
   ```

### For Other Stages:
- These fields **DO NOT appear** for stages 1-40 or 42-60
- Only Stage 41 shows them

## 📊 Display Conditions

| Condition | Result |
|-----------|--------|
| Stage ≠ 41 | Fields hidden |
| Stage = 41 + Empty fields | Fields hidden |
| Stage = 41 + Payment Entity filled | Payment Entity shown |
| Stage = 41 + Required Amount filled | Required Amount shown |
| Stage = 41 + Both filled | Both fields shown |

## 🎨 Visual Example

### Stage 41 Display:
```
┌─────────────────────────────────────────┐
│ Responsible Authority        Syria      │
│ Stage                       Completed   │
│ Stage Status                Progress    │
│ Internal Reference Number   44978987    │
│ Temporary Tracking Number   55555w      │
│ Start Date                  12/12/2024  │
│ Completion Date             15-01-2025  │
│ Authorized by               Legal Advisor│
│ جهة الدفع - Payment Entity   IRCC Office│
│ المبلغ المطلوب - Required Amount  $500 CAD│
└─────────────────────────────────────────┘
```

### Other Stages (1-40, 42-60):
```
┌─────────────────────────────────────────┐
│ Responsible Authority        Syria      │
│ Stage                       Completed   │
│ Stage Status                Progress    │
│ Internal Reference Number   44978987    │
│ Temporary Tracking Number   55555w      │
│ Start Date                  12/12/2024  │
│ Completion Date             15-01-2025  │
│ Authorized by               Legal Advisor│
└─────────────────────────────────────────┘
(No payment fields shown)
```

## 🔧 Database Fields

These fields already exist in the `stages` table (added in `sql/stages_redesign_migration.sql`):

```sql
-- Stage 41 special fields
payment_entity VARCHAR(255) NULL COMMENT 'Payment entity (for stage 41)'
required_amount VARCHAR(100) NULL COMMENT 'Required amount (for stage 41)'
```

## ✅ Testing Checklist

- [x] Stage 41 shows payment fields when filled
- [x] Stage 41 hides payment fields when empty
- [x] Other stages (1-40, 42-60) never show payment fields
- [x] Fields display in correct horizontal format
- [x] Arabic and English labels displayed correctly
- [x] No errors when fields are empty

## 📝 Notes

- Fields only appear **IF** admin fills them in
- Empty fields = hidden (not displayed as blank)
- Bilingual labels (Arabic + English)
- Same styling as other info fields
- Fully responsive design

---

**Status:** ✅ Complete and Ready
**Last Updated:** 2025-10-23
