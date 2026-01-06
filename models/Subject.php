<?php
/**
 * Subject Model
 * Handles subject-related database operations
 */

require_once __DIR__ . '/../core/Model.php';

class Subject extends Model
{
    protected string $table = 'subjects';
    
    protected array $fillable = [
        'name',
        'description',
        'status'
    ];

    /**
     * Get all active subjects
     */
    public function getActive(): array
    {
        return $this->where(['status' => STATUS_ACTIVE], 'name', 'ASC');
    }

    /**
     * Get subjects for dropdown
     */
    public function getForDropdown(): array
    {
        $sql = "SELECT id, name FROM {$this->table} WHERE status = ? ORDER BY name ASC";
        return Database::fetchAll($sql, [STATUS_ACTIVE]);
    }

    /**
     * Get subject with class count
     */
    public function getWithClassCount(): array
    {
        $sql = "SELECT s.*, COUNT(c.id) as class_count 
                FROM {$this->table} s 
                LEFT JOIN classes c ON s.id = c.subject_id 
                GROUP BY s.id 
                ORDER BY s.name ASC";
        return Database::fetchAll($sql);
    }

    /**
     * Check if subject has classes
     */
    public function hasClasses(int $id): bool
    {
        $sql = "SELECT COUNT(*) FROM classes WHERE subject_id = ?";
        return Database::fetchColumn($sql, [$id]) > 0;
    }
}
