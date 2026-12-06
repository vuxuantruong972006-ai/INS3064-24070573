<?php
// Vu Xuan Truong | 24070573 | Homework 11 | 2026-12-06
session_start();
// Autoload classes from the application directory.
spl_autoload_register(function ($class) {
    $parts = explode('\\', $class);
    if (count($parts) !== 3 || $parts[0] !== 'App' || !in_array($parts[1], ['Core','Models','Controllers'], true)) return;
    $file = dirname(__DIR__) . '/app/' . strtolower($parts[1]) . '/' . $parts[2] . '.php';
    if (is_file($file)) require $file;
});
const GROUPS = ['Family','Friends','Work','Other','General'];
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $route = '/', array $params = []): string { return 'index.php?' . http_build_query(['route'=>$route] + $params); }
function textValue(array $source, string $key): string { return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : ''; }
function csrfToken(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function checkCsrf(): void {
    if (!hash_equals(csrfToken(), textValue($_POST,'csrf'))) { http_response_code(403); exit('Invalid form token. Reload the page.'); }
}
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function redirectHome(): void { header('Location: '.url()); exit; }
function fieldError(array $errors, string $key): void { if (isset($errors[$key])) echo '<span class="field-error">'.h($errors[$key]).'</span>'; }
try {
    // Verify that repeated access returns the same PDO connection.
    $first = App\Core\Database::getInstance();
    if ($first !== App\Core\Database::getInstance() || $first->getConnection() !== App\Core\Database::getInstance()->getConnection()) throw new LogicException('Singleton check failed.');
    (new App\Core\Router())->dispatch();
} catch (Throwable $e) {
    error_log((string)$e);
    http_response_code(500);
    echo 'Unable to load Contact Manager. Start MySQL, import Homework 10 setup.sql and check config/database.php. See the PHP error log for details.';
}
