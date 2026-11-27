<?php
/** @var array<int,array<string,mixed>> $items */
/** @var array<string,int> $counts */
$csrf = \Gl\Auth\Csrf::field();
?>
<div class="list-head">
    <p class="muted"><?= (int) $counts['visible'] ?> visible · <?= (int) $counts['hidden'] ?> hidden. Drag rows (or use ▲▼) to change the order shown on the website.</p>
    <a class="btn btn-primary btn-inline" href="<?= e(manage_url('rooms/new')) ?>">+ Add room</a>
</div>

<?php if ($items === []): ?>
    <div class="card empty">
        <h2>No rooms yet</h2>
        <p class="muted">Add a room or run <a href="<?= e(manage_url('import')) ?>">Import</a> to bring in the existing room cards.</p>
    </div>
<?php else: ?>
<div class="list-card">
<div class="table-wrap">
<table class="table" data-sortable data-reorder-url="<?= e(manage_url('rooms/reorder')) ?>">
    <thead><tr><th></th><th>Image</th><th>Room</th><th>Visible</th><th class="actions">Actions</th></tr></thead>
    <tbody>
    <?php foreach ($items as $i => $r): ?>
        <tr draggable="true" data-id="<?= e($r['id']) ?>">
            <td class="drag-handle" title="Drag to reorder">☰</td>
            <td class="thumb-cell"><img src="<?= e(image_url((string) $r['mainImage'])) ?>" alt=""></td>
            <td>
                <a class="row-title" href="<?= e(manage_url('rooms/edit/' . $r['id'])) ?>"><?= e($r['name']) ?></a>
                <div class="muted small"><?= e(\Gl\Support\Str::limit((string) $r['description'], 90)) ?></div>
            </td>
            <td>
                <form method="post" action="<?= e(manage_url('rooms/visibility/' . $r['id'])) ?>">
                    <?= $csrf ?>
                    <input type="hidden" name="visible" value="<?= !empty($r['isVisible']) ? '0' : '1' ?>">
                    <button class="pill pill-<?= !empty($r['isVisible']) ? 'published' : 'draft' ?> as-btn" type="submit" title="Toggle visibility">
                        <?= !empty($r['isVisible']) ? 'Visible' : 'Hidden' ?>
                    </button>
                </form>
            </td>
            <td class="actions">
                <form method="post" action="<?= e(manage_url('rooms/move/' . $r['id'])) ?>" class="inline"><?= $csrf ?><input type="hidden" name="dir" value="up"><button class="link" type="submit" aria-label="Move up" <?= $i === 0 ? 'disabled' : '' ?>>▲</button></form>
                <form method="post" action="<?= e(manage_url('rooms/move/' . $r['id'])) ?>" class="inline"><?= $csrf ?><input type="hidden" name="dir" value="down"><button class="link" type="submit" aria-label="Move down" <?= $i === count($items) - 1 ? 'disabled' : '' ?>>▼</button></form>
                <a class="link" href="<?= e(manage_url('rooms/edit/' . $r['id'])) ?>">Edit</a>
                <form method="post" action="<?= e(manage_url('rooms/delete/' . $r['id'])) ?>" class="inline" data-confirm="Delete “<?= e($r['name']) ?>”?"><?= $csrf ?><button class="link danger" type="submit">Delete</button></form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>
<p class="muted small" data-reorder-status></p>
<?php endif; ?>
