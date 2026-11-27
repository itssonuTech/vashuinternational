<?php
/** @var array<int, array<string, mixed>> $items */
$csrf = \Gl\Auth\Csrf::field();
?>
<div class="list-head">
    <p class="muted">A role is a bundle of modules. Assign a role to each user.</p>
    <a class="btn btn-primary btn-inline" href="<?= e(manage_url('roles/new')) ?>">+ Add role</a>
</div>

<?php if ($items === []): ?>
    <div class="card empty">
        <h2>No roles yet</h2>
        <p class="muted">Create a role, then tick the modules it may open.</p>
    </div>
<?php else: ?>
<div class="list-card">
<div class="table-wrap">
<table class="table">
    <thead><tr><th>Role</th><th>Modules</th><th>Users</th><th class="actions">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($items as $r): ?>
        <?php
        $mods = is_array($r['modules'] ?? null) ? $r['modules'] : [];
        $labels = array_map(static fn(string $k): string => \Gl\Auth\Modules::label($k), $mods);
        ?>
        <tr>
            <td>
                <a class="row-title" href="<?= e(manage_url('roles/edit/' . $r['id'])) ?>"><?= e((string) $r['name']) ?></a>
                <div class="muted small">
                    <code><?= e((string) $r['slug']) ?></code>
                    <?php if (!empty($r['isSystem'])): ?> · system<?php endif; ?>
                    <?php if ((string) ($r['description'] ?? '') !== ''): ?> · <?= e(\Gl\Support\Str::limit((string) $r['description'], 80)) ?><?php endif; ?>
                </div>
            </td>
            <td>
                <span class="muted small"><?= e(implode(', ', $labels)) ?></span>
            </td>
            <td><?= (int) ($r['userCount'] ?? 0) ?></td>
            <td class="actions">
                <a class="link" href="<?= e(manage_url('roles/edit/' . $r['id'])) ?>">Edit</a>
                <?php if (empty($r['isSystem'])): ?>
                    <form method="post" action="<?= e(manage_url('roles/delete/' . $r['id'])) ?>" class="inline" data-confirm="Delete role “<?= e((string) $r['name']) ?>”?"><?= $csrf ?><button class="link danger" type="submit">Delete</button></form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>
<?php endif; ?>
