<?php

declare(strict_types=1);

namespace Gl\Import;

use Gl\Config\Config;
use Gl\Support\Database;
use PDO;
use PDOException;

final class SchemaInstaller
{
    public static function apply(): void
    {
        $name = self::databaseName();
        $pdo = self::serverPdo();
        $pdo->exec(
            'CREATE DATABASE IF NOT EXISTS `' . $name . '`
             CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
        );
        $pdo->exec('USE `' . $name . '`');

        foreach (['001_schema.sql', '002_rbac.sql'] as $file) {
            $sqlFile = GL_CORE . '/migrations/' . $file;
            if (!is_file($sqlFile)) {
                throw new \RuntimeException('Missing schema file: ' . $sqlFile);
            }
            $sql = (string) file_get_contents($sqlFile);
            foreach (self::splitStatements($sql) as $statement) {
                $pdo->exec($statement);
            }
        }
        Database::reset();
        RbacInstaller::ensure();
    }

    public static function isReady(): bool
    {
        try {
            Database::pdo()->query('SELECT 1 FROM rooms LIMIT 1');
            return true;
        } catch (\Throwable) {
            Database::reset();
            return false;
        }
    }

    private static function serverPdo(): PDO
    {
        $host = (string) Config::get('db_host', '127.0.0.1');
        $port = (int) Config::get('db_port', 3306);
        $user = (string) Config::get('db_user', 'root');
        $pass = (string) Config::get('db_pass', '');
        $charset = (string) Config::get('db_charset', 'utf8mb4');
        $dsn = sprintf('mysql:host=%s;port=%d;charset=%s', $host, $port, $charset);

        try {
            return new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES ' . $charset,
            ]);
        } catch (PDOException $e) {
            throw new \RuntimeException('Cannot connect to MySQL: ' . $e->getMessage(), 0, $e);
        }
    }

    public static function databaseName(): string
    {
        $name = (string) Config::get('db_name', 'vashuinternational');
        if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
            throw new \RuntimeException('Invalid database name.');
        }
        return $name;
    }

    /** @return array<int, string> */
    public static function splitStatements(string $sql): array
    {
        $sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
        $parts = preg_split('/;\s*$/m', $sql) ?: [];
        $out = [];
        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            if (preg_match('/^(CREATE DATABASE|USE)\b/i', $part)) {
                continue;
            }
            $out[] = $part;
        }
        return $out;
    }
}
