<?php
namespace App\Core;

class Router {
    private $routes = [];
    private $params = [];
    private $routeGroups = [];
    private $currentRoute = null;
     private static $instance = null;
    private $namedRoutes = [];
    private $notFoundCallback;


    // HTTP methods
    const GET = 'GET';
    const POST = 'POST';
    const PUT = 'PUT';
    const DELETE = 'DELETE';
    const PATCH = 'PATCH';

    public function __construct() {
        self::$instance = $this;
        $this->routeGroups = [];
    }

    /**
     * Redirect one route to another
     */
    public function redirect($from, $to, $status = 302) {
        $this->get($from, function() use ($to, $status) {
            // Middleware will be executed by dispatch() before this closure runs
            header("Location: $to", true, $status);
            exit();
        });
        return $this;
    }
 /**
     * Redirect by route name
     */
    public static function name($routeName, $params = [], $status = 302) {
        if (!self::$instance) {
            throw new \Exception("Router instance not initialized.");
        }

        $url = self::$instance->routeByName($routeName, $params);

        if (!$url) {
            throw new \Exception("Named route '{$routeName}' not found.");
        }

        header("Location: {$url}", true, $status);
        exit();
    }
     /**
     * Generate URL for named route
     */
    public function routeByName($name, $params = []) {
        if (isset($this->namedRoutes[$name])) {
            $pattern = $this->namedRoutes[$name];
            return $this->replaceRouteParameters($pattern, $params);
        }
        return null;
    }
     /**
     * Execute middlewares for the current route
     */
    private function executeRouteMiddlewares() {
        if (isset($this->params['_route']['middleware'])) {
            $middlewares = $this->params['_route']['middleware'];
            foreach ($middlewares as $middleware) {
                $class = "App\\Middleware\\{$middleware}";
                if (class_exists($class)) {
                    $instance = new $class();
                    if (method_exists($instance, 'before')) {
                        $instance->before($this->params);
                    }
                }
            }
        }
    }

    /**
     * Add GET route
     */
    public function get($route, $handler) {
        return $this->addRoute(self::GET, $route, $handler);
    }

    /**
     * Add POST route
     */
    public function post($route, $handler) {
        return $this->addRoute(self::POST, $route, $handler);
    }

    /**
     * Add PUT route
     */
    public function put($route, $handler) {
        return $this->addRoute(self::PUT, $route, $handler);
    }

    /**
     * Add DELETE route
     */
    public function delete($route, $handler) {
        return $this->addRoute(self::DELETE, $route, $handler);
    }

    /**
     * Add PATCH route
     */
    public function patch($route, $handler) {
        return $this->addRoute(self::PATCH, $route, $handler);
    }

    /**
     * Add route with any method
     */
    public function any($route, $handler) {
        return $this->addRoute([self::GET, self::POST, self::PUT, self::DELETE, self::PATCH], $route, $handler);
    }

    /**
     * Add route with specific methods
     */
    public function match($methods, $route, $handler) {
        if (is_string($methods)) {
            $methods = [$methods];
        }
        return $this->addRoute($methods, $route, $handler);
    }

    /**
     * Route groups with prefix, middleware, namespace, and name prefix
     */
    public function group($attributes, $callback) {
        $group = [
            'prefix' => $attributes['prefix'] ?? '',
            'middleware' => $attributes['middleware'] ?? [],
            'namespace' => $attributes['namespace'] ?? '',
            'name_prefix' => $attributes['as'] ?? '', // name prefix
        ];

        array_push($this->routeGroups, $group);
        call_user_func($callback, $this);
        array_pop($this->routeGroups);
        
        return $this;
    }

