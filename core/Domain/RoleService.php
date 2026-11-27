<?php

declare(strict_types=1);

namespace Gl\Domain;

use Gl\Auth\Modules;
use Gl\Contracts\RoleRepository;
use Gl\Contracts\UserRepository;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Str;

final class RoleService
{
    public function __construct(
        private ?RoleRepository $roles = null,
        private ?UserRepository $users = null,
    ) {
        $this->roles ??= RepositoryFactory::roles();
        $this->users ??= RepositoryFactory::users();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(?string $actorRole = null): array
    {
        $items = $this->roles->all();
        $isSuper = in_array((string) $actorRole, ['super_admin', 'owner'], true);
        $filtered = [];
        foreach ($items as $item) {
            $slug = (string) ($item['slug'] ?? '');
            // Strictly exclude super_admin and owner roles for non-super-admins
            if (!$isSuper && in_array($slug, ['super_admin', 'owner'], true)) {
                continue;
            }
            $item['userCount'] = $this->users->countByRole($slug);
            if ($slug === 'super_admin' || in_array('*', $item['modules'] ?? [], true)) {
                $item['modules'] = Modules::keys();
            }
            $filtered[] = $item;
        }
        return $filtered;
    }

    /** @return array<string, mixed>|null */
    public function find(string $id, ?string $actorRole = null): ?array
    {
        $role = $this->roles->find($id);
        if ($role === null) {
            return null;
        }
        $slug = (string) ($role['slug'] ?? '');
        $isSuper = in_array((string) $actorRole, ['super_admin', 'owner'], true);
        // Strictly block non-super-admins from accessing super_admin / owner roles
        if ($actorRole !== null && !$isSuper && in_array($slug, ['super_admin', 'owner'], true)) {
            return null;
        }
        if ($slug === 'super_admin' || in_array('*', $role['modules'] ?? [], true)) {
            $role['modules'] = Modules::keys();
        }
        $role['userCount'] = $this->users->countByRole($slug);
        return $role;
    }

    /** @param array<string, mixed> $input */
    public function save(array $input, ?string $id, string $actorRole = ''): array
    {
        $existing = $id !== null ? $this->roles->find($id) : null;
        if ($id !== null && $existing === null) {
            throw ValidationException::of(['_' => 'Role not found.']);
        }

        $actorIsSuper = in_array($actorRole, ['super_admin', 'owner'], true);
        if ($existing !== null && in_array((string) ($existing['slug'] ?? ''), ['super_admin', 'owner'], true) && !$actorIsSuper) {
            throw ValidationException::of(['_' => 'Only Super Admin can manage the Super Admin role.']);
        }

        $name = trim((string) ($input['name'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $slugIn = trim((string) ($input['slug'] ?? ''));
        $slug = Str::slug($slugIn !== '' ? $slugIn : $name);

        $normalizedSlug = str_replace('-', '_', $slug);
        if ((in_array($slug, ['super_admin', 'super-admin', 'owner'], true) || in_array($normalizedSlug, ['super_admin', 'owner'], true) || str_contains(strtolower($name), 'super admin')) && !$actorIsSuper) {
            throw ValidationException::of(['_' => 'Only Super Admin can create or manage the Super Admin role.']);
        }
        $modules = $input['modules'] ?? [];
        if (!is_array($modules)) {
            $modules = [];
        }
        $modules = array_values(array_filter(
            array_map('strval', $modules),
            static fn(string $k): bool => Modules::isValid($k)
        ));

        $errors = [];
        if (strlen($name) < 2 || strlen($name) > 80) {
            $errors['name'] = 'Name must be 2–80 characters.';
        }
        if ($description !== '' && strlen($description) > 255) {
            $errors['description'] = 'Description must be under 255 characters.';
        }
        $isSystem = $existing !== null && !empty($existing['isSystem']);
        if ($isSystem) {
            $slug = (string) $existing['slug'];
        }
        if (!Str::isValidSlug($slug) || strlen($slug) > 60) {
            $errors['slug'] = 'Use a short lowercase slug (letters, numbers, hyphens).';
        }
        $clash = $this->roles->findBySlug($slug);
        if ($clash !== null && ($existing === null || $clash['id'] !== $existing['id'])) {
            $errors['slug'] = 'That slug is already used.';
        }
        if ($slug === 'super_admin') {
            $modules = Modules::keys();
        } elseif ($modules === []) {
            $errors['modules'] = 'Choose at least one module.';
        }
        if ($errors !== []) {
            throw ValidationException::of($errors);
        }

        $now = Str::now();
        $record = [
            'id' => $existing['id'] ?? Str::id('role'),
            'slug' => $slug,
            'name' => $name,
            'description' => $description,
            'isSystem' => $isSystem || $slug === 'super_admin' || $slug === 'editor',
            'modules' => $modules,
            'createdAt' => $existing['createdAt'] ?? $now,
            'updatedAt' => $now,
        ];
        $this->roles->save($record);
        Audit::log($existing ? 'role.update' : 'role.create', 'role', $record['id'], [
            'name' => $name,
            'slug' => $slug,
            'modules' => $modules,
        ]);
        return $record;
    }

    public function delete(string $id, string $actorRole = ''): void
    {
        $role = $this->roles->find($id);
        if ($role === null) {
            throw ValidationException::of(['_' => 'Role not found.']);
        }
        $slug = (string) ($role['slug'] ?? '');
        $actorIsSuper = in_array($actorRole, ['super_admin', 'owner'], true);
        if (in_array($slug, ['super_admin', 'owner'], true) && !$actorIsSuper) {
            throw ValidationException::of(['_' => 'Only Super Admin can manage the Super Admin role.']);
        }
        if (!empty($role['isSystem']) || in_array($slug, ['super_admin', 'editor'], true)) {
            throw ValidationException::of(['_' => 'System roles cannot be deleted.']);
        }
        $n = $this->users->countByRole((string) $role['slug']);
        if ($n > 0) {
            throw ValidationException::of(['_' => 'Reassign ' . $n . ' user(s) before deleting this role.']);
        }
        $this->roles->delete($id);
        Audit::log('role.delete', 'role', $id, ['slug' => $role['slug']]);
    }
}
