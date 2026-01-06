<?php
/**
 * Material Model
 * Handles learning materials database operations
 */

require_once __DIR__ . '/../core/Model.php';

class Material extends Model
{
    protected string $table = 'materials';
    
    protected array $fillable = [
        'class_id',
        'tutor_id',
        'title',
        'description',
        'file_name',
        'file_path',
        'file_type',
        'file_size'
    ];

    /**
     * Get materials for a class
     */
    public function getByClass(int $classId): array
    {
        $sql = "SELECT m.*, u.name as tutor_name
                FROM {$this->table} m
                JOIN users u ON m.tutor_id = u.id
                WHERE m.class_id = ?
                ORDER BY m.uploaded_at DESC";
        return Database::fetchAll($sql, [$classId]);
    }

    /**
     * Get materials uploaded by a tutor
     */
    public function getByTutor(int $tutorId): array
    {
        $sql = "SELECT m.*, c.name as class_name, s.name as subject_name
                FROM {$this->table} m
                JOIN classes c ON m.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                WHERE m.tutor_id = ?
                ORDER BY m.uploaded_at DESC";
        return Database::fetchAll($sql, [$tutorId]);
    }

    /**
     * Get materials for a student (from enrolled classes)
     */
    public function getByStudent(int $studentId): array
    {
        $sql = "SELECT m.*, c.name as class_name, s.name as subject_name, u.name as tutor_name
                FROM {$this->table} m
                JOIN classes c ON m.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                JOIN users u ON m.tutor_id = u.id
                JOIN enrollments e ON c.id = e.class_id
                WHERE e.student_id = ? AND e.status = 'active'
                ORDER BY m.uploaded_at DESC";
        return Database::fetchAll($sql, [$studentId]);
    }

    /**
     * Increment download count
     */
    public function incrementDownloadCount(int $id): bool
    {
        $sql = "UPDATE {$this->table} SET download_count = download_count + 1 WHERE id = ?";
        return Database::query($sql, [$id])->rowCount() > 0;
    }

    /**
     * Get material with details
     */
    public function getWithDetails(int $id): ?array
    {
        $sql = "SELECT m.*, c.name as class_name, s.name as subject_name, u.name as tutor_name
                FROM {$this->table} m
                JOIN classes c ON m.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                JOIN users u ON m.tutor_id = u.id
                WHERE m.id = ?";
        return Database::fetch($sql, [$id]);
    }

    /**
     * Count materials by tutor
     */
    public function countByTutor(int $tutorId): int
    {
        return $this->countWhere(['tutor_id' => $tutorId]);
    }

    /**
     * Get recent materials
     */
    public function getRecent(int $limit = 5): array
    {
        $sql = "SELECT m.*, c.name as class_name, u.name as tutor_name
                FROM {$this->table} m
                JOIN classes c ON m.class_id = c.id
                JOIN users u ON m.tutor_id = u.id
                ORDER BY m.uploaded_at DESC
                LIMIT {$limit}";
        return Database::fetchAll($sql);
    }
}
