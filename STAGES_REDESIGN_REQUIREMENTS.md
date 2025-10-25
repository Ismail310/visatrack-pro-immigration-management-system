# Stages System Redesign - Requirements

## Date: 2025-10-23

## Overview
Complete redesign of the stages (المراحل) system for both admin and client sides with new color scheme, status system, and automatic progression.

---

## 🎨 Design Requirements

### 1. Default Stage Box Color
- **All stages default to**: `#b4b4b4` (Gray)
- This applies to inactive/disabled stages

### 2. Enable/Disable Functionality
When clicking on a stage box, show two options:
- ✅ **Enable (تفعيل)**
- ❌ **Disable (تعطيل)**

### 3. When Stage is Enabled
- **Box color changes to**: `#00b45d` (Green)
- **Box becomes clickable** (opens detail modal)
- **4 Mandatory status options appear**:
  1. 🔵 **Under Review (جارية المراجعة)** - Blue
  2. 🟠 **Pending (معلق)** - Orange  
  3. ❌ **Rejected (مرفوض)** - Red
  4. ✅ **Completed (مكتمل)** - Green

---

## 🔄 Automatic Stage Progression

### When a stage is marked as "Completed":
1. **Next stage is automatically activated**
2. **Previous stage** color changes to: `#21385b` (Dark Blue)
3. **Current stage** (newly activated) becomes: `#00b45d` (Green)

### Example Flow:
```
Stage 1: Completed → #21385b (Dark Blue)
Stage 2: Currently Active → #00b45d (Green) ← Auto-activated
Stage 3: Not yet active → #b4b4b4 (Gray)
```

---

## 📅 Completion Date Field

### Requirements:
- ✅ **Manual text input** (not calendar picker)
- Allows flexible date formats
- Can accept text like "قريباً" or "لا يوجد"
- Field type: `VARCHAR(100)` (not DATE)

---

## 📋 Required Actions Section

### Display 3 text boxes stacked vertically:
1. **Asylum Seeker Actions** (إجراءات طالب اللجوء)
2. **Lawyer Actions** (إجراءات المحامي)
3. **Notes** (ملاحظات)

### Each box has control checkboxes:
- ✅ **Show** (إظهار)
- ❌ **Hide** (إخفاء)

---

## 💰 Stage 41 Special Fields

### Additional fields for Stage #41 only:
1. **Payment Entity** (جهة الدفع)
   - Text input
   - Filled from Admin Panel
   
2. **Required Amount** (المبلغ المطلوب)
   - Text/Number input
   - Filled from Admin Panel

### Display:
- Both fields appear below each other
- Visible only in Stage 41
- Editable only by admin

---

## 🗄️ Database Schema Changes

### Required new columns in `stages` table:

```sql
ALTER TABLE stages 
ADD COLUMN stage_status VARCHAR(50) DEFAULT 'pending' COMMENT 'under_review, pending, rejected, completed',
ADD COLUMN stage_color VARCHAR(20) DEFAULT '#b4b4b4',
ADD COLUMN completion_date_text VARCHAR(100) NULL COMMENT 'Manual text input for completion date',
ADD COLUMN show_asylum_actions TINYINT(1) DEFAULT 1,
ADD COLUMN show_lawyer_actions TINYINT(1) DEFAULT 1,
ADD COLUMN show_notes TINYINT(1) DEFAULT 1,
ADD COLUMN payment_entity VARCHAR(255) NULL COMMENT 'For stage 41',
ADD COLUMN required_amount VARCHAR(100) NULL COMMENT 'For stage 41';
```

---

## 🎯 Admin Side Implementation

### Stages Display (admin/stages.php)

#### Stage Box States:
1. **Disabled** → `#b4b4b4` (Gray) - Not clickable
2. **Enabled but not started** → `#00b45d` (Green) - Clickable
3. **Under Review** → Blue - When status = "under_review"
4. **Pending** → Orange - When status = "pending"
5. **Rejected** → Red - When status = "rejected"
6. **Completed** → `#21385b` (Dark Blue) - Previous completed stages
7. **Current Active** → `#00b45d` (Green) - Currently working stage

#### Edit Modal must include:
- **Enable/Disable toggle**
- **4 Status radio buttons** (only when enabled):
  - Under Review (Blue)
  - Pending (Orange)
  - Rejected (Red)
  - Completed (Green)
- **Completion Date** - Text input (not date picker)
- **3 Action sections** with show/hide toggles:
  - Asylum Seeker Actions
  - Lawyer Actions
  - Notes
- **Stage 41 only**:
  - Payment Entity field
  - Required Amount field

