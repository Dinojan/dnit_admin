<?php
use App\Controllers\HomeController;
use App\Controllers\Auth\LoginController; 
use App\Helper\Auth;

// Redirect example - redirects / to /admin/dashboard with middleware
$router->redirect('/', Auth::redirect())->addMiddleware('auth')->addMiddleware('backend_permission');
$router->get('/login', function() {
    echo "This is the login page.";
});

$router->group([
    'prefix' => 'admin', 
    'namespace' => 'Auth',
    'as' => 'admin.'
], function($router) {
    $router->get('login', [LoginController::class, 'showLoginForm'])->setName('login');
    $router->post('login', [LoginController::class, 'login'])->setName('login.post');
    $router->get('logout', [LoginController::class, 'logout'])->setName('logout');
});

// Authenticated admin routes with middleware
$router->group([
    'prefix' => 'admin',
    'middleware' => ['auth', 'backend_permission'],
    'as' => 'admin.'
], function($router) {
    $router->get('dashboard', [HomeController::class, 'index'])->setName('dashboard.index');
});

// Basic routes for testing
$router->get('/test', function() {
    echo "<h1>Test Page</h1>";
    echo "<p>Router is working correctly!</p>";
    echo "<p><a href='/'>Go Home</a> | <a href='/admin/login'>Login</a></p>";
})->setName('test');

$router->get('/hello/{name}', function($name) {
    echo "<h1>Hello, $name!</h1>";
    echo "<p>Welcome to our application.</p>";
    echo "<p><a href='/'>Go Home</a> | <a href='/admin/login'>Login</a></p>";
})->setName('hello');

// Home routes
$router->get('/home', [HomeController::class, 'index'])->setName('home');
$router->get('/about', [HomeController::class, 'about'])->setName('about');

// Login redirect route for non-authenticated users
$router->get('/login', function() {
    header('Location: /admin/login');
    exit();
});