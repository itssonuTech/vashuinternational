<?php

declare(strict_types=1);

$error = null;
if (is_post()) {
    csrf_check();
    $result = $auth->changePassword((string) post('current'), (string) post('new'), (string) post('confirm'));
    if ($result['ok']) {
        flash_set('success', 'Password updated.');
        redirect('profile');
    }
    $error = (string) ($result['error'] ?? 'Unable to change password.');
}

render('profile', ['title' => 'Profile', 'active' => 'profile', 'error' => $error]);
