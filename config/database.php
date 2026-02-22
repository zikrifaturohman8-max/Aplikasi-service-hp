<?php
/**
 * Database Connection & Helper Functions
 * ServiceFlow v2.0 - FIXED URL NUNPUK
 */

date_default_timezone_set('Asia/Jakarta');

// ============================================
// LOAD ENVIRONMENT VARIABLES
// ============================================
function loadEnv($path) {
    if (!file_exists($path)) {
        die('<div style="padding: 50px; background: #ffebee; color: #c62828; font-family: Arial, sans-serif; text-align: center;">
            <h2>❌ Error: File .env tidak ditemukan!</h2>
            <p>Path: ' . htmlspecialchars($path) . '</p>
        </div>');
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            putenv(sprintf('%s=%s', trim($name), trim($value)));
        }
    }
}

loadEnv(__DIR__ . '/../.env');

// ============================================
// DEFINE BASE_PATH (PATH DARI ROOT DOMAIN)
// ============================================
define('BASE_PATH', getenv('APP_BASE_PATH') ?: '/');

// ============================================
// DATABASE CONNECTION
// ============================================
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'serviceflow_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die('<div style="padding: 50px; background: #ffebee; color: #c62828; font-family: Arial, sans-serif; text-align: center;">
        <h2>❌ Error: Koneksi database gagal!</h2>
        <p>' . htmlspecialchars(mysqli_connect_error()) . '</p>
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');

// ============================================
// HELPER FUNCTIONS (DENGAN BASE_PATH)
// ============================================
function isLoggedIn() {
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

function isProvider() {
    return isLoggedIn() && $_SESSION['role'] === 'provider';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_PATH . 'login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . BASE_PATH . 'provider/dashboard.php');
        exit;
    }
}

function requireProvider() {
    requireLogin();
    if (!isProvider()) {
        header('Location: ' . BASE_PATH . 'admin/dashboard.php');
        exit;
    }
}

function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function formatDate($date) {
    return $date ? date('d/m/Y', strtotime($date)) : '-';
}

function getAvatarInitial($name) {
    return strtoupper(substr($name ?? 'A', 0, 1));
}

// Error reporting
if (in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', 'localhost'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
?>