    /**
     * Add resourceful routes (REST API)
     */
    public function resource($name, $controller, $options = []) {
        $only = $options['only'] ?? ['index', 'show', 'create', 'store', 'edit', 'update', 'destroy'];
        $except = $options['except'] ?? [];
        $names = $options['names'] ?? [];

        $routes = [
            'index' => [self::GET, "/{$name}", "{$controller}@index", $names['index'] ?? "{$name}.index"],
            'show' => [self::GET, "/{$name}/{id}", "{$controller}@show", $names['show'] ?? "{$name}.show"],
            'create' => [self::GET, "/{$name}/create", "{$controller}@create", $names['create'] ?? "{$name}.create"],
            'store' => [self::POST, "/{$name}", "{$controller}@store", $names['store'] ?? "{$name}.store"],
            'edit' => [self::GET, "/{$name}/{id}/edit", "{$controller}@edit", $names['edit'] ?? "{$name}.edit"],
            'update' => [self::PUT, "/{$name}/{id}", "{$controller}@update", $names['update'] ?? "{$name}.update"],
            'destroy' => [self::DELETE, "/{$name}/{id}", "{$controller}@destroy", $names['destroy'] ?? "{$name}.destroy"],
        ];

        foreach ($routes as $action => $route) {
            if (in_array($action, $only) && !in_array($action, $except)) {
                list($method, $path, $handler, $routeName) = $route;
                
                // Apply name prefix from group
                if (!empty($this->routeGroups)) {
                    $currentGroup = end($this->routeGroups);
                    if (!empty($currentGroup['name_prefix'])) {
                        $routeName = $currentGroup['name_prefix'] . $routeName;
                    }
                }

                $this->addRoute($method, $path, $handler)->setName($routeName);
            }
        }
        
        return $this;
    }

    /**
     * Add API resource (without create/edit views)
     */
    public function apiResource($name, $controller, $options = []) {
        $options['except'] = ['create', 'edit'];
        return $this->resource($name, $controller, $options);
    }

    /**
     * Nested group with prefix
     */
    public function prefix($prefix, $callback) {
        return $this->group(['prefix' => $prefix], $callback);
    }

    /**
     * Nested group with middleware (renamed to avoid conflict)
     */
    public function groupMiddleware($middleware, $callback) {
        return $this->group(['middleware' => $middleware], $callback);
    }

    /**
     * Nested group with namespace
     */
    public function groupNamespace($namespace, $callback) {
        return $this->group(['namespace' => $namespace], $callback);
    }

    /**
     * Nested group with name prefix (renamed to avoid conflict)
     */
    public function groupName($name, $callback) {
        return $this->group(['as' => $name], $callback);
    }

    /**
     * Add single route
     */
    private function addRoute($methods, $route, $handler) {
        $methods = (array)$methods;
        
        // Apply group settings
        $route = $this->applyGroupPrefix($route);
        $handler = $this->applyGroupNamespace($handler);

        foreach ($methods as $method) {
            $compiledRoute = $this->compileRoute($route);
            $this->routes[$method][$compiledRoute] = [
                'handler' => $handler,
                'pattern' => $route,
                'middleware' => $this->getGroupMiddleware(),
                'name' => null
            ];
        }

        $this->currentRoute = ['method' => $methods[0], 'route' => $route];
        return $this;
    }

    /**
     * Add name to the current route (renamed to avoid conflict)
     */
    public function setName($name) {
        if ($this->currentRoute) {
            $method = $this->currentRoute['method'];
            $route = $this->currentRoute['route'];
            $compiledRoute = $this->compileRoute($route);
            
            if (isset($this->routes[$method][$compiledRoute])) {
                // Apply name prefix from group
                if (!empty($this->routeGroups)) {
                    $currentGroup = end($this->routeGroups);
                    if (!empty($currentGroup['name_prefix'])) {
                        $name = $currentGroup['name_prefix'] . $name;
                    }
                }

                $this->routes[$method][$compiledRoute]['name'] = $name;
                $this->namedRoutes[$name] = $this->routes[$method][$compiledRoute]['pattern'];
            }
        }
        
        $this->currentRoute = null;
        return $this;
    }

