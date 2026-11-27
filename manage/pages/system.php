<?php

declare(strict_types=1);

use Gl\Domain\Audit;
use Gl\Import\MysqlMigrator;
use Gl\Import\SchemaInstaller;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Database;
use Gl\Support\JsonStore;
use Gl\Support\Paths;

$backupRoot = Paths::storage() . '/backups';
$allowedFiles = ['rooms.json', 'settings.json', 'media_index.json'];
$action = $sub[0] ?? '';
$driver = RepositoryFactory::driver();

if ($action === 'restore' && is_post()) {
    csrf_check();
    $stamp = (string) post('stamp');
    $file = (string) post('file');
    if (!preg_match('/^\d{8}-\d{6}$/', $stamp) || !in_array($file, $allowedFiles, true)) {
        flash_set('error', 'Invalid restore request.');
        redirect('system');
    }
    $src = $backupRoot . '/' . $stamp . '/' . $file;
    if (!is_file($src)) {
        flash_set('error', 'Backup file not found.');
        redirect('system');
    }
    $store = new JsonStore();
    try {
        $data = $store->read($src); // validates JSON before restoring
        $store->write(Paths::content($file), $data); // write() snapshots current file first
        $note = 'JSON file restored';
        if ($driver === 'mysql') {
            $n = (new MysqlMigrator())->importJsonFile($file, $data);
            $note = $n . ' record(s) written to MySQL';
        }
        Audit::log('system.restore', 'system', $file, ['from' => $stamp, 'driver' => $driver]);
        flash_set('success', $file . ' restored from ' . $stamp . ' (' . $note . '). The previous version was backed up first.');
    } catch (\Throwable $e) {
        flash_set('error', 'Restore failed: ' . $e->getMessage());
    }
    redirect('system');
}

if ($action === 'migrate-mysql' && is_post()) {
    csrf_check();
    try {
        SchemaInstaller::apply();
        $counts = (new MysqlMigrator())->run();
        Audit::log('system.migrate_mysql', 'system', 'mysql', $counts);
        flash_set('success', 'Copied to MySQL — ' . json_encode($counts, JSON_UNESCAPED_SLASHES));
    } catch (\Throwable $e) {
        flash_set('error', 'MySQL migrate failed: ' . $e->getMessage());
    }
    redirect('system');
}

$snapshots = [];
foreach (glob($backupRoot . '/*', GLOB_ONLYDIR) ?: [] as $dir) {
    $files = array_values(array_filter(array_map('basename', glob($dir . '/*.json') ?: []), static fn(string $f): bool => in_array($f, $allowedFiles, true)));
    if ($files !== []) {
        $snapshots[] = ['stamp' => basename($dir), 'files' => $files];
    }
}
usort($snapshots, static fn(array $a, array $b): int => strcmp($b['stamp'], $a['stamp']));

$health = [];
foreach ($allowedFiles as $f) {
    $path = Paths::content($f);
    $ok = false;
    $msg = 'missing';
    if (is_file($path)) {
        try {
            (new JsonStore())->read($path);
            $ok = true;
            $msg = format_bytes((int) filesize($path)) . ' · ' . date('Y-m-d H:i', (int) filemtime($path));
        } catch (\Throwable $e) {
            $msg = 'CORRUPT: ' . $e->getMessage();
        }
    }
    $health[] = ['file' => $f, 'ok' => $ok, 'msg' => $msg];
}

$dbReady = false;
$tableCounts = [];
$dbError = null;
try {
    $dbReady = SchemaInstaller::isReady();
    if ($dbReady) {
        $tableCounts = MysqlMigrator::tableCounts();
    }
} catch (\Throwable $e) {
    $dbError = $e->getMessage();
}

$auditLines = [];
if ($driver === 'mysql' && $dbReady) {
    try {
        $rows = Database::pdo()->query(
            'SELECT actor_id, action, entity_type, entity_id, created_at
             FROM audit_logs ORDER BY id DESC LIMIT 40'
        )->fetchAll();
        foreach ($rows as $row) {
            $auditLines[] = [
                'at' => (string) ($row['created_at'] ?? ''),
                'actorId' => $row['actor_id'] ?? '—',
                'action' => $row['action'] ?? '',
                'entityType' => $row['entity_type'] ?? '',
                'entityId' => $row['entity_id'] ?? '',
            ];
        }
    } catch (\Throwable) {
        $auditLines = [];
    }
}
if ($auditLines === []) {
    $auditFile = Paths::content('audit.jsonl');
    if (is_file($auditFile)) {
        $lines = file($auditFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach (array_slice(array_reverse($lines), 0, 40) as $line) {
            $row = json_decode($line, true);
            if (is_array($row)) {
                $auditLines[] = $row;
            }
        }
    }
}

render('system/index', [
    'title' => 'System',
    'active' => 'system',
    'snapshots' => array_slice($snapshots, 0, 30),
    'health' => $health,
    'audit' => $auditLines,
    'driver' => $driver,
    'dbReady' => $dbReady,
    'dbError' => $dbError,
    'tableCounts' => $tableCounts,
    'dbName' => (string) \Gl\Config\Config::get('db_name', 'vashuinternational'),
]);
