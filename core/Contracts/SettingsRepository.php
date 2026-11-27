<?php

declare(strict_types=1);

namespace Gl\Contracts;

interface SettingsRepository
{
    /** @return array<string, mixed> */
    public function all(): array;

    public function get(string $key, mixed $default = null): mixed;

    public function set(string $key, mixed $value): void;

    /** @param array<string, mixed> $patch top-level keys merged */
    public function update(array $patch): void;
}