    /**
     * Add middleware to the current route (renamed to avoid conflict)
     */
    public function addMiddleware($middleware) {
        if ($this->currentRoute) {
            $method = $this->currentRoute['method'];
            $route = $this->currentRoute['route'];
            $compiledRoute = $this->compileRoute($route);
            
            if (isset($this->routes[$method][$compiledRoute])) {
                $current = $this->routes[$method][$compiledRoute]['middleware'] ?? [];
                $this->routes[$method][$compiledRoute]['middleware'] = array_merge((array)$current, (array)$middleware);
            }
        }
        
        return $this;
    }

    /**
     * Dispatch the request
     */
    public function dispatch($url) {
        $url = $this->removeQueryStringVariables($url);
        $method = $this->getRequestMethod();
        // echo "<pre>DISPATCH URL: {$url} METHOD: {$method}</pre>";

        if ($this->matchRoute($url, $method)) {
            // Execute middlewares before calling handler
            $this->executeMiddlewares('before');
            $this->callHandler();
            $this->executeMiddlewares('after');
        } else {
            $this->handleNotFound();
        }
    }

    /**
     * Match URL and method to routes
     */
    private function matchRoute($url, $method) {
       $url = parse_url($url, PHP_URL_PATH); // Strip query params like ?id=1

// Ensure it always starts with a leading slash
if ($url === '' || $url === null) {
    $url = '/';
} elseif ($url[0] !== '/') {
    $url = '/' . $url;
}

        if (!isset($this->routes[$method])) {
            return false;
        }

        foreach ($this->routes[$method] as $pattern => $routeData) {
            if (preg_match($pattern, $url, $matches)) {
                // Extract named parameters
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->params = $params;
                $this->params['_route'] = $routeData;
                return true;
            }
        }

        return false;
    }

    /**
     * Call the route handler
     */
   private function callHandler() {
    $handler = $this->params['_route']['handler'];
    
    // Remove internal parameters before passing to controller
    $routeParams = $this->params;
    unset($routeParams['_route']);

    if (is_string($handler) && strpos($handler, '@') !== false) {
        // Handle "Controller@method" format
        list($controller, $action) = explode('@', $handler);
        $controller = $this->convertToStudlyCaps($controller);
        $controller = "App\\Controllers\\{$controller}";
        $action = $this->convertToCamelCase($action);

        if (!class_exists($controller)) {
            throw new \Exception("Controller class {$controller} not found");
        }

        $instance = new $controller();
        if (!method_exists($instance, $action)) {
            throw new \Exception("Method {$action} not found in controller {$controller}");
        }

        return $this->invokeWithParams($instance, $action, $routeParams);
    }

    // ✅ Handle array-style controllers [ControllerClass::class, 'method']
    elseif (is_array($handler) && count($handler) === 2) {
        [$controller, $method] = $handler;

        if (!class_exists($controller)) {
            throw new \Exception("Controller {$controller} not found");
        }

        $instance = new $controller();

        if (!method_exists($instance, $method)) {
            throw new \Exception("Method {$method} not found in controller {$controller}");
        }

        return $this->invokeWithParams($instance, $method, $routeParams);
    }

    // ✅ Handle closures
    elseif (is_callable($handler)) {
        return call_user_func_array($handler, $routeParams);
    }

    throw new \Exception("Invalid route handler");
}

/**
 * Helper to call methods with only the parameters that exist.
 */
private function invokeWithParams($instance, $method, array $params) {
    $reflection = new \ReflectionMethod($instance, $method);
    $args = [];

    foreach ($reflection->getParameters() as $param) {
        $name = $param->getName();
        $args[] = $params[$name] ?? null;
    }

    return call_user_func_array([$instance, $method], $args);
}



    /**
     * Execute middlewares
     */
      private function executeMiddlewares($type) {
        $middlewares = $this->params['_route']['middleware'] ?? [];
        foreach ($middlewares as $middleware) {
            $class = "App\\Middleware\\{$middleware}";
            if (class_exists($class)) {
                $instance = new $class();
                if (method_exists($instance, $type)) {
                    $instance->$type($this->params);
                }
            }
        }
    }

