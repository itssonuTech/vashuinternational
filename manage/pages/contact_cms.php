<?php

declare(strict_types=1);

use Gl\Domain\SettingsService;
use Gl\Domain\ValidationException;

$service = new SettingsService();
$errors = [];

if (is_post()) {
    csrf_check();
    try {
        $service->saveContact($_POST);
        flash_set('success', 'Contact details updated. Public contact section and footer updated.');
        redirect('contact-cms');
    } catch (ValidationException $e) {
        $errors = $e->errors();
    }
}

$values = is_post() ? array_merge($service->contact(), array_map('strval', array_intersect_key($_POST, SettingsService::contactDefaults()))) : $service->contact();

render('cms/contact', [
    'title' => 'Contact Page Management',
    'active' => 'contact_cms',
    'values' => $values,
    'errors' => $errors,
]);
