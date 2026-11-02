<?php
/**
 * Shared setup for every page: database connection, sessions, input safety.
 *
 * Database settings come from environment variables when set, otherwise
 * the XAMPP defaults below are used. Copy config.local.example.php to
 * config.local.php to override them without editing this file.
 */

if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}

$DB_HOST = getenv('DB_HOST') ?: (defined('DB_HOST') ? DB_HOST : 'localhost');
$DB_USER = getenv('DB_USER') ?: (defined('DB_USER') ? DB_USER : 'root');
$DB_PASS = getenv('DB_PASS') ?: (defined('DB_PASS') ? DB_PASS : '');
$DB_NAME = getenv('DB_NAME') ?: (defined('DB_NAME') ? DB_NAME : 'inter_city');
$APP_DEBUG = getenv('APP_DEBUG') ?: (defined('APP_DEBUG') ? APP_DEBUG : '0');

// Hide PHP warnings from visitors unless debugging.
ini_set('display_errors', $APP_DEBUG ? '1' : '0');
error_reporting($APP_DEBUG ? E_ALL : (E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED));

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$con) {
    http_response_code(500);
    exit('Database connection failed. Check the settings in config.php / config.local.php and make sure MySQL is running and the "' . htmlspecialchars($DB_NAME) . '" database is imported from inter_city.sql.');
}
mysqli_set_charset($con, 'utf8mb4');

/*
 * SQL-injection protection.
 * The pages build SQL by putting form values straight into query strings,
 * so every incoming GET/POST value is escaped here once, before any page uses it.
 */
function app_escape_input(&$value, $key, $con)
{
    if (is_string($value)) {
        $value = mysqli_real_escape_string($con, $value);
    }
}
array_walk_recursive($_GET, 'app_escape_input', $con);
array_walk_recursive($_POST, 'app_escape_input', $con);
array_walk_recursive($_REQUEST, 'app_escape_input', $con);

/**
 * Send visitors without the right login back to that area's login page.
 * $role is 'admin', 'driver' or 'passenger'.
 */
function require_role($role, $loginPage = 'index.php')
{
    if (($_SESSION['role'] ?? '') !== $role) {
        header('Location: ' . $loginPage);
        exit;
    }
}
