<?php
// Basic routes
$router->get('/', 'HomeController@index');
$router->get('/about', 'HomeController@about');
$router->get('/contact', 'HomeController@contact');
$router->post('/contact', 'HomeController@handleContact');

// Resourceful routes
$router->resource('users', 'UserController');
$router->apiResource('posts', 'PostController');

// Route groups with middleware and prefix
$router->group(['prefix' => 'admin', 'middleware' => ['AuthMiddleware']], function($router) {
    $router->get('/dashboard', 'Admin\DashboardController@index');
    $router->get('/users', 'Admin\UserController@index');
    $router->resource('posts', 'Admin\PostController');
});

// API routes group
$router->group(['prefix' => 'api/v1', 'namespace' => 'Api'], function($router) {
    $router->get('/users', 'UserController@index');
    $router->post('/users', 'UserController@store');
    $router->get('/users/{id}', 'UserController@show');
    $router->put('/users/{id}', 'UserController@update');
    $router->delete('/users/{id}', 'UserController@destroy');
});

// Auth routes
$router->group(['middleware' => ['GuestMiddleware']], function($router) {
    $router->get('/login', 'AuthController@showLogin');
    $router->post('/login', 'AuthController@login');
    $router->get('/register', 'AuthController@showRegister');
    $router->post('/register', 'AuthController@register');
});

$router->group(['middleware' => ['AuthMiddleware']], function($router) {
    $router->post('/logout', 'AuthController@logout');
    $router->get('/profile', 'UserController@profile');
});

// Custom match routes
$router->match(['GET', 'POST'], '/settings', 'UserController@settings');

// Named routes
$router->get('/users/{id}/profile', 'UserController@profile')->name('user.profile');

// Route with regex constraints
$router->get('/posts/{slug:[a-z0-9-]+}', 'PostController@show');
$router->get('/categories/{id:\d+}', 'CategoryController@show');