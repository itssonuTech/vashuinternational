<?php

declare(strict_types=1);

// Production Error Handling & Logging (Never display raw errors to visitors)
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);
ini_set('log_errors', '1');

$logDir = dirname(__DIR__) . '/backend/logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
ini_set('error_log', $logDir . '/error.log');

define('GL_ROOT', dirname(__DIR__));
define('GL_CORE', GL_ROOT . '/core');
define('GL_STORAGE', GL_ROOT . '/storage');
define('GL_UPLOADS', GL_ROOT . '/uploads');
define('GL_MANAGE', GL_ROOT . '/manage');

spl_autoload_register(static function (string $class): void {
    $prefix = 'Gl\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = GL_CORE . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

use Gl\Config\Config;
use Gl\Support\Paths;

Config::load(GL_STORAGE . '/config.local.php');
date_default_timezone_set((string) Config::get('timezone', 'Asia/Kolkata'));

Paths::boot(GL_ROOT, GL_STORAGE, GL_UPLOADS, GL_MANAGE);
