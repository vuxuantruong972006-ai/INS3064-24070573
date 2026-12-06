<form class="panel form" method="post" action="<?= h(url('change-password')) ?>" novalidate>
    <?= csrfField() ?>
    <?php require __DIR__.'/../errors.php'; ?>
    <label for="current_password">Current password</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password">
    <label for="new_password">New password</label><input id="new_password" name="new_password" type="password" required minlength="8" autocomplete="new-password">
    <label for="confirm">Confirm new password</label><input id="confirm" name="confirm" type="password" required autocomplete="new-password">
    <button type="submit">Change password</button>
    <a href="<?= h(url('profile')) ?>">Back to profile</a>
</form>
