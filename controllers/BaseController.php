<?php
/**
 * HoPE Beneficiaries Management System
 * Base Controller Class
 */

abstract class BaseController {
    protected $db;
    protected $auth;
    protected $request;
    protected $response;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->auth = new Auth();
        $this->request = $this->parseRequest();
        $this->response = [];
        
        // Initialize CSRF token
        generateCsrfToken();
    }
    
    /**
     * Parse incoming request
     */
    protected function parseRequest() {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $data = [];
        
        switch ($method) {
            case 'GET':
                $data = $_GET;
                break;
            case 'POST':
                $data = array_merge($_POST, $_FILES);
                break;
            case 'PUT':
            case 'PATCH':
                parse_str(file_get_contents('php://input'), $data);
                break;
            case 'DELETE':
                parse_str(file_get_contents('php://input'), $data);
                break;
        }
        
        return [
            'method' => $method,
            'data' => $this->sanitizeInput($data),
            'headers' => getallheaders() ?: [],
            'uri' => $_SERVER['REQUEST_URI'] ?? '/',
            'is_ajax' => $this->isAjaxRequest()
        ];
    }
    
    /**
     * Check if request is AJAX
     */
    protected function isAjaxRequest() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Sanitize input data
     */
    protected function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        
        if (is_string($data)) {
            return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
        }
        
        return $data;
    }
    
    /**
     * Validate CSRF token
     */
    protected function validateCsrfToken() {
        if ($this->request['method'] === 'POST') {
            $token = $this->request['data']['csrf_token'] ?? '';
            if (!verifyCsrfToken($token)) {
                $this->jsonResponse(['error' => 'Invalid CSRF token'], 403);
                return false;
            }
        }
        return true;
    }
    
    /**
     * Require authentication
     */
    protected function requireAuth() {
        if (!Auth::isLoggedIn()) {
            if ($this->request['is_ajax']) {
                $this->jsonResponse(['error' => 'Authentication required'], 401);
            } else {
                Auth::redirectToLogin();
            }
            return false;
        }
        return true;
    }
    
    /**
     * Require specific permission
     */
    protected function requirePermission($permission) {
        if (!$this->requireAuth()) {
            return false;
        }
        
        if (!Auth::hasPermission($permission)) {
            if ($this->request['is_ajax']) {
                $this->jsonResponse(['error' => 'Insufficient permissions'], 403);
            } else {
                http_response_code(403);
                $this->render('403');
            }
            return false;
        }
        return true;
    }
    
    /**
     * Validate required fields
     */
    protected function validateRequired($fields, $data = null) {
        if ($data === null) {
            $data = $this->request['data'];
        }
        
        $missing = [];
        foreach ($fields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                $missing[] = $field;
            }
        }
        
        if (!empty($missing)) {
            $message = 'Required fields missing: ' . implode(', ', $missing);
            if ($this->request['is_ajax']) {
                $this->jsonResponse(['error' => $message, 'missing_fields' => $missing], 400);
            } else {
                $this->setFlashMessage('error', $message);
            }
            return false;
        }
        
        return true;
    }
    
    /**
     * Set flash message
     */
    protected function setFlashMessage($type, $message) {
        if (!isset($_SESSION['flash_messages'])) {
            $_SESSION['flash_messages'] = [];
        }
        $_SESSION['flash_messages'][] = ['type' => $type, 'message' => $message];
    }
    
    /**
     * Get flash messages
     */
    protected function getFlashMessages() {
        $messages = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $messages;
    }
    
    /**
     * Redirect to URL
     */
    protected function redirect($url, $statusCode = 302) {
        http_response_code($statusCode);
        header("Location: $url");
        exit;
    }
    
    /**
     * JSON response
     */
    protected function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Render view
     */
    protected function render($view, $data = []) {
        // Add common data
        $data['current_user'] = Auth::getCurrentUser();
        $data['flash_messages'] = $this->getFlashMessages();
        $data['csrf_token'] = generateCsrfToken();
        $data['app_name'] = APP_NAME;
        $data['app_version'] = APP_VERSION;
        
        // Extract data to variables
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Include view file
        $viewFile = APP_ROOT . "/views/$view.php";
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            throw new Exception("View file not found: $view");
        }
        
        // Get content
        $content = ob_get_clean();
        
        // If AJAX request, return content directly
        if ($this->request['is_ajax']) {
            echo $content;
        } else {
            // Wrap in layout
            $this->renderLayout($content, $data);
        }
    }
    
    /**
     * Render layout
     */
    protected function renderLayout($content, $data = []) {
        $data['content'] = $content;
        extract($data);
        
        $layoutFile = APP_ROOT . '/views/layouts/main.php';
        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            echo $content; // Fallback to content only
        }
    }
    
    /**
     * Handle file upload
     */
    protected function handleFileUpload($fieldName, $allowedTypes = null, $maxSize = null) {
        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'No file uploaded or upload error'];
        }
        
        $file = $_FILES[$fieldName];
        
        // Check file size
        $maxSize = $maxSize ?: MAX_UPLOAD_SIZE;
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'File size exceeds maximum allowed size'];
        }
        
        // Check file type
        $allowedTypes = $allowedTypes ?: ALLOWED_UPLOAD_TYPES;
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $allowedTypes)) {
            return ['success' => false, 'message' => 'File type not allowed'];
        }
        
        // Generate unique filename
        $filename = Utils::generateUniqueFilename($file['name'], 'upload_');
        $filepath = UPLOAD_PATH . '/' . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return [
                'success' => true,
                'filename' => $filename,
                'filepath' => $filepath,
                'original_name' => $file['name'],
                'size' => $file['size'],
                'type' => $file['type']
            ];
        } else {
            return ['success' => false, 'message' => 'Failed to save uploaded file'];
        }
    }
    
    /**
     * Get pagination parameters
     */
    protected function getPaginationParams() {
        $page = max(1, (int)($this->request['data']['page'] ?? 1));
        $perPage = min(MAX_PAGE_SIZE, max(1, (int)($this->request['data']['per_page'] ?? DEFAULT_PAGE_SIZE)));
        
        return ['page' => $page, 'per_page' => $perPage];
    }
    
    /**
     * Get search filters from request
     */
    protected function getSearchFilters($allowedFilters = []) {
        $filters = [];
        
        foreach ($allowedFilters as $filter) {
            if (isset($this->request['data'][$filter]) && !empty($this->request['data'][$filter])) {
                $filters[$filter] = $this->request['data'][$filter];
            }
        }
        
        return $filters;
    }
    
    /**
     * Log user activity
     */
    protected function logActivity($action, $details = '') {
        $user = Auth::getCurrentUser();
        $userId = $user ? $user['id'] : null;
        $username = $user ? $user['username'] : 'anonymous';
        
        logActivity($action, $details);
        
        // Also log to database if needed
        if ($userId) {
            $this->db->insert('audit_log', [
                'table_name' => 'system',
                'record_id' => $userId,
                'action' => 'ACTIVITY',
                'new_values' => json_encode(['action' => $action, 'details' => $details]),
                'user_id' => $userId,
                'ip_address' => Utils::getClientIp(),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ]);
        }
    }
    
    /**
     * Handle errors gracefully
     */
    protected function handleError($message, $statusCode = 500) {
        error_log("Controller error: $message");
        
        if ($this->request['is_ajax']) {
            $this->jsonResponse(['error' => $message], $statusCode);
        } else {
            $this->setFlashMessage('error', $message);
            $this->redirect('/dashboard');
        }
    }
    
    /**
     * Success response helper
     */
    protected function successResponse($message, $data = []) {
        if ($this->request['is_ajax']) {
            $this->jsonResponse(array_merge(['success' => true, 'message' => $message], $data));
        } else {
            $this->setFlashMessage('success', $message);
            return true;
        }
    }
    
    /**
     * Error response helper
     */
    protected function errorResponse($message, $statusCode = 400) {
        if ($this->request['is_ajax']) {
            $this->jsonResponse(['success' => false, 'error' => $message], $statusCode);
        } else {
            $this->setFlashMessage('error', $message);
            return false;
        }
    }
}
?>

