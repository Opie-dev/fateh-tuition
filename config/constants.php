<?php
/**
 * Application Constants
 * Fateh Tuition Center Management System
 */

// Application Info
define('APP_NAME', 'Fateh Tuition Center');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost:8000');

// User Roles
define('ROLE_ADMIN', 'admin');
define('ROLE_TUTOR', 'tutor');
define('ROLE_STUDENT', 'student');

// User Status
define('STATUS_ACTIVE', 'active');
define('STATUS_INACTIVE', 'inactive');

// Attendance Status
define('ATTENDANCE_PRESENT', 'present');
define('ATTENDANCE_ABSENT', 'absent');
define('ATTENDANCE_LATE', 'late');

// Payment Status
define('PAYMENT_PAID', 'paid');
define('PAYMENT_UNPAID', 'unpaid');
define('PAYMENT_PARTIAL', 'partial');

// Enrollment Status
define('ENROLLMENT_ACTIVE', 'active');
define('ENROLLMENT_DROPPED', 'dropped');

// Class Status
define('CLASS_ACTIVE', 'active');
define('CLASS_INACTIVE', 'inactive');

// File Upload Settings
define('UPLOAD_PATH', __DIR__ . '/../public/uploads/');
define('MATERIALS_PATH', UPLOAD_PATH . 'materials/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'jpg', 'jpeg', 'png']);

// Session Settings
define('SESSION_TIMEOUT', 30 * 60); // 30 minutes

// Pagination
define('ITEMS_PER_PAGE', 10);

// Date Formats
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('DISPLAY_DATE_FORMAT', 'd M Y');
define('DISPLAY_DATETIME_FORMAT', 'd M Y, h:i A');
