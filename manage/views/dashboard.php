<?php
/** @var array<string,int> $roomCounts */
/** @var int $mediaCount */
/** @var bool $contactConfigured */
/** @var string $bookingUrl */
/** @var string|null $lastImport */
/** @var bool $gd */
/** @var array<int,array{title:string,detail:string,when:string,kind:string,href:string}> $activity */
/** @var int $chartMax */
/** @var string $todayLabel */
/** @var string $nowLabel */
$host = (string) ($_SERVER['HTTP_HOST'] ?? (parse_url($bookingUrl, PHP_URL_HOST) ?: 'localhost'));
$welcomeName = trim((string) (($user['name'] ?? '')));
$bar = static function (int $value, int $max): int {
    return (int) round(max(8, ($value / max(1, $max)) * 100));
};
?>
<div class="dash">
    <div class="dash-head">
        <div>
            <h1>Dashboard</h1>
            <p class="dash-welcome">Welcome<?= $welcomeName !== '' ? ', ' . e($welcomeName) : '' ?>. Manage VashuInternationalhotel from here.</p>
        </div>
        <div class="dash-date">
            <span><?= e($todayLabel) ?></span>
            <strong><?= e($nowLabel) ?></strong>
        </div>
    </div>

    <?php if (!$contactConfigured): ?>
        <div class="alert alert-warn">
            Contact details are empty, so the public header, footer and contact page show blanks.
            <a href="<?= e(manage_url('settings/contact')) ?>">Fill them in</a> or run <a href="<?= e(manage_url('import')) ?>">Import → Contact details</a>.
        </div>
    <?php endif; ?>
    <?php if ($roomCounts['total'] === 0): ?>
        <div class="alert alert-info">
            No rooms yet. Start with <a href="<?= e(manage_url('import')) ?>">Import</a> or add them manually.
        </div>
    <?php endif; ?>

    <div class="stat-row">
        <article class="stat-card tone-green">
            <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19V9l8-5 8 5v10"/><path d="M9 19v-6h6v6"/></svg></div>
            <div>
                <h2>Rooms</h2>
                <p class="stat-num"><?= (int) $roomCounts['total'] ?></p>
                <p class="stat-meta"><?= (int) $roomCounts['hidden'] ?> hidden · <a href="<?= e(manage_url('rooms')) ?>">Manage</a></p>
            </div>
        </article>
        <article class="stat-card tone-purple">
            <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10" r="1.5"/><path d="m21 15-4.5-4.5L7 19"/></svg></div>
            <div>
                <h2>Media</h2>
                <p class="stat-num"><?= (int) $mediaCount ?></p>
                <p class="stat-meta"><a href="<?= e(manage_url('media')) ?>">Open library</a></p>
            </div>
        </article>
        <article class="stat-card tone-gold">
            <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 14a5 5 0 0 1 0-7l1.5-1.5a5 5 0 0 1 7 7L17 14"/><path d="M14 10a5 5 0 0 1 0 7L12.5 18.5a5 5 0 0 1-7-7L7 10"/></svg></div>
            <div>
                <h2>Booking Engine</h2>
                <p class="stat-url"><a href="<?= e($bookingUrl) ?>" target="_blank" rel="noopener"><?= e($host) ?></a></p>
                <p class="stat-meta">All “Book Now” buttons point here.</p>
            </div>
        </article>
    </div>

    <div class="dash-panels">
        <section class="panel">
            <div class="panel-head">
                <h2>Content Overview</h2>
                <span class="legend"><i class="dot published"></i> Visible <i class="dot draft"></i> Hidden</span>
            </div>
            <div class="chart">
                <div class="chart-col">
                    <div class="chart-bars">
                        <span class="bar published" style="height: <?= $bar((int) $roomCounts['visible'], $chartMax) ?>%"></span>
                        <?php if ($roomCounts['hidden'] > 0): ?><span class="bar draft" style="height: <?= $bar((int) $roomCounts['hidden'], $chartMax) ?>%"></span><?php endif; ?>
                    </div>
                    <strong><?= (int) $roomCounts['total'] ?></strong>
                    <small>Rooms</small>
                </div>
                <div class="chart-col">
                    <div class="chart-bars">
                        <span class="bar published" style="height: <?= $bar($mediaCount, $chartMax) ?>%"></span>
                    </div>
                    <strong><?= (int) $mediaCount ?></strong>
                    <small>Media</small>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head"><h2>Quick Actions</h2></div>
            <div class="quick-list">
                <?php if (can('rooms')): ?><a class="quick-item tone-green" href="<?= e(manage_url('rooms/new')) ?>"><span class="qi">＋</span> Add New Room</a><?php endif; ?>
                <?php if (can('media')): ?><a class="quick-item tone-purple" href="<?= e(manage_url('media')) ?>"><span class="qi">⬆</span> Upload Media</a><?php endif; ?>
                <?php if (can('settings')): ?><a class="quick-item tone-sky" href="<?= e(manage_url('settings/contact')) ?>"><span class="qi">☎</span> Update Contact Details</a><?php endif; ?>
                <a class="quick-item tone-gold" href="<?= e(manage_url('bookings')) ?>"><span class="qi">↗</span> Manage Bookings</a>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Recent Activity</h2>
                <?php if (can('system')): ?><a class="panel-link" href="<?= e(manage_url('system')) ?>">View All</a><?php endif; ?>
            </div>
            <?php if ($activity === []): ?>
                <p class="muted">No activity recorded yet.</p>
            <?php else: ?>
                <ul class="activity">
                    <?php foreach ($activity as $a): ?>
                        <li class="kind-<?= e($a['kind']) ?>">
                            <span class="act-icon"></span>
                            <div>
                                <a href="<?= e(manage_url($a['href'])) ?>"><?= e($a['title']) ?></a>
                                <?php if ($a['detail'] !== ''): ?><small><?= e($a['detail']) ?></small><?php endif; ?>
                            </div>
                            <time><?= e(format_time_ago($a['when'])) ?></time>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>
