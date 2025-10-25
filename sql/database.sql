-- ===================================
-- نظام إدارة قضايا الهجرة والسفر
-- Immigration Case Management System
-- Database Schema v1.0
-- ===================================

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS immigration_system 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE immigration_system;

-- ===================================
-- 1. جدول المحامين (المسؤولين)
-- ===================================
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدراج مسؤول افتراضي (username: admin, password: admin123)
INSERT INTO admins (username, password, email, full_name) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com', 'المسؤول الرئيسي');

-- ===================================
-- 2. جدول العملاء الرئيسي
-- ===================================
CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    photo VARCHAR(255),
    file_name VARCHAR(100) NOT NULL,
    license_number VARCHAR(50),
    diplomatic_mission VARCHAR(100),
    tracking_number VARCHAR(50) UNIQUE NOT NULL,
    file_category VARCHAR(50),
    file_type VARCHAR(50),
    case_registration_date DATE,
    file_open_date DATE,
    file_status ENUM('processing', 'completed', 'rejected') DEFAULT 'processing',
    final_decision_date DATE,
    result ENUM('accepted', 'rejected', 'info_missing'),
    notes TEXT,
    show_decision_date BOOLEAN DEFAULT 1,
    show_result BOOLEAN DEFAULT 1,
    show_notes BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tracking (tracking_number),
    INDEX idx_status (file_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- 3. جدول التفاصيل الإضافية للعميل
-- ===================================
CREATE TABLE client_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    full_name VARCHAR(100),
    birth_date DATE,
    national_passport_number VARCHAR(50),
    nationality VARCHAR(50),
    residence_place VARCHAR(100),
    marital_status VARCHAR(30),
    family_order INT,
    education_level VARCHAR(50),
    study_field VARCHAR(100),
    current_job VARCHAR(100),
    previous_workplace VARCHAR(100),
    health_status VARCHAR(50),
    religion_sect VARCHAR(50),
    file_status_type VARCHAR(50),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    INDEX idx_client (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- 4. جدول أفراد الأسرة
-- ===================================
CREATE TABLE family_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    birth_date DATE,
    national_number VARCHAR(50),
    photo VARCHAR(255),
    relationship_type VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    INDEX idx_client (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- 5. جدول الوثائق
-- ===================================
CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    document_name_ar VARCHAR(100) NOT NULL,
    document_name_en VARCHAR(100),
    sent_date DATE,
    entry_date DATE,
    file_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    INDEX idx_client (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- 6. جدول المراحل
-- ===================================
CREATE TABLE stages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    stage_name VARCHAR(100) NOT NULL,
    stage_order INT NOT NULL,
    is_completed BOOLEAN DEFAULT 0,
    is_current BOOLEAN DEFAULT 0,
    show_details BOOLEAN DEFAULT 1,
    details TEXT,
    completed_date TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    INDEX idx_client (client_id),
    INDEX idx_order (stage_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- 7. جدول أقوال العميل
-- ===================================
CREATE TABLE client_statements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    statement_date DATE NOT NULL,
    statement_content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    INDEX idx_client (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- 8. جدول المراحل الافتراضية (Template)
-- ===================================
CREATE TABLE stage_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stage_name VARCHAR(100) NOT NULL,
    stage_order INT NOT NULL,
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدراج المراحل الافتراضية
INSERT INTO stage_templates (stage_name, stage_order) VALUES
('جاري إعداد الملف', 1),
('تم إعداد الملف', 2),
('جاري تقديم القضية', 3),
('تم تقديم القضية', 4),
('جاري مراجعة القضية', 5),
('تمت مراجعة القضية', 6),
('جاري تقديم طلب إلى IRCC', 7),
('تم تقديم الطلب إلى IRCC', 8),
('جاري إحالة الملف إلى السفارة', 9),
('تم إحالة الملف إلى السفارة', 10),
('جاري الاتصال بالعميل', 11),
('تم الاتصال بالعميل', 12),
('في انتظار وثائق إضافية', 13),
('تم استلام الوثائق', 14),
('جاري ترجمة المستندات', 15),
('تم ترجمة المستندات', 16),
('جاري إضافة المستندات المترجمة إلى الملف', 17),
('تم إضافة المستندات إلى الملف', 18),
('جاري مراجعة الملف لدى SBSA', 19),
('تمت المراجعة', 20),
('جاري الدراسة لدى CSIS', 21),
('تمت المراجعة', 22),
('جاري فحص الملف لدى RCMP', 23),
('تم الفحص', 24),
('جاري تقييم الملف لدى IOM', 25),
('تم تقييم الملف', 26),
('جاري المعالجة لدى UN', 27),
('تمت المعالجة', 28),
('جاري اتخاذ القرار من المقاطعة', 29),
('تم اتخاذ القرار', 30),
('جاري إصدار القرار النهائي', 31),
('صدر القرار النهائي', 32),
('جاري إرسال نتيجة إلى السفارة', 33),
('تم إرسال النتيجة إلى السفارة', 34),
('تم تحديد الموعد', 35);

-- ===================================
-- إنشاء View للعملاء مع التفاصيل
-- ===================================
CREATE VIEW clients_full_view AS
SELECT 
    c.*,
    cd.full_name,
    cd.birth_date,
    cd.national_passport_number,
    cd.nationality
FROM clients c
LEFT JOIN client_details cd ON c.id = cd.client_id;

-- ===================================
-- تم إنشاء قاعدة البيانات بنجاح!
-- ===================================