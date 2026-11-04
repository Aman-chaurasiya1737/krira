<?php
/**
 * Krira - General Application Configuration
 */

// Include guard to prevent duplicate loading across nested includes
if (defined('KRIRA_APP_CONFIG_LOADED')) {
    return;
}
define('KRIRA_APP_CONFIG_LOADED', true);

// Enable output buffering to prevent header conflicts and session warnings
if (!ob_get_level()) {
    ob_start();
}

// Session Start (only if not already active and headers not sent)
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    @session_start();
}

// Production Error Handling (silent display, log to server error log)
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);

// Application Branding & Identifiers
if (!defined('APP_NAME')) define('APP_NAME', 'Krira');
if (!defined('APP_FULL_NAME')) define('APP_FULL_NAME', 'Krira Ethnic Couture');
if (!defined('APP_TAGLINE')) define('APP_TAGLINE', 'Royal Indian Ethnic Wear & Contemporary Couture');

// Dynamic Application URL
if (!defined('APP_URL')) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $protocol = $isHttps ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
    define('APP_URL', getenv('APP_URL') ?: ($protocol . $host));
}

// Currency Settings
if (!defined('CURRENCY_SYMBOL')) define('CURRENCY_SYMBOL', '₹');
if (!defined('CURRENCY_CODE')) define('CURRENCY_CODE', 'INR');

// Store Contact Details
if (!defined('STORE_PHONE')) define('STORE_PHONE', '+91 98765 43210');
if (!defined('STORE_EMAIL')) define('STORE_EMAIL', 'support@krira.com');
if (!defined('STORE_ADDRESS')) define('STORE_ADDRESS', '42, Heritage Silk Street, Chandni Chowk, New Delhi, India 110006');

// Admin Notification Email for New Orders
if (!defined('ADMIN_ORDER_EMAIL')) define('ADMIN_ORDER_EMAIL', 'singhchandini843@gmail.com');

// Ensure base data directory exists for fallback storage
$dataDir = __DIR__ . '/../data';
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0777, true);
}
