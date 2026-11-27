<?php

declare(strict_types=1);

namespace Gl\Support;

use Gl\Config\Config;
use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = (string) Config::get('db_host', '127.0.0.1');
        $port = (int) Config::get('db_port', 3306);
        $name = (string) Config::get('db_name', 'vashuinternational');
        $user = (string) Config::get('db_user', 'root');
        $pass = (string) Config::get('db_pass', '');
        $charset = (string) Config::get('db_charset', 'utf8mb4');

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);

        try {
            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES ' . $charset,
            ]);
        } catch (PDOException $e) {
            throw new \RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
        }

        return self::$pdo;
    }

    public static function reset(): void
    {
        self::$pdo = null;
    }

    public static function toSqlDateTime(?string $iso): ?string
    {
        if ($iso === null || trim($iso) === '') {
            return null;
        }
        $ts = strtotime($iso);
        return $ts ? date('Y-m-d H:i:s', $ts) : null;
    }

    public static function toSqlDate(?string $iso): ?string
    {
        if ($iso === null || trim($iso) === '') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $iso)) {
            return $iso;
        }
        $ts = strtotime($iso);
        return $ts ? date('Y-m-d', $ts) : null;
    }

    public static function fromSql(?string $sql): string
    {
        if ($sql === null || $sql === '') {
            return '';
        }
        $ts = strtotime($sql);
        return $ts ? date('c', $ts) : $sql;
    }
}
