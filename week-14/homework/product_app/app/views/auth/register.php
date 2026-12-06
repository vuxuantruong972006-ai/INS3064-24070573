<form class="panel form auth-form" method="post" action="<?= h(url('register')) ?>" novalidate>
    <?= csrfField() ?>
    <?php require __DIR__.'/../errors.php'; ?>
    <label for="username">Username</label><input id="username" name="username" value="<?= h($username) ?>" maxlength="50" required autocomplete="username">
    <label for="email">Email</label><input id="email" type="email" name="email" value="<?= h($email) ?>" maxlength="100" required autocomplete="email">
    <label for="password">Password (minimum 8 characters)</label><input id="password" type="password" name="password" minlength="8" required autocomplete="new-password">
    <label for="confirm">Confirm password</label><input id="confirm" type="password" name="confirm" required autocomplete="new-password">
    <button type="submit">Register</button>
    <p>Already registered? <a href="<?= h(url('login')) ?>">Sign in</a></p>
</form>
