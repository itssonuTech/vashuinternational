<?php

declare(strict_types=1);

namespace Gl\Repositories;

use Gl\Config\Config;
use Gl\Contracts\MediaRepository;
use Gl\Contracts\RoleRepository;
use Gl\Contracts\RoomRepository;
use Gl\Contracts\SettingsRepository;
use Gl\Contracts\UserRepository;
use Gl\Repositories\Json\JsonMediaRepository;
use Gl\Repositories\Json\JsonRoleRepository;
use Gl\Repositories\Json\JsonRoomRepository;
use Gl\Repositories\Json\JsonSettingsRepository;
use Gl\Repositories\Json\JsonUserRepository;
use Gl\Repositories\Mysql\MysqlMediaRepository;
use Gl\Repositories\Mysql\MysqlRoleRepository;
use Gl\Repositories\Mysql\MysqlRoomRepository;
use Gl\Repositories\Mysql\MysqlSettingsRepository;
use Gl\Repositories\Mysql\MysqlUserRepository;
use Gl\Support\Paths;

/**
 * Single switch point for the storage backend (json | mysql).
 */
final class RepositoryFactory
{
    /** @var array<string, object> */
    private static array $instances = [];

    public static function rooms(): RoomRepository
    {
        return self::$instances['rooms'] ??= match (self::driver()) {
            'mysql' => new MysqlRoomRepository(),
            default => new JsonRoomRepository(Paths::content('rooms.json')),
        };
    }

    public static function media(): MediaRepository
    {
        return self::$instances['media'] ??= match (self::driver()) {
            'mysql' => new MysqlMediaRepository(),
            default => new JsonMediaRepository(Paths::content('media_index.json')),
        };
    }

    public static function settings(): SettingsRepository
    {
        return self::$instances['settings'] ??= match (self::driver()) {
            'mysql' => new MysqlSettingsRepository(),
            default => new JsonSettingsRepository(Paths::content('settings.json')),
        };
    }

    public static function users(): UserRepository
    {
        return self::$instances['users'] ??= match (self::driver()) {
            'mysql' => new MysqlUserRepository(),
            default => new JsonUserRepository(),
        };
    }

    public static function roles(): RoleRepository
    {
        return self::$instances['roles'] ??= match (self::driver()) {
            'mysql' => new MysqlRoleRepository(),
            default => new JsonRoleRepository(),
        };
    }

    public static function reset(): void
    {
        self::$instances = [];
    }

    public static function driver(): string
    {
        $driver = strtolower((string) Config::get('storage_driver', 'json'));
        return in_array($driver, ['json', 'mysql'], true) ? $driver : 'json';
    }
}
