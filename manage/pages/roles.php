<?php

declare(strict_types=1);

use Gl\Auth\Modules;
use Gl\Domain\RoleService;
use Gl\Domain\ValidationException;

$service = new RoleService();
$actor = $auth->user() ?? [];
$actorRole = (string) ($actor['role'] ?? '');
$isSuperAdmin = in_array($actorRole, ['super_admin', 'owner'], true);
$action = $sub[0] ?? '';
$id = $sub[1] ?? null;

if ($action === '') {
    render('roles/list', [
        'title' => 'Roles & modules',
        'active' => 'roles',
        'items' => $service->all($actorRole),
    ]);
    exit;
}

if ($action === 'new' || ($action === 'edit' && $id !== null)) {
    $role = $action === 'edit' ? $service->find((string) $id, $actorRole) : null;
    if ($action === 'edit' && $role === null) {
        flash_set('error', 'Role not found.');
        redirect('roles');
    }
    render('roles/form', [
        'title' => $role ? 'Edit role' : 'Add role',
        'active' => 'roles',
        'role' => $role,
        'moduleGroups' => Modules::grouped(),
        'errors' => [],
    ]);
    exit;
}

if ($action === 'save' && is_post()) {
    csrf_check();
    $editId = (string) post('id', '');
    $editId = $editId !== '' ? $editId : null;
    try {
        $saved = $service->save($_POST, $editId, $actorRole);
        flash_set('success', $editId ? 'Role updated.' : 'Role created.');
        redirect('roles');
    } catch (ValidationException $e) {
        $role = $editId ? $service->find($editId, $actorRole) : null;
        $draft = array_merge($role ?? [], [
            'name' => (string) post('name'),
            'slug' => (string) post('slug'),
            'description' => (string) post('description'),
            'modules' => is_array($_POST['modules'] ?? null) ? array_values($_POST['modules']) : [],
        ]);
        if ($editId) {
            $draft['id'] = $editId;
        }
        http_response_code(422);
        render('roles/form', [
            'title' => $editId ? 'Edit role' : 'Add role',
            'active' => 'roles',
            'role' => $draft,
            'moduleGroups' => Modules::grouped(),
            'errors' => $e->errors(),
        ]);
        exit;
    }
}

if ($action === 'delete' && $id !== null && is_post()) {
    csrf_check();
    try {
        $service->delete((string) $id, $actorRole);
        flash_set('success', 'Role deleted.');
    } catch (ValidationException $e) {
        flash_set('error', implode(' ', $e->errors()));
    }
    redirect('roles');
}

flash_set('error', 'Unknown action.');
redirect('roles');
