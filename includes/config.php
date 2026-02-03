<?php
/**
 * Configuration File
 * E-Billing System
 */

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Application Settings
define('APP_NAME', 'E-Billing');
define('APP_TITLE1', 'E-');
define('APP_TITLE2', 'Billing');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/e-billing');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'e_billing');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Timezone
date_default_timezone_set('Asia/Bangkok');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper Functions
function redirect($path)
{
    header("Location: " . APP_URL . "/" . $path);
    exit();
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function sanitize($input)
{
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function formatCurrency($amount)
{
    return '฿' . number_format($amount, 2);
}

function formatDate($date, $format = 'd/m/Y')
{
    return date($format, strtotime($date));
}
