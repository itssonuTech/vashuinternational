<?php

declare(strict_types=1);

namespace Gl\Domain;

use Gl\Auth\Modules;
use Gl\Contracts\RoleRepository;
use Gl\Contracts\UserRepository;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Str;

final class UserService
{
    public function __construct(
        private ?UserRepository $users = null,
        private ?RoleRepository $roles = null,
    ) {
        $this->users ??= RepositoryFactory::users();
        $this->roles ??= RepositoryFactory::roles();
    }

    /** @return array<int, array<string, mixed>> */
    public function all(?string $actorRole = null): array
    {
        $items = $this->users->all();
        $isSuper = in_array((string)$actorRole, ['super_admin', 'owner'], true);
        $out = [];
        foreach ($items as $item) {
            $roleSlug = (string) ($item['role'] ?? '');
            if (!$isSuper && in_array($roleSlug, ['super_admin', 'owner'], true)) {
                // Strictly exclude Super Admin accounts from non-super-admin queries
                continue;
            }
            $role = $this->roles->findBySlug($roleSlug);
            $item['roleName'] = $role['name'] ?? $this->legacyRoleName($roleSlug);
            $item['modules'] = $this->effectiveModules($item, $role);
            unset($item['passwordHash']);
            $out[] = $item;
        }
        return $out;
    }

