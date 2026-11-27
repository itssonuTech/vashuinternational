<?php
/** @var array<int, array<string, mixed>> $slides */
?>
<div class="card" style="margin-bottom: 24px;">
    <h2>Bihar Tourist Places Slider Management</h2>
    <p class="muted">Add, edit, or remove the tourist and historical places carousel showcased on the Homepage Hero Section.</p>
</div>

<div class="form-grid">
    <div class="col-main">
        <div class="card" style="margin-bottom: 24px;">
            <h3>Current Slider Places (<?= count($slides) ?>)</h3>
            <div style="display: flex; flex-direction: column; gap: 16px; margin-top: 16px;">
                <?php foreach ($slides as $s): ?>
                    <form method="post" action="<?= e(manage_url('slider-cms')) ?>" style="border: 1px solid rgba(229, 185, 76, 0.28); border-radius: 12px; padding: 18px; background: #1C1C1C; display: flex; gap: 16px; align-items: center;">
                        <?= \Gl\Auth\Csrf::field() ?>
                        <input type="hidden" name="form_action" value="update">
                        <input type="hidden" name="slide_id" value="<?= e($s['id']) ?>">
                        
                        <div style="width: 140px; height: 95px; flex-shrink: 0; border-radius: 8px; overflow: hidden; background: #181818; border: 1px solid rgba(229, 185, 76, 0.35);">
                            <img src="<?= str_starts_with($s['image_url'], 'http') ? e($s['image_url']) : '/' . ltrim(e($s['image_url']), '/') ?>" alt="<?= e($s['place_name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>

                        <div style="flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div>
                                <label style="font-size: 11px;">Place Name</label>
                                <input type="text" name="place_name" value="<?= e($s['place_name']) ?>" required style="padding: 8px; font-size: 13px;">
                            </div>
                            <div>
                                <label style="font-size: 11px;">Location Tag</label>
                                <input type="text" name="location_tag" value="<?= e($s['location_tag']) ?>" required style="padding: 8px; font-size: 13px;">
                            </div>
                            <div style="grid-column: span 2;">
                                <label style="font-size: 11px;">Image URL / Local Path</label>
                                <input type="text" name="image_url" value="<?= e($s['image_url']) ?>" required style="padding: 8px; font-size: 13px;">
                            </div>
                            <div style="grid-column: span 2;">
                                <label style="font-size: 11px;">Short Description</label>
                                <input type="text" name="description" value="<?= e($s['description']) ?>" style="padding: 8px; font-size: 13px;">
                            </div>
                            <div>
                                <label style="font-size: 11px;">Sort Order</label>
                                <input type="number" name="sort_order" value="<?= e((string)$s['sort_order']) ?>" style="padding: 8px; font-size: 13px; width: 80px;">
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <button type="submit" class="btn btn-sm btn-primary" style="padding: 8px 16px; font-size: 12px; border-radius: 8px;">Save</button>
                            <button type="button" onclick="if(confirm('Delete slide?')){ this.form.form_action.value='delete'; this.form.submit(); }" class="btn btn-sm btn-danger" style="background:#dc3545; color:#fff; border:none; padding: 8px 16px; font-size: 12px; border-radius: 8px;">Delete</button>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-side">
        <div class="card">
            <h3>Add New Slide</h3>
            <form method="post" action="<?= e(manage_url('slider-cms')) ?>">
                <?= \Gl\Auth\Csrf::field() ?>
                <input type="hidden" name="form_action" value="add">
                
                <label for="new_place_name">Place Name *</label>
                <input id="new_place_name" name="place_name" type="text" placeholder="e.g. Mahabodhi Temple" required>

                <label for="new_location_tag">Location Tag *</label>
                <input id="new_location_tag" name="location_tag" type="text" placeholder="e.g. Bodh Gaya, Bihar" required>

                <label for="new_image_url">Image URL *</label>
                <input id="new_image_url" name="image_url" type="url" placeholder="https://..." required>

                <label for="new_desc">Short Description</label>
                <textarea id="new_desc" name="description" rows="3" placeholder="Brief info about the destination"></textarea>

                <label for="new_order">Sort Order</label>
                <input id="new_order" name="sort_order" type="number" value="50">

                <button type="submit" class="btn btn-primary" style="margin-top: 14px; width: 100%;">Add Place to Slider</button>
            </form>
        </div>
    </div>
</div>
