<?php
/**
 * HoPE Beneficiaries Management System
 * Database Utility Class
 */

class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        $this->pdo = getDbConnection();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    /**
     * Execute a query and return results
     */
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Database query error: " . $e->getMessage());
            throw new Exception("Database query failed");
        }
    }
    
    /**
     * Fetch all results
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Fetch single result
     */
    public function fetchOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Execute insert/update/delete and return affected rows
     */
    public function execute($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }
    
    /**
     * Insert record and return last insert ID
     */
    public function insert($table, $data) {
        $columns = array_keys($data);
        $placeholders = array_map(function($col) { return ":$col"; }, $columns);
        
        $sql = "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $placeholders) . ")";
        
        $this->query($sql, $data);
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Update record
     */
    public function update($table, $data, $where, $whereParams = []) {
        $setParts = [];
        foreach (array_keys($data) as $column) {
            $setParts[] = "`$column` = :$column";
        }
        
        $sql = "UPDATE `$table` SET " . implode(', ', $setParts) . " WHERE $where";
        
        return $this->execute($sql, array_merge($data, $whereParams));
    }
    
    /**
     * Delete record
     */
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM `$table` WHERE $where";
        return $this->execute($sql, $params);
    }
    
    /**
     * Begin transaction
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit() {
        return $this->pdo->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollback() {
        return $this->pdo->rollback();
    }
    
    /**
     * Check if in transaction
     */
    public function inTransaction() {
        return $this->pdo->inTransaction();
    }
    
    /**
     * Get paginated results
     */
    public function paginate($sql, $params = [], $page = 1, $perPage = 25) {
        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM ($sql) as count_query";
        $totalResult = $this->fetchOne($countSql, $params);
        $total = $totalResult['total'];
        
        // Calculate pagination
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        
        // Get paginated results
        $paginatedSql = $sql . " LIMIT $perPage OFFSET $offset";
        $data = $this->fetchAll($paginatedSql, $params);
        
        return [
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'has_prev' => $page > 1,
                'has_next' => $page < $totalPages,
                'prev_page' => $page > 1 ? $page - 1 : null,
                'next_page' => $page < $totalPages ? $page + 1 : null
            ]
        ];
    }
    
    /**
     * Search with filters
     */
    public function search($table, $filters = [], $page = 1, $perPage = 25, $orderBy = 'created_at DESC') {
        $where = [];
        $params = [];
        
        foreach ($filters as $field => $value) {
            if (!empty($value)) {
                if (is_array($value)) {
                    // Handle IN queries
                    $placeholders = [];
                    foreach ($value as $i => $val) {
                        $placeholder = $field . '_' . $i;
                        $placeholders[] = ":$placeholder";
                        $params[$placeholder] = $val;
                    }
                    $where[] = "`$field` IN (" . implode(', ', $placeholders) . ")";
                } elseif (strpos($field, '_like') !== false) {
                    // Handle LIKE queries
                    $actualField = str_replace('_like', '', $field);
                    $where[] = "`$actualField` LIKE :$field";
                    $params[$field] = "%$value%";
                } elseif (strpos($field, '_from') !== false) {
                    // Handle date range FROM
                    $actualField = str_replace('_from', '', $field);
                    $where[] = "`$actualField` >= :$field";
                    $params[$field] = $value;
                } elseif (strpos($field, '_to') !== false) {
                    // Handle date range TO
                    $actualField = str_replace('_to', '', $field);
                    $where[] = "`$actualField` <= :$field";
                    $params[$field] = $value;
                } else {
                    // Handle exact matches
                    $where[] = "`$field` = :$field";
                    $params[$field] = $value;
                }
            }
        }
        
        $sql = "SELECT * FROM `$table`";
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY $orderBy";
        
        return $this->paginate($sql, $params, $page, $perPage);
    }
    
    /**
     * Execute stored procedure
     */
    public function callProcedure($procedureName, $params = []) {
        $placeholders = str_repeat('?,', count($params));
        $placeholders = rtrim($placeholders, ',');
        
        $sql = "CALL $procedureName($placeholders)";
        return $this->fetchAll($sql, $params);
    }
    
    /**
     * Get table schema information
     */
    public function getTableSchema($table) {
        $sql = "DESCRIBE `$table`";
        return $this->fetchAll($sql);
    }
    
    /**
     * Check if table exists
     */
    public function tableExists($table) {
        $sql = "SHOW TABLES LIKE ?";
        $result = $this->fetchOne($sql, [$table]);
        return !empty($result);
    }
    
    /**
     * Get database statistics
     */
    public function getStats() {
        return getDbStats();
    }
    
    /**
     * Backup database
     */
    public function backup($path) {
        return backupDatabase($path);
    }
    
    /**
     * Optimize database
     */
    public function optimize() {
        return optimizeDatabase();
    }
    
    /**
     * Clean up old audit logs
     */
    public function cleanupAuditLogs($days = 90) {
        return cleanupAuditLogs($days);
    }
    
    /**
     * Validate data against schema
     */
    public function validateData($table, $data) {
        global $validation_rules;
        
        $errors = [];
        $schema = $this->getTableSchema($table);
        
        foreach ($schema as $column) {
            $field = $column['Field'];
            $value = isset($data[$field]) ? $data[$field] : null;
            
            // Check if field is required
            if ($column['Null'] === 'NO' && $column['Default'] === null && empty($value)) {
                $errors[$field] = "Field $field is required";
                continue;
            }
            
            // Skip validation if value is empty and field allows null
            if (empty($value) && $column['Null'] === 'YES') {
                continue;
            }
            
            // Apply custom validation rules
            if (isset($validation_rules[$field])) {
                $rules = $validation_rules[$field];
                
                if (isset($rules['required']) && $rules['required'] && empty($value)) {
                    $errors[$field] = "Field $field is required";
                }
                
                if (isset($rules['max_length']) && strlen($value) > $rules['max_length']) {
                    $errors[$field] = "Field $field must not exceed {$rules['max_length']} characters";
                }
                
                if (isset($rules['min_length']) && strlen($value) < $rules['min_length']) {
                    $errors[$field] = "Field $field must be at least {$rules['min_length']} characters";
                }
                
                if (isset($rules['pattern']) && !preg_match($rules['pattern'], $value)) {
                    $errors[$field] = "Field $field has invalid format";
                }
                
                if (isset($rules['type'])) {
                    switch ($rules['type']) {
                        case 'integer':
                            if (!is_numeric($value) || (int)$value != $value) {
                                $errors[$field] = "Field $field must be an integer";
                            }
                            break;
                        case 'decimal':
                            if (!is_numeric($value)) {
                                $errors[$field] = "Field $field must be a number";
                            }
                            break;
                        case 'email':
                            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                                $errors[$field] = "Field $field must be a valid email address";
                            }
                            break;
                        case 'enum':
                            if (isset($rules['values']) && !in_array($value, $rules['values'])) {
                                $errors[$field] = "Field $field must be one of: " . implode(', ', $rules['values']);
                            }
                            break;
                    }
                }
                
                if (isset($rules['min']) && $value < $rules['min']) {
                    $errors[$field] = "Field $field must be at least {$rules['min']}";
                }
                
                if (isset($rules['max']) && $value > $rules['max']) {
                    $errors[$field] = "Field $field must not exceed {$rules['max']}";
                }
                
                if (isset($rules['unique']) && $rules['unique']) {
                    $existing = $this->fetchOne("SELECT COUNT(*) as count FROM `$table` WHERE `$field` = ?", [$value]);
                    if ($existing['count'] > 0) {
                        $errors[$field] = "Field $field must be unique";
                    }
                }
            }
        }
        
        return $errors;
    }
}
?>

