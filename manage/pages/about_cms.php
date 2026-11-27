<?php

declare(strict_types=1);

use Gl\Domain\PageService;
use Gl\Domain\ValidationException;

$service = new PageService();
$errors = [];

if (is_post()) {
    csrf_check();
    try {
        $service->saveAbout($_POST, $_FILES);
        flash_set('success', 'About page content and banner updated successfully. Public website updated.');
        redirect('about-cms');
    } catch (ValidationException $e) {
        $errors = $e->errors();
    }
}

$values = $service->getAbout();

render('cms/about', [
    'title' => 'About Page Management',
    'active' => 'about_cms',
    'values' => $values,
    'errors' => $errors,
]);
