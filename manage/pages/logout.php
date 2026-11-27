<?php

declare(strict_types=1);

if (is_post()) {
    csrf_check();
}
$auth->logout();
redirect('login');
