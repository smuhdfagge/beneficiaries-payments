<?php
/**
 * HoPE Beneficiaries Management System
 * Database Configuration
 */

// Database configuration
define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'hope_beneficiaries');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? '');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', 'utf8mb4_unicode_ci');

// Database connection options
$db_options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET . " COLLATE " . DB_COLLATE
];

/**
 * Get database connection
 * @return PDO Database connection
 * @throws PDOException If connection fails
 */
function getDbConnection() {
    global $db_options;
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $db_options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new PDOException("Database connection failed. Please check your configuration.");
        }
    }
    
    return $pdo;
}

/**
 * Test database connection
 * @return bool True if connection successful
 */
function testDbConnection() {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->query("SELECT 1");
        return $stmt !== false;
    } catch (Exception $e) {
        error_log("Database connection test failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Execute database schema installation
 * @param string $sqlFile Path to SQL file
 * @return bool True if successful
 */
function installSchema($sqlFile) {
    try {
        if (!file_exists($sqlFile)) {
            throw new Exception("SQL file not found: " . $sqlFile);
        }
        
        $sql = file_get_contents($sqlFile);
        if ($sql === false) {
            throw new Exception("Could not read SQL file: " . $sqlFile);
        }
        
        $pdo = getDbConnection();
        
        // Split SQL into individual statements
        $statements = array_filter(
            array_map('trim', explode(';', $sql)),
            function($stmt) {
                return !empty($stmt) && !preg_match('/^\s*--/', $stmt);
            }
        );
        
        $pdo->beginTransaction();
        
        foreach ($statements as $statement) {
            if (!empty(trim($statement))) {
                $pdo->exec($statement);
            }
        }
        
        $pdo->commit();
        return true;
        
    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Schema installation failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Get database statistics
 * @return array Database statistics
 */
function getDbStats() {
    try {
        $pdo = getDbConnection();
        
        $stats = [];
        
        // Get table counts
        $tables = ['users', 'beneficiaries', 'banks', 'states', 'lgas', 'import_jobs', 'export_jobs', 'audit_log'];
        
        foreach ($tables as $table) {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM `$table`");
            $stmt->execute();
            $result = $stmt->fetch();
            $stats[$table] = $result['count'];
        }
        
        // Get database size
        $stmt = $pdo->prepare("
            SELECT 
                ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
            FROM information_schema.tables 
            WHERE table_schema = ?
        ");
        $stmt->execute([DB_NAME]);
        $result = $stmt->fetch();
        $stats['database_size_mb'] = $result['size_mb'];
        
        return $stats;
        
    } catch (Exception $e) {
        error_log("Failed to get database statistics: " . $e->getMessage());
        return [];
    }
}

/**
 * Backup database
 * @param string $backupPath Path to save backup
 * @return bool True if successful
 */
function backupDatabase($backupPath) {
    try {
        $command = sprintf(
            'mysqldump --host=%s --user=%s --password=%s --single-transaction --routines --triggers %s > %s',
            escapeshellarg(DB_HOST),
            escapeshellarg(DB_USER),
            escapeshellarg(DB_PASS),
            escapeshellarg(DB_NAME),
            escapeshellarg($backupPath)
        );
        
        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);
        
        return $returnCode === 0;
        
    } catch (Exception $e) {
        error_log("Database backup failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Restore database from backup
 * @param string $backupPath Path to backup file
 * @return bool True if successful
 */
function restoreDatabase($backupPath) {
    try {
        if (!file_exists($backupPath)) {
            throw new Exception("Backup file not found: " . $backupPath);
        }
        
        $command = sprintf(
            'mysql --host=%s --user=%s --password=%s %s < %s',
            escapeshellarg(DB_HOST),
            escapeshellarg(DB_USER),
            escapeshellarg(DB_PASS),
            escapeshellarg(DB_NAME),
            escapeshellarg($backupPath)
        );
        
        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);
        
        return $returnCode === 0;
        
    } catch (Exception $e) {
        error_log("Database restore failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Clean up old audit logs
 * @param int $daysToKeep Number of days to keep logs
 * @return int Number of records deleted
 */
function cleanupAuditLogs($daysToKeep = 90) {
    try {
        $pdo = getDbConnection();
        
        $stmt = $pdo->prepare("
            DELETE FROM audit_log 
            WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)
        ");
        $stmt->execute([$daysToKeep]);
        
        return $stmt->rowCount();
        
    } catch (Exception $e) {
        error_log("Audit log cleanup failed: " . $e->getMessage());
        return 0;
    }
}

/**
 * Optimize database tables
 * @return bool True if successful
 */
function optimizeDatabase() {
    try {
        $pdo = getDbConnection();
        
        // Get all tables
        $stmt = $pdo->prepare("SHOW TABLES");
        $stmt->execute();
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        foreach ($tables as $table) {
            $pdo->exec("OPTIMIZE TABLE `$table`");
        }
        
        return true;
        
    } catch (Exception $e) {
        error_log("Database optimization failed: " . $e->getMessage());
        return false;
    }
}

// Connection test on include (optional - can be disabled in production)
if (defined('DB_TEST_CONNECTION') && DB_TEST_CONNECTION === true) {
    if (!testDbConnection()) {
        die("Database connection failed. Please check your configuration.");
    }
}
?>

