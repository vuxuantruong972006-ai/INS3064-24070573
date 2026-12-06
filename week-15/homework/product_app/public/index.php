<?php
// Vu Xuan Truong | 24070573 | Homework 15 | Security Hardening
require dirname(__DIR__).'/app/core/helpers.php';
require dirname(__DIR__).'/app/core/Security.php';
\App\Core\Security::configure();
ini_set('session.use_strict_mode','1');
ini_set('session.use_only_cookies','1');
session_name('HW15SESSION');
session_set_cookie_params(['path'=>cookiePath(),'secure'=>isHttps(),'httponly'=>true,'samesite'=>'Lax']);
session_start();
spl_autoload_register(function(string $class): void {
    $parts=explode('\\',$class);
    if (count($parts)!==3 || $parts[0]!=='App') return;
    $path=dirname(__DIR__).'/app/'.strtolower($parts[1]).'/'.$parts[2].'.php';
    if (is_file($path)) require $path;
});
use App\Core\Router;
use App\Core\Auth;
use App\Core\Csrf;
Csrf::protectPost();
use App\Controllers\ProductController;
use App\Controllers\CategoryController;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\ApiController;
$router=new Router();
$router->add('GET','api/products',ApiController::class,'index');
$router->add('POST','api/products',ApiController::class,'store');
$router->add('DELETE','api/products',ApiController::class,'delete');
$router->add('GET','api/categories',ApiController::class,'categories');
foreach (['products'=>ProductController::class,'categories'=>CategoryController::class] as $route=>$class) {
    $router->add('GET',$route,$class,'index');
    foreach (['create','edit'] as $action) $router->add('GET',$route.'/'.$action,$class,$action);
    foreach (['store','update','delete'] as $action) $router->add('POST',$route.'/'.$action,$class,$action);
}
$router->add('POST','products/search',ProductController::class,'search');
$router->add('GET','products/show',ProductController::class,'show');
$router->add('GET','login',AuthController::class,'login');
$router->add('POST','login',AuthController::class,'authenticate');
$router->add('GET','register',AuthController::class,'register');
$router->add('POST','register',AuthController::class,'store');
$router->add('POST','logout',AuthController::class,'logout');
$router->add('GET','profile',UserController::class,'profile');
$router->add('POST','profile',UserController::class,'updateEmail');
$router->add('GET','change-password',UserController::class,'password');
$router->add('POST','change-password',UserController::class,'updatePassword');
try {
    $route=trim(input($_GET,'route'),'/') ?: 'products';
    $guest=in_array($route,['login','register'],true);
    $loggedIn=Auth::check();
    // All routes except login and registration require authentication.
    if (!$guest && !$loggedIn) { if (isApi()) jsonResponse(false,null,'Please sign in again.',401); header('Location: '.url('login')); exit; }
    if ($guest && $loggedIn) { header('Location: '.url('products')); exit; }
    $method=$_SERVER['REQUEST_METHOD'];
    if (preg_match('~^api/products/([1-9][0-9]*)$~D',$route,$match)) {
        $_GET['id']=$match[1]; $route='api/products';
        if ($method==='POST' && input($_POST,'_method')==='DELETE') $method='DELETE';
        if ($method!=='DELETE') jsonResponse(false,null,'Method not allowed.',405);
    }
    $router->dispatch($method,$route);
} catch (Throwable $e) {
    error_log($e->getMessage()); http_response_code(500);
    if (isApi()) jsonResponse(false,null,'Something went wrong. Please try again.',500);
    echo 'Unable to process the request. Check MySQL, application configuration and the server error log.';
}
