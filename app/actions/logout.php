<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Store any flash message before destroying the session
$redirect = URL_ROOT . '/login';

// Unset all session variables
$_SESSION = [];

// Delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
if (session_destroy()) {
    // Set a success message
    session_start();
    $_SESSION['success'] = 'You have been successfully logged out.';
    session_write_close();
}

// Redirect to login page
header('Location: ' . $redirect);
exit();

// Delete remember me cookie if it exists
if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}

// Redirect to login page with a success message
$_SESSION['success'] = 'You have been successfully logged out.';
header('Location: ' . URL_ROOT . '/login');
exit();
