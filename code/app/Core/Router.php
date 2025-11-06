<?php

class Router {
    private array $routes = [];

    public function addRoute(string $method, string $path, string $controller, string $action): void {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = trim($uri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchPath($route['path'], $uri)) {
                $controllerName = $route['controller'];
                $action = $route['action'];
                
                require_once __DIR__ . '/../Controllers/' . $controllerName . '.php';
                $controller = new $controllerName();
                $controller->$action();
                return;
            }
        }

        http_response_code(404);
        echo "Page non trouvée";
    }

    private function matchPath(string $routePath, string $uri): bool {
        $routePath = trim($routePath, '/');
        return $routePath === $uri || ($routePath === '' && $uri === '');
    }
}
