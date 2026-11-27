<?php

declare(strict_types=1);

namespace Gl\Domain;

use Gl\Contracts\MediaRepository;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Paths;
use Gl\Support\Str;

final class MediaService
{
    public const FOLDERS = ['blogs', 'rooms', 'site', 'cms'];
    public const MAX_BYTES = 5 * 1024 * 1024;
    public const MAX_DIMENSION = 4000;
    public const MAX_WIDTH_STORED = 1920;
    public const THUMB_WIDTH = 400;

    /** @var array<string, string> mime => extension */
    private const MIME_EXT = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private MediaRepository $repo;

    public function __construct(?MediaRepository $repo = null)
    {
        $this->repo = $repo ?? RepositoryFactory::media();
    }

    public static function isManagedPath(string $path): bool
    {
        return (bool) preg_match('#^uploads/(blogs|rooms|site|cms)/\d{4}/\d{2}/[a-z0-9_]+\.(jpg|png|webp)$#', $path);
    }

    /** Paths the public site may render: local uploads, legacy img/, or https after import. */
    public static function isPublicImageRef(string $path): bool
    {
        $path = trim($path);
        if ($path === '') {
            return false;
        }
        if (self::isManagedPath($path) || str_starts_with($path, 'img/')) {
            return true;
        }
        return (bool) preg_match('#^https://#i', $path);
    }

    public static function gdAvailable(): bool
    {
        return function_exists('imagecreatetruecolor') && function_exists('imagecreatefromjpeg');
    }

    /** @return array<int, array<string, mixed>> */
    public function all(?string $folder = null): array
    {
        $items = $this->repo->all();
        if ($folder !== null && $folder !== '') {
            $items = array_values(array_filter($items, static fn(array $m): bool => ($m['folder'] ?? '') === $folder));
        }
        return $items;
    }

    public function find(string $id): ?array
    {
        return $this->repo->findById($id);
    }

    public function findByPath(string $path): ?array
    {
        return $this->repo->findByPath($path);
    }

