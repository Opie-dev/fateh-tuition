<?php

/**
 * Fateh Tuition Center Management System
 * Main Entry Point / Front Controller
 */

// Start session
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration and core files
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Auth.php';
require_once __DIR__ . '/core/helpers.php';

// Get page and action from URL
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Public routes (no auth required)
$publicRoutes = ['home', 'login', 'register', 'logout'];

// Route handling
try {
    switch ($page) {
        // ==========================================
        // PUBLIC ROUTES
        // ==========================================
        case 'home':
            if (Auth::check()) {
                redirect(Auth::dashboardUrl());
            }
            require_once __DIR__ . '/views/home.php';
            break;

        case 'login':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();

            if (isPost()) {
                $controller->login();
            } else {
                $controller->showLogin();
            }
            break;

        case 'register':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();

            if (isPost()) {
                $controller->register();
            } else {
                $controller->showRegister();
            }
            break;

        case 'logout':
            require_once __DIR__ . '/controllers/AuthController.php';
            $controller = new AuthController();
            $controller->logout();
            break;

        // ==========================================
        // ADMIN ROUTES
        // ==========================================
        case 'admin':
            Auth::requireRole(ROLE_ADMIN);
            require_once __DIR__ . '/controllers/AdminController.php';
            $controller = new AdminController();

            switch ($action) {
                case 'index':
                case 'dashboard':
                    $controller->dashboard();
                    break;

                // Tutor Management
                case 'tutors':
                    $controller->tutors();
                    break;
                case 'tutors-create':
                    $controller->createTutor();
                    break;
                case 'tutors-store':
                    $controller->storeTutor();
                    break;
                case 'tutors-edit':
                    $controller->editTutor();
                    break;
                case 'tutors-update':
                    $controller->updateTutor();
                    break;
                case 'tutors-delete':
                    $controller->deleteTutor();
                    break;

                // Student Management
                case 'students':
                    $controller->students();
                    break;
                case 'students-create':
                    $controller->createStudent();
                    break;
                case 'students-store':
                    $controller->storeStudent();
                    break;
                case 'students-edit':
                    $controller->editStudent();
                    break;
                case 'students-update':
                    $controller->updateStudent();
                    break;
                case 'students-delete':
                    $controller->deleteStudent();
                    break;

                // Subject Management
                case 'subjects':
                    $controller->subjects();
                    break;
                case 'subjects-create':
                    $controller->createSubject();
                    break;
                case 'subjects-store':
                    $controller->storeSubject();
                    break;
                case 'subjects-edit':
                    $controller->editSubject();
                    break;
                case 'subjects-update':
                    $controller->updateSubject();
                    break;
                case 'subjects-delete':
                    $controller->deleteSubject();
                    break;

                // Class Management
                case 'classes':
                    $controller->classes();
                    break;
                case 'classes-create':
                    $controller->createClass();
                    break;
                case 'classes-store':
                    $controller->storeClass();
                    break;
                case 'classes-edit':
                    $controller->editClass();
                    break;
                case 'classes-update':
                    $controller->updateClass();
                    break;
                case 'classes-delete':
                    $controller->deleteClass();
                    break;
                case 'classes-assign':
                    $controller->assignTutor();
                    break;
                case 'classes-enroll':
                    $controller->enrollStudent();
                    break;
                case 'classes-unenroll':
                    $controller->unenrollStudent();
                    break;

                // Attendance
                case 'attendance':
                    $controller->attendance();
                    break;

                // Payments
                case 'payments':
                    $controller->payments();
                    break;
                case 'payments-record':
                    $controller->recordPayment();
                    break;
                case 'payments-store':
                    $controller->storePayment();
                    break;
                case 'payment-receipt':
                    $controller->paymentReceipt();
                    break;
                case 'payment-download':
                    $controller->downloadReceipt();
                    break;

                // Reports
                case 'reports':
                    $controller->reports();
                    break;
                case 'report-attendance':
                    $controller->attendanceReport();
                    break;
                case 'report-payments':
                    $controller->paymentReport();
                    break;
                case 'report-students':
                    $controller->studentReport();
                    break;
                case 'export-students':
                    $controller->exportStudents();
                    break;
                case 'export-payments':
                    $controller->exportPayments();
                    break;

                default:
                    $controller->dashboard();
            }
            break;

        // ==========================================
        // TUTOR ROUTES
        // ==========================================
        case 'tutor':
            Auth::requireRole(ROLE_TUTOR);
            require_once __DIR__ . '/controllers/TutorController.php';
            $controller = new TutorController();

            switch ($action) {
                case 'index':
                case 'dashboard':
                    $controller->dashboard();
                    break;

                case 'classes':
                    $controller->classes();
                    break;
                case 'classes-create':
                    $controller->createClass();
                    break;
                case 'classes-store':
                    $controller->storeClass();
                    break;

                case 'attendance':
                    $controller->attendance();
                    break;
                case 'attendance-mark':
                    $controller->markAttendance();
                    break;
                case 'attendance-store':
                    $controller->storeAttendance();
                    break;

                case 'materials':
                    $controller->materials();
                    break;
                case 'materials-upload':
                    $controller->uploadMaterial();
                    break;
                case 'materials-store':
                    $controller->storeMaterial();
                    break;
                case 'materials-delete':
                    $controller->deleteMaterial();
                    break;

                case 'profile':
                    $controller->profile();
                    break;
                case 'profile-update':
                    $controller->updateProfile();
                    break;

                default:
                    $controller->dashboard();
            }
            break;

        // ==========================================
        // STUDENT ROUTES
        // ==========================================
        case 'student':
            Auth::requireRole(ROLE_STUDENT);
            require_once __DIR__ . '/controllers/StudentController.php';
            $controller = new StudentController();

            switch ($action) {
                case 'index':
                case 'dashboard':
                    $controller->dashboard();
                    break;

                case 'subjects':
                    $controller->subjects();
                    break;

                case 'available-classes':
                    $controller->availableClasses();
                    break;

                case 'enroll':
                    $controller->enroll();
                    break;

                case 'pay':
                    $controller->pay();
                    break;

                case 'process-payment':
                    $controller->processPayment();
                    break;

                case 'receipt':
                    $controller->receipt();
                    break;

                case 'unenroll':
                    $controller->unenroll();
                    break;

                case 'attendance':
                    $controller->attendance();
                    break;

                case 'payments':
                    $controller->payments();
                    break;

                case 'schedule':
                    $controller->schedule();
                    break;

                case 'materials':
                    $controller->materials();
                    break;
                case 'materials-download':
                    $controller->downloadMaterial();
                    break;

                case 'profile':
                    $controller->profile();
                    break;
                case 'profile-update':
                    $controller->updateProfile();
                    break;

                default:
                    $controller->dashboard();
            }
            break;

        // ==========================================
        // 404 NOT FOUND
        // ==========================================
        default:
            http_response_code(404);
            require_once __DIR__ . '/views/errors/404.php';
    }
} catch (Exception $e) {
    error_log('Application Error: ' . $e->getMessage());
    http_response_code(500);
    require_once __DIR__ . '/views/errors/500.php';
}
