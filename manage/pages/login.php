<?php

declare(strict_types=1);

if ($auth->check()) {
    redirect($auth->homePath());
}

$error = null;
if (is_post()) {
    csrf_check();
    $result = $auth->attempt((string) post('email'), (string) post('password'));
    if ($result['ok']) {
        redirect($auth->homePath());
    }
    $error = (string) ($result['error'] ?? 'Login failed.');
}

render('login', ['title' => 'Login', 'error' => $error], 'guest');
