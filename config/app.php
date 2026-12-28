<?php

declare(strict_types=1);

use App\Core\Env;

$environment = Env::get('APP_ENV', 'local') ?? 'local';
$debugValue = Env::get('APP_DEBUG', 'true') ?? 'true';
$applicationUrl = Env::get(
    'APP_URL',
    'http://localhost/ethiopia-elite-platform'
) ?? 'http://localhost/ethiopia-elite-platform';

return [
    'name' => 'ETHIOPIA ÉLITE',
    'environment' => $environment,
    'debug' => filter_var($debugValue, FILTER_VALIDATE_BOOLEAN),
    'url' => rtrim($applicationUrl, '/'),
    'timezone' => Env::get('APP_TIMEZONE', 'Africa/Addis_Ababa'),
    'locale' => Env::get('APP_LOCALE', 'en'),
    'fallback_locale' => Env::get('APP_FALLBACK_LOCALE', 'en'),
];
