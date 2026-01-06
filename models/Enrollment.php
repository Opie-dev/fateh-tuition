<?php
/**
 * Enrollment Model
 * Handles student enrollment database operations
 */

require_once __DIR__ . '/../core/Model.php';

class Enrollment extends Model
{
    protected string $table = 'enrollments';
    
    protected array $fillable = [
        'student_id',
        'class_id',
        'enrolled_date',
        'status'
    ];

    /**
     * Enroll student to class (handles re-enrollment)
     */
    public function enroll(int $studentId, int $classId): int
    {
        // Check if enrollment exists (including dropped status)
        $existing = $this->firstWhere([
            'student_id' => $studentId,
            'class_id' => $classId
        ]);
        
        if ($existing) {
            // Re-activate existing enrollment
            $this->update($existing['id'], [
                'status' => ENROLLMENT_ACTIVE,
                'enrolled_date' => date('Y-m-d')
            ]);
            return $existing['id'];
        }
        
        // Create new enrollment
        return $this->create([
            'student_id' => $studentId,
            'class_id' => $classId,
            'enrolled_date' => date('Y-m-d'),
            'status' => ENROLLMENT_ACTIVE
        ]);
    }

    /**
     * Check if student is enrolled in class
     */
    public function isEnrolled(int $studentId, int $classId): bool
    {
        return $this->firstWhere([
            'student_id' => $studentId,
            'class_id' => $classId,
            'status' => ENROLLMENT_ACTIVE
        ]) !== null;
    }

    /**
     * Drop student from class
     */
    public function drop(int $studentId, int $classId): bool
    {
        $enrollment = $this->firstWhere([
            'student_id' => $studentId,
            'class_id' => $classId
        ]);
        
        if ($enrollment) {
            return $this->update($enrollment['id'], ['status' => ENROLLMENT_DROPPED]);
        }
        
        return false;
    }

    /**
     * Get enrollment with details
     */
    public function getWithDetails(int $id): ?array
    {
        $sql = "SELECT e.*, u.name as student_name, u.email as student_email,
                c.name as class_name, s.name as subject_name
                FROM {$this->table} e
                JOIN users u ON e.student_id = u.id
                JOIN classes c ON e.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                WHERE e.id = ?";
        return Database::fetch($sql, [$id]);
    }

    /**
     * Get all enrollments for a class
     */
    public function getByClass(int $classId): array
    {
        $sql = "SELECT e.*, u.name as student_name, u.email as student_email, u.phone
                FROM {$this->table} e
                JOIN users u ON e.student_id = u.id
                WHERE e.class_id = ? AND e.status = 'active'
                ORDER BY u.name ASC";
        return Database::fetchAll($sql, [$classId]);
    }

    /**
     * Get all enrollments for a student
     */
    public function getByStudent(int $studentId): array
    {
        $sql = "SELECT e.*, c.name as class_name, s.name as subject_name,
                c.schedule_day, c.schedule_time, c.monthly_fee
                FROM {$this->table} e
                JOIN classes c ON e.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                WHERE e.student_id = ?
                ORDER BY e.status ASC, c.name ASC";
        return Database::fetchAll($sql, [$studentId]);
    }

    /**
     * Count active enrollments
     */
    public function countActive(): int
    {
        return $this->countWhere(['status' => ENROLLMENT_ACTIVE]);
    }

    /**
     * Count active enrollments for a specific class
     */
    public function countByClass(int $classId): int
    {
        return $this->countWhere([
            'class_id' => $classId,
            'status' => ENROLLMENT_ACTIVE
        ]);
    }
}
