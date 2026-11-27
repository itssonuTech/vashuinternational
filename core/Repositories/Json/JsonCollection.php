<?php

declare(strict_types=1);

namespace Gl\Repositories\Json;

use Gl\Support\JsonStore;

/**
 * Shared helper for {version, items:[...]} JSON collections.
 */
abstract class JsonCollection
{
    protected JsonStore $store;

    public function __construct(protected string $path, ?JsonStore $store = null)
    {
        $this->store = $store ?? new JsonStore();
    }

    /** @return array<int, array<string, mixed>> */
    protected function items(): array
    {
        $data = $this->readOrInit();
        $items = $data['items'] ?? [];
        return is_array($items) ? array_values(array_filter($items, 'is_array')) : [];
    }

    /** @param array<int, array<string, mixed>> $items */
    protected function persist(array $items): void
    {
        $data = $this->readOrInit();
        $data['items'] = array_values($items);
        $data['version'] = (int) ($data['version'] ?? 1);
        $this->store->write($this->path, $data);
    }

    /** @return array<string, mixed> */
    private function readOrInit(): array
    {
        if (!is_file($this->path)) {
            return ['version' => 1, 'items' => []];
        }
        return $this->store->read($this->path);
    }

    /** @return array<string, mixed>|null */
    protected function firstWhere(string $key, mixed $value): ?array
    {
        foreach ($this->items() as $item) {
            if (($item[$key] ?? null) === $value) {
                return $item;
            }
        }
        return null;
    }

    /** @param array<string, mixed> $record */
    protected function upsert(array $record): array
    {
        $items = $this->items();
        $found = false;
        foreach ($items as $i => $item) {
            if (($item['id'] ?? null) === ($record['id'] ?? null)) {
                $items[$i] = $record;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $items[] = $record;
        }
        $this->persist($items);
        return $record;
    }

    protected function removeById(string $id): void
    {
        $items = array_filter($this->items(), static fn(array $i): bool => ($i['id'] ?? null) !== $id);
        $this->persist(array_values($items));
    }
}
