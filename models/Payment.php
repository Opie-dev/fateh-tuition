<?php

/**
 * Payment Model
 * Handles payment-related database operations
 */

require_once __DIR__ . '/../core/Model.php';

class Payment extends Model
{
    protected string $table = 'payments';

    protected array $fillable = [
        'student_id',
        'class_id',
        'receipt_no',
        'month',
        'amount',
        'status',
        'payment_date',
        'payment_method',
        'notes',
        'recorded_by'
    ];

    /**
     * Record a payment
     */
    public function record(array $data): int
    {
        $data['receipt_no'] = $this->generateReceiptNo();
        return $this->create($data);
    }

    /**
     * Generate unique receipt number
     */
    public function generateReceiptNo(): string
    {
        $prefix = 'RCP';
        $date = date('Ym');

        $sql = "SELECT receipt_no FROM {$this->table} 
                WHERE receipt_no LIKE ? 
                ORDER BY id DESC LIMIT 1";
        $lastReceipt = Database::fetchColumn($sql, [$prefix . '-' . $date . '-%']);

        if ($lastReceipt) {
            $lastNumber = (int) substr($lastReceipt, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $date, $newNumber);
    }

    /**
     * Get payment with details
     */
    public function getWithDetails(int $id): ?array
    {
        $sql = "SELECT p.*, 
                u.name as student_name, u.email as student_email, u.phone as student_phone,
                c.name as class_name, s.name as subject_name,
                r.name as recorded_by_name
                FROM {$this->table} p
                JOIN users u ON p.student_id = u.id
                JOIN classes c ON p.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                LEFT JOIN users r ON p.recorded_by = r.id
                WHERE p.id = ?";
        return Database::fetch($sql, [$id]);
    }

    /**
     * Get payments for a student
     */
    public function getByStudent(int $studentId): array
    {
        $sql = "SELECT p.*, c.name as class_name, s.name as subject_name
                FROM {$this->table} p
                JOIN classes c ON p.class_id = c.id
                JOIN subjects s ON c.subject_id = s.id
                WHERE p.student_id = ?
                ORDER BY p.created_at DESC";
        return Database::fetchAll($sql, [$studentId]);
    }

    /**
     * Get all payments with filters
     */
    public function getAll(?string $month = null, ?string $status = null, ?int $studentId = null): array
    {
        $sql = "SELECT p.*, 
                u.name as student_name, 
                c.name as class_name
                FROM {$this->table} p
                JOIN users u ON p.student_id = u.id
                JOIN classes c ON p.class_id = c.id
                WHERE 1=1";
        $params = [];

        if ($month) {
            $sql .= " AND p.month = ?";
            $params[] = $month;
        }

        if ($status) {
            $sql .= " AND p.status = ?";
            $params[] = $status;
        }

        if ($studentId) {
            $sql .= " AND p.student_id = ?";
            $params[] = $studentId;
        }

        $sql .= " ORDER BY p.created_at DESC";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Check if payment exists for student/class/month
     */
    public function paymentExists(int $studentId, int $classId, string $month): bool
    {
        return $this->firstWhere([
            'student_id' => $studentId,
            'class_id' => $classId,
            'month' => $month
        ]) !== null;
    }

    /**
     * Get unpaid fees for a student
     */
    public function getUnpaidByStudent(int $studentId): array
    {
        $sql = "SELECT p.*, c.name as class_name
                FROM {$this->table} p
                JOIN classes c ON p.class_id = c.id
                WHERE p.student_id = ? AND p.status = 'unpaid'
                ORDER BY p.month DESC";
        return Database::fetchAll($sql, [$studentId]);
    }

    /**
     * Get payment summary
     */
    public function getSummary(?string $month = null): array
    {
        $sql = "SELECT 
                COUNT(*) as total_payments,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                SUM(CASE WHEN status = 'unpaid' THEN 1 ELSE 0 END) as unpaid_count,
                SUM(CASE WHEN status = 'partial' THEN 1 ELSE 0 END) as partial_count,
                SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as total_collected,
                SUM(CASE WHEN status = 'unpaid' THEN amount ELSE 0 END) as total_pending
                FROM {$this->table}";
        $params = [];

        if ($month) {
            $sql .= " WHERE month = ?";
            $params[] = $month;
        }

        return Database::fetch($sql, $params);
    }

    /**
     * Count unpaid payments
     */
    public function countUnpaid(): int
    {
        return $this->countWhere(['status' => PAYMENT_UNPAID]);
    }

    /**
     * Get recent payments
     */
    public function getRecent(int $limit = 10): array
    {
        $sql = "SELECT p.*, u.name as student_name, c.name as class_name
                FROM {$this->table} p
                JOIN users u ON p.student_id = u.id
                JOIN classes c ON p.class_id = c.id
                ORDER BY p.created_at DESC
                LIMIT {$limit}";
        return Database::fetchAll($sql);
    }
}
