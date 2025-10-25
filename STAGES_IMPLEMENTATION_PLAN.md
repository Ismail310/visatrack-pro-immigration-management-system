# Stages Redesign - Implementation Plan

## Date: 2025-10-23

---

## 📋 Implementation Steps

### Step 1: Database Migration ✅
**File**: `sql/stages_redesign_migration.sql`

**Action Required**: Execute this SQL file in your database (phpMyAdmin or command line)

**New Columns Added**:
- `stage_status` - VARCHAR(50) - Values: under_review, pending, rejected, completed
- `completion_date_text` - VARCHAR(100) - Manual text input for completion date
- `show_asylum_actions` - TINYINT(1) - Show/hide asylum seeker actions
- `show_lawyer_actions` - TINYINT(1) - Show/hide lawyer actions  
- `show_notes` - TINYINT(1) - Show/hide admin notes
- `payment_entity` - VARCHAR(255) - For stage 41 only
- `required_amount` - VARCHAR(100) - For stage 41 only

---

### Step 2: Admin Side Modifications 🔄
**File**: `admin/stages.php`

#### Changes to Make:

1. **Update SQL Query** to handle new columns
2. **Add Status Color Logic**:
   - Disabled → `#b4b4b4` (Gray)
   - Under Review → `#3498db` (Blue)
   - Pending → `#f39c12` (Orange)
   - Rejected → `#e74c3c` (Red)
   - Completed (previous) → `#21385b` (Dark Blue)
   - Completed (current) → `#00b45d` (Green)

3. **Edit Modal Updates**:
   - Add 4 status radio buttons (under_review, pending, rejected, completed)
   - Change completion date to text input
   - Add show/hide toggles for actions
   - Add Stage 41 special fields (payment_entity, required_amount)

4. **Auto-Activation Logic**:
   - When stage marked as "completed"
   - Find next stage by order
   - Set next stage: is_active=1, stage_status='under_review'
   - Update current stage: stage_status='completed'

---

### Step 3: Client Side Modifications 🌐
**File**: `client/index.php`

#### Changes to Make:

1. **All Stages Display Gray** (`#b4b4b4`)
2. **Clickability Logic**:
   ```php
   $isClickable = ($stage['is_active'] == 1 && $stage['is_completed'] == 1) 
                  || ($stage['is_active'] == 1);
   ```

3. **CSS Updates**:
   ```css
   /* All stages gray */
   .stage-box { background: #b4b4b4; }
   
   /* Clickable stages */
   .stage-box.clickable {
       cursor: pointer;
   }
   .stage-box.clickable:hover {
       transform: translateY(-2px);
       box-shadow: 0 4px 12px rgba(0,0,0,0.2);
       background: #9ca3af;
   }
   
   /* Non-clickable stages */
   .stage-box.disabled {
       cursor: default;
       opacity: 0.6;
       pointer-events: none;
   }
   ```

4. **Check Icon Colors** (show progress):
   - Completed → Green check ✓
   - Current → Blue spinning ⟳
   - Not started → Gray circle ○

---

## 🎨 Color Reference

### Admin Side:
| State | Color | Hex Code |
|-------|-------|----------|
| Disabled | Gray | `#b4b4b4` |
| Under Review | Blue | `#3498db` |
| Pending | Orange | `#f39c12` |
| Rejected | Red | `#e74c3c` |
| Completed (previous) | Dark Blue | `#21385b` |
| Completed (current) | Green | `#00b45d` |

### Client Side:
| State | Color | Hex Code |
|-------|-------|----------|
| ALL Stages | Gray | `#b4b4b4` |
| Hover (clickable) | Light Gray | `#9ca3af` |

---

## 🔄 Workflow Example

### Scenario: Admin Processes Stage 1

1. **Admin enables Stage 1**:
   - Sets `is_active = 1`
   - Sets `stage_status = 'under_review'`
   - Box color → Blue (`#3498db`)

2. **Client sees**:
   - Stage 1: Gray box, clickable
   - Check icon: Blue spinning

3. **Admin marks Stage 1 as completed**:
   - Sets `stage_status = 'completed'`
   - Stage 1 color → Dark Blue (`#21385b`)
   - **Auto-activates Stage 2**:
     - Stage 2: `is_active = 1`, `stage_status = 'under_review'`
     - Stage 2 color → Blue (`#3498db`)

4. **Client sees**:
   - Stage 1: Gray box, clickable, green check ✓
   - Stage 2: Gray box, clickable, blue spinning ⟳

---

## 📝 Testing Checklist

- [ ] Run database migration successfully
- [ ] Admin can enable/disable stages
- [ ] Admin can set status (under_review, pending, rejected, completed)
- [ ] Colors change correctly on admin side
- [ ] Auto-activation works when marking stage as completed
- [ ] Completion date accepts manual text input
- [ ] Show/hide toggles work for actions
- [ ] Stage 41 shows payment fields
- [ ] Client side: All stages display gray
- [ ] Client side: Only enabled stages are clickable
- [ ] Client side: Hover effect works on clickable stages
- [ ] Client side: Disabled stages are not clickable

---

## ⚠️ Important Notes

1. **Database Migration**: Must be run FIRST before code changes
2. **Backup**: Create database backup before running migration
3. **Testing**: Test on local environment before deploying to production
4. **Data Migration**: Existing stages will get default values for new columns

---

## 🚀 Deployment Order

1. ✅ Execute `sql/stages_redesign_migration.sql`
2. ✅ Update `admin/stages.php`
3. ✅ Update `client/index.php`
4. ✅ Test all functionality
5. ✅ Deploy to production

---

**Status**: Ready for implementation
**Priority**: HIGH
**Estimated Time**: 2-3 hours for coding + testing

