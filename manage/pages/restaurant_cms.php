<?php

declare(strict_types=1);

use Gl\Domain\PageService;
use Gl\Domain\ValidationException;

$service = new PageService();
$errors = [];

if (is_post()) {
    csrf_check();
    try {
        $service->saveRestaurant($_POST, $_FILES);
        flash_set('success', 'Restaurant content and images updated successfully. Public website updated.');
        redirect('restaurant-cms');
    } catch (ValidationException $e) {
        $errors = $e->errors();
    }
}

$values = $service->getRestaurant();

render('cms/restaurant', [
    'title' => 'Restaurant Management',
    'active' => 'restaurant_cms',
    'values' => $values,
    'errors' => $errors,
]);
