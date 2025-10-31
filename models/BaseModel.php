<?php
/**
 * HoPE Beneficiaries Management System
 * Base Model Class
 */

abstract class BaseModel {
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $fillable = [];
    protected $guarded = [];
    protected $timestamps = true;
    protected $softDeletes = false;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Find record by primary key
     */
    public function find($id) {
        $sql = "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?";
        
        if ($this->softDeletes) {
            $sql .= " AND deleted_at IS NULL";
        }
        
        return $this->db->fetchOne($sql, [$id]);
    }
    
    /**
     * Find record by field
     */
    public function findBy($field, $value) {
        $sql = "SELECT * FROM `{$this->table}` WHERE `$field` = ?";
        
        if ($this->softDeletes) {
            $sql .= " AND deleted_at IS NULL";
        }
        
        return $this->db->fetchOne($sql, [$value]);
    }
    
    /**
     * Find all records
     */
    public function findAll($orderBy = null) {
        $sql = "SELECT * FROM `{$this->table}`";
        
        if ($this->softDeletes) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY $orderBy";
        } elseif ($this->timestamps) {
            $sql .= " ORDER BY created_at DESC";
        }
        
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Find records with conditions
     */
    public function where($conditions, $params = [], $orderBy = null) {
        $sql = "SELECT * FROM `{$this->table}` WHERE $conditions";
        
        if ($this->softDeletes) {
            $sql .= " AND deleted_at IS NULL";
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY $orderBy";
        }
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Find first record with conditions
     */
    public function whereFirst($conditions, $params = []) {
        $sql = "SELECT * FROM `{$this->table}` WHERE $conditions";
        
        if ($this->softDeletes) {
            $sql .= " AND deleted_at IS NULL";
        }
        
        $sql .= " LIMIT 1";
        
        return $this->db->fetchOne($sql, $params);
    }
    
    /**
     * Count records
     */
    public function count($conditions = null, $params = []) {
        $sql = "SELECT COUNT(*) as count FROM `{$this->table}`";
        
        $whereClause = [];
        if ($this->softDeletes) {
            $whereClause[] = "deleted_at IS NULL";
        }
        
        if ($conditions) {
            $whereClause[] = $conditions;
        }
        
        if (!empty($whereClause)) {
            $sql .= " WHERE " . implode(' AND ', $whereClause);
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return $result['count'];
    }
    
    /**
     * Create new record
     */
    public function create($data) {
        // Filter data based on fillable/guarded
        $data = $this->filterData($data);
        
        // Add timestamps
        if ($this->timestamps) {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
        }
        
        // Add created_by if user is logged in
        if (Auth::isLoggedIn() && !isset($data['created_by'])) {
            $user = Auth::getCurrentUser();
            if ($user) {
                $data['created_by'] = $user['id'];
                $data['updated_by'] = $user['id'];
            }
        }
        
        // Validate data
        $errors = $this->validate($data);
        if (!empty($errors)) {
            throw new Exception('Validation failed: ' . implode(', ', $errors));
        }
        
        try {
            $id = $this->db->insert($this->table, $data);
            
            // Log activity
            $this->logActivity('CREATE', $id, null, $data);
            
            return $id;
        } catch (Exception $e) {
            error_log("Model create error: " . $e->getMessage());
            throw new Exception('Failed to create record');
        }
    }
    
    /**
     * Update record
     */
    public function update($id, $data) {
        // Get existing record for audit
        $oldData = $this->find($id);
        if (!$oldData) {
            throw new Exception('Record not found');
        }
        
        // Filter data based on fillable/guarded
        $data = $this->filterData($data);
        
        // Add timestamps
        if ($this->timestamps) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }
        
        // Add updated_by if user is logged in
        if (Auth::isLoggedIn() && !isset($data['updated_by'])) {
            $user = Auth::getCurrentUser();
            if ($user) {
                $data['updated_by'] = $user['id'];
            }
        }
        
        // Validate data
        $errors = $this->validate($data, $id);
        if (!empty($errors)) {
            throw new Exception('Validation failed: ' . implode(', ', $errors));
        }
        
        try {
            $affected = $this->db->update($this->table, $data, "`{$this->primaryKey}` = ?", [$id]);
            
            if ($affected > 0) {
                // Log activity
                $this->logActivity('UPDATE', $id, $oldData, $data);
            }
            
            return $affected;
        } catch (Exception $e) {
            error_log("Model update error: " . $e->getMessage());
            throw new Exception('Failed to update record');
        }
    }
    
    /**
     * Delete record
     */
    public function delete($id) {
        // Get existing record for audit
        $oldData = $this->find($id);
        if (!$oldData) {
            throw new Exception('Record not found');
        }
        
        try {
            if ($this->softDeletes) {
                // Soft delete
                $data = ['deleted_at' => date('Y-m-d H:i:s')];
                
                if (Auth::isLoggedIn()) {
                    $user = Auth::getCurrentUser();
                    if ($user) {
                        $data['deleted_by'] = $user['id'];
                    }
                }
                
                $affected = $this->db->update($this->table, $data, "`{$this->primaryKey}` = ?", [$id]);
            } else {
                // Hard delete
                $affected = $this->db->delete($this->table, "`{$this->primaryKey}` = ?", [$id]);
            }
            
            if ($affected > 0) {
                // Log activity
                $this->logActivity('DELETE', $id, $oldData, null);
            }
            
            return $affected;
        } catch (Exception $e) {
            error_log("Model delete error: " . $e->getMessage());
            throw new Exception('Failed to delete record');
        }
    }
    
    /**
     * Search with pagination
     */
    public function search($filters = [], $page = 1, $perPage = 25, $orderBy = null) {
        return $this->db->search($this->table, $filters, $page, $perPage, $orderBy);
    }
    
    /**
     * Get paginated results
     */
    public function paginate($page = 1, $perPage = 25, $orderBy = null) {
        $sql = "SELECT * FROM `{$this->table}`";
        
        if ($this->softDeletes) {
            $sql .= " WHERE deleted_at IS NULL";
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY $orderBy";
        } elseif ($this->timestamps) {
            $sql .= " ORDER BY created_at DESC";
        }
        
        return $this->db->paginate($sql, [], $page, $perPage);
    }
    
    /**
     * Filter data based on fillable/guarded properties
     */
    protected function filterData($data) {
        if (!empty($this->fillable)) {
            // Only allow fillable fields
            $filtered = [];
            foreach ($this->fillable as $field) {
                if (isset($data[$field])) {
                    $filtered[$field] = $data[$field];
                }
            }
            return $filtered;
        }
        
        if (!empty($this->guarded)) {
            // Remove guarded fields
            foreach ($this->guarded as $field) {
                unset($data[$field]);
            }
        }
        
        return $data;
    }
    
    /**
     * Validate data (override in child classes)
     */
    protected function validate($data, $id = null) {
        return [];
    }
    
    /**
     * Log activity for audit trail
     */
    protected function logActivity($action, $recordId, $oldData = null, $newData = null) {
        if (!Auth::isLoggedIn()) {
            return;
        }
        
        $user = Auth::getCurrentUser();
        if (!$user) {
            return;
        }
        
        try {
            $this->db->insert('audit_log', [
                'table_name' => $this->table,
                'record_id' => $recordId,
                'action' => $action,
                'old_values' => $oldData ? json_encode($oldData) : null,
                'new_values' => $newData ? json_encode($newData) : null,
                'user_id' => $user['id'],
                'ip_address' => Utils::getClientIp(),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
        } catch (Exception $e) {
            error_log("Failed to log activity: " . $e->getMessage());
        }
    }
    
    /**
     * Begin database transaction
     */
    public function beginTransaction() {
        return $this->db->beginTransaction();
    }
    
    /**
     * Commit database transaction
     */
    public function commit() {
        return $this->db->commit();
    }
    
    /**
     * Rollback database transaction
     */
    public function rollback() {
        return $this->db->rollback();
    }
    
    /**
     * Execute raw SQL query
     */
    public function query($sql, $params = []) {
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Execute raw SQL query and return single result
     */
    public function queryOne($sql, $params = []) {
        return $this->db->fetchOne($sql, $params);
    }
    
    /**
     * Get distinct values for a field
     */
    public function distinct($field, $conditions = null, $params = []) {
        $sql = "SELECT DISTINCT `$field` FROM `{$this->table}`";
        
        $whereClause = [];
        if ($this->softDeletes) {
            $whereClause[] = "deleted_at IS NULL";
        }
        
        if ($conditions) {
            $whereClause[] = $conditions;
        }
        
        if (!empty($whereClause)) {
            $sql .= " WHERE " . implode(' AND ', $whereClause);
        }
        
        $sql .= " ORDER BY `$field`";
        
        $results = $this->db->fetchAll($sql, $params);
        return array_column($results, $field);
    }
    
    /**
     * Check if record exists
     */
    public function exists($conditions, $params = []) {
        $count = $this->count($conditions, $params);
        return $count > 0;
    }
    
    /**
     * Get table schema
     */
    public function getSchema() {
        return $this->db->getTableSchema($this->table);
    }
    
    /**
     * Bulk insert records
     */
    public function bulkInsert($records) {
        if (empty($records)) {
            return 0;
        }
        
        $this->beginTransaction();
        
        try {
            $inserted = 0;
            foreach ($records as $record) {
                $this->create($record);
                $inserted++;
            }
            
            $this->commit();
            return $inserted;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }
    
    /**
     * Bulk update records
     */
    public function bulkUpdate($updates) {
        if (empty($updates)) {
            return 0;
        }
        
        $this->beginTransaction();
        
        try {
            $updated = 0;
            foreach ($updates as $id => $data) {
                $affected = $this->update($id, $data);
                if ($affected > 0) {
                    $updated++;
                }
            }
            
            $this->commit();
            return $updated;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }
}
?>

