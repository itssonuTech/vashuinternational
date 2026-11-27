<?php

declare(strict_types=1);

namespace Gl\Repositories\Mysql;

use Gl\Contracts\UserRepository;
use Gl\Support\Database;

final class MysqlUserRepository implements UserRepository
{
    public function all(): array
    {
        $rows = Database::pdo()->query('SELECT * FROM admin_users ORDER BY name ASC')->fetchAll();
        $mods = $this->modulesByUser();
        $out = [];
        foreach ($rows as $row) {
            $item = $this->map($row);
            $item['modules'] = $mods[$item['id']] ?? [];
            $out[] = $item;
        }
        return $out;
    }

    public function findById(string $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM admin_users WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) {
            return null;
        }
        $item = $this->map($row);
        $item['modules'] = $this->modulesFor((string) $item['id']);
        return $item;
    }

    public function findByEmail(string $email): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM admin_users WHERE LOWER(email) = LOWER(?) LIMIT 1');
        $st->execute([$email]);
        $row = $st->fetch();
        if (!$row) {
            return null;
        }
        $item = $this->map($row);
        $item['modules'] = $this->modulesFor((string) $item['id']);
        return $item;
    }

    public function save(array $record): void
    {
        $this->upsert($record);
        if (isset($record['modules']) && is_array($record['modules'])) {
            $this->setModules((string) $record['id'], array_values($record['modules']));
        }
    }

    public function delete(string $id): void
    {
        $pdo = Database::pdo();
        $pdo->prepare('DELETE FROM admin_user_modules WHERE user_id = ?')->execute([$id]);
        $pdo->prepare('DELETE FROM admin_users WHERE id = ?')->execute([$id]);
    }

    public function modulesFor(string $id): array
    {
        try {
            $st = Database::pdo()->prepare('SELECT module_key FROM admin_user_modules WHERE user_id = ? ORDER BY module_key');
            $st->execute([$id]);
            return array_map('strval', $st->fetchAll(\PDO::FETCH_COLUMN));
        } catch (\Throwable) {
            return [];
        }
    }

    public function setModules(string $id, array $modules): void
    {
        $pdo = Database::pdo();
        $pdo->prepare('DELETE FROM admin_user_modules WHERE user_id = ?')->execute([$id]);
        $st = $pdo->prepare('INSERT INTO admin_user_modules (user_id, module_key) VALUES (?, ?)');
        foreach (array_unique($modules) as $key) {
            $key = (string) $key;
            if ($key === '') {
                continue;
            }
            $st->execute([$id, $key]);
        }
    }

    /** @return array<string, list<string>> */
    private function modulesByUser(): array
    {
        try {
            $rows = Database::pdo()->query('SELECT user_id, module_key FROM admin_user_modules')->fetchAll();
        } catch (\Throwable) {
            return [];
        }
        $out = [];
        foreach ($rows as $row) {
            $out[(string) $row['user_id']][] = (string) $row['module_key'];
        }
        return $out;
    }

    public function countByRole(string $role): int
    {
        $st = Database::pdo()->prepare('SELECT COUNT(*) FROM admin_users WHERE role = ?');
        $st->execute([$role]);
        return (int) $st->fetchColumn();
    }

    public function update(string $id, array $patch): void
    {
        $map = [
            'name' => 'name',
            'email' => 'email',
            'role' => 'role',
            'passwordHash' => 'password_hash',
            'isActive' => 'is_active',
            'failedLogins' => 'failed_logins',
            'lockedUntil' => 'locked_until',
            'mustChangePassword' => 'must_change_password',
        ];
        $sets = ['updated_at = NOW()'];
        $params = [];
        foreach ($patch as $k => $v) {
            if (!isset($map[$k])) {
                continue;
            }
            $col = $map[$k];
            if ($k === 'isActive' || $k === 'mustChangePassword') {
                $v = $v ? 1 : 0;
            } elseif ($k === 'lockedUntil') {
                $v = is_string($v) && $v !== '' ? Database::toSqlDateTime($v) : null;
            }
            $sets[] = $col . ' = ?';
            $params[] = $v;
        }
        if (count($params) === 0) {
            return;
        }
        $params[] = $id;
        Database::pdo()->prepare('UPDATE admin_users SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($params);
    }

    public function isThrottled(string $email): bool
    {
        $st = Database::pdo()->prepare('SELECT locked_until FROM login_throttle WHERE email = ? LIMIT 1');
        $st->execute([strtolower($email)]);
        $until = $st->fetchColumn();
        if (!$until) {
            return false;
        }
        return strtotime((string) $until) > time();
    }

    public function registerFailure(string $email, int $maxAttempts, int $lockSeconds): bool
    {
        $email = strtolower($email);
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT attempt_count FROM login_throttle WHERE email = ? LIMIT 1');
        $st->execute([$email]);
        $count = (int) $st->fetchColumn();
        $count++;
        $locked = null;
        $lockedOut = false;
        if ($count >= $maxAttempts) {
            $locked = date('Y-m-d H:i:s', time() + $lockSeconds);
            $count = 0;
            $lockedOut = true;
        }
        $pdo->prepare(
            'INSERT INTO login_throttle (email, attempt_count, locked_until, last_attempt_at)
             VALUES (?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE attempt_count = VALUES(attempt_count), locked_until = VALUES(locked_until), last_attempt_at = VALUES(last_attempt_at)'
        )->execute([$email, $count, $locked]);
        return $lockedOut;
    }

    public function clearThrottle(string $email): void
    {
        Database::pdo()->prepare('DELETE FROM login_throttle WHERE email = ?')->execute([strtolower($email)]);
    }

    public function upsert(array $record): void
    {
        Database::pdo()->prepare(
            'INSERT INTO admin_users (
                id, email, name, role, password_hash, is_active, failed_logins, locked_until,
                must_change_password, created_at, updated_at
            ) VALUES (?,?,?,?,?,?,?,?,?,?,?)
            ON DUPLICATE KEY UPDATE
                email = VALUES(email),
                name = VALUES(name),
                role = VALUES(role),
                password_hash = VALUES(password_hash),
                is_active = VALUES(is_active),
                failed_logins = VALUES(failed_logins),
                locked_until = VALUES(locked_until),
                must_change_password = VALUES(must_change_password),
                updated_at = VALUES(updated_at)'
        )->execute([
            $record['id'],
            $record['email'],
            $record['name'],
            $record['role'] ?? 'editor',
            $record['passwordHash'],
            !empty($record['isActive']) ? 1 : 0,
            (int) ($record['failedLogins'] ?? 0),
            Database::toSqlDateTime(isset($record['lockedUntil']) ? (string) $record['lockedUntil'] : null),
            !empty($record['mustChangePassword']) ? 1 : 0,
            Database::toSqlDateTime((string) ($record['createdAt'] ?? date('c'))) ?? date('Y-m-d H:i:s'),
            Database::toSqlDateTime((string) ($record['updatedAt'] ?? date('c'))) ?? date('Y-m-d H:i:s'),
        ]);
    }

    /** @param array<string, mixed> $row */
    private function map(array $row): array
    {
        return [
            'id' => $row['id'],
            'email' => $row['email'],
            'name' => $row['name'],
            'role' => $row['role'],
            'passwordHash' => $row['password_hash'],
            'isActive' => (bool) $row['is_active'],
            'failedLogins' => (int) $row['failed_logins'],
            'lockedUntil' => $row['locked_until'] ? Database::fromSql($row['locked_until']) : null,
            'mustChangePassword' => (bool) $row['must_change_password'],
            'createdAt' => Database::fromSql($row['created_at'] ?? null),
            'updatedAt' => Database::fromSql($row['updated_at'] ?? null),
        ];
    }
}
