<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    private function add(
        string $method,
        string $path,
        callable $handler
    ): void {
        $this->routes[$method][$this->normalizePath($path)] = $handler;
    }

    public function dispatch(Request $request): Response
    {
        $method = $request->method();
        $path = $this->normalizePath($request->path());

        $handler = $this->routes[$method][$path] ?? null;

        if ($handler === null) {
            return Response::html(
                '<h1>404 - Page Not Found</h1>',
                404
            );
        }

        $response = $handler($request);

        if (!$response instanceof Response) {
            throw new \RuntimeException(
                'Route handlers must return a Response instance.'
            );
        }

        return $response;
    }

    private function normalizePath(string $path): string
    {
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path === '' ? '/' : $path;
    }
}
