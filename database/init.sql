-- =====================================================
-- Fateh Tuition Center Management System
-- Database Schema
-- =====================================================

-- Create Database
CREATE DATABASE IF NOT EXISTS fateh_tuition 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE fateh_tuition;

-- =====================================================
-- USERS TABLE (Admin, Tutor, Student)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role ENUM('admin', 'tutor', 'student') NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_role (role),
    INDEX idx_status (status),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- =====================================================
-- SUBJECTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- =====================================================
-- CLASSES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    schedule_day VARCHAR(100) NULL COMMENT 'e.g., Monday, Wednesday, Friday',
    schedule_time TIME NULL,
    schedule_end_time TIME NULL,
    room VARCHAR(50) NULL,
    monthly_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    max_students INT DEFAULT 30,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT,
    INDEX idx_subject (subject_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- =====================================================
-- TUTOR ASSIGNMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS tutor_assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tutor_id INT NOT NULL,
    class_id INT NOT NULL,
    assigned_date DATE NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (tutor_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_tutor_class (tutor_id, class_id),
    INDEX idx_tutor (tutor_id),
    INDEX idx_class (class_id)
) ENGINE=InnoDB;

-- =====================================================
-- ENROLLMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    enrolled_date DATE NOT NULL,
    status ENUM('active', 'dropped') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_class (student_id, class_id),
    INDEX idx_student (student_id),
    INDEX idx_class (class_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- =====================================================
-- ATTENDANCE TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    student_id INT NOT NULL,
    tutor_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late') NOT NULL DEFAULT 'present',
    remarks TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tutor_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (class_id, student_id, date),
    INDEX idx_class (class_id),
    INDEX idx_student (student_id),
    INDEX idx_date (date),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- =====================================================
-- PAYMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    receipt_no VARCHAR(50) NOT NULL UNIQUE,
    month VARCHAR(7) NOT NULL COMMENT 'Format: YYYY-MM',
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('paid', 'unpaid', 'partial') DEFAULT 'unpaid',
    payment_date DATE NULL,
    payment_method VARCHAR(50) NULL COMMENT 'cash, bank transfer, etc.',
    notes TEXT NULL,
    recorded_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_student (student_id),
    INDEX idx_class (class_id),
    INDEX idx_month (month),
    INDEX idx_status (status),
    INDEX idx_receipt (receipt_no)
) ENGINE=InnoDB;

-- =====================================================
-- MATERIALS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS materials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    tutor_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(50) NOT NULL,
    file_size INT NOT NULL COMMENT 'Size in bytes',
    download_count INT DEFAULT 0,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (tutor_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_class (class_id),
    INDEX idx_tutor (tutor_id)
) ENGINE=InnoDB;

-- =====================================================
-- SEED DEFAULT ADMIN ACCOUNT
-- Password: admin123 (hashed with bcrypt)
-- =====================================================
INSERT INTO users (role, name, email, password, phone, status) VALUES
('admin', 'System Administrator', 'admin@fatehtuition.com', 
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
 '0123456789', 'active');

-- =====================================================
-- SEED SAMPLE SUBJECTS
-- =====================================================
INSERT INTO subjects (name, description) VALUES
('Mathematics', 'Mathematics including Algebra, Geometry, and Calculus'),
('Science', 'General Science including Physics, Chemistry, and Biology'),
('English', 'English Language and Literature'),
('Bahasa Malaysia', 'Bahasa Malaysia Language and Literature'),
('History', 'Malaysian and World History'),
('Geography', 'Physical and Human Geography');

-- =====================================================
-- VIEWS FOR REPORTING
-- =====================================================

-- View: Active Students Count per Class
CREATE OR REPLACE VIEW v_class_student_count AS
SELECT 
    c.id AS class_id,
    c.name AS class_name,
    COUNT(e.id) AS student_count
FROM classes c
LEFT JOIN enrollments e ON c.id = e.class_id AND e.status = 'active'
GROUP BY c.id, c.name;

-- View: Tutor Classes with Details
CREATE OR REPLACE VIEW v_tutor_classes AS
SELECT 
    ta.tutor_id,
    u.name AS tutor_name,
    c.id AS class_id,
    c.name AS class_name,
    s.name AS subject_name,
    c.schedule_day,
    c.schedule_time,
    c.monthly_fee
FROM tutor_assignments ta
JOIN users u ON ta.tutor_id = u.id
JOIN classes c ON ta.class_id = c.id
JOIN subjects s ON c.subject_id = s.id
WHERE ta.status = 'active' AND c.status = 'active';

-- View: Student Enrollments with Details
CREATE OR REPLACE VIEW v_student_enrollments AS
SELECT 
    e.student_id,
    u.name AS student_name,
    c.id AS class_id,
    c.name AS class_name,
    s.name AS subject_name,
    c.schedule_day,
    c.schedule_time,
    c.monthly_fee,
    e.enrolled_date,
    e.status AS enrollment_status
FROM enrollments e
JOIN users u ON e.student_id = u.id
JOIN classes c ON e.class_id = c.id
JOIN subjects s ON c.subject_id = s.id;

-- View: Monthly Payment Summary
CREATE OR REPLACE VIEW v_payment_summary AS
SELECT 
    p.month,
    COUNT(CASE WHEN p.status = 'paid' THEN 1 END) AS paid_count,
    COUNT(CASE WHEN p.status = 'unpaid' THEN 1 END) AS unpaid_count,
    COUNT(CASE WHEN p.status = 'partial' THEN 1 END) AS partial_count,
    SUM(CASE WHEN p.status = 'paid' THEN p.amount ELSE 0 END) AS total_collected,
    SUM(CASE WHEN p.status = 'unpaid' THEN p.amount ELSE 0 END) AS total_pending
FROM payments p
GROUP BY p.month;
