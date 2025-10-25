# 📁 PROJECT STRUCTURE DOCUMENTATION

## Immigration Case Management System - File Structure Guide

---

## 📊 **OVERVIEW**

This document provides a comprehensive description of the file structure for the Immigration and Asylum File Tracking System. The project follows a modular architecture with clear separation between admin and client portals.

---

## 🗂️ **ROOT DIRECTORY STRUCTURE**

```
loawer_admin/
├── admin/                  # Admin portal (lawyer/staff interface)
├── client/                 # Client portal (asylum seeker interface)
├── config/                 # Configuration and database connection
├── assets/                 # Static assets (CSS, images, uploads)
├── sql/                    # Database schemas and migrations
├── debug/                  # Testing and debugging scripts
├── client-access.php       # Client access point
├── test-client.php         # Client testing script
└── dd.txt                  # Development notes
```

---

## 🔐 **CONFIG DIRECTORY** (`/config/`)

### **1. `config.php`** (230 lines)
**Purpose:** Core application configuration and helper functions

**Key Features:**
- System constants (BASE_PATH, BASE_URL, UPLOAD_PATH)
- Security settings (PASSWORD_MIN_LENGTH, SESSION_LIFETIME)
- File upload configurations (MAX_FILE_SIZE, ALLOWED_FILE_TYPES)
- Helper functions:
  - `cleanInput()` - Sanitizes user input
  - `redirect()` - Safe URL redirection
  - `isLoggedIn()` - Session authentication check
  - `checkSession()` - Session validation with timeout
  - `uploadImage()` - Image upload handler
  - `uploadDocument()` - Document upload handler
  - `deleteFile()` - File deletion handler
  - `formatDate()` - Date formatting utility
  - `getStatusColor()` - Status badge color mapper
  - `getStatusText()` - Status text translator

**Configuration Values:**
```php
BASE_URL: 'http://localhost/loawer_admin/'
MAX_FILE_SIZE: 5MB
SESSION_LIFETIME: 3600 seconds (1 hour)
TIMEZONE: 'Asia/Riyadh'
```

---

### **2. `database.php`** (114 lines)
**Purpose:** Database connection and query utilities

**Key Features:**
- Singleton pattern database connection
- PDO configuration with UTF-8 charset
- Database credentials management
- Helper functions:
  - `getDB()` - Returns database instance
  - `query()` - Executes prepared statements
  - `fetchOne()` - Retrieves single row
  - `fetchAll()` - Retrieves multiple rows
  - `lastInsertId()` - Gets last inserted ID

**Database Configuration:**
```php
DB_HOST: 'localhost'
DB_NAME: 'immigration_system'
DB_USER: 'root'
DB_PASS: ''
DB_CHARSET: 'utf8mb4'
```

---

## 👨‍💼 **ADMIN DIRECTORY** (`/admin/`)

### **Core Admin Files**

#### **1. `index.php`** (622 lines)
**Purpose:** Admin dashboard - main control panel

**Features:**
- Client list display in card grid layout
- Client search and filtering
- Quick actions (view, documents, stages, delete)
- Client statistics overview
- Delete confirmation modal

**Key Sections:**
- Header with admin info and logout
- Alert messages (success/error)
- Client cards grid with photos
- Status badges (processing/completed/rejected)
- Empty state handling

---

#### **2. `login.php`** (262 lines)
**Purpose:** Admin authentication page

**Features:**
- Secure login form (username + password)
- Password verification with bcrypt
- Session management
- Last login timestamp update
- Timeout notification handling

**Security:**
- Password hashing verification
- Session regeneration on login
- Activity timestamp tracking
- Direct access prevention

---

#### **3. `add-client.php`** (719 lines)
**Purpose:** New client registration form

**Features:**
- Two-section form (basic info + details)
- Photo upload with preview
- Client information fields (50+ fields)
- Family member support
- Visibility toggles for sensitive data
- Auto-generates tracking numbers

**Form Sections:**
1. **Basic Information:**
   - File name, license number
   - Tracking number
   - Diplomatic mission
   - File category/type
   - Case dates
   - Status and results
   
2. **Additional Details:**
   - Full name, birth date
   - Passport/national number
   - Nationality, residence
   - Marital status, family order
   - Education, employment
   - Health status, religion

**Auto-Creation:**
- Creates client record in `clients` table
- Creates details in `client_details` table
- **Automatically generates 60 stages** from `stage_templates`
- Inherits `is_active` flag from templates

---

#### **4. `view-client.php`** (1,689 lines)
**Purpose:** Comprehensive client profile viewer/editor

