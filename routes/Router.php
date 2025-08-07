<?php
class Router {
    private $routes = [];
    
    public function addRoute($method, $path, $controller, $action) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }
    
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $requestMethod, $requestPath)) {
                $params = $this->getParams($route['path'], $requestPath);
                $this->callAction($route['controller'], $route['action'], $params);
                return;
            }
        }
        
        $this->handle404();
    }
    
    private function matchRoute($route, $method, $path) {
        if ($route['method'] !== $method) return false;
        
        $routePath = preg_replace('/\{[^}]+\}/', '([^/]+)', $route['path']);
        return preg_match('#^' . $routePath . '$#', $path);
    }
    
    private function getParams($routePath, $requestPath) {
        $params = [];
        $routeParts = explode('/', trim($routePath, '/'));
        $requestParts = explode('/', trim($requestPath, '/'));
        
        for ($i = 0; $i < count($routeParts); $i++) {
            if (preg_match('/\{([^}]+)\}/', $routeParts[$i], $matches)) {
                $params[$matches[1]] = $requestParts[$i] ?? null;
            }
        }
        
        return $params;
    }
    
    private function callAction($controllerName, $action, $params = []) {
        try {
            require_once "controllers/{$controllerName}.php";
            $controller = new $controllerName();
            
            // Convert associative array to indexed array in proper order
            $orderedParams = array_values($params);
            
            call_user_func_array([$controller, $action], $orderedParams);
        } catch (Exception $e) {
            $this->handle404();
        }
    }
    
    private function handle404() {
        http_response_code(404);
        include 'views/404.php';
    }
}
?>