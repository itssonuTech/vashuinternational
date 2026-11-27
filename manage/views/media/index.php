<?php
/** @var array<int,array<string,mixed>> $items */
/** @var string $folder */
/** @var array<string,mixed>|null $selected */
/** @var bool $gd */
$csrf = \Gl\Auth\Csrf::field();
$folders = [
    '' => 'All',
    'rooms' => 'Rooms',
    'slider' => 'Hero Slider',
    'gallery' => 'Gallery',
    'events' => 'Events & Weddings',
    'banners' => 'Banners',
    'testimonials' => 'Testimonials',
    'site' => 'Site Assets'
];
?>
<div class="toolbar" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:24px; padding:18px 20px; background:#161616; border:1px solid rgba(229,185,76,0.28); border-radius:10px;">
    <div class="filters" style="display:flex; flex-wrap:wrap; gap:8px;">
        <?php foreach ($folders as $key => $label): ?>
            <a class="chip <?= $folder === $key ? 'active' : '' ?>" href="<?= e(manage_url('media' . ($key ? '?folder=' . $key : ''))) ?>" style="<?= $folder === $key ? 'background:#E5B94C !important; color:#0D0D0D !important; font-weight:700;' : 'background:#1C1C1C; color:#CFCFCF; border:1px solid rgba(229,185,76,0.25);' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </div>
    <form method="post" action="<?= e(manage_url('media/upload')) ?>" enctype="multipart/form-data" class="upload-form" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <?= $csrf ?>
        <select name="folder" style="background:#0F0F0F; color:#FFFFFF; border:1px solid rgba(229,185,76,0.4); border-radius:6px; padding:8px 14px; font-size:14px;">
            <option value="rooms">Rooms</option>
            <option value="slider">Hero Slider</option>
            <option value="gallery">Gallery</option>
            <option value="events">Events & Weddings</option>
            <option value="banners">Banners</option>
            <option value="testimonials">Testimonials</option>
            <option value="site">Site Assets</option>
        </select>
        <input type="file" name="file[]" accept="image/jpeg,image/png,image/webp" multiple required style="background:#0F0F0F; color:#FFFFFF; border:1px solid rgba(229,185,76,0.3); border-radius:6px; padding:6px 10px; font-size:13px;">
        <button class="btn btn-primary btn-inline" type="submit" style="background:#E5B94C; color:#0D0D0D; font-weight:700; border:none; padding:8px 18px; border-radius:6px; cursor:pointer;">Upload</button>
    </form>
</div>
<?php if (!$gd): ?><p class="muted small" style="color:#A0A0A0; margin-bottom:16px;">GD is not enabled on this server: images are stored as uploaded (max 5 MB, 4000px). Resize before uploading for best performance.</p><?php endif; ?>

