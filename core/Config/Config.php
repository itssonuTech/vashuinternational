<?php

declare(strict_types=1);

namespace Gl\Config;

final class Config
{
    /** @var array<string, mixed> */
    private static array $data = [];

    public static function load(string $path): void
    {
        if (!is_file($path)) {
            throw new \RuntimeException('Missing config: ' . $path);
        }
        $data = require $path;
        if (!is_array($data)) {
            throw new \RuntimeException('Config must return an array.');
        }
        self::$data = $data;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$data[$key] ?? $default;
    }

    /** @return array<string, mixed> */
    public static function all(): array
    {
        return self::$data;
    }
}
