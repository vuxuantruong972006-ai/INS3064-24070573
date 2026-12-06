<?php
// Vu Xuan Truong | 24070573 | Homework 12 | Product Management System
session_start();
require dirname(__DIR__).'/app/core/helpers.php';
spl_autoload_register(function(string $class): void {
    $parts=explode('\\',$class);
    if (count($parts)!==3 || $parts[0]!=='App') return;
    $path=dirname(__DIR__).'/app/'.strtolower($parts[1]).'/'.$parts[2].'.php';
    if (is_file($path)) require $path;
});
use App\Core\Router;
use App\Controllers\ProductController;
use App\Controllers\CategoryController;
$router=new Router();
foreach (['products'=>ProductController::class,'categories'=>CategoryController::class] as $route=>$class) {
    $router->add('GET',$route,$class,'index');
    foreach (['create','edit'] as $action) $router->add('GET',$route.'/'.$action,$class,$action);
    foreach (['store','update','delete'] as $action) $router->add('POST',$route.'/'.$action,$class,$action);
}
$router->add('GET','products/show',ProductController::class,'show');
try { $router->dispatch($_SERVER['REQUEST_METHOD'],input($_GET,'route')?:'products'); }
catch (PDOException $e) { error_log($e->getMessage()); http_response_code(500); echo 'Database error. Start MySQL, import sql/schema.sql and check config/database.php.'; }
