<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(
        private string $method,
        private string $path,
        private array $query = [],
        private array $body = [],
        private array $uploadedFiles = []
    ) {
    }

    public static function capture(): self
    {
        $method = strtoupper(
            $_SERVER['REQUEST_METHOD'] ?? 'GET'
        );

        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        $scriptName = str_replace(
            '\\',
            '/',
            $_SERVER['SCRIPT_NAME'] ?? '/index.php'
        );

        // Determine the actual public directory URL.
        $publicBasePath = rtrim(
            str_replace(
                '\\',
                '/',
                dirname($scriptName)
            ),
            '/'
        );

        // Remove the public directory prefix from local URLs.
        if (
            $publicBasePath !== '' &&
            $publicBasePath !== '/' &&
            (
                $path === $publicBasePath ||
                str_starts_with($path, $publicBasePath . '/')
            )
        ) {
            $path = substr(
                $path,
                strlen($publicBasePath)
            ) ?: '/';
        }

        // Normalize the application route.
        $path = '/' . ltrim($path, '/');

        return new self(
            $method,
            $path,
            $_GET,
            $_POST,
            $_FILES
        );
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function query(
        string $key,
        mixed $default = null
    ): mixed {
        return $this->query[$key] ?? $default;
    }

    public function input(
        string $key,
        mixed $default = null
    ): mixed {
        return $this->body[$key] ?? $default;
    }

    public function all(): array
    {
        return array_merge($this->query, $this->body);
    }

    /**
     * Retrieve one uploaded file.
     */
    public function file(string $key): ?array
    {
        $file = $this->uploadedFiles[$key] ?? null;

        return is_array($file) ? $file : null;
    }

    /**
     * Retrieve all uploaded files.
     */
    public function files(): array
    {
        return $this->uploadedFiles;
    }
}
