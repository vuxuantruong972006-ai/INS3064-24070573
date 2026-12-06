<?php
session_start();
// Prevent access before registration.
if (!isset($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}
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

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$options = ['Web Development', 'Mobile Apps', 'Data Science', 'Cybersecurity', 'AI/ML'];
$language = $_SESSION['survey']['language'] ?? '';
$level = $_SESSION['survey']['level'] ?? '';
$interests = $_SESSION['survey']['interests'] ?? [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = postText('language');
    $level = postText('level');
    $submitted = $_POST['interests'] ?? [];
    $interests = [];
    // Accept only the listed survey options.
    if (is_array($submitted)) {
        foreach ($submitted as $item) {
            if (is_string($item) && in_array($item, $options, true)) $interests[] = $item;
        }
    }
    $interests = array_values(array_unique($interests));
    if (!in_array($language, $languages, true)) $errors['language'] = 'Choose a language.';
    if (!in_array($level, $levels, true)) $errors['level'] = 'Choose an experience level.';
    if (!$interests) $errors['interests'] = 'Select at least one interest.';

    if (!$errors) {
        // Add survey data to the existing registration session.
        $_SESSION['survey'] = [
            'language' => $language, 'level' => $level, 'interests' => $interests
        ];
        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Survey Form</title>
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
<header><h1>Survey Form</h1><p>INS3064 | Week 03 | Step 2 of 3</p></header>
<main>
<h2>Programming Survey</h2>
<p>Welcome, <?= e($_SESSION['registration']['name']) ?>! Tell us about your interests.</p>
<form method="post" action="survey.php" novalidate>
    <div class="field">
        <label for="language">Favorite Programming Language</label>
        <select id="language" name="language" required>
            <option value="">Select a language</option>
            <?php foreach ($languages as $option): ?>
                <option value="<?= e($option) ?>" <?= $language === $option ? 'selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
        </select>
        <?php showError($errors, 'language'); ?>
    </div>
    <fieldset>
        <legend>Experience Level</legend>
        <?php foreach ($levels as $option): ?>
            <label class="option"><input type="radio" name="level" value="<?= e($option) ?>" <?= $level === $option ? 'checked' : '' ?> required> <?= e($option) ?></label>
        <?php endforeach; ?>
        <?php showError($errors, 'level'); ?>
    </fieldset>
    <fieldset>
        <legend>Interests (select at least one)</legend>
        <?php foreach ($options as $option): ?>
            <label class="option"><input type="checkbox" name="interests[]" value="<?= e($option) ?>" <?= in_array($option, $interests, true) ? 'checked' : '' ?>> <?= e($option) ?></label>
        <?php endforeach; ?>
        <?php showError($errors, 'interests'); ?>
    </fieldset>
    <button type="submit">Submit Survey</button>
</form>
</main>
<footer>Vu Xuan Truong | Student ID: 24070573</footer>
</body>
</html>

