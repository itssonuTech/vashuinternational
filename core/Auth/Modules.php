<?php

declare(strict_types=1);

namespace Gl\Auth;

final class Modules
{
    /**
     * Admin modules a role can be granted.
     * Keys match /manage/ route sections.
     *
     * @return array<string, array{label: string, group: string, hint: string}>
     */
    public static function all(): array
    {
        return [
            'dashboard' => ['label' => 'Dashboard', 'group' => 'Content', 'hint' => 'Overview, stats, and recent activity'],
            'home_cms' => ['label' => 'Home Management', 'group' => 'Website Pages', 'hint' => 'Manage homepage hero banner, video, and text'],
            'about_cms' => ['label' => 'About Management', 'group' => 'Website Pages', 'hint' => 'Manage story, vision, mission, and images'],
            'rooms' => ['label' => 'Rooms Management', 'group' => 'Website Pages', 'hint' => 'Room cards and photos shown on the website'],
            'gallery_cms' => ['label' => 'Gallery Management', 'group' => 'Website Pages', 'hint' => 'Upload, organize, and delete gallery photos'],
            'restaurant_cms' => ['label' => 'Restaurant Management', 'group' => 'Website Pages', 'hint' => 'Manage restaurant banner, story, and dining content'],
            'contact_cms' => ['label' => 'Contact Management', 'group' => 'Website Pages', 'hint' => 'Contact info, map link, and social profiles'],
            'blogs' => ['label' => 'Blogs', 'group' => 'Content', 'hint' => 'Create, edit, and publish posts'],
            'media' => ['label' => 'Media Library', 'group' => 'Content', 'hint' => 'Upload and pick images'],
            'settings' => ['label' => 'Site Settings', 'group' => 'Site', 'hint' => 'Contact details and booking URL'],
            'import' => ['label' => 'Import', 'group' => 'Site', 'hint' => 'Pull existing content into the CMS'],
            'system' => ['label' => 'System', 'group' => 'Site', 'hint' => 'Database, backups, and health'],
            'users' => ['label' => 'Users', 'group' => 'Access', 'hint' => 'Create accounts and assign roles'],
            'roles' => ['label' => 'Roles & modules', 'group' => 'Access', 'hint' => 'Define roles and which modules they can open'],
        ];
    }

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function isValid(string $key): bool
    {
        return isset(self::all()[$key]);
    }

    public static function label(string $key): string
    {
        return self::all()[$key]['label'] ?? $key;
    }

    /**
     * @return array<string, array<string, array{label: string, group: string, hint: string}>>
     */
    public static function grouped(): array
    {
        $out = [];
        foreach (self::all() as $key => $meta) {
            $out[$meta['group']][$key] = $meta;
        }
        return $out;
    }
}