<div class="media-layout">
    <div>
        <?php if ($items === []): ?>
            <div class="card empty" style="background:#161616; border:1px solid rgba(229,185,76,0.28); border-radius:10px; padding:40px; text-align:center;"><h2 style="color:#FFFFFF; margin-bottom:8px;">No images in this category</h2><p class="muted" style="color:#A0A0A0;">Upload JPEG, PNG or WebP files (max 5 MB).</p></div>
        <?php else: ?>
            <div class="media-grid">
                <?php foreach ($items as $m): 
                    $src = (string) ($m['thumbPath'] ?: $m['path']);
                    $resolvedSrc = str_starts_with($src, 'http') ? $src : '/' . ltrim($src, '/');
                ?>
                    <a class="media-tile <?= $selected && $selected['id'] === $m['id'] ? 'active' : '' ?>" href="<?= e(manage_url('media?' . ($folder ? 'folder=' . $folder . '&' : '') . 'view=' . $m['id'])) ?>" style="background:#161616; border:1px solid <?= $selected && $selected['id'] === $m['id'] ? '#E5B94C' : 'rgba(229,185,76,0.28)' ?>; border-radius:8px; overflow:hidden; display:flex; flex-direction:column; text-decoration:none; transition:all 0.2s ease;">
                        <div style="width:100%; height:130px; background:#0B0B0B; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                            <img src="<?= e($resolvedSrc) ?>" alt="<?= e((string) $m['alt']) ?>" loading="lazy" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <div style="padding:10px 12px; display:flex; flex-direction:column; gap:4px;">
                            <span class="media-title" style="color:#FFFFFF; font-weight:600; font-size:13px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; display:block;" title="<?= e((string) ($m['alt'] ?: $m['originalName'] ?: basename($m['path']))) ?>"><?= e((string) ($m['alt'] ?: $m['originalName'] ?: basename($m['path']))) ?></span>
                            <span class="media-meta" style="color:#D4D4D4; font-size:12px;"><?= e(ucwords(str_replace('_', ' ', (string) $m['folder']))) ?> · <?= e(format_bytes((int) $m['bytes'])) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($selected): 
        $selSrc = (string) $selected['path'];
        $resolvedSelSrc = str_starts_with($selSrc, 'http') ? $selSrc : '/' . ltrim($selSrc, '/');
    ?>
    <aside class="card media-detail" style="background:#161616; border:1px solid rgba(229,185,76,0.35); border-radius:10px; padding:22px; color:#EAEAEA;">
        <div style="width:100%; max-height:220px; background:#0A0A0A; border-radius:6px; overflow:hidden; margin-bottom:16px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(229,185,76,0.2);">
            <img src="<?= e($resolvedSelSrc) ?>" alt="<?= e((string) $selected['alt']) ?>" style="max-width:100%; max-height:220px; object-fit:contain;">
        </div>
        <dl style="margin-bottom:20px;">
            <dt style="color:#E5B94C; font-weight:600; font-size:12.5px; margin-top:8px;">Path</dt><dd style="margin:2px 0 8px 0;"><code style="background:#0F0F0F; color:#E5B94C; padding:3px 6px; border-radius:4px; font-size:12px; word-break:break-all;"><?= e((string) $selected['path']) ?></code></dd>
            <dt style="color:#E5B94C; font-weight:600; font-size:12.5px;">Size & Format</dt><dd style="color:#D4D4D4; font-size:13px; margin:2px 0 8px 0;"><?= (int) $selected['width'] ?>×<?= (int) $selected['height'] ?> · <?= e(format_bytes((int) $selected['bytes'])) ?> · <?= e((string) $selected['mime']) ?></dd>
            <dt style="color:#E5B94C; font-weight:600; font-size:12.5px;">Category</dt><dd style="color:#FFFFFF; font-size:13px; font-weight:600; margin:2px 0 8px 0;"><?= e(ucwords(str_replace('_', ' ', (string) $selected['folder']))) ?></dd>
            <dt style="color:#E5B94C; font-weight:600; font-size:12.5px;">Referenced In</dt>
            <dd style="margin:2px 0 12px 0;">
                <?php if ($selected['references'] === []): ?><span class="muted" style="color:#A0A0A0; font-size:13px;">Not linked to specific room record</span>
                <?php else: ?>
                    <ul class="plain" style="padding-left:0; list-style:none; margin:0;">
                    <?php foreach ($selected['references'] as $ref): ?>
                        <li><a href="<?= e(manage_url('rooms/edit/' . $ref['id'])) ?>" style="color:#E5B94C; text-decoration:underline; font-size:13px;"><?= e(ucfirst($ref['type'])) ?>: <?= e($ref['label']) ?></a></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </dd>
        </dl>

        <form method="post" action="<?= e(manage_url('media/alt/' . $selected['id'])) ?>" style="margin-bottom:16px;">
            <?= $csrf ?>
            <label for="alt" style="color:#E5B94C; font-weight:600; font-size:13px; display:block; margin-bottom:6px;">Alt Title / Caption</label>
            <div style="display:flex; gap:8px;">
                <input id="alt" name="alt" type="text" maxlength="255" value="<?= e((string) $selected['alt']) ?>" style="background:#0F0F0F; color:#FFFFFF; border:1px solid rgba(229,185,76,0.35); border-radius:6px; padding:7px 10px; flex:1; font-size:13px;">
                <button class="btn btn-secondary btn-inline" type="submit" style="background:#1F1F1F; color:#E5B94C; border:1px solid rgba(229,185,76,0.4); border-radius:6px; padding:7px 14px; font-weight:600; cursor:pointer;">Save</button>
            </div>
        </form>

        <form method="post" action="<?= e(manage_url('media/replace/' . $selected['id'])) ?>" enctype="multipart/form-data" style="margin-bottom:16px;">
            <?= $csrf ?>
            <label style="color:#E5B94C; font-weight:600; font-size:13px; display:block; margin-bottom:4px;">Replace File <small class="muted" style="color:#A0A0A0; font-weight:normal;">(keeps current path)</small></label>
            <div style="display:flex; gap:8px; align-items:center;">
                <input type="file" name="file" accept="<?= e((string) $selected['mime']) ?>" required style="background:#0F0F0F; color:#FFFFFF; border:1px solid rgba(229,185,76,0.3); border-radius:6px; padding:5px 8px; font-size:12px; flex:1;">
                <button class="btn btn-secondary btn-inline" type="submit" style="background:#1F1F1F; color:#E5B94C; border:1px solid rgba(229,185,76,0.4); border-radius:6px; padding:7px 14px; font-weight:600; cursor:pointer;">Replace</button>
            </div>
        </form>

        <form method="post" action="<?= e(manage_url('media/delete/' . $selected['id'])) ?>" data-confirm="Delete this image file?">
            <?= $csrf ?>
            <button class="btn btn-danger btn-inline" type="submit" style="background:#8B0000; color:#FFFFFF; border:1px solid #FF4D4D; border-radius:6px; padding:8px 16px; font-weight:600; cursor:pointer;" <?= $selected['references'] !== [] ? 'disabled title="Still referenced"' : '' ?>>Delete Media</button>
            <?php if ($selected['references'] !== []): ?><p class="muted small" style="color:#FF7B7B; margin-top:6px; font-size:12px;">Remove it from the rooms above before deleting.</p><?php endif; ?>
        </form>
    </aside>
    <?php endif; ?>
</div>
