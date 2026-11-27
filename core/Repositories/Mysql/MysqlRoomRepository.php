<?php

declare(strict_types=1);

namespace Gl\Repositories\Mysql;

use Gl\Contracts\RoomRepository;
use Gl\Support\Database;

final class MysqlRoomRepository implements RoomRepository
{
    public function all(): array
    {
        $rows = Database::pdo()->query('SELECT * FROM rooms ORDER BY sort_order ASC, created_at ASC')->fetchAll();
        return array_map([$this, 'map'], $rows);
    }

    public function findById(string $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM rooms WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ? $this->map($row) : null;
    }

    public function save(array $record): array
    {
        if (!isset($record['sortOrder'])) {
            $max = (int) Database::pdo()->query('SELECT COALESCE(MAX(sort_order), 0) FROM rooms')->fetchColumn();
            $record['sortOrder'] = $max + 10;
        }

        $sql = 'INSERT INTO rooms (
                    id, name, description, display_price, main_image, is_visible, sort_order,
                    source, created_at, updated_at
                ) VALUES (
                    :id, :name, :description, :display_price, :main_image, :is_visible, :sort_order,
                    :source, :created_at, :updated_at
                ) ON DUPLICATE KEY UPDATE
                    name = VALUES(name),
                    description = VALUES(description),
                    display_price = VALUES(display_price),
                    main_image = VALUES(main_image),
                    is_visible = VALUES(is_visible),
                    sort_order = VALUES(sort_order),
                    source = VALUES(source),
                    updated_at = VALUES(updated_at)';

        Database::pdo()->prepare($sql)->execute([
            'id' => $record['id'],
            'name' => $record['name'],
            'description' => $record['description'],
            'display_price' => (float) ($record['displayPrice'] ?? 0),
            'main_image' => $record['mainImage'],
            'is_visible' => !empty($record['isVisible']) ? 1 : 0,
            'sort_order' => (int) $record['sortOrder'],
            'source' => $record['source'] ?? null,
            'created_at' => Database::toSqlDateTime((string) ($record['createdAt'] ?? date('c'))) ?? date('Y-m-d H:i:s'),
            'updated_at' => Database::toSqlDateTime((string) ($record['updatedAt'] ?? date('c'))) ?? date('Y-m-d H:i:s'),
        ]);

        return $record;
    }

    public function delete(string $id): void
    {
        Database::pdo()->prepare('DELETE FROM rooms WHERE id = ?')->execute([$id]);
    }

    public function reorder(array $orderedIds): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('UPDATE rooms SET sort_order = ?, updated_at = NOW() WHERE id = ?');
        foreach (array_values($orderedIds) as $i => $id) {
            $st->execute([($i + 1) * 10, (string) $id]);
        }
    }

    /** @param array<string, mixed> $row */
    private function map(array $row): array
    {
        return [
            'id' => $row['id'],
            'name' => $row['name'],
            'description' => $row['description'],
            'displayPrice' => (int) $row['display_price'],
            'mainImage' => $row['main_image'],
            'isVisible' => (bool) $row['is_visible'],
            'sortOrder' => (int) $row['sort_order'],
            'source' => $row['source'] ?? null,
            'createdAt' => $row['created_at'],
            'updatedAt' => $row['updated_at'],
        ];
    }
}
