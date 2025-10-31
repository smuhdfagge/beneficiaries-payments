<?php
/**
 * HoPE Beneficiaries Management System
 * Utility Functions and Helpers
 */

class Utils {
    
    /**
     * Validate NIDHH format
     */
    public static function validateNidhh($nidhh) {
        if (empty($nidhh)) {
            return ['valid' => false, 'message' => 'NIDHH is required'];
        }
        
        if (strlen($nidhh) > 50) {
            return ['valid' => false, 'message' => 'NIDHH must not exceed 50 characters'];
        }
        
        if (!preg_match('/^[A-Z0-9]+$/', $nidhh)) {
            return ['valid' => false, 'message' => 'NIDHH must contain only uppercase letters and numbers'];
        }
        
        return ['valid' => true, 'message' => 'Valid NIDHH'];
    }
    
    /**
     * Validate phone number (E.164 format preferred)
     */
    public static function validatePhone($phone) {
        if (empty($phone)) {
            return ['valid' => true, 'message' => 'Phone number is optional'];
        }
        
        // Remove spaces and dashes
        $cleanPhone = preg_replace('/[\s\-]/', '', $phone);
        
        // Check E.164 format first
        if (preg_match('/^\+?[1-9]\d{1,14}$/', $cleanPhone)) {
            return ['valid' => true, 'message' => 'Valid phone number', 'formatted' => $cleanPhone];
        }
        
        // Fallback to numeric string length check
        if (preg_match('/^\d{7,15}$/', $cleanPhone)) {
            return ['valid' => true, 'message' => 'Valid phone number', 'formatted' => $cleanPhone];
        }
        
        return ['valid' => false, 'message' => 'Invalid phone number format'];
    }
    
    /**
     * Validate account number
     */
    public static function validateAccountNumber($accountNumber) {
        if (empty($accountNumber)) {
            return ['valid' => true, 'message' => 'Account number is optional'];
        }
        
        // Remove spaces and dashes
        $cleanAccount = preg_replace('/[\s\-]/', '', $accountNumber);
        
        // Check if numeric
        if (!preg_match('/^\d+$/', $cleanAccount)) {
            return ['valid' => false, 'message' => 'Account number must contain only digits'];
        }
        
        // Check length (typically 10-20 digits for most banks)
        if (strlen($cleanAccount) < 10 || strlen($cleanAccount) > 20) {
            return ['valid' => false, 'message' => 'Account number must be between 10 and 20 digits'];
        }
        
        return ['valid' => true, 'message' => 'Valid account number', 'formatted' => $cleanAccount];
    }
    
    /**
     * Validate age
     */
    public static function validateAge($age) {
        if (empty($age)) {
            return ['valid' => true, 'message' => 'Age is optional'];
        }
        
        if (!is_numeric($age)) {
            return ['valid' => false, 'message' => 'Age must be a number'];
        }
        
        $age = (int)$age;
        
        if ($age < 0 || $age > 120) {
            return ['valid' => false, 'message' => 'Age must be between 0 and 120'];
        }
        
        return ['valid' => true, 'message' => 'Valid age'];
    }
    
    /**
     * Validate gender
     */
    public static function validateGender($gender) {
        if (empty($gender)) {
            return ['valid' => true, 'message' => 'Gender is optional'];
        }
        
        $validGenders = ['Male', 'Female', 'Other', 'Unknown'];
        
        if (!in_array($gender, $validGenders)) {
            return ['valid' => false, 'message' => 'Gender must be one of: ' . implode(', ', $validGenders)];
        }
        
        return ['valid' => true, 'message' => 'Valid gender'];
    }
    
    /**
     * Validate amount
     */
    public static function validateAmount($amount) {
        if (empty($amount)) {
            return ['valid' => true, 'message' => 'Amount is optional', 'formatted' => 0.00];
        }
        
        if (!is_numeric($amount)) {
            return ['valid' => false, 'message' => 'Amount must be a number'];
        }
        
        $amount = (float)$amount;
        
        if ($amount < 0) {
            return ['valid' => false, 'message' => 'Amount cannot be negative'];
        }
        
        if ($amount > 999999999.99) {
            return ['valid' => false, 'message' => 'Amount is too large'];
        }
        
        return ['valid' => true, 'message' => 'Valid amount', 'formatted' => number_format($amount, 2, '.', '')];
    }
    
