<?php

declare(strict_types=1);

namespace Gl\Auth;

use Gl\Config\Config;
use Gl\Contracts\UserRepository;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Logger;

final class Auth
{
    private UserRepository $users;

    /** @var list<string>|null */
    private ?array $moduleCache = null;

    public function __construct(?UserRepository $users = null)
    {
        $this->users = $users ?? RepositoryFactory::users();
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, mixed>|null */
    public function user(): ?array
    {
        $id = $_SESSION['user_id'] ?? null;
        if (!is_string($id) || $id === '') {
            return null;
        }
        $user = $this->users->findById($id);
        if ($user === null || empty($user['isActive'])) {
            return null;
        }
        return $user;
    }

    public function requireLogin(): void
    {
        if (!$this->check()) {
            header('Location: ' . $this->manageUrl('login'));
            exit;
        }
    }

    public function requireRole(string ...$roles): void
    {
        $this->requireLogin();
        $user = $this->user();
        $role = (string) ($user['role'] ?? '');
        if (!in_array($role, $roles, true)) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }

    public function attempt(string $email, string $password): array
    {
        $email = strtolower(trim($email));
        if ($email === '' || $password === '') {
            return ['ok' => false, 'error' => 'Email and password are required.'];
        }

        if ($this->users->isThrottled($email)) {
            Logger::warning('login_throttled', ['email' => $email]);
            return ['ok' => false, 'error' => 'Too many failed attempts. Try again later.'];
        }

        $user = $this->users->findByEmail($email);
        $hash = is_array($user) ? (string) ($user['passwordHash'] ?? '') : '';
        $valid = is_array($user) && !empty($user['isActive']) && $hash !== '' && password_verify($password, $hash);

        if (!$valid) {
            $this->registerFailure($email, $user);
            Logger::warning('login_failed', ['email' => $email]);
            return ['ok' => false, 'error' => 'Invalid email or password.'];
        }

        if (!empty($user['lockedUntil']) && strtotime((string) $user['lockedUntil']) > time()) {
            return ['ok' => false, 'error' => 'Account temporarily locked. Try again later.'];
        }

        $this->clearFailures($email, $user);
        Session::regenerate();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $this->normalizeRole((string) ($user['role'] ?? ''));
        $_SESSION['user_name'] = $user['name'];
        $this->moduleCache = null;

        Logger::info('login_success', ['userId' => $user['id']]);

        return ['ok' => true, 'user' => $user];
    }

    public function logout(): void
    {
        $id = $_SESSION['user_id'] ?? null;
        Logger::info('logout', ['userId' => $id]);
        Session::destroy();
    }

    public function isOwner(): bool
    {
        return $this->isSuperAdmin();
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->normalizeRole((string) ($this->user()['role'] ?? '')), ['super_admin', 'owner'], true);
    }

    public function isAdmin(): bool
    {
        return $this->normalizeRole((string) ($this->user()['role'] ?? '')) === 'admin';
    }

    public function isStaff(): bool
    {
        return in_array($this->normalizeRole((string) ($this->user()['role'] ?? '')), ['super_admin', 'admin', 'owner'], true);
    }

    public function can(string $module): bool
    {
        if (!$this->check()) {
            return false;
        }
        if (in_array($module, ['profile', 'logout', 'login'], true)) {
            return true;
        }
        if ($this->isStaff()) {
            return Modules::isValid($module) || $module === 'dashboard';
        }
        return in_array($module, $this->modules(), true);
    }

    /** @return list<string> */
    public function modules(): array
    {
        if ($this->moduleCache !== null) {
            return $this->moduleCache;
        }
        if ($this->isStaff()) {
            return $this->moduleCache = Modules::keys();
        }
        $user = $this->user() ?? [];
        $own = $user['modules'] ?? [];
        if (is_array($own) && $own !== []) {
            $valid = array_values(array_filter(array_map('strval', $own), static fn(string $k): bool => Modules::isValid($k)));
            if ($valid !== []) {
                return $this->moduleCache = $valid;
            }
        }
        $slug = $this->normalizeRole((string) ($user['role'] ?? ''));
        try {
            $mods = RepositoryFactory::roles()->modulesFor($slug);
        } catch (\Throwable) {
            $mods = $slug === 'editor' ? ['dashboard', 'blogs', 'rooms', 'media'] : [];
        }
        return $this->moduleCache = $mods;
    }