    /** @return array<string, mixed>|null */
    public function find(string $id, ?string $actorRole = null): ?array
    {
        $user = $this->users->findById($id);
        if ($user === null) {
            return null;
        }
        $roleSlug = (string) ($user['role'] ?? '');
        $isSuper = in_array((string)$actorRole, ['super_admin', 'owner'], true);
        if ($actorRole !== null && !$isSuper && in_array($roleSlug, ['super_admin', 'owner'], true)) {
            // Strictly block retrieving Super Admin accounts for non-super-admins
            return null;
        }
        $role = $this->roles->findBySlug($roleSlug);
        $user['roleName'] = $role['name'] ?? $this->legacyRoleName($roleSlug);
        $user['modules'] = $this->effectiveModules($user, $role);
        return $user;
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function save(array $input, ?string $id, string $actorId, string $actorRole): array
    {
        $existing = $id !== null ? $this->users->findById($id) : null;
        if ($id !== null && $existing === null) {
            throw ValidationException::of(['_' => 'User not found.']);
        }

        $name = trim((string) ($input['name'] ?? ''));
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $role = trim((string) ($input['role'] ?? 'editor'));
        $password = (string) ($input['password'] ?? '');
        $isActive = !empty($input['isActive']);
        $postedModules = $input['modules'] ?? [];
        if (!is_array($postedModules)) {
            $postedModules = [];
        }
        $modules = array_values(array_filter(
            array_map('strval', $postedModules),
            static fn(string $k): bool => Modules::isValid($k)
        ));

        $errors = [];
        if (strlen($name) < 2 || strlen($name) > 120) {
            $errors['name'] = 'Name must be 2–120 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        }
        $clash = $this->users->findByEmail($email);
        if ($clash !== null && ($existing === null || $clash['id'] !== $existing['id'])) {
            $errors['email'] = 'That email is already in use.';
        }
        $roleRow = $this->roles->findBySlug($role);
        if ($roleRow === null && $role !== 'owner') {
            $errors['role'] = 'Choose a valid role.';
        }
        $actorIsSuper = in_array($actorRole, ['super_admin', 'owner'], true);
        $targetIsSuper = in_array($role, ['super_admin', 'owner'], true)
            || ($existing !== null && in_array((string) ($existing['role'] ?? ''), ['super_admin', 'owner'], true));

        // Admin cannot create, edit, or touch a Super Admin account
        if ($targetIsSuper && !$actorIsSuper) {
            throw ValidationException::of(['_' => 'Only Super Admin can manage Super Admin accounts.']);
        }

        $confirmPassword = (string) ($input['password_confirmation'] ?? $input['confirm_password'] ?? '');
        if ($existing === null || $password !== '') {
            if ($password !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match.';
            }
        }
        if ($existing === null && strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($existing !== null && $password !== '' && strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters.';
        }
        if ($existing !== null && $existing['id'] === $actorId && $role !== (string) $existing['role']) {
            if ($this->isLastSuperAdmin((string) $existing['id'], (string) $existing['role'])) {
                $errors['role'] = 'You cannot demote the last super admin.';
            }
        }
        $roleMods = [];
        if (is_array($roleRow) && is_array($roleRow['modules'] ?? null)) {
            $roleMods = array_values(array_filter(
                array_map('strval', $roleRow['modules']),
                static fn(string $k): bool => Modules::isValid($k)
            ));
        }
        if (in_array($role, ['super_admin', 'owner'], true)) {
            $modules = Modules::keys();
        } elseif ($modules === []) {
            $modules = $roleMods;
        }
        if (!in_array($role, ['super_admin', 'owner'], true) && $modules === []) {
            $errors['modules'] = 'Turn on at least one module.';
        }
        if ($errors !== []) {
            throw ValidationException::of($errors);
        }

        $storeModules = $modules;
        if (in_array($role, ['super_admin', 'owner'], true)) {
            $storeModules = [];
        } else {
            $posted = $modules;
            $fromRole = $roleMods;
            sort($posted);
            sort($fromRole);
            if ($posted === $fromRole) {
                $storeModules = [];
            }
        }

        $now = Str::now();
        $record = [
            'id' => $existing['id'] ?? Str::id('usr'),
            'email' => $email,
            'name' => $name,
            'role' => $role === 'owner' ? 'super_admin' : $role,
            'isActive' => $isActive,
            'failedLogins' => (int) ($existing['failedLogins'] ?? 0),
            'lockedUntil' => $existing['lockedUntil'] ?? null,
            'mustChangePassword' => $existing === null ? true : !empty($existing['mustChangePassword']),
            'createdAt' => $existing['createdAt'] ?? $now,
            'updatedAt' => $now,
            'passwordHash' => $existing['passwordHash'] ?? '',
            'modules' => $modules,
        ];
        if ($password !== '') {
            $record['passwordHash'] = password_hash($password, PASSWORD_DEFAULT);
            $record['mustChangePassword'] = true;
        }
        $record['modules'] = $storeModules;
        $this->users->save($record);
        $this->users->setModules($record['id'], $storeModules);
        $record['modules'] = $modules;
        Audit::log($existing ? 'user.update' : 'user.create', 'user', $record['id'], [
            'name' => $name,
            'email' => $email,
            'role' => $record['role'],
            'modules' => $modules,
            'by' => $actorId,
        ]);
        unset($record['passwordHash']);
        return $record;
    }

    public function setActive(string $id, bool $active, string $actorId, string $actorRole = ''): void
    {
        $user = $this->users->findById($id);
        if ($user === null) {
            throw ValidationException::of(['_' => 'User not found.']);
        }
        $targetIsSuper = in_array((string) ($user['role'] ?? ''), ['super_admin', 'owner'], true);
        $actorIsSuper = in_array($actorRole, ['super_admin', 'owner'], true);
        if ($targetIsSuper && !$actorIsSuper) {
            throw ValidationException::of(['_' => 'Only Super Admin can deactivate a Super Admin.']);
        }
        if ($id === $actorId && !$active) {
            throw ValidationException::of(['_' => 'You cannot disable your own account.']);
        }
        if (!$active && $this->isLastSuperAdmin($id, (string) $user['role'])) {
            throw ValidationException::of(['_' => 'The last super admin cannot be disabled.']);
        }
        $this->users->update($id, ['isActive' => $active]);
        Audit::log('user.visibility', 'user', $id, ['active' => $active]);
    }

    public function delete(string $id, string $actorId, string $actorRole = ''): void
    {
        $user = $this->users->findById($id);
        if ($user === null) {
            throw ValidationException::of(['_' => 'User not found.']);
        }
        $targetIsSuper = in_array((string) ($user['role'] ?? ''), ['super_admin', 'owner'], true);
        $actorIsSuper = in_array($actorRole, ['super_admin', 'owner'], true);
        if ($targetIsSuper && !$actorIsSuper) {
            throw ValidationException::of(['_' => 'Only Super Admin can delete a Super Admin.']);
        }
        if ($id === $actorId) {
            throw ValidationException::of(['_' => 'You cannot delete your own account.']);
        }
        if ($this->isLastSuperAdmin($id, (string) $user['role'])) {
            throw ValidationException::of(['_' => 'The last super admin cannot be deleted.']);
        }
        $this->users->delete($id);
        Audit::log('user.delete', 'user', $id, ['email' => $user['email'] ?? '']);
    }

    private function isLastSuperAdmin(string $id, string $role): bool
    {
        if (!in_array($role, ['super_admin', 'owner'], true)) {
            return false;
        }
        $n = $this->users->countByRole('super_admin') + $this->users->countByRole('owner');
        return $n <= 1;
    }

    /**
     * @param array<string, mixed> $user
     * @param array<string, mixed>|null $role
     * @return list<string>
     */
    private function effectiveModules(array $user, ?array $role): array
    {
        $slug = (string) ($user['role'] ?? '');
        if (in_array($slug, ['super_admin', 'admin', 'owner'], true)) {
            return Modules::keys();
        }
        $own = $user['modules'] ?? [];
        if (is_array($own) && $own !== []) {
            return array_values(array_filter(array_map('strval', $own), static fn(string $k): bool => Modules::isValid($k)));
        }
        $fromRole = $role['modules'] ?? [];
        return is_array($fromRole) ? array_values(array_filter(array_map('strval', $fromRole))) : [];
    }

    private function legacyRoleName(string $slug): string
    {
        return match ($slug) {
            'owner', 'super_admin' => 'Super admin',
            'admin' => 'Admin',
            'editor' => 'Editor',
            default => $slug,
        };
    }
}
