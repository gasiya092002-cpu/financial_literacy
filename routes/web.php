<?php
// Simple routing system for the application

class Router {
    private $routes = [];
    
    public function add($route, $controller, $action, $method = 'GET') {
        $this->routes[] = [
            'route' => $route,
            'controller' => $controller,
            'action' => $action,
            'method' => $method
        ];
    }
    
    public function dispatch($url, $method) {
        $url = parse_url($url, PHP_URL_PATH);
        $url = trim($url, '/');
        
        foreach($this->routes as $route) {
            $pattern = $this->convertRouteToRegex($route['route']);
            
            if(preg_match($pattern, $url, $matches) && $route['method'] === $method) {
                array_shift($matches);
                
                $controllerFile = "../app/controllers/{$route['controller']}.php";
                if(file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controllerClass = $route['controller'];
                    $controller = new $controllerClass();
                    
                    if(method_exists($controller, $route['action'])) {
                        call_user_func_array([$controller, $route['action']], $matches);
                        return;
                    }
                }
            }
        }
        
        // 404 Not Found
        header("HTTP/1.0 404 Not Found");
        require_once '../public/404.php';
    }
    
    private function convertRouteToRegex($route) {
        $route = preg_replace('/\//', '\/', $route);
        $route = preg_replace('/\{([a-z]+)\}/', '([^\/]+)', $route);
        return '/^' . $route . '$/';
    }
}

// Define routes
$router = new Router();

// Public routes
$router->add('/', 'PageController', 'home', 'GET');
$router->add('/learn', 'PageController', 'learn', 'GET');
$router->add('/tools', 'PageController', 'tools', 'GET');
$router->add('/blog', 'PageController', 'blog', 'GET');
$router->add('/courses', 'PageController', 'courses', 'GET');
$router->add('/progress', 'PageController', 'progress', 'GET');
$router->add('/about', 'PageController', 'about', 'GET');
$router->add('/contact', 'PageController', 'contact', 'GET');
$router->add('/login', 'AuthController', 'showLogin', 'GET');
$router->add('/register', 'AuthController', 'showRegister', 'GET');

// Auth routes
$router->add('/login', 'AuthController', 'login', 'POST');
$router->add('/register', 'AuthController', 'register', 'POST');
$router->add('/logout', 'AuthController', 'logout', 'GET');

// API routes
$router->add('/api/calculate/budget', 'ToolController', 'calculateBudget', 'POST');
$router->add('/api/calculate/loan', 'ToolController', 'calculateLoan', 'POST');
$router->add('/api/calculate/savings', 'ToolController', 'calculateSavings', 'POST');
$router->add('/api/contact', 'PageController', 'handleContact', 'POST');
$router->add('/api/newsletter', 'PageController', 'handleNewsletter', 'POST');
$router->add('/api/progress', 'PageController', 'trackProgress', 'POST');

// Topic routes
$router->add('/topic/{id}', 'TopicController', 'show', 'GET');
$router->add('/topic/{id}/quiz', 'TopicController', 'quiz', 'POST');

// Dispatch the request
$requestUrl = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

$router->dispatch($requestUrl, $requestMethod);
?>