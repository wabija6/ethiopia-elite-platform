<?php

declare(strict_types=1);

use App\Core\Application;
use App\Core\Env;

Env::load(BASE_PATH . '/.env');

$config = require BASE_PATH . '/config/app.php';

return new Application($config);
