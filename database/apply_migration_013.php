<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Migration 013
|--------------------------------------------------------------------------
| Rename legacy partner service tables to the new admin-managed names.
|
| Default: safety check only.
| Execute: php database/apply_migration_013.php --execute
|
| This migration never drops or copies existing records.
*/

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Access denied. Run this migration from the command line.\n");
}

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';

use App\Core\Database;

$tableMap = [
    'partner_services' => 'services',
    'partner_service_prices' => 'service_prices',
    'partner_service_destinations' => 'service_destinations',
    'partner_service_itinerary_days' => 'service_itinerary_days',
    'partner_service_booking_enquiries' => 'booking_enquiries',
    'partner_service_payments' => 'booking_payments',
    'partner_service_reviews' => 'service_reviews',
];

$executeMigration = in_array('--execute', $argv, true);

try {
    $pdo = Database::connection();

    echo "\nETHIOPIA ÉLITE — Migration 013\n";
    echo "--------------------------------\n";

    $check = $pdo->prepare(
        "SELECT ENGINE
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = :table_name
         LIMIT 1"
    );

    foreach ($tableMap as $oldName => $newName) {
        $check->execute(['table_name' => $oldName]);
        $oldEngine = $check->fetchColumn();

        $check->execute(['table_name' => $newName]);
        $newEngine = $check->fetchColumn();

        if ($oldEngine === false) {
            throw new RuntimeException(
                "Required old table is missing: {$oldName}"
            );
        }

        if ($newEngine !== false) {
            throw new RuntimeException(
                "New table name is already occupied: {$newName}"
            );
        }

        if (strcasecmp((string) $oldEngine, 'InnoDB') !== 0) {
            throw new RuntimeException(
                "Table {$oldName} is not InnoDB. Found: {$oldEngine}"
            );
        }

        echo "READY: {$oldName} -> {$newName}\n";
    }

    echo "\nAll seven tables passed the safety checks.\n";

    if (!$executeMigration) {
        echo "\nDRY RUN ONLY.\n";
        echo "No database changes were made.\n";
        echo "After application code is ready, execute with:\n";
        echo "php database/apply_migration_013.php --execute\n";
        exit(0);
    }

    echo "\nExecuting the table rename...\n";

    $renameParts = [];

    foreach ($tableMap as $oldName => $newName) {
        $renameParts[] = "`{$oldName}` TO `{$newName}`";
    }

    $pdo->exec(
        'RENAME TABLE ' . implode(', ', $renameParts)
    );

    echo "\nVerifying renamed tables...\n";

    foreach ($tableMap as $oldName => $newName) {
        $check->execute(['table_name' => $oldName]);
        $oldExists = $check->fetchColumn() !== false;

        $check->execute(['table_name' => $newName]);
        $newEngine = $check->fetchColumn();

        if ($oldExists || $newEngine === false) {
            throw new RuntimeException(
                "Post-migration verification failed: {$oldName} -> {$newName}"
            );
        }

        echo "OK: {$newName}\n";
    }

    echo "\nMigration 013 completed successfully.\n";
    echo "Existing table records were retained.\n";
    echo "Verify foreign-key relationships before using the application.\n";

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nMigration 013 stopped: " .
        $exception->getMessage() .
        "\n"
    );

    exit(1);
}
