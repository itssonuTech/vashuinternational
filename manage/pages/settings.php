<?php

declare(strict_types=1);

use Gl\Domain\SettingsService;
use Gl\Domain\ValidationException;

$service = new SettingsService();
$tab = $sub[0] ?? 'contact';

if ($tab === 'contact') {
    $errors = [];
    if (is_post()) {
        csrf_check();
        try {
            $service->saveContact($_POST);
            flash_set('success', 'Contact details saved. The header, footer and contact page now use these values.');
            redirect('settings/contact');
        } catch (ValidationException $e) {
            $errors = $e->errors();
        }
    }
    $values = is_post() ? array_merge($service->contact(), array_map('strval', array_intersect_key($_POST, SettingsService::contactDefaults()))) : $service->contact();
    render('settings/contact', [
        'title' => 'Contact details',
        'active' => 'settings',
        'values' => $values,
        'errors' => $errors,
    ]);
    exit;
}

if ($tab === 'booking') {
    $errors = [];
    if (is_post()) {
        csrf_check();
        try {
            $service->saveBooking($_POST);
            flash_set('success', 'Booking settings saved.');
            redirect('settings/booking');
        } catch (ValidationException $e) {
            $errors = $e->errors();
        }
    }
    $values = $service->booking();
    if (is_post()) {
        $values['url'] = (string) post('url', $values['url']);
        $values['priceDisclaimer'] = (string) post('priceDisclaimer', $values['priceDisclaimer']);
    }
    render('settings/booking', [
        'title' => 'Booking',
        'active' => 'settings',
        'values' => $values,
        'errors' => $errors,
    ]);
    exit;
}

http_response_code(404);
render('404', ['title' => 'Not found']);
