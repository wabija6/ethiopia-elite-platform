<?php
declare(strict_types=1);

namespace App\Core;

final class Application
{
    private Router $router;

    public function __construct(
        private array $config
    ) {
        $this->router = new Router();

        $registerRoutes = require BASE_PATH . '/routes/web.php';

        $registerRoutes($this->router);
    }

    public function run(): void
    {
        date_default_timezone_set(
            $this->config['timezone'] ?? 'UTC'
        );

        $request = Request::capture();

        $response = $this->router->dispatch($request);

        $response->send();
    }
}
