<?php

declare(strict_types=1);

namespace Gl\Import;

use Gl\Domain\Audit;
use Gl\Domain\MediaService;
use Gl\Domain\SettingsService;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Html;
use Gl\Support\Paths;
use Gl\Support\Str;

/**
 * One-time importer: Retrod rooms/blogs/contact + legacy fun.php blogs -> JSON + local media.
 * preview() never writes. run() is idempotent (skips existing slugs/names).
 */
final class Importer
{
    public const SOURCES = ['rooms', 'contact'];

    private RetrodClient $client;
    private MediaService $media;

    public function __construct(?RetrodClient $client = null, ?MediaService $media = null)
    {
        $this->client = $client ?? new RetrodClient();
        $this->media = $media ?? new MediaService();
    }

    /**
     * @param string[] $sources
     * @return array<string, array<string, mixed>> per-source preview {items: [...], error?: string}
     */
    public function preview(array $sources): array
    {
        $out = [];
        foreach ($sources as $source) {
            $out[$source] = match ($source) {
                'rooms' => $this->previewRooms(),
                'contact' => $this->previewContact(),
                default => ['error' => 'Unknown source'],
            };
        }
        return $out;
    }

    /**
     * @param string[] $sources
     * @return array<string, array<string, mixed>> results per source
     */
    public function run(array $sources): array
    {
        $results = [];
        foreach ($sources as $source) {
            $results[$source] = match ($source) {
                'rooms' => $this->importRooms(),
                'contact' => $this->importContact(),
                default => ['error' => 'Unknown source'],
            };
        }
        $summary = [];
        foreach ($results as $k => $r) {
            $summary[$k] = ['created' => $r['created'] ?? 0, 'skipped' => $r['skipped'] ?? 0, 'failed' => $r['failed'] ?? 0];
        }
        Audit::log('import.run', 'import', null, $summary);
        $this->writeReport($results);
        return $results;
    }

    // ---------------- Rooms ----------------

    /** @return array<string, mixed> */
    private function previewRooms(): array
    {
        $resp = $this->client->get('room.php');
        if (($resp['status'] ?? '') === 'error') {
            return ['items' => [], 'error' => (string) $resp['error']];
        }
        $existing = $this->existingRoomNames();
        $items = [];
        foreach ((array) ($resp['data'] ?? []) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $name = trim((string) ($row['header'] ?? ''));
            $imgRel = $this->lastRoomImage($row);
            $items[] = [
                'name' => $name,
                'price' => (string) ($row['mrp'] ?? ''),
                'image' => $imgRel !== null ? RetrodClient::ROOM_IMG_HOST . $imgRel : '',
                'status' => $name === '' ? 'invalid' : (isset($existing[mb_strtolower($name)]) ? 'duplicate' : 'new'),
            ];
        }
        return ['items' => $items];
    }

    /** @return array<string, mixed> */
    private function importRooms(): array
    {
        $resp = $this->client->get('room.php');
        if (($resp['status'] ?? '') === 'error') {
            return ['created' => 0, 'skipped' => 0, 'failed' => 0, 'error' => (string) $resp['error'], 'rows' => []];
        }
        $repo = RepositoryFactory::rooms();
        $existing = $this->existingRoomNames();
        $created = $skipped = $failed = 0;
        $rows = [];
        $sort = 0;
        foreach ($repo->all() as $r) {
            $sort = max($sort, (int) ($r['sortOrder'] ?? 0));
        }

        foreach ((array) ($resp['data'] ?? []) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $name = trim(strip_tags((string) ($row['header'] ?? '')));
            if ($name === '') {
                $failed++;
                $rows[] = ['name' => '(empty)', 'result' => 'failed', 'reason' => 'Missing name'];
                continue;
            }
            if (isset($existing[mb_strtolower($name)])) {
                $skipped++;
                $rows[] = ['name' => $name, 'result' => 'skipped', 'reason' => 'Already exists'];
                continue;
            }

            $imgRel = $this->lastRoomImage($row);
            $mainImage = '';
            $reason = '';
            if ($imgRel !== null) {
                $stored = $this->downloadToMedia(RetrodClient::ROOM_IMG_HOST . $imgRel, 'rooms', $name, $reason);
                $mainImage = $stored['path'] ?? '';
            }
            if ($mainImage === '') {
                $mainImage = $this->localRoomImage($name);
                $reason = $reason !== '' ? 'Remote image failed: ' . $reason . ' (local image used)' : 'Local image used';
            }

            $desc = trim(strip_tags((string) ($row['description'] ?? '')));
            if (mb_strlen($desc) < 10) {
                $desc = str_pad($desc !== '' ? $desc : $name, 10, '.');
            }
            $sort += 10;
            $now = Str::now();
            $repo->save([
                'id' => Str::id('room'),
                'name' => $name,
                'description' => Str::limit($desc, 400),
                'displayPrice' => (int) preg_replace('/\D+/', '', (string) ($row['mrp'] ?? '0')),
                'mainImage' => $mainImage,
                'isVisible' => true,
                'sortOrder' => $sort,
                'source' => 'retrod_import',
                'sourceImageUrl' => $imgRel !== null ? RetrodClient::ROOM_IMG_HOST . $imgRel : null,
                'version' => 1,
                'createdAt' => $now,
                'updatedAt' => $now,
                'createdBy' => $_SESSION['user_id'] ?? null,
                'updatedBy' => $_SESSION['user_id'] ?? null,
            ]);
            $existing[mb_strtolower($name)] = true;
            $created++;
            $rows[] = ['name' => $name, 'result' => 'created', 'reason' => $reason];
        }
        return compact('created', 'skipped', 'failed', 'rows');
    }

