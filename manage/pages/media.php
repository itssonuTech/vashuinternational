<?php

declare(strict_types=1);

use Gl\Domain\MediaService;
use Gl\Domain\ValidationException;

$service = new MediaService();
$action = $sub[0] ?? '';
$id = $sub[1] ?? null;

// Picker JSON (used by the modal in room forms)
if ($action === 'picker.json') {
    $folder = (string) ($_GET['folder'] ?? '');
    $items = $service->all(in_array($folder, MediaService::FOLDERS, true) ? $folder : null);
    $out = array_map(static fn(array $m): array => [
        'id' => $m['id'],
        'path' => $m['path'],
        'url' => image_url((string) $m['path']),
        'thumb' => image_url((string) ($m['thumbPath'] ?: $m['path'])),
        'alt' => (string) ($m['alt'] ?? ''),
        'width' => (int) ($m['width'] ?? 0),
        'height' => (int) ($m['height'] ?? 0),
        'bytes' => (int) ($m['bytes'] ?? 0),
        'folder' => (string) ($m['folder'] ?? ''),
    ], $items);
    json_response(['ok' => true, 'items' => $out]);
}

if ($action === '') {
    $folder = (string) ($_GET['folder'] ?? '');
    $items = $service->all(in_array($folder, MediaService::FOLDERS, true) ? $folder : null);
    $selected = null;
    if (isset($_GET['view'])) {
        $selected = $service->find((string) $_GET['view']);
        if ($selected) {
            $selected['references'] = $service->references((string) $selected['path']);
        }
    }
    render('media/index', [
        'title' => 'Media Library',
        'active' => 'media',
        'items' => $items,
        'folder' => $folder,
        'selected' => $selected,
        'gd' => MediaService::gdAvailable(),
    ]);
    exit;
}

if ($action === 'upload' && is_post()) {
    csrf_check();
    $folder = (string) post('folder', 'site');
    $alt = (string) post('alt', '');
    try {
        if (!isset($_FILES['file'])) {
            throw new ValidationException(['file' => 'No file selected.']);
        }
        // Support multiple files
        $files = $_FILES['file'];
        $stored = [];
        if (is_array($files['name'])) {
            foreach ($files['name'] as $i => $_) {
                $one = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i],
                ];
                $stored[] = $service->storeUpload($one, $folder, $alt);
            }
        } else {
            $stored[] = $service->storeUpload($files, $folder, $alt);
        }
        if (wants_json()) {
            $first = $stored[0];
            json_response(['ok' => true, 'item' => [
                'id' => $first['id'],
                'path' => $first['path'],
                'url' => image_url((string) $first['path']),
                'thumb' => image_url((string) ($first['thumbPath'] ?: $first['path'])),
                'alt' => (string) ($first['alt'] ?? ''),
            ]]);
        }
        flash_set('success', count($stored) . ' image(s) uploaded.');
        redirect('media?view=' . $stored[0]['id']);
    } catch (ValidationException $e) {
        if (wants_json()) {
            json_response(['ok' => false, 'errors' => $e->errors()], 422);
        }
        flash_set('error', implode(' ', $e->errors()));
        redirect('media');
    }
}

if ($action === 'alt' && $id !== null && is_post()) {
    csrf_check();
    $service->updateAlt((string) $id, (string) post('alt'));
    flash_set('success', 'Alt text saved.');
    redirect('media?view=' . rawurlencode((string) $id));
}

if ($action === 'replace' && $id !== null && is_post()) {
    csrf_check();
    try {
        $service->replaceUpload((string) $id, $_FILES['file'] ?? []);
        flash_set('success', 'Image replaced. All references now show the new file.');
    } catch (ValidationException $e) {
        flash_set('error', implode(' ', $e->errors()));
    }
    redirect('media?view=' . rawurlencode((string) $id));
}

if ($action === 'delete' && $id !== null && is_post()) {
    csrf_check();
    try {
        $service->delete((string) $id);
        flash_set('success', 'Image deleted.');
        redirect('media');
    } catch (ValidationException $e) {
        flash_set('error', implode(' ', $e->errors()));
        redirect('media?view=' . rawurlencode((string) $id));
    }
}

http_response_code(404);
render('404', ['title' => 'Not found']);
