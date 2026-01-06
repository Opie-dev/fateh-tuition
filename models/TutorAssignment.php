<?php
/**
 * Tutor Assignment Model
 * Handles tutor-to-class assignment database operations
 */

require_once __DIR__ . '/../core/Model.php';

class TutorAssignment extends Model
{
    protected string $table = 'tutor_assignments';
    
    protected array $fillable = [
        'tutor_id',
        'class_id',
        'assigned_date',
        'status'
    ];

    /**
     * Assign tutor to class (handles re-assignment)
     */
    public function assign(int $tutorId, int $classId): int
    {
        // First, deactivate any existing assignment for this class
        $this->unassignFromClass($classId);
        
        // Check if this specific tutor-class assignment exists (including inactive)
        $existing = $this->firstWhere([
            'tutor_id' => $tutorId,
            'class_id' => $classId
        ]);
        
        if ($existing) {
            // Re-activate existing assignment
            $this->update($existing['id'], [
                'status' => STATUS_ACTIVE,
                'assigned_date' => date('Y-m-d')
            ]);
            return $existing['id'];
        }
        
        // Create new assignment
        return $this->create([
            'tutor_id' => $tutorId,
            'class_id' => $classId,
            'assigned_date' => date('Y-m-d'),
            'status' => STATUS_ACTIVE
        ]);
    }

    /**
     * Unassign tutor from class
     */
    public function unassign(int $tutorId, int $classId): bool
    {
        $assignment = $this->firstWhere([
            'tutor_id' => $tutorId,
            'class_id' => $classId,
            'status' => STATUS_ACTIVE
        ]);
        
        if ($assignment) {
            return $this->update($assignment['id'], ['status' => STATUS_INACTIVE]);
        }
        
        return false;
    }

    /**
     * Remove any tutor from class
     */
    public function unassignFromClass(int $classId): bool
    {
        return Database::update(
            $this->table, 
            ['status' => STATUS_INACTIVE], 
            'class_id = ? AND status = ?', 
            [$classId, STATUS_ACTIVE]
        ) >= 0;
    }

    /**
     * Check if tutor is assigned to class
     */
    public function isAssigned(int $tutorId, int $classId): bool
    {
        return $this->firstWhere([
            'tutor_id' => $tutorId,
            'class_id' => $classId,
            'status' => STATUS_ACTIVE
        ]) !== null;
    }

    /**
     * Get assignments for tutor
     */
    public function getByTutor(int $tutorId): array
    {
        $sql = "SELECT ta.*, c.name as class_name, s.name as subject_name,
                c.schedule_day, c.schedule_time
                FROM {$this->table} ta
                JOIN classes c ON ta.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                WHERE ta.tutor_id = ? AND ta.status = 'active' AND c.status = 'active'
                ORDER BY c.name ASC";
        return Database::fetchAll($sql, [$tutorId]);
    }

    /**
     * Get assignment for class
     */
    public function getByClass(int $classId): ?array
    {
        $sql = "SELECT ta.*, u.name as tutor_name, u.email as tutor_email
                FROM {$this->table} ta
                JOIN users u ON ta.tutor_id = u.id
                WHERE ta.class_id = ? AND ta.status = 'active'
                LIMIT 1";
        return Database::fetch($sql, [$classId]);
    }

    /**
     * Count tutor's active assignments
     */
    public function countByTutor(int $tutorId): int
    {
        return $this->countWhere([
            'tutor_id' => $tutorId,
            'status' => STATUS_ACTIVE
        ]);
    }
}
