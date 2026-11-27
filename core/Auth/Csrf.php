<?php

declare(strict_types=1);

namespace Gl\Auth;

use Gl\Config\Config;

final class Csrf
{
    public static function token(): string
    {
        $key = (string) Config::get('csrf_token_key', '_csrf');
        if (empty($_SESSION[$key]) || !is_string($_SESSION[$key])) {
            $_SESSION[$key] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$key];
    }

    public static function field(): string
    {
        $key = (string) Config::get('csrf_token_key', '_csrf');
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="' . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . '" value="' . $token . '">';
    }

    public static function validate(?string $token): bool
    {
        $key = (string) Config::get('csrf_token_key', '_csrf');
        $sessionToken = $_SESSION[$key] ?? '';
        if (!is_string($sessionToken) || $sessionToken === '' || !is_string($token) || $token === '') {
            return false;
        }
        return hash_equals($sessionToken, $token);
    }
}
