<?php
// Vu Xuan Truong | 24070573 | Homework 11 | 2026-12-06
namespace App\Core;
use App\Controllers\ContactController;
class Router {
    public function dispatch(): void {
        $route = $_GET['route'] ?? '/';
        $route = is_string($route) ? '/' . trim($route, '/') : '/invalid';
        // Accept both /edit and /contacts/edit.
        if (strpos($route, '/contacts/') === 0) $route = substr($route, 9);
        if ($route === '/contacts') $route = '/';
        $routes = [
            'GET' => ['/' => 'index', '/create'=>'create', '/edit'=>'edit', '/delete'=>'delete'],
            'POST' => ['/store'=>'store', '/update'=>'update', '/delete'=>'delete']
        ];
        $action = $routes[$_SERVER['REQUEST_METHOD']][$route] ?? null;
        if (!$action) {
            http_response_code(404);
            echo 'Page not found. <a href="index.php">Back to contacts</a>';
            return;
        }
        $controller = new ContactController();
        $controller->$action();
    }
}
