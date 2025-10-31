<?php
/**
 * HoPE Beneficiaries Management System
 * Authentication and Authorization Class
 */

class Auth {
    private static $db;
    
    public static function init() {
        self::$db = Database::getInstance();
    }
    
    /**
     * Authenticate user login
     */
    public static function login($username, $password) {
        self::init();
        
        // Check for too many failed attempts
        if (self::isLockedOut($username)) {
            return [
                'success' => false,
                'message' => 'Account temporarily locked due to too many failed attempts. Please try again later.'
            ];
        }
        
        // Find user
        $user = self::$db->fetchOne(
            "SELECT * FROM users WHERE (username = ? OR email = ?) AND is_active = 1",
            [$username, $username]
        );
        
        if (!$user) {
            self::recordFailedAttempt($username);
            return [
                'success' => false,
                'message' => 'Invalid username or password.'
            ];
        }
        
        // Verify password
        if (!password_verify($password, $user['password_hash'])) {
            self::recordFailedAttempt($username);
            return [
                'success' => false,
                'message' => 'Invalid username or password.'
            ];
        }
        
        // Clear failed attempts
        self::clearFailedAttempts($username);
        
        // Update last login
        self::$db->update('users', 
            ['last_login' => date('Y-m-d H:i:s')],
            'id = ?',
            [$user['id']]
        );
        
        // Create session
        self::createSession($user);
        
        // Log successful login
        logActivity('login', "User {$user['username']} logged in successfully");
        
        return [
            'success' => true,
            'message' => 'Login successful.',
            'user' => $user
        ];
    }
    
    /**
     * Create user session
     */
    private static function createSession($user) {
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['login_time'] = time();
        
        // Store session in database
        $sessionId = session_id();
        $userId = $user['id'];
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        $expiresAt = date('Y-m-d H:i:s', time() + SESSION_LIFETIME);
        
        // Clean up old sessions for this user
        self::$db->delete('user_sessions', 'user_id = ?', [$userId]);
        
        // Insert new session
        self::$db->insert('user_sessions', [
            'id' => $sessionId,
            'user_id' => $userId,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'expires_at' => $expiresAt
        ]);
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        self::init();
        
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            $username = $_SESSION['username'] ?? 'unknown';
            
            // Remove session from database
            $sessionId = session_id();
            self::$db->delete('user_sessions', 'id = ?', [$sessionId]);
            
            // Log logout
            logActivity('logout', "User $username logged out");
        }
        
        // Clear session
        session_unset();
        session_destroy();
        