    private function localRoomImage(string $name): string
    {
        $n = mb_strtolower($name);
        $candidates = [];
        if (str_contains($n, 'premium')) {
            $candidates[] = 'img/room/hotel-vashu-international_premium-room.jpg';
            $candidates[] = 'img/room/premium.jpg';
        }
        if (str_contains($n, 'delux')) {
            $candidates[] = 'img/room/hotel-vashu-international-delux-room.jpg';
            $candidates[] = 'img/room/DELUXE ROOM.jpg';
        }
        if (str_contains($n, 'suit')) {
            $candidates[] = 'img/room/vashu-international-hotel-suit_bed-room.jpg';
            $candidates[] = 'img/room/bed-room.jpg';
        }
        $candidates[] = 'img/room/room_banner.jpg';
        $candidates[] = 'img/room/premium.jpg';
        foreach ($candidates as $rel) {
            if (is_file(Paths::root() . '/' . $rel)) {
                return $rel;
            }
        }
        return 'img/room/premium.jpg';
    }

    /** @param array<string, mixed> $row */
    private function lastRoomImage(array $row): ?string
    {
        $imgs = $row['roomImgArray'] ?? null;
        if (!is_array($imgs) || $imgs === []) {
            return null;
        }
        $last = end($imgs);
        $rel = is_array($last) ? (string) ($last['fullUrl'] ?? '') : '';
        return $rel !== '' ? ltrim($rel, '/') : null;
    }

    /** @return array<string, bool> */
    private function existingRoomNames(): array
    {
        $names = [];
        foreach (RepositoryFactory::rooms()->all() as $r) {
            $names[mb_strtolower((string) ($r['name'] ?? ''))] = true;
        }
        return $names;
    }

    // ---------------- Blogs (Retrod) ----------------

    /** @return array<string, mixed> */
    private function previewBlogs(): array
    {
        $resp = $this->client->get('blog.php');
        if (($resp['status'] ?? '') === 'error') {
            return ['items' => [], 'error' => (string) $resp['error']];
        }
        $repo = RepositoryFactory::blogs();
        $items = [];
        foreach ((array) ($resp['data'] ?? []) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $slug = $this->normalizeSlug((string) ($row['slug'] ?? ''), (string) ($row['title'] ?? ''));
            $items[] = [
                'title' => (string) ($row['title'] ?? ''),
                'slug' => $slug,
                'date' => (string) ($row['addOn'] ?? ''),
                'image' => !empty($row['image']) ? RetrodClient::IMG_HOST . $row['image'] : '',
                'status' => $slug === '' ? 'invalid' : ($repo->slugExists($slug) ? 'duplicate' : 'new'),
            ];
        }
        return ['items' => $items];
    }

    /** @return array<string, mixed> */
    private function importBlogs(): array
    {
        $resp = $this->client->get('blog.php');
        if (($resp['status'] ?? '') === 'error') {
            return ['created' => 0, 'skipped' => 0, 'failed' => 0, 'error' => (string) $resp['error'], 'rows' => []];
        }
        $rows = [];
        $created = $skipped = $failed = 0;
        foreach ((array) ($resp['data'] ?? []) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $imageUrl = !empty($row['image']) ? RetrodClient::IMG_HOST . $row['image'] : '';
            $res = $this->importBlogRecord(
                title: (string) ($row['title'] ?? ''),
                slug: (string) ($row['slug'] ?? ''),
                date: (string) ($row['addOn'] ?? ''),
                shortDesc: (string) ($row['shortDes'] ?? ''),
                body: (string) ($row['description'] ?? ''),
                imageUrl: $imageUrl,
                status: 'published',
                source: 'retrod_import'
            );
            ${$res['result']}++;
            $rows[] = $res;
        }
        return compact('created', 'skipped', 'failed', 'rows');
    }

