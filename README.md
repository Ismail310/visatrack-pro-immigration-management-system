# 🍁 Immigration Case Management System

A comprehensive web-based system for managing Canadian immigration and asylum cases. This system provides dual interfaces for administrators (law firms) and clients (asylum seekers) to efficiently track and manage the entire immigration process through 60 detailed stages.

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

## 📋 Table of Contents

- [Features](#-features)
- [System Architecture](#-system-architecture)
- [Technology Stack](#-technology-stack)
- [Installation](#-installation)
- [Database Schema](#-database-schema)
- [Usage Guide](#-usage-guide)
- [Security Features](#-security-features)
- [Screenshots](#-screenshots)
- [Deployment](#-deployment)
- [Contributing](#-contributing)
- [License](#-license)

## ✨ Features

### Admin Portal (Law Firm Interface)

- **Client Management**
  - Complete client registration with 50+ data fields
  - Photo upload with preview
  - Client profile editing and deletion
  - Automatic tracking number generation
  - Client search and filtering

- **60-Stage Tracking System**
  - Comprehensive immigration process tracking (60 stages)
  - Visual timeline with status indicators
  - Stage activation/deactivation controls
  - Progress statistics dashboard
  - Per-stage detailed information (17 fields per stage)
  - Current stage highlighting

- **Family Members Management**
  - Add unlimited family members (17 fields each)
  - Family member photo uploads
  - Document management for each family member
  - Edit/delete family members

- **Document Management**
  - Bilingual document naming (Arabic/English)
  - Multiple file format support (PDF, JPG, PNG)
  - Document metadata tracking (sent date, entry date)
  - Document preview and download
  - Up to 10MB file uploads

- **Client Statements**
  - Add timestamped client testimonies
  - Statement history tracking
  - Edit/delete statements

### Client Portal (Asylum Seeker Interface)

- **Government-Styled Interface**
  - Professional Canadian government theme
  - Mobile-responsive design
  - Bilingual support (English primary, Arabic secondary)

- **Application Tracking**
  - Visual progress circle showing completion percentage
  - 60-stage timeline view
  - Stage status indicators (completed ✓, current ◉, pending ○)
  - Only active stages displayed
  - External links to official Canadian resources

- **Personal Dashboard**
  - View personal information
  - Access family member details
  - View uploaded documents
  - Read client statements

- **Secure Access**
  - License number authentication
  - Session-based security
  - Protected personal data

## 🏗️ System Architecture

```
Immigration System
├── Admin Portal (Law Firm)
│   ├── Client CRUD Operations
│   ├── 60-Stage Management
│   ├── Family Members Management
│   ├── Document Management
│   └── Statements Management
│
└── Client Portal (Asylum Seekers)
    ├── License Authentication
    ├── Case Tracking (60 stages)
    ├── Personal Profile View
    ├── Document Access
    └── Statements View
```

### Database Design

The system uses a relational database with 10 tables:

1. **admins** - Admin user accounts
2. **clients** - Main client records
3. **client_details** - Extended client information
4. **family_members** - Family member records
5. **family_member_documents** - Documents per family member
6. **documents** - Client documents
7. **stages** - Client-specific stages (60 per client)
8. **stage_templates** - Master stage definitions
9. **client_statements** - Client testimonies
10. **client_users** - Client portal authentication

## 🛠️ Technology Stack

**Backend:**
- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.4+
- PDO (PHP Data Objects) for database interaction

**Frontend:**
- HTML5
- CSS3 (Vanilla, no frameworks)
- JavaScript (Vanilla)

**Server Requirements:**
- Apache/Nginx web server
- PHP extensions: PDO, PDO_MySQL, mbstring, fileinfo
- mod_rewrite enabled (for clean URLs)

## 📦 Installation

### Prerequisites

- XAMPP/WAMP/LAMP (PHP 7.4+ and MySQL)
- Web browser (Chrome, Firefox, Edge)
- Text editor (VS Code, Sublime Text)

### Step 1: Clone the Repository

```bash
git clone https://github.com/yourusername/immigration-case-management.git
cd immigration-case-management
```

### Step 2: Database Setup

1. Start your MySQL server
2. Open phpMyAdmin or MySQL CLI
3. Import the database schema:

```bash
mysql -u root -p < sql/immigration_system.sql
```

Or import via phpMyAdmin:
- Go to phpMyAdmin → Import
- Choose `sql/immigration_system.sql`
- Click "Go"

This creates:
- Database: `immigration_system`
- 10 tables with proper foreign keys
- 60 stage templates
- Default admin user

### Step 3: Configuration

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'immigration_system');
define('DB_USER', 'root');
define('DB_PASS', ''); // Your MySQL password
```

Edit `config/config.php`:

```php
define('BASE_URL', 'http://localhost/loawer_admin/');
// Change to your local path
```

### Step 4: File Permissions

Create upload directories and set permissions:

```bash
mkdir -p assets/images/uploads/clients
mkdir -p assets/images/uploads/documents
mkdir -p assets/images/uploads/family_documents
chmod -R 755 assets/images/uploads
```

On Windows (XAMPP), ensure the web server has write access to these folders.

### Step 5: Access the System

**Admin Portal:**
```
http://localhost/loawer_admin/admin/login.php
```
Default credentials:
- Username: `admin`
- Password: `admin123`

**Client Portal:**
```
http://localhost/loawer_admin/client/check-license.php
```
Use a valid license number from registered clients.

## 🗄️ Database Schema

### Core Tables

#### clients
Main client information (19 fields)
```sql
- id, photo, file_name, license_number
- tracking_number (unique)
- file_category, file_type, file_status
- case_registration_date, file_open_date
- final_decision_date, result, notes
- show_decision_date, show_result, show_notes
```

#### stages
Client-specific stages (17+ fields)
```sql
- id, client_id, stage_name, stage_name_en
- stage_order (1-60)
- is_active, is_completed, is_current
- stage_description, stage_info
- responsible_authority, internal_ref_number
- start_date, completion_date_custom
- asylum_seeker_actions, lawyer_actions
```

#### stage_templates
Master stage definitions (60 templates)
```sql
- id, stage_name, stage_name_en
- stage_order (1-60)
- is_active (stages 1-43: active, 44-60: inactive by default)
```

### Key Features

**Auto-Creation Logic:**
When a new client is added:
1. Client record created in `clients` table
2. Details saved in `client_details` table
3. **60 stages automatically generated** from `stage_templates`
4. Stages inherit `is_active` flag from templates

**Cascading Deletes:**
Deleting a client removes:
- Client details
- All family members
- All documents
- All 60 stages
- All statements

## 📖 Usage Guide

### For Administrators

#### Adding a New Client

1. Login to admin portal
2. Click **"+ Add Client"**
3. Fill in basic information (required fields marked with *)
4. Add additional details
5. Upload client photo (optional)
6. Click **"Save Client"**
7. System automatically creates 60 stages for tracking

#### Managing Stages

1. Go to client details
2. Click **"Stages"** button
3. View all 60 stages in timeline format
4. Activate/deactivate stages using toggle
5. Edit stage details (click stage card)
6. Mark stages as completed
7. Set current stage indicator

#### Adding Family Members

1. Open client profile
2. Scroll to **"Family Members"** section
3. Click **"+ Add Family Member"**
4. Fill in 17 fields (name, birth date, relationship, etc.)
5. Upload photo (optional)
6. Save

#### Uploading Documents

1. Navigate to **Documents** page
2. Click **"+ Add Document"**
3. Enter document name (Arabic + English)
4. Set sent date and entry date
5. Choose file (PDF/Image, max 10MB)
6. Upload

### For Clients

#### Accessing the Portal

1. Visit client portal URL
2. Enter your **License Number**
3. View your case dashboard

#### Tracking Your Case

1. Dashboard shows progress circle (% complete)
2. Scroll down to see all **active stages** (60 total)
3. Completed stages marked with ✓
4. Current stage marked with ◉
5. Pending stages marked with ○
6. Inactive stages hidden from view

#### Viewing Stage Details

1. Click **"View Details"** on any completed/current stage
2. See stage description, authority, dates
3. Check required actions
4. Access external links (IRCC, Embassy, etc.)

## 🔒 Security Features

- **Password Hashing**: Bcrypt algorithm for admin passwords
- **SQL Injection Prevention**: PDO prepared statements
- **XSS Protection**: Input sanitization via `htmlspecialchars()`
- **Session Management**: Timeout after 1 hour of inactivity
- **File Upload Validation**: Type and size restrictions
- **Direct Access Prevention**: Config files protected
- **CSRF Protection**: Session token validation

### Security Best Practices

1. Change default admin password after installation
2. Use strong passwords (min 6 characters)
3. Enable HTTPS in production
4. Set proper file permissions (755 for directories, 644 for files)
5. Keep PHP and MySQL updated
6. Regular database backups

## 🖼️ Screenshots

### Admin Portal

**Dashboard**
- Client cards grid with photos
- Status badges (processing/completed/rejected)
- Quick actions (view, documents, stages, delete)

**60-Stage Management**
- Visual timeline with icons
- Progress statistics
- Stage editing modal with 17 fields
- Activation controls

**Client Profile**
- Editable information sections
- Family members grid
- Document management

### Client Portal

**Main Dashboard**
- Government of Canada themed header
- Progress circle visualization
- 60-stage timeline (active stages only)
- YouTube video embed
- Official resource links

**Stage Details**
- Stage description and information
- Responsible authority
- Required actions
- Dates and tracking numbers

## 🚀 Deployment

### Production Deployment (Hostinger/cPanel)

See `HOSTINGER_DEPLOYMENT_GUIDE.md` for detailed instructions.

**Quick Steps:**

1. **Upload Files**
   ```
   Upload via FTP/File Manager:
   - admin/
   - client/
   - config/
   - assets/
   ```

2. **Import Database**
   ```
   Use phpMyAdmin:
   - Import sql/immigration_system.sql
   - Verify 10 tables created
   - Check 60 stage templates inserted
   ```

3. **Update Configuration**
   ```php
   // config/config.php
   define('BASE_URL', 'https://yourdomain.com/');
   
   // config/database.php
   define('DB_NAME', 'your_production_db');
   define('DB_USER', 'your_db_user');
   define('DB_PASS', 'your_db_password');
   ```

4. **Set Permissions**
   ```
   chmod 755 assets/images/uploads
   ```

5. **Enable SSL**
   - Activate Let's Encrypt in hosting panel
   - Force HTTPS redirect

### Performance Optimization

1. **Enable OpCache** (PHP accelerator)
2. **Add Indexes** (use `sql/add_performance_indexes.sql`)
3. **Database Optimization** (see `PERFORMANCE_OPTIMIZATION.md`)
4. **Image Compression** (optimize uploaded photos)
5. **Caching** (browser caching via .htaccess)

## 📊 System Statistics

- **Total Database Tables:** 10
- **Stage Templates:** 60
- **Auto-Created Records per Client:** 61 (1 client + 60 stages)
- **Client Information Fields:** 50+
- **Family Member Fields:** 17
- **Stage Management Fields:** 17
- **Supported Languages:** 2 (Arabic, English)
- **File Upload Types:** PDF, JPG, JPEG, PNG
- **Maximum Upload Size:** 10MB
- **Session Timeout:** 1 hour

## 🐛 Known Issues & Solutions

### Issue: Slow Client Creation
**Solution:** Ensure database has proper indexes (run `sql/add_performance_indexes.sql`)

### Issue: Upload Errors
**Solution:** Check folder permissions (755/777) and PHP upload limits

### Issue: Missing Stages
**Solution:** Verify `stage_templates` table has 60 rows

See `DEBUG_NOTES_CHECKLIST.md` for comprehensive troubleshooting.

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Development Guidelines

- Follow PSR-12 coding standards
- Add comments in English for code, Arabic for UI text
- Test on both localhost and production before PR
- Update documentation for new features

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Authors

- **Your Name** - *Initial work* - [YourGitHub](https://github.com/yourusername)

## 🙏 Acknowledgments

- Canadian Immigration system for stage definitions
- Government of Canada for UI/UX inspiration
- PHP community for best practices
- All contributors who helped improve this system

## 📞 Support

For support and questions:
- **Issues:** [GitHub Issues](https://github.com/yourusername/immigration-case-management/issues)
- **Email:** your.email@example.com
- **Documentation:** See `/docs` folder for detailed guides

## 🔄 Version History

### v1.0.0 (Current)
- ✅ 60-stage tracking system
- ✅ Admin and client portals
- ✅ Family member management
- ✅ Document upload system
- ✅ Bilingual support
- ✅ Auto-stage creation
- ✅ Mobile-responsive design

### Planned Features (v2.0)
- [ ] Email notifications
- [ ] SMS alerts for stage updates
- [ ] Advanced reporting and analytics
- [ ] Multi-admin role management
- [ ] Client password authentication
- [ ] Document version control
- [ ] Audit trail logging

---

**Built with ❤️ for Canadian Immigration Law Firms**

*Helping asylum seekers track their journey to a new life in Canada*
