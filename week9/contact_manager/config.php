<?php
// Vu Xuan Truong | 24070573 | Homework 10 | 2026-12-06
// Shared PDO connection and reusable form/layout helpers.
session_start();
const DB_HOST = '127.0.0.1';
const DB_NAME = 'contact_manager';
const DB_USER = 'root';
const DB_PASS = '';
const GROUPS = ['Family', 'Friends', 'Work', 'Other', 'General'];
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Start MySQL and import setup.sql. Check config.php if needed.');
}
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function textValue($source, $key) { return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : ''; }
function flash($message, $type = 'success') { $_SESSION['flash'] = ['message'=>$message,'type'=>$type]; }
function redirectHome() { header('Location: index.php'); exit; }
function csrfToken() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function checkCsrf() {
    if (!hash_equals(csrfToken(), textValue($_POST, 'csrf'))) { http_response_code(403); exit('Invalid form token. Please reload the form.'); }
}
function contactId() { return filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]); }
function getContact($pdo, $id) {
    $stmt = $pdo->prepare('SELECT id, name, email, phone, group_name, notes, created_at FROM contacts WHERE id = :id');
    $stmt->execute(['id'=>$id]);
    return $stmt->fetch();
}
function formData() {
    $data = [];
    foreach (['name','email','phone','group_name','notes'] as $key) $data[$key] = textValue($_POST, $key);
    return $data;
}
function validateContact($pdo, $data, $id = 0) {
    $errors = [];
    if ($data['name'] === '' || mb_strlen($data['name']) > 100) $errors['name'] = 'Enter a name of 1–100 characters.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 150) $errors['email'] = 'Enter a valid email address (maximum 150 characters).';
    else {
        $stmt = $pdo->prepare('SELECT id FROM contacts WHERE email = :email AND id <> :id');
        $stmt->execute(['email'=>$data['email'],'id'=>$id]);
        if ($stmt->fetch()) $errors['email'] = 'This email is already in use.';
    }
    if (strlen($data['phone']) > 20 || ($data['phone'] !== '' && !preg_match('/^[0-9+(). -]+$/D', $data['phone']))) $errors['phone'] = 'Enter a valid phone number (maximum 20 characters).';
    if (!in_array($data['group_name'], GROUPS, true)) $errors['group_name'] = 'Choose a valid group.';
    if (strlen($data['notes']) > 60000) $errors['notes'] = 'Notes are too long.';
    return $errors;
}
function pageHeader($title) { ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($title) ?> | Contact Manager</title><link rel="stylesheet" href="style.css"></head>
<body><header><div class="wrap nav"><a class="brand" href="index.php">Contact Manager</a><span>INS3064 · Homework 10</span></div></header><main class="wrap">
<?php if (isset($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="flash <?= h($f['type']) ?>" role="status"><?= h($f['message']) ?></div>
<?php } ?>
<h1><?= h($title) ?></h1>
<?php }
function pageFooter() { ?><footer>Vu Xuan Truong | Student ID: 24070573</footer></main></body></html><?php }
function notFound() { http_response_code(404); pageHeader('Contact not found'); echo '<div class="panel"><p>The requested contact does not exist.</p><a class="button" href="index.php">Back to contacts</a></div>'; pageFooter(); exit; }
function fieldError($errors,$key) { if (isset($errors[$key])) echo '<span class="field-error">' . h($errors[$key]) . '</span>'; }
function contactForm($data, $errors, $button) { ?>
<form method="post" class="panel form" novalidate>
<input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
<?php if (isset($errors['general'])) { ?><div class="flash error"><?= h($errors['general']) ?></div><?php } ?>
<label for="name">Name *</label><input id="name" name="name" required maxlength="100" value="<?= h($data['name']) ?>"><?php fieldError($errors,'name'); ?>
<label for="email">Email *</label><input id="email" name="email" type="email" required maxlength="150" value="<?= h($data['email']) ?>"><?php fieldError($errors,'email'); ?>
<label for="phone">Phone</label><input id="phone" name="phone" type="tel" maxlength="20" value="<?= h($data['phone']) ?>"><?php fieldError($errors,'phone'); ?>
<label for="group_name">Group</label><select id="group_name" name="group_name"><?php foreach (GROUPS as $group) { ?><option value="<?= h($group) ?>" <?= $data['group_name']===$group?'selected':'' ?>><?= h($group) ?></option><?php } ?></select><?php fieldError($errors,'group_name'); ?>
<label for="notes">Notes</label><textarea id="notes" name="notes" rows="4"><?= h($data['notes']) ?></textarea><?php fieldError($errors,'notes'); ?>
<div class="actions"><button type="submit"><?= h($button) ?></button><a class="button secondary" href="index.php">Cancel</a></div>
</form>
<?php }
