<?php
/**
 * ======================================================
 * WEBVIBES.ID - Database & Upload Configuration
 * ======================================================
 */

// =======================
// DATABASE
// =======================
defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');
defined('DB_NAME') || define('DB_NAME', 'webvibes_db');

// =======================
// SITE INFO (JANGAN DUPLIKAT)
// =======================
defined('SITE_NAME') || define('SITE_NAME', 'WEBVIBES.ID');
defined('SITE_URL') || define('SITE_URL', 'http://localhost/webvibes/');
defined('ADMIN_EMAIL') || define('ADMIN_EMAIL', 'admin@webvibes.id');

// =======================
// UPLOAD CONFIG
// =======================
defined('MAX_FILE_SIZE') || define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
defined('ALLOWED_TYPES') || define('ALLOWED_TYPES', [
    'jpg', 'jpeg', 'png', 'gif', 'pdf'
]);

defined('UPLOAD_DIR') || define(
    'UPLOAD_DIR',
    __DIR__ . '/../uploads/portfolio/'
);

// =======================
// SESSION
// =======================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =======================
// TIMEZONE
// =======================
date_default_timezone_set('Asia/Jakarta');
