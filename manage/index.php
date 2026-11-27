<?php

declare(strict_types=1);

require dirname(__DIR__) . '/core/bootstrap.php';
require __DIR__ . '/lib/helpers.php';

use Gl\Auth\Session;
use Gl\Domain\ValidationException;
use Gl\Import\RbacInstaller;
use Gl\Support\Logger;

$auth = manage_auth();
Session::start($auth->basePath() . '/');
RbacInstaller::ensure();

$route = resolve_manage_route($auth->basePath());
$segments = $route === '' ? [] : explode('/', $route);
$section = $segments[0] ?? '';

/** Route table: section => [handler file, requires auth, module key or false] */
$routes = [
    '' => ['dashboard', true, 'dashboard'],
    'dashboard' => ['dashboard', true, 'dashboard'],
    'login' => ['login', false, false],
    'logout' => ['logout', false, false],
    'home-cms' => ['home_cms', true, 'home_cms'],
    'about-cms' => ['about_cms', true, 'about_cms'],
    'bookings' => ['bookings', true, false],
    'slider-cms' => ['slider_cms', true, false],
    'rooms' => ['rooms', true, 'rooms'],
    'testimonials' => ['testimonials', true, false],
    'testimonial-cms' => ['testimonials', true, false],
    'gallery-cms' => ['gallery_cms', true, 'gallery_cms'],
    'restaurant-cms' => ['restaurant_cms', true, 'restaurant_cms'],
    'contact-cms' => ['contact_cms', true, 'contact_cms'],
    'media' => ['media', true, 'media'],
    'settings' => ['settings', true, 'settings'],
    'import' => ['import', true, 'import'],
    'profile' => ['profile', true, false],
    'system' => ['system', true, 'system'],
    'users' => ['users', true, 'users'],
    'roles' => ['roles', true, 'roles'],
];

try {
    if (!isset($routes[$section])) {
        http_response_code(404);
        render('404', ['title' => 'Not found'], $auth->check() ? 'app' : 'guest');
        exit;
    }

    [$handler, $needsAuth, $module] = $routes[$section];

    if ($needsAuth) {
        if (!$auth->check()) {
            if (wants_json()) {
                json_response(['ok' => false, 'error' => 'Not signed in.'], 401);
            }
            redirect('login');
        }
        if (is_string($module) && $module !== '' && !$auth->can($module)) {
            if (in_array($section, ['', 'dashboard'], true)) {
                redirect($auth->homePath());
            }
            http_response_code(403);
            render('403', ['title' => 'Forbidden']);
            exit;
        }
    }

    $sub = array_slice($segments, 1);
    require GL_MANAGE . '/pages/' . $handler . '.php';
} catch (ValidationException $e) {
    if (wants_json()) {
        json_response(['ok' => false, 'errors' => $e->errors()], 422);
    }
    flash_set('error', implode(' ', $e->errors()));
    redirect($_SERVER['HTTP_REFERER'] ?? manage_url('dashboard'));
} catch (Throwable $e) {
    Logger::error('manage_exception', ['route' => $route, 'message' => $e->getMessage(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
    if (wants_json()) {
        json_response(['ok' => false, 'error' => 'Unexpected server error.'], 500);
    }
    http_response_code(500);
    $isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
    echo '<h1>Unexpected error</h1>';
    if ($isLocal) {
        echo '<pre>' . e($e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine()) . '</pre>';
    }
}

function resolve_manage_route(string $basePath): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $uri = rawurldecode($uri);
    
    // Strip admin or manage prefix cleanly
    if ($basePath !== '' && str_starts_with($uri, $basePath)) {
        $uri = substr($uri, strlen($basePath));
    } elseif (str_starts_with($uri, '/admin')) {
        $uri = substr($uri, 6);
    } elseif (str_starts_with($uri, '/manage')) {
        $uri = substr($uri, 7);
    }

    $uri = trim($uri, '/');
    if ($uri === 'index.php') {
        $uri = '';
    }
    if ($uri === '' && isset($_GET['r']) && is_string($_GET['r'])) {
        $uri = trim($_GET['r'], '/');
    }
    return $uri;
}