**Features:**
- Client header with photo and key info
- Editable basic information section
- Editable additional details section
- Family members management (add/edit/delete)
- Family member photo uploads
- Document management for family members
- Quick navigation to related modules

**Sections:**
1. Client header (photo, name, tracking number)
2. Quick actions bar (documents, stages, statements, delete)
3. Basic information (view/edit modes)
4. Additional details (view/edit modes)
5. Family members grid with cards

**CRUD Operations:**
- Update client basic info
- Update client details
- Add family members (with 17 fields)
- Edit family members
- Delete family members
- Add family member documents

---

#### **5. `stages.php`** (561 lines)
**Purpose:** 60-stage management system

**Features:**
- Visual timeline with 60 stages
- Stage activation/deactivation controls
- Progress statistics dashboard
- Stage editing with comprehensive fields
- Current stage indicator
- Completed stage tracking

**Stage Properties (17 fields):**
- `is_active` - Enable/disable stage
- `is_completed` - Mark as done
- `is_current` - Currently in progress
- `show_details` - Visibility to client
- `details` - Internal admin notes
- `stage_description` - Client-facing description
- `responsible_authority` - Authority name
- `stage_info` - Stage details
- `stage_status_text` - Status text
- `internal_ref_number` - Reference number
- `temp_tracking_number` - Temporary tracking
- `start_date` - Start date
- `completion_date_custom` - Completion date
- `authorized_by` - Authorizer name
- `asylum_seeker_actions` - Required client actions
- `lawyer_actions` - Required lawyer actions

**Visual Elements:**
- Progress percentage circle
- Stage statistics (total, completed, current, remaining, inactive)
- Timeline with icons (✓ completed, ⟳ current, ○ pending, ⊗ inactive)
- Color-coded stage cards

**Stage Categories:**
- Stages 1-43: Active by default
- Stages 44-60: Inactive by default (post-arrival stages)

---

#### **6. `documents.php`** (911 lines)
**Purpose:** Client document management system

**Features:**
- Document upload (PDF, images up to 10MB)
- Bilingual document names (Arabic + English)
- Document metadata (sent date, entry date)
- Document preview and download
- Document editing and deletion
- Document statistics

**Document Fields:**
- `document_name_ar` - Arabic name
- `document_name_en` - English name
- `sent_date` - Date sent by client
- `entry_date` - Date entered in system
- `file_path` - Stored file location

**File Handling:**
- Allowed types: PDF, JPG, JPEG, PNG
- Max size: 10MB
- Unique filename generation
- Secure upload directory

---

#### **7. `statements.php`**
**Purpose:** Client statements/testimony management

**Features:**
- Add client statements with dates
- Statement content (text area)
- Statement history view
- Edit/delete statements

---

#### **8. `logout.php`**
**Purpose:** Admin session termination

**Features:**
- Session destruction
- Session data cleanup
- Redirect to login page

---

#### **9. `delete-client.php`**
**Purpose:** Client record deletion

**Features:**
- Cascading delete (client + all related data)
- Deletes: details, family members, documents, stages, statements
- File cleanup (photos, documents)
- Success/error feedback

---

#### **10. `delete-family-document.php`**
**Purpose:** Family member document deletion

---

#### **11. `get-family-documents.php`**
**Purpose:** AJAX endpoint for family documents

---

#### **12. `get-family-member.php`**
**Purpose:** AJAX endpoint for family member data

---

### **Admin Text Files (Development Notes)**
- `index.txt` - Dashboard notes
- `stages.txt` - Stage system documentation
- `test_stages.txt` - Stage testing notes

---

## 👤 **CLIENT DIRECTORY** (`/client/`)

### **Core Client Files**

#### **1. `index.php`** (815 lines)
**Purpose:** Client main dashboard - track application

**Features:**
- Government of Canada themed design
- Visual progress circle (percentage)
- 60-stage timeline display
- Stage status indicators (completed ✓, current ◉, pending ○)
- YouTube video embed
- External links to official resources
- Bilingual stage names (English primary)
- Mobile-responsive design

**Design Elements:**
- Canadian flag header
- Government-style navigation
- Professional color scheme (blues, whites)
- Timeline with check icons
- Stage cards in pairs
- Footer with official links

**Stage Display:**
- Only shows **active stages** (is_active=1)
- Filters out inactive stages automatically
- Auto-creates stages if missing
- Links to stage detail pages
- External links for specific stages (IRCC, Embassy, etc.)

**External Links Map:**
```javascript
Stage 3, 5, 7: Canada Immigration
Stage 9, 11: Embassy
Stage 13: Document Help
Stage 15: Translation Guide
Stage 17: Document Upload
Stage 19: CBSA
Stage 21: CSIS
Stage 23: RCMP
Stage 25: IOM
Stage 27: UN
Stage 29: Province
Stage 31, 33, 35: Decision & Embassy
Stage 39: Hotel Booking
```

