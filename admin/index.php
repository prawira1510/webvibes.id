<?php
/**
 * ======================================================
 * WEBVIBES.ID - Global Configuration (FINAL & AMAN)
 * ======================================================
 * File ini HANYA BOLEH dipanggil SATU KALI
 */

// =======================
// SECURITY
// =======================
if (defined('CONFIG_LOADED')) {
    return;
}
define('CONFIG_LOADED', true);

// =======================
// TIMEZONE
// =======================
date_default_timezone_set('Asia/Jakarta');

// =======================
// DATABASE CONFIG
// =======================
defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');
defined('DB_NAME') || define('DB_NAME', 'webvibes_db');

// =======================
// SITE CONFIG
// =======================
defined('SITE_NAME') || define('SITE_NAME', 'WEBVIBES.ID');
defined('SITE_SLOGAN') || define(
    'SITE_SLOGAN',
    'Menciptakan Pengalaman Digital yang Mengguncang'
);

// ⚠️ WAJIB LOWERCASE (AMAN LINUX)
defined('SITE_URL') || define(
    'SITE_URL',
    'http://localhost/webvibes/'
);

defined('ADMIN_EMAIL') || define('ADMIN_EMAIL', 'admin@webvibes.id');
defined('EMAIL_CONTACT') || define('EMAIL_CONTACT', 'halo@webvibes.id');
defined('PHONE_CONTACT') || define('PHONE_CONTACT', '+62 812 3456 7890');

// =======================
// UPLOAD CONFIG
// =======================
defined('MAX_FILE_SIZE') || define('MAX_FILE_SIZE', 5242880); // 5MB
defined('ALLOWED_TYPES') || define(
    'ALLOWED_TYPES',
    ['jpg', 'jpeg', 'png', 'gif', 'pdf']
);

defined('UPLOAD_DIR') || define(
    'UPLOAD_DIR',
    __DIR__ . '/../uploads/portfolio/'
);

// =======================
// ENVIRONMENT
// =======================
defined('ENV') || define('ENV', 'development');

if (ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// =======================
// SESSION (SATU KALI SAJA)
// =======================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =======================
// SERVICES DATA
// =======================
$services = [
    [
        'icon' => 'fas fa-desktop',
        'title' => 'Web Development',
        'description' =>
            'Membangun website cepat, aman, scalable menggunakan PHP Native.'
    ],
    [
        'icon' => 'fas fa-palette',
        'title' => 'UI/UX Design',
        'description' =>
            'Desain modern, intuitif, dan fokus pada pengalaman pengguna.'
    ],
    [
        'icon' => 'fas fa-chart-line',
        'title' => 'Digital Marketing',
        'description' =>
            'Optimasi SEO, branding, dan strategi digital berbasis data.'
    ]
];

// =======================
// HELPER
// =======================
function asset(string $path): string
{
    return SITE_URL . ltrim($path, '/');
}
