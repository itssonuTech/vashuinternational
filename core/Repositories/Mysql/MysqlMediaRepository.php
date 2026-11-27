<?php

declare(strict_types=1);

namespace Gl\Repositories\Mysql;

use Gl\Contracts\MediaRepository;
use Gl\Support\Database;

final class MysqlMediaRepository implements MediaRepository
{
    public function all(): array
    {
        $rows = Database::pdo()->query('SELECT * FROM media_assets ORDER BY created_at DESC')->fetchAll();
        return array_map([$this, 'map'], $rows);
    }

    public function findById(string $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM media_assets WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ? $this->map($row) : null;
    }

    public function findByPath(string $path): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM media_assets WHERE path = ? LIMIT 1');
        $st->execute([$path]);
        $row = $st->fetch();
        return $row ? $this->map($row) : null;
    }

    public function save(array $record): array
    {
        $sql = 'INSERT INTO media_assets (
                    id, path, thumb_path, mime, bytes, width, height, alt, folder,
                    original_name, created_at
                ) VALUES (
                    :id, :path, :thumb_path, :mime, :bytes, :width, :height, :alt, :folder,
                    :original_name, :created_at
                ) ON DUPLICATE KEY UPDATE
                    path = VALUES(path),
                    thumb_path = VALUES(thumb_path),
                    mime = VALUES(mime),
                    bytes = VALUES(bytes),
                    width = VALUES(width),
                    height = VALUES(height),
                    alt = VALUES(alt),
                    folder = VALUES(folder),
                    original_name = VALUES(original_name)';

        Database::pdo()->prepare($sql)->execute([
            'id' => $record['id'],
            'path' => $record['path'],
            'thumb_path' => $record['thumbPath'] ?? null,
            'mime' => $record['mime'] ?? 'application/octet-stream',
            'bytes' => (int) ($record['bytes'] ?? 0),
            'width' => $record['width'] ?? null,
            'height' => $record['height'] ?? null,
            'alt' => $record['alt'] ?? '',
            'folder' => $record['folder'] ?? 'site',
            'original_name' => $record['originalName'] ?? '',
            'created_at' => Database::toSqlDateTime((string) ($record['createdAt'] ?? date('c'))) ?? date('Y-m-d H:i:s'),
        ]);

        return $record;
    }

    public function delete(string $id): void
    {
        Database::pdo()->prepare('DELETE FROM media_assets WHERE id = ?')->execute([$id]);
    }

    /** @param array<string, mixed> $row */
    private function map(array $row): array
    {
        return [
            'id' => $row['id'],
            'path' => $row['path'],
            'thumbPath' => $row['thumb_path'] ?? null,
            'mime' => $row['mime'],
            'bytes' => (int) $row['bytes'],
            'width' => $row['width'] !== null ? (int) $row['width'] : null,
            'height' => $row['height'] !== null ? (int) $row['height'] : null,
            'alt' => $row['alt'] ?? '',
            'folder' => $row['folder'] ?? 'site',
            'originalName' => $row['original_name'] ?? '',
            'sha256' => $row['sha256'] ?? null,
            'createdBy' => $row['created_by'] ?? null,
            'createdAt' => Database::fromSql($row['created_at'] ?? null),
        ];
    }
}
