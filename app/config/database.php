<?php
// Database configuration
$host = 'localhost';
$dbname = 'if0_39969398_paycircle';
$username = 'root';  // Default XAMPP username
$password = '';      // Default XAMPP password (empty)

// Create a PDO instance
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // Log the error and show a user-friendly message
    error_log('Database connection failed: ' . $e->getMessage());
    die('Could not connect to the database. Please try again later.');
}

// Make $pdo available globally
return $pdo;