        // Start new session
        session_start();
        session_regenerate_id(true);
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['login_time'])) {
            return false;
        }
        
        // Check session timeout
        if (time() - $_SESSION['login_time'] > SESSION_LIFETIME) {
            self::logout();
            return false;
        }
        
        // Verify session in database
        self::init();
        $sessionId = session_id();
        $session = self::$db->fetchOne(
            "SELECT * FROM user_sessions WHERE id = ? AND expires_at > NOW()",
            [$sessionId]
        );
        
        if (!$session) {
            self::logout();
            return false;
        }
        
        return true;
    }
    
    /**
     * Get current user
     */
    public static function getCurrentUser() {
        if (!self::isLoggedIn()) {
            return null;
        }
        
        self::init();
        return self::$db->fetchOne(
            "SELECT * FROM users WHERE id = ? AND is_active = 1",
            [$_SESSION['user_id']]
        );
    }
    
    /**
     * Check if user has permission
     */
    public static function hasPermission($permission) {
        if (!self::isLoggedIn()) {
            return false;
        }
        
        return hasPermission($permission);
    }
    
    /**
     * Require authentication
     */
    public static function requireAuth() {
        if (!self::isLoggedIn()) {
            self::redirectToLogin();
        }
    }
    
    /**
     * Require specific permission
     */
    public static function requirePermission($permission) {
        self::requireAuth();
        
        if (!self::hasPermission($permission)) {
            http_response_code(403);
            include APP_ROOT . '/views/403.php';
            exit;
        }
    }
    
    /**
     * Redirect to login page
     */
    public static function redirectToLogin() {
        $currentUrl = $_SERVER['REQUEST_URI'] ?? '/';
        $loginUrl = '/login';
        
        if ($currentUrl !== '/login') {
            $loginUrl .= '?redirect=' . urlencode($currentUrl);
        }
        
        header("Location: $loginUrl");
        exit;
    }
    
    /**
     * Create new user
     */
    public static function createUser($userData) {
        self::init();
        
        // Validate required fields
        $required = ['username', 'email', 'password', 'first_name', 'last_name'];
        foreach ($required as $field) {
            if (empty($userData[$field])) {
                return [
                    'success' => false,
                    'message' => "Field $field is required."
                ];
            }
        }
        
        // Validate password strength
        if (strlen($userData['password']) < PASSWORD_MIN_LENGTH) {
            return [
                'success' => false,
                'message' => "Password must be at least " . PASSWORD_MIN_LENGTH . " characters long."
            ];
        }
        
        // Check if username exists
        $existing = self::$db->fetchOne(
            "SELECT id FROM users WHERE username = ? OR email = ?",
            [$userData['username'], $userData['email']]
        );
        
        if ($existing) {
            return [
                'success' => false,
                'message' => 'Username or email already exists.'
            ];
        }
        
        // Hash password
        $passwordHash = password_hash($userData['password'], PASSWORD_DEFAULT);
        
        // Prepare user data
        $userRecord = [
            'username' => $userData['username'],
            'email' => $userData['email'],
            'password_hash' => $passwordHash,
            'role' => $userData['role'] ?? 'StandardUser',
            'first_name' => $userData['first_name'],
            'last_name' => $userData['last_name'],
            'is_active' => $userData['is_active'] ?? 1
        ];
        
        try {
            $userId = self::$db->insert('users', $userRecord);
            
            logActivity('user_created', "New user created: {$userData['username']}");
            
            return [
                'success' => true,
                'message' => 'User created successfully.',
                'user_id' => $userId
            ];
        } catch (Exception $e) {
            error_log("User creation failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create user. Please try again.'
            ];
        }
    }
    
    /**
     * Update user
     */
    public static function updateUser($userId, $userData) {
        self::init();
        
        // Remove password from update if empty
        if (isset($userData['password']) && empty($userData['password'])) {
            unset($userData['password']);
        } else if (isset($userData['password'])) {
            // Hash new password
            $userData['password_hash'] = password_hash($userData['password'], PASSWORD_DEFAULT);
            unset($userData['password']);
        }
        
        try {
            $affected = self::$db->update('users', $userData, 'id = ?', [$userId]);
            
            if ($affected > 0) {
                logActivity('user_updated', "User ID $userId updated");
                return [
                    'success' => true,
                    'message' => 'User updated successfully.'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'No changes made or user not found.'
                ];
            }
        } catch (Exception $e) {
            error_log("User update failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update user. Please try again.'
            ];
        }
    }
    
    /**
     * Delete user
     */
    public static function deleteUser($userId) {
        self::init();
        
        // Don't allow deleting current user
        if ($userId == $_SESSION['user_id']) {
            return [
                'success' => false,
                'message' => 'Cannot delete your own account.'
            ];
        }
        
        try {
            $affected = self::$db->delete('users', 'id = ?', [$userId]);
            
            if ($affected > 0) {
                logActivity('user_deleted', "User ID $userId deleted");
                return [
                    'success' => true,
                    'message' => 'User deleted successfully.'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'User not found.'
                ];
            }
        } catch (Exception $e) {
            error_log("User deletion failed: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to delete user. Please try again.'
            ];
        }
    }
    
    /**
     * Generate password reset token
     */
    public static function generatePasswordResetToken($email) {
        self::init();
        
        $user = self::$db->fetchOne("SELECT * FROM users WHERE email = ? AND is_active = 1", [$email]);
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Email address not found.'
            ];
        }
        
        // Generate token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour
        
        // Update user record
        self::$db->update('users', 
            [
                'password_reset_token' => $token,
                'password_reset_expires' => $expires
            ],
            'id = ?',
            [$user['id']]
        );
        
        logActivity('password_reset_requested', "Password reset requested for user: {$user['username']}");
        
        return [
            'success' => true,
            'message' => 'Password reset token generated.',
            'token' => $token,
            'user' => $user
        ];
    }
    
    /**
     * Reset password with token
     */
    public static function resetPassword($token, $newPassword) {
        self::init();
        
        // Find user with valid token
        $user = self::$db->fetchOne(
            "SELECT * FROM users WHERE password_reset_token = ? AND password_reset_expires > NOW() AND is_active = 1",
            [$token]
        );
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid or expired reset token.'
            ];
        }
        
        // Validate new password
        if (strlen($newPassword) < PASSWORD_MIN_LENGTH) {
            return [
                'success' => false,
                'message' => "Password must be at least " . PASSWORD_MIN_LENGTH . " characters long."
            ];
        }
        
        // Hash new password
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update user record
        self::$db->update('users', 
            [
                'password_hash' => $passwordHash,
                'password_reset_token' => null,
                'password_reset_expires' => null
            ],
            'id = ?',
            [$user['id']]
        );
        
        logActivity('password_reset_completed', "Password reset completed for user: {$user['username']}");
        
        return [
            'success' => true,
            'message' => 'Password reset successfully.'
        ];
    }
    
    /**
     * Record failed login attempt
     */
    private static function recordFailedAttempt($username) {
        $key = 'failed_attempts_' . md5($username . $_SERVER['REMOTE_ADDR']);
        $attempts = $_SESSION[$key] ?? 0;
        $_SESSION[$key] = $attempts + 1;
        $_SESSION[$key . '_time'] = time();
    }
    
    /**
     * Clear failed login attempts
     */
    private static function clearFailedAttempts($username) {
        $key = 'failed_attempts_' . md5($username . $_SERVER['REMOTE_ADDR']);
        unset($_SESSION[$key]);
        unset($_SESSION[$key . '_time']);
    }
    
    /**
     * Check if account is locked out
     */
    private static function isLockedOut($username) {
        $key = 'failed_attempts_' . md5($username . $_SERVER['REMOTE_ADDR']);
        $attempts = $_SESSION[$key] ?? 0;
        $lastAttempt = $_SESSION[$key . '_time'] ?? 0;
        
        if ($attempts >= MAX_LOGIN_ATTEMPTS) {
            if (time() - $lastAttempt < LOGIN_LOCKOUT_TIME) {
                return true;
            } else {
                // Lockout period expired, clear attempts
                self::clearFailedAttempts($username);
            }
        }
        
        return false;
    }
    
    /**
     * Clean up expired sessions
     */
    public static function cleanupExpiredSessions() {
        self::init();
        $deleted = self::$db->delete('user_sessions', 'expires_at < NOW()');
        return $deleted;
    }
}
?>

