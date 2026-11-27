<?php

declare(strict_types=1);

use Gl\Auth\Auth;
use Gl\Auth\Csrf;
use Gl\Config\Config;
use Gl\Support\Str;

function e(mixed $value): string
{
    return Str::e($value);
}

function manage_auth(): Auth
{
    static $auth = null;
    return $auth ??= new Auth();
}

function manage_url(string $path = ''): string
{
    return manage_auth()->manageUrl($path);
}

function can(string $module): bool
{
    return manage_auth()->can($module);
}

function site_base(): string
{
    // /vashuinternational/manage -> /vashuinternational ; /manage -> ''
    $base = dirname(manage_auth()->basePath());
    return $base === '/' || $base === '\\' || $base === '.' ? '' : $base;
}

function site_url(string $path = ''): string
{
    return site_base() . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . (str_starts_with($path, 'http') || str_starts_with($path, '/') ? $path : manage_url($path)));
    exit;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

/** @return array<int, array{type: string, message: string}> */
function flash_pull(): array
{
    $flash = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return is_array($flash) ? $flash : [];
}

function csrf_check(): void
{
    $key = (string) Config::get('csrf_token_key', '_csrf');
    $token = $_POST[$key] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
    if (!Csrf::validate(is_string($token) ? $token : null)) {
        if (wants_json()) {
            json_response(['ok' => false, 'error' => 'Invalid or expired form token. Reload the page.'], 419);
        }
        http_response_code(419);
        flash_set('error', 'Your session token expired. Please try again.');
        redirect($_SERVER['HTTP_REFERER'] ?? manage_url('dashboard'));
    }
}

function wants_json(): bool
{
    $accept = (string) ($_SERVER['HTTP_ACCEPT'] ?? '');
    $xhr = (string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
    return str_contains($accept, 'application/json') || strtolower($xhr) === 'xmlhttprequest';
}

/** @param array<string, mixed> $data */
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function post(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $default;
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Render a view inside a layout.
 * @param array<string, mixed> $data
 */
function render(string $view, array $data = [], string $layout = 'app'): void
{
    $auth = manage_auth();
    $data += [
        'title' => 'Manage',
        'auth' => $auth,
        'user' => $auth->user(),
        'appName' => (string) Config::get('app_name', 'VashuInternationalhotel Manage'),
        'active' => $data['active'] ?? '',
        'flashes' => flash_pull(),
        'errors' => $data['errors'] ?? [],
    ];
    extract($data, EXTR_SKIP);
    $viewFile = GL_MANAGE . '/views/' . $view . '.php';
    $layoutFile = GL_MANAGE . '/views/layouts/' . $layout . '.php';
    if (!is_file($viewFile) || !is_file($layoutFile)) {
        http_response_code(500);
        echo 'View missing: ' . e($view);
        exit;
    }
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    require $layoutFile;
}

/** @param array<string, string> $errors */
function field_error(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }
    return '<div class="field-error">' . e($errors[$field]) . '</div>';
}

function old(string $key, mixed $default = ''): string
{
    $v = $_POST[$key] ?? $default;
    return e(is_scalar($v) ? (string) $v : '');
}

function image_url(string $path): string
{
    if ($path === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $segments = array_map('rawurlencode', explode('/', str_replace('\\', '/', ltrim($path, '/'))));
    return site_url(implode('/', $segments));
}

function format_time_ago(string $iso): string
{
    $ts = strtotime($iso);
    if ($ts === false) {
        return $iso;
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return 'Just now';
    }
    if ($diff < 3600) {
        $m = (int) floor($diff / 60);
        return $m . ' min ago';
    }
    if ($diff < 86400) {
        $h = (int) floor($diff / 3600);
        return $h . ' hour' . ($h === 1 ? '' : 's') . ' ago';
    }
    if ($diff < 172800) {
        return 'Yesterday';
    }
    return date('d M Y', $ts);
}

function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 1) . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024) . ' KB';
    }
    return $bytes . ' B';
}
