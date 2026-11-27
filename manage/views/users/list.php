<?php
/** @var array<int, array<string, mixed>> $items */
use Gl\Auth\Modules;

$csrf = \Gl\Auth\Csrf::field();
$me = (string) (($user['id'] ?? '') ?: '');
?>
<div class="list-head">
    <p class="muted"><?= count($items) ?> account<?= count($items) === 1 ? '' : 's' ?>. Each person only sees the modules you turn on.</p>
    <a class="btn btn-primary btn-inline" href="<?= e(manage_url('users/new')) ?>">+ Add user</a>
</div>

<?php if ($items === []): ?>
    <div class="card empty">
        <h2>No users yet</h2>
        <p class="muted">Add an account and assign a role.</p>
    </div>
<?php else: ?>
<div class="list-card">
<div class="table-wrap">
<table class="table">
    <thead><tr><th>User</th><th>Role</th><th>Modules</th><th>Status</th><th class="actions">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($items as $u): ?>
        <tr>
            <td>
                <a class="row-title" href="<?= e(manage_url('users/edit/' . $u['id'])) ?>"><?= e((string) $u['name']) ?></a>
                <div class="muted small"><?= e((string) $u['email']) ?></div>
            </td>
            <td><?= e((string) ($u['roleName'] ?? $u['role'] ?? '')) ?></td>
            <td>
                <?php
                $mods = is_array($u['modules'] ?? null) ? array_values($u['modules']) : [];
                $shown = array_slice($mods, 0, 3);
                $more = count($mods) - count($shown);
                ?>
                <div class="mod-pills">
                    <?php foreach ($shown as $key): ?>
                        <span class="mod-pill"><?= e(Modules::label((string) $key)) ?></span>
                    <?php endforeach; ?>
                    <?php if ($more > 0): ?>
                        <span class="mod-pill more">+<?= (int) $more ?></span>
                    <?php endif; ?>
                    <?php if ($mods === []): ?>
                        <span class="muted small">None</span>
                    <?php endif; ?>
                </div>
            </td>
            <td>
                <?php
                $targetRole = (string) ($u['role'] ?? '');
                $targetIsSuper = in_array($targetRole, ['super_admin', 'owner'], true);
                $actorRole = (string) ($user['role'] ?? '');
                $actorIsSuper = in_array($actorRole, ['super_admin', 'owner'], true);
                $canManageThisUser = $actorIsSuper || !$targetIsSuper;
                ?>
                <?php if ($canManageThisUser && $u['id'] !== $me): ?>
                <form method="post" action="<?= e(manage_url('users/visibility/' . $u['id'])) ?>">
                    <?= $csrf ?>
                    <input type="hidden" name="visible" value="<?= !empty($u['isActive']) ? '0' : '1' ?>">
                    <button class="pill pill-<?= !empty($u['isActive']) ? 'published' : 'draft' ?> as-btn" type="submit" title="Toggle active">
                        <?= !empty($u['isActive']) ? 'Active' : 'Disabled' ?>
                    </button>
                </form>
                <?php else: ?>
                    <span class="pill pill-<?= !empty($u['isActive']) ? 'published' : 'draft' ?>">
                        <?= !empty($u['isActive']) ? 'Active' : 'Disabled' ?>
                    </span>
                <?php endif; ?>
            </td>
            <td class="actions">
                <?php if ($canManageThisUser): ?>
                    <a class="link" href="<?= e(manage_url('users/edit/' . $u['id'])) ?>">Edit</a>
                    <?php if ($u['id'] !== $me): ?>
                        <form method="post" action="<?= e(manage_url('users/delete/' . $u['id'])) ?>" class="inline" data-confirm="Delete user “<?= e((string) $u['name']) ?>”?"><?= $csrf ?><button class="link danger" type="submit">Delete</button></form>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="muted small">Protected</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>
<?php endif; ?>