---

#### **2. `check-license.php`** (141 lines)
**Purpose:** Client portal entry point

**Features:**
- License number validation
- Background image design
- Simple authentication (license only)
- Redirects to registration if valid

**Security Note:**
- Currently uses license number only
- Recommended: Add password authentication

---

#### **3. `login.php`**
**Purpose:** Client login page

**Features:**
- License + tracking number login
- Session creation
- Client data retrieval

---

#### **4. `register.php`**
**Purpose:** Client account registration

**Features:**
- License number verification
- Password creation
- Account linking to client record

---

#### **5. `track.php`** (276 lines)
**Purpose:** Alternative timeline view

**Features:**
- Progress circle visualization
- Two-column stage layout (left/right)
- Status icons with animations
- Stage cards with details link
- "No data" state handling

---

#### **6. `stage-details.php`**
**Purpose:** Individual stage detail page

**Features:**
- Stage-specific information
- Responsible authority display
- Stage status and dates
- Required actions (asylum seeker + lawyer)
- Internal reference numbers
- Temporary tracking numbers

**Data Displayed:**
- Stage description
- Stage information
- Stage status text
- Start/completion dates
- Authorized by
- Asylum seeker actions
- Lawyer actions

---

#### **7. `client_details_full.php`**
**Purpose:** Client's own profile view

**Features:**
- Personal information display
- Family members list
- Document access
- Case progress summary

---

#### **8. `client_file_details.php`**
**Purpose:** Detailed file information view

---

#### **9. `client_statements.php`**
**Purpose:** Client statements view

---

#### **10. `family_details.php`**
**Purpose:** Family members information

---

#### **11. `stage-content.php`**
**Purpose:** Stage content loader

---

#### **12. `logout.php`**
**Purpose:** Client session termination

---

### **Client Text Files**
- `client_file.txt` - File notes
- `client_file_details.php` - Details notes
- `stage_detai.txt` - Stage detail notes
- `in.txt` - Input notes
- `links.txt` - External links reference

---

## 🎨 **ASSETS DIRECTORY** (`/assets/`)

### **Structure:**
```
assets/
├── css/
│   └── client-track.css        # Client portal styling
├── images/
│   └── uploads/
│       ├── clients/            # Client photos
│       ├── documents/          # Client documents
│       └── family_documents/   # Family member documents
└── kk.txt                      # Asset notes
```

### **Image Assets:**
- `canada_flaag_with_text.svg` - Header logo
- `banner.png` - Hero banner
- `canada_footer_1.png` - Footer logo
- `check_licence_bg.png` - Login background

---

## 🗄️ **SQL DIRECTORY** (`/sql/`)

### **1. `database.sql`** (212 lines)
**Purpose:** Initial database schema (simplified version)

**Tables Created:**
1. `admins` - Admin users
2. `clients` - Main client records
3. `client_details` - Extended client info
4. `family_members` - Family member records
5. `documents` - Client documents
6. `stages` - Client-specific stages
7. `client_statements` - Client testimonies
8. `stage_templates` - Stage template definitions

**Default Data:**
- Admin user (username: admin, password: admin123)
- 35 stage templates (basic version)

---

### **2. `immigration_system.sql`** (708 lines)
**Purpose:** Complete database export with data

**Contains:**
- Full table structures
- All 60 stage templates with English names
- Sample client data
- View definitions
- Indexes and foreign keys
- Auto-increment settings

**Tables:**
1. **admins** (1 record)
2. **clients** (3 sample clients)
3. **client_details** (3 records)
4. **client_statements** (2 records)
5. **client_users** (empty - future use)
6. **documents** (2 sample documents)
7. **family_members** (2 sample members)
8. **stages** (180 records = 3 clients × 60 stages)
9. **stage_templates** (60 templates)

**View:**
- `clients_full_view` - Joins clients + client_details

---

## 🐛 **DEBUG DIRECTORY** (`/debug/`)

### **1. `multi-client-test.php`**
**Purpose:** Test multiple client creation

---

### **2. `stages-debug.php`**
**Purpose:** Stage system debugging and testing

---

## 📋 **DATABASE SCHEMA REFERENCE**

### **Table Relationships:**

```
admins (no relationships)

clients (1 record)
├── client_details (1 record) [1:1]
├── family_members (0-N records) [1:N]
├── documents (0-N records) [1:N]
├── stages (60 records) [1:N] **AUTO-CREATED**
└── client_statements (0-N records) [1:N]

family_members (1 record)
└── family_member_documents (0-N records) [1:N] (future)

stage_templates (60 records)
└── Used to create stages for new clients
```

