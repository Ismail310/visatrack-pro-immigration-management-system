# 🚀 HOSTINGER DEPLOYMENT GUIDE

## Immigration Case Management System

---

## ❌ **PROBLEM IDENTIFIED**

Your Hostinger database only has **1 table** (`clients`), but the system needs **10 tables** to function properly.

### Missing Tables in Your Current Hostinger Setup:
1. ❌ `admins` - Admin login won't work
2. ❌ `client_details` - Client details can't be saved
3. ❌ `family_members` - Family members can't be added
4. ❌ `documents` - Document uploads fail
5. ❌ `stages` - 60-stage tracking won't work
6. ❌ `stage_templates` - Auto-creation of stages fails
7. ❌ `client_statements` - Statements can't be saved
8. ❌ `client_users` - Client login issues
9. ❌ `clients_full_view` - Optimized queries fail

---

## ✅ **SOLUTION: COMPLETE DATABASE UPLOAD**

I've created a production-ready SQL file: **`UPLOAD_TO_HOSTINGER.sql`**

This file includes:
- ✅ All 10 required tables
- ✅ Proper foreign keys and indexes
- ✅ 60 stage templates (automatic stage creation)
- ✅ Default admin account
- ✅ Optimized for production

---

## 📋 **STEP-BY-STEP DEPLOYMENT**

### **STEP 1: Backup Your Current Data (if any)**

Before proceeding, export your current Hostinger database:

1. Login to **Hostinger hPanel**
2. Go to **phpMyAdmin**
3. Select database `u708573121_imm_sys`
4. Click **Export** tab
5. Click **Go** (download the backup)
6. **Save it safely** (in case you need to restore)

---

### **STEP 2: Clear Current Database**

⚠️ **IMPORTANT:** You need to start fresh since your current database is incomplete.

**Option A: Drop and Recreate Database (Recommended)**

In phpMyAdmin:
```sql
-- Drop all existing tables
DROP TABLE IF EXISTS `clients`;
DROP TABLE IF EXISTS `admins`;
DROP TABLE IF EXISTS `client_details`;
DROP TABLE IF EXISTS `family_members`;
DROP TABLE IF EXISTS `documents`;
DROP TABLE IF EXISTS `stages`;
DROP TABLE IF EXISTS `stage_templates`;
DROP TABLE IF EXISTS `client_statements`;
DROP TABLE IF EXISTS `client_users`;
DROP VIEW IF EXISTS `clients_full_view`;
```

**Option B: Use Database Management**
1. In Hostinger hPanel → **Databases**
2. Find your database
3. Click **Manage** → **Delete** (if you can recreate it)
4. Or use phpMyAdmin to drop all tables manually

---

### **STEP 3: Import Complete Database**

1. **Open phpMyAdmin** in Hostinger
2. Select your database: `u708573121_imm_sys`
3. Click **Import** tab
4. Click **Choose File**
5. Select: **`UPLOAD_TO_HOSTINGER.sql`** (from your project folder)
6. Make sure **Character set**: `utf8mb4`
7. Click **Go** button at bottom
8. Wait for import to complete

**Expected Result:**
```
✅ Import has been successfully finished
✅ 10 tables created
✅ 60 stage templates inserted
✅ 1 admin user created
```

---

### **STEP 4: Verify Database Structure**

After import, check in phpMyAdmin that all tables exist:

**Required Tables (10):**
```
✅ admins (1 row - admin user)
✅ clients (empty or your data)
✅ client_details (linked to clients)
✅ family_members (empty initially)
✅ documents (empty initially)
✅ stages (created automatically when adding client)
✅ stage_templates (60 rows - master templates)
✅ client_statements (empty initially)
✅ client_users (empty initially)
✅ clients_full_view (view - shows in Views section)
```

**Verify Stage Templates:**
```sql
SELECT COUNT(*) FROM stage_templates;
-- Should return: 60
```

---

### **STEP 5: Update config.php for Production**

Open: `config/config.php` in your Hostinger file manager

**Find this line (around line 18):**
```php
define('BASE_URL', 'http://localhost/loawer_admin/');
```

**Change to your Hostinger domain:**
```php
define('BASE_URL', 'https://yourdomain.com/');
// OR if in subfolder:
define('BASE_URL', 'https://yourdomain.com/loawer_admin/');
```

**Example:**
```php
define('BASE_URL', 'https://hopstinger.com/immigration/');
```

---

### **STEP 6: Update database.php Credentials**

