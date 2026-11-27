<?php

declare(strict_types=1);

namespace Gl\Support;

final class Str
{
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function slug(string $value): string
    {
        $value = trim($value);
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
            if (is_string($converted) && $converted !== '') {
                $value = $converted;
            }
        }
        $value = strtolower($value);
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        $value = trim($value, '-');
        $value = preg_replace('/-{2,}/', '-', $value) ?? '';
        return substr($value, 0, 180);
    }

    public static function isValidSlug(string $slug): bool
    {
        return (bool) preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) && strlen($slug) <= 180;
    }

    public static function id(string $prefix): string
    {
        // Time-sortable, URL-safe identifier (ULID-like without external deps)
        $time = base_convert((string) (int) (microtime(true) * 1000), 10, 36);
        $rand = bin2hex(random_bytes(5));
        return $prefix . '_' . str_pad($time, 9, '0', STR_PAD_LEFT) . $rand;
    }

    public static function now(): string
    {
        return date('c');
    }

    public static function limit(string $value, int $max): string
    {
        if (mb_strlen($value) <= $max) {
            return $value;
        }
        return rtrim(mb_substr($value, 0, $max - 1)) . '…';
    }
}
