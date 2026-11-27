<?php

declare(strict_types=1);

use Gl\Domain\PageService;
use Gl\Domain\ValidationException;

$service = new PageService();
$errors = [];

if (is_post()) {
    csrf_check();
    try {
        $service->saveHome($_POST, $_FILES);
        flash_set('success', 'Home page content and images updated successfully. Public website updated.');
        redirect('home-cms');
    } catch (ValidationException $e) {
        $errors = $e->errors();
    }
}

$values = $service->getHome();

render('cms/home', [
    'title' => 'Home Page Management',
    'active' => 'home_cms',
    'values' => $values,
    'errors' => $errors,
]);
