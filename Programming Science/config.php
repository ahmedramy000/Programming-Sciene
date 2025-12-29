<?php
// config.php - Database configuration and security settings
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME_USERS', 'users_secure');
define('DB_NAME_MAIN', 'database');

// Security settings
define('SECRET_KEY', 'your-very-secure-secret-key-change-in-production');
define('PASSWORD_MIN_LENGTH', 6);
define('MAX_LOGIN_ATTEMPTS', 5);
define('ACCOUNT_LOCK_TIME', 15); // minutes

// Error reporting (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection function
function getDBConnection($db_name) {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . $db_name, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        error_log("Database connection error: " . $e->getMessage());
        die(json_encode(['success' => false, 'message' => 'Database connection failed']));
    }
}

// Utility functions
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function generateSecureToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        sendJsonResponse(['success' => false, 'message' => 'Not logged in'], 401);
    }
}
?>