<?php
// config.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wphi_enrollment_db');

define('SITE_NAME', 'West Prime Horizon Institute Inc.');
define('BASE_URL', 'http://localhost/Enrollment_System/');

// Color Palette
define('COLOR_PRIMARY', '#2D3436'); // Charcoal/Slate
define('COLOR_SECONDARY', '#00B894'); // Emerald Green
define('COLOR_BG', '#F9F9F9'); // Ghost White
?>
