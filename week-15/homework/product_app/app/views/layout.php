<?php $account=\App\Core\Auth::user(); ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($title) ?> | Product Manager</title><link rel="stylesheet" href="css/style.css"><meta name="csrf-token" content="<?= h(csrf()) ?>"><script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script><script src="js/app.js" defer></script></head>
<body><div id="ajax-spinner" class="ajax-spinner" role="status" hidden><span></span> Loading...</div><header><div class="wrap nav"><a class="brand" href="<?= h(url()) ?>">Product Manager</a><nav>
<?php if ($account): ?>
<a href="<?= h(url('products')) ?>">Products</a><a href="<?= h(url('categories')) ?>">Categories</a><a href="<?= h(url('profile')) ?>">Profile (<?= h($account['username']) ?>)</a>
<form method="post" action="<?= h(url('logout')) ?>"><?= csrfField() ?><button class="logout" type="submit">Sign out</button></form>
<?php else: ?><a href="<?= h(url('login')) ?>">Sign in</a><a href="<?= h(url('register')) ?>">Register</a><?php endif; ?>
</nav></div></header>
<main class="wrap"><div class="eyebrow">INS3064 / HOMEWORK 15</div><h1><?= h($title) ?></h1>
<?php if (isset($_SESSION['flash'])): ?><div class="flash" role="status"><?= h($_SESSION['flash']) ?></div><?php unset($_SESSION['flash']); endif; ?>
<?php require __DIR__.'/'.$template.'.php'; ?>
<footer>Vu Xuan Truong | Student ID: 24070573</footer></main></body></html>
