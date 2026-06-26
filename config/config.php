<?php
// Site Configuration
define('SITE_NAME', 'mesobshashe');
define('SITE_URL', 'http://localhost/IT%20Asset%20Inventory%20System');
define('BASE_PATH', 'C:\xampp\htdocs\IT Asset Inventory System');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'company_management');

// Session Configuration
define('SESSION_NAME', 'company_management');
define('SESSION_LIFETIME', 3600);

// Pagination
define('RECORDS_PER_PAGE', 10);

// Timezone
date_default_timezone_set('UTC');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
