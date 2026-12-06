<?php
session_start();
// Escape text before displaying it in HTML.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
// Read a scalar field safely from POST data.
function postText($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
}
function showError($errors, $key) {
    if (isset($errors[$key])) {
        echo '<p class="error" role="alert">' . e($errors[$key]) . '</p>';
    }
}

$errors = [];
$name = $email = $age = $gender = '';
$genders = ['Male', 'Female', 'Other'];

// Validate all fields on the server after form submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(postText('name'));
    $email = trim(postText('email'));
    $password = postText('password');
    $confirm = postText('confirm');
    $age = trim(postText('age'));
    $gender = postText('gender');

    if ($name === '') $errors['name'] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) $errors['password'] = 'Use at least 6 characters.';
    if ($confirm === '' || $confirm !== $password) {
        $errors['confirm'] = 'Passwords must match.';
    }
    $validAge = filter_var($age, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 10, 'max_range' => 100]
    ]);
    if ($validAge === false) $errors['age'] = 'Enter an age from 10 to 100.';
    if (!in_array($gender, $genders, true)) $errors['gender'] = 'Select a gender.';

    if (!$errors) {
        // Store only necessary information; never retain raw passwords.
        session_regenerate_id(true);
        $_SESSION = ['registration' => [
            'name' => $name, 'email' => $email, 'age' => $validAge,
            'gender' => $gender, 'password_validated' => true
        ]];
        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Form</title>
<style>
* { box-sizing: border-box; }
body { margin:0; font-family:Arial,sans-serif; background:#eef2f7; color:#334155; }
header { background:#1e3a8a; color:white; text-align:center; padding:24px 16px; }
header h1 { margin:0 0 8px; } header p { margin:0; }
main { max-width:650px; margin:24px auto; padding:24px; background:white; border-radius:12px; box-shadow:0 3px 12px #d1d5db; }
h2 { color:#1e3a8a; margin-top:0; }
.field { margin-bottom:14px; } label, legend { font-weight:bold; }
input:not([type=radio]):not([type=checkbox]), select { display:block; width:100%; padding:9px; margin-top:5px; border:1px solid #94a3b8; border-radius:6px; font:inherit; }
fieldset { border:1px solid #cbd5e1; border-radius:6px; padding:10px; margin:0 0 14px; }
.option { display:inline-block; margin:5px 14px 5px 0; font-weight:normal; }
.error { color:#b91c1c; margin:5px 0 0; font-size:14px; }
button { background:#2563eb; color:white; border:0; border-radius:6px; padding:12px 20px; font:inherit; cursor:pointer; }
button:hover { background:#1e40af; } button:focus-visible { outline:3px solid #93c5fd; }
.details { display:grid; grid-template-columns: 1fr 1.5fr; gap:12px; } dt { font-weight:bold; } dd { margin:0; overflow-wrap:anywhere; }
footer { text-align:center; padding:10px 16px 24px; }
@media(max-width:700px) { main { margin:16px; padding:18px; } }
</style>
</head>
<body>
<header><h1>Registration Form</h1><p>INS3064 | Week 03 | Step 1 of 3</p></header>
<main>
<h2>Personal Information</h2>
<p>Enter your details to continue to the survey.</p>
<!-- Disable browser validation to demonstrate PHP server-side validation. -->
<form method="post" action="register.php" novalidate>
    <div class="field">
        <label for="name">Full Name</label>
        <input id="name" type="text" name="name" value="<?= e($name) ?>" required>
        <?php showError($errors, 'name'); ?>
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= e($email) ?>" required>
        <?php showError($errors, 'email'); ?>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" minlength="6" required>
        <?php showError($errors, 'password'); ?>
    </div>
    <div class="field">
        <label for="confirm">Confirm Password</label>
        <input id="confirm" type="password" name="confirm" required>
        <?php showError($errors, 'confirm'); ?>
    </div>
    <div class="field">
        <label for="age">Age</label>
        <input id="age" type="number" name="age" min="10" max="100" value="<?= e($age) ?>" required>
        <?php showError($errors, 'age'); ?>
    </div>
    <fieldset>
        <legend>Gender</legend>
        <?php foreach ($genders as $option): ?>
            <label class="option"><input type="radio" name="gender" value="<?= e($option) ?>" <?= $gender === $option ? 'checked' : '' ?> required> <?= e($option) ?></label>
        <?php endforeach; ?>
        <?php showError($errors, 'gender'); ?>
    </fieldset>
    <button type="submit">Continue to Survey</button>
</form>
</main>
<footer>Vu Xuan Truong | Student ID: 24070573</footer>
</body>
</html>