    // ---------------- Legacy blogs (fun.php array) ----------------

    /** @return array<int, array<string, mixed>> */
    private function legacyRows(): array
    {
        $file = Paths::storage() . '/legacy/blog_content_old.php';
        if (!is_file($file)) {
            return [];
        }
        $rows = require $file;
        return is_array($rows) ? array_values(array_filter($rows, 'is_array')) : [];
    }

    /** @return array<string, mixed> */
    private function previewLegacy(): array
    {
        $repo = RepositoryFactory::blogs();
        $items = [];
        foreach ($this->legacyRows() as $row) {
            $slug = $this->normalizeSlug((string) ($row['slug'] ?? ''), (string) ($row['title'] ?? ''));
            $img = (string) ($row['img'] ?? '');
            $items[] = [
                'title' => (string) ($row['title'] ?? ''),
                'slug' => $slug,
                'date' => (string) ($row['date'] ?? ''),
                'image' => $img,
                'status' => $slug === '' ? 'invalid' : ($repo->slugExists($slug) ? 'duplicate' : 'new'),
            ];
        }
        return ['items' => $items];
    }

    /** @return array<string, mixed> */
    private function importLegacy(): array
    {
        $rows = [];
        $created = $skipped = $failed = 0;
        foreach ($this->legacyRows() as $row) {
            $img = (string) ($row['img'] ?? '');
            $res = $this->importBlogRecord(
                title: (string) ($row['title'] ?? ''),
                slug: (string) ($row['slug'] ?? ''),
                date: (string) ($row['date'] ?? ''),
                shortDesc: (string) ($row['shortDesc'] ?? ''),
                body: (string) ($row['desc'] ?? ''),
                imageUrl: $img,
                status: 'draft',
                source: 'legacy_import'
            );
            ${$res['result']}++;
            $rows[] = $res;
        }
        return compact('created', 'skipped', 'failed', 'rows');
    }

    /** @return array{title: string, slug: string, result: string, reason: string} */
    private function importBlogRecord(
        string $title,
        string $slug,
        string $date,
        string $shortDesc,
        string $body,
        string $imageUrl,
        string $status,
        string $source
    ): array {
        $repo = RepositoryFactory::blogs();
        $title = trim(strip_tags($title));
        $slug = $this->normalizeSlug($slug, $title);

        if ($title === '' || $slug === '') {
            return ['title' => $title ?: '(untitled)', 'slug' => $slug, 'result' => 'failed', 'reason' => 'Missing title or slug'];
        }
        if ($repo->slugExists($slug)) {
            return ['title' => $title, 'slug' => $slug, 'result' => 'skipped', 'reason' => 'Slug already exists'];
        }

        $reason = '';
        $featured = '';
        if ($imageUrl !== '') {
            if (preg_match('#^https?://#i', $imageUrl)) {
                $stored = $this->downloadToMedia($imageUrl, 'blogs', $title, $reason);
                $featured = $stored['path'] ?? '';
            } else {
                $local = Paths::root() . '/' . ltrim($imageUrl, '/');
                if (is_file($local)) {
                    try {
                        $stored = $this->media->storeFromTemp($local, 'blogs', $title, basename($local));
                        $featured = $stored['path'];
                    } catch (\Throwable $e) {
                        $reason = 'Local image rejected: ' . $e->getMessage();
                    }
                } else {
                    $reason = 'Local image missing: ' . $imageUrl;
                }
            }
        }
        if ($featured === '') {
            if (preg_match('#^https?://#i', $imageUrl)) {
                $featured = $imageUrl;
                $reason = ($reason !== '' ? $reason . ' — ' : '') . 'Using remote image URL until re-hosted';
            } elseif ($reason === '') {
                $reason = 'No image';
            }
        }

        $publishedAt = '';
        if ($date !== '') {
            $ts = strtotime($date);
            $publishedAt = $ts ? date('Y-m-d', $ts) : '';
        }
        if ($publishedAt === '' && $status === 'published') {
            $publishedAt = date('Y-m-d');
        }

        $short = trim(strip_tags($shortDesc));
        if (mb_strlen($short) < 10) {
            $short = Str::limit(trim(strip_tags($body)), 200);
        }
        if (mb_strlen($short) < 10) {
            $short = str_pad($title, 10, '.');
        }

        $now = Str::now();
        $repo->save([
            'id' => Str::id('blg'),
            'title' => Str::limit($title, 160),
            'slug' => $slug,
            'status' => $status,
            'publishedAt' => $publishedAt,
            'shortDesc' => Str::limit($short, 300),
            'bodyHtml' => Html::sanitize($body),
            'featuredImage' => $featured,
            'imageAlt' => Str::limit($title, 255),
            'metaDescription' => '',
            'source' => $source,
            'sourceImageUrl' => $imageUrl !== '' ? $imageUrl : null,
            'version' => 1,
            'createdAt' => $now,
            'updatedAt' => $now,
            'createdBy' => $_SESSION['user_id'] ?? null,
            'updatedBy' => $_SESSION['user_id'] ?? null,
        ]);

        return ['title' => $title, 'slug' => $slug, 'result' => 'created', 'reason' => $reason];
    }

