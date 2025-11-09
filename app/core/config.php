<?php
// Prevent direct access
if (!defined('APP_ROOT')) {
    // -- DATABASE CREDENTIALS --
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'if0_39969398_paycircle');
    define('DB_USER', 'root');
    define('DB_PASS', ''); // Default XAMPP password (empty)

    // -- APP CONFIGURATION --
    // App Root (For file includes like 'require_once')
    define('APP_ROOT', dirname(dirname(__DIR__))); 
    // URL Root (For links like <a href="...">)
    define('URL_ROOT', 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/paycircle');

    // -- TIMEZONE --
    date_default_timezone_set('Asia/Kolkata');
}