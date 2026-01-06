<?php
/**
 * Class Model
 * Handles class-related database operations
 * Named ClassModel to avoid conflict with PHP's reserved 'class' keyword
 */

require_once __DIR__ . '/../core/Model.php';

class ClassModel extends Model
{
    protected string $table = 'classes';
    
    protected array $fillable = [
        'subject_id',
        'name',
        'description',
        'schedule_day',
        'schedule_time',
        'schedule_end_time',
        'room',
        'monthly_fee',
        'max_students',
        'status'
    ];

    /**
     * Get all classes with subject info
     */
    public function getAllWithSubject(): array
    {
        $sql = "SELECT c.*, s.name as subject_name,
                (SELECT COUNT(*) FROM enrollments e WHERE e.class_id = c.id AND e.status = 'active') as student_count,
                (SELECT u.name FROM tutor_assignments ta 
                 JOIN users u ON ta.tutor_id = u.id 
                 WHERE ta.class_id = c.id AND ta.status = 'active' LIMIT 1) as tutor_name
                FROM {$this->table} c
                JOIN subjects s ON c.subject_id = s.id
                ORDER BY c.name ASC";
        return Database::fetchAll($sql);
    }

    /**
     * Get class with full details
     */
    public function getWithDetails(int $id): ?array
    {
        $sql = "SELECT c.*, s.name as subject_name
                FROM {$this->table} c
                JOIN subjects s ON c.subject_id = s.id
                WHERE c.id = ?";
        return Database::fetch($sql, [$id]);
    }

    /**
     * Get active classes for dropdown
     */
    public function getForDropdown(): array
    {
        $sql = "SELECT c.id, CONCAT(c.name, ' (', s.name, ')') as name 
                FROM {$this->table} c
                JOIN subjects s ON c.subject_id = s.id
                WHERE c.status = ? 
                ORDER BY c.name ASC";
        return Database::fetchAll($sql, [STATUS_ACTIVE]);
    }

    /**
     * Get classes by tutor
     */
    public function getByTutor(int $tutorId): array
    {
        $sql = "SELECT c.*, s.name as subject_name,
                (SELECT COUNT(*) FROM enrollments e WHERE e.class_id = c.id AND e.status = 'active') as student_count
                FROM {$this->table} c
                JOIN subjects s ON c.subject_id = s.id
                JOIN tutor_assignments ta ON c.id = ta.class_id
                WHERE ta.tutor_id = ? AND ta.status = 'active' AND c.status = 'active'
                ORDER BY c.schedule_day, c.schedule_time";
        return Database::fetchAll($sql, [$tutorId]);
    }

    /**
     * Get classes by student
     */
    public function getByStudent(int $studentId): array
    {
        $sql = "SELECT c.*, s.name as subject_name, e.enrolled_date,
                (SELECT u.name FROM tutor_assignments ta 
                 JOIN users u ON ta.tutor_id = u.id 
                 WHERE ta.class_id = c.id AND ta.status = 'active' LIMIT 1) as tutor_name
                FROM {$this->table} c
                JOIN subjects s ON c.subject_id = s.id
                JOIN enrollments e ON c.id = e.class_id
                WHERE e.student_id = ? AND e.status = 'active' AND c.status = 'active'
                ORDER BY c.schedule_day, c.schedule_time";
        return Database::fetchAll($sql, [$studentId]);
    }

    /**
     * Get enrolled students for a class
     */
    public function getEnrolledStudents(int $classId): array
    {
        $sql = "SELECT u.id, u.name, u.email, u.phone, e.enrolled_date, e.status as enrollment_status
                FROM users u
                JOIN enrollments e ON u.id = e.student_id
                WHERE e.class_id = ? AND e.status = 'active'
                ORDER BY u.name ASC";
        return Database::fetchAll($sql, [$classId]);
    }

    /**
     * Get assigned tutor for a class
     */
    public function getAssignedTutor(int $classId): ?array
    {
        $sql = "SELECT u.id, u.name, u.email, u.phone, ta.assigned_date
                FROM users u
                JOIN tutor_assignments ta ON u.id = ta.tutor_id
                WHERE ta.class_id = ? AND ta.status = 'active'
                LIMIT 1";
        return Database::fetch($sql, [$classId]);
    }

    /**
     * Count active classes
     */
    public function countActive(): int
    {
        return $this->countWhere(['status' => STATUS_ACTIVE]);
    }

    /**
     * Check if class has enrollments
     */
    public function hasEnrollments(int $id): bool
    {
        $sql = "SELECT COUNT(*) FROM enrollments WHERE class_id = ?";
        return Database::fetchColumn($sql, [$id]) > 0;
    }
}