    /**
     * Store an uploaded file ($_FILES entry).
     * @param array<string, mixed> $file
     * @return array<string, mixed> media record
     */
    public function storeUpload(array $file, string $folder, string $alt = ''): array
    {
        if (!isset($file['tmp_name'], $file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK) {
            throw new ValidationException(['file' => $this->uploadErrorMessage((int) ($file['error'] ?? -1))]);
        }
        if (php_sapi_name() !== 'cli' && !is_uploaded_file((string) $file['tmp_name'])) {
            throw new ValidationException(['file' => 'Invalid upload.']);
        }
        return $this->storeFromTemp((string) $file['tmp_name'], $folder, $alt, (string) ($file['name'] ?? ''));
    }

    /**
     * Store from a local temp path (used by uploads and importer downloads).
     * @return array<string, mixed>
     */
    public function storeFromTemp(string $tmpPath, string $folder, string $alt = '', string $originalName = ''): array
    {
        if (!in_array($folder, self::FOLDERS, true)) {
            throw new ValidationException(['folder' => 'Invalid media folder.']);
        }

        $bytes = (int) @filesize($tmpPath);
        if ($bytes <= 0) {
            throw new ValidationException(['file' => 'Empty file.']);
        }
        if ($bytes > self::MAX_BYTES) {
            throw new ValidationException(['file' => 'File exceeds 5 MB.']);
        }

        $mime = $this->detectMime($tmpPath);
        if (!isset(self::MIME_EXT[$mime])) {
            throw new ValidationException(['file' => 'Only JPEG, PNG and WebP images are allowed.']);
        }

        $info = @getimagesize($tmpPath);
        if ($info === false) {
            throw new ValidationException(['file' => 'File is not a valid image.']);
        }
        [$width, $height] = [(int) $info[0], (int) $info[1]];
        if (($width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION) && !self::gdAvailable()) {
            throw new ValidationException(['file' => 'Image dimensions exceed 4000px.']);
        }

        $hash = hash_file('sha256', $tmpPath);
        foreach ($this->repo->all() as $existing) {
            if (($existing['sha256'] ?? null) === $hash && is_file(Paths::root() . '/' . $existing['path'])) {
                return $existing; // de-duplicate identical bytes
            }
        }

        $ext = self::MIME_EXT[$mime];
        $id = Str::id('med');
        $relDir = 'uploads/' . $folder . '/' . date('Y') . '/' . date('m');
        $absDir = Paths::root() . '/' . $relDir;
        if (!is_dir($absDir) && !mkdir($absDir, 0755, true) && !is_dir($absDir)) {
            throw new \RuntimeException('Unable to create upload directory.');
        }
        if (!is_dir($absDir . '/thumbs')) {
            @mkdir($absDir . '/thumbs', 0755, true);
        }

        $relPath = $relDir . '/' . $id . '.' . $ext;
        $absPath = Paths::root() . '/' . $relPath;

        $processed = false;
        if (self::gdAvailable()) {
            $processed = $this->processWithGd($tmpPath, $absPath, $mime, $width, $height);
        }
        if (!$processed) {
            if (!@copy($tmpPath, $absPath)) {
                throw new \RuntimeException('Unable to save uploaded file.');
            }
        }
        @chmod($absPath, 0644);

        $thumbRel = null;
        if (self::gdAvailable()) {
            $thumbRel = $relDir . '/thumbs/' . $id . '.' . $ext;
            if (!$this->makeThumb($absPath, Paths::root() . '/' . $thumbRel, $mime)) {
                $thumbRel = null;
            }
        }

        $final = @getimagesize($absPath);
        $record = [
            'id' => $id,
            'path' => $relPath,
            'thumbPath' => $thumbRel,
            'mime' => $mime,
            'bytes' => (int) @filesize($absPath),
            'width' => $final ? (int) $final[0] : $width,
            'height' => $final ? (int) $final[1] : $height,
            'alt' => Str::limit(trim(strip_tags($alt)), 255),
            'folder' => $folder,
            'originalName' => Str::limit(basename($originalName), 120),
            'sha256' => $hash,
            'createdAt' => Str::now(),
            'createdBy' => $_SESSION['user_id'] ?? null,
        ];

        $saved = $this->repo->save($record);
        Audit::log('media.upload', 'media', $id, ['path' => $relPath, 'bytes' => $record['bytes']]);
        return $saved;
    }

    public function updateAlt(string $id, string $alt): void
    {
        $m = $this->repo->findById($id);
        if ($m === null) {
            throw new ValidationException(['_' => 'Media not found.']);
        }
        $m['alt'] = Str::limit(trim(strip_tags($alt)), 255);
        $m['updatedAt'] = Str::now();
        $this->repo->save($m);
        Audit::log('media.alt', 'media', $id);
    }

    /**
     * Replace file bytes while keeping the same path (so references stay valid).
     * @param array<string, mixed> $file
     */
    public function replaceUpload(string $id, array $file): array
    {
        $m = $this->repo->findById($id);
        if ($m === null) {
            throw new ValidationException(['_' => 'Media not found.']);
        }
        if (!isset($file['tmp_name'], $file['error']) || (int) $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
            throw new ValidationException(['file' => $this->uploadErrorMessage((int) ($file['error'] ?? -1))]);
        }
        $tmp = (string) $file['tmp_name'];
        $mime = $this->detectMime($tmp);
        if ($mime !== ($m['mime'] ?? '')) {
            throw new ValidationException(['file' => 'Replacement must be the same format (' . ($m['mime'] ?? 'unknown') . ').']);
        }
        if ((int) @filesize($tmp) > self::MAX_BYTES) {
            throw new ValidationException(['file' => 'File exceeds 5 MB.']);
        }
        $info = @getimagesize($tmp);
        if ($info === false) {
            throw new ValidationException(['file' => 'File is not a valid image.']);
        }

        $abs = Paths::root() . '/' . $m['path'];
        $processed = self::gdAvailable() && $this->processWithGd($tmp, $abs, $mime, (int) $info[0], (int) $info[1]);
        if (!$processed && !@copy($tmp, $abs)) {
            throw new \RuntimeException('Unable to replace file.');
        }
        if (!empty($m['thumbPath']) && self::gdAvailable()) {
            $this->makeThumb($abs, Paths::root() . '/' . $m['thumbPath'], $mime);
        }
        $final = @getimagesize($abs);
        $m['bytes'] = (int) @filesize($abs);
        $m['width'] = $final ? (int) $final[0] : (int) $info[0];
        $m['height'] = $final ? (int) $final[1] : (int) $info[1];
        $m['sha256'] = hash_file('sha256', $abs);
        $m['updatedAt'] = Str::now();
        $this->repo->save($m);
        Audit::log('media.replace', 'media', $id);
        return $m;
    }

    /**
     * @return array<int, array{type: string, id: string, label: string}>
     */
    public function references(string $path): array
    {
        $refs = [];
        foreach (RepositoryFactory::blogs()->all() as $b) {
            if (($b['featuredImage'] ?? '') === $path) {
                $refs[] = ['type' => 'blog', 'id' => (string) $b['id'], 'label' => (string) $b['title']];
            }
        }
        foreach (RepositoryFactory::rooms()->all() as $r) {
            if (($r['mainImage'] ?? '') === $path) {
                $refs[] = ['type' => 'room', 'id' => (string) $r['id'], 'label' => (string) $r['name']];
            }
        }
        return $refs;
    }

    public function delete(string $id): void
    {
        $m = $this->repo->findById($id);
        if ($m === null) {
            return;
        }
        if ($this->references((string) $m['path']) !== []) {
            throw new ValidationException(['_' => 'This image is still used by a post or room. Replace it there first.']);
        }
        $abs = Paths::root() . '/' . $m['path'];
        if (is_file($abs)) {
            @unlink($abs);
        }
        if (!empty($m['thumbPath'])) {
            $thumb = Paths::root() . '/' . $m['thumbPath'];
            if (is_file($thumb)) {
                @unlink($thumb);
            }
        }
        $this->repo->delete($id);
        Audit::log('media.delete', 'media', $id, ['path' => $m['path']]);
    }

    public function publicUrl(string $path, string $siteBase): string
    {
        return rtrim($siteBase, '/') . '/' . ltrim($path, '/');
    }

    private function detectMime(string $path): string
    {
        if (function_exists('finfo_open')) {
            $f = finfo_open(FILEINFO_MIME_TYPE);
            if ($f) {
                $mime = (string) finfo_file($f, $path);
                finfo_close($f);
                return $mime;
            }
        }
        $info = @getimagesize($path);
        return $info['mime'] ?? '';
    }

    private function processWithGd(string $src, string $dest, string $mime, int $w, int $h): bool
    {
        $img = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($src),
            'image/png' => @imagecreatefrompng($src),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false,
            default => false,
        };
        if (!$img) {
            return false;
        }

        if ($w > self::MAX_WIDTH_STORED || $h > self::MAX_WIDTH_STORED) {
            $scale = min(self::MAX_WIDTH_STORED / max(1, $w), self::MAX_WIDTH_STORED / max(1, $h));
            $nw = (int) round($w * $scale);
            $nh = (int) round($h * $scale);
            $resized = imagecreatetruecolor($nw, $nh);
            if ($mime !== 'image/jpeg') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img);
            $img = $resized;
        }

