<?php

declare(strict_types=1);

namespace Gl\Auth;

use Gl\Config\Config;

final class Session
{
    public static function start(?string $cookiePath = null): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $name = (string) Config::get('session_name', 'GL_MANAGE_SESS');
        $lifetime = (int) Config::get('session_lifetime', 7200);
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || ((int) ($_SERVER['SERVER_PORT'] ?? 80) === 443);

        $path = $cookiePath ?: '/manage/';
        if (!str_ends_with($path, '/')) {
            $path .= '/';
        }

        session_name($name);
        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => $path,
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_httponly', '1');

        $sessionPath = realpath(__DIR__ . '/../../storage/sessions');
        if ($sessionPath && is_dir($sessionPath)) {
            @session_save_path($sessionPath);
        }

        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }

        if (!isset($_SESSION['_created'])) {
            $_SESSION['_created'] = time();
        } elseif (time() - (int) $_SESSION['_created'] > $lifetime) {
            self::regenerate();
            $_SESSION['_created'] = time();
        }
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'] ?? '/manage/',
                'secure' => (bool) ($params['secure'] ?? false),
                'httponly' => (bool) ($params['httponly'] ?? true),
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }
}
