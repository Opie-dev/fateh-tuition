<?php
/**
 * Tutor Controller
 * Handles all tutor module operations
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/TutorAssignment.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Attendance.php';
require_once __DIR__ . '/../models/Material.php';
require_once __DIR__ . '/../models/Subject.php';

class TutorController extends Controller
{
    private User $userModel;
    private ClassModel $classModel;
    private TutorAssignment $assignmentModel;
    private Enrollment $enrollmentModel;
    private Attendance $attendanceModel;
    private Material $materialModel;
    private Subject $subjectModel;

    public function __construct()
    {
        $this->userModel = new User();
        $this->classModel = new ClassModel();
        $this->assignmentModel = new TutorAssignment();
        $this->enrollmentModel = new Enrollment();
        $this->attendanceModel = new Attendance();
        $this->materialModel = new Material();
        $this->subjectModel = new Subject();
    }

    /**
     * Tutor Dashboard
     */
    public function dashboard(): void
    {
        $tutorId = Auth::id();
        
        // Get assigned classes
        $classes = $this->classModel->getByTutor($tutorId);
        
        // Get recent attendance marked by this tutor
        $recentAttendance = $this->attendanceModel->getRecent(5);
        $recentAttendance = array_filter($recentAttendance, fn($a) => $a['tutor_id'] == $tutorId);
        
        // Get materials count
        $materialsCount = $this->materialModel->countByTutor($tutorId);
        
        // Stats
        $stats = [
            'total_classes' => count($classes),
            'total_students' => array_sum(array_column($classes, 'student_count')),
            'materials_uploaded' => $materialsCount,
        ];
        
        $this->render('tutor/dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'classes' => $classes,
            'recentAttendance' => array_slice($recentAttendance, 0, 5)
        ]);
    }

    /**
     * View assigned classes
     */
    public function classes(): void
    {
        $tutorId = Auth::id();
        $classes = $this->classModel->getByTutor($tutorId);
        
        $this->render('tutor/classes', [
            'pageTitle' => 'My Classes',
            'classes' => $classes,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('tutor')],
                ['title' => 'My Classes']
            ]
        ]);
    }

    /**
     * Show create class form
     */
    public function createClass(): void
    {
        $subjects = $this->subjectModel->getForDropdown();
        
        $this->render('tutor/classes/create', [
            'pageTitle' => 'Create New Class',
            'subjects' => $subjects,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('tutor')],
                ['title' => 'My Classes', 'url' => url('tutor', ['action' => 'classes'])],
                ['title' => 'Create New']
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
            redirect(url('tutor', ['action' => 'classes']));
        }

        $tutorId = Auth::id();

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
            redirect(url('tutor', ['action' => 'classes-create']));
        }

        $classId = $this->classModel->create($data);

        // Auto-assign the tutor who created the class
        $this->assignmentModel->assign($tutorId, $classId);

        flash('Class created successfully!', 'success');
        redirect(url('tutor', ['action' => 'classes']));
    }

    /**
     * View attendance page
     */
    public function attendance(): void
    {
        $tutorId = Auth::id();
        $classes = $this->classModel->getByTutor($tutorId);
        
        $this->render('tutor/attendance/index', [
            'pageTitle' => 'Mark Attendance',
            'classes' => $classes,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('tutor')],
                ['title' => 'Attendance']
            ]
        ]);
    }

    /**
     * Mark attendance form
     */
    public function markAttendance(): void
    {
        $tutorId = Auth::id();
        $classId = (int) get('class_id');
        $date = get('date', date('Y-m-d'));
        
        // Verify tutor is assigned to this class
        if (!$this->assignmentModel->isAssigned($tutorId, $classId)) {
            flash('You are not assigned to this class.', 'error');
            redirect(url('tutor', ['action' => 'attendance']));
        }
        
        $class = $this->classModel->getWithDetails($classId);
        $students = $this->classModel->getEnrolledStudents($classId);
        
        // Get existing attendance for this date
        $existingAttendance = $this->attendanceModel->getByClassDate($classId, $date);
        $attendanceMap = [];
        foreach ($existingAttendance as $record) {
            $attendanceMap[$record['student_id']] = $record;
        }
        
        $this->render('tutor/attendance/mark', [
            'pageTitle' => 'Mark Attendance - ' . $class['name'],
            'class' => $class,
            'students' => $students,
            'date' => $date,
            'attendanceMap' => $attendanceMap,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('tutor')],
                ['title' => 'Attendance', 'url' => url('tutor', ['action' => 'attendance'])],
                ['title' => 'Mark Attendance']
            ]
        ]);
    }

    /**
     * Store attendance records
     */
    public function storeAttendance(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('tutor', ['action' => 'attendance']));
        }
        
        $tutorId = Auth::id();
        $classId = (int) $this->input('class_id');
        $date = $this->input('date');
        $attendanceData = $this->input('attendance') ?? [];
        $remarks = $this->input('remarks') ?? [];
        
        // Verify tutor is assigned to this class
        if (!$this->assignmentModel->isAssigned($tutorId, $classId)) {
            flash('You are not assigned to this class.', 'error');
            redirect(url('tutor', ['action' => 'attendance']));
        }
        
        // Save attendance for each student
        foreach ($attendanceData as $studentId => $status) {
            $remark = $remarks[$studentId] ?? '';
            $this->attendanceModel->mark($classId, $studentId, $tutorId, $date, $status, $remark);
        }
        
        flash('Attendance has been saved successfully!', 'success');
        redirect(url('tutor', ['action' => 'attendance']));
    }

    /**
     * View materials
     */
    public function materials(): void
    {
        $tutorId = Auth::id();
        $materials = $this->materialModel->getByTutor($tutorId);
        $classes = $this->classModel->getByTutor($tutorId);
        
        $this->render('tutor/materials/index', [
            'pageTitle' => 'Learning Materials',
            'materials' => $materials,
            'classes' => $classes,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('tutor')],
                ['title' => 'Materials']
            ]
        ]);
    }

    /**
     * Upload material form
     */
    public function uploadMaterial(): void
    {
        $tutorId = Auth::id();
        $classes = $this->classModel->getByTutor($tutorId);
        
        $this->render('tutor/materials/upload', [
            'pageTitle' => 'Upload Material',
            'classes' => $classes,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('tutor')],
                ['title' => 'Materials', 'url' => url('tutor', ['action' => 'materials'])],
                ['title' => 'Upload']
            ]
        ]);
    }

    /**
     * Store uploaded material
     */
    public function storeMaterial(): void
    {
        if (!$this->verifyCsrf()) {
            flash('Invalid security token.', 'error');
            redirect(url('tutor', ['action' => 'materials']));
        }
        
        $tutorId = Auth::id();
        $classId = (int) $this->input('class_id');
        $title = sanitize($this->input('title'));
        $description = sanitize($this->input('description'));
        
        // Verify tutor is assigned to this class
        if (!$this->assignmentModel->isAssigned($tutorId, $classId)) {
            flash('You are not assigned to this class.', 'error');
            redirect(url('tutor', ['action' => 'materials']));
        }
        
        // Handle file upload
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            flash('Please select a file to upload.', 'error');
            redirect(url('tutor', ['action' => 'materials-upload']));
        }
        
        $uploadDir = MATERIALS_PATH . $classId . '/';
        $result = uploadFile($_FILES['file'], $uploadDir);
        
        if (!$result['success']) {
            flash($result['message'], 'error');
            redirect(url('tutor', ['action' => 'materials-upload']));
        }
        
        // Save material record
        $this->materialModel->create([
            'class_id' => $classId,
            'tutor_id' => $tutorId,
            'title' => $title,
            'description' => $description,
            'file_name' => $result['file_name'],
            'file_path' => $result['file_path'],
            'file_type' => $result['file_type'],
            'file_size' => $result['file_size']
        ]);
        
        flash('Material uploaded successfully!', 'success');
        redirect(url('tutor', ['action' => 'materials']));
    }

    /**
     * Delete material
     */
    public function deleteMaterial(): void
    {
        $tutorId = Auth::id();
        $materialId = (int) get('id');
        
        $material = $this->materialModel->find($materialId);
        
        if (!$material || $material['tutor_id'] !== $tutorId) {
            flash('Material not found or access denied.', 'error');
            redirect(url('tutor', ['action' => 'materials']));
        }
        
        // Delete file (convert relative path to absolute)
        $absolutePath = __DIR__ . '/../public/' . $material['file_path'];
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
        
        // Delete record
        $this->materialModel->delete($materialId);
        
        flash('Material deleted successfully!', 'success');
        redirect(url('tutor', ['action' => 'materials']));
    }

    /**
     * View profile
     */
    public function profile(): void
    {
        $user = Auth::user();
        
        $this->render('tutor/profile', [
            'pageTitle' => 'My Profile',
            'user' => $user,
            'breadcrumb' => [
                ['title' => 'Dashboard', 'url' => url('tutor')],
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
            redirect(url('tutor', ['action' => 'profile']));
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
                redirect(url('tutor', ['action' => 'profile']));
            }
            
            $data['password'] = Auth::hashPassword($password);
        }
        
        $this->userModel->update($userId, $data);
        
        // Update session name
        $_SESSION['user_name'] = $data['name'];
        
        flash('Profile updated successfully!', 'success');
        redirect(url('tutor', ['action' => 'profile']));
    }
}
