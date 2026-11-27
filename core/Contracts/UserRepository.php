<?php

declare(strict_types=1);

namespace Gl\Contracts;

interface UserRepository
{
    /** @return array<int, array<string, mixed>> */
    public function all(): array;

    /** @return array<string, mixed>|null */
    public function findById(string $id): ?array;

    /** @return array<string, mixed>|null */
    public function findByEmail(string $email): ?array;

    /** @param array<string, mixed> $record */
    public function save(array $record): void;

    /** @param array<string, mixed> $patch */
    public function update(string $id, array $patch): void;

    public function delete(string $id): void;

    public function countByRole(string $role): int;

    /** @return list<string> */
    public function modulesFor(string $id): array;

    /** @param list<string> $modules */
    public function setModules(string $id, array $modules): void;

    public function isThrottled(string $email): bool;

    public function registerFailure(string $email, int $maxAttempts, int $lockSeconds): bool;

    public function clearThrottle(string $email): void;
}
