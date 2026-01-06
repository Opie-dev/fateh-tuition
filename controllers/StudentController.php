<?php
/**
 * Student Controller
 * Handles all student module operations
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Attendance.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../models/Material.php';

class StudentController extends Controller
{
    private User $userModel;
    private ClassModel $classModel;
    private Enrollment $enrollmentModel;
    private Attendance $attendanceModel;
    private Payment $paymentModel;
    private Material $materialModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->classModel = new ClassModel();
        $this->enrollmentModel = new Enrollment();
        $this->attendanceModel = new Attendance();
        $this->paymentModel = new Payment();
        $this->materialModel = new Material();
    }

    /**
     * Student Dashboard
     */
    public function dashboard(): void
    {
        $studentId = Auth::id();
        
        // Get enrolled classes
        $classes = $this->classModel->getByStudent($studentId);
        
        // Get attendance summary
        $attendanceSummary = $this->attendanceModel->getStudentSummary($studentId);
        
        // Get unpaid fees
        $unpaidPayments = $this->paymentModel->getUnpaidByStudent($studentId);
        
        // Stats
        $stats = [
            'enrolled_classes' => count($classes),
            'attendance_rate' => $attendanceSummary['attendance_rate'] ?? 0,
            'unpaid_fees' => count($unpaidPayments),
        ];
        
        $this->render('student/dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'classes' => $classes,
            'unpaidPayments' => $unpaidPayments,
            'attendanceSummary' => $attendanceSummary
        ]);
    }

    /**
     * View enrolled subjects
     */
    public function subjects(): void
    {
        $studentId = Auth::id();
        $classes = $this->classModel->getByStudent($studentId);
        
        $this->render('student/subjects', [
            'pageTitle' => 'My Subjects',
            'classes' => $classes,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'My Subjects']
            ]
        ]);
    }

    /**
     * View available classes for enrollment
     */
    public function availableClasses(): void
    {
        $studentId = Auth::id();
        
        // Get all active classes
        $allClasses = $this->classModel->getAllWithSubject();
        
        // Get student's enrolled class IDs
        $enrolledClasses = $this->classModel->getByStudent($studentId);
        $enrolledClassIds = array_column($enrolledClasses, 'id');
        
        // Filter out already enrolled classes
        $availableClasses = array_filter($allClasses, function($class) use ($enrolledClassIds) {
            return !in_array($class['id'], $enrolledClassIds) && $class['status'] === 'active';
        });
        
        $this->render('student/available_classes', [
            'pageTitle' => 'Available Classes',
            'classes' => $availableClasses,
            'enrolledCount' => count($enrolledClasses),
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'Available Classes']
            ]
        ]);
    }

    /**
     * Enroll self in a class - redirect to payment page
     */
    public function enroll(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        $studentId = Auth::id();
        $classId = (int) $this->input('class_id');

        // Check if class exists and is active
        $class = $this->classModel->find($classId);
        if (!$class || $class['status'] !== 'active') {
            flash('Class not found or not available.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        // Check if already enrolled
        if ($this->enrollmentModel->isEnrolled($studentId, $classId)) {
            flash('You are already enrolled in this class.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        // Check max students limit
        $enrolledCount = $this->enrollmentModel->countByClass($classId);
        if ($class['max_students'] > 0 && $enrolledCount >= $class['max_students']) {
            flash('This class is full. Please choose another class.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        // Store class info in session for payment page
        $_SESSION['pending_enrollment'] = [
            'class_id' => $classId,
            'class_name' => $class['name'],
            'monthly_fee' => $class['monthly_fee'],
            'student_id' => $studentId
        ];

        // Redirect to payment page
        redirect(url('student', ['action' => 'pay']));
    }

    /**
     * Show payment page for enrollment
     */
    public function pay(): void
    {
        // Check if there's a pending enrollment
        if (!isset($_SESSION['pending_enrollment'])) {
            flash('No pending enrollment found.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        $pending = $_SESSION['pending_enrollment'];
        $class = $this->classModel->find($pending['class_id']);

        if (!$class) {
            unset($_SESSION['pending_enrollment']);
            flash('Class not found.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        $this->render('student/pay', [
            'pageTitle' => 'Complete Payment',
            'class' => $class,
            'monthlyFee' => $pending['monthly_fee'],
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'Available Classes', 'url' => url('student', ['action' => 'available-classes'])],
                ['title' => 'Payment']
            ]
        ]);
    }

    /**
     * Process payment and complete enrollment
     */
    public function processPayment(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        // Check if there's a pending enrollment
        if (!isset($_SESSION['pending_enrollment'])) {
            flash('No pending enrollment found.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        $pending = $_SESSION['pending_enrollment'];
        $studentId = $pending['student_id'];
        $classId = $pending['class_id'];
        $amount = (float) $this->input('amount');
        $paymentMethod = sanitize($this->input('payment_method'));

        // Validate amount
        if ($amount <= 0) {
            flash('Please enter a valid payment amount.', 'error');
            redirect(url('student', ['action' => 'pay']));
        }

        // Get class info
        $class = $this->classModel->find($classId);
        if (!$class) {
            unset($_SESSION['pending_enrollment']);
            flash('Class not found.', 'error');
            redirect(url('student', ['action' => 'available-classes']));
        }

        // Enroll the student
        $this->enrollmentModel->enroll($studentId, $classId);

        // Determine payment status
        $monthlyFee = $class['monthly_fee'] ?? 0;
        $status = $amount >= $monthlyFee ? PAYMENT_PAID : PAYMENT_PARTIAL;

        // Create payment record
        $currentMonth = currentMonth();
        $paymentId = $this->paymentModel->record([
            'student_id' => $studentId,
            'class_id' => $classId,
            'month' => $currentMonth,
            'amount' => $amount,
            'status' => $status,
            'payment_date' => date('Y-m-d'),
            'payment_method' => $paymentMethod,
            'notes' => 'Self-enrollment payment',
            'recorded_by' => null
        ]);

        // Get payment details for receipt
        $payment = $this->paymentModel->getWithDetails($paymentId);

        // Store receipt info in session
        $_SESSION['last_receipt'] = $paymentId;

        // Clear pending enrollment
        unset($_SESSION['pending_enrollment']);

        // Redirect to receipt page
        redirect(url('student', ['action' => 'receipt', 'id' => $paymentId]));
    }

    /**
     * Show payment receipt
     */
    public function receipt(): void
    {
        $studentId = Auth::id();
        $paymentId = (int) get('id');

        $payment = $this->paymentModel->getWithDetails($paymentId);

        // Verify this payment belongs to the student
        if (!$payment || $payment['student_id'] !== $studentId) {
            flash('Receipt not found.', 'error');
            redirect(url('student', ['action' => 'payments']));
        }

        $this->render('student/receipt', [
            'pageTitle' => 'Payment Receipt',
            'payment' => $payment,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'Payment History', 'url' => url('student', ['action' => 'payments'])],
                ['title' => 'Receipt']
            ]
        ]);
    }

    /**
     * Unenroll from a class (drop)
     */
    public function unenroll(): void
    {
        $studentId = Auth::id();
        $classId = (int) get('class_id');

        // Check if enrolled
        if (!$this->enrollmentModel->isEnrolled($studentId, $classId)) {
            flash('You are not enrolled in this class.', 'error');
            redirect(url('student', ['action' => 'subjects']));
        }

        // Drop the enrollment
        $this->enrollmentModel->drop($studentId, $classId);

        flash('You have been unenrolled from the class.', 'success');
        redirect(url('student', ['action' => 'subjects']));
    }

    /**
     * View class schedule
     */
    public function schedule(): void
    {
        $studentId = Auth::id();
        $classes = $this->classModel->getByStudent($studentId);
        
        // Group by day
        $scheduleByDay = [];
        foreach ($classes as $class) {
            $days = explode(',', $class['schedule_day'] ?? '');
            foreach ($days as $day) {
                $day = trim($day);
                if ($day) {
                    $scheduleByDay[$day][] = $class;
                }
            }
        }
        
        // Sort by day of week
        $dayOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        uksort($scheduleByDay, function($a, $b) use ($dayOrder) {
            return array_search($a, $dayOrder) - array_search($b, $dayOrder);
        });
        
        $this->render('student/schedule', [
            'pageTitle' => 'Class Schedule',
            'classes' => $classes,
            'scheduleByDay' => $scheduleByDay,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'Schedule']
            ]
        ]);
    }

    /**
     * View attendance history
     */
    public function attendance(): void
    {
        $studentId = Auth::id();
        $classId = (int) get('class_id');
        $month = get('month');
        
        $classes = $this->classModel->getByStudent($studentId);
        $attendance = $this->attendanceModel->getByStudent($studentId, $classId ?: null, $month ?: null);
        $summary = $this->attendanceModel->getStudentSummary($studentId, $classId ?: null);
        
        $this->render('student/attendance', [
            'pageTitle' => 'My Attendance',
            'classes' => $classes,
            'attendance' => $attendance,
            'summary' => $summary,
            'selectedClass' => $classId,
            'selectedMonth' => $month,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'Attendance']
            ]
        ]);
    }

    /**
     * View payment history
     */
    public function payments(): void
    {
        $studentId = Auth::id();
        $payments = $this->paymentModel->getByStudent($studentId);
        
        // Calculate totals
        $totalPaid = 0;
        $totalUnpaid = 0;
        foreach ($payments as $payment) {
            if ($payment['status'] === 'paid') {
                $totalPaid += $payment['amount'];
            } elseif ($payment['status'] === 'unpaid') {
                $totalUnpaid += $payment['amount'];
            }
        }
        
        $this->render('student/payments', [
            'pageTitle' => 'Payment History',
            'payments' => $payments,
            'totalPaid' => $totalPaid,
            'totalUnpaid' => $totalUnpaid,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'Payments']
            ]
        ]);
    }

    /**
     * View learning materials
     */
    public function materials(): void
    {
        $studentId = Auth::id();
        $materials = $this->materialModel->getByStudent($studentId);
        
        // Group by class
        $materialsByClass = [];
        foreach ($materials as $material) {
            $materialsByClass[$material['class_name']][] = $material;
        }
        
        $this->render('student/materials', [
            'pageTitle' => 'Learning Materials',
            'materials' => $materials,
            'materialsByClass' => $materialsByClass,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'Materials']
            ]
        ]);
    }

    /**
     * Download material
     */
    public function downloadMaterial(): void
    {
        $studentId = Auth::id();
        $materialId = (int) get('id');
        
        $material = $this->materialModel->getWithDetails($materialId);
        
        if (!$material) {
            flash('Material not found.', 'error');
            redirect(url('student', ['action' => 'materials']));
        }
        
        // Verify student is enrolled in the class
        if (!$this->enrollmentModel->isEnrolled($studentId, $material['class_id'])) {
            flash('You do not have access to this material.', 'error');
            redirect(url('student', ['action' => 'materials']));
        }
        
        // Check if file exists
        if (!file_exists($material['file_path'])) {
            flash('File not found.', 'error');
            redirect(url('student', ['action' => 'materials']));
        }
        
        // Increment download count
        $this->materialModel->incrementDownloadCount($materialId);
        
        // Send file for download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $material['file_name'] . '"');
        header('Content-Length: ' . filesize($material['file_path']));
        readfile($material['file_path']);
        exit;
    }

    /**
     * View profile
     */
    public function profile(): void
    {
        $user = Auth::user();
        
        $this->render('student/profile', [
            'pageTitle' => 'My Profile',
            'user' => $user,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('student')],
                ['title' => 'Profile']
            ]
        ]);
    }

    /**
     * Update profile
     */
    public function updateProfile(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('student', ['action' => 'profile']));
        }
        
        $userId = Auth::id();
        
        $data = [
            'name' => sanitize($this->input('name')),
            'phone' => sanitize($this->input('phone')),
            'address' => sanitize($this->input('address'))
        ];
        
        // Update password if provided
        $password = $this->input('password');
        $currentPassword = $this->input('current_password');
        
        if (!empty($password)) {
            $user = $this->userModel->find($userId);
            
            if (!Auth::verifyPassword($currentPassword, $user['password'])) {
                flash('Current password is incorrect.', 'error');
                redirect(url('student', ['action' => 'profile']));
            }
            
            $data['password'] = Auth::hashPassword($password);
        }
        
        $this->userModel->update($userId, $data);
        
        // Update session name
        $_SESSION['user_name'] = $data['name'];
        
        flash('Profile updated successfully!', 'success');
        redirect(url('student', ['action' => 'profile']));
    }
}
