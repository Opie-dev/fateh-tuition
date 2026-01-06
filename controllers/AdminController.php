<?php

/**
 * Admin Controller
 * Handles all admin module operations
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/TutorAssignment.php';
require_once __DIR__ . '/../models/Attendance.php';
require_once __DIR__ . '/../models/Payment.php';

class AdminController extends Controller
{
    private User $userModel;
    private Subject $subjectModel;
    private ClassModel $classModel;
    private Enrollment $enrollmentModel;
    private TutorAssignment $tutorAssignmentModel;
    private Attendance $attendanceModel;
    private Payment $paymentModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->subjectModel = new Subject();
        $this->classModel = new ClassModel();
        $this->enrollmentModel = new Enrollment();
        $this->tutorAssignmentModel = new TutorAssignment();
        $this->attendanceModel = new Attendance();
        $this->paymentModel = new Payment();
    }

    /**
     * Admin Dashboard
     */
    public function dashboard(): void
    {
        // Get statistics
        $stats = [
            'total_students' => $this->userModel->countStudents(STATUS_ACTIVE),
            'total_tutors' => $this->userModel->countTutors(STATUS_ACTIVE),
            'total_classes' => $this->classModel->countActive(),
            'unpaid_fees' => $this->paymentModel->countUnpaid(),
        ];

        // Get recent data
        $recentStudents = $this->userModel->getRecentUsers(5, ROLE_STUDENT);
        $recentPayments = $this->paymentModel->getRecent(5);
        $recentAttendance = $this->attendanceModel->getRecent(5);

        // Payment summary for current month
        $paymentSummary = $this->paymentModel->getSummary(currentMonth());

        $this->render('admin/dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'recentStudents' => $recentStudents,
            'recentPayments' => $recentPayments,
            'recentAttendance' => $recentAttendance,
            'paymentSummary' => $paymentSummary
        ]);
    }

    // ==========================================
    // TUTOR MANAGEMENT
    // ==========================================

    /**
     * List all tutors
     */
    public function tutors(): void
    {
        $tutors = $this->userModel->getTutors();

        $this->render('admin/tutors/index', [
            'pageTitle' => 'Manage Tutors',
            'tutors' => $tutors,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Tutors']
            ]
        ]);
    }

    /**
     * Show create tutor form
     */
    public function createTutor(): void
    {
        $this->render('admin/tutors/create', [
            'pageTitle' => 'Add New Tutor',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Tutors', 'url' => url('admin', ['action' => 'tutors'])],
                ['title' => 'Add New']
            ]
        ]);
    }

    /**
     * Store new tutor
     */
    public function storeTutor(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'tutors']));
        }

        $data = [
            'name' => sanitize($this->input('name')),
            'email' => sanitize($this->input('email')),
            'phone' => sanitize($this->input('phone')),
            'address' => sanitize($this->input('address')),
            'password' => $this->input('password')
        ];

        $errors = $this->validate($data, [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        if (!empty($errors)) {
            flashOldInput($data);
            flash(implode(' ', $errors), 'error');
            redirect(url('admin', ['action' => 'tutors-create']));
        }

        $this->userModel->create([
            'role' => ROLE_TUTOR,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'password' => Auth::hashPassword($data['password']),
            'status' => STATUS_ACTIVE
        ]);

        flash('Tutor added successfully!', 'success');
        redirect(url('admin', ['action' => 'tutors']));
    }

    /**
     * Show edit tutor form
     */
    public function editTutor(): void
    {
        $id = (int) get('id');
        $tutor = $this->userModel->find($id);

        if (!$tutor || $tutor['role'] !== ROLE_TUTOR) {
            flash('Tutor not found.', 'error');
            redirect(url('admin', ['action' => 'tutors']));
        }

        $this->render('admin/tutors/edit', [
            'pageTitle' => 'Edit Tutor',
            'tutor' => $tutor,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Tutors', 'url' => url('admin', ['action' => 'tutors'])],
                ['title' => 'Edit']
            ]
        ]);
    }

    /**
     * Update tutor
     */
    public function updateTutor(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'tutors']));
        }

        $id = (int) $this->input('id');
        $tutor = $this->userModel->find($id);

        if (!$tutor || $tutor['role'] !== ROLE_TUTOR) {
            flash('Tutor not found.', 'error');
            redirect(url('admin', ['action' => 'tutors']));
        }

        $data = [
            'name' => sanitize($this->input('name')),
            'email' => sanitize($this->input('email')),
            'phone' => sanitize($this->input('phone')),
            'address' => sanitize($this->input('address')),
            'status' => sanitize($this->input('status'))
        ];

        // Check email uniqueness
        if ($this->userModel->emailExists($data['email'], $id)) {
            flash('Email is already taken.', 'error');
            redirect(url('admin', ['action' => 'tutors-edit', 'id' => $id]));
        }

        // Update password if provided
        $password = $this->input('password');
        if (!empty($password)) {
            $data['password'] = Auth::hashPassword($password);
        }

        $this->userModel->update($id, $data);

        flash('Tutor updated successfully!', 'success');
        redirect(url('admin', ['action' => 'tutors']));
    }

    /**
     * Delete tutor
     */
    public function deleteTutor(): void
    {
        $id = (int) get('id');
        $tutor = $this->userModel->find($id);

        if (!$tutor || $tutor['role'] !== ROLE_TUTOR) {
            flash('Tutor not found.', 'error');
            redirect(url('admin', ['action' => 'tutors']));
        }

        $this->userModel->delete($id);
        flash('Tutor deleted successfully!', 'success');
        redirect(url('admin', ['action' => 'tutors']));
    }

    // ==========================================
    // STUDENT MANAGEMENT
    // ==========================================

    /**
     * List all students
     */
    public function students(): void
    {
        $students = $this->userModel->getStudents();

        $this->render('admin/students/index', [
            'pageTitle' => 'Manage Students',
            'students' => $students,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Students']
            ]
        ]);
    }

    /**
     * Show create student form
     */
    public function createStudent(): void
    {
        $this->render('admin/students/create', [
            'pageTitle' => 'Add New Student',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Students', 'url' => url('admin', ['action' => 'students'])],
                ['title' => 'Add New']
            ]
        ]);
    }

    /**
     * Store new student
     */
    public function storeStudent(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'students']));
        }

        $data = [
            'name' => sanitize($this->input('name')),
            'email' => sanitize($this->input('email')),
            'phone' => sanitize($this->input('phone')),
            'address' => sanitize($this->input('address')),
            'password' => $this->input('password')
        ];

        $errors = $this->validate($data, [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        if (!empty($errors)) {
            flashOldInput($data);
            flash(implode(' ', $errors), 'error');
            redirect(url('admin', ['action' => 'students-create']));
        }

        $this->userModel->create([
            'role' => ROLE_STUDENT,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'password' => Auth::hashPassword($data['password']),
            'status' => STATUS_ACTIVE
        ]);

        flash('Student added successfully!', 'success');
        redirect(url('admin', ['action' => 'students']));
    }

    /**
     * Show edit student form
     */
    public function editStudent(): void
    {
        $id = (int) get('id');
        $student = $this->userModel->getUserWithStats($id);

        if (!$student || $student['role'] !== ROLE_STUDENT) {
            flash('Student not found.', 'error');
            redirect(url('admin', ['action' => 'students']));
        }

        $enrollments = $this->enrollmentModel->getByStudent($id);

        $this->render('admin/students/edit', [
            'pageTitle' => 'Edit Student',
            'student' => $student,
            'enrollments' => $enrollments,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Students', 'url' => url('admin', ['action' => 'students'])],
                ['title' => 'Edit']
            ]
        ]);
    }

    /**
     * Update student
     */
    public function updateStudent(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'students']));
        }

        $id = (int) $this->input('id');
        $student = $this->userModel->find($id);

        if (!$student || $student['role'] !== ROLE_STUDENT) {
            flash('Student not found.', 'error');
            redirect(url('admin', ['action' => 'students']));
        }

        $data = [
            'name' => sanitize($this->input('name')),
            'email' => sanitize($this->input('email')),
            'phone' => sanitize($this->input('phone')),
            'address' => sanitize($this->input('address')),
            'status' => sanitize($this->input('status'))
        ];

        if ($this->userModel->emailExists($data['email'], $id)) {
            flash('Email is already taken.', 'error');
            redirect(url('admin', ['action' => 'students-edit', 'id' => $id]));
        }

        $password = $this->input('password');
        if (!empty($password)) {
            $data['password'] = Auth::hashPassword($password);
        }

        $this->userModel->update($id, $data);

        flash('Student updated successfully!', 'success');
        redirect(url('admin', ['action' => 'students']));
    }

    /**
     * Delete student
     */
    public function deleteStudent(): void
    {
        $id = (int) get('id');
        $student = $this->userModel->find($id);

        if (!$student || $student['role'] !== ROLE_STUDENT) {
            flash('Student not found.', 'error');
            redirect(url('admin', ['action' => 'students']));
        }

        $this->userModel->delete($id);
        flash('Student deleted successfully!', 'success');
        redirect(url('admin', ['action' => 'students']));
    }

    // ==========================================
    // SUBJECT MANAGEMENT
    // ==========================================

    /**
     * List all subjects
     */
    public function subjects(): void
    {
        $subjects = $this->subjectModel->getWithClassCount();

        $this->render('admin/subjects/index', [
            'pageTitle' => 'Manage Subjects',
            'subjects' => $subjects,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Subjects']
            ]
        ]);
    }

    /**
     * Show create subject form
     */
    public function createSubject(): void
    {
        $this->render('admin/subjects/create', [
            'pageTitle' => 'Add New Subject',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Subjects', 'url' => url('admin', ['action' => 'subjects'])],
                ['title' => 'Add New']
            ]
        ]);
    }

    /**
     * Store new subject
     */
    public function storeSubject(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'subjects']));
        }

        $data = [
            'name' => sanitize($this->input('name')),
            'description' => sanitize($this->input('description')),
            'status' => STATUS_ACTIVE
        ];

        $errors = $this->validate($data, [
            'name' => 'required|min:2|max:100'
        ]);

        if (!empty($errors)) {
            flash(implode(' ', $errors), 'error');
            redirect(url('admin', ['action' => 'subjects-create']));
        }

        $this->subjectModel->create($data);
        flash('Subject added successfully!', 'success');
        redirect(url('admin', ['action' => 'subjects']));
    }

    /**
     * Show edit subject form
     */
    public function editSubject(): void
    {
        $id = (int) get('id');
        $subject = $this->subjectModel->find($id);

        if (!$subject) {
            flash('Subject not found.', 'error');
            redirect(url('admin', ['action' => 'subjects']));
        }

        $this->render('admin/subjects/edit', [
            'pageTitle' => 'Edit Subject',
            'subject' => $subject,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Subjects', 'url' => url('admin', ['action' => 'subjects'])],
                ['title' => 'Edit']
            ]
        ]);
    }

    /**
     * Update subject
     */
    public function updateSubject(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'subjects']));
        }

        $id = (int) $this->input('id');
        $data = [
            'name' => sanitize($this->input('name')),
            'description' => sanitize($this->input('description')),
            'status' => sanitize($this->input('status'))
        ];

        $this->subjectModel->update($id, $data);
        flash('Subject updated successfully!', 'success');
        redirect(url('admin', ['action' => 'subjects']));
    }

    /**
     * Delete subject
     */
    public function deleteSubject(): void
    {
        $id = (int) get('id');

        if ($this->subjectModel->hasClasses($id)) {
            flash('Cannot delete subject with existing classes.', 'error');
            redirect(url('admin', ['action' => 'subjects']));
        }

        $this->subjectModel->delete($id);
        flash('Subject deleted successfully!', 'success');
        redirect(url('admin', ['action' => 'subjects']));
    }

    // ==========================================
    // CLASS MANAGEMENT
    // ==========================================

    /**
     * List all classes
     */
    public function classes(): void
    {
        $classes = $this->classModel->getAllWithSubject();

        $this->render('admin/classes/index', [
            'pageTitle' => 'Manage Classes',
            'classes' => $classes,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Classes']
            ]
        ]);
    }

    /**
     * Show create class form
     */
    public function createClass(): void
    {
        $subjects = $this->subjectModel->getForDropdown();
        $tutors = $this->userModel->getTutorsForDropdown();

        $this->render('admin/classes/create', [
            'pageTitle' => 'Add New Class',
            'subjects' => $subjects,
            'tutors' => $tutors,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Classes', 'url' => url('admin', ['action' => 'classes'])],
                ['title' => 'Add New']
            ]
        ]);
    }

    /**
     * Store new class
     */
    public function storeClass(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'classes']));
        }

        $data = [
            'subject_id' => (int) $this->input('subject_id'),
            'name' => sanitize($this->input('name')),
            'description' => sanitize($this->input('description')),
            'schedule_day' => sanitize($this->input('schedule_day')),
            'schedule_time' => $this->input('schedule_time'),
            'schedule_end_time' => $this->input('schedule_end_time'),
            'room' => sanitize($this->input('room')),
            'monthly_fee' => (float) $this->input('monthly_fee'),
            'max_students' => (int) $this->input('max_students', 30),
            'status' => STATUS_ACTIVE
        ];

        $errors = $this->validate($data, [
            'subject_id' => 'required|numeric',
            'name' => 'required|min:2|max:100',
            'monthly_fee' => 'required|numeric'
        ]);

        if (!empty($errors)) {
            flash(implode(' ', $errors), 'error');
            redirect(url('admin', ['action' => 'classes-create']));
        }

        $classId = $this->classModel->create($data);

        // Assign tutor if selected
        $tutorId = (int) $this->input('tutor_id');
        if ($tutorId > 0) {
            $this->tutorAssignmentModel->assign($tutorId, $classId);
        }

        flash('Class added successfully!', 'success');
        redirect(url('admin', ['action' => 'classes']));
    }

    /**
     * Show edit class form
     */
    public function editClass(): void
    {
        $id = (int) get('id');
        $class = $this->classModel->getWithDetails($id);

        if (!$class) {
            flash('Class not found.', 'error');
            redirect(url('admin', ['action' => 'classes']));
        }

        $subjects = $this->subjectModel->getForDropdown();
        $tutors = $this->userModel->getTutorsForDropdown();
        $assignedTutor = $this->tutorAssignmentModel->getByClass($id);
        $enrolledStudents = $this->classModel->getEnrolledStudents($id);
        $availableStudents = $this->userModel->getStudentsForDropdown();

        $this->render('admin/classes/edit', [
            'pageTitle' => 'Edit Class',
            'class' => $class,
            'subjects' => $subjects,
            'tutors' => $tutors,
            'assignedTutor' => $assignedTutor,
            'enrolledStudents' => $enrolledStudents,
            'availableStudents' => $availableStudents,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Classes', 'url' => url('admin', ['action' => 'classes'])],
                ['title' => 'Edit']
            ]
        ]);
    }

    /**
     * Update class
     */
    public function updateClass(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'classes']));
        }

        $id = (int) $this->input('id');

        $data = [
            'subject_id' => (int) $this->input('subject_id'),
            'name' => sanitize($this->input('name')),
            'description' => sanitize($this->input('description')),
            'schedule_day' => sanitize($this->input('schedule_day')),
            'schedule_time' => $this->input('schedule_time'),
            'schedule_end_time' => $this->input('schedule_end_time'),
            'room' => sanitize($this->input('room')),
            'monthly_fee' => (float) $this->input('monthly_fee'),
            'max_students' => (int) $this->input('max_students', 30),
            'status' => sanitize($this->input('status'))
        ];

        $this->classModel->update($id, $data);

        // Update tutor assignment
        $tutorId = (int) $this->input('tutor_id');
        $this->tutorAssignmentModel->unassignFromClass($id);
        if ($tutorId > 0) {
            $this->tutorAssignmentModel->assign($tutorId, $id);
        }

        flash('Class updated successfully!', 'success');
        redirect(url('admin', ['action' => 'classes']));
    }

    /**
     * Delete class
     */
    public function deleteClass(): void
    {
        $id = (int) get('id');

        if ($this->classModel->hasEnrollments($id)) {
            flash('Cannot delete class with enrolled students.', 'error');
            redirect(url('admin', ['action' => 'classes']));
        }

        $this->classModel->delete($id);
        flash('Class deleted successfully!', 'success');
        redirect(url('admin', ['action' => 'classes']));
    }

    /**
     * Assign tutor to class
     */
    public function assignTutor(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            $this->back();
        }

        $classId = (int) $this->input('class_id');
        $tutorId = (int) $this->input('tutor_id');

        $this->tutorAssignmentModel->assign($tutorId, $classId);

        flash('Tutor assigned successfully!', 'success');
        redirect(url('admin', ['action' => 'classes-edit', 'id' => $classId]));
    }

    /**
     * Enroll student in class
     */
    public function enrollStudent(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            $this->back();
        }

        $classId = (int) $this->input('class_id');
        $studentId = (int) $this->input('student_id');

        if ($this->enrollmentModel->isEnrolled($studentId, $classId)) {
            flash('Student is already enrolled in this class.', 'error');
        } else {
            // Enroll the student
            $this->enrollmentModel->enroll($studentId, $classId);

            // Get class details for the fee amount
            $class = $this->classModel->find($classId);
            $monthlyFee = $class['monthly_fee'] ?? 0;

            // Create unpaid payment record for current month
            $currentMonth = currentMonth();
            if (!$this->paymentModel->paymentExists($studentId, $classId, $currentMonth)) {
                $this->paymentModel->record([
                    'student_id' => $studentId,
                    'class_id' => $classId,
                    'month' => $currentMonth,
                    'amount' => $monthlyFee,
                    'status' => PAYMENT_UNPAID,
                    'payment_date' => null,
                    'payment_method' => null,
                    'notes' => 'Auto-generated on enrollment',
                    'recorded_by' => Auth::id()
                ]);
            }

            flash('Student enrolled successfully! Payment record created.', 'success');
        }

        redirect(url('admin', ['action' => 'classes-edit', 'id' => $classId]));
    }

    /**
     * Unenroll student from class
     */
    public function unenrollStudent(): void
    {
        $classId = (int) get('class_id');
        $studentId = (int) get('student_id');

        if ($classId && $studentId) {
            $this->enrollmentModel->drop($studentId, $classId);
            flash('Student removed from class.', 'success');
        }

        redirect(url('admin', ['action' => 'classes-edit', 'id' => $classId]));
    }

    // ==========================================
    // ATTENDANCE
    // ==========================================

    /**
     * View all attendance records
     */
    public function attendance(): void
    {
        $classId = (int) get('class_id');
        $month = get('month', currentMonth());

        $classes = $this->classModel->getForDropdown();
        $attendance = [];

        if ($classId > 0) {
            $attendance = $this->attendanceModel->getByClass($classId, $month);
        }

        $this->render('admin/attendance/index', [
            'pageTitle' => 'Attendance Records',
            'classes' => $classes,
            'attendance' => $attendance,
            'selectedClass' => $classId,
            'selectedMonth' => $month,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Attendance']
            ]
        ]);
    }

    // ==========================================
    // PAYMENTS
    // ==========================================

    /**
     * View all payments
     */
    public function payments(): void
    {
        $month = get('month');
        $status = get('status');

        $payments = $this->paymentModel->getAll($month, $status);
        $summary = $this->paymentModel->getSummary($month);

        $this->render('admin/payments/index', [
            'pageTitle' => 'Payment Records',
            'payments' => $payments,
            'summary' => $summary,
            'selectedMonth' => $month,
            'selectedStatus' => $status,
            'months' => getMonthsArray(12),
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Payments']
            ]
        ]);
    }

    /**
     * Show record payment form
     */
    public function recordPayment(): void
    {
        $students = $this->userModel->getStudentsForDropdown();
        $classes = $this->classModel->getForDropdown();

        $this->render('admin/payments/record', [
            'pageTitle' => 'Record Payment',
            'students' => $students,
            'classes' => $classes,
            'months' => getMonthsArray(12),
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Payments', 'url' => url('admin', ['action' => 'payments'])],
                ['title' => 'Record Payment']
            ]
        ]);
    }

    /**
     * Store payment record
     */
    public function storePayment(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('admin', ['action' => 'payments']));
        }

        $data = [
            'student_id' => (int) $this->input('student_id'),
            'class_id' => (int) $this->input('class_id'),
            'month' => $this->input('month'),
            'amount' => (float) $this->input('amount'),
            'status' => $this->input('status'),
            'payment_date' => $this->input('payment_date'),
            'payment_method' => sanitize($this->input('payment_method')),
            'notes' => sanitize($this->input('notes')),
            'recorded_by' => Auth::id()
        ];

        $errors = $this->validate($data, [
            'student_id' => 'required|numeric',
            'class_id' => 'required|numeric',
            'month' => 'required',
            'amount' => 'required|numeric'
        ]);

        if (!empty($errors)) {
            flash(implode(' ', $errors), 'error');
            redirect(url('admin', ['action' => 'payments-record']));
        }

        $this->paymentModel->record($data);
        flash('Payment recorded successfully!', 'success');
        redirect(url('admin', ['action' => 'payments']));
    }

    /**
     * View payment receipt
     */
    public function paymentReceipt(): void
    {
        $paymentId = (int) get('id');
        $payment = $this->paymentModel->getWithDetails($paymentId);

        if (!$payment) {
            flash('Payment record not found.', 'error');
            redirect(url('admin', ['action' => 'payments']));
        }

        $this->render('admin/payments/receipt', [
            'pageTitle' => 'Payment Receipt',
            'payment' => $payment,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Payments', 'url' => url('admin', ['action' => 'payments'])],
                ['title' => 'Receipt']
            ]
        ]);
    }

    /**
     * Download payment receipt as PDF
     */
    public function downloadReceipt(): void
    {
        $paymentId = (int) get('id');
        $payment = $this->paymentModel->getWithDetails($paymentId);

        if (!$payment) {
            flash('Payment record not found.', 'error');
            redirect(url('admin', ['action' => 'payments']));
        }

        // Generate HTML for receipt
        ob_start();
        include __DIR__ . '/../views/admin/payments/receipt-pdf.php';
        $html = ob_get_clean();

        // Set headers for PDF download (using browser print)
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        exit;
    }

    // ==========================================
    // REPORTS
    // ==========================================

    /**
     * Reports dashboard
     */
    public function reports(): void
    {
        $this->render('admin/reports/index', [
            'pageTitle' => 'Reports',
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Reports']
            ]
        ]);
    }

    /**
     * Attendance report
     */
    public function attendanceReport(): void
    {
        $classId = (int) get('class_id');
        $month = get('month', currentMonth());

        $classes = $this->classModel->getForDropdown();
        $data = [];

        if ($classId > 0) {
            $data = $this->attendanceModel->getByClass($classId, $month);
        }

        $this->render('admin/reports/attendance', [
            'pageTitle' => 'Attendance Report',
            'classes' => $classes,
            'data' => $data,
            'selectedClass' => $classId,
            'selectedMonth' => $month,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Reports', 'url' => url('admin', ['action' => 'reports'])],
                ['title' => 'Attendance Report']
            ]
        ]);
    }

    /**
     * Payment report
     */
    public function paymentReport(): void
    {
        $month = get('month', currentMonth());
        $status = get('status');

        $data = $this->paymentModel->getAll($month, $status);
        $summary = $this->paymentModel->getSummary($month);

        $this->render('admin/reports/payments', [
            'pageTitle' => 'Payment Report',
            'data' => $data,
            'summary' => $summary,
            'selectedMonth' => $month,
            'selectedStatus' => $status,
            'months' => getMonthsArray(12),
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Reports', 'url' => url('admin', ['action' => 'reports'])],
                ['title' => 'Payment Report']
            ]
        ]);
    }

    /**
     * Student list report
     */
    public function studentReport(): void
    {
        $classId = (int) get('class_id');
        $status = get('status', 'active');

        $classes = $this->classModel->getForDropdown();

        if ($classId > 0) {
            $data = $this->classModel->getEnrolledStudents($classId);
        } else {
            $data = $this->userModel->getStudents($status);
        }

        $this->render('admin/reports/students', [
            'pageTitle' => 'Student List Report',
            'classes' => $classes,
            'data' => $data,
            'selectedClass' => $classId,
            'selectedStatus' => $status,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('admin')],
                ['title' => 'Reports', 'url' => url('admin', ['action' => 'reports'])],
                ['title' => 'Student List']
            ]
        ]);
    }

    /**
     * Export students to CSV
     */
    public function exportStudents(): void
    {
        $classId = (int) get('class_id');
        $status = get('status', 'active');

        if ($classId > 0) {
            $data = $this->classModel->getEnrolledStudents($classId);
            $filename = 'class_students_' . date('Y-m-d') . '.csv';
        } else {
            $data = $this->userModel->getStudents($status);
            $filename = 'all_students_' . date('Y-m-d') . '.csv';
        }

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // CSV header
        fputcsv($output, ['#', 'Name', 'Email', 'Phone', 'Status', 'Registered']);

        // Data rows
        foreach ($data as $index => $student) {
            fputcsv($output, [
                $index + 1,
                $student['name'],
                $student['email'],
                $student['phone'] ?? '',
                $student['status'] ?? 'active',
                $student['created_at'] ?? $student['enrolled_date'] ?? ''
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * Export payments to CSV
     */
    public function exportPayments(): void
    {
        $month = get('month', currentMonth());
        $status = get('status');

        $data = $this->paymentModel->getAll($month, $status);
        $filename = 'payments_' . $month . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // CSV header
        fputcsv($output, ['#', 'Receipt No', 'Student', 'Class', 'Month', 'Amount (RM)', 'Status', 'Payment Date']);

        // Data rows
        foreach ($data as $index => $payment) {
            fputcsv($output, [
                $index + 1,
                $payment['receipt_no'],
                $payment['student_name'],
                $payment['class_name'],
                $payment['month'],
                number_format($payment['amount'], 2),
                $payment['status'],
                $payment['payment_date'] ?? ''
            ]);
        }

        fclose($output);
        exit;
    }
}
