<?php

declare(strict_types=1);

namespace Gl\Repositories\Json;

use Gl\Contracts\RoomRepository;

final class JsonRoomRepository extends JsonCollection implements RoomRepository
{
    public function all(): array
    {
        $items = $this->items();
        usort($items, static fn(array $a, array $b): int =>
            ((int) ($a['sortOrder'] ?? 0)) <=> ((int) ($b['sortOrder'] ?? 0))
            ?: strcmp((string) ($a['createdAt'] ?? ''), (string) ($b['createdAt'] ?? '')));
        return $items;
    }

    public function findById(string $id): ?array
    {
        return $this->firstWhere('id', $id);
    }

    public function save(array $record): array
    {
        if (!isset($record['sortOrder'])) {
            $max = 0;
            foreach ($this->items() as $item) {
                $max = max($max, (int) ($item['sortOrder'] ?? 0));
            }
            $record['sortOrder'] = $max + 10;
        }
        return $this->upsert($record);
    }

    public function delete(string $id): void
    {
        $this->removeById($id);
    }

    public function reorder(array $orderedIds): void
    {
        $items = $this->items();
        $position = [];
        foreach (array_values($orderedIds) as $i => $id) {
            $position[(string) $id] = ($i + 1) * 10;
        }
        foreach ($items as $i => $item) {
            $id = (string) ($item['id'] ?? '');
            if (isset($position[$id])) {
                $items[$i]['sortOrder'] = $position[$id];
                $items[$i]['updatedAt'] = date('c');
            }
        }
        $this->persist($items);
    }
}
