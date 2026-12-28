<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Migration 012 Runner
|--------------------------------------------------------------------------
| CLI only.
|
| Safety:
| - Existing tables are verified without modification.
| - Partial installations are never modified automatically.
| - Fresh installation requires --create-missing-tables.
| - No DROP, DELETE, or ALTER statements are executed here.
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
        '/database/migrations/012_create_tour_management_tables.sql';

    if (!is_file($migrationFile) || !is_readable($migrationFile)) {
        throw new RuntimeException(
            'Migration 012 SQL file was not found or cannot be read.'
        );
    }

    $sql = file_get_contents($migrationFile);

    if ($sql === false || trim($sql) === '') {
        throw new RuntimeException(
            'Migration 012 SQL file is empty.'
        );
    }

    $tables = [
        'partner_service_destinations',
        'partner_service_itinerary_days',
        'partner_service_booking_enquiries',
    ];

    echo "\nETHIOPIA ÉLITE — Migration 012 safety check\n";
    echo "--------------------------------------------\n";

    $existingTables = [];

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

        $exists = (int) $statement->fetchColumn() === 1;

        if ($exists) {
            $existingTables[] = $table;
            echo "EXISTS: {$table}\n";
        } else {
            echo "MISSING: {$table}\n";
        }
    }

    $existingCount = count($existingTables);
    $totalCount = count($tables);

    /*
     * All tables already exist.
     * Verify only. Do not execute the migration.
     */
    if ($existingCount === $totalCount) {
        echo "\nAll three tour management tables already exist.\n";
        echo "Verification completed. No database changes made.\n";

        exit(0);
    }

    /*
     * Partial installation.
     * Stop rather than risk an inconsistent schema.
     */
    if ($existingCount > 0) {
        throw new RuntimeException(
            'Only some migration 012 tables exist. ' .
            'Automatic creation has been stopped to protect existing data. ' .
            'Inspect the database before making any changes.'
        );
    }

    /*
     * Fresh installation.
     * Explicit confirmation is required.
     */
    $allowCreation = in_array(
        '--create-missing-tables',
        $argv,
        true
    );

    if (!$allowCreation) {
        echo "\nNo migration 012 tables were found.\n";
        echo "No database changes made.\n";
        echo "For an explicitly approved fresh installation, use:\n";
        echo "php database/apply_migration_012.php --create-missing-tables\n";

        exit(0);
    }

    echo "\nCreating tour management tables...\n";

    $pdo->exec($sql);

    echo "\nVerifying newly created tables...\n";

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

    echo "\nMigration 012 completed successfully.\n";

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nMigration 012 stopped: " .
        $exception->getMessage() .
        "\n"
    );

    exit(1);
}
