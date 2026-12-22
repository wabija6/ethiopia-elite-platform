<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Migration 006 Runner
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

    echo "\nChecking destination publishing status...\n";

    $column = $pdo->query(
        "SHOW COLUMNS FROM destinations LIKE 'status'"
    )->fetch();

    if ($column === false) {
        $pdo->exec(
            "ALTER TABLE destinations
             ADD COLUMN status ENUM('draft', 'published')
             NOT NULL DEFAULT 'published'
             AFTER image"
        );

        echo "Status column created successfully.\n";
    } else {
        echo "Status column already exists.\n";
    }

    $index = $pdo->query(
        "SHOW INDEX FROM destinations
         WHERE Key_name = 'idx_destinations_status'"
    )->fetch();

    if ($index === false) {
        $pdo->exec(
            "CREATE INDEX idx_destinations_status
             ON destinations (status)"
        );

        echo "Status index created successfully.\n";
    } else {
        echo "Status index already exists.\n";
    }

    $counts = $pdo->query(
        "SELECT status, COUNT(*) AS total
         FROM destinations
         GROUP BY status"
    )->fetchAll();

    echo "\nDestination status verification:\n";

    foreach ($counts as $row) {
        echo $row['status'] . ': ' . $row['total'] . "\n";
    }

    echo "\nMigration 006 completed successfully.\n";

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nMigration failed: " . $exception->getMessage() . "\n"
    );

    exit(1);
}
