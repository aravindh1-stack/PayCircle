<?php

namespace App\Controllers;

class AuthController {
    public function login() {
        // Check if already logged in
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . URL_ROOT . '/dashboard');
            exit();
        }
        
        // Load login view
        require APP_ROOT . '/app/views/auth/login.php';
    }
    
    public function authenticate() {
        try {
            // Check if form is submitted
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new \Exception('Invalid request method');
            }

            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Input validation
            if (empty($username) || empty($password)) {
                throw new \Exception('Please enter both username and password');
            }
            
            // Simple authentication (replace with database check in production)
            if ($username === 'admin' && $password === 'admin') {
                // Set session variables
                $_SESSION['user_id'] = 1;
                $_SESSION['username'] = $username;
                
                // Set success message
                $_SESSION['success'] = 'Login successful!';
                
                // Redirect to intended URL or dashboard
                $redirect = $_SESSION['redirect_after_login'] ?? URL_ROOT . '/index.php?page=dashboard';
                unset($_SESSION['redirect_after_login']);
                
                header('Location: ' . $redirect);
                exit();
            } else {
                throw new \Exception('Invalid username or password');
            }
            
        } catch (\Exception $e) {
            // Log the error (in a real app, you'd log to a file or monitoring service)
            error_log('Authentication error: ' . $e->getMessage());
            
            // Set error message
            $_SESSION['error'] = $e->getMessage();
            
            // Redirect back to login
            header('Location: ' . URL_ROOT . '/index.php?page=login');
            exit();
        }
    }
    
    public function logout() {
        // Clear all session variables
        $_SESSION = array();
        
        // Delete the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destroy the session
        session_destroy();
        
        // Redirect to login page
        header('Location: ' . URL_ROOT . '/login');
        exit();
    }
}
