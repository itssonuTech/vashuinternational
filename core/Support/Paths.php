<?php

declare(strict_types=1);

namespace Gl\Support;

final class Paths
{
    private static string $root = '';
    private static string $storage = '';
    private static string $uploads = '';
    private static string $manage = '';

    public static function boot(string $root, string $storage, string $uploads, string $manage): void
    {
        self::$root = $root;
        self::$storage = $storage;
        self::$uploads = $uploads;
        self::$manage = $manage;
    }

    public static function root(): string
    {
        return self::$root;
    }

    public static function storage(): string
    {
        return self::$storage;
    }

    public static function uploads(): string
    {
        return self::$uploads;
    }

    public static function manage(): string
    {
        return self::$manage;
    }

    public static function content(string $file): string
    {
        return self::$storage . '/content/' . ltrim($file, '/');
    }

    public static function auth(string $file): string
    {
        return self::$storage . '/auth/' . ltrim($file, '/');
    }

    public static function logs(string $file = ''): string
    {
        $base = self::$storage . '/logs';
        return $file === '' ? $base : $base . '/' . ltrim($file, '/');
    }
}
