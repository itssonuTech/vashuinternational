<?php
/** @var array<int, array<string, mixed>> $testimonials */
?>
<div class="card" style="margin-bottom: 24px;">
    <h2>Guest Reviews & Testimonials Management</h2>
    <p class="muted">Manage the guest testimonials displayed on the homepage review slider (100% connected to MySQL).</p>
</div>

<div class="form-grid">
    <div class="col-main">
        <div class="card" style="margin-bottom: 24px;">
            <h3>Active Guest Reviews (<?= count($testimonials) ?>)</h3>
            <div style="display: flex; flex-direction: column; gap: 16px; margin-top: 16px;">
                <?php foreach ($testimonials as $t): ?>
                    <form method="post" action="<?= e(manage_url('testimonials')) ?>" style="border: 1px solid rgba(229, 185, 76, 0.28); border-radius: 12px; padding: 18px; background: #1C1C1C; display: flex; gap: 16px; align-items: flex-start;">
                        <?= \Gl\Auth\Csrf::field() ?>
                        <input type="hidden" name="form_action" value="update">
                        <input type="hidden" name="testimonial_id" value="<?= (int)$t['id'] ?>">
                        
                        <div style="width: 72px; height: 72px; flex-shrink: 0; border-radius: 50%; overflow: hidden; border: 2px solid #E5B94C; background: #222;">
                            <img src="/<?= ltrim(e($t['avatar_url']), '/') ?>" alt="<?= e($t['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>

                        <div style="flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div>
                                <label style="font-size: 11px;">Guest Name</label>
                                <input type="text" name="name" value="<?= e($t['name']) ?>" required style="padding: 8px; font-size: 13px;">
                            </div>
                            <div>
                                <label style="font-size: 11px;">Designation / Tag</label>
                                <input type="text" name="designation" value="<?= e($t['designation']) ?>" style="padding: 8px; font-size: 13px;">
                            </div>
                            <div style="grid-column: span 2;">
                                <label style="font-size: 11px;">Photo Path</label>
                                <input type="text" name="avatar_url" value="<?= e($t['avatar_url']) ?>" required style="padding: 8px; font-size: 13px;">
                            </div>
                            <div style="grid-column: span 2;">
                                <label style="font-size: 11px;">Review Text</label>
                                <textarea name="review_text" rows="3" required style="padding: 8px; font-size: 13px;"><?= e($t['review_text']) ?></textarea>
                            </div>
                            <div>
                                <label style="font-size: 11px;">Rating (1-5)</label>
                                <input type="number" name="rating" min="1" max="5" value="<?= (int)($t['rating'] ?? 5) ?>" style="padding: 8px; font-size: 13px; width: 80px;">
                            </div>
                            <div>
                                <label style="font-size: 11px;">Sort Order</label>
                                <input type="number" name="sort_order" value="<?= (int)($t['sort_order'] ?? 10) ?>" style="padding: 8px; font-size: 13px; width: 80px;">
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 8px; padding-top: 18px;">
                            <button type="submit" class="btn btn-sm btn-primary" style="padding: 8px 16px; font-size: 12px; border-radius: 8px;">Save</button>
                            <button type="button" onclick="if(confirm('Delete review by <?= addslashes(e($t['name'])) ?>?')){ this.form.form_action.value='delete'; this.form.submit(); }" class="btn btn-sm btn-danger" style="background:#dc3545; color:#fff; border:none; padding: 8px 16px; font-size: 12px; border-radius: 8px;">Delete</button>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-side">
        <div class="card">
            <h3>Add New Testimonial</h3>
            <form method="post" action="<?= e(manage_url('testimonials')) ?>">
                <?= \Gl\Auth\Csrf::field() ?>
                <input type="hidden" name="form_action" value="add">
                
                <label for="new_name">Guest Name *</label>
                <input id="new_name" name="name" type="text" placeholder="e.g. Ramesh Kumar" required>

                <label for="new_tag">Designation / Tag</label>
                <input id="new_tag" name="designation" type="text" placeholder="e.g. Family Traveler">

                <label for="new_avatar">Avatar Photo Path *</label>
                <input id="new_avatar" name="avatar_url" type="text" value="assets/images/testimonials/rahul.jpg" required>

                <label for="new_review">Review Quote *</label>
                <textarea id="new_review" name="review_text" rows="4" placeholder="Enter guest review..." required></textarea>

                <label for="new_rating">Rating (Stars)</label>
                <input id="new_rating" name="rating" type="number" min="1" max="5" value="5">

                <label for="new_order">Sort Order</label>
                <input id="new_order" name="sort_order" type="number" value="70">

                <button type="submit" class="btn btn-primary" style="margin-top: 14px; width: 100%;">Add Testimonial</button>
            </form>
        </div>
    </div>
</div>
