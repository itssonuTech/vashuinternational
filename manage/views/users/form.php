<?php
/** @var array<string, mixed>|null $account */
/** @var array<int, array<string, mixed>> $roles */
/** @var array<string, string> $errors */
use Gl\Auth\Modules;

$u = $account ?? [];
$v = static fn(string $k, string $d = ''): string => e((string) ($u[$k] ?? $d));
$isEdit = !empty($u['id']);
$active = $account === null ? true : !empty($u['isActive']);
$currentRole = (string) ($u['role'] ?? 'editor');
if ($currentRole === 'owner') {
    $currentRole = 'super_admin';
}
$selected = is_array($u['modules'] ?? null) ? $u['modules'] : [];
if ($selected === [] && $currentRole !== 'super_admin') {
    foreach ($roles as $role) {
        if (($role['slug'] ?? '') === $currentRole && is_array($role['modules'] ?? null)) {
            $selected = $role['modules'];
            break;
        }
    }
}
if ($currentRole === 'super_admin') {
    $selected = Modules::keys();
}
$roleMap = [];
$hasSuperRole = false;
foreach ($roles as $role) {
    $roleSlug = (string) ($role['slug'] ?? '');
    if ($roleSlug === 'super_admin' || $roleSlug === 'owner') {
        $hasSuperRole = true;
    }
    $roleMap[$roleSlug] = is_array($role['modules'] ?? null) ? array_values($role['modules']) : [];
}
if ($hasSuperRole) {
    $roleMap['super_admin'] = Modules::keys();
}
$isSuperRole = $currentRole === 'super_admin';
?>
<form method="post" action="<?= e(manage_url('users/save')) ?>" class="form-grid user-access-form<?= $isSuperRole ? ' is-super-role' : '' ?>" id="user-form" data-user-access data-role-modules="<?= e(json_encode($roleMap, JSON_UNESCAPED_SLASHES)) ?>" <?= $isEdit ? 'data-edit="1"' : '' ?>>
    <?= \Gl\Auth\Csrf::field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $v('id') ?>"><?php endif; ?>
    <?php if (isset($errors['_'])): ?><div class="alert alert-error span-2"><?= e($errors['_']) ?></div><?php endif; ?>

    <div class="col-main">
        <div class="card">
            <h2>Account</h2>
            <div class="two-col">
                <div>
                    <label for="name">Full name <span class="req">*</span></label>
                    <input id="name" name="name" type="text" required maxlength="120" value="<?= $v('name') ?>" placeholder="e.g. Priya Sharma">
                    <?= field_error($errors, 'name') ?>
                </div>
                <div>
                    <label for="email">Email <span class="req">*</span></label>
                    <input id="email" name="email" type="email" required maxlength="190" value="<?= $v('email') ?>" autocomplete="off" placeholder="Vashuinternational97@gmail.com">
                    <?= field_error($errors, 'email') ?>
                </div>
            </div>
            <div class="two-col">
                <div>
                    <label for="password"><?= $isEdit ? 'New password' : 'Password' ?> <?= $isEdit ? '' : '<span class="req">*</span>' ?></label>
                    <input id="password" name="password" type="password" <?= $isEdit ? '' : 'required' ?> minlength="8" autocomplete="new-password" placeholder="<?= $isEdit ? 'Leave blank to keep current' : 'At least 8 characters' ?>">
                    <?= field_error($errors, 'password') ?>
                </div>
                <div>
                    <label for="confirm_password"><?= $isEdit ? 'Confirm new password' : 'Confirm password' ?> <?= $isEdit ? '' : '<span class="req">*</span>' ?></label>
                    <input id="confirm_password" name="confirm_password" type="password" <?= $isEdit ? '' : 'required' ?> minlength="8" autocomplete="new-password" placeholder="Re-enter password">
                    <?= field_error($errors, 'confirm_password') ?>
                </div>
            </div>
            <p class="muted small"><?= $isEdit ? 'Leave blank to keep the current password.' : 'User can change their password later from their Profile.' ?></p>
        </div>

        <div class="card">
            <h2>Module access</h2>
            <p class="muted small module-lead">Turn on the sections this person can open. The role on the right fills these as a starting point — toggle any module after that.</p>
            <p class="muted small super-lock-note"<?= $isSuperRole ? '' : ' hidden' ?>>Super admin always has every module. Choose another role to customise access.</p>
            <?= field_error($errors, 'modules') ?>
            <?php foreach (Modules::grouped() as $group => $mods): ?>
                <p class="module-group-label"><?= e($group) ?></p>
                <div class="switch-list">
                    <?php foreach ($mods as $key => $meta): ?>
                        <?php
                        $on = $isSuperRole || in_array($key, $selected, true);
                        $modId = 'mod-' . $key;
                        ?>
                        <div class="switch-row">
                            <label class="switch-copy" for="<?= e($modId) ?>">
                                <strong><?= e($meta['label']) ?></strong>
                                <small><?= e($meta['hint']) ?></small>
                            </label>
                            <span class="switch-control">
                                <input id="<?= e($modId) ?>" class="switch-input" type="checkbox" name="modules[]" value="<?= e($key) ?>" data-module-toggle <?= $on ? 'checked' : '' ?> <?= $isSuperRole ? 'disabled' : '' ?>>
                                <span class="switch" aria-hidden="true"></span>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-side">
        <div class="card">
            <h2>Access</h2>
            <label for="role">Role template <span class="req">*</span></label>
            <select id="role" name="role" required data-role-preset>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= e((string) $role['slug']) ?>" <?= $currentRole === $role['slug'] ? 'selected' : '' ?>><?= e((string) $role['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'role') ?>
            <p class="muted small">Starts the toggles from this role. Edit individual modules on the left.</p>

            <div class="switch-row compact">
                <label class="switch-copy" for="user-active">
                    <strong>Active account</strong>
                    <small>Can sign in to Manage</small>
                </label>
                <span class="switch-control">
                    <input id="user-active" class="switch-input" type="checkbox" name="isActive" value="1" <?= $active ? 'checked' : '' ?>>
                    <span class="switch" aria-hidden="true"></span>
                </span>
            </div>

            <div class="btn-row">
                <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Save user' : 'Create user' ?></button>
            </div>
            <a class="link back-link" href="<?= e(manage_url('users')) ?>">← Back to users</a>
        </div>
        <?php if ($isEdit && ($u['id'] ?? '') !== ($user['id'] ?? '')): ?>
        <div class="card card-danger">
            <h2>Delete</h2>
            <p class="muted small">Removes this login. Content they created stays on the site.</p>
            <button class="btn btn-danger" type="submit" form="delete-user-form">Delete user</button>
        </div>
        <?php endif; ?>
    </div>
</form>
<?php if ($isEdit && ($u['id'] ?? '') !== ($user['id'] ?? '')): ?>
<form id="delete-user-form" method="post" action="<?= e(manage_url('users/delete/' . $u['id'])) ?>" data-confirm="Delete this user?">
    <?= \Gl\Auth\Csrf::field() ?>
</form>
<?php endif; ?>
