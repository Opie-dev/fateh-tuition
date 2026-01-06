<?php
/**
 * Attendance Model
 * Handles attendance-related database operations
 */

require_once __DIR__ . '/../core/Model.php';

class Attendance extends Model
{
    protected string $table = 'attendance';
    
    protected array $fillable = [
        'class_id',
        'student_id',
        'tutor_id',
        'date',
        'status',
        'remarks'
    ];

    /**
     * Mark attendance for a student
     */
    public function mark(int $classId, int $studentId, int $tutorId, string $date, string $status, string $remarks = ''): int
    {
        // Check if attendance already exists for this date
        $existing = $this->getByClassStudentDate($classId, $studentId, $date);
        
        if ($existing) {
            // Update existing attendance
            $this->update($existing['id'], [
                'status' => $status,
                'remarks' => $remarks
            ]);
            return $existing['id'];
        }
        
        return $this->create([
            'class_id' => $classId,
            'student_id' => $studentId,
            'tutor_id' => $tutorId,
            'date' => $date,
            'status' => $status,
            'remarks' => $remarks
        ]);
    }

    /**
     * Get attendance by class, student, and date
     */
    public function getByClassStudentDate(int $classId, int $studentId, string $date): ?array
    {
        return $this->firstWhere([
            'class_id' => $classId,
            'student_id' => $studentId,
            'date' => $date
        ]);
    }

    /**
     * Get attendance for a class on a specific date
     */
    public function getByClassDate(int $classId, string $date): array
    {
        $sql = "SELECT a.*, u.name as student_name, u.email as student_email
                FROM {$this->table} a
                JOIN users u ON a.student_id = u.id
                WHERE a.class_id = ? AND a.date = ?
                ORDER BY u.name ASC";
        return Database::fetchAll($sql, [$classId, $date]);
    }

    /**
     * Get attendance history for a student
     */
    public function getByStudent(int $studentId, ?int $classId = null, ?string $month = null): array
    {
        $sql = "SELECT a.*, c.name as class_name, s.name as subject_name,
                t.name as tutor_name
                FROM {$this->table} a
                JOIN classes c ON a.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                JOIN users t ON a.tutor_id = t.id
                WHERE a.student_id = ?";
        $params = [$studentId];
        
        if ($classId) {
            $sql .= " AND a.class_id = ?";
            $params[] = $classId;
        }
        
        if ($month) {
            $sql .= " AND DATE_FORMAT(a.date, '%Y-%m') = ?";
            $params[] = $month;
        }
        
        $sql .= " ORDER BY a.date DESC";
        
        return Database::fetchAll($sql, $params);
    }

    /**
     * Get attendance for a class
     */
    public function getByClass(int $classId, ?string $month = null): array
    {
        $sql = "SELECT a.*, u.name as student_name
                FROM {$this->table} a
                JOIN users u ON a.student_id = u.id
                WHERE a.class_id = ?";
        $params = [$classId];
        
        if ($month) {
            $sql .= " AND DATE_FORMAT(a.date, '%Y-%m') = ?";
            $params[] = $month;
        }
        
        $sql .= " ORDER BY a.date DESC, u.name ASC";
        
        return Database::fetchAll($sql, $params);
    }

    /**
     * Get student attendance summary
     */
    public function getStudentSummary(int $studentId, ?int $classId = null): array
    {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late
                FROM {$this->table}
                WHERE student_id = ?";
        $params = [$studentId];
        
        if ($classId) {
            $sql .= " AND class_id = ?";
            $params[] = $classId;
        }
        
        $result = Database::fetch($sql, $params);
        
        // Calculate percentage
        $total = (int) $result['total'];
        if ($total > 0) {
            $result['attendance_rate'] = round((($result['present'] + $result['late']) / $total) * 100, 1);
        } else {
            $result['attendance_rate'] = 0;
        }
        
        return $result;
    }

    /**
     * Get recent attendance records
     */
    public function getRecent(int $limit = 10): array
    {
        $sql = "SELECT a.*, u.name as student_name, c.name as class_name,
                t.name as tutor_name
                FROM {$this->table} a
                JOIN users u ON a.student_id = u.id
                JOIN classes c ON a.class_id = c.id
                JOIN users t ON a.tutor_id = t.id
                ORDER BY a.created_at DESC
                LIMIT {$limit}";
        return Database::fetchAll($sql);
    }

    /**
     * Get attendance dates for a class
     */
    public function getClassDates(int $classId): array
    {
        $sql = "SELECT DISTINCT date FROM {$this->table} 
                WHERE class_id = ? 
                ORDER BY date DESC";
        return Database::fetchAll($sql, [$classId]);
    }
}
