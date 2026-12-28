<?php

declare(strict_types=1);

namespace App\Core;

final class Env
{
    private static array $variables = [];

    public static function load(string $path): void
    {
        // A production deployment may supply variables directly
        // through its hosting environment without a .env file.
        if (!is_file($path)) {
            return;
        }

        if (!is_readable($path)) {
            throw new \RuntimeException(
                'Environment file is unreadable.'
            );
        }

        $lines = file(
            $path,
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        if ($lines === false) {
            throw new \RuntimeException(
                'Unable to read the environment file.'
            );
        }

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            if (!str_contains($line, '=')) {
                continue;
            }

            [$name, $value] = explode('=', $line, 2);

            $name = trim($name);
            $value = trim($value);

            if (!preg_match('/^[A-Z][A-Z0-9_]*$/', $name)) {
                continue;
            }

            if (
                strlen($value) >= 2 &&
                (
                    ($value[0] === '"' && str_ends_with($value, '"')) ||
                    ($value[0] === "'" && str_ends_with($value, "'"))
                )
            ) {
                $value = substr($value, 1, -1);
            }

            self::$variables[$name] = $value;
        }
    }

    public static function get(
        string $name,
        ?string $default = null
    ): ?string {
        // Hosting environment variables take priority over .env.
        $value = getenv($name);

        if ($value !== false) {
            return $value;
        }

        if (isset($_ENV[$name])) {
            return (string) $_ENV[$name];
        }

        if (isset($_SERVER[$name])) {
            return (string) $_SERVER[$name];
        }

        return self::$variables[$name] ?? $default;
    }
}
