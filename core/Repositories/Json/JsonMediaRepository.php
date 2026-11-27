<?php

declare(strict_types=1);

namespace Gl\Repositories\Json;

use Gl\Contracts\MediaRepository;

final class JsonMediaRepository extends JsonCollection implements MediaRepository
{
    public function all(): array
    {
        $items = $this->items();
        usort($items, static fn(array $a, array $b): int =>
            strcmp((string) ($b['createdAt'] ?? ''), (string) ($a['createdAt'] ?? '')));
        return $items;
    }

    public function findById(string $id): ?array
    {
        return $this->firstWhere('id', $id);
    }

    public function findByPath(string $path): ?array
    {
        return $this->firstWhere('path', $path);
    }

    public function save(array $record): array
    {
        return $this->upsert($record);
    }

    public function delete(string $id): void
    {
        $this->removeById($id);
    }
}
