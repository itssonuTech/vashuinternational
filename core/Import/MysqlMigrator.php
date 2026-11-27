<?php

declare(strict_types=1);

namespace Gl\Import;

use Gl\Repositories\Json\JsonMediaRepository;
use Gl\Repositories\Json\JsonRoomRepository;
use Gl\Repositories\Json\JsonSettingsRepository;
use Gl\Repositories\Mysql\MysqlMediaRepository;
use Gl\Repositories\Mysql\MysqlRoomRepository;
use Gl\Repositories\Mysql\MysqlSettingsRepository;
use Gl\Repositories\Mysql\MysqlUserRepository;
use Gl\Support\Database;
use Gl\Support\JsonStore;
use Gl\Support\Paths;

/**
 * Copies JSON content into MySQL. Idempotent (upserts by primary key).
 */
final class MysqlMigrator
{
    /** @return array<string, int> */
    public function run(): array
    {
        $counts = [
            'users' => $this->users(),
            'rooms' => 0,
            'media' => 0,
            'settings' => 0,
        ];

        $rooms = new MysqlRoomRepository();
        foreach ((new JsonRoomRepository(Paths::content('rooms.json')))->all() as $row) {
            $rooms->save($row);
            $counts['rooms']++;
        }

        $media = new MysqlMediaRepository();
        foreach ((new JsonMediaRepository(Paths::content('media_index.json')))->all() as $row) {
            $media->save($row);
            $counts['media']++;
        }

        $jsonSettings = (new JsonSettingsRepository(Paths::content('settings.json')))->all();
        $mysqlSettings = new MysqlSettingsRepository();
        foreach ($jsonSettings as $key => $value) {
            if ($key === 'version' || $key === 'updatedAt') {
                continue;
            }
            $mysqlSettings->update([$key => $value]);
            $counts['settings']++;
        }

        return $counts;
    }

    /** Import a restored JSON snapshot into MySQL. */
    public function importJsonFile(string $file, array $data): int
    {
        $n = 0;
        if ($file === 'settings.json') {
            $mysqlSettings = new MysqlSettingsRepository();
            foreach ($data as $key => $value) {
                if ($key === 'version' || $key === 'updatedAt') {
                    continue;
                }
                $mysqlSettings->update([(string) $key => $value]);
                $n++;
            }
            return $n;
        }

        $items = $data['items'] ?? [];
        if (!is_array($items)) {
            return 0;
        }
        $repo = match ($file) {
            'blogs.json' => new MysqlBlogRepository(),
            'rooms.json' => new MysqlRoomRepository(),
            'media_index.json' => new MysqlMediaRepository(),
            default => null,
        };
        if ($repo === null) {
            return 0;
        }
        foreach ($items as $row) {
            if (!is_array($row) || empty($row['id'])) {
                continue;
            }
            $repo->save($row);
            $n++;
        }
        return $n;
    }

    private function users(): int
    {
        $path = Paths::auth('users.json');
        if (!is_file($path)) {
            return 0;
        }
        $data = (new JsonStore())->read($path);
        $repo = new MysqlUserRepository();
        $n = 0;
        foreach ($data['items'] ?? [] as $item) {
            if (!is_array($item) || empty($item['id']) || empty($item['email'])) {
                continue;
            }
            $repo->upsert($item);
            $n++;
        }
        return $n;
    }

    public static function tableCounts(): array
    {
        $pdo = Database::pdo();
        $out = [];
        foreach (['admin_users', 'blogs', 'rooms', 'media_assets', 'settings', 'audit_logs'] as $table) {
            $out[$table] = (int) $pdo->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
        }
        return $out;
    }
}
