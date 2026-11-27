<?php
/** @var array<string,mixed>|null $room */
/** @var array<string,string> $errors */
$r = $room ?? [];
$v = static fn(string $k, string $d = ''): string => e((string) ($r[$k] ?? $d));
$isEdit = !empty($r['id']);
$img = (string) ($r['mainImage'] ?? '');
$visible = $room === null ? true : !empty($r['isVisible']);
?>
<form method="post" action="<?= e(manage_url('rooms/save')) ?>" class="form-grid" id="room-form">
    <?= \Gl\Auth\Csrf::field() ?>
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $v('id') ?>"><?php endif; ?>
    <?php if (isset($errors['_'])): ?><div class="alert alert-error span-2"><?= e($errors['_']) ?></div><?php endif; ?>

    <div class="col-main">
        <div class="card">
            <h2>Room details</h2>

            <label>Main image <span class="req">*</span></label>
            <div class="image-field" data-image-field data-folder="rooms">
                <input type="hidden" name="mainImage" value="<?= e($img) ?>" data-image-input>
                <div class="image-preview image-preview-hero" data-image-preview>
                    <?php if ($img !== ''): ?><img src="<?= e(image_url($img)) ?>" alt=""><?php else: ?><span class="muted">No image selected</span><?php endif; ?>
                </div>
                <div class="btn-row">
                    <button type="button" class="btn btn-primary btn-inline" data-pick-image>Choose / upload</button>
                    <button type="button" class="btn btn-ghost-dark" data-clear-image>Remove</button>
                </div>
            </div>
            <?= field_error($errors, 'mainImage') ?>
            <p class="muted small image-hint">Shown on the homepage and /room/ cards. Alt text is generated from the room name.</p>

            <label for="name">Room name <span class="req">*</span></label>
            <input id="name" name="name" type="text" required maxlength="120" value="<?= $v('name') ?>">
            <?= field_error($errors, 'name') ?>

            <label for="description">Description <span class="req">*</span> <small class="muted">(card text, 10–400 chars)</small></label>
            <textarea id="description" name="description" rows="5" maxlength="400" required><?= $v('description') ?></textarea>
            <?= field_error($errors, 'description') ?>
        </div>
    </div>

    <div class="col-side">
        <div class="card">
            <h2>Display</h2>
            <label class="check"><input type="checkbox" name="isVisible" value="1" <?= $visible ? 'checked' : '' ?>> Visible on the website</label>
            <p class="muted small">Order is set on the Rooms list (drag or ▲▼).</p>
            <div class="btn-row">
                <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Save changes' : 'Create room' ?></button>
            </div>
            <a class="link back-link" href="<?= e(manage_url('rooms')) ?>">← Back to rooms</a>
        </div>

        <?php if ($isEdit): ?>
        <div class="card card-danger">
            <h2>Delete</h2>
            <p class="muted small">Remove this room from the website. This cannot be undone.</p>
            <button class="btn btn-danger" type="submit" form="delete-room-form">Delete room</button>
        </div>
        <?php endif; ?>
    </div>
</form>
<?php if ($isEdit): ?>
<form id="delete-room-form" method="post" action="<?= e(manage_url('rooms/delete/' . $r['id'])) ?>" data-confirm="Delete this room permanently?">
    <?= \Gl\Auth\Csrf::field() ?>
</form>
<?php endif; ?>
