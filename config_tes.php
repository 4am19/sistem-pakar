<?php
/**
 * File Konfigurasi Sistem Pemeriksaan Mata
 * File: config.php
 * 
 * File ini berisi semua konfigurasi database dan fungsi helper
 * yang digunakan di seluruh aplikasi
 */

// ==================== KONFIGURASI DATABASE ====================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Kosongkan jika tidak ada password
define('DB_NAME', 'visihealth');
define('DB_CHARSET', 'utf8mb4');
define('DB_PORT', 3306); // Port default MySQL

// ==================== KONFIGURASI APLIKASI ====================

define('APP_NAME', 'Vision Screening System');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/vision-screening/');
define('APP_TIMEZONE', 'Asia/Jakarta');

// ==================== TIMEZONE ====================

date_default_timezone_set(APP_TIMEZONE);

// ==================== ERROR REPORTING ====================

// Development mode
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ==================== FUNGSI DATABASE ====================

/**
 * Fungsi untuk koneksi ke database
 * @return mysqli Database connection object
 */
function getDatabaseConnection() {
    try {
        // Buat koneksi
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        
        // Cek koneksi
        if ($conn->connect_error) {
            throw new Exception("Database connection failed: " . $conn->connect_error);
        }
        
        // Set charset
        if (!$conn->set_charset(DB_CHARSET)) {
            throw new Exception("Error setting charset: " . $conn->error);
        }
        
        return $conn;
        
    } catch (Exception $e) {
        // Log error
        error_log("[" . date('Y-m-d H:i:s') . "] Database Error: " . $e->getMessage() . "\n", 3, __DIR__ . '/error.log');
        die("Database connection error. Please make sure MySQL is running and database 'visihealth' exists.");
    }
}

/**
 * Fungsi untuk test koneksi database
 * @return array Status koneksi
 */
function testDatabaseConnection() {
    try {
        $conn = getDatabaseConnection();
        $result = $conn->query("SELECT VERSION() as version");
        $version = $result->fetch_assoc();
        $conn->close();
        
        return [
            'success' => true,
            'message' => 'Database connected successfully',
            'mysql_version' => $version['version']
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

// ==================== FUNGSI RESPONSE JSON ====================

/**
 * Fungsi untuk mengirim response JSON
 */
function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Fungsi untuk response sukses
 */
function sendSuccess($message = 'Success', $data = []) {
    sendJsonResponse([
        'success' => true,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ], 200);
}

/**
 * Fungsi untuk response error
 */
function sendError($message = 'Error occurred', $statusCode = 400) {
    sendJsonResponse([
        'success' => false,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ], $statusCode);
}

// ==================== FUNGSI LOGGING ====================

/**
 * Fungsi untuk log error
 */
function logError($message, $file = 'error.log') {
    $logFile = __DIR__ . '/' . $file;
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    
    $logMessage = "[$timestamp] [IP: $ip] $message\n";
    error_log($logMessage, 3, $logFile);
}

/**
 * Fungsi untuk log aktivitas
 */
function logActivity($activity, $details = '') {
    $logFile = __DIR__ . '/activity.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    
    $logMessage = "[$timestamp] [IP: $ip] [$activity]";
    
    if (!empty($details)) {
        $logMessage .= " - $details";
    }
    
    $logMessage .= "\n";
    error_log($logMessage, 3, $logFile);
}

// ==================== FUNGSI VALIDASI ====================

/**
 * Fungsi untuk validasi email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Fungsi untuk sanitize string
 */
function sanitizeString($string) {
    return htmlspecialchars(strip_tags(trim($string)), ENT_QUOTES, 'UTF-8');
}

/**
 * Fungsi untuk sanitize integer
 */
function sanitizeInt($value) {
    return intval($value);
}

/**
 * Fungsi untuk sanitize email
 */
function sanitizeEmail($email) {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}

// ==================== FUNGSI UTILITAS ====================

/**
 * Fungsi untuk format tanggal Indonesia
 */
function formatDateIndo($date) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $split = explode('-', $date);
    return $split[2] . ' ' . $bulan[(int)$split[1]] . ' ' . $split[0];
}

/**
 * Fungsi untuk redirect
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Fungsi untuk get system info
 */
function getSystemInfo() {
    return [
        'app_name' => APP_NAME,
        'app_version' => APP_VERSION,
        'php_version' => phpversion(),
        'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'timezone' => APP_TIMEZONE,
        'current_time' => date('Y-m-d H:i:s')
    ];
}

?>