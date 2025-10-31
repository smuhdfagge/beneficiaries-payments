<?php
/**
 * HoPE Beneficiaries Management System
 * Main Application Entry Point
 */

// Define application root
define('APP_ROOT', __DIR__);

// Load configuration
require_once APP_ROOT . '/config/app.php';
require_once APP_ROOT . '/config/database.php';

// Load core classes
require_once APP_ROOT . '/includes/Database.php';
require_once APP_ROOT . '/includes/Auth.php';
require_once APP_ROOT . '/includes/Utils.php';

// Load base classes
require_once APP_ROOT . '/controllers/BaseController.php';
require_once APP_ROOT . '/models/BaseModel.php';

// Simple autoloader for controllers and models
spl_autoload_register(function ($class) {
    $directories = [
        APP_ROOT . '/controllers/',
        APP_ROOT . '/models/',
        APP_ROOT . '/includes/'
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Error handler
set_error_handler(function($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    
    $errorMsg = "Error: $message in $file on line $line";
    error_log($errorMsg);
    
    if (APP_DEBUG) {
        echo "<div style='background: #ffebee; color: #c62828; padding: 10px; margin: 10px; border-left: 4px solid #c62828;'>";
        echo "<strong>Error:</strong> $message<br>";
        echo "<strong>File:</strong> $file<br>";
        echo "<strong>Line:</strong> $line";
        echo "</div>";
    }
    
    return true;
});

// Exception handler
set_exception_handler(function($exception) {
    $errorMsg = "Uncaught exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine();
    error_log($errorMsg);
    
    if (APP_DEBUG) {
        echo "<div style='background: #ffebee; color: #c62828; padding: 10px; margin: 10px; border-left: 4px solid #c62828;'>";
        echo "<strong>Exception:</strong> " . $exception->getMessage() . "<br>";
        echo "<strong>File:</strong> " . $exception->getFile() . "<br>";
        echo "<strong>Line:</strong> " . $exception->getLine() . "<br>";
        echo "<strong>Stack trace:</strong><pre>" . $exception->getTraceAsString() . "</pre>";
        echo "</div>";
    } else {
        include APP_ROOT . '/views/error.php';
    }
});

/**
 * Simple router
 */
class Router {
    private $routes;
    
    public function __construct($routes) {
        $this->routes = $routes;
    }
    
    public function route($uri) {
        // Remove query string and leading/trailing slashes
        $uri = trim(parse_url($uri, PHP_URL_PATH), '/');
        
        // Default route
        if (empty($uri)) {
            $uri = 'dashboard';
        }
        
        // Check if route exists
        if (!isset($this->routes[$uri])) {
            $this->handleNotFound();
            return;
        }
        
        // Parse controller and method
        $route = $this->routes[$uri];
        list($controller, $method) = explode('@', $route);
        
        // Check if controller exists
        if (!class_exists($controller)) {
            $this->handleError("Controller $controller not found");
            return;
        }
        
        // Create controller instance
        $controllerInstance = new $controller();
        
        // Check if method exists
        if (!method_exists($controllerInstance, $method)) {
            $this->handleError("Method $method not found in controller $controller");
            return;
        }
        
        // Check authentication for protected routes
        if (!$this->isPublicRoute($uri) && !Auth::isLoggedIn()) {
            Auth::redirectToLogin();
            return;
        }
        
        // Check permissions
        if (!$this->checkPermissions($uri)) {
            $this->handleUnauthorized();
            return;
        }
        
        // Execute controller method
        try {
            $controllerInstance->$method();
        } catch (Exception $e) {
            error_log("Controller error: " . $e->getMessage());
            $this->handleError("An error occurred while processing your request");
        }
    }
    
    private function isPublicRoute($uri) {
        $publicRoutes = ['login', 'authenticate', 'forgot-password', 'reset-password'];
        return in_array($uri, $publicRoutes);
    }
    
    private function checkPermissions($uri) {
        // Skip permission check for public routes
        if ($this->isPublicRoute($uri)) {
            return true;
        }
        
        // Map routes to permissions
        $routePermissions = [
            'dashboard' => 'dashboard.view',
            'beneficiaries' => 'beneficiaries.view',
            'beneficiaries/create' => 'beneficiaries.create',
            'beneficiaries/edit' => 'beneficiaries.edit',
            'beneficiaries/delete' => 'beneficiaries.delete',
            'tranches/manage' => 'tranches.manage',
            'import' => 'import.upload',
            'export' => 'export.data',
            'users' => 'users.manage',
            'system/config' => 'system.config'
        ];
        
        if (isset($routePermissions[$uri])) {
            return hasPermission($routePermissions[$uri]);
        }
        
        // Default to allowing access if no specific permission defined
        return true;
    }
    
    private function handleNotFound() {
        http_response_code(404);
        include APP_ROOT . '/views/404.php';
    }
    
    private function handleUnauthorized() {
        http_response_code(403);
        include APP_ROOT . '/views/403.php';
    }
    
    private function handleError($message) {
        http_response_code(500);
        if (APP_DEBUG) {
            echo "<h1>Error</h1><p>$message</p>";
        } else {
            include APP_ROOT . '/views/error.php';
        }
    }
}

/**
 * Application class
 */
class Application {
    private $router;
    
    public function __construct() {
        global $routes;
        $this->router = new Router($routes);
    }
    
    public function run() {
        // Get request URI
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        
        // Handle AJAX requests
        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
        }
        
        // Route the request
        $this->router->route($uri);
    }
    
    private function isAjaxRequest() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}

// Initialize and run application
try {
    $app = new Application();
    $app->run();
} catch (Exception $e) {
    error_log("Application error: " . $e->getMessage());
    
    if (APP_DEBUG) {
        echo "<h1>Application Error</h1>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    } else {
        include APP_ROOT . '/views/error.php';
    }
}
?>

