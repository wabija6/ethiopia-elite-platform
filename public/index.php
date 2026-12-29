<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php';

use App\Core\Env;
use App\Core\UpstashSessionHandler;

// Load environment variables before initializing sessions.
Env::load(BASE_PATH . '/.env');

// Detect the application environment.
$isProduction = Env::get('APP_ENV') === 'production';

// Initialize secure session settings.
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', '1440');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isProduction || (
            !empty($_SERVER['HTTPS']) &&
            $_SERVER['HTTPS'] !== 'off'
        ),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    // Production uses Upstash.
    // Local development uses PHP's default session storage.
    if ($isProduction) {
        $sessionHandler = new UpstashSessionHandler();

        session_set_save_handler($sessionHandler, true);
    }

    session_start();
}

// Initialize application.
$app = require BASE_PATH . '/bootstrap/app.php';

$app->run();
