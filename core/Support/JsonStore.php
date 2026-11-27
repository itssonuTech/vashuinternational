<?php

declare(strict_types=1);

namespace Gl\Support;

final class JsonStore
{
    public function read(string $path): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException('JSON file missing: ' . $path);
        }

        $fh = fopen($path, 'rb');
        if ($fh === false) {
            throw new \RuntimeException('Unable to open JSON file: ' . $path);
        }

        try {
            if (!flock($fh, LOCK_SH)) {
                throw new \RuntimeException('Unable to lock JSON file for read: ' . $path);
            }
            $raw = stream_get_contents($fh);
            flock($fh, LOCK_UN);
        } finally {
            fclose($fh);
        }

        if ($raw === false || trim($raw) === '') {
            throw new \RuntimeException('JSON file empty or unreadable: ' . $path);
        }

        $data = json_decode($raw, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Corrupt JSON (refusing to continue): ' . $path);
        }

        return $data;
    }

    public function write(string $path, array $data): void
    {
        $dir = dirname($path);
        if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
            throw new \RuntimeException('Unable to create directory: ' . $dir);
        }

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            throw new \RuntimeException('JSON encode failed for: ' . $path);
        }

        $lockPath = $path . '.lock';
        $lock = fopen($lockPath, 'c+b');
        if ($lock === false) {
            throw new \RuntimeException('Unable to open lock file: ' . $lockPath);
        }

        try {
            if (!flock($lock, LOCK_EX)) {
                throw new \RuntimeException('Unable to lock JSON file for write: ' . $path);
            }

            $this->backup($path);

            $tmp = $path . '.tmp.' . bin2hex(random_bytes(4));
            if (file_put_contents($tmp, $json . PHP_EOL, LOCK_EX) === false) {
                throw new \RuntimeException('Unable to write temp JSON: ' . $tmp);
            }

            if (!@rename($tmp, $path)) {
                if (!@copy($tmp, $path)) {
                    @unlink($tmp);
                    throw new \RuntimeException('Unable to replace JSON file: ' . $path);
                }
                @unlink($tmp);
            }

            flock($lock, LOCK_UN);
        } finally {
            fclose($lock);
            clearstatcache(true, $path);
        }
    }

    private function backup(string $path): void
    {
        if (!is_file($path) || filesize($path) === 0) {
            return;
        }

        // Skip high-churn ephemeral files
        $base = basename($path);
        if ($base === 'login_throttle.json' || str_ends_with($base, '.lock')) {
            return;
        }

        $bak = $path . '.bak';
        @copy($path, $bak);

        $stampDir = Paths::storage() . '/backups/' . date('Ymd-His');
        if (!is_dir($stampDir)) {
            @mkdir($stampDir, 0750, true);
        }
        if (is_dir($stampDir)) {
            @copy($path, $stampDir . '/' . basename($path));
        }
    }
}
