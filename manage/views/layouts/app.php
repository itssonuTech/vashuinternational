<?php
/** @var string $title */
/** @var string $appName */
/** @var string $content */
/** @var string $active */
/** @var \Gl\Auth\Auth $auth */
/** @var array<string, mixed>|null $user */
/** @var array<int, array{type: string, message: string}> $flashes */
$assetBase = e($auth->basePath() . '/assets');
$logoUrl = e(site_url('img/logo/logo.png'));
$signedIn = is_array($auth->user() ?? null) ? $auth->user() : [];
$userName = trim((string) ($signedIn['name'] ?? ''));
if ($userName === '') {
    $userName = 'User';
}
$userRole = $auth->roleName();
$isDash = $active === 'dashboard';
$icon = static function (string $name): string {
    $icons = [
        'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 11.5 12 4l8 7.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1z"/></svg>',
        'blog' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 4h10l4 4v12H5z"/><path d="M15 4v4h4M8 12h8M8 16h6"/></svg>',
        'room' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19V9l8-5 8 5v10"/><path d="M9 19v-6h6v6"/></svg>',
        'media' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10" r="1.5"/><path d="m21 15-4.5-4.5L7 19"/></svg>',
        'settings' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9c.3.6.9 1 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>',
        'import' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M5 19h14"/></svg>',
        'system' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="6" rx="1"/><rect x="3" y="14" width="18" height="6" rx="1"/><path d="M7 7h.01M7 17h.01"/></svg>',
        'users' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 19v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1"/><circle cx="10" cy="7" r="3"/><path d="M20 19v-1a3.5 3.5 0 0 0-2.5-3.3"/><path d="M16 4.1a3 3 0 0 1 0 5.8"/></svg>',
        'roles' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 4 7v5c0 5 3.4 7.6 8 9 4.6-1.4 8-4 8-9V7z"/></svg>',
        'gallery' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>',
        'restaurant' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 2v6a3 3 0 0 1-3 3 3 3 0 0 1-3-3V2M15 11v11M5 2v8a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V2M8 12v10"/></svg>',
        'about' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>',
        'contact' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
    ];
    return $icons[$name] ?? '';
};
$navLink = static function (string $key, string $label, string $path, string $iconHtml) use ($active): string {
    $cls = $active === $key ? ' class="nav-link active"' : ' class="nav-link"';
    return '<a' . $cls . ' href="' . e(manage_url($path)) . '" title="' . e($label) . '">' . $iconHtml . '<span>' . e($label) . '</span></a>';
};
$initials = strtoupper(substr(preg_replace('/\s+/', '', $userName) ?: 'A', 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="<?= e(\Gl\Auth\Csrf::token()) ?>">
    <title><?= e($title . ' · ' . $appName) ?></title>
    <link rel="stylesheet" href="<?= $assetBase ?>/admin.css?v=dash16">
    <link rel="stylesheet" href="<?= e(site_url('assets/css/custom-theme.css')) ?>">
    <style>
        /* Luxury Dark & Gold Admin Theme Overrides Across ALL /admin/* Pages */
        :root {
            --bgClr: #121212 !important;
            --primary: #121212 !important;
            --primary1: #c9a227 !important;
            --primary2: #e5b94c !important;
            --primary3: #e5b94c !important;
            --lightPrimary: #0d0d0d !important;
            --brown: #ffffff !important;
            --ink: #ffffff !important;
            --muted: #a0a0a0 !important;
            --card: #161616 !important;
            --line: rgba(229, 185, 76, 0.28) !important;
            --danger: #ef4444 !important;
            --warn: #f59e0b !important;
        }
        body, html {
            background: #0D0D0D !important;
            color: #EAEAEA !important;
        }
        .app-shell, .workspace, .main {
            background: #0D0D0D !important;
            color: #EAEAEA !important;
        }
        .sidebar {
            background: #121212 !important;
            border-right: 1px solid rgba(229, 185, 76, 0.25) !important;
        }
        .app-header {
            background: #141414 !important;
            border-bottom: 1px solid rgba(229, 185, 76, 0.25) !important;
        }
        /* ALL CARDS, PANELS, FORMS, AND CONTAINERS ACROSS EVERY SUB-PAGE */
        .card, .panel, .list-card, .table-wrap, .form-card, 
        .col-main > div, .col-side > div, .main section,
        .module-tile, .switch-list, .switch-row, 
        .editor, .editor-toolbar, .media-tile, .picker-tile, .modal-card,
        .media-detail, .empty, .image-preview, .thumb-cell,
        [class*="card"], [class*="panel"] {
            background: #161616 !important;
            border: 1px solid rgba(229, 185, 76, 0.28) !important;
            color: #EAEAEA !important;
        }
        /* Override any inline light backgrounds on subpages */
        .main form, .col-main form, .col-side form,
        .main div[style*="background"], .main form[style*="background"] {
            background: #161616 !important;
            border-color: rgba(229, 185, 76, 0.28) !important;
            color: #EAEAEA !important;
        }
        /* CRISP GOLD LABELS & HEADINGS */
        label, .form-label, .module-group-label, dt {
            color: #E5B94C !important;
            font-weight: 600 !important;
            font-size: 13px !important;
        }
        h1, h2, h3, h4, h5, h6, .page-head h1, .topbar h1, .brand strong, .card h2, .card h3 {
            color: #FFFFFF !important;
        }
        p, .muted, small, .help-text, .stat-meta, .dash-date, .dash-welcome, dd {
            color: #A8A8A8 !important;
        }
        /* DARK INPUTS, TEXTAREAS, SELECTS */
        input[type="email"], input[type="password"], input[type="text"], 
        input[type="number"], input[type="url"], input[type="search"], 
        input[type="date"], input[type="time"], input[type="file"],
        textarea, select, .form-control {
            background: #0F0F0F !important;
            color: #FFFFFF !important;
            border: 1px solid rgba(229, 185, 76, 0.35) !important;
            border-radius: 10px !important;
        }
        input:focus, textarea:focus, select:focus {
            background: #141414 !important;
            border-color: #E5B94C !important;
            box-shadow: 0 0 0 3px rgba(229, 185, 76, 0.25) !important;
            color: #FFFFFF !important;
            outline: none !important;
        }
        select option {
            background: #161616 !important;
            color: #FFFFFF !important;
        }
        /* TABLES ACROSS ALL PAGES */
        .table {
            background: #161616 !important;
            color: #EAEAEA !important;
        }
        .table th {
            background: #1C1C1C !important;
            color: #E5B94C !important;
            border-bottom: 1px solid rgba(229, 185, 76, 0.28) !important;
            font-weight: 700 !important;
        }
        .table td {
            background: #161616 !important;
            color: #EAEAEA !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        .table tr:hover td {
            background: #1F1F1F !important;
        }
        .row-title {
            color: #FFFFFF !important;
        }
        .row-title:hover {
            color: #E5B94C !important;
        }
        /* TOOLBAR, BULK BAR, CHIPS */
        .toolbar, .list-head, .bulk-bar, .filters {
            background: #161616 !important;
            color: #EAEAEA !important;
            border-color: rgba(229, 185, 76, 0.28) !important;
        }
        .bulk-bar label {
            color: #E5B94C !important;
        }
        .chip {
            background: #1C1C1C !important;
            border-color: rgba(229, 185, 76, 0.35) !important;
            color: #EAEAEA !important;
        }
        .chip.active, .chip:hover {
            background: #E5B94C !important;
            color: #111111 !important;
            border-color: #E5B94C !important;
        }
        /* BUTTONS */
        .btn-primary {
            background: linear-gradient(135deg, #E5B94C, #C9A227) !important;
            color: #111111 !important;
            border: none !important;
            font-weight: 700 !important;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #FFD700, #E5B94C) !important;
            color: #000000 !important;
        }
        .btn-secondary {
            background: #242424 !important;
            border: 1px solid rgba(229, 185, 76, 0.35) !important;
            color: #E5B94C !important;
        }
        .btn-secondary:hover {
            background: #303030 !important;
            color: #FFFFFF !important;
        }
        .btn-ghost-dark {
            background: transparent !important;
            color: #E5B94C !important;
            border: 1px solid rgba(229, 185, 76, 0.35) !important;
        }
        .btn-ghost-dark:hover {
            background: #242424 !important;
            color: #FFFFFF !important;
        }
        /* TABS */
        .tabs {
            border-bottom: 1px solid rgba(229, 185, 76, 0.28) !important;
        }
        .tabs a {
            color: #A8A8A8 !important;
        }
        .tabs a.active, .tabs a:hover {
            color: #E5B94C !important;
            border-bottom: 3px solid #E5B94C !important;
        }
        /* STAT CARDS & QUICK ACTIONS */
        .stat-card {
            background: #161616 !important;
            border: 1px solid rgba(229, 185, 76, 0.28) !important;
            border-radius: 16px !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35) !important;
        }
        .stat-card h2 {
            color: #A0A0A0 !important;
        }
        .stat-num {
            color: #FFFFFF !important;
        }
        .stat-url a {
            color: #E5B94C !important;
        }
        .stat-meta {
            color: #8E8E8E !important;
        }
        .stat-meta a {
            color: #E5B94C !important;
        }
        .panel {
            background: #161616 !important;
            border: 1px solid rgba(229, 185, 76, 0.28) !important;
            border-radius: 16px !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35) !important;
        }
        .panel-head h2 {
            color: #FFFFFF !important;
        }
        .quick-list .quick-item {
            background: #1C1C1C !important;
            border: 1px solid rgba(229, 185, 76, 0.28) !important;
            color: #FFFFFF !important;
        }
        .quick-list .quick-item:hover {
            background: #262626 !important;
            border-color: #E5B94C !important;
            color: #E5B94C !important;
        }
        .user-btn {
            background: #1C1C1C !important;
            border: 1px solid rgba(229, 185, 76, 0.35) !important;
            color: #FFFFFF !important;
        }
        .user-btn:hover {
            background: #252525 !important;
            border-color: #e5b94c !important;
        }
        .user-name {
            color: #FFFFFF !important;
        }
        .user-role {
            color: #E5B94C !important;
        }
        .user-pop {
            background: #181818 !important;
            border: 1px solid rgba(229, 185, 76, 0.35) !important;
        }
        .user-pop-meta {
            color: #FFFFFF !important;
            border-bottom: 1px solid rgba(229, 185, 76, 0.2) !important;
        }
        .user-pop-meta small {
            color: #E5B94C !important;
        }
        .user-pop a, .user-pop button {
            color: #D8D8D8 !important;
        }
        .user-pop a:hover, .user-pop button:hover {
            background: #222222 !important;
            color: #E5B94C !important;
        }
        .activity li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        .activity a {
            color: #FFFFFF !important;
        }
        .activity small {
            color: #9A9A9A !important;
        }
        .activity time {
            color: #808080 !important;
        }
        .chart-bars {
            background: linear-gradient(to top, rgba(229, 185, 76, 0.08) 1px, transparent 1px) !important;
        }
        .bar.published {
            background: #E5B94C !important;
        }
        .bar.draft {
            background: rgba(229, 185, 76, 0.4) !important;
        }
        .chart-col strong {
            color: #FFFFFF !important;
        }
        .chart-col small {
            color: #A0A0A0 !important;
        }
        /* SVG constraints */
        svg {
            max-width: 24px !important;
            max-height: 24px !important;
            width: 20px !important;
            height: 20px !important;
            display: inline-block !important;
            vertical-align: middle !important;
            flex-shrink: 0 !important;
        }
        .stat-icon svg, .stat-card svg {
            max-width: 40px !important;
            max-height: 40px !important;
            width: 24px !important;
            height: 24px !important;
        }
        /* Dashboard Centered Logo Watermark */
        .vashu-admin-watermark {
            opacity: 0.06;
            position: fixed;
            top: 50%;
            left: 55%;
            transform: translate(-50%, -50%);
            width: 520px;
            max-width: 85vw;
            pointer-events: none;
            z-index: 0;
        }
    </style>
</head>
<body data-manage-base="<?= e($auth->basePath()) ?>" data-site-base="<?= e(site_base()) ?>">
<div class="app-shell">
    <aside class="sidebar">
        <button type="button" class="brand" data-sidebar-toggle aria-expanded="true" title="Collapse sidebar" style="display:flex; align-items:center; gap:8px; padding:12px 16px;">
            <span class="vashu-sidebar-logo-container">
                <img src="<?= e(site_url('assets/images/logo/vashu-logo.png')) ?>" alt="Vashu International Hotel" class="vashu-sidebar-logo-img">
            </span>
            <div>
                <strong style="font-size: 14px; font-weight: 700; color: #fff;">Vashu International</strong>
                <span style="font-size: 11px; color: var(--accent-gold, #D4AF37); display: block;">Hotel Management</span>
            </div>
        </button>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="manage-nav">Menu</button>
        <nav class="nav" id="manage-nav">
            <?php if (can('dashboard')): ?>
                <?= $navLink('dashboard', 'Dashboard', 'dashboard', $icon('home')) ?>
            <?php endif; ?>

            <div class="nav-section-label" style="padding: 10px 16px 4px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: rgba(255,255,255,0.4); font-weight: 600;">Website Pages</div>

            <?= $navLink('bookings', 'Room Bookings', 'bookings', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-4"/></svg>') ?>
            <?= $navLink('slider_cms', 'Hero Slider (Bihar)', 'slider-cms', '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="m8 21 4-4 4 4"/></svg>') ?>

            <?php if (can('home_cms')): ?>
                <?= $navLink('home_cms', 'Home Management', 'home-cms', $icon('home')) ?>
            <?php endif; ?>

            <?php if (can('about_cms')): ?>
                <?= $navLink('about_cms', 'About Management', 'about-cms', $icon('about')) ?>
            <?php endif; ?>

            <?php if (can('rooms')): ?>
            <div class="nav-group <?= $active === 'rooms' ? 'open' : '' ?>">
                <?= $navLink('rooms', 'Rooms Management', 'rooms', $icon('room')) ?>
                <a class="nav-sub" href="<?= e(manage_url('rooms/new')) ?>">Add room</a>
            </div>
            <?php endif; ?>

            <?php if (can('gallery_cms')): ?>
                <?= $navLink('gallery_cms', 'Gallery Management', 'gallery-cms', $icon('gallery')) ?>
            <?php endif; ?>

            <?php if (can('restaurant_cms')): ?>
                <?= $navLink('restaurant_cms', 'Restaurant Management', 'restaurant-cms', $icon('restaurant')) ?>
            <?php endif; ?>

            <?php if (can('contact_cms')): ?>
                <?= $navLink('contact_cms', 'Contact Management', 'contact-cms', $icon('contact')) ?>
            <?php endif; ?>

            <div class="nav-section-label" style="padding: 10px 16px 4px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: rgba(255,255,255,0.4); font-weight: 600;">Management</div>

            <?php if (can('media')): ?>
                <?= $navLink('media', 'Media Library', 'media', $icon('media')) ?>
            <?php endif; ?>
            <?php if (can('settings')): ?>
                <div class="nav-group <?= $active === 'settings' ? 'open' : '' ?>">
                    <?= $navLink('settings', 'Site Settings', 'settings/contact', $icon('settings')) ?>
                    <a class="nav-sub" href="<?= e(manage_url('settings/contact')) ?>">Contact details</a>
                    <a class="nav-sub" href="<?= e(manage_url('settings/booking')) ?>">Booking</a>
                </div>
            <?php endif; ?>
            <?php if (can('import')): ?>
                <?= $navLink('import', 'Import', 'import', $icon('import')) ?>
            <?php endif; ?>
            <?php if (can('users')): ?>
            <div class="nav-group <?= $active === 'users' ? 'open' : '' ?>">
                <?= $navLink('users', 'Users', 'users', $icon('users')) ?>
                <a class="nav-sub" href="<?= e(manage_url('users/new')) ?>">Add user</a>
            </div>
            <?php endif; ?>
            <?php if (can('roles')): ?>
            <div class="nav-group <?= $active === 'roles' ? 'open' : '' ?>">
                <?= $navLink('roles', 'Roles', 'roles', $icon('roles')) ?>
                <a class="nav-sub" href="<?= e(manage_url('roles/new')) ?>">Add role</a>
            </div>
            <?php endif; ?>
            <?php if (can('system')): ?>
                <?= $navLink('system', 'System', 'system', $icon('system')) ?>
            <?php endif; ?>
        </nav>
    </aside>
    <div class="workspace">
        <img src="<?= e(site_url('assets/images/logo/vashu-logo.png')) ?>" alt="" class="vashu-admin-watermark" aria-hidden="true">
        <header class="app-header">
            <div class="header-actions">
                <div class="user-menu" data-user-menu>
                    <button type="button" class="user-btn" data-user-toggle aria-haspopup="true" aria-expanded="false">
                        <span class="avatar"><?= e($initials) ?></span>
                        <span class="user-id">
                            <span class="user-name"><?= e($userName) ?></span>
                            <span class="user-role"><?= e($userRole) ?></span>
                        </span>
                    </button>
                    <div class="user-pop" hidden>
                        <div class="user-pop-meta"><?= e($userName) ?><small><?= e($userRole) ?></small></div>
                        <a href="<?= e(manage_url('profile')) ?>">Profile</a>
                        <a href="<?= e(site_url('')) ?>" target="_blank" rel="noopener">View site</a>
                        <form method="post" action="<?= e(manage_url('logout')) ?>">
                            <?= \Gl\Auth\Csrf::field() ?>
                            <button type="submit">Log out</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>
        <main class="main">
            <?php if (!$isDash): ?>
                <div class="page-head">
                    <h1><?= e($title) ?></h1>
                </div>
            <?php endif; ?>
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type'] === 'error' ? 'error' : ($f['type'] === 'warn' ? 'warn' : 'success')) ?>"><?= e($f['message']) ?></div>
            <?php endforeach; ?>
            <?= $content ?>
        </main>
    </div>
</div>
<div id="media-picker" class="modal" hidden>
    <div class="modal-backdrop" data-close></div>
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="picker-title">
        <div class="modal-head">
            <h2 id="picker-title">Choose image</h2>
            <button type="button" class="icon-btn" data-close aria-label="Close">×</button>
        </div>
        <div class="modal-tools">
            <label class="upload-inline">
                <input type="file" accept="image/jpeg,image/png,image/webp" id="picker-upload">
                <span class="btn btn-secondary">Upload new</span>
            </label>
            <span class="muted" id="picker-status"></span>
        </div>
        <div class="picker-grid" id="picker-grid"></div>
    </div>
</div>
<script src="<?= $assetBase ?>/admin.js?v=dash7"></script>
</body>
</html>
