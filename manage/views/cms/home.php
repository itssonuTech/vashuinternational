<?php
/** @var array<string,mixed> $values */
/** @var array<string,string> $errors */
$v = static fn(string $k): string => e((string) ($values[$k] ?? ''));
use Gl\Site\ContentFacade;
?>
<div class="card" style="margin-bottom: 24px;">
    <h2>Home Page Management</h2>
    <p class="muted">Manage the hero banner, video player, and the About teaser section shown on the homepage.</p>
</div>

<form method="post" action="<?= e(manage_url('home-cms')) ?>" enctype="multipart/form-data" class="form-grid">
    <?= \Gl\Auth\Csrf::field() ?>
    <div class="col-main">
        <div class="card">
            <h2>Hero Banner & Video</h2>
            
            <label for="heroMode">Hero Mode</label>
            <select id="heroMode" name="heroMode" class="form-control" style="margin-bottom: 16px;">
                <option value="vimeo" <?= $values['heroMode'] === 'vimeo' ? 'selected' : '' ?>>Vimeo Background Video</option>
                <option value="banner" <?= $values['heroMode'] === 'banner' ? 'selected' : '' ?>>Static Hero Image Banner</option>
            </select>

            <div id="vimeoSection" style="margin-bottom: 20px;">
                <label for="vimeoId">Vimeo Video ID</label>
                <input id="vimeoId" name="vimeoId" type="text" value="<?= $v('vimeoId') ?>" placeholder="e.g. 1206030231">
                <small class="muted">Currently playing video on the homepage hero section.</small>
            </div>

            <label>Current Hero Banner Image</label>
            <?php if (!empty($values['heroBanner'])): ?>
                <div style="margin-bottom: 12px;">
                    <img src="<?= e(ContentFacade::imageUrl($values['heroBanner'])) ?>" alt="Hero Banner" style="max-width: 320px; height: auto; border-radius: 8px; border: 1px solid #ddd;">
                </div>
            <?php endif; ?>
            <label for="heroBanner">Upload New Hero Banner Image</label>
            <input id="heroBanner" name="heroBanner" type="file" accept="image/*">
            <small class="muted">Recommended: 1920x800px. JPG, PNG or WEBP.</small>

            <h2 style="margin-top: 24px;">Homepage About Teaser Section</h2>
            <div class="two-col">
                <div>
                    <label for="aboutSubtitle">Subtitle</label>
                    <input id="aboutSubtitle" name="aboutSubtitle" type="text" value="<?= $v('aboutSubtitle') ?>">
                </div>
                <div>
                    <label for="aboutTitle">Main Title</label>
                    <textarea id="aboutTitle" name="aboutTitle" rows="2"><?= $v('aboutTitle') ?></textarea>
                </div>
            </div>

            <label for="aboutP1">Paragraph 1</label>
            <textarea id="aboutP1" name="aboutP1" rows="3"><?= $v('aboutP1') ?></textarea>

            <label for="aboutP2">Paragraph 2</label>
            <textarea id="aboutP2" name="aboutP2" rows="3"><?= $v('aboutP2') ?></textarea>

            <h3 style="margin-top: 20px;">Teaser Showcase Images</h3>
            <div class="three-col" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                <div>
                    <label>Image 1 (Front View)</label>
                    <?php if (!empty($values['aboutImg1'])): ?>
                        <div style="margin-bottom: 8px;"><img src="<?= e(ContentFacade::imageUrl($values['aboutImg1'])) ?>" style="max-width: 100%; border-radius: 6px;"></div>
                    <?php endif; ?>
                    <input name="aboutImg1" type="file" accept="image/*">
                </div>
                <div>
                    <label>Image 2 (Middle View)</label>
                    <?php if (!empty($values['aboutImg2'])): ?>
                        <div style="margin-bottom: 8px;"><img src="<?= e(ContentFacade::imageUrl($values['aboutImg2'])) ?>" style="max-width: 100%; border-radius: 6px;"></div>
                    <?php endif; ?>
                    <input name="aboutImg2" type="file" accept="image/*">
                </div>
                <div>
                    <label>Image 3 (Hall View)</label>
                    <?php if (!empty($values['aboutImg3'])): ?>
                        <div style="margin-bottom: 8px;"><img src="<?= e(ContentFacade::imageUrl($values['aboutImg3'])) ?>" style="max-width: 100%; border-radius: 6px;"></div>
                    <?php endif; ?>
                    <input name="aboutImg3" type="file" accept="image/*">
                </div>
            </div>

            <h2 style="margin-top: 24px;">Facilities Intro</h2>
            <div class="two-col">
                <div>
                    <label for="facilitiesSubtitle">Facilities Subtitle</label>
                    <input id="facilitiesSubtitle" name="facilitiesSubtitle" type="text" value="<?= $v('facilitiesSubtitle') ?>">
                </div>
                <div>
                    <label for="facilitiesTitle">Facilities Title</label>
                    <input id="facilitiesTitle" name="facilitiesTitle" type="text" value="<?= $v('facilitiesTitle') ?>">
                </div>
            </div>
            <label for="facilitiesDesc">Facilities Description</label>
            <textarea id="facilitiesDesc" name="facilitiesDesc" rows="2"><?= $v('facilitiesDesc') ?></textarea>

            <button class="btn btn-primary" type="submit" style="margin-top: 24px;">Save Home Page Changes</button>
        </div>
    </div>
    <div class="col-side">
        <div class="card">
            <h3>Quick Actions</h3>
            <p class="muted small">Changes will immediately reflect on the live website homepage without altering styling or layouts.</p>
            <a class="btn btn-secondary" href="<?= e(site_url('')) ?>" target="_blank" rel="noopener" style="display: block; text-align: center; margin-top: 12px;">View Live Homepage</a>
        </div>
    </div>
</form>
