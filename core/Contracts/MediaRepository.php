<?php

declare(strict_types=1);

namespace Gl\Contracts;

interface MediaRepository
{
    /** @return array<int, array<string, mixed>> newest first */
    public function all(): array;

    /** @return array<string, mixed>|null */
    public function findById(string $id): ?array;

    /** @return array<string, mixed>|null */
    public function findByPath(string $path): ?array;

    /** @param array<string, mixed> $record */
    public function save(array $record): array;

    public function delete(string $id): void;
}
