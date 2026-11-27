<?php

declare(strict_types=1);

use Gl\Domain\Audit;
use Gl\Domain\MediaService;
use Gl\Domain\RoomService;
use Gl\Domain\SettingsService;
use Gl\Support\Paths;

$rooms = new RoomService();
$settings = new SettingsService();
$roomCounts = $rooms->counts();
$mediaCount = count((new MediaService())->all());

$lastImport = null;
$logs = glob(Paths::logs('import-*.json')) ?: [];
if ($logs !== []) {
    rsort($logs);
    $lastImport = basename($logs[0]);
}

$chartMax = max(1, (int) $roomCounts['total'], $mediaCount);

render('dashboard', [
    'title' => 'Dashboard',
    'active' => 'dashboard',
    'roomCounts' => $roomCounts,
    'mediaCount' => $mediaCount,
    'contactConfigured' => $settings->isContactConfigured(),
    'bookingUrl' => $settings->bookingUrl(),
    'lastImport' => $lastImport,
    'gd' => MediaService::gdAvailable(),
    'activity' => Audit::recent(6),
    'chartMax' => $chartMax,
    'todayLabel' => date('l, j F Y'),
    'nowLabel' => date('g:i A'),
]);
