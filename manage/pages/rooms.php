<?php

declare(strict_types=1);

use Gl\Domain\RoomService;
use Gl\Domain\ValidationException;

$service = new RoomService();
$action = $sub[0] ?? '';
$id = $sub[1] ?? null;

if ($action === '') {
    render('rooms/list', [
        'title' => 'Rooms',
        'active' => 'rooms',
        'items' => $service->all(),
        'counts' => $service->counts(),
    ]);
    exit;
}

if ($action === 'new' || ($action === 'edit' && $id !== null)) {
    $room = $action === 'edit' ? $service->find((string) $id) : null;
    if ($action === 'edit' && $room === null) {
        flash_set('error', 'Room not found.');
        redirect('rooms');
    }
    render('rooms/form', [
        'title' => $room ? 'Edit room' : 'Add room',
        'active' => 'rooms',
        'room' => $room,
        'errors' => [],
    ]);
    exit;
}

if ($action === 'save' && is_post()) {
    csrf_check();
    $editId = (string) post('id', '');
    $editId = $editId !== '' ? $editId : null;
    try {
        $saved = $service->save($_POST, $editId);
        flash_set('success', $editId ? 'Room updated.' : 'Room created.');
        redirect('rooms');
    } catch (ValidationException $e) {
        $room = $editId ? $service->find($editId) : null;
        $draft = array_merge($room ?? [], [
            'name' => (string) post('name'),
            'description' => (string) post('description'),
            'mainImage' => (string) post('mainImage'),
            'isVisible' => !empty($_POST['isVisible']),
        ]);
        if ($editId) {
            $draft['id'] = $editId;
        }
        http_response_code(422);
        render('rooms/form', [
            'title' => $editId ? 'Edit room' : 'Add room',
            'active' => 'rooms',
            'room' => $draft,
            'errors' => $e->errors(),
        ]);
        exit;
    }
}

if ($action === 'visibility' && $id !== null && is_post()) {
    csrf_check();
    $service->setVisibility((string) $id, (string) post('visible', '0') === '1');
    flash_set('success', 'Room visibility updated.');
    redirect('rooms');
}

if ($action === 'move' && $id !== null && is_post()) {
    csrf_check();
    $service->move((string) $id, (string) post('dir', 'down') === 'up' ? -1 : 1);
    redirect('rooms');
}

if ($action === 'reorder' && is_post()) {
    csrf_check();
    $raw = file_get_contents('php://input') ?: '';
    $payload = json_decode($raw, true);
    $ids = is_array($payload['ids'] ?? null) ? $payload['ids'] : (array) post('ids', []);
    $service->reorder(array_map('strval', $ids));
    if (wants_json()) {
        json_response(['ok' => true]);
    }
    flash_set('success', 'Room order saved.');
    redirect('rooms');
}

if ($action === 'delete' && $id !== null && is_post()) {
    csrf_check();
    $service->delete((string) $id);
    flash_set('success', 'Room deleted.');
    redirect('rooms');
}

http_response_code(404);
render('404', ['title' => 'Not found']);
