<?php

declare(strict_types=1);

namespace Gl\Repositories\Json;

use Gl\Contracts\UserRepository;
use Gl\Support\JsonStore;
use Gl\Support\Paths;
use Gl\Support\Str;

final class JsonUserRepository implements UserRepository
{
    public function __construct(private ?JsonStore $store = null)
    {
        $this->store ??= new JsonStore();
    }

    public function all(): array
    {
        $items = $this->items();
        usort($items, static fn(array $a, array $b): int => strcasecmp((string) ($a['name'] ?? ''), (string) ($b['name'] ?? '')));
        return $items;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->items() as $item) {
            if (($item['id'] ?? '') === $id) {
                return $item;
            }
        }
        return null;
    }

    public function findByEmail(string $email): ?array
    {
        $email = strtolower($email);
        foreach ($this->items() as $item) {
            if (strtolower((string) ($item['email'] ?? '')) === $email) {
                return $item;
            }
        }
        return null;
    }

    public function save(array $record): void
    {
        $data = $this->store->read(Paths::auth('users.json'));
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
        $this->store->write(Paths::auth('users.json'), $data);
    }

    public function update(string $id, array $patch): void
    {
        $data = $this->store->read(Paths::auth('users.json'));
        foreach ($data['items'] as $i => $item) {
            if (($item['id'] ?? '') !== $id) {
                continue;
            }
            $data['items'][$i] = array_merge($item, $patch, ['updatedAt' => Str::now()]);
            $this->store->write(Paths::auth('users.json'), $data);
            return;
        }
    }

    public function delete(string $id): void
    {
        $data = $this->store->read(Paths::auth('users.json'));
        $data['items'] = array_values(array_filter(
            $data['items'],
            static fn(array $item): bool => ($item['id'] ?? '') !== $id
        ));
        $this->store->write(Paths::auth('users.json'), $data);
    }

    public function countByRole(string $role): int
    {
        $n = 0;
        foreach ($this->items() as $item) {
            if (($item['role'] ?? '') === $role) {
                $n++;
            }
        }
        return $n;
    }

    public function modulesFor(string $id): array
    {
        $user = $this->findById($id);
        $mods = $user['modules'] ?? [];
        return array_values(array_filter(array_map('strval', is_array($mods) ? $mods : [])));
    }

    public function setModules(string $id, array $modules): void
    {
        $this->update($id, ['modules' => array_values(array_unique(array_map('strval', $modules)))]);
    }

    public function isThrottled(string $email): bool
    {
        $data = $this->store->read(Paths::auth('login_throttle.json'));
        $entry = $data['items'][strtolower($email)] ?? $data['items'][$email] ?? null;
        if (!is_array($entry)) {
            return false;
        }
        $lockedUntil = isset($entry['lockedUntil']) ? strtotime((string) $entry['lockedUntil']) : 0;
        return $lockedUntil > time();
    }

    public function registerFailure(string $email, int $maxAttempts, int $lockSeconds): bool
    {
        $email = strtolower($email);
        $path = Paths::auth('login_throttle.json');
        $data = $this->store->read($path);
        $items = is_array($data['items'] ?? null) ? $data['items'] : [];
        $entry = $items[$email] ?? ['count' => 0, 'lockedUntil' => null];
        $count = (int) ($entry['count'] ?? 0) + 1;
        $lockedOut = false;
        $entry['count'] = $count;
        $entry['lastAttemptAt'] = date('c');
        if ($count >= $maxAttempts) {
            $entry['lockedUntil'] = date('c', time() + $lockSeconds);
            $entry['count'] = 0;
            $lockedOut = true;
        }
        $items[$email] = $entry;
        $data['items'] = $items;
        $data['version'] = (int) ($data['version'] ?? 1);
        $this->store->write($path, $data);
        return $lockedOut;
    }

    public function clearThrottle(string $email): void
    {
        $path = Paths::auth('login_throttle.json');
        $data = $this->store->read($path);
        $key = strtolower($email);
        $changed = false;
        foreach ([$email, $key] as $k) {
            if (isset($data['items'][$k])) {
                unset($data['items'][$k]);
                $changed = true;
            }
        }
        if ($changed) {
            $this->store->write($path, $data);
        }
    }

    /** @return array<int, array<string, mixed>> */
    private function items(): array
    {
        $data = $this->store->read(Paths::auth('users.json'));
        $items = $data['items'] ?? [];
        return is_array($items) ? array_values(array_filter($items, 'is_array')) : [];
    }
}
