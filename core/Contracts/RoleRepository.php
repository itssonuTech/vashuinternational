<?php

declare(strict_types=1);

namespace Gl\Contracts;

interface RoleRepository
{
    /** @return array<int, array<string, mixed>> */
    public function all(): array;

    /** @return array<string, mixed>|null */
    public function find(string $id): ?array;

    /** @return array<string, mixed>|null */
    public function findBySlug(string $slug): ?array;

    /** @param array<string, mixed> $record */
    public function save(array $record): void;

    public function delete(string $id): void;

    /** @param list<string> $modules */
    public function setModules(string $roleId, array $modules): void;

    /** @return list<string> */
    public function modulesFor(string $slug): array;
}
