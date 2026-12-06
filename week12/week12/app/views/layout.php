<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($title) ?> | Contact Manager</title><link rel="stylesheet" href="css/style.css"></head>
<body><header><div class="wrap nav"><a class="brand" href="<?= h(url()) ?>">Contact Manager</a><span>INS3064 · Homework 11</span></div></header><main class="wrap">
<?php if (isset($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="flash <?= h($f['type']) ?>" role="status"><?= h($f['message']) ?></div>
<?php } ?>
<h1><?= h($title) ?></h1>
<?php require $view; ?>
<footer>Vu Xuan Truong | Student ID: 24070573</footer></main></body></html>
