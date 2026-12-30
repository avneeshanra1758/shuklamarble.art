<?php
/**
 * Shukla Marble Art - App Configuration
 */

define('APP_NAME', 'Shukla Marble Art');
define('APP_ENV', 'local');

// Base URL (no trailing slash). Adjust if your MAMP port differs.
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', $protocol . '://' . $host . '/shukla');
define('ADMIN_URL', BASE_URL . '/admin');

define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');

// Database (MAMP defaults)
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'shukla_marble');
define('DB_USER', 'YOUR_DATABASE_USERNAME');
define('DB_PASS', 'YOUR_DATABASE_PASSWORD');
define('DB_CHARSET', 'utf8mb4');

// Session
define('SESSION_NAME', 'shukla_admin_sess');

date_default_timezone_set('Asia/Kolkata');
