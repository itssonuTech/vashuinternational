<?php

declare(strict_types=1);

namespace Gl\Repositories\Json;

use Gl\Contracts\SettingsRepository;
use Gl\Support\JsonStore;

final class JsonSettingsRepository implements SettingsRepository
{
    private JsonStore $store;

    public function __construct(private string $path, ?JsonStore $store = null)
    {
        $this->store = $store ?? new JsonStore();
    }

    public function all(): array
    {
        if (!is_file($this->path)) {
            return ['version' => 1];
        }
        return $this->store->read($this->path);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();
        return $all[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $all = $this->all();
        $all[$key] = $value;
        $all['updatedAt'] = date('c');
        $this->store->write($this->path, $all);
    }

    public function update(array $patch): void
    {
        $all = $this->all();
        foreach ($patch as $key => $value) {
            if (is_array($value) && isset($all[$key]) && is_array($all[$key])) {
                $all[$key] = array_merge($all[$key], $value);
            } else {
                $all[$key] = $value;
            }
        }
        $all['updatedAt'] = date('c');
        $this->store->write($this->path, $all);
    }
}
