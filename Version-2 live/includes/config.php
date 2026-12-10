<?php
declare(strict_types=1);

/**
 * Digital Ox Solution LLC — Global Configuration
 */

// --- SESSION CONFIGURATION (Fixes Hostinger Session Drop) ---
// Ensure the session folder exists in your root directory and is writable
$session_path = __DIR__ . '/../sessions'; 
if (!is_dir($session_path)) {
    @mkdir($session_path, 0755, true);
}
if (is_dir($session_path) && is_writable($session_path)) {
    session_save_path($session_path);
}

// Start the session globally so CSRF tokens persist across pages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// -----------------------------------------------------------

define('SITE_NAME', 'Digital Ox Solution LLC');
define('SITE_TAGLINE', 'Accurate Billing. Better Results.');
define('SITE_URL', 'https://digitaloxsolution.com');

// Database (Optional for future use)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'digitalox_rcm');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') ?: '');