<?php

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration
require_once __DIR__ . '/../config/config.php';

// Autoload classes
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/core/',
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/middleware/',
        __DIR__ . '/../app/helpers/',
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Set response headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Initialize router
$router = new Router();

// Add global JSON middleware
$router->addGlobalMiddleware('JsonMiddleware');

// ============================================
// PUBLIC ROUTES (No Authentication Required)
// ============================================

// Health check
$router->get('/api', function() {
    Response::success('REST API is running', [
        'version' => '1.0.0',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
});

// Authentication routes
$router->post('/api/register', ['AuthController', 'register']);
$router->post('/api/login', ['AuthController', 'login']);

// ============================================
// PROTECTED ROUTES (Authentication Required)
// ============================================

// User profile
$router->get('/api/me', ['AuthController', 'me'], ['AuthMiddleware']);

// Patient routes
$router->get('/api/patients', ['PatientController', 'index'], ['AuthMiddleware']);
$router->get('/api/patients/{id}', ['PatientController', 'show'], ['AuthMiddleware']);
$router->post('/api/patients', ['PatientController', 'store'], ['AuthMiddleware']);
$router->put('/api/patients/{id}', ['PatientController', 'update'], ['AuthMiddleware']);
$router->delete('/api/patients/{id}', ['PatientController', 'destroy'], ['AuthMiddleware']);

// Dispatch router
$router->dispatch();
