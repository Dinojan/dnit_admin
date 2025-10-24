<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../vendor/autoload.php';

use App\Core\Router;

// Start session
session_start();

// Get the request URI
$requestUri = $_SERVER['REQUEST_URI'];

// Remove base path if project is in subdirectory
$basePath = '';//'/dni_dbr';
if (strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

// Normalize the URI (remove query string and ensure proper formatting)
$parsedUrl = parse_url($requestUri);
$path = $parsedUrl['path'] ?? '/';

// Ensure path starts with /
if ($path === '') {
    $path = '/';
}


// Create Router instance
$router = new Router();

// Load route definitions
try {
    require_once '../routes/web.php';
} catch (Exception $e) {
    http_response_code(500);
    echo "Error loading application routes: " . $e->getMessage();
    exit;
}
$routes = $router->getRoutes();

// Run the router
try {
    $router->dispatch($path);
} catch (Exception $e) {
    http_response_code(500);
    echo "Application error occurred";
    if (ini_get('display_errors')) {
        echo "<br>Error: " . $e->getMessage();
        echo "<br>File: " . $e->getFile();
        echo "<br>Line: " . $e->getLine();
    }
}