    /**
     * Validate date
     */
    public static function validateDate($date, $format = 'Y-m-d') {
        if (empty($date)) {
            return ['valid' => true, 'message' => 'Date is optional'];
        }
        
        $dateObj = DateTime::createFromFormat($format, $date);
        
        if (!$dateObj || $dateObj->format($format) !== $date) {
            return ['valid' => false, 'message' => "Date must be in format $format"];
        }
        
        // Check if date is not in the future (for payment dates)
        if ($dateObj > new DateTime()) {
            return ['valid' => false, 'message' => 'Date cannot be in the future'];
        }
        
        return ['valid' => true, 'message' => 'Valid date', 'formatted' => $dateObj->format('Y-m-d')];
    }
    
    /**
     * Calculate tranche status based on payment dates
     */
    public static function calculateTrancheStatus($firstDate, $secondDate, $thirdDate) {
        $completedTranches = 0;
        
        if (!empty($firstDate)) $completedTranches++;
        if (!empty($secondDate)) $completedTranches++;
        if (!empty($thirdDate)) $completedTranches++;
        
        switch ($completedTranches) {
            case 0:
                return 'NotStarted';
            case 3:
                return 'Completed';
            default:
                return 'Partial';
        }
    }
    
    /**
     * Calculate total amount from tranche amounts
     */
    public static function calculateTotalAmount($firstAmount, $secondAmount, $thirdAmount) {
        $total = 0;
        
        if (is_numeric($firstAmount)) $total += (float)$firstAmount;
        if (is_numeric($secondAmount)) $total += (float)$secondAmount;
        if (is_numeric($thirdAmount)) $total += (float)$thirdAmount;
        
        return number_format($total, 2, '.', '');
    }
    
    /**
     * Format currency for display
     */
    public static function formatCurrency($amount, $currency = '₦') {
        return $currency . number_format((float)$amount, 2);
    }
    
    /**
     * Format date for display
     */
    public static function formatDate($date, $format = 'M j, Y') {
        if (empty($date)) return '';
        return date($format, strtotime($date));
    }
    
    /**
     * Format datetime for display
     */
    public static function formatDateTime($datetime, $format = 'M j, Y g:i A') {
        if (empty($datetime)) return '';
        return date($format, strtotime($datetime));
    }
    
    /**
     * Generate unique filename
     */
    public static function generateUniqueFilename($originalName, $prefix = '') {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $basename = pathinfo($originalName, PATHINFO_FILENAME);
        $timestamp = date('Y-m-d_H-i-s');
        $random = substr(md5(uniqid()), 0, 8);
        
        return $prefix . $basename . '_' . $timestamp . '_' . $random . '.' . $extension;
    }
    
    /**
     * Sanitize filename
     */
    public static function sanitizeFilename($filename) {
        // Remove dangerous characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        
        // Remove multiple underscores
        $filename = preg_replace('/_+/', '_', $filename);
        
        // Trim underscores from start and end
        $filename = trim($filename, '_');
        
        return $filename;
    }
    
