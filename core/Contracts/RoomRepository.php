<?php

declare(strict_types=1);

namespace Gl\Contracts;

interface RoomRepository
{
    /** @return array<int, array<string, mixed>> sorted by sortOrder */
    public function all(): array;

    /** @return array<string, mixed>|null */
    public function findById(string $id): ?array;

    /** @param array<string, mixed> $record */
    public function save(array $record): array;

    public function delete(string $id): void;

    /** @param string[] $orderedIds */
    public function reorder(array $orderedIds): void;
}
