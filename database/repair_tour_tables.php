<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — Tour Tables Verification Utility
|--------------------------------------------------------------------------
| CLI only.
|
| Purpose:
| - Verify the renamed service and booking tables.
| - Never create, drop, rename or modify database tables.
| - Never modify existing records.
| - Historical migrations remain unchanged.
*/

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Access denied. Run this utility from the command line.\n");
}

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';

use App\Core\Database;

$requiredTables = [
    'services',
    'service_prices',
    'service_destinations',
    'service_itinerary_days',
    'booking_enquiries',
    'booking_payments',
    'service_reviews',
];

try {
    $pdo = Database::connection();

    echo "\nETHIOPIA ÉLITE — Service Database Verification\n";
    echo "----------------------------------------------\n";

    $allExist = true;

    $statement = $pdo->prepare(
        'SELECT COUNT(*)
         FROM information_schema.tables
         WHERE table_schema = DATABASE()
           AND table_name = :table_name'
    );

    foreach ($requiredTables as $table) {
        $statement->execute([
            'table_name' => $table,
        ]);

        $exists = (int) $statement->fetchColumn() === 1;

        if ($exists) {
            echo "OK: {$table}\n";
        } else {
            echo "MISSING: {$table}\n";
            $allExist = false;
        }
    }

    echo "\n";

    if (!$allExist) {
        echo "Verification incomplete.\n";
        echo "No database changes were made.\n";
        exit(1);
    }

    echo "All seven service-management tables exist.\n";
    echo "Verification completed. No database changes made.\n";

    exit(0);

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nDatabase verification failed: " .
        $exception->getMessage() .
        "\n"
    );

    exit(1);
}
