<?php
/** @var string|null $error */
/** @var array<string,mixed> $user */
?>
<div class="card form-card">
    <h2>Change password</h2>
    <p class="muted">Signed in as <?= e((string) $user['email']) ?></p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(manage_url('profile')) ?>">
        <?= \Gl\Auth\Csrf::field() ?>
        <label for="current">Current password</label>
        <input id="current" name="current" type="password" required autocomplete="current-password">
        <label for="new">New password <small class="muted">(min 10 characters)</small></label>
        <input id="new" name="new" type="password" required minlength="10" autocomplete="new-password">
        <label for="confirm">Confirm new password</label>
        <input id="confirm" name="confirm" type="password" required minlength="10" autocomplete="new-password">
        <button class="btn btn-primary btn-inline" type="submit">Update password</button>
    </form>
</div>
