<?php
/**
 * Vercel Serverless Function Entry Point & Router for PHP
 */

// Set working directory to project root
chdir(dirname(__DIR__));

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$uriPath = parse_url($requestUri, PHP_URL_PATH);
$path = trim($uriPath, '/');

// Root homepage
if ($path === '' || $path === 'index.php') {
    require dirname(__DIR__) . '/index.php';
    exit;
}

$rootDir = dirname(__DIR__);
$target = $rootDir . '/' . $path;

// Serve specific PHP file directly if requested (e.g. /product.php, /actions/cart-actions.php)
if (is_file($target) && pathinfo($target, PATHINFO_EXTENSION) === 'php') {
    require $target;
    exit;
}

// Extensionless route (e.g. /product, /cart, /checkout, /order-success)
if (is_file($target . '.php')) {
    require $target . '.php';
    exit;
}

// Static asset fallback if routed here
if (is_file($target)) {
    $ext = pathinfo($target, PATHINFO_EXTENSION);
    $mimes = [
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'svg'  => 'image/svg+xml',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'json' => 'application/json'
    ];
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
    }
    readfile($target);
    exit;
}

// Fallback to homepage
require $rootDir . '/index.php';

