<?php

declare(strict_types=1);

namespace Database;

use PDO;
use PDOException;

final class Connection
{
    private static ?PDO $pdo = null;

    /**
     * Load environment variables from .env file if available
     */
    private static function loadEnv(string $envPath): array
    {
        $env = [];
        if (file_exists($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                $parts = explode('=', $line, 2);
                if (count($parts) === 2) {
                    $key = trim($parts[0]);
                    $val = trim($parts[1]);
                    $val = trim($val, '"\'');
                    $env[$key] = $val;
                }
            }
        }
        return $env;
    }

    /**
     * Get or initialize PDO singleton instance
     */
    public static function get(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $root = dirname(__DIR__);
        $env = self::loadEnv($root . '/.env');

        /*
        |--------------------------------------------------------------------------
        | InfinityFree / Production Database Credentials
        |--------------------------------------------------------------------------
        | Credentials are automatically read from .env if present.
        | If not using .env, you can also paste your InfinityFree details directly:
        |   DB_HOST = "sqlXXX.infinityfree.com" (InfinityFree MySQL Hostname)
        |   DB_NAME = "epiz_XXXXXX_vashu_db"    (Your created database name)
        |   DB_USER = "epiz_XXXXXX"             (vPanel MySQL username)
        |   DB_PASS = "YourVpanelPassword"      (vPanel account password)
        |   DB_PORT = 3306
        */
        $host = $env['DB_HOST'] ?? '127.0.0.1';
        $port = (int)($env['DB_PORT'] ?? 3306);
        $dbname = $env['DB_NAME'] ?? 'vashu_international_hotel_db';
        $user = $env['DB_USER'] ?? 'root';
        $pass = $env['DB_PASS'] ?? '';
        $charset = $env['DB_CHARSET'] ?? 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

        try {
            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE utf8mb4_unicode_ci",
            ]);
        } catch (PDOException $e) {
            // Re-throw or provide fallback depending on environment
            throw new PDOException("Database connection failed: " . $e->getMessage(), (int)$e->getCode());
        }

        return self::$pdo;
    }

    public static function reset(): void
    {
        self::$pdo = null;
    }
}
