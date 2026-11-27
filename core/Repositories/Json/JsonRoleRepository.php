<?php

declare(strict_types=1);

namespace Gl\Repositories\Json;

use Gl\Auth\Modules;
use Gl\Contracts\RoleRepository;
use Gl\Support\JsonStore;
use Gl\Support\Paths;
use Gl\Support\Str;

final class JsonRoleRepository implements RoleRepository
{
    public function __construct(private ?JsonStore $store = null)
    {
        $this->store ??= new JsonStore();
        $this->ensureSeeded();
    }

    public function all(): array
    {
        $items = $this->items();
        usort($items, static function (array $a, array $b): int {
            $sys = ((int) !empty($b['isSystem'])) <=> ((int) !empty($a['isSystem']));
            return $sys !== 0 ? $sys : strcasecmp((string) $a['name'], (string) $b['name']);
        });
        return $items;
    }

    public function find(string $id): ?array
    {
        foreach ($this->items() as $item) {
            if (($item['id'] ?? '') === $id) {
                return $item;
            }
        }
        return null;
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->items() as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public function save(array $record): void
    {
        $data = $this->read();
        $found = false;
        foreach ($data['items'] as $i => $item) {
            if (($item['id'] ?? '') !== $record['id']) {
                continue;
            }
            $data['items'][$i] = array_merge($item, $record, ['updatedAt' => Str::now()]);
            $found = true;
            break;
        }
        if (!$found) {
            $data['items'][] = $record;
        }
        $this->store->write($this->path(), $data);
    }

    public function delete(string $id): void
    {
        $data = $this->read();
        $data['items'] = array_values(array_filter(
            $data['items'],
            static fn(array $item): bool => ($item['id'] ?? '') !== $id
        ));
        $this->store->write($this->path(), $data);
    }

    public function setModules(string $roleId, array $modules): void
    {
        $role = $this->find($roleId);
        if ($role === null) {
            return;
        }
        $role['modules'] = array_values(array_unique(array_map('strval', $modules)));
        $this->save($role);
    }

    public function modulesFor(string $slug): array
    {
        $role = $this->findBySlug($slug);
        if ($role === null) {
            return [];
        }
        $mods = $role['modules'] ?? [];
        if (in_array('*', $mods, true)) {
            return Modules::keys();
        }
        return array_values(array_filter(array_map('strval', is_array($mods) ? $mods : [])));
    }

    public function ensureSeeded(): void
    {
        $path = $this->path();
        if (is_file($path)) {
            return;
        }
        $now = Str::now();
        $this->store->write($path, [
            'version' => 1,
            'items' => [
                [
                    'id' => 'role_super_admin',
                    'slug' => 'super_admin',
                    'name' => 'Super admin',
                    'description' => 'Full access. Manages users, roles, and every module.',
                    'isSystem' => true,
                    'modules' => ['*'],
                    'createdAt' => $now,
                    'updatedAt' => $now,
                ],
                [
                    'id' => 'role_editor',
                    'slug' => 'editor',
                    'name' => 'Editor',
                    'description' => 'Blogs, rooms, media, and dashboard.',
                    'isSystem' => true,
                    'modules' => ['dashboard', 'blogs', 'rooms', 'media'],
                    'createdAt' => $now,
                    'updatedAt' => $now,
                ],
            ],
        ]);
        $this->promoteOwner();
    }

    private function promoteOwner(): void
    {
        $usersPath = Paths::auth('users.json');
        if (!is_file($usersPath)) {
            return;
        }
        try {
            $data = $this->store->read($usersPath);
        } catch (\Throwable) {
            return;
        }
        $changed = false;
        foreach ($data['items'] ?? [] as $i => $item) {
            if (($item['role'] ?? '') === 'owner') {
                $data['items'][$i]['role'] = 'super_admin';
                $changed = true;
            }
        }
        if ($changed) {
            $this->store->write($usersPath, $data);
        }
    }

    private function path(): string
    {
        return Paths::auth('roles.json');
    }

    /** @return array{version:int,items:array<int,array<string,mixed>>} */
    private function read(): array
    {
        $data = $this->store->read($this->path());
        $items = is_array($data['items'] ?? null) ? $data['items'] : [];
        return ['version' => (int) ($data['version'] ?? 1), 'items' => array_values(array_filter($items, 'is_array'))];
    }

    /** @return array<int, array<string, mixed>> */
    private function items(): array
    {
        return $this->read()['items'];
    }
}
