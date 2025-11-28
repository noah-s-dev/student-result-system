<?php
/**
 * Security Configuration and Validation Functions
 * Student Result Management System
 */

// Security configuration
class Security {
    
    /**
     * Sanitize and validate input data
     */
    public static function sanitizeInput($input, $type = 'string') {
        if (is_array($input)) {
            return array_map(function($item) use ($type) {
                return self::sanitizeInput($item, $type);
            }, $input);
        }
        
        // Remove whitespace and basic sanitization
        $input = trim($input);
        $input = stripslashes($input);
        
        switch ($type) {
            case 'string':
                return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
                
            case 'email':
                return filter_var($input, FILTER_SANITIZE_EMAIL);
                
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
                
            case 'float':
                return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                
            case 'url':
                return filter_var($input, FILTER_SANITIZE_URL);
                
            case 'phone':
                return preg_replace('/[^0-9+\-\s\(\)]/', '', $input);
                
            case 'alphanumeric':
                return preg_replace('/[^a-zA-Z0-9]/', '', $input);
                
            case 'username':
                return preg_replace('/[^a-zA-Z0-9_\-]/', '', $input);
                
            default:
                return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        }
    }
    
    /**
     * Validate input data
     */
    public static function validateInput($input, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = isset($input[$field]) ? $input[$field] : '';
            
            // Required field check
            if (isset($rule['required']) && $rule['required'] && empty($value)) {
                $errors[$field] = ucfirst($field) . ' is required';
                continue;
            }
            
            // Skip validation if field is empty and not required
            if (empty($value) && (!isset($rule['required']) || !$rule['required'])) {
                continue;
            }
            
            // Length validation
            if (isset($rule['min_length']) && strlen($value) < $rule['min_length']) {
                $errors[$field] = ucfirst($field) . ' must be at least ' . $rule['min_length'] . ' characters';
            }
            
            if (isset($rule['max_length']) && strlen($value) > $rule['max_length']) {
                $errors[$field] = ucfirst($field) . ' must not exceed ' . $rule['max_length'] . ' characters';
            }
            
            // Type validation
            if (isset($rule['type'])) {
                switch ($rule['type']) {
                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field] = 'Please enter a valid email address';
                        }
                        break;
                        
                    case 'int':
                        if (!filter_var($value, FILTER_VALIDATE_INT)) {
                            $errors[$field] = ucfirst($field) . ' must be a valid number';
                        }
                        break;
                        
                    case 'float':
                        if (!filter_var($value, FILTER_VALIDATE_FLOAT)) {
                            $errors[$field] = ucfirst($field) . ' must be a valid decimal number';
                        }
                        break;
                        
                    case 'date':
                        if (!self::validateDate($value)) {
                            $errors[$field] = 'Please enter a valid date (YYYY-MM-DD)';
                        }
                        break;
                        
                    case 'phone':
                        if (!preg_match('/^[0-9+\-\s\(\)]{10,15}$/', $value)) {
                            $errors[$field] = 'Please enter a valid phone number';
                        }
                        break;
                        
                    case 'username':
                        if (!preg_match('/^[a-zA-Z0-9_\-]{3,20}$/', $value)) {
                            $errors[$field] = 'Username must be 3-20 characters and contain only letters, numbers, underscore, and dash';
                        }
                        break;
                        
                    case 'password':
                        if (!self::validatePassword($value)) {
                            $errors[$field] = 'Password must be at least 6 characters long';
                        }
                        break;
                }
            }
            
            // Range validation for numbers
            if (isset($rule['min']) && is_numeric($value) && $value < $rule['min']) {
                $errors[$field] = ucfirst($field) . ' must be at least ' . $rule['min'];
            }
            
            if (isset($rule['max']) && is_numeric($value) && $value > $rule['max']) {
                $errors[$field] = ucfirst($field) . ' must not exceed ' . $rule['max'];
            }
            
            // Pattern validation
            if (isset($rule['pattern']) && !preg_match($rule['pattern'], $value)) {
                $errors[$field] = isset($rule['pattern_message']) ? $rule['pattern_message'] : ucfirst($field) . ' format is invalid';
            }
        }
        
        return $errors;
    }
    
    /**
     * Validate date format
     */
    public static function validateDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
    
    /**
     * Validate password strength
     */
    public static function validatePassword($password) {
        // Minimum 6 characters
        if (strlen($password) < 6) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     */
    public static function verifyCSRFToken($token) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Get CSRF token HTML input
     */
    public static function getCSRFTokenInput() {
        $token = self::generateCSRFToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
    
    /**
     * Rate limiting check
     */
    public static function checkRateLimit($action, $limit = 5, $window = 300) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        
        $key = 'rate_limit_' . $action;
        $now = time();
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [];
        }
        
        // Remove old attempts outside the window
        $_SESSION[$key] = array_filter($_SESSION[$key], function($timestamp) use ($now, $window) {
            return ($now - $timestamp) < $window;
        });
        
        // Check if limit exceeded
        if (count($_SESSION[$key]) >= $limit) {
            return false;
        }
        
        // Add current attempt
        $_SESSION[$key][] = $now;
        
        return true;
    }
    
    /**
     * Log security event
     */
    public static function logSecurityEvent($event, $details = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => $event,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'user_id' => $_SESSION['user_id'] ?? null,
            'details' => $details
        ];
        
        // Log to file (in production, consider using a proper logging system)
        $logFile = '../logs/security.log';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Check for SQL injection patterns
     */
    public static function detectSQLInjection($input) {
        $patterns = [
            '/(\bunion\b.*\bselect\b)/i',
            '/(\bselect\b.*\bfrom\b)/i',
            '/(\binsert\b.*\binto\b)/i',
            '/(\bupdate\b.*\bset\b)/i',
            '/(\bdelete\b.*\bfrom\b)/i',
            '/(\bdrop\b.*\btable\b)/i',
            '/(\bor\b.*=.*)/i',
            '/(\band\b.*=.*)/i',
            '/(\'.*or.*\'.*=.*\')/i',
            '/(\".*or.*\".*=.*\")/i'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Check for XSS patterns
     */
    public static function detectXSS($input) {
        $patterns = [
            '/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi',
            '/<iframe\b[^<]*(?:(?!<\/iframe>)<[^<]*)*<\/iframe>/mi',
            '/javascript:/i',
            '/on\w+\s*=/i',
            '/<object\b[^<]*(?:(?!<\/object>)<[^<]*)*<\/object>/mi',
            '/<embed\b[^<]*(?:(?!<\/embed>)<[^<]*)*<\/embed>/mi'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Secure file upload validation
     */
    public static function validateFileUpload($file, $allowedTypes = [], $maxSize = 2097152) {
        $errors = [];
        
        // Check if file was uploaded
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            $errors[] = 'No file was uploaded';
            return $errors;
        }
        
        // Check file size
        if ($file['size'] > $maxSize) {
            $errors[] = 'File size exceeds maximum allowed size (' . ($maxSize / 1024 / 1024) . 'MB)';
        }
        
        // Check file type
        if (!empty($allowedTypes)) {
            $fileType = mime_content_type($file['tmp_name']);
            if (!in_array($fileType, $allowedTypes)) {
                $errors[] = 'File type not allowed';
            }
        }
        
        // Check for malicious content
        $fileContent = file_get_contents($file['tmp_name']);
        if (self::detectXSS($fileContent) || self::detectSQLInjection($fileContent)) {
            $errors[] = 'File contains potentially malicious content';
        }
        
        return $errors;
    }
    
    /**
     * Generate secure random string
     */
    public static function generateRandomString($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }
    
    /**
     * Hash sensitive data
     */
    public static function hashData($data, $salt = '') {
        return hash('sha256', $data . $salt);
    }
    
    /**
     * Encrypt sensitive data
     */
    public static function encryptData($data, $key) {
        $cipher = 'AES-256-CBC';
        $iv = random_bytes(openssl_cipher_iv_length($cipher));
        $encrypted = openssl_encrypt($data, $cipher, $key, 0, $iv);
        return base64_encode($iv . $encrypted);
    }
    
    /**
     * Decrypt sensitive data
     */
    public static function decryptData($encryptedData, $key) {
        $cipher = 'AES-256-CBC';
        $data = base64_decode($encryptedData);
        $ivLength = openssl_cipher_iv_length($cipher);
        $iv = substr($data, 0, $ivLength);
        $encrypted = substr($data, $ivLength);
        return openssl_decrypt($encrypted, $cipher, $key, 0, $iv);
    }
}

// Security middleware function
function securityMiddleware() {
    // Start session if not already started
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check for suspicious activity
    foreach ($_REQUEST as $key => $value) {
        if (is_string($value)) {
            if (Security::detectSQLInjection($value)) {
                Security::logSecurityEvent('sql_injection_attempt', [
                    'field' => $key,
                    'value' => $value
                ]);
                http_response_code(403);
                die('Forbidden: Suspicious activity detected');
            }
            
            if (Security::detectXSS($value)) {
                Security::logSecurityEvent('xss_attempt', [
                    'field' => $key,
                    'value' => $value
                ]);
                http_response_code(403);
                die('Forbidden: Suspicious activity detected');
            }
        }
    }
    
    // Set security headers
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // HTTPS redirect in production
    if (!isset($_SERVER['HTTPS']) && $_SERVER['SERVER_PORT'] != 443) {
        // Uncomment in production with HTTPS
        // header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], true, 301);
        // exit();
    }
}

// Apply security middleware
securityMiddleware();

// Helper functions
function sanitize($input, $type = 'string') {
    return Security::sanitizeInput($input, $type);
}

function validate($input, $rules) {
    return Security::validateInput($input, $rules);
}

function csrf_token() {
    return Security::generateCSRFToken();
}

function csrf_field() {
    return Security::getCSRFTokenInput();
}

function verify_csrf($token) {
    return Security::verifyCSRFToken($token);
}
?>

