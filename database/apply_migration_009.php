<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Migration 009 Runner
|--------------------------------------------------------------------------
| Destination reviews, ratings and review moderation.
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
        '/database/migrations/009_create_destination_reviews.sql';

    if (!is_file($migrationFile) || !is_readable($migrationFile)) {
        throw new RuntimeException(
            'Destination reviews migration SQL file was not found or cannot be read.'
        );
    }

    $sql = file_get_contents($migrationFile);

    if ($sql === false || trim($sql) === '') {
        throw new RuntimeException(
            'Destination reviews migration SQL file is empty.'
        );
    }

    echo "\nApplying destination reviews migration 009...\n";

    $tables = [
        'destination_reviews',
        'destination_review_photos',
        'destination_review_reports',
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

    echo "\nExecuting migration SQL...\n";

    $pdo->exec($sql);

    echo "\nVerifying destination review tables...\n";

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

    echo "\nMigration 009 completed successfully.\n";

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nMigration failed: " . $exception->getMessage() . "\n"
    );

    exit(1);
}
