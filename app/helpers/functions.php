<?php

/**
 * Helper function to redirect to a URL
 *
 * @param string $url The URL to redirect to
 * @return void
 */
function redirect($url) {
    header('Location: ' . $url);
    exit();
}

/**
 * Check if user is logged in
 *
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Require user to be logged in
 * Redirects to login page if not logged in
 *
 * @return void
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect(URL_ROOT . '/?page=login');
    }
}

/**
 * Set a flash message
 *
 * @param string $type The type of message (e.g., 'success', 'error')
 * @param string $message The message to display
 * @return void
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get and clear the flash message
 *
 * @return array|null The flash message or null if none exists
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display a flash message if one exists
 *
 * @return void
 */
function showFlash() {
    $flash = getFlash();
    if ($flash) {
        echo '<div class="flash-message ' . htmlspecialchars($flash['type']) . '">' . 
             htmlspecialchars($flash['message']) . 
             '</div>';
    }
}

/**
 * Get the current URL
 *
 * @return string The current URL
 */
function currentUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Sanitize output
 *
 * @param string $data The data to sanitize
 * @return string The sanitized data
 */
function e($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
