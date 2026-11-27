<?php
/** @var array<string, mixed>|null $role */
/** @var array<string, array<string, array{label:string,group:string,hint:string}>> $moduleGroups */
/** @var array<string, string> $errors */
$r = $role ?? [];
$v = static fn(string $k, string $d = ''): string => e((string) ($r[$k] ?? $d));
$isEdit = !empty($r['id']);
$isSuper = ($r['slug'] ?? '') === 'super_admin';
$isSystem = !empty($r['isSystem']);
$selected = is_array($r['modules'] ?? null) ? $r['modules'] : [];
?>
<form method="post" action="<?= e(manage_url('roles/save')) ?>" class="form-grid" id="role-form">
    <?= \Gl\Auth\Csrf::field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $v('id') ?>"><?php endif; ?>
    <?php if (isset($errors['_'])): ?><div class="alert alert-error span-2"><?= e($errors['_']) ?></div><?php endif; ?>

    <div class="col-main">
        <div class="card">
            <h2>Role details</h2>
            <label for="name">Name <span class="req">*</span></label>
            <input id="name" name="name" type="text" required maxlength="80" value="<?= $v('name') ?>">
            <?= field_error($errors, 'name') ?>

            <label for="slug">Slug</label>
            <input id="slug" name="slug" type="text" maxlength="60" value="<?= $v('slug') ?>" <?= $isSystem ? 'readonly' : '' ?> pattern="[a-z0-9]+(-[a-z0-9]+)*">
            <?= field_error($errors, 'slug') ?>
            <p class="muted small"><?= $isSystem ? 'System role slugs cannot be changed.' : 'Lowercase id used on user accounts. Leave blank to generate from the name.' ?></p>

            <label for="description">Description</label>
            <input id="description" name="description" type="text" maxlength="255" value="<?= $v('description') ?>">
            <?= field_error($errors, 'description') ?>
        </div>

        <div class="card">
            <h2>Modules</h2>
            <?php if ($isSuper): ?>
                <p class="muted small">Super admin always has every module.</p>
            <?php endif; ?>
            <?= field_error($errors, 'modules') ?>
            <?php foreach ($moduleGroups as $group => $mods): ?>
                <p class="module-group-label"><?= e($group) ?></p>
                <div class="module-grid">
                    <?php foreach ($mods as $key => $meta): ?>
                        <?php $on = $isSuper || in_array($key, $selected, true); ?>
                        <label class="module-tile">
                            <input type="checkbox" name="modules[]" value="<?= e($key) ?>" <?= $on ? 'checked' : '' ?> <?= $isSuper ? 'disabled' : '' ?>>
                            <span>
                                <strong><?= e($meta['label']) ?></strong>
                                <small class="muted"><?= e($meta['hint']) ?></small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-side">
        <div class="card">
            <h2>Save</h2>
            <p class="muted small">Users with this role will only see the ticked modules in the sidebar.</p>
            <div class="btn-row">
                <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Save role' : 'Create role' ?></button>
            </div>
            <a class="link back-link" href="<?= e(manage_url('roles')) ?>">← Back to roles</a>
        </div>
        <?php if ($isEdit && !$isSystem): ?>
        <div class="card card-danger">
            <h2>Delete</h2>
            <p class="muted small">Only unused custom roles can be removed.</p>
            <button class="btn btn-danger" type="submit" form="delete-role-form">Delete role</button>
        </div>
        <?php endif; ?>
    </div>
</form>
<?php if ($isEdit && !$isSystem): ?>
<form id="delete-role-form" method="post" action="<?= e(manage_url('roles/delete/' . $r['id'])) ?>" data-confirm="Delete this role?">
    <?= \Gl\Auth\Csrf::field() ?>
</form>
<?php endif; ?>
