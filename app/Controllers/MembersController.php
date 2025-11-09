<?php

namespace App\Controllers;

use PDO;
use PDOException;

class MembersController {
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
        
        try {
            // Debug: Check if PDO is connected
            if (!$this->pdo) {
                throw new \Exception('Database connection failed');
            }
            
            // Debug: List all tables to check if members table exists
            $tables = $this->pdo->query("SHOW TABLES")->fetchAll(\PDO::FETCH_COLUMN);
            error_log('Available tables: ' . print_r($tables, true));
            
            // Check if members table exists
            $tableExists = in_array('members', $tables);
            error_log('Members table exists: ' . ($tableExists ? 'Yes' : 'No'));
            
            if (!$tableExists) {
                // Create members table if it doesn't exist
                $this->pdo->exec("
                    CREATE TABLE IF NOT EXISTS `members` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `name` varchar(100) NOT NULL,
                        `email` varchar(100) DEFAULT NULL,
                        `phone` varchar(20) DEFAULT NULL,
                        `address` text DEFAULT NULL,
                        `status` enum('active','inactive') NOT NULL DEFAULT 'active',
                        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                        `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                        PRIMARY KEY (`id`),
                        UNIQUE KEY `email` (`email`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                
                    INSERT INTO `members` (`name`, `email`, `phone`, `address`) VALUES
                    ('John Doe', 'john@example.com', '1234567890', '123 Main St'),
                    ('Jane Smith', 'jane@example.com', '0987654321', '456 Oak Ave');
                ");
                
                $_SESSION['success'] = 'Members table created successfully with sample data!';
            }
            
            // Fetch members from the database
            $stmt = $this->pdo->query("SELECT * FROM members ORDER BY name ASC");
            $members = $stmt->fetchAll();
            
            // Debug: Log the retrieved members
            error_log('Retrieved members: ' . print_r($members, true));
            
            // Load members view
            require_once APP_ROOT . '/app/views/members/index.php';
            
        } catch (\Exception $e) {
            // Log the full error for debugging
            error_log('Error in MembersController: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            
            // Set error message
            $_SESSION['error'] = 'Error: ' . $e->getMessage();
            
            // For debugging, you might want to see the error directly
            die('Error: ' . $e->getMessage() . '<br>Check the error log for more details.');
        }
    }
}
