<?php
/** @var array<int,array<string,mixed>> $items */
/** @var string $folder */
/** @var array<string,mixed>|null $selected */
/** @var bool $gd */
$csrf = \Gl\Auth\Csrf::field();
$folders = ['' => 'All', 'blogs' => 'Blogs', 'rooms' => 'Rooms', 'site' => 'Site'];
?>
<div class="toolbar">
    <div class="filters">
        <?php foreach ($folders as $key => $label): ?>
            <a class="chip <?= $folder === $key ? 'active' : '' ?>" href="<?= e(manage_url('media' . ($key ? '?folder=' . $key : ''))) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
    <form method="post" action="<?= e(manage_url('media/upload')) ?>" enctype="multipart/form-data" class="upload-form">
        <?= $csrf ?>
        <select name="folder">
            <option value="blogs">Blogs</option>
            <option value="rooms">Rooms</option>
            <option value="site">Site</option>
        </select>
        <input type="file" name="file[]" accept="image/jpeg,image/png,image/webp" multiple required>
        <button class="btn btn-primary btn-inline" type="submit">Upload</button>
    </form>
</div>
<?php if (!$gd): ?><p class="muted small">GD is not enabled on this server: images are stored as uploaded (max 5 MB, 4000px). Resize before uploading for best performance.</p><?php endif; ?>

<div class="media-layout">
    <div>
        <?php if ($items === []): ?>
            <div class="card empty"><h2>No images yet</h2><p class="muted">Upload JPEG, PNG or WebP files (max 5 MB).</p></div>
        <?php else: ?>
            <div class="media-grid">
                <?php foreach ($items as $m): ?>
                    <a class="media-tile <?= $selected && $selected['id'] === $m['id'] ? 'active' : '' ?>" href="<?= e(manage_url('media?' . ($folder ? 'folder=' . $folder . '&' : '') . 'view=' . $m['id'])) ?>">
                        <img src="<?= e(image_url((string) ($m['thumbPath'] ?: $m['path']))) ?>" alt="<?= e((string) $m['alt']) ?>" loading="lazy">
                        <span class="media-meta"><?= e((string) $m['folder']) ?> · <?= e(format_bytes((int) $m['bytes'])) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($selected): ?>
    <aside class="card media-detail">
        <img src="<?= e(image_url((string) $selected['path'])) ?>" alt="<?= e((string) $selected['alt']) ?>">
        <dl>
            <dt>Path</dt><dd><code><?= e((string) $selected['path']) ?></code></dd>
            <dt>Size</dt><dd><?= (int) $selected['width'] ?>×<?= (int) $selected['height'] ?> · <?= e(format_bytes((int) $selected['bytes'])) ?> · <?= e((string) $selected['mime']) ?></dd>
            <dt>Uploaded</dt><dd><?= e(substr((string) $selected['createdAt'], 0, 16)) ?></dd>
            <dt>Used in</dt>
            <dd>
                <?php if ($selected['references'] === []): ?><span class="muted">Not referenced</span>
                <?php else: ?>
                    <ul class="plain">
                    <?php foreach ($selected['references'] as $ref): ?>
                        <li><a href="<?= e(manage_url(($ref['type'] === 'blog' ? 'blogs' : 'rooms') . '/edit/' . $ref['id'])) ?>"><?= e(ucfirst($ref['type'])) ?>: <?= e($ref['label']) ?></a></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </dd>
        </dl>

        <form method="post" action="<?= e(manage_url('media/alt/' . $selected['id'])) ?>">
            <?= $csrf ?>
            <label for="alt">Alt text</label>
            <input id="alt" name="alt" type="text" maxlength="255" value="<?= e((string) $selected['alt']) ?>">
            <button class="btn btn-secondary btn-inline" type="submit">Save alt</button>
        </form>

        <form method="post" action="<?= e(manage_url('media/replace/' . $selected['id'])) ?>" enctype="multipart/form-data">
            <?= $csrf ?>
            <label>Replace file <small class="muted">(same format; path stays the same)</small></label>
            <input type="file" name="file" accept="<?= e((string) $selected['mime']) ?>" required>
            <button class="btn btn-secondary btn-inline" type="submit">Replace</button>
        </form>

        <form method="post" action="<?= e(manage_url('media/delete/' . $selected['id'])) ?>" data-confirm="Delete this image file?">
            <?= $csrf ?>
            <button class="btn btn-danger btn-inline" type="submit" <?= $selected['references'] !== [] ? 'disabled title="Still referenced"' : '' ?>>Delete</button>
            <?php if ($selected['references'] !== []): ?><p class="muted small">Remove it from the posts/rooms above before deleting.</p><?php endif; ?>
        </form>
    </aside>
    <?php endif; ?>
</div>
