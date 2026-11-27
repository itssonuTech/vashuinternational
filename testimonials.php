<?php
// Ensure SITE and core globals are initialized
if (!defined('SITE')) {
    if (file_exists(__DIR__ . '/fun.php')) {
        include_once __DIR__ . '/fun.php';
    } elseif (file_exists(__DIR__ . '/../fun.php')) {
        include_once __DIR__ . '/../fun.php';
    }
}
include_once __DIR__ . '/frontend/testimonials.php';