---

## 🌐 Client Side Implementation

### Stages Display (client/index.php)

#### IMPORTANT: All Stages Display in Gray!
**ALL stages on client side display in GRAY color** (`#b4b4b4`)

#### Clickability Rules:
- ✅ **Clickable** (cursor: pointer): 
  - Completed stages (is_completed = 1)
  - Enabled stages (is_active = 1)
- ❌ **Not Clickable** (cursor: default):
  - Disabled stages (is_active = 0)

#### Visual Differences:
```css
/* All stages are gray */
.stage-box { background: #b4b4b4; }

/* Clickable stages have hover effect */
.stage-box.clickable {
    cursor: pointer;
    transition: all 0.3s;
}

.stage-box.clickable:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    background: #9ca3af; /* Slightly lighter gray */
}

/* Non-clickable stages */
.stage-box.disabled {
    cursor: default;
    opacity: 0.6;
}
```

#### Check Icon Colors (Timeline):
Even though boxes are gray, the check icons show progress:
- ✅ **Green check** → Completed stages
- 🔵 **Blue spinning** → Current active stage
- ⚪ **Gray circle** → Not started/disabled

#### Translation Map (Status text shown in modal/details):
| Admin (Arabic) | Client (English) | Color |
|----------------|------------------|-------|
| غير مفعل | Not Activated | `#b4b4b4` Gray |
| جارية المراجعة | Under Review | Blue |
| معلق | Pending | Orange |
| مرفوض | Rejected | Red |
| مكتمل (سابق) | Completed | `#21385b` Dark Blue |
| مكتمل (حالي) | In Progress | `#00b45d` Green |

#### Stage Box Colors (Client Side):
```css
.stage-box.disabled { background: #b4b4b4; }
.stage-box.under-review { background: #3498db; } /* Blue */
.stage-box.pending { background: #f39c12; } /* Orange */
.stage-box.rejected { background: #e74c3c; } /* Red */
.stage-box.completed { background: #21385b; } /* Dark Blue */
.stage-box.current { background: #00b45d; } /* Green */
```

#### Display Logic:
- Show only **active stages** (is_active = 1)
- Apply colors based on stage_status
- Show completion_date_text if exists
- Show visible action sections based on show_* flags
- For Stage 41: Display payment_entity and required_amount

---

## 🔄 Workflow Example

### Admin activates Stage 1:
1. Admin clicks Stage 1 box
2. Chooses "Enable"
3. Box turns green `#00b45d`
4. Admin sets status to "Under Review"
5. Box turns blue
6. **Client sees**: Stage 1 as "Under Review" (Blue)

### Admin marks Stage 1 as Completed:
1. Admin changes status to "Completed"
2. Stage 1 color → `#21385b` (Dark Blue)
3. **Stage 2 automatically activates** → `#00b45d` (Green)
4. **Client sees**: 
   - Stage 1: "Completed" (Dark Blue)
   - Stage 2: "In Progress" (Green, clickable)

---

## 📝 Implementation Checklist

### Database:
- [ ] Add new columns to stages table
- [ ] Update existing records with default values
- [ ] Test data migration

### Admin Side (stages.php):
- [ ] Update color scheme
- [ ] Add enable/disable toggle
- [ ] Add 4 status radio buttons
- [ ] Change completion date to text input
- [ ] Add show/hide toggles for actions
- [ ] Add Stage 41 special fields
- [ ] Implement auto-activation on completion
- [ ] Update previous stage color on new activation

### Client Side (index.php):
- [ ] Update color scheme to match admin
- [ ] Add status translation (Arabic → English)
- [ ] Display completion_date_text
- [ ] Show/hide actions based on flags
- [ ] Display Stage 41 special fields
- [ ] Update stage box hover effects

### Testing:
- [ ] Test enable/disable functionality
- [ ] Test status changes and colors
- [ ] Test automatic progression
- [ ] Test Stage 41 special fields
- [ ] Test client-side display
- [ ] Test show/hide action toggles

---

## 🎨 Color Reference

| State | Color Code | Usage |
|-------|-----------|--------|
| Disabled/Default | `#b4b4b4` | Gray - Not activated |
| Enabled/Current | `#00b45d` | Green - Active working stage |
| Under Review | `#3498db` | Blue - In review |
| Pending | `#f39c12` | Orange - Waiting |
| Rejected | `#e74c3c` | Red - Denied |
| Completed (Previous) | `#21385b` | Dark Blue - Done |

---

**Implementation Priority**: HIGH
**Estimated Time**: 4-6 hours
**Dependencies**: Database migration must be done first

