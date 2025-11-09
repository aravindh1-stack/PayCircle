<?php

namespace App\Controllers;

class DashboardController {
    private $pdo;

    public function __construct() {
        // Get database connection
        global $pdo;
        $this->pdo = $pdo;
    }

    public function index() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URL_ROOT . '/?page=login');
            exit();
        }
        
        // Get dashboard data
        $data = [
            'pdo' => $this->pdo,
            'user_id' => $_SESSION['user_id']
        ];
        
        // Extract variables for the view
        extract($data);
        
        // Load dashboard view
        require_once APP_ROOT . '/app/views/dashboard.php';
    }
}