---

### **Key Table Structures:**

#### **clients** (19 fields)
Primary client information
- ID, photo, tracking number
- File information
- Status tracking
- Visibility controls

#### **client_details** (16 fields)
Extended client information
- Personal details
- Family information
- Education & employment
- Health & religion

#### **stages** (12+ fields)
Client-specific stage tracking
- Stage name (AR + EN)
- Order, completion status
- Activation flag
- Custom fields (17 total)

#### **stage_templates** (6 fields)
Master stage definitions
- Stage name (AR + EN)
- Order (1-60)
- Active status (default settings)

#### **documents** (9 fields)
Document tracking
- Names (AR + EN)
- Dates (sent, entry)
- File path

#### **family_members** (8 fields)
Family member records
- Basic info
- Photo
- Relationship type

---

## 🔄 **WORKFLOW: NEW CLIENT CREATION**

When a new client is added via `admin/add-client.php`:

1. **Client Record Creation:**
   ```sql
   INSERT INTO clients (...) VALUES (...)
   ```

2. **Client Details Creation:**
   ```sql
   INSERT INTO client_details (...) VALUES (...)
   ```

3. **Automatic Stage Creation (60 stages):**
   ```sql
   -- Fetches all stage_templates
   SELECT * FROM stage_templates ORDER BY stage_order
   
   -- For each template, creates a stage
   INSERT INTO stages (client_id, stage_name, stage_name_en, stage_order, 
                       is_completed, is_current, is_active)
   VALUES (?, ?, ?, ?, 0, 0, [template.is_active])
   ```

4. **Result:**
   - 1 client record
   - 1 client_details record
   - 60 stage records (43 active, 17 inactive by default)

---

## 🎯 **FILE PURPOSE QUICK REFERENCE**

### **Admin Management:**
| File | Primary Function |
|------|-----------------|
| `index.php` | Dashboard & client list |
| `add-client.php` | Create new client |
| `view-client.php` | Edit client & family |
| `stages.php` | Manage 60 stages |
| `documents.php` | Manage documents |
| `statements.php` | Manage statements |

### **Client Portal:**
| File | Primary Function |
|------|-----------------|
| `index.php` | Main timeline view |
| `check-license.php` | Entry authentication |
| `stage-details.php` | Individual stage info |
| `track.php` | Alternative timeline |
| `client_details_full.php` | Profile view |

### **Configuration:**
| File | Primary Function |
|------|-----------------|
| `config.php` | App settings & helpers |
| `database.php` | DB connection & queries |

---

## 📊 **KEY STATISTICS**

- **Total PHP Files:** 30+
- **Total Lines of Code:** ~10,000+
- **Database Tables:** 10
- **Stage Templates:** 60
- **Auto-Created Records per Client:** 61 (1 client + 60 stages)
- **Supported Languages:** 2 (Arabic, English)
- **File Upload Types:** PDF, JPG, PNG
- **Max Upload Size:** 10MB
- **Session Timeout:** 1 hour

---

## 🔐 **SECURITY FEATURES**

- PDO prepared statements (SQL injection prevention)
- Password hashing (bcrypt)
- Session management with timeout
- File upload validation
- Input sanitization (`cleanInput()`)
- Direct access prevention
- File type restrictions

---

## 📝 **NOTES**

1. **Stage Auto-Creation:** Critical feature - all 60 stages automatically created when adding new client
2. **Active vs Inactive Stages:** Stages 1-43 active, 44-60 inactive (post-arrival)
3. **Bilingual Support:** Database stores both Arabic and English, UI adapts per portal
4. **Cascading Deletes:** Deleting client removes all related data automatically
5. **File Storage:** All uploads stored in `assets/images/uploads/` subdirectories

---

## 🚀 **GETTING STARTED**

1. **Setup Database:**
   - Import `sql/immigration_system.sql`
   - Creates database `immigration_system` with all tables

2. **Configure:**
   - Edit `config/config.php` - set `BASE_URL`
   - Verify `config/database.php` - check DB credentials

3. **Access:**
   - Admin: `http://localhost/loawer_admin/admin/login.php`
   - Client: `http://localhost/loawer_admin/client/check-license.php`

4. **Default Credentials:**
   - Username: `admin`
   - Password: `admin123`

---

## 📞 **SUPPORT & DOCUMENTATION**

For additional information:
- Review inline comments in PHP files
- Check `.txt` files for development notes
- Refer to database schema in `sql/` directory

---

**Last Updated:** 2025-10-20
**Version:** 1.0
**Project:** Immigration Case Management System
