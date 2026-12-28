<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Migration 014
|--------------------------------------------------------------------------
| Creates:
| - service_departures
| - booking_reservations
|
| Default mode is a dry run.
| Execute with: php database/apply_migration_014.php --execute
|
| Existing booking and payment records are not modified.
*/

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Access denied. Run this utility from the command line.\n");
}

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';

use App\Core\Database;

$tableNames = [
    'service_departures',
    'booking_reservations',
];

$requiredExistingTables = [
    'services',
    'booking_enquiries',
];

$execute = in_array('--execute', $argv, true);

try {
    $pdo = Database::connection();

    echo "\nETHIOPIA ÉLITE — Migration 014\n";
    echo "----------------------------------------\n";

    $tableCheck = $pdo->prepare(
        'SELECT ENGINE
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name'
    );

    foreach ($requiredExistingTables as $table) {
        $tableCheck->execute(['table_name' => $table]);
        $engine = $tableCheck->fetchColumn();

        if ($engine === false) {
            throw new RuntimeException(
                "Required existing table is missing: {$table}"
            );
        }

        if (strcasecmp((string) $engine, 'InnoDB') !== 0) {
            throw new RuntimeException(
                "Required table must use InnoDB: {$table}"
            );
        }

        echo "OK: Existing table {$table} uses InnoDB.\n";
    }

    $existingCount = 0;

    foreach ($tableNames as $table) {
        $tableCheck->execute(['table_name' => $table]);
        $engine = $tableCheck->fetchColumn();

        if ($engine !== false) {
            $existingCount++;
            echo "FOUND: {$table} already exists.\n";
        } else {
            echo "READY: {$table} can be created.\n";
        }
    }

    if ($existingCount === count($tableNames)) {
        echo "\nBoth migration tables already exist.\n";
        echo "Checking their foreign keys...\n";

        $foreignKeyCheck = $pdo->query(
            "SELECT COUNT(*)
             FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE()
               AND REFERENCED_TABLE_NAME IS NOT NULL
               AND (
                   (TABLE_NAME = 'service_departures'
                    AND REFERENCED_TABLE_NAME = 'services')
                   OR
                   (TABLE_NAME = 'booking_reservations'
                    AND REFERENCED_TABLE_NAME = 'booking_enquiries')
                   OR
                   (TABLE_NAME = 'booking_reservations'
                    AND REFERENCED_TABLE_NAME = 'service_departures')
               )"
        );

        $foreignKeyCount = (int) $foreignKeyCheck->fetchColumn();

        if ($foreignKeyCount !== 3) {
            throw new RuntimeException(
                "Expected 3 foreign keys, found {$foreignKeyCount}."
            );
        }

        echo "OK: All 3 foreign keys exist.\n";
        echo "Migration 014 is already applied and verified.\n";
        exit(0);
    }

    if ($existingCount > 0) {
        throw new RuntimeException(
            'Only one migration table exists. Inspect the database before continuing.'
        );
    }

    $migrationFile =
        BASE_PATH . '/database/migrations/014_create_departures_and_reservations.sql';

    if (!is_file($migrationFile)) {
        throw new RuntimeException(
            'Migration SQL file was not found: ' . $migrationFile
        );
    }

    $sql = file_get_contents($migrationFile);

    if ($sql === false || trim($sql) === '') {
        throw new RuntimeException('Migration SQL file is empty or unreadable.');
    }

    $statements = preg_split(
        '/;\s*(?:\r?\n|$)/',
        trim($sql)
    );

    $statements = array_values(array_filter(
        array_map('trim', $statements ?: []),
        static fn(string $statement): bool => $statement !== ''
    ));

    if (count($statements) !== 2) {
        throw new RuntimeException(
            'Expected exactly two CREATE TABLE statements.'
        );
    }

    if (!$execute) {
        echo "\nAll safety checks passed.\n";
        echo "DRY RUN ONLY. No database changes were made.\n";
        echo "After application code is ready, execute with:\n";
        echo "php database/apply_migration_014.php --execute\n";
        exit(0);
    }

    echo "\nExecuting Migration 014...\n";

    foreach ($statements as $index => $statement) {
        $pdo->exec($statement);

        echo "CREATED: {$tableNames[$index]}\n";
    }

    echo "\nVerifying new tables...\n";

    foreach ($tableNames as $table) {
        $tableCheck->execute(['table_name' => $table]);
        $engine = $tableCheck->fetchColumn();

        if ($engine === false || strcasecmp((string) $engine, 'InnoDB') !== 0) {
            throw new RuntimeException(
                "Table verification failed: {$table}"
            );
        }

        echo "OK: {$table} (InnoDB)\n";
    }

    $foreignKeyCheck = $pdo->query(
        "SELECT COUNT(*)
         FROM information_schema.KEY_COLUMN_USAGE
         WHERE TABLE_SCHEMA = DATABASE()
           AND REFERENCED_TABLE_NAME IS NOT NULL
           AND (
               (TABLE_NAME = 'service_departures'
                AND REFERENCED_TABLE_NAME = 'services')
               OR
               (TABLE_NAME = 'booking_reservations'
                AND REFERENCED_TABLE_NAME = 'booking_enquiries')
               OR
               (TABLE_NAME = 'booking_reservations'
                AND REFERENCED_TABLE_NAME = 'service_departures')
           )"
    );

    $foreignKeyCount = (int) $foreignKeyCheck->fetchColumn();

    if ($foreignKeyCount !== 3) {
        throw new RuntimeException(
            "Expected 3 foreign keys after creation, found {$foreignKeyCount}."
        );
    }

    echo "OK: All 3 foreign-key relationships verified.\n";

    echo "\nMigration 014 completed successfully.\n";
    echo "Existing booking and payment records were not modified.\n";
} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nMigration 014 failed: " . $exception->getMessage() . "\n"
    );

    exit(1);
}