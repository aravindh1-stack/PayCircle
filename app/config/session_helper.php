<?php
// Ensure session is started with secure settings
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on');
    ini_set('session.cookie_samesite', 'Lax');
    
    // Start the session
    session_start();
    
    // Regenerate session ID periodically to prevent session fixation
    if (!isset($_SESSION['last_regeneration'])) {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    } elseif (time() - $_SESSION['last_regeneration'] > 1800) { // 30 minutes
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

// Get current week and year
$currentWeek = (int)date('W');
$currentYear = (int)date('Y');

// Initialize selected week and year if not set
if (!isset($_SESSION['selected_week']) || !is_numeric($_SESSION['selected_week'])) {
    $_SESSION['selected_week'] = $currentWeek;
}

if (!isset($_SESSION['selected_year']) || !is_numeric($_SESSION['selected_year'])) {
    $_SESSION['selected_year'] = $currentYear;
}

// Handle week/year selection from GET parameters
if (isset($_GET['week']) && is_numeric($_GET['week'])) {
    $week = (int)$_GET['week'];
    if ($week >= 1 && $week <= 53) {  // 53 weeks in some years
        $_SESSION['selected_week'] = $week;
    }
}

if (isset($_GET['year']) && is_numeric($_GET['year'])) {
    $year = (int)$_GET['year'];
    if ($year >= $currentYear - 1 && $year <= $currentYear + 1) {
        $_SESSION['selected_year'] = $year;
    }
}

// Ensure week and year are within valid ranges
$_SESSION['selected_week'] = max(1, min(53, (int)$_SESSION['selected_week']));
$_SESSION['selected_year'] = max($currentYear - 1, min($currentYear + 1, (int)$_SESSION['selected_year']));

// Helper function to get current week
function getCurrentWeek() {
    return (int)($_SESSION['selected_week'] ?? date('W'));
}

// Helper function to get current year
function getCurrentYear() {
    return (int)($_SESSION['selected_year'] ?? date('Y'));
}
