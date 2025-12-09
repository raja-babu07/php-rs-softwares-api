<?php
/**
 * R.S. Softwares API Configuration Example
 * 
 * Copy this file to config.php and update with your values
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'rs_softwares');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// JWT Configuration
define('JWT_SECRET', 'change-this-to-a-very-secret-random-string');
define('JWT_ALGORITHM', 'HS256');

// Site URLs
define('SITE_URL', 'https://rs-softwares.netlify.app');
define('API_URL', 'https://your-api-domain.com/api');

// File Upload Settings
define('UPLOAD_DIR', __DIR__ . '/api/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// API Settings
define('API_VERSION', '1.0.0');
define('API_RATE_LIMIT', 100); // Requests per hour per IP
define('ENABLE_CACHE', true);
define('CACHE_TTL', 300); // 5 minutes

// Email Settings (for contact form notifications)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM', 'noreply@rs-softwares.com');
define('ADMIN_EMAIL', 'admin@rs-softwares.com');

// Security Settings
define('ENABLE_HTTPS', true);
define('ALLOWED_ORIGINS', [
    'https://rs-softwares.netlify.app',
    'http://localhost:3000',
    'http://localhost:5500'
]);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting
if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Application Environment
define('ENVIRONMENT', 'development'); // development, staging, production

// Maintenance Mode
define('MAINTENANCE_MODE', false);

// Database Character Set
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATION', 'utf8mb4_unicode_ci');

// Session Settings (if using sessions)
define('SESSION_LIFETIME', 86400); // 24 hours
define('SESSION_NAME', 'rs_softwares_api');

// CORS Settings
header('Access-Control-Allow-Origin: ' . (ENVIRONMENT === 'production' ? SITE_URL : '*'));
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Max-Age: 86400'); // 24 hours

// Security Headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

// Content Security Policy (CSP)
if (ENVIRONMENT === 'production') {
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline';");
}

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Auto-load classes
spl_autoload_register(function ($class_name) {
    $directories = [
        __DIR__ . '/api/models/',
        __DIR__ . '/api/controllers/',
        __DIR__ . '/api/middleware/',
        __DIR__ . '/api/utils/'
    ];
    
    foreach ($directories as $directory) {
        $file = $directory . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Create database connection function
function getDatabaseConnection() {
    static $connection = null;
    
    if ($connection === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $connection = new PDO($dsn, DB_USER, DB_PASS);
            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $connection->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
            // Set timezone for database connection
            $connection->exec("SET time_zone = '+05:30'");
            
        } catch(PDOException $e) {
            // Log error in production
            if (ENVIRONMENT === 'production') {
                error_log("Database Connection Error: " . $e->getMessage());
                die(json_encode([
                    'status' => 'error',
                    'message' => 'Database connection failed. Please try again later.'
                ]));
            } else {
                die(json_encode([
                    'status' => 'error',
                    'message' => 'Database connection failed: ' . $e->getMessage()
                ]));
            }
        }
    }
    
    return $connection;
}

// Helper function to get request data
function getRequestData() {
    $contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
    
    if (stripos($contentType, 'application/json') !== false) {
        $data = json_decode(file_get_contents("php://input"), true);
        return $data ?: [];
    }
    
    return $_POST;
}

// Helper function to validate required fields
function validateRequired($data, $requiredFields) {
    $errors = [];
    
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || (is_string($data[$field]) && trim($data[$field]) === '')) {
            $errors[$field] = "The {$field} field is required";
        }
    }
    
    return empty($errors) ? null : $errors;
}

// Helper function to sanitize input
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Rate limiting helper
function checkRateLimit($ip, $limit = API_RATE_LIMIT) {
    static $requests = [];
    
    $currentMinute = floor(time() / 60);
    
    if (!isset($requests[$ip])) {
        $requests[$ip] = [];
    }
    
    // Remove old entries
    $requests[$ip] = array_filter($requests[$ip], function($time) use ($currentMinute) {
        return $time > $currentMinute - 60;
    });
    
    // Check limit
    if (count($requests[$ip]) >= $limit) {
        return false;
    }
    
    // Add current request
    $requests[$ip][] = $currentMinute;
    return true;
}
?>