    /**
     * Get file size in human readable format
     */
    public static function formatFileSize($bytes) {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
    
    /**
     * Validate CSV headers
     */
    public static function validateCsvHeaders($headers, $requiredHeaders) {
        $missing = [];
        $extra = [];
        
        foreach ($requiredHeaders as $required) {
            if (!in_array($required, $headers)) {
                $missing[] = $required;
            }
        }
        
        foreach ($headers as $header) {
            if (!in_array($header, $requiredHeaders)) {
                $extra[] = $header;
            }
        }
        
        return [
            'valid' => empty($missing),
            'missing' => $missing,
            'extra' => $extra,
            'message' => empty($missing) ? 'Headers are valid' : 'Missing required headers: ' . implode(', ', $missing)
        ];
    }
    
    /**
     * Clean CSV data
     */
    public static function cleanCsvData($data) {
        if (is_array($data)) {
            return array_map([self::class, 'cleanCsvData'], $data);
        }
        
        // Remove BOM if present
        $data = str_replace("\xEF\xBB\xBF", '', $data);
        
        // Trim whitespace
        $data = trim($data);
        
        // Convert empty strings to null
        if ($data === '') {
            return null;
        }
        
        return $data;
    }
    
    /**
     * Generate pagination links
     */
    public static function generatePaginationLinks($currentPage, $totalPages, $baseUrl, $params = []) {
        $links = [];
        $range = 2; // Number of pages to show on each side of current page
        
        // Build query string from parameters
        $queryString = '';
        if (!empty($params)) {
            $queryString = '?' . http_build_query($params);
        }
        
        // Previous link
        if ($currentPage > 1) {
            $prevParams = array_merge($params, ['page' => $currentPage - 1]);
            $links['prev'] = $baseUrl . '?' . http_build_query($prevParams);
        }
        
        // Page links
        $start = max(1, $currentPage - $range);
        $end = min($totalPages, $currentPage + $range);
        
        for ($i = $start; $i <= $end; $i++) {
            $pageParams = array_merge($params, ['page' => $i]);
            $links['pages'][$i] = [
                'url' => $baseUrl . '?' . http_build_query($pageParams),
                'current' => $i == $currentPage
            ];
        }
        
        // Next link
        if ($currentPage < $totalPages) {
            $nextParams = array_merge($params, ['page' => $currentPage + 1]);
            $links['next'] = $baseUrl . '?' . http_build_query($nextParams);
        }
        
        return $links;
    }
    
    /**
     * Export data to CSV
     */
    public static function exportToCsv($data, $filename, $headers = null) {
        // Set headers for download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Write headers
        if ($headers) {
            fputcsv($output, $headers);
        } elseif (!empty($data)) {
            fputcsv($output, array_keys($data[0]));
        }
        
        // Write data
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Generate random password
     */
    public static function generatePassword($length = 12) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        $password = '';
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        
        return $password;
    }
    
    /**
     * Send email (basic implementation)
     */
    public static function sendEmail($to, $subject, $message, $headers = []) {
        $defaultHeaders = [
            'From' => MAIL_FROM_NAME . ' <' . MAIL_FROM_EMAIL . '>',
            'Reply-To' => MAIL_FROM_EMAIL,
            'Content-Type' => 'text/html; charset=UTF-8',
            'X-Mailer' => 'HoPE System'
        ];
        
        $allHeaders = array_merge($defaultHeaders, $headers);
        $headerString = '';
        
        foreach ($allHeaders as $key => $value) {
            $headerString .= "$key: $value\r\n";
        }
        
        return mail($to, $subject, $message, $headerString);
    }
    
    /**
     * Log error with context
     */
    public static function logError($message, $context = []) {
        $logMessage = $message;
        
        if (!empty($context)) {
            $logMessage .= ' Context: ' . json_encode($context);
        }
        
        error_log($logMessage);
        logActivity('error', $logMessage, 'ERROR');
    }
    
    /**
     * Create breadcrumb navigation
     */
    public static function createBreadcrumb($items) {
        $breadcrumb = '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
        
        $count = count($items);
        foreach ($items as $index => $item) {
            if ($index === $count - 1) {
                // Last item (current page)
                $breadcrumb .= '<li class="breadcrumb-item active" aria-current="page">' . htmlspecialchars($item['title']) . '</li>';
            } else {
                // Link items
                $breadcrumb .= '<li class="breadcrumb-item"><a href="' . htmlspecialchars($item['url']) . '">' . htmlspecialchars($item['title']) . '</a></li>';
            }
        }
        
        $breadcrumb .= '</ol></nav>';
        return $breadcrumb;
    }
    
    /**
     * Get client IP address
     */
    public static function getClientIp() {
        $ipKeys = ['HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                // Handle comma-separated IPs (from proxies)
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
}
?>

