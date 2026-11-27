<?php

declare(strict_types=1);

use Gl\Domain\PageService;
use Gl\Domain\ValidationException;

$service = new PageService();
$errors = [];

if (is_post()) {
    csrf_check();

    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? '';

    if ($action === 'delete' && $id !== '') {
        $service->deleteGalleryItem($id);
        flash_set('success', 'Gallery photo deleted. Public gallery updated.');
        redirect('gallery-cms');
    }

    try {
        $service->addGalleryItem($_POST, $_FILES);
        flash_set('success', 'Gallery photo added. Public gallery updated.');
        redirect('gallery-cms');
    } catch (ValidationException $e) {
        $errors = $e->errors();
    }
}

$items = $service->getGallery();
$categories = PageService::galleryCategories();

render('cms/gallery', [
    'title' => 'Gallery Management',
    'active' => 'gallery_cms',
    'items' => $items,
    'categories' => $categories,
    'errors' => $errors,
]);