    private function normalizeSlug(string $slug, string $title): string
    {
        $slug = trim($slug);
        if ($slug !== '' && Str::isValidSlug($slug)) {
            return $slug;
        }
        // Legacy slugs contain capitals/unicode: normalize deterministically.
        $candidate = Str::slug($slug !== '' ? $slug : $title);
        return $candidate;
    }

    // ---------------- Contact details ----------------

    /** @return array<string, mixed> */
    private function previewContact(): array
    {
        $resp = $this->client->get('hotelDetails.php');
        if (($resp['status'] ?? '') === 'error') {
            return ['items' => [], 'error' => (string) $resp['error']];
        }
        $row = $this->firstRow($resp);
        if ($row === null) {
            return ['items' => [], 'error' => 'No hotel record in response'];
        }
        $configured = (new SettingsService())->isContactConfigured();
        $mapped = $this->mapContact($row);
        $items = [];
        foreach ($mapped as $k => $v) {
            $items[] = ['field' => $k, 'value' => (string) $v, 'status' => $configured ? 'duplicate' : 'new'];
        }
        return ['items' => $items];
    }

    /** @return array<string, mixed> */
    private function importContact(): array
    {
        $resp = $this->client->get('hotelDetails.php');
        if (($resp['status'] ?? '') === 'error') {
            return ['created' => 0, 'skipped' => 0, 'failed' => 1, 'error' => (string) $resp['error'], 'rows' => []];
        }
        $row = $this->firstRow($resp);
        if ($row === null) {
            return ['created' => 0, 'skipped' => 0, 'failed' => 1, 'error' => 'No hotel record', 'rows' => []];
        }
        $seeded = (new SettingsService())->seedContactIfEmpty($this->mapContact($row));
        return [
            'created' => $seeded ? 1 : 0,
            'skipped' => $seeded ? 0 : 1,
            'failed' => 0,
            'rows' => [['name' => 'Contact details', 'result' => $seeded ? 'created' : 'skipped', 'reason' => $seeded ? '' : 'Already configured']],
        ];
    }

    /** @param array<string, mixed> $resp */
    private function firstRow(array $resp): ?array
    {
        $data = $resp['data'] ?? null;
        if (is_array($data)) {
            $first = reset($data);
            if (is_array($first)) {
                return $first;
            }
        }
        return null;
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, string>
     */
    private function mapContact(array $row): array
    {
        $d = static fn($v): string => preg_replace('/\D+/', '', (string) $v) ?? '';
        return [
            'email' => trim((string) ($row['hotelEmailId'] ?? '')),
            'phone' => $d($row['hotelPhoneNum'] ?? ''),
            'whatsapp' => $d($row['waNum'] ?? ''),
            'address1' => trim((string) ($row['address'] ?? '')),
            'address2' => trim((string) ($row['address2'] ?? '')),
            'city' => trim((string) ($row['city'] ?? '')),
            'state' => trim((string) ($row['state'] ?? '')),
            'country' => trim((string) ($row['country'] ?? '')),
            'pincode' => $d($row['pincode'] ?? ''),
            'footerDescription' => trim(strip_tags((string) ($row['description'] ?? ''))),
        ];
    }

    // ---------------- Shared ----------------

    /** @return array<string, mixed>|null stored media record */
    private function downloadToMedia(string $url, string $folder, string $alt, string &$reason): ?array
    {
        $error = null;
        $tmp = $this->client->download($url, $error);
        if ($tmp === null) {
            $reason = 'Download failed (' . ($error ?? 'unknown') . ')';
            return null;
        }
        try {
            return $this->media->storeFromTemp($tmp, $folder, $alt, basename(parse_url($url, PHP_URL_PATH) ?: 'image'));
        } catch (\Throwable $e) {
            $reason = 'Image rejected: ' . $e->getMessage();
            return null;
        } finally {
            @unlink($tmp);
        }
    }

    /** @param array<string, mixed> $results */
    private function writeReport(array $results): void
    {
        $dir = Paths::logs();
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        $file = $dir . '/import-' . date('Ymd-His') . '.json';
        @file_put_contents($file, json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }
}
