<?php
/**
 * HoPE Beneficiaries Management System
 * Application Configuration
 */

// Prevent direct access
if (!defined('APP_ROOT')) {
    die('Direct access not allowed');
}

// Application settings
define('APP_NAME', 'HoPE Beneficiaries Management System');
define('APP_VERSION', '1.0.0');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'production');
define('APP_DEBUG', $_ENV['APP_DEBUG'] ?? false);
define('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost');

// Security settings
define('SESSION_NAME', 'hope_session');
define('SESSION_LIFETIME', 3600); // 1 hour
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// File upload settings
define('MAX_UPLOAD_SIZE', 50 * 1024 * 1024); // 50MB
define('ALLOWED_UPLOAD_TYPES', ['csv', 'xlsx', 'xls']);
define('UPLOAD_PATH', APP_ROOT . '/uploads');
define('EXPORT_PATH', APP_ROOT . '/exports');

// Pagination settings
define('DEFAULT_PAGE_SIZE', 25);
define('MAX_PAGE_SIZE', 100);

// CSV processing settings
define('CSV_BATCH_SIZE', 1000);
define('CSV_MAX_ROWS', 50000);
define('CSV_DELIMITER', ',');
define('CSV_ENCLOSURE', '"');

// Email settings (for password reset, notifications)
define('MAIL_HOST', $_ENV['MAIL_HOST'] ?? 'localhost');
define('MAIL_PORT', $_ENV['MAIL_PORT'] ?? 587);
define('MAIL_USERNAME', $_ENV['MAIL_USERNAME'] ?? '');
define('MAIL_PASSWORD', $_ENV['MAIL_PASSWORD'] ?? '');
define('MAIL_FROM_EMAIL', $_ENV['MAIL_FROM_EMAIL'] ?? 'noreply@hope.gov');
define('MAIL_FROM_NAME', $_ENV['MAIL_FROM_NAME'] ?? 'HoPE System');

// Logging settings
define('LOG_LEVEL', $_ENV['LOG_LEVEL'] ?? 'INFO');
define('LOG_PATH', APP_ROOT . '/logs');
define('LOG_MAX_SIZE', 10 * 1024 * 1024); // 10MB
define('LOG_MAX_FILES', 5);

// Cache settings
define('CACHE_ENABLED', $_ENV['CACHE_ENABLED'] ?? true);
define('CACHE_LIFETIME', 3600); // 1 hour
define('CACHE_PATH', APP_ROOT . '/cache');

// Timezone
date_default_timezone_set($_ENV['TIMEZONE'] ?? 'Africa/Lagos');

// Error reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ERROR | E_WARNING | E_PARSE);
    ini_set('display_errors', 0);
}

// Required PHP extensions
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'openssl', 'zip'];
foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        die("Required PHP extension '$ext' is not loaded.");
    }
}

// Create required directories
$required_dirs = [
    UPLOAD_PATH,
    EXPORT_PATH,
    LOG_PATH,
    CACHE_PATH,
    APP_ROOT . '/temp'
];

foreach ($required_dirs as $dir) {
    if (!is_dir($dir)) {
        if (!mkdir($dir, 0755, true)) {
            die("Could not create required directory: $dir");
        }
    }
}

// Application routes
$routes = [
    // Authentication routes
    'login' => 'AuthController@showLogin',
    'authenticate' => 'AuthController@authenticate',
    'logout' => 'AuthController@logout',
    'register' => 'AuthController@showRegister',
    'create-user' => 'AuthController@createUser',
    'forgot-password' => 'AuthController@showForgotPassword',
    'reset-password' => 'AuthController@resetPassword',
    
    // Dashboard routes
    'dashboard' => 'DashboardController@index',
    'dashboard/stats' => 'DashboardController@getStats',
    'dashboard/charts' => 'DashboardController@getChartData',
    
    // Beneficiary routes
    'beneficiaries' => 'BeneficiaryController@index',
    'beneficiaries/create' => 'BeneficiaryController@create',
    'beneficiaries/store' => 'BeneficiaryController@store',
    'beneficiaries/edit' => 'BeneficiaryController@edit',
    'beneficiaries/update' => 'BeneficiaryController@update',
    'beneficiaries/view' => 'BeneficiaryController@view',
    'beneficiaries/delete' => 'BeneficiaryController@delete',
    'beneficiaries/search' => 'BeneficiaryController@search',
    
    // Tranche routes
    'tranches/manage' => 'TrancheController@manage',
    'tranches/update' => 'TrancheController@update',
    'tranches/calculate' => 'TrancheController@calculateStatus',
    
    // Import routes
    'import' => 'ImportController@index',
    'import/upload' => 'ImportController@upload',
    'import/preview' => 'ImportController@preview',
    'import/process' => 'ImportController@process',
    'import/status' => 'ImportController@status',
    'import/errors' => 'ImportController@errors',
    
    // Export routes
    'export' => 'ExportController@index',
    'export/csv' => 'ExportController@exportCsv',
    'export/excel' => 'ExportController@exportExcel',
    'export/status' => 'ExportController@status',
    'export/download' => 'ExportController@download',
    
    // User management routes (Admin only)
    'users' => 'UserController@index',
    'users/create' => 'UserController@create',
    'users/store' => 'UserController@store',
    'users/edit' => 'UserController@edit',
    'users/update' => 'UserController@update',
    'users/delete' => 'UserController@delete',
    
    // System routes
    'system/config' => 'SystemController@config',
    'system/logs' => 'SystemController@logs',
    'system/backup' => 'SystemController@backup',
    'system/maintenance' => 'SystemController@maintenance',
    
    // API routes
    'api/beneficiaries' => 'ApiController@beneficiaries',
    'api/stats' => 'ApiController@stats',
    'api/locations' => 'ApiController@locations',
    'api/banks' => 'ApiController@banks'
];

