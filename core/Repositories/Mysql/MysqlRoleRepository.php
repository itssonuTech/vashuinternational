<?php

declare(strict_types=1);

namespace Gl\Repositories\Mysql;

use Gl\Contracts\RoleRepository;
use Gl\Support\Database;

final class MysqlRoleRepository implements RoleRepository
{
    public function all(): array
    {
        $rows = Database::pdo()->query(
            'SELECT * FROM admin_roles ORDER BY is_system DESC, name ASC'
        )->fetchAll();
        $modules = $this->modulesByRole();
        $out = [];
        foreach ($rows as $row) {
            $mapped = $this->map($row);
            $mapped['modules'] = $modules[$mapped['id']] ?? [];
            $out[] = $mapped;
        }
        return $out;
    }

    public function find(string $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM admin_roles WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        if (!$row) {
            return null;
        }
        $mapped = $this->map($row);
        $mapped['modules'] = $this->modulesForId($id);
        return $mapped;
    }

    public function findBySlug(string $slug): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM admin_roles WHERE slug = ? LIMIT 1');
        $st->execute([$slug]);
        $row = $st->fetch();
        if (!$row) {
            return null;
        }
        $mapped = $this->map($row);
        $mapped['modules'] = $this->modulesForId((string) $mapped['id']);
        return $mapped;
    }

    public function save(array $record): void
    {
        Database::pdo()->prepare(
            'INSERT INTO admin_roles (id, slug, name, description, is_system, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                slug = VALUES(slug),
                name = VALUES(name),
                description = VALUES(description),
                is_system = VALUES(is_system),
                updated_at = VALUES(updated_at)'
        )->execute([
            $record['id'],
            $record['slug'],
            $record['name'],
            $record['description'] ?? '',
            !empty($record['isSystem']) ? 1 : 0,
            Database::toSqlDateTime((string) ($record['createdAt'] ?? date('c'))) ?? date('Y-m-d H:i:s'),
            Database::toSqlDateTime((string) ($record['updatedAt'] ?? date('c'))) ?? date('Y-m-d H:i:s'),
        ]);
        if (isset($record['modules']) && is_array($record['modules'])) {
            $this->setModules((string) $record['id'], array_values($record['modules']));
        }
    }

    public function delete(string $id): void
    {
        Database::pdo()->prepare('DELETE FROM admin_roles WHERE id = ?')->execute([$id]);
    }

    public function setModules(string $roleId, array $modules): void
    {
        $pdo = Database::pdo();
        $pdo->prepare('DELETE FROM admin_role_modules WHERE role_id = ?')->execute([$roleId]);
        $st = $pdo->prepare('INSERT INTO admin_role_modules (role_id, module_key) VALUES (?, ?)');
        foreach (array_unique($modules) as $key) {
            $key = (string) $key;
            if ($key === '') {
                continue;
            }
            $st->execute([$roleId, $key]);
        }
    }

    public function modulesFor(string $slug): array
    {
        $st = Database::pdo()->prepare(
            'SELECT m.module_key
             FROM admin_role_modules m
             INNER JOIN admin_roles r ON r.id = m.role_id
             WHERE r.slug = ?
             ORDER BY m.module_key'
        );
        $st->execute([$slug]);
        return array_map('strval', $st->fetchAll(\PDO::FETCH_COLUMN));
    }

    /** @return array<string, list<string>> */
    private function modulesByRole(): array
    {
        $rows = Database::pdo()->query('SELECT role_id, module_key FROM admin_role_modules')->fetchAll();
        $out = [];
        foreach ($rows as $row) {
            $out[(string) $row['role_id']][] = (string) $row['module_key'];
        }
        return $out;
    }

    /** @return list<string> */
    private function modulesForId(string $id): array
    {
        $st = Database::pdo()->prepare('SELECT module_key FROM admin_role_modules WHERE role_id = ? ORDER BY module_key');
        $st->execute([$id]);
        return array_map('strval', $st->fetchAll(\PDO::FETCH_COLUMN));
    }

    /** @param array<string, mixed> $row */
    private function map(array $row): array
    {
        return [
            'id' => $row['id'],
            'slug' => $row['slug'],
            'name' => $row['name'],
            'description' => (string) ($row['description'] ?? ''),
            'isSystem' => (bool) $row['is_system'],
            'createdAt' => Database::fromSql($row['created_at'] ?? null),
            'updatedAt' => Database::fromSql($row['updated_at'] ?? null),
        ];
    }
}
