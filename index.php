<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to the login page
header('Location: /paycircle/public/index.php?page=login');
exit();