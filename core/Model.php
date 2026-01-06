<?php

/**
 * Base Model Class
 * Common database operations for all models
 */

require_once __DIR__ . '/Database.php';

abstract class Model
{
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $hidden = ['password'];

    /**
     * Find record by ID
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return Database::fetch($sql, [$id]);
    }

    /**
     * Find record by column value
     */
    public function findBy(string $column, $value): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = ?";
        return Database::fetch($sql, [$value]);
    }

    /**
     * Get all records
     */
    public function all(string $orderBy = 'id', string $direction = 'DESC'): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy} {$direction}";
        return Database::fetchAll($sql);
    }

    /**
     * Get records with conditions
     */
    public function where(array $conditions, string $orderBy = 'id', string $direction = 'DESC'): array
    {
        $where = [];
        $params = [];

        foreach ($conditions as $column => $value) {
            $where[] = "{$column} = ?";
            $params[] = $value;
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT * FROM {$this->table} WHERE {$whereClause} ORDER BY {$orderBy} {$direction}";

        return Database::fetchAll($sql, $params);
    }

    /**
     * Get first record matching conditions
     */
    public function firstWhere(array $conditions): ?array
    {
        $where = [];
        $params = [];

        foreach ($conditions as $column => $value) {
            $where[] = "{$column} = ?";
            $params[] = $value;
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT * FROM {$this->table} WHERE {$whereClause} LIMIT 1";

        return Database::fetch($sql, $params);
    }

    /**
     * Create new record
     */
    public function create(array $data): int
    {
        // Filter to only fillable fields
        if (!empty($this->fillable)) {
            $data = array_intersect_key($data, array_flip($this->fillable));
        }

        return Database::insert($this->table, $data);
    }

    /**
     * Update record by ID
     */
    public function update(int $id, array $data): bool
    {
        // Filter to only fillable fields
        if (!empty($this->fillable)) {
            $data = array_intersect_key($data, array_flip($this->fillable));
        }

        $affected = Database::update($this->table, $data, "{$this->primaryKey} = ?", [$id]);
        return $affected > 0;
    }

    /**
     * Delete record by ID
     */
    public function delete(int $id): bool
    {
        $affected = Database::delete($this->table, "{$this->primaryKey} = ?", [$id]);
        return $affected > 0;
    }

    /**
     * Count all records
     */
    public function count(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        return (int) Database::fetchColumn($sql);
    }

    /**
     * Count records with conditions
     */
    public function countWhere(array $conditions): int
    {
        $where = [];
        $params = [];

        foreach ($conditions as $column => $value) {
            $where[] = "{$column} = ?";
            $params[] = $value;
        }

        $whereClause = implode(' AND ', $where);
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE {$whereClause}";

        return (int) Database::fetchColumn($sql, $params);
    }

    /**
     * Check if record exists
     */
    public function exists(int $id): bool
    {
        $sql = "SELECT 1 FROM {$this->table} WHERE {$this->primaryKey} = ? LIMIT 1";
        return Database::fetch($sql, [$id]) !== null;
    }

    /**
     * Paginate records
     */
    public function paginate(int $page = 1, int $perPage = 10, array $conditions = [], string $orderBy = 'id', string $direction = 'DESC'): array
    {
        $offset = ($page - 1) * $perPage;
        $params = [];

        $whereClause = '';
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $where[] = "{$column} = ?";
                $params[] = $value;
            }
            $whereClause = 'WHERE ' . implode(' AND ', $where);
        }

        // Get total count
        $countSql = "SELECT COUNT(*) FROM {$this->table} {$whereClause}";
        $total = (int) Database::fetchColumn($countSql, $params);

        // Get records
        $sql = "SELECT * FROM {$this->table} {$whereClause} ORDER BY {$orderBy} {$direction} LIMIT {$perPage} OFFSET {$offset}";
        $records = Database::fetchAll($sql, $params);

        return [
            'data' => $records,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total),
        ];
    }

    /**
     * Execute raw query
     */
    public function raw(string $sql, array $params = []): array
    {
        return Database::fetchAll($sql, $params);
    }

    /**
     * Hide sensitive fields from result
     */
    protected function hideFields(array $data): array
    {
        foreach ($this->hidden as $field) {
            unset($data[$field]);
        }
        return $data;
    }
}
