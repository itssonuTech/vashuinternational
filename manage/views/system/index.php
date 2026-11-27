<?php
/** @var array<int,array{stamp:string,files:string[]}> $snapshots */
/** @var array<int,array{file:string,ok:bool,msg:string}> $health */
/** @var array<int,array<string,mixed>> $audit */
/** @var string $driver */
/** @var bool $dbReady */
/** @var string|null $dbError */
/** @var array<string,int> $tableCounts */
/** @var string $dbName */
$csrf = \Gl\Auth\Csrf::field();
?>
<div class="grid">
    <div class="card">
        <h2>Live database</h2>
        <p>
            <span class="pill pill-<?= $driver === 'mysql' ? 'published' : 'draft' ?>"><?= e($driver) ?></span>
            <?php if ($driver === 'mysql'): ?>
                Active store is MySQL database <code><?= e($dbName) ?></code>.
            <?php else: ?>
                Active store is JSON files under <code>storage/content/</code>.
            <?php endif; ?>
        </p>
        <?php if ($dbError): ?>
            <p class="warn-text"><?= e($dbError) ?></p>
        <?php elseif ($dbReady): ?>
            <ul class="plain">
                <?php foreach ($tableCounts as $table => $n): ?>
                    <li><code><?= e($table) ?></code> <span class="muted small"><?= (int) $n ?> row<?= ((int) $n) === 1 ? '' : 's' ?></span></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="muted">MySQL schema is not installed yet.</p>
        <?php endif; ?>
        <form method="post" action="<?= e(manage_url('system/migrate-mysql')) ?>" data-confirm="Copy current JSON content into MySQL? Existing rows with the same id are updated.">
            <?= $csrf ?>
            <button class="btn" type="submit">Copy JSON → MySQL</button>
        </form>
        <p class="muted small">JSON files stay on disk as a backup. Uploaded images stay in <code>uploads/</code>.</p>
    </div>
    <div class="card">
        <h2>JSON backup files</h2>
        <ul class="plain">
            <?php foreach ($health as $h): ?>
                <li><span class="pill pill-<?= $h['ok'] ? 'published' : 'danger' ?>"><?= $h['ok'] ? 'ok' : 'problem' ?></span> <code><?= e($h['file']) ?></code> <span class="muted small"><?= e($h['msg']) ?></span></li>
            <?php endforeach; ?>
        </ul>
        <p class="muted small">Every save first copies the current file to <code>storage/backups/&lt;timestamp&gt;/</code>.</p>
    </div>
</div>

<div class="card">
    <h2>Restore from backup</h2>
    <?php if ($snapshots === []): ?>
        <p class="muted">No snapshots yet. They appear after the first save.</p>
    <?php else: ?>
        <div class="table-wrap">
        <table class="table compact">
            <thead><tr><th>Snapshot</th><th>Files</th></tr></thead>
            <tbody>
            <?php foreach ($snapshots as $s): ?>
                <tr>
                    <td><code><?= e($s['stamp']) ?></code></td>
                    <td>
                        <?php foreach ($s['files'] as $f): ?>
                            <form method="post" action="<?= e(manage_url('system/restore')) ?>" class="inline" data-confirm="Restore <?= e($f) ?> from <?= e($s['stamp']) ?>? The current version will be backed up first.">
                                <?= $csrf ?>
                                <input type="hidden" name="stamp" value="<?= e($s['stamp']) ?>">
                                <input type="hidden" name="file" value="<?= e($f) ?>">
                                <button class="chip as-btn" type="submit">↺ <?= e($f) ?></button>
                            </form>
                        <?php endforeach; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Recent activity</h2>
    <?php if ($audit === []): ?><p class="muted">No activity recorded yet.</p><?php else: ?>
    <div class="table-wrap">
    <table class="table compact">
        <thead><tr><th>When</th><th>Who</th><th>Action</th><th>Entity</th></tr></thead>
        <tbody>
        <?php foreach ($audit as $a): ?>
            <tr>
                <td class="small"><?= e(substr((string) ($a['at'] ?? ''), 0, 16)) ?></td>
                <td class="small"><?= e((string) ($a['actorId'] ?? '—')) ?></td>
                <td><code><?= e((string) ($a['action'] ?? '')) ?></code></td>
                <td class="small"><?= e((string) ($a['entityType'] ?? '')) ?> <?= e((string) ($a['entityId'] ?? '')) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
    <?php endif; ?>
</div>
