<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Tour and Pricing Migration 010 Runner
|--------------------------------------------------------------------------
| CLI only.
|
| Creates and verifies the tour, pricing and administrative review
| tables without requiring Partner profiles.
|
| IMPORTANT:
| This script is for database setup only.
| Do not execute it against an existing installation unless the
| migration has been reviewed and its effects are understood.
|--------------------------------------------------------------------------
*/

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Access denied.\n");
}

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';
require BASE_PATH . '/bootstrap/app.php';

use App\Core\Database;

try {
    $pdo = Database::connection();

    $migrationFile = BASE_PATH .
        '/database/migrations/010_create_service_pricing_tables.sql';

    if (!is_file($migrationFile) || !is_readable($migrationFile)) {
        throw new RuntimeException(
            'Tour pricing migration SQL file was not found or cannot be read.'
        );
    }

    $sql = file_get_contents($migrationFile);

    if ($sql === false || trim($sql) === '') {
        throw new RuntimeException(
            'Tour pricing migration SQL file is empty.'
        );
    }

    $tables = [
        'partner_services',
        'partner_service_prices',
        'partner_service_reviews',
    ];

    echo "\nETHIOPIA ÉLITE — Tour and Pricing Migration 010\n";
    echo "Checking database tables...\n\n";

    foreach ($tables as $table) {
        $statement = $pdo->prepare(
            'SELECT COUNT(*)
             FROM information_schema.tables
             WHERE table_schema = DATABASE()
               AND table_name = :table_name'
        );

        $statement->execute([
            'table_name' => $table,
        ]);

        if ((int) $statement->fetchColumn() > 0) {
            echo "Existing table detected: {$table}\n";
        } else {
            echo "Table will be created: {$table}\n";
        }
    }

    echo "\nApplying migration SQL...\n";

    $pdo->exec($sql);

    echo "\nVerifying tables...\n";

    foreach ($tables as $table) {
        $statement = $pdo->prepare(
            'SELECT COUNT(*)
             FROM information_schema.tables
             WHERE table_schema = DATABASE()
               AND table_name = :table_name'
        );

        $statement->execute([
            'table_name' => $table,
        ]);

        if ((int) $statement->fetchColumn() !== 1) {
            throw new RuntimeException(
                "Verification failed for table: {$table}"
            );
        }

        echo "OK: {$table}\n";
    }

    echo "\nMigration 010 setup verification completed.\n";

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nMigration failed: " . $exception->getMessage() . "\n"
    );

    exit(1);
}
