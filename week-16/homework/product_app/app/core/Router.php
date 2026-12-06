<?php
namespace App\Core;
final class Router {
    private array $routes = [];
    public function add(string $method, string $route, string $class, string $action): void { $this->routes[$method][$route]=[$class,$action]; }
    public function dispatch(string $method, string $route): void {
        if (!isset($this->routes[$method][$route])) { if (isApi()) jsonResponse(false,null,'API endpoint not found.',404); http_response_code(404); echo 'Page not found. <a href="index.php">Home</a>'; return; }
        [$class,$action]=$this->routes[$method][$route];
        (new $class())->$action();
    }
}
