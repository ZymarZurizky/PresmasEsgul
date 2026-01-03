<?php
/**
 * Database Configuration
 * PresmasEsgul - Universitas Esa Unggul
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'presmas_esgul');
define('DB_CHARSET', 'utf8mb4');

// Application settings
define('APP_NAME', 'PresmasEsgul');
define('APP_URL', 'http://localhost/Magang');
define('API_URL', APP_URL . '/api');

// Security settings
define('JWT_SECRET', 'your-secret-key-change-this-in-production-2026');
define('SESSION_LIFETIME', 86400); // 24 hours in seconds
define('PASSWORD_MIN_LENGTH', 6);

// Upload settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/jpg', 'image/gif']);
define('ALLOWED_DOC_TYPES', ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS settings
define('CORS_ORIGIN', '*');
define('CORS_METHODS', 'GET, POST, PUT, DELETE, OPTIONS');
define('CORS_HEADERS', 'Content-Type, Authorization, X-Requested-With');

?>
