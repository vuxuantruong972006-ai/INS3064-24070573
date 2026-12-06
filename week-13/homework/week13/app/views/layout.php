<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($title) ?> | Product Manager</title><link rel="stylesheet" href="css/style.css"></head>
<body><header><div class="wrap nav"><a class="brand" href="<?= h(url()) ?>">Product Manager</a><nav><a href="<?= h(url('products')) ?>">Products</a><a href="<?= h(url('categories')) ?>">Categories</a></nav></div></header>
<main class="wrap"><div class="eyebrow">INS3064 / HOMEWORK 12</div><h1><?= h($title) ?></h1>
<?php if (isset($_SESSION['flash'])): ?><div class="flash" role="status"><?= h($_SESSION['flash']) ?></div><?php unset($_SESSION['flash']); endif; ?>
<?php require __DIR__.'/'.$template.'.php'; ?>
<footer>Vu Xuan Truong | Student ID: 24070573</footer></main></body></html>
