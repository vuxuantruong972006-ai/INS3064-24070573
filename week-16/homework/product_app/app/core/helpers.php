<?php
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function input(array $data,string $key): string { return isset($data[$key]) && is_string($data[$key]) ? trim($data[$key]) : ''; }
function url(string $route='products',array $params=[]): string { return 'index.php?'.http_build_query(['route'=>$route]+$params); }
function csrf(): string { return \App\Core\Csrf::token(); }
function textLength(string $value): int { return function_exists('mb_strlen')?mb_strlen($value,'UTF-8'):strlen($value); }
function imageUrl(string $file): string { return 'uploads/'.rawurlencode($file); }
function csrfField(): string { return '<input type="hidden" name="csrf_token" value="'.h(csrf()).'">'; }
function isHttps(): bool { return !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'; }
function cookiePath(): string { return rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/').'/'; }
function passwordInput(string $key): string { return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : ''; }
function validPassword(string $password): bool { return textLength($password)>=8 && strlen($password)<=72 && strpos($password,"\0")===false; }

// Common JSON response for every API endpoint.
function isApi(): bool { return str_starts_with(trim(input($_GET,'route'),'/'),'api/'); }
function jsonResponse(bool $success, $data, string $message, int $status=200, array $errors=[]): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['success'=>$success,'data'=>$data,'message'=>$message,'errors'=>(object)$errors], JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE);
    exit;
}
