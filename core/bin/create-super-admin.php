<?php

declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    fwrite(STDERR, "Error: This script can only be run from the command line.\n");
    exit(1);
}

require dirname(__DIR__) . '/bootstrap.php';

use Gl\Domain\Audit;
use Gl\Domain\UserService;
use Gl\Domain\ValidationException;
use Gl\Import\RbacInstaller;
use Gl\Repositories\RepositoryFactory;
use Gl\Support\Database;
use Gl\Support\Str;

fwrite(STDOUT, "====================================================\n");
fwrite(STDOUT, "   VashuInternationalhotel - Create First Super Admin (CLI)     \n");
fwrite(STDOUT, "====================================================\n\n");

// Ensure database driver is MySQL
if (RepositoryFactory::driver() !== 'mysql') {
    fwrite(STDERR, "Error: storage_driver is not set to 'mysql' in storage/config.local.php\n");
    exit(1);
}

try {
    Database::pdo();
} catch (\Throwable $e) {
    fwrite(STDERR, "Database connection failed: " . $e->getMessage() . "\n");
    exit(1);
}

// Ensure schema and roles are setup
RbacInstaller::ensure();

// Check if a super_admin account already exists
$usersRepo = RepositoryFactory::users();
$allUsers = $usersRepo->all();
$superAdminCount = 0;
foreach ($allUsers as $u) {
    if (in_array((string)($u['role'] ?? ''), ['super_admin', 'owner'], true)) {
        $superAdminCount++;
    }
}

if ($superAdminCount > 0) {
    fwrite(STDOUT, "A Super Admin account already exists in the database ($superAdminCount found).\n");
    fwrite(STDOUT, "Do you want to create an ADDITIONAL Super Admin? (y/N): ");
    $confirm = trim((string) fgets(STDIN));
    if (strtolower($confirm) !== 'y') {
        fwrite(STDOUT, "Operation cancelled.\n");
        exit(0);
    }
}

// Prompt for Full Name
fwrite(STDOUT, "Full Name: ");
$name = trim((string) fgets(STDIN));
if ($name === '') {
    fwrite(STDERR, "Error: Name cannot be empty.\n");
    exit(1);
}

// Prompt for Email / Username
fwrite(STDOUT, "Email Address: ");
$email = strtolower(trim((string) fgets(STDIN)));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Error: Invalid email address.\n");
    exit(1);
}

if ($usersRepo->findByEmail($email) !== null) {
    fwrite(STDERR, "Error: A user with this email address already exists.\n");
    exit(1);
}

// Prompt for Password
fwrite(STDOUT, "Password (min 8 characters): ");
$password = trim((string) fgets(STDIN));
if (strlen($password) < 8) {
    fwrite(STDERR, "Error: Password must be at least 8 characters.\n");
    exit(1);
}

fwrite(STDOUT, "Confirm Password: ");
$confirmPassword = trim((string) fgets(STDIN));
if ($password !== $confirmPassword) {
    fwrite(STDERR, "Error: Passwords do not match.\n");
    exit(1);
}

// Hash password and insert into MySQL
$id = 'usr_' . bin2hex(random_bytes(8));
$now = Str::now();
$passwordHash = password_hash($password, PASSWORD_BCRYPT);

$record = [
    'id' => $id,
    'name' => $name,
    'email' => $email,
    'role' => 'super_admin',
    'passwordHash' => $passwordHash,
    'isActive' => true,
    'failedLogins' => 0,
    'lockedUntil' => null,
    'passwordResetTokenHash' => null,
    'passwordResetExpires' => null,
    'mustChangePassword' => false,
    'modules' => [],
    'createdAt' => $now,
    'updatedAt' => $now,
];

try {
    $usersRepo->save($record);
    Audit::log('user.create_cli', 'user', $id, ['email' => $email, 'role' => 'super_admin']);
    fwrite(STDOUT, "\n[SUCCESS] Super Admin account created successfully in MySQL!\n");
    fwrite(STDOUT, "Email: $email\n");
    fwrite(STDOUT, "Role: super_admin\n\n");
} catch (\Throwable $e) {
    fwrite(STDERR, "Failed to save user: " . $e->getMessage() . "\n");
    exit(1);
}
