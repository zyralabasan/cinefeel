<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application configuration
define('APP_NAME', 'CineFeel');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/cinefeel');
define('ADMIN_PATH', '/admin');
define('API_BASE', BASE_URL . '/api/');


// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cinefeel');
define('DB_CHARSET', 'utf8mb4');

// Error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Timezone
date_default_timezone_set('UTC');

// Include Database class and other model classes
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Movie.php';
require_once __DIR__ . '/../classes/Mood.php';

// Connect to database using the Database class
try {
    $database = new Database();
    $pdo = $database->getConnection();
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize model classes
$movieModel = new Movie($pdo);
$moodModel = new Mood($pdo);


// Helper functions
if (!function_exists('redirect')) {
    function redirect($url) {
        // Handle absolute URLs
        if (strpos($url, 'http') === 0) {
            header("Location: $url");
            exit();
        }
        
        // Build base path
        $base = BASE_URL;
        
        // Clean and build final URL
        $redirectUrl = rtrim($base, '/') . '/' . ltrim($url, '/');
        $redirectUrl = preg_replace('/([^:])\/\//', '$1/', $redirectUrl);
        
        header("Location: $redirectUrl");
        exit();
    }
}

if (!function_exists('sanitize')) {
    function sanitize($data) {
        if (is_array($data)) {
            return array_map('sanitize', $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('jsonResponse')) {
    function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
        exit();
    }
}

// Flash message functions (RE-ADDED for non-AJAX pages)
if (!function_exists('setMessage')) {
    function setMessage($message, $type = 'info') {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
}

if (!function_exists('getMessage')) {
    function getMessage() {
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            $type = $_SESSION['flash_type'] ?? 'info';
            unset($_SESSION['flash_message']);
            unset($_SESSION['flash_type']);
            return ['message' => $message, 'type' => $type];
        }
        return null;
    }
}

if (!function_exists('displayMessage')) {
    function displayMessage() {
        $message = getMessage();
        if ($message) {
            echo '<div class="alert alert-' . htmlspecialchars($message['type']) . ' alert-dismissible fade show" role="alert">';
            echo htmlspecialchars($message['message']);
            echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
            echo '</div>';
        }
    }
}

// CSRF token functions (can be removed if not used for other forms, but kept for now)
if (!function_exists('generateCsrfToken')) {
    function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verifyCsrfToken')) {
    function verifyCsrfToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

// Generate CSRF token for forms
$csrfToken = generateCsrfToken();
