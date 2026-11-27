<?php

declare(strict_types=1);

use Gl\Domain\UserService;
use Gl\Domain\ValidationException;
use Gl\Repositories\RepositoryFactory;

$service = new UserService();
$actor = $auth->user() ?? [];
$actorId = (string) ($actor['id'] ?? '');
$actorRole = (string) ($actor['role'] ?? '');
$isSuperAdmin = in_array($actorRole, ['super_admin', 'owner'], true);
$action = $sub[0] ?? '';
$id = $sub[1] ?? null;

// Filter roles available in the form: Admin can only assign Admin role
$allRoles = RepositoryFactory::roles()->all();
$roles = [];
foreach ($allRoles as $r) {
    if (!$isSuperAdmin && in_array((string)($r['slug'] ?? ''), ['super_admin', 'owner'], true)) {
        continue;
    }
    $roles[] = $r;
}

if ($action === '') {
    render('users/list', [
        'title' => 'Users',
        'active' => 'users',
        'items' => $service->all($actorRole),
    ]);
    exit;
}

if ($action === 'new' || ($action === 'edit' && $id !== null)) {
    $account = $action === 'edit' ? $service->find((string) $id, $actorRole) : null;
    if ($action === 'edit' && $account === null) {
        flash_set('error', 'User not found.');
        redirect('users');
    }
    render('users/form', [
        'title' => $account ? 'Edit user' : 'Add user',
        'active' => 'users',
        'account' => $account,
        'roles' => $roles,
        'errors' => [],
    ]);
    exit;
}

if ($action === 'save' && is_post()) {
    csrf_check();
    $editId = (string) post('id', '');
    $editId = $editId !== '' ? $editId : null;
    try {
        $service->save($_POST, $editId, $actorId, $actorRole);
        flash_set('success', $editId ? 'User updated.' : 'User created.');
        redirect('users');
    } catch (ValidationException $e) {
        $account = $editId ? $service->find($editId) : null;
        $draft = array_merge($account ?? [], [
            'name' => (string) post('name'),
            'email' => (string) post('email'),
            'role' => (string) post('role'),
            'isActive' => !empty($_POST['isActive']),
            'modules' => is_array($_POST['modules'] ?? null) ? array_values($_POST['modules']) : [],
        ]);
        if ($editId) {
            $draft['id'] = $editId;
        }
        http_response_code(422);
        render('users/form', [
            'title' => $editId ? 'Edit user' : 'Add user',
            'active' => 'users',
            'account' => $draft,
            'roles' => $roles,
            'errors' => $e->errors(),
        ]);
        exit;
    }
}

if ($action === 'visibility' && $id !== null && is_post()) {
    csrf_check();
    try {
        $service->setActive((string) $id, (string) post('visible', '0') === '1', $actorId, $actorRole);
        flash_set('success', 'User status updated.');
    } catch (ValidationException $e) {
        flash_set('error', implode(' ', $e->errors()));
    }
    redirect('users');
}

if ($action === 'delete' && $id !== null && is_post()) {
    csrf_check();
    try {
        $service->delete((string) $id, $actorId, $actorRole);
        flash_set('success', 'User deleted.');
    } catch (ValidationException $e) {
        flash_set('error', implode(' ', $e->errors()));
    }
    redirect('users');
}

flash_set('error', 'Unknown action.');
redirect('users');
