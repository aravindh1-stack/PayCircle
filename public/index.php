<?php
// Enable error reporting for development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Define the base path
$basePath = dirname(__DIR__);

// Load core application files
require_once $basePath . '/app/core/init.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load configuration
require_once $basePath . '/app/core/config.php';

// Load functions and helpers
require_once $basePath . '/app/helpers/functions.php';

// Include Controllers
require_once $basePath . '/app/Controllers/AuthController.php';
require_once $basePath . '/app/Controllers/DashboardController.php';
require_once $basePath . '/app/Controllers/MembersController.php';

// Create Controller instances
$authController = new App\Controllers\AuthController();
$dashboardController = new App\Controllers\DashboardController();
$membersController = new App\Controllers\MembersController();

// Define public routes that don't require authentication
$publicRoutes = [
    'GET' => ['login', 'forgot-password'],
    'POST' => ['authenticate', 'reset-password']
];

// Get current request method and page
$method = $_SERVER['REQUEST_METHOD'];
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? '';

// Check if route is public
$isPublicRoute = in_array($page, $publicRoutes[$method] ?? []);

// Apply authentication middleware for protected routes
if (!$isPublicRoute) {
    // Include the AuthMiddleware class
    require_once APP_ROOT . '/app/middleware/AuthMiddleware.php';
    
    // Create and execute the middleware
    $authMiddleware = new App\Middleware\AuthMiddleware();
    $authMiddleware->handle();
}

// Route definitions
$routes = [
    // Public routes
    'GET' => [
        'login' => function() use ($authController) {
            $authController->login();
        },
        'logout' => function() use ($authController) {
            $authController->logout();
        },
        'dashboard' => function() use ($dashboardController) {
            $dashboardController->index();
        },
        'members' => function() use ($membersController) {
            $membersController->index();
        },
        // Add other GET routes here
    ],
    'POST' => [
        'authenticate' => function() use ($authController) {
            $authController->authenticate();
        },
        // Add other POST routes here
    ]
];

// Handle the request
$handler = $routes[$method][$page] ?? null;

if ($handler && is_callable($handler)) {
    $handler();
} else {
    // Default route handling
    $viewFile = APP_ROOT . "/views/{$page}.php";
    
    if (file_exists($viewFile)) {
        require $viewFile;
    } else {
        http_response_code(404);
        require APP_ROOT . '/app/views/errors/404.php';
    }
}