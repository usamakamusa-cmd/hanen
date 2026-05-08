<?php
/**
 * HAVEN OF HOPE FOUNDATION UGANDA
 * Database Configuration File
 * 
 * Update the constants below with your actual MySQL credentials
 * before deploying to a PHP/MySQL hosting environment.
 */

// Prevent direct access
defined('HOH_APP') or die('Direct access not permitted.');

// ===== DATABASE CONFIGURATION =====
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'haven_of_hope');
define('DB_USER', 'root');          // Change to your DB username
define('DB_PASS', '');              // Change to your DB password
define('DB_CHARSET', 'utf8mb4');

// ===== APPLICATION SETTINGS =====
define('APP_NAME', 'Haven of Hope Foundation Uganda');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost'); // Change to your domain

// ===== ADMIN CREDENTIALS (use hashed passwords in production) =====
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', password_hash('hoh2024', PASSWORD_BCRYPT));

// ===== EMAIL SETTINGS =====
define('ADMIN_EMAIL', 'havenhopefoundation22@gmail.com');
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'havenhopefoundation22@gmail.com');
define('SMTP_PASS', '');  // Set your app password

// ===== TIMEZONE =====
date_default_timezone_set('Africa/Kampala');

// ===== DATABASE CONNECTION FUNCTION =====
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

// ===== JSON RESPONSE HELPER =====
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    echo json_encode($data);
    exit;
}

// ===== SANITIZE INPUT =====
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// ===== HTTP SECURITY HEADERS =====
function setSecurityHeaders() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' cdn.jsdelivr.net; style-src \'self\' \'unsafe-inline\' cdn.jsdelivr.net; img-src \'self\' data:; font-src \'self\' cdn.jsdelivr.net');
}

// Call security headers on every request
setSecurityHeaders();

// ===== GENERATE REGISTRATION NUMBER =====
function generateRegNumber($prefix) {
    return $prefix . '-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
}

// ===== SESSION START =====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== SECURITY HEADERS =====
if (session_status() === PHP_SESSION_ACTIVE) {
    // Prevent session fixation attacks
    session_regenerate_id(true);
    
    // Set secure session cookie options
    ini_set('session.cookie_secure', 1);
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_samesite', 'Strict');
}

// ===== CSRF TOKEN GENERATION =====
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// ===== CSRF TOKEN VERIFICATION =====
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ===== RATE LIMITING (Basic) =====
function checkRateLimit($identifier, $maxAttempts = 5, $timeWindowSeconds = 300) {
    $cacheKey = "ratelimit_" . md5($identifier);
    if (!isset($_SESSION[$cacheKey])) {
        $_SESSION[$cacheKey] = [];
    }
    
    $now = time();
    $_SESSION[$cacheKey] = array_filter($_SESSION[$cacheKey], function($timestamp) use ($now, $timeWindowSeconds) {
        return ($now - $timestamp) < $timeWindowSeconds;
    });
    
    if (count($_SESSION[$cacheKey]) >= $maxAttempts) {
        return false;
    }
    
    $_SESSION[$cacheKey][] = $now;
    return true;
}