// User roles and permissions
$permissions = [
    'Admin' => [
        'dashboard.view',
        'beneficiaries.view',
        'beneficiaries.create',
        'beneficiaries.edit',
        'beneficiaries.delete',
        'tranches.manage',
        'import.upload',
        'import.process',
        'export.data',
        'users.manage',
        'system.config',
        'system.logs',
        'system.backup',
        'reports.view'
    ],
    'StandardUser' => [
        'dashboard.view',
        'beneficiaries.view',
        'beneficiaries.create',
        'beneficiaries.edit',
        'tranches.manage',
        'import.upload',
        'export.data',
        'reports.view'
    ]
];

// Validation rules
$validation_rules = [
    'nidhh' => [
        'required' => true,
        'type' => 'string',
        'max_length' => 50,
        'unique' => true,
        'pattern' => '/^[A-Z0-9]+$/'
    ],
    'account_number' => [
        'type' => 'string',
        'min_length' => 10,
        'max_length' => 20,
        'pattern' => '/^[0-9]+$/'
    ],
    'phone' => [
        'type' => 'string',
        'pattern' => '/^\+?[1-9]\d{1,14}$/' // E.164 format
    ],
    'email' => [
        'type' => 'email',
        'max_length' => 100
    ],
    'age' => [
        'type' => 'integer',
        'min' => 0,
        'max' => 120
    ],
    'amount' => [
        'type' => 'decimal',
        'min' => 0,
        'max' => 999999999.99
    ],
    'gender' => [
        'type' => 'enum',
        'values' => ['Male', 'Female', 'Other', 'Unknown']
    ],
    'tranche_status' => [
        'type' => 'enum',
        'values' => ['NotStarted', 'Partial', 'Completed']
    ]
];

// System messages
$messages = [
    'success' => [
        'login' => 'Login successful. Welcome back!',
        'logout' => 'You have been logged out successfully.',
        'beneficiary_created' => 'Beneficiary record created successfully.',
        'beneficiary_updated' => 'Beneficiary record updated successfully.',
        'beneficiary_deleted' => 'Beneficiary record deleted successfully.',
        'import_completed' => 'Data import completed successfully.',
        'export_completed' => 'Data export completed successfully.',
        'password_reset' => 'Password reset email sent successfully.'
    ],
    'error' => [
        'login_failed' => 'Invalid username or password.',
        'access_denied' => 'You do not have permission to access this resource.',
        'validation_failed' => 'Please correct the errors below.',
        'file_upload_failed' => 'File upload failed. Please try again.',
        'database_error' => 'A database error occurred. Please try again.',
        'system_error' => 'A system error occurred. Please contact support.'
    ],
    'warning' => [
        'session_expired' => 'Your session has expired. Please log in again.',
        'maintenance_mode' => 'System is currently under maintenance.',
        'large_dataset' => 'This operation may take some time due to large dataset.'
    ]
];

// Helper functions
function getConfig($key, $default = null) {
    global $config;
    return isset($config[$key]) ? $config[$key] : $default;
}

function hasPermission($permission) {
    global $permissions;
    
    if (!isset($_SESSION['user_role'])) {
        return false;
    }
    
    $userRole = $_SESSION['user_role'];
    return isset($permissions[$userRole]) && in_array($permission, $permissions[$userRole]);
}

function formatCurrency($amount, $currency = '₦') {
    return $currency . number_format($amount, 2);
}

function formatDate($date, $format = 'Y-m-d H:i:s') {
    if (empty($date)) return '';
    return date($format, strtotime($date));
}

function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateCsrfToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCsrfToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function logActivity($action, $details = '', $level = 'INFO') {
    $logFile = LOG_PATH . '/app_' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $userId = $_SESSION['user_id'] ?? 'anonymous';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    $logEntry = "[$timestamp] [$level] User:$userId IP:$ip Action:$action Details:$details" . PHP_EOL;
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

// Initialize session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

// Check for maintenance mode
if (defined('MAINTENANCE_MODE') && MAINTENANCE_MODE === true) {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
        include APP_ROOT . '/views/maintenance.php';
        exit;
    }
}
?>

