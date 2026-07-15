<?php
// router.php
$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// If the requested file exists, serve it directly
if (file_exists(__DIR__ . $path) && is_file(__DIR__ . $path)) {
    return false;
}

// Mimic RewriteRule ^([^/\.]+)/([^/\.]+)?$ blog.php?p=$1&id=$2
if (preg_match('#^/([^/\.]+)/([^/\.]+)?$#', $path, $matches)) {
    $_GET['p'] = $matches[1];
    if (isset($matches[2])) {
        $_GET['id'] = $matches[2];
    }
    include __DIR__ . '/blog.php';
    return true;
}

// Mimic RewriteRule ^(.*)$ $1.php [NC,L]
$php_file = __DIR__ . $path . '.php';
if (file_exists($php_file)) {
    include $php_file;
    return true;
}

// 404 Not Found
return false;
