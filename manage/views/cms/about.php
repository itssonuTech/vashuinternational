<?php
/** @var array<string,mixed> $values */
/** @var array<string,string> $errors */
$v = static fn(string $k): string => e((string) ($values[$k] ?? ''));
use Gl\Site\ContentFacade;
?>
<div class="card" style="margin-bottom: 24px;">
    <h2>About Page Management</h2>
    <p class="muted">Manage the top banner, background story, and vision text on the About page.</p>
</div>

<form method="post" action="<?= e(manage_url('about-cms')) ?>" enctype="multipart/form-data" class="form-grid">
    <?= \Gl\Auth\Csrf::field() ?>
    <div class="col-main">
        <div class="card">
            <h2>About Page Banner</h2>
            
            <label>Current Banner Image</label>
            <?php if (!empty($values['bannerImg'])): ?>
                <div style="margin-bottom: 12px;">
                    <img src="<?= e(ContentFacade::imageUrl($values['bannerImg'])) ?>" alt="About Banner" style="max-width: 320px; height: auto; border-radius: 8px; border: 1px solid #ddd;">
                </div>
            <?php endif; ?>
            <label for="bannerImg">Upload New Banner Image</label>
            <input id="bannerImg" name="bannerImg" type="file" accept="image/*">
            <small class="muted">Recommended: 1920x600px. JPG, PNG or WEBP.</small>

            <label for="bannerTitle" style="margin-top: 16px;">Banner Page Title</label>
            <input id="bannerTitle" name="bannerTitle" type="text" value="<?= $v('bannerTitle') ?>">

            <h2 style="margin-top: 24px;">Story & Heritage</h2>
            <label for="story1">Story Block 1</label>
            <textarea id="story1" name="story1" rows="3"><?= $v('story1') ?></textarea>

            <label for="story2">Story Block 2</label>
            <textarea id="story2" name="story2" rows="3"><?= $v('story2') ?></textarea>

            <h2 style="margin-top: 24px;">Vision & Mission</h2>
            <label for="visionTitle">Vision Heading</label>
            <input id="visionTitle" name="visionTitle" type="text" value="<?= $v('visionTitle') ?>">

            <label for="visionText">Vision Statement</label>
            <textarea id="visionText" name="visionText" rows="4"><?= $v('visionText') ?></textarea>

            <button class="btn btn-primary" type="submit" style="margin-top: 24px;">Save About Page Changes</button>
        </div>
    </div>
    <div class="col-side">
        <div class="card">
            <h3>Quick Actions</h3>
            <p class="muted small">Changes will immediately reflect on <code>/about</code> without altering page layout.</p>
            <a class="btn btn-secondary" href="<?= e(site_url('about')) ?>" target="_blank" rel="noopener" style="display: block; text-align: center; margin-top: 12px;">View Live About Page</a>
        </div>
    </div>
</form>
