<?php

declare(strict_types=1);

namespace Config;

use Gl\Config\Config as BaseConfig;

final class Database
{
    private static ?\PDO $pdo = null;

    public static function connect(): \PDO
    {
        if (self::$pdo instanceof \PDO) {
            return self::$pdo;
        }

        $host = (string)BaseConfig::get('db_host', '127.0.0.1');
        $port = (int)BaseConfig::get('db_port', 3306);
        $dbname = (string)BaseConfig::get('db_name', 'vashu_international_hotel_db');
        $user = (string)BaseConfig::get('db_user', 'root');
        $pass = (string)BaseConfig::get('db_pass', '');
        $charset = (string)BaseConfig::get('db_charset', 'utf8mb4');

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
        self::$pdo = new \PDO($dsn, $user, $pass, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES => false,
            \PDO::ATTR_TIMEOUT => 3,
        ]);

        return self::$pdo;
    }
}
