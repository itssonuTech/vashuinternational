<?php
/** @var string[] $selected */
/** @var array<string,array<string,mixed>>|null $preview */
/** @var array<string,array<string,mixed>>|null $results */
/** @var string[] $reports */
$labels = [
    'rooms' => ['Rooms from Retrod', 'api/room.php → room name, description, display price, last image (downloaded locally).'],
    'blogs' => ['Blog posts from Retrod', 'api/blog.php → title, slug (kept), date, short description, body, image (downloaded). Imported as published.'],
    'contact' => ['Contact details from Retrod', 'api/hotelDetails.php → email, phones, address, footer description. Only fills empty settings.'],
    'legacy' => ['Legacy blog posts (old fun.php array)', '153 historical posts. Imported as drafts only when the slug does not already exist.'],
];
$checked = $selected === [] ? ['rooms', 'blogs', 'contact'] : $selected;
?>
<div class="alert alert-info">
    One-time migration from the Retrod PMS into local JSON + <code>/uploads</code>. Safe to re-run: existing slugs/rooms are skipped. Always <strong>Preview</strong> first.
</div>

<form method="post" action="<?= e(manage_url('import')) ?>" class="card">
    <?= \Gl\Auth\Csrf::field() ?>
    <h2>1. Choose sources</h2>
    <?php foreach ($labels as $key => [$label, $help]): ?>
        <label class="check-block">
            <input type="checkbox" name="sources[]" value="<?= e($key) ?>" <?= in_array($key, $checked, true) ? 'checked' : '' ?>>
            <span><strong><?= e($label) ?></strong><br><small class="muted"><?= e($help) ?></small></span>
        </label>
    <?php endforeach; ?>
    <div class="btn-row">
        <button class="btn btn-secondary" type="submit" name="mode" value="preview">Preview</button>
        <button class="btn btn-primary" type="submit" name="mode" value="run" data-confirm="Run the import now? Images will be downloaded and records written to JSON.">Run import</button>
    </div>
</form>

<?php if ($preview !== null): ?>
    <h2 class="section-title">2. Preview</h2>
    <?php foreach ($preview as $source => $data): ?>
        <div class="card">
            <h3><?= e($labels[$source][0] ?? $source) ?></h3>
            <?php if (!empty($data['error'])): ?>
                <div class="alert alert-error">Could not fetch: <?= e((string) $data['error']) ?></div>
            <?php elseif (($data['items'] ?? []) === []): ?>
                <p class="muted">Nothing returned.</p>
            <?php else: ?>
                <?php
                $counts = ['new' => 0, 'duplicate' => 0, 'invalid' => 0];
                foreach ($data['items'] as $it) { $counts[$it['status']] = ($counts[$it['status']] ?? 0) + 1; }
                ?>
                <p><span class="pill pill-published"><?= $counts['new'] ?> new</span> <span class="pill pill-draft"><?= $counts['duplicate'] ?> already present</span> <?php if ($counts['invalid']): ?><span class="pill pill-danger"><?= $counts['invalid'] ?> invalid</span><?php endif; ?></p>
                <div class="table-wrap">
                <table class="table compact">
                    <thead><tr>
                        <?php if ($source === 'contact'): ?><th>Field</th><th>Value</th><?php else: ?><th>Name / title</th><th><?= $source === 'rooms' ? 'Price' : 'Slug' ?></th><th>Image</th><?php endif; ?><th>Status</th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($data['items'] as $it): ?>
                        <tr>
                            <?php if ($source === 'contact'): ?>
                                <td><?= e($it['field']) ?></td><td><?= e(\Gl\Support\Str::limit($it['value'], 90)) ?></td>
                            <?php else: ?>
                                <td><?= e($it['name'] ?? $it['title'] ?? '') ?></td>
                                <td><code><?= e($it['price'] ?? $it['slug'] ?? '') ?></code></td>
                                <td class="small"><?= !empty($it['image']) ? '<a href="' . e($it['image']) . '" target="_blank" rel="noopener">source</a>' : '<span class="muted">none</span>' ?></td>
                            <?php endif; ?>
                            <td><span class="pill pill-<?= $it['status'] === 'new' ? 'published' : ($it['status'] === 'duplicate' ? 'draft' : 'danger') ?>"><?= e($it['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if ($results !== null): ?>
    <h2 class="section-title">Results</h2>
    <?php foreach ($results as $source => $data): ?>
        <div class="card">
            <h3><?= e($labels[$source][0] ?? $source) ?></h3>
            <?php if (!empty($data['error'])): ?><div class="alert alert-error"><?= e((string) $data['error']) ?></div><?php endif; ?>
            <p>
                <span class="pill pill-published"><?= (int) ($data['created'] ?? 0) ?> created</span>
                <span class="pill pill-draft"><?= (int) ($data['skipped'] ?? 0) ?> skipped</span>
                <span class="pill pill-danger"><?= (int) ($data['failed'] ?? 0) ?> failed</span>
            </p>
            <?php if (!empty($data['rows'])): ?>
                <details>
                    <summary>Row details (<?= count($data['rows']) ?>)</summary>
                    <div class="table-wrap">
                    <table class="table compact">
                        <thead><tr><th>Item</th><th>Result</th><th>Notes</th></tr></thead>
                        <tbody>
                        <?php foreach ($data['rows'] as $row): ?>
                            <tr>
                                <td><?= e($row['name'] ?? $row['title'] ?? '') ?><?php if (!empty($row['slug'])): ?><div class="muted small"><?= e($row['slug']) ?></div><?php endif; ?></td>
                                <td><span class="pill pill-<?= $row['result'] === 'created' ? 'published' : ($row['result'] === 'skipped' ? 'draft' : 'danger') ?>"><?= e($row['result']) ?></span></td>
                                <td class="small"><?= e($row['reason'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </details>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if ($reports !== []): ?>
    <div class="card">
        <h3>Previous reports</h3>
        <ul class="plain small">
            <?php foreach ($reports as $r): ?><li><code>storage/logs/<?= e($r) ?></code></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
