<?php

declare(strict_types=1);

namespace Gl\Site;

use Gl\Domain\PageService;
use Gl\Domain\RoomService;
use Gl\Domain\SettingsService;

/**
 * Read-only access for public templates. Templates must use this instead of
 * reading JSON files or calling remote APIs.
 */
final class ContentFacade
{
    private static ?RoomService $rooms = null;
    private static ?SettingsService $settings = null;
    private static ?PageService $pages = null;

    /** @return array<int, array<string, mixed>> */
    public static function visibleRooms(): array
    {
        return self::rooms()->visible();
    }

    /** @return array<string, mixed> */
    public static function contact(): array
    {
        return self::settings()->contact();
    }

    public static function bookingUrl(): string
    {
        return self::settings()->bookingUrl();
    }

    /** @return array<string, mixed> */
    public static function home(): array
    {
        return self::pages()->getHome();
    }

    /** @return array<string, mixed> */
    public static function about(): array
    {
        return self::pages()->getAbout();
    }

    /** @return array<string, mixed> */
    public static function restaurant(): array
    {
        return self::pages()->getRestaurant();
    }

    /** @return list<array{id: string, img: string, title: string, category: string}> */
    public static function gallery(): array
    {
        return self::pages()->getGallery();
    }

    /** Resolve a stored image path to a browser URL under SITE base. */
    public static function imageUrl(string $path, string $siteBase = '', string $fallback = 'img/blog/demo-img.png'): string
    {
        $path = trim($path);
        if ($path === '') {
            $path = $fallback;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $siteBase = $siteBase !== '' ? $siteBase : (defined('SITE') ? SITE : '/');
        $segments = array_map('rawurlencode', explode('/', str_replace('\\', '/', ltrim($path, '/'))));
        $url = rtrim($siteBase, '/') . '/' . implode('/', $segments);
        // Add cache buster query for local uploads if modified
        if (str_starts_with($path, 'uploads/') && file_exists(dirname(__DIR__, 2) . '/' . $path)) {
            $mtime = filemtime(dirname(__DIR__, 2) . '/' . $path);
            $url .= '?v=' . $mtime;
        }
        return $url;
    }

    private static function rooms(): RoomService
    {
        return self::$rooms ??= new RoomService();
    }

    private static function settings(): SettingsService
    {
        return self::$settings ??= new SettingsService();
    }

    private static function pages(): PageService
    {
        return self::$pages ??= new PageService();
    }
}
