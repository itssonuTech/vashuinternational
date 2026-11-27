<?php

declare(strict_types=1);

/**
 * Vashu International Hotel - SMTP Mail Configuration
 * Ready for InfinityFree hosting and Gmail SMTP App Password
 */

return [
    /*
    |--------------------------------------------------------------------------
    | SMTP Mail Credentials (Gmail App Password)
    |--------------------------------------------------------------------------
    | To connect your hotel Gmail:
    |   1. Turn ON 2-Step Verification on Vashuinternational97@gmail.com
    |   2. Go to Google Account > Security > App Passwords
    |   3. Create an app password named "Hotel Website" (generates 16 letters)
    |   4. Paste into SMTP_PASS below (or into .env file)
    */
    'SMTP_HOST'       => getenv('SMTP_HOST') ?: 'smtp.gmail.com',
    'SMTP_PORT'       => (int)(getenv('SMTP_PORT') ?: 587),
    'SMTP_ENCRYPTION' => getenv('SMTP_ENCRYPTION') ?: 'tls', // 'tls' or 'ssl'
    'SMTP_USER'       => getenv('SMTP_USER') ?: 'Vashuinternational97@gmail.com',
    'SMTP_PASS'       => getenv('SMTP_PASS') ?: 'PASTE_YOUR_GMAIL_APP_PASSWORD_HERE',

    // Email From Name & Address
    'FROM_EMAIL'      => getenv('FROM_EMAIL') ?: 'Vashuinternational97@gmail.com',
    'FROM_NAME'       => getenv('FROM_NAME') ?: 'Vashu International Hotel',

    // Hotel Admin Notification Contact
    'ADMIN_EMAIL'     => getenv('HOTEL_ADMIN_EMAIL') ?: 'Vashuinternational97@gmail.com',
    'ADMIN_WHATSAPP'  => getenv('HOTEL_WHATSAPP_PHONE') ?: '9973886801',
];
