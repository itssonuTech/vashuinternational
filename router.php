<?php

declare(strict_types=1);

/**
 * Vashu International Hotel - Central Router
 * Cleanly routes requests across the 3 distinct layers:
 *   - /frontend/ (Public UI, Pages, Components, Assets)
 *   - /backend/ (APIs, Server Controllers, Admin Panel)
 *   - /database/ (Database connection & migrations)
 */

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// 1. Static file handling: serve existing physical files directly
if ($uri !== '/' && file_exists(__DIR__ . $uri) && is_file(__DIR__ . $uri)) {
    return false;
}

// 2. Check static file inside /frontend/assets/
if (str_starts_with($uri, '/assets/')) {
    $frontendAsset = __DIR__ . '/frontend' . $uri;
    if (file_exists($frontendAsset) && is_file($frontendAsset)) {
        // Serve through PHP with correct mime type if router is running
        $ext = pathinfo($frontendAsset, PATHINFO_EXTENSION);
        $mimes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'svg' => 'image/svg+xml',
            'woff2' => 'font/woff2',
            'woff' => 'font/woff',
            'ttf' => 'font/ttf',
        ];
        if (isset($mimes[$ext])) {
            header("Content-Type: {$mimes[$ext]}");
        }
        readfile($frontendAsset);
        return true;
    }
}

// 2b. Check admin assets inside /manage/assets/ or /admin/assets/
if (str_starts_with($uri, '/admin/assets/') || str_starts_with($uri, '/manage/assets/')) {
    $assetFile = __DIR__ . '/manage/assets/' . basename($uri);
    if (file_exists($assetFile) && is_file($assetFile)) {
        $ext = pathinfo($assetFile, PATHINFO_EXTENSION);
        $mimes = [
            'css' => 'text/css; charset=utf-8',
            'js' => 'application/javascript; charset=utf-8',
            'png' => 'image/png',
            'svg' => 'image/svg+xml',
        ];
        if (isset($mimes[$ext])) {
            header("Content-Type: {$mimes[$ext]}");
        }
        readfile($assetFile);
        return true;
    }
}

// 3. Backend API Endpoints (/api/book-room, /api/contact, /api/auth)
if ($uri === '/api/book-room' || $uri === '/api-booking.php' || $uri === '/backend/api/book-room.php') {
    include __DIR__ . '/backend/api/book-room.php';
    return true;
}

if ($uri === '/api/contact' || $uri === '/backend/api/contact-submit.php') {
    include __DIR__ . '/backend/api/contact-submit.php';
    return true;
}

if ($uri === '/api/auth' || $uri === '/backend/api/auth.php') {
    include __DIR__ . '/backend/api/auth.php';
    return true;
}

// 4. Backend Admin Panel (/admin, /admin/*, /manage, /manage/*)
if ($uri === '/admin' || str_starts_with($uri, '/admin/') || $uri === '/manage' || str_starts_with($uri, '/manage/')) {
    include __DIR__ . '/backend/admin/index.php';
    return true;
}

// 5. Frontend Public Pages
$cleanUri = trim($uri, '/');

$pageRoutes = [
    '' => '/frontend/index.php',
    'index' => '/frontend/index.php',
    'about' => '/frontend/about.php',
    'room' => '/frontend/rooms.php',
    'rooms' => '/frontend/rooms.php',
    'gallery' => '/frontend/gallery.php',
    'contact' => '/frontend/contact.php',
    'testimonial' => '/frontend/testimonials.php',
    'testimonials' => '/frontend/testimonials.php',
];

if (isset($pageRoutes[$cleanUri])) {
    $targetFile = __DIR__ . $pageRoutes[$cleanUri];
    if (file_exists($targetFile)) {
        include $targetFile;
        return true;
    }
}

// 6. Fallback: Check if file or directory index exists
if (is_dir(__DIR__ . $uri) && is_file(__DIR__ . rtrim($uri, '/') . '/index.php')) {
    chdir(__DIR__ . rtrim($uri, '/'));
    include __DIR__ . rtrim($uri, '/') . '/index.php';
    return true;
}

$phpFile = __DIR__ . $uri . '.php';
if (file_exists($phpFile)) {
    include $phpFile;
    return true;
}

// 404 Fallback
http_response_code(404);
echo "404 Not Found";
return false;