    public function roleName(): string
    {
        $slug = $this->normalizeRole((string) ($this->user()['role'] ?? ''));
        try {
            $role = RepositoryFactory::roles()->findBySlug($slug);
            if ($role !== null) {
                return (string) $role['name'];
            }
        } catch (\Throwable) {
        }
        return match ($slug) {
            'owner', 'super_admin' => 'Super admin',
            'editor' => 'Editor',
            default => $slug,
        };
    }

    public function homePath(): string
    {
        if ($this->can('dashboard')) {
            return 'dashboard';
        }
        foreach ($this->modules() as $key) {
            return $key === 'settings' ? 'settings/contact' : $key;
        }
        return 'profile';
    }

    private function normalizeRole(string $role): string
    {
        return $role === 'owner' ? 'super_admin' : $role;
    }

    /** @return array{ok: bool, error?: string} */
    public function changePassword(string $current, string $new, string $confirm): array
    {
        $user = $this->user();
        if ($user === null) {
            return ['ok' => false, 'error' => 'Not signed in.'];
        }
        if (!password_verify($current, (string) ($user['passwordHash'] ?? ''))) {
            return ['ok' => false, 'error' => 'Current password is incorrect.'];
        }
        if (strlen($new) < 10) {
            return ['ok' => false, 'error' => 'New password must be at least 10 characters.'];
        }
        if ($new !== $confirm) {
            return ['ok' => false, 'error' => 'New password and confirmation do not match.'];
        }
        if (password_verify($new, (string) ($user['passwordHash'] ?? ''))) {
            return ['ok' => false, 'error' => 'New password must differ from the current one.'];
        }
        $this->updateUser((string) $user['id'], [
            'passwordHash' => password_hash($new, PASSWORD_DEFAULT),
            'mustChangePassword' => false,
        ]);
        Session::regenerate();
        Logger::info('password_changed', ['userId' => $user['id']]);
        return ['ok' => true];
    }

    public function manageUrl(string $path = ''): string
    {
        $base = $this->basePath();
        $path = trim($path, '/');
        return $path === '' ? $base . '/' : $base . '/' . $path;
    }

    public function basePath(): string
    {
        // When running under root or PHP built-in server or subfolder
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
        if (str_contains($uri, '/admin')) {
            $prefix = substr($uri, 0, (int)strpos($uri, '/admin') + 6);
            return rtrim($prefix, '/');
        }
        if (str_contains($uri, '/manage')) {
            $prefix = substr($uri, 0, (int)strpos($uri, '/manage') + 7);
            return rtrim($prefix, '/');
        }
        $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin'));
        return rtrim($script, '/');
    }

    /** @param array<string, mixed>|null $user */
    private function registerFailure(string $email, ?array $user): void
    {
        $max = (int) Config::get('login_max_attempts', 5);
        $lockSeconds = (int) Config::get('login_lockout_seconds', 900);
        $lockedOut = $this->users->registerFailure($email, $max, $lockSeconds);
        if (is_array($user)) {
            $patch = ['failedLogins' => (int) ($user['failedLogins'] ?? 0) + 1];
            if ($lockedOut) {
                $patch['lockedUntil'] = date('c', time() + $lockSeconds);
            }
            $this->users->update((string) $user['id'], $patch);
        }
    }

    private function clearFailures(string $email, array $user): void
    {
        $this->users->clearThrottle($email);
        $this->users->update((string) $user['id'], [
            'failedLogins' => 0,
            'lockedUntil' => null,
        ]);
    }

    /** @param array<string, mixed> $patch */
    private function updateUser(string $userId, array $patch): void
    {
        $this->users->update($userId, $patch);
    }
}
