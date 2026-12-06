<?php
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function input(array $data,string $key): string { return isset($data[$key]) && is_string($data[$key]) ? trim($data[$key]) : ''; }
function url(string $route='products',array $params=[]): string { return 'index.php?'.http_build_query(['route'=>$route]+$params); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function textLength(string $value): int { return function_exists('mb_strlen')?mb_strlen($value,'UTF-8'):strlen($value); }
function imageUrl(string $file): string { return 'uploads/'.rawurlencode($file); }
function csrfField(): string { return '<input type="hidden" name="csrf" value="'.h(csrf()).'">'; }
