<?php
/**
 * Krira - General Application Configuration
 */

// Application Info
define('APP_NAME', 'Krira');
define('APP_FULL_NAME', 'Krira Ethnic Couture');
define('APP_TAGLINE', 'Royal Indian Ethnic Wear & Contemporary Couture');
define('APP_URL', 'http://localhost:8000');
define('CURRENCY_SYMBOL', '₹');
define('CURRENCY_CODE', 'INR');

// Store Contact Details
define('STORE_PHONE', '+91 98765 43210');
define('STORE_EMAIL', 'support@krira.com');
define('STORE_ADDRESS', '42, Heritage Silk Street, Chandni Chowk, New Delhi, India 110006');

// Admin Notification Email for New Orders
define('ADMIN_ORDER_EMAIL', 'singhchandini843@gmail.com');

// Session Start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting for development
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Ensure base directories exist
$dataDir = __DIR__ . '/../data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0777, true);
}
