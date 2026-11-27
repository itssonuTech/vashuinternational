<?php

declare(strict_types=1);

namespace Gl\Domain;

use Gl\Config\Config;
use Gl\Support\Database;
use Gl\Support\Paths;

final class Audit
{
    /** @param array<string, mixed> $meta */
    public static function log(string $action, string $entityType, ?string $entityId = null, array $meta = []): void
    {
        $entry = [
            'at' => date('c'),
            'actorId' => $_SESSION['user_id'] ?? null,
            'action' => $action,
            'entityType' => $entityType,
            'entityId' => $entityId,
            'meta' => $meta,
            'ip' => isset($_SERVER['REMOTE_ADDR']) ? hash('sha256', (string) $_SERVER['REMOTE_ADDR']) : null,
        ];
        $line = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($line !== false) {
            @file_put_contents(Paths::content('audit.jsonl'), $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }

        if ((string) Config::get('storage_driver', 'json') !== 'mysql') {
            return;
        }
        try {
            Database::pdo()->prepare(
                'INSERT INTO audit_logs (actor_id, action, entity_type, entity_id, meta_json, ip_hash, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, NOW())'
            )->execute([
                $entry['actorId'],
                $action,
                $entityType,
                $entityId,
                $meta === [] ? null : json_encode($meta, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                $entry['ip'],
            ]);
        } catch (\Throwable) {
            // JSONL is the fallback
        }
    }

    /**
     * Latest activity for the dashboard, newest first.
     * @return array<int, array{title:string,detail:string,when:string,kind:string,href:string}>
     */
    public static function recent(int $limit = 8): array
    {
        $rows = [];
        if ((string) Config::get('storage_driver', 'json') === 'mysql') {
            try {
                $st = Database::pdo()->query(
                    'SELECT action, entity_type, entity_id, meta_json, created_at
                     FROM audit_logs ORDER BY id DESC LIMIT 80'
                );
                foreach ($st->fetchAll() as $row) {
                    $meta = [];
                    if (!empty($row['meta_json'])) {
                        $decoded = json_decode((string) $row['meta_json'], true);
                        $meta = is_array($decoded) ? $decoded : [];
                    }
                    $rows[] = [
                        'action' => (string) ($row['action'] ?? ''),
                        'entityType' => (string) ($row['entity_type'] ?? ''),
                        'entityId' => (string) ($row['entity_id'] ?? ''),
                        'meta' => $meta,
                        'at' => (string) ($row['created_at'] ?? ''),
                    ];
                }
            } catch (\Throwable) {
                $rows = [];
            }
        }
        if ($rows === []) {
            $file = Paths::content('audit.jsonl');
            if (is_file($file)) {
                $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
                foreach (array_reverse($lines) as $line) {
                    $row = json_decode($line, true);
                    if (!is_array($row)) {
                        continue;
                    }
                    $rows[] = [
                        'action' => (string) ($row['action'] ?? ''),
                        'entityType' => (string) ($row['entityType'] ?? ''),
                        'entityId' => (string) ($row['entityId'] ?? ''),
                        'meta' => is_array($row['meta'] ?? null) ? $row['meta'] : [],
                        'at' => (string) ($row['at'] ?? ''),
                    ];
                    if (count($rows) >= 80) {
                        break;
                    }
                }
            }
        }

        $out = [];
        $prevAction = '';
        foreach ($rows as $row) {
            $action = $row['action'];
            if ($action === 'media.upload' && $prevAction === 'media.upload') {
                continue;
            }
            $item = self::present($row);
            if ($item === null) {
                continue;
            }
            $out[] = $item;
            $prevAction = $action;
            if (count($out) >= $limit) {
                break;
            }
        }
        return $out;
    }

    /**
     * @param array{action:string,entityType:string,entityId:string,meta:array<string,mixed>,at:string} $row
     * @return array{title:string,detail:string,when:string,kind:string,href:string}|null
     */
    private static function present(array $row): ?array
    {
        $meta = $row['meta'];
        $map = [
            'blog.create' => ['New blog post published', 'blog', 'blogs'],
            'blog.update' => ['Blog post updated', 'blog', 'blogs'],
            'blog.status' => ['Blog status updated', 'blog', 'blogs'],
            'blog.delete' => ['Blog post deleted', 'blog', 'blogs'],
            'room.create' => ['New room added', 'room', 'rooms'],
            'room.update' => ['Room updated', 'room', 'rooms'],
            'room.visibility' => ['Room visibility updated', 'room', 'rooms'],
            'room.delete' => ['Room deleted', 'room', 'rooms'],
            'media.upload' => ['Media updated', 'media', 'media'],
            'media.replace' => ['Media updated', 'media', 'media'],
            'media.delete' => ['Media deleted', 'media', 'media'],
            'settings.contact' => ['Contact details updated', 'contact', 'settings/contact'],
            'settings.contact.seed' => ['Contact details updated', 'contact', 'settings/contact'],
            'settings.booking' => ['Booking engine link updated', 'booking', 'settings/booking'],
            'import.run' => ['Content imported', 'system', 'import'],
            'system.restore' => ['Backup restored', 'system', 'system'],
            'system.migrate_mysql' => ['Database updated', 'system', 'system'],
            'user.create' => ['User created', 'users', 'users'],
            'user.update' => ['User updated', 'users', 'users'],
        ];
        $info = $map[$row['action']] ?? null;
        if ($info === null) {
            return null;
        }
        [$title, $kind, $href] = $info;
        $detail = (string) ($meta['name'] ?? $meta['email'] ?? $meta['slug'] ?? $meta['path'] ?? $row['entityId'] ?? '');
        if (str_starts_with($row['action'], 'user.') && $detail === (string) $row['entityId'] && isset($meta['email'])) {
            $detail = (string) $meta['email'];
        }
        if ($detail !== '' && str_contains($detail, '/') && !str_contains($detail, '@')) {
            $detail = basename($detail);
        }
        return [
            'title' => $title,
            'detail' => $detail,
            'when' => $row['at'],
            'kind' => $kind,
            'href' => $href,
        ];
    }
}
