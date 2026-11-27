<?php
/** @var list<array{id:string,img:string,title:string,category:string}> $items */
/** @var array<string,string> $categories */
/** @var array<string,string> $errors */
use Gl\Site\ContentFacade;
?>
<div class="card" style="margin-bottom: 24px;">
    <h2>Gallery Management</h2>
    <p class="muted">Upload photos to the public gallery, assign categories, and remove existing photos.</p>
</div>

<div class="form-grid">
    <div class="col-main">
        <div class="card">
            <h2>Add New Photo to Gallery</h2>
            <form method="post" action="<?= e(manage_url('gallery-cms')) ?>" enctype="multipart/form-data">
                <?= \Gl\Auth\Csrf::field() ?>
                
                <div class="two-col">
                    <div>
                        <label for="title">Photo Title / Caption <span class="req">*</span></label>
                        <input id="title" name="title" type="text" placeholder="e.g. Deluxe Room Balcony" required>
                    </div>
                    <div>
                        <label for="category">Category <span class="req">*</span></label>
                        <select id="category" name="category" required>
                            <?php foreach ($categories as $catKey => $catLabel): ?>
                                <option value="<?= e($catKey) ?>"><?= e($catLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <label for="img">Select Image File <span class="req">*</span></label>
                <input id="img" name="img" type="file" accept="image/*" required>
                <?= field_error($errors, 'file') ?>
                <small class="muted" style="display:block; margin-bottom: 16px;">Supported: JPG, PNG, WEBP (Max 5MB).</small>

                <button class="btn btn-primary" type="submit">Upload Photo</button>
            </form>
        </div>

        <div class="card" style="margin-top: 24px;">
            <h2>Current Gallery Photos (<?= count($items) ?>)</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 16px; margin-top: 16px;">
                <?php foreach ($items as $item): ?>
                    <div style="border: 1px solid rgba(229, 185, 76, 0.28); border-radius: 12px; overflow: hidden; background: #1C1C1C; box-shadow: 0 4px 14px rgba(0,0,0,0.3); display: flex; flex-direction: column;">
                        <div style="height: 130px; overflow: hidden; background: #181818;">
                            <img src="/<?= ltrim(e(ContentFacade::imageUrl($item['img'])), '/') ?>" alt="<?= e($item['title']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div style="padding: 12px; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <strong style="display: block; font-size: 13.5px; line-height: 1.3; margin-bottom: 6px; color: #FFFFFF;"><?= e($item['title']) ?></strong>
                                <span style="display: inline-block; font-size: 11px; background: #252219; color: #E5B94C; border: 1px solid rgba(229, 185, 76, 0.4); padding: 2px 8px; border-radius: 4px; font-weight: 600;">
                                    <?= e($categories[$item['category']] ?? $item['category']) ?>
                                </span>
                            </div>
                            <div style="margin-top: 12px; text-align: right;">
                                <form method="post" action="<?= e(manage_url('gallery-cms')) ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this photo from the gallery?');">
                                    <?= \Gl\Auth\Csrf::field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                    <button type="submit" style="background: none; border: none; padding: 0; color: #e53e3e; font-size: 12px; cursor: pointer; font-weight: 500; text-decoration: underline;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-side">
        <div class="card">
            <h3>Gallery Categories</h3>
            <p class="muted small">Categories correspond directly to the filter tabs on the live gallery page:</p>
            <ul style="padding-left: 18px; margin-top: 8px; font-size: 13px;">
                <li><strong>Resort</strong> (hotel)</li>
                <li><strong>Room</strong> (room)</li>
                <li><strong>Restaurant</strong> (resturant)</li>
                <li><strong>Pool</strong> (pool)</li>
                <li><strong>Spa</strong> (spa)</li>
                <li><strong>Theater Hall</strong> (theater)</li>
            </ul>
            <a class="btn btn-secondary" href="<?= e(site_url('gallery')) ?>" target="_blank" rel="noopener" style="display: block; text-align: center; margin-top: 16px;">View Live Gallery</a>
        </div>
    </div>
</div>
