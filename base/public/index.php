<?php
// Start session
session_start();

// Define application paths
define('APP_ROOT', dirname(__DIR__));
define('APP_URL', 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']));

// Autoload classes
spl_autoload_register(function ($className) {
    $paths = [
        APP_ROOT . '/app/Controllers/',
        APP_ROOT . '/app/Models/',
    ];
    
    foreach ($paths as $path) {
        $file = $path . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load configuration
require_once APP_ROOT . '/config/database.php';

// Simple Router
class Router {
    private $routes = [
        '' => 'DashboardController@index',
        'login' => 'AuthController@login',
        'logout' => 'AuthController@logout',
        'dashboard' => 'DashboardController@index',
        'leads' => 'LeadController@index',
        'leads/add' => 'LeadController@add',
        'leads/edit/(\d+)' => 'LeadController@edit',
        'leads/delete/(\d+)' => 'LeadController@delete',
        'templates' => 'TemplateController@index',
        'templates/add' => 'TemplateController@add',
        'templates/edit/(\d+)' => 'TemplateController@edit',
        'templates/delete/(\d+)' => 'TemplateController@delete',
        'users' => 'UserController@index',
        'users/add' => 'UserController@add',
        'users/edit/(\d+)' => 'UserController@edit',
        'reports' => 'ReportController@index',
        'activities' => 'ActivityController@index',
        'public-form' => 'LeadController@publicForm'
    ];

    public function dispatch($url) {
        foreach ($this->routes as $route => $action) {
            $pattern = '#^' . $route . '$#';
            
            if (preg_match($pattern, $url, $matches)) {
                array_shift($matches);
                list($controller, $method) = explode('@', $action);
                
                $controllerFile = APP_ROOT . '/app/Controllers/' . $controller . '.php';
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controllerInstance = new $controller();
                    return call_user_func_array([$controllerInstance, $method], $matches);
                }
            }
        }
        
        // 404 - Page not found
        http_response_code(404);
        echo "Page not found";
        exit;
    }
}

// Get URL
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

// Route the request
$router = new Router();
$router->dispatch($url);
?>