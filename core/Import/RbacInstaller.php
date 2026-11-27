<?php

declare(strict_types=1);

namespace Gl\Import;

use Gl\Auth\Modules;
use Gl\Repositories\Json\JsonRoleRepository;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Database;
use Gl\Support\Str;

final class RbacInstaller
{
    public static function ensure(): void
    {
        if (RepositoryFactory::driver() !== 'mysql') {
            new JsonRoleRepository();
            return;
        }
        try {
            $pdo = Database::pdo();
        } catch (\Throwable) {
            return;
        }
        try {
            $exists = $pdo->query("SHOW TABLES LIKE 'admin_roles'")->fetch();
            if (!$exists) {
                self::applySchema();
            }
            self::widenUserRoleColumn();
            self::ensureUserModulesTable();
            self::seed();
            self::promoteOwners();
        } catch (\Throwable) {
            Database::reset();
        }
    }

    public static function applySchema(): void
    {
        $sqlFile = GL_CORE . '/migrations/002_rbac.sql';
        if (!is_file($sqlFile)) {
            throw new \RuntimeException('Missing schema file: ' . $sqlFile);
        }
        $sql = (string) file_get_contents($sqlFile);
        $pdo = Database::pdo();
        foreach (SchemaInstaller::splitStatements($sql) as $statement) {
            $pdo->exec($statement);
        }
    }

    private static function widenUserRoleColumn(): void
    {
        $pdo = Database::pdo();
        $st = $pdo->query("SHOW COLUMNS FROM admin_users LIKE 'role'");
        $col = $st ? $st->fetch() : false;
        if (!is_array($col)) {
            return;
        }
        $type = strtolower((string) ($col['Type'] ?? ''));
        if (str_contains($type, 'varchar')) {
            return;
        }
        $pdo->exec("ALTER TABLE admin_users MODIFY COLUMN role VARCHAR(60) NOT NULL DEFAULT 'editor'");
    }

    private static function ensureUserModulesTable(): void
    {
        Database::pdo()->exec(
            'CREATE TABLE IF NOT EXISTS admin_user_modules (
                user_id VARCHAR(40) NOT NULL,
                module_key VARCHAR(40) NOT NULL,
                PRIMARY KEY (user_id, module_key),
                KEY idx_user_modules_key (module_key),
                CONSTRAINT fk_user_modules_user FOREIGN KEY (user_id) REFERENCES admin_users (id) ON DELETE CASCADE
             ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    private static function seed(): void
    {
        $roles = RepositoryFactory::roles();
        $now = Str::now();
        if ($roles->findBySlug('super_admin') === null) {
            $roles->save([
                'id' => 'role_super_admin',
                'slug' => 'super_admin',
                'name' => 'Super admin',
                'description' => 'Full access. Manages users, roles, and every module.',
                'isSystem' => true,
                'modules' => Modules::keys(),
                'createdAt' => $now,
                'updatedAt' => $now,
            ]);
        }
        if ($roles->findBySlug('admin') === null) {
            $roles->save([
                'id' => 'role_admin',
                'slug' => 'admin',
                'name' => 'Admin',
                'description' => 'Full access. Manages users, roles, and every module.',
                'isSystem' => true,
                'modules' => Modules::keys(),
                'createdAt' => $now,
                'updatedAt' => $now,
            ]);
        }
    }

    private static function promoteOwners(): void
    {
        Database::pdo()->exec("UPDATE admin_users SET role = 'super_admin' WHERE role = 'owner'");
    }
}