Open: `config/database.php`

**Update database credentials (around lines 13-16):**
```php
// OLD (localhost):
define('DB_HOST', 'localhost');
define('DB_NAME', 'immigration_system');
define('DB_USER', 'root');
define('DB_PASS', '');

// NEW (Hostinger):
define('DB_HOST', 'localhost');  // Usually stays 'localhost'
define('DB_NAME', 'u708573121_imm_sys');  // Your Hostinger DB name
define('DB_USER', 'u708573121_imm_user');  // Your Hostinger DB username
define('DB_PASS', 'YourPassword123');      // Your Hostinger DB password
```

**Where to find your credentials:**
- Hostinger hPanel → **Databases**
- Click on your database
- Credentials shown at top

---

### **STEP 7: Upload Files to Hostinger**

**Upload these folders/files:**
```
✅ admin/ (entire folder)
✅ client/ (entire folder)
✅ config/ (entire folder with updated files)
✅ assets/ (entire folder)
✅ sql/ (optional - for reference)
```

**Upload Methods:**
- **File Manager** in Hostinger hPanel
- **FTP** (FileZilla, WinSCP)
- **Git** deployment (if you use Git)

**Recommended structure on Hostinger:**
```
public_html/
├── admin/
├── client/
├── config/
├── assets/
│   ├── css/
│   └── images/
│       └── uploads/  ← Make sure this folder has 777 permissions
└── .htaccess (if needed)
```

---

### **STEP 8: Set Folder Permissions**

**CRITICAL:** Upload folder needs write permissions

1. In File Manager, navigate to: `assets/images/uploads/`
2. Right-click folder → **Permissions**
3. Set to: **755** or **777** (depending on server config)
4. Check: **Apply to subdirectories**

**Create these subfolders if missing:**
```
assets/images/uploads/clients/
assets/images/uploads/documents/
assets/images/uploads/family_documents/
```

All should have **755** or **777** permissions.

---

### **STEP 9: Test Admin Login**

1. Open: `https://yourdomain.com/admin/login.php`
2. Login with:
   - **Username:** `admin`
   - **Password:** `admin123`
3. Should redirect to admin dashboard

**If login fails:**
- Check database credentials in `config/database.php`
- Verify `admins` table has the default user
- Check browser console for errors (F12)

---

### **STEP 10: Test Client Creation**

1. In admin panel, click **+ Add Client**
2. Fill in minimum required fields:
   - File name: "Test Client"
   - Tracking number: "TN-TEST-001"
   - License number: "R123456"
3. Click **Save**

**Expected behavior:**
- Client saves successfully
- Redirects to client details
- **60 stages automatically created** in background
- No errors or long wait times

**Verify stages created:**
```sql
SELECT COUNT(*) FROM stages WHERE client_id = 1;
-- Should return: 60
```

---

### **STEP 11: Test Family Member Addition**

1. Go to client details page
2. Scroll to **Family Members** section
3. Click **+ Add Family Member**
4. Fill basic info and submit

**Should work instantly** without delays.

---

## 🔧 **TROUBLESHOOTING**

### **Problem: "Table doesn't exist" errors**

**Solution:**
- Re-import `UPLOAD_TO_HOSTINGER.sql`
- Make sure ALL tables imported successfully
- Check phpMyAdmin → Structure tab

---

### **Problem: "Foreign key constraint fails"**

**Solution:**
- Drop all tables in correct order:
```sql
DROP TABLE IF EXISTS `stages`;
DROP TABLE IF EXISTS `documents`;
DROP TABLE IF EXISTS `family_members`;
DROP TABLE IF EXISTS `client_details`;
DROP TABLE IF EXISTS `client_statements`;
DROP TABLE IF EXISTS `client_users`;
DROP TABLE IF EXISTS `clients`;
DROP TABLE IF EXISTS `stage_templates`;
DROP TABLE IF EXISTS `admins`;
```
- Then re-import complete SQL file

---

### **Problem: "Cannot write to upload directory"**

**Solution:**
- Set folder permissions to **755** or **777**
- Check folder path in File Manager
- Create folders manually if they don't exist

---

### **Problem: Still slow when adding client**

**Possible causes:**
1. Database connection timeout
2. Hostinger server slow
3. PHP execution time limit

**Fix:**
Create `.htaccess` in root folder:
```apache
php_value max_execution_time 300
php_value upload_max_filesize 10M
php_value post_max_size 10M
```

---

