<div class="panel form">
    <p><strong>Username:</strong> <?= h($user['username']) ?></p>
    <p><strong>Registration date:</strong> <?= h($user['created_at']) ?></p>
    <form class="form" method="post" action="<?= h(url('profile')) ?>" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__.'/../errors.php'; ?>
        <label for="email">Email</label><input id="email" name="email" type="email" value="<?= h($email) ?>" required maxlength="100">
        <button type="submit">Update email</button>
    </form>
    <a href="<?= h(url('change-password')) ?>">Change password</a>
</div>