        $ok = match ($mime) {
            'image/jpeg' => imagejpeg($img, $dest, 85),
            'image/png' => imagepng($img, $dest, 6),
            'image/webp' => function_exists('imagewebp') ? imagewebp($img, $dest, 85) : false,
            default => false,
        };
        imagedestroy($img);
        return (bool) $ok;
    }

    private function makeThumb(string $src, string $dest, string $mime): bool
    {
        $info = @getimagesize($src);
        if (!$info) {
            return false;
        }
        [$w, $h] = [(int) $info[0], (int) $info[1]];
        $img = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($src),
            'image/png' => @imagecreatefrompng($src),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false,
            default => false,
        };
        if (!$img) {
            return false;
        }
        $tw = min(self::THUMB_WIDTH, $w);
        $th = (int) round($h * $tw / $w);
        $thumb = imagecreatetruecolor($tw, $th);
        if ($mime !== 'image/jpeg') {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
        }
        imagecopyresampled($thumb, $img, 0, 0, 0, 0, $tw, $th, $w, $h);
        $ok = match ($mime) {
            'image/jpeg' => imagejpeg($thumb, $dest, 80),
            'image/png' => imagepng($thumb, $dest, 6),
            'image/webp' => function_exists('imagewebp') ? imagewebp($thumb, $dest, 80) : false,
            default => false,
        };
        imagedestroy($img);
        imagedestroy($thumb);
        return (bool) $ok;
    }

    private function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File is too large.',
            UPLOAD_ERR_PARTIAL => 'Upload was interrupted.',
            UPLOAD_ERR_NO_FILE => 'No file selected.',
            default => 'Upload failed.',
        };
    }
}
