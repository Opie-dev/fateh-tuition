<?php
/**
 * User Model
 * Handles all user-related database operations
 */

require_once __DIR__ . '/../core/Model.php';

class User extends Model
{
    protected string $table = 'users';
    
    protected array $fillable = [
        'role',
        'name',
        'email',
        'password',
        'phone',
        'address',
        'status'
    ];

    protected array $hidden = ['password'];

    /**
     * Get user by email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }

    /**
     * Get all tutors
     */
    public function getTutors(string $status = ''): array
    {
        $conditions = ['role' => ROLE_TUTOR];
        if ($status) {
            $conditions['status'] = $status;
        }
        return $this->where($conditions, 'name', 'ASC');
    }

    /**
     * Get all students
     */
    public function getStudents(string $status = ''): array
    {
        $conditions = ['role' => ROLE_STUDENT];
        if ($status) {
            $conditions['status'] = $status;
        }
        return $this->where($conditions, 'name', 'ASC');
    }

    /**
     * Get tutors count
     */
    public function countTutors(string $status = ''): int
    {
        $conditions = ['role' => ROLE_TUTOR];
        if ($status) {
            $conditions['status'] = $status;
        }
        return $this->countWhere($conditions);
    }

    /**
     * Get students count
     */
    public function countStudents(string $status = ''): int
    {
        $conditions = ['role' => ROLE_STUDENT];
        if ($status) {
            $conditions['status'] = $status;
        }
        return $this->countWhere($conditions);
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email, int $excludeId = 0): bool
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($excludeId > 0) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        return Database::fetchColumn($sql, $params) > 0;
    }

    /**
     * Get user with role info
     */
    public function getUserWithStats(int $id): ?array
    {
        $user = $this->find($id);
        
        if (!$user) {
            return null;
        }

        // Remove password from result
        unset($user['password']);

        // Add role-specific stats
        switch ($user['role']) {
            case ROLE_TUTOR:
                $sql = "SELECT COUNT(*) FROM tutor_assignments WHERE tutor_id = ? AND status = 'active'";
                $user['assigned_classes'] = (int) Database::fetchColumn($sql, [$id]);
                break;
                
            case ROLE_STUDENT:
                $sql = "SELECT COUNT(*) FROM enrollments WHERE student_id = ? AND status = 'active'";
                $user['enrolled_classes'] = (int) Database::fetchColumn($sql, [$id]);
                
                $sql = "SELECT COUNT(*) FROM payments WHERE student_id = ? AND status = 'unpaid'";
                $user['unpaid_payments'] = (int) Database::fetchColumn($sql, [$id]);
                break;
        }

        return $user;
    }

    /**
     * Search users by name or email
     */
    public function search(string $query, string $role = ''): array
    {
        $sql = "SELECT id, role, name, email, phone, status, created_at 
                FROM {$this->table} 
                WHERE (name LIKE ? OR email LIKE ?)";
        $params = ["%{$query}%", "%{$query}%"];
        
        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }
        
        $sql .= " ORDER BY name ASC LIMIT 50";
        
        return Database::fetchAll($sql, $params);
    }

    /**
     * Update user password
     */
    public function updatePassword(int $id, string $newPassword): bool
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return Database::update($this->table, ['password' => $hashedPassword], 'id = ?', [$id]) > 0;
    }

    /**
     * Toggle user status
     */
    public function toggleStatus(int $id): bool
    {
        $user = $this->find($id);
        if (!$user) {
            return false;
        }
        
        $newStatus = $user['status'] === STATUS_ACTIVE ? STATUS_INACTIVE : STATUS_ACTIVE;
        return $this->update($id, ['status' => $newStatus]);
    }

    /**
     * Get recently registered users
     */
    public function getRecentUsers(int $limit = 5, string $role = ''): array
    {
        $sql = "SELECT id, role, name, email, status, created_at 
                FROM {$this->table}";
        $params = [];
        
        if ($role) {
            $sql .= " WHERE role = ?";
            $params[] = $role;
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT {$limit}";
        
        return Database::fetchAll($sql, $params);
    }

    /**
     * Get students for dropdown
     */
    public function getStudentsForDropdown(): array
    {
        $sql = "SELECT id, name, email FROM {$this->table} 
                WHERE role = ? AND status = ? 
                ORDER BY name ASC";
        return Database::fetchAll($sql, [ROLE_STUDENT, STATUS_ACTIVE]);
    }

    /**
     * Get tutors for dropdown
     */
    public function getTutorsForDropdown(): array
    {
        $sql = "SELECT id, name, email FROM {$this->table} 
                WHERE role = ? AND status = ? 
                ORDER BY name ASC";
        return Database::fetchAll($sql, [ROLE_TUTOR, STATUS_ACTIVE]);
    }
}
