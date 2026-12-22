<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Migration 008 Runner
|--------------------------------------------------------------------------
| CLI only. Uses the application's existing database connection.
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
        '/database/migrations/008_create_partner_management_tables.sql';

    if (!is_file($migrationFile) || !is_readable($migrationFile)) {
        throw new RuntimeException(
            'Partner migration SQL file was not found or cannot be read.'
        );
    }

    $sql = file_get_contents($migrationFile);

    if ($sql === false || trim($sql) === '') {
        throw new RuntimeException(
            'Partner migration SQL file is empty.'
        );
    }

    echo "\nApplying partner management migration 008...\n";

    $tables = [
        'partner_profiles',
        'partner_applications',
        'partner_documents',
        'partner_application_reviews',
    ];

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

    // Execute the complete SQL migration.
    // CREATE TABLE IF NOT EXISTS makes this safe to rerun
    // when all four tables have already been created.
    $pdo->exec($sql);

    echo "\nVerifying partner management tables...\n";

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

    echo "\nMigration 008 completed successfully.\n";

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nMigration failed: " . $exception->getMessage() . "\n"
    );

    exit(1);
}
