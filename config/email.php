<?php

declare(strict_types=1);

use App\Core\Env;

return [
    /*
    |--------------------------------------------------------------------------
    | Email Delivery
    |--------------------------------------------------------------------------
    */

    'enabled' => filter_var(
        Env::get('MAIL_ENABLED', 'false'),
        FILTER_VALIDATE_BOOLEAN
    ),

    /*
    |--------------------------------------------------------------------------
    | SMTP Connection
    |--------------------------------------------------------------------------
    */

    'host' => Env::get('MAIL_HOST', ''),
    'port' => (int) Env::get('MAIL_PORT', '587'),

    'username' => Env::get('MAIL_USERNAME', ''),
    'password' => Env::get('MAIL_PASSWORD', ''),

    'encryption' => Env::get('MAIL_ENCRYPTION', 'tls'),

    /*
    |--------------------------------------------------------------------------
    | Sender Information
    |--------------------------------------------------------------------------
    */

    'from_address' => Env::get(
        'MAIL_FROM_ADDRESS',
        ''
    ),

    'from_name' => Env::get(
        'MAIL_FROM_NAME',
        'ETHIOPIA ÉLITE'
    ),

    /*
    |--------------------------------------------------------------------------
    | Email Defaults
    |--------------------------------------------------------------------------
    */

    'timeout' => (int) Env::get('MAIL_TIMEOUT', '20'),

    'charset' => 'UTF-8',
];
