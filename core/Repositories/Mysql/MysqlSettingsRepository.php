<?php

declare(strict_types=1);

namespace Gl\Repositories\Mysql;

use Gl\Contracts\SettingsRepository;
use Gl\Support\Database;

final class MysqlSettingsRepository implements SettingsRepository
{
    public function all(): array
    {
        $out = ['version' => 1];
        $rows = Database::pdo()->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        foreach ($rows as $row) {
            $out[$row['setting_key']] = self::decode($row['setting_value']);
        }
        return $out;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $st = Database::pdo()->prepare('SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1');
        $st->execute([$key]);
        $raw = $st->fetchColumn();
        if ($raw === false) {
            return $default;
        }
        return self::decode($raw, $default);
    }

    private static function decode(mixed $raw, mixed $default = null): mixed
    {
        if (is_array($raw)) {
            return $raw;
        }
        if ($raw === null || $raw === false) {
            return $default;
        }
        $decoded = json_decode((string) $raw, true);
        if ($decoded === null && (string) $raw !== 'null') {
            return is_string($raw) ? $raw : $default;
        }
        return $decoded;
    }

    public function set(string $key, mixed $value): void
    {
        $st = Database::pdo()->prepare(
            'INSERT INTO settings (setting_key, setting_value, updated_at)
             VALUES (?, ?, NOW())
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = VALUES(updated_at)'
        );
        $json = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $st->execute([$key, $json === false ? 'null' : $json]);
    }

    public function update(array $patch): void
    {
        $st = Database::pdo()->prepare(
            'INSERT INTO settings (setting_key, setting_value, updated_at)
             VALUES (?, ?, NOW())
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = VALUES(updated_at)'
        );
        foreach ($patch as $key => $value) {
            if ($key === 'version' || $key === 'updatedAt') {
                continue;
            }
            if (is_array($value) && is_array($existing = $this->get((string) $key, null))) {
                $value = array_merge($existing, $value);
            }
            $json = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $st->execute([(string) $key, $json === false ? 'null' : $json]);
        }
    }
}