### **Problem: "Cannot login to admin"**

**Solutions:**
1. Verify admin exists in database:
```sql
SELECT * FROM admins WHERE username = 'admin';
```

2. If missing, insert manually:
```sql
INSERT INTO admins (username, password, email, full_name) VALUES 
('admin', '$2y$10$FBtSu.qTz3pvO9o0eGoQWe8/mdwbUvSPLvQu4xdWq9e31g8a.MjNa', 
'admin@example.com', 'Admin');
```

3. Check `config/database.php` credentials

---

### **Problem: CSS/Images not loading**

**Solution:**
1. Check `BASE_URL` in `config/config.php`
2. Make sure it matches your actual domain
3. Check file paths in browser console (F12 → Network tab)
4. Verify files uploaded to correct folder

---

## ✅ **VERIFICATION CHECKLIST**

After deployment, verify everything works:

- [ ] Can access admin login page
- [ ] Can login with admin/admin123
- [ ] Dashboard loads correctly
- [ ] Can add new client (takes <5 seconds)
- [ ] Client details save properly
- [ ] Can add family member (instant)
- [ ] Can upload documents
- [ ] Can view stages page (shows 60 stages)
- [ ] Can edit stages
- [ ] Can delete client
- [ ] Client portal accessible via license number
- [ ] Stage timeline displays correctly

---

## 🔐 **SECURITY RECOMMENDATIONS**

### **1. Change Default Admin Password**

In admin panel or phpMyAdmin:
```sql
UPDATE admins 
SET password = '$2y$10$NewHashedPasswordHere' 
WHERE username = 'admin';
```

Or use PHP to generate:
```php
echo password_hash('YourNewPassword123', PASSWORD_DEFAULT);
```

### **2. Enable HTTPS**

In Hostinger:
- Go to **SSL/TLS**
- Enable **Let's Encrypt SSL** (free)
- Force HTTPS redirect

### **3. Secure config files**

Add `.htaccess` in `config/` folder:
```apache
# Deny access to config files
<Files "*.php">
    Order Allow,Deny
    Deny from all
</Files>
```

### **4. Backup Database Regularly**

- Set up **automatic backups** in Hostinger
- Or create cron job for daily backup

---

## 📊 **DATABASE COMPARISON**

### **Before (Hostinger - INCOMPLETE):**
```
❌ Only 1 table: clients
❌ No stage templates
❌ No admin user
❌ System non-functional
```

### **After (Complete Database):**
```
✅ 10 tables total
✅ 60 stage templates
✅ Admin user ready
✅ Foreign keys configured
✅ Indexes optimized
✅ Fully functional system
```

---

## 🎯 **EXPECTED PERFORMANCE**

After proper deployment:

| Action | Expected Time |
|--------|--------------|
| Admin login | < 1 second |
| Add new client | 2-5 seconds |
| Add family member | < 2 seconds |
| Upload document | 2-3 seconds |
| Load stages page | < 2 seconds |
| Update stage | < 1 second |
| Client portal login | < 1 second |
| Load timeline | < 2 seconds |

---

## 📞 **NEED HELP?**

If you still face issues after following this guide:

1. **Check error logs:**
   - Hostinger hPanel → **Error Logs**
   - Look for PHP errors

2. **Enable PHP error display** (temporarily):
   In `config/config.php`, add at top:
   ```php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```

3. **Test database connection:**
   Create `test-db.php` in root:
   ```php
   <?php
   require_once 'config/config.php';
   require_once 'config/database.php';
   
   try {
       $db = getDB();
       echo "✅ Database connected successfully!<br>";
       
       $tables = $db->query("SHOW TABLES")->fetchAll();
       echo "Tables found: " . count($tables) . "<br>";
       foreach($tables as $table) {
           echo "- " . $table[0] . "<br>";
       }
   } catch (Exception $e) {
       echo "❌ Error: " . $e->getMessage();
   }
   ?>
   ```
   Access: `https://yourdomain.com/test-db.php`

---

## 🎉 **SUCCESS!**

If you followed all steps, your system should now work perfectly on Hostinger!

**Key Files Created:**
- ✅ `UPLOAD_TO_HOSTINGER.sql` - Complete database
- ✅ `HOSTINGER_DEPLOYMENT_GUIDE.md` - This guide

**Next Steps:**
1. Change admin password
2. Add your first real client
3. Test all features
4. Set up regular backups

---

**Last Updated:** 2025-10-20
**Version:** 1.0 Production
