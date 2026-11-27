<?php
/** @var array<string,mixed> $values */
/** @var array<string,string> $errors */
$v = static fn(string $k): string => e((string) ($values[$k] ?? ''));
use Gl\Site\ContentFacade;
?>
<div class="card" style="margin-bottom: 24px;">
    <h2>Restaurant Management</h2>
    <p class="muted">Manage the banner, restaurant story ("The Woods"), and featured dining highlights.</p>
</div>

<form method="post" action="<?= e(manage_url('restaurant-cms')) ?>" enctype="multipart/form-data" class="form-grid">
    <?= \Gl\Auth\Csrf::field() ?>
    <div class="col-main">
        <div class="card">
            <h2>Restaurant Banner</h2>
            
            <label>Current Banner Image</label>
            <?php if (!empty($values['bannerImg'])): ?>
                <div style="margin-bottom: 12px;">
                    <img src="<?= e(ContentFacade::imageUrl($values['bannerImg'])) ?>" alt="Restaurant Banner" style="max-width: 320px; height: auto; border-radius: 8px; border: 1px solid #ddd;">
                </div>
            <?php endif; ?>
            <label for="bannerImg">Upload New Banner Image</label>
            <input id="bannerImg" name="bannerImg" type="file" accept="image/*">

            <h2 style="margin-top: 24px;">About Dining Section</h2>
            <label for="mainHeading">Main Heading</label>
            <input id="mainHeading" name="mainHeading" type="text" value="<?= $v('mainHeading') ?>">

            <label for="storyText">Restaurant Story & Description</label>
            <textarea id="storyText" name="storyText" rows="5"><?= $v('storyText') ?></textarea>

            <label>Section Featured Image</label>
            <?php if (!empty($values['aboutImg'])): ?>
                <div style="margin-bottom: 12px;">
                    <img src="<?= e(ContentFacade::imageUrl($values['aboutImg'])) ?>" alt="Restaurant Image" style="max-width: 240px; height: auto; border-radius: 8px;">
                </div>
            <?php endif; ?>
            <label for="aboutImg">Upload New Section Image</label>
            <input id="aboutImg" name="aboutImg" type="file" accept="image/*">

            <h2 style="margin-top: 24px;">Featured Dining Cards</h2>
            
            <!-- Card 1 -->
            <div style="border: 1px solid rgba(229, 185, 76, 0.28); border-radius: 10px; padding: 18px; margin-bottom: 18px; background: #1C1C1C;">
                <h4 style="color: #E5B94C; margin-top: 0;">Dining Card 1</h4>
                <div class="two-col">
                    <div>
                        <label for="feature1Title">Title</label>
                        <input id="feature1Title" name="feature1Title" type="text" value="<?= $v('feature1Title') ?>">
                    </div>
                    <div>
                        <label for="feature1Desc">Description</label>
                        <input id="feature1Desc" name="feature1Desc" type="text" value="<?= $v('feature1Desc') ?>">
                    </div>
                </div>
                <?php if (!empty($values['feature1Img'])): ?>
                    <div style="margin: 8px 0;"><img src="/<?= ltrim(e(ContentFacade::imageUrl($values['feature1Img'])), '/') ?>" style="max-width: 160px; border-radius: 6px; border: 1px solid rgba(229,185,76,0.3);"></div>
                <?php endif; ?>
                <input name="feature1Img" type="file" accept="image/*">
            </div>

            <!-- Card 2 -->
            <div style="border: 1px solid rgba(229, 185, 76, 0.28); border-radius: 10px; padding: 18px; margin-bottom: 18px; background: #1C1C1C;">
                <h4 style="color: #E5B94C; margin-top: 0;">Dining Card 2</h4>
                <div class="two-col">
                    <div>
                        <label for="feature2Title">Title</label>
                        <input id="feature2Title" name="feature2Title" type="text" value="<?= $v('feature2Title') ?>">
                    </div>
                    <div>
                        <label for="feature2Desc">Description</label>
                        <input id="feature2Desc" name="feature2Desc" type="text" value="<?= $v('feature2Desc') ?>">
                    </div>
                </div>
                <?php if (!empty($values['feature2Img'])): ?>
                    <div style="margin: 8px 0;"><img src="/<?= ltrim(e(ContentFacade::imageUrl($values['feature2Img'])), '/') ?>" style="max-width: 160px; border-radius: 6px; border: 1px solid rgba(229,185,76,0.3);"></div>
                <?php endif; ?>
                <input name="feature2Img" type="file" accept="image/*">
            </div>

            <!-- Card 3 -->
            <div style="border: 1px solid rgba(229, 185, 76, 0.28); border-radius: 10px; padding: 18px; margin-bottom: 18px; background: #1C1C1C;">
                <h4 style="color: #E5B94C; margin-top: 0;">Dining Card 3</h4>
                <div class="two-col">
                    <div>
                        <label for="feature3Title">Title</label>
                        <input id="feature3Title" name="feature3Title" type="text" value="<?= $v('feature3Title') ?>">
                    </div>
                    <div>
                        <label for="feature3Desc">Description</label>
                        <input id="feature3Desc" name="feature3Desc" type="text" value="<?= $v('feature3Desc') ?>">
                    </div>
                </div>
                <?php if (!empty($values['feature3Img'])): ?>
                    <div style="margin: 8px 0;"><img src="/<?= ltrim(e(ContentFacade::imageUrl($values['feature3Img'])), '/') ?>" style="max-width: 160px; border-radius: 6px; border: 1px solid rgba(229,185,76,0.3);"></div>
                <?php endif; ?>
                <input name="feature3Img" type="file" accept="image/*">
            </div>

            <button class="btn btn-primary" type="submit" style="margin-top: 16px;">Save Restaurant Changes</button>
        </div>
    </div>
    <div class="col-side">
        <div class="card">
            <h3>Quick Actions</h3>
            <p class="muted small">Changes will immediately reflect on <code>/restaurant</code>.</p>
            <a class="btn btn-secondary" href="<?= e(site_url('restaurant')) ?>" target="_blank" rel="noopener" style="display: block; text-align: center; margin-top: 12px;">View Live Restaurant Page</a>
        </div>
    </div>
</form>
