<form class="panel form auth-form" method="post" action="<?= h(url('login')) ?>">
    <?= csrfField() ?>
    <?php require __DIR__.'/../errors.php'; ?>
    <label for="identity">Username or email</label>
    <input id="identity" name="identity" value="<?= h($identity) ?>" required autocomplete="username">
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required autocomplete="current-password">
    <label class="remember"><input type="checkbox" name="remember" value="1" <?= $remember?'checked':'' ?>> Remember me for 30 days</label>
    <button type="submit">Sign in</button>
    <p>New here? <a href="<?= h(url('register')) ?>">Create an account</a></p>
</form>