    /**
     * Compile route to regex pattern
     */
    private function compileRoute($route) {
        $pattern = preg_replace('/\//', '\\/', $route);
        $pattern = preg_replace('/\{([a-z]+)\}/', '(?P<\1>[a-z0-9-]+)', $pattern);
        $pattern = preg_replace('/\{([a-z]+):([^\}]+)\}/', '(?P<\1>\2)', $pattern);
        return '/^' . $pattern . '$/i';
    }

    /**
     * Apply group prefix to route
     */
    private function applyGroupPrefix($route) {
        if (!empty($this->routeGroups)) {
            $group = end($this->routeGroups);
            if (!empty($group['prefix'])) {
                $route = trim($group['prefix'], '/') . '/' . trim($route, '/');
            }
        }
        return '/' . trim($route, '/');
    }

    /**
     * Apply group namespace to handler
     */
    private function applyGroupNamespace($handler) {
        if (is_string($handler) && !empty($this->routeGroups)) {
            $group = end($this->routeGroups);
            if (!empty($group['namespace']) && strpos($handler, '@') !== false) {
                list($controller, $action) = explode('@', $handler);
                $handler = trim($group['namespace'], '\\') . '\\' . $controller . '@' . $action;
            }
        }
        return $handler;
    }

    /**
     * Get middleware from current group
     */
    private function getGroupMiddleware() {
        if (!empty($this->routeGroups)) {
            $group = end($this->routeGroups);
            return $group['middleware'] ?? [];
        }
        return [];
    }

    /**
     * Get current request method
     */
    private function getRequestMethod() {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Support for method spoofing
        if ($method === 'POST' && isset($_POST['_method'])) {
            $spoofed = strtoupper($_POST['_method']);
            if (in_array($spoofed, [self::PUT, self::PATCH, self::DELETE])) {
                return $spoofed;
            }
        }

        return $method;
    }

    /**
     * Remove query string variables from URL
     */
    private function removeQueryStringVariables($url) {
        if ($url != '') {
            $parts = explode('?', $url, 2);
            $url = trim($parts[0], '/');
            if (empty($url)) $url = '/';
        }
        return $url;
    }

    /**
     * Handle 404 Not Found
     */
    private function handleNotFound() {
        http_response_code(404);
        
        if (class_exists("App\\Controllers\\ErrorController")) {
            $controller = new \App\Controllers\ErrorController();
            if (method_exists($controller, 'notFound')) {
                $controller->notFound();
                return;
            }
        }
        
        echo "404 - Page Not Found";
    }

    /**
     * Convert to StudlyCaps
     */
    private function convertToStudlyCaps($string) {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $string)));
    }

    /**
     * Convert to camelCase
     */
    private function convertToCamelCase($string) {
        return lcfirst($this->convertToStudlyCaps($string));
    }

    /**
     * Generate URL for named route
     */
    public function route($name, $params = []) {
        if (isset($this->namedRoutes[$name])) {
            $pattern = $this->namedRoutes[$name];
            return $this->replaceRouteParameters($pattern, $params);
        }
        return null;
    }

    /**
     * Replace parameters in route pattern
     */
    private function replaceRouteParameters($pattern, $params) {
        $url = preg_replace_callback('/\{([a-z]+)\}/', function($matches) use ($params) {
            return $params[$matches[1]] ?? $matches[0];
        }, $pattern);

        return $url;
    }

    /**
     * Get all registered routes (for debugging)
     */
    public function getRoutes() {
        return $this->routes;
    }

    /**
     * Get named routes
     */
    public function getNamedRoutes() {
        return $this->namedRoutes;
    }

       /**
     * Set 404 handling function
     */
    public function set404($callback) {
        $this->notFoundCallback = $callback;
    }
}