<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| ETHIOPIA ÉLITE — First Administrator Provisioning
|--------------------------------------------------------------------------
|
| Run from PowerShell using PHP CLI.
| Never expose this script through a public web route.
|
*/

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Access denied.\n");
}

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';

require BASE_PATH . '/bootstrap/app.php';

use App\Core\Database;
use App\Repositories\UserRepository;

echo "\n";
echo "============================================\n";
echo " ETHIOPIA ÉLITE — ADMIN ACCOUNT SETUP\n";
echo "============================================\n\n";

try {
    $pdo = Database::connection();

    // Only allow this setup when no administrator exists.
    $statement = $pdo->query(
        "SELECT id FROM users WHERE role = 'admin' LIMIT 1"
    );

    if ($statement->fetch(PDO::FETCH_ASSOC) !== false) {
        exit(
            "An administrator account already exists.\n" .
            "Setup stopped for security.\n"
        );
    }

    echo "Administrator name: ";
    $name = trim((string) fgets(STDIN));

    echo "Administrator email: ";
    $email = trim((string) fgets(STDIN));

    if ($name === '' || $email === '') {
        exit("Name and email are required.\n");
    }

    /*
     * Password is supplied through a temporary process
     * environment variable, not typed into a visible prompt.
     */
    $password = getenv('ETHIOPIA_ADMIN_PASSWORD');

    if (!is_string($password) || $password === '') {
        exit("Secure password input was not provided.\n");
    }

    if (strlen($password) < 12) {
        exit("Password must contain at least 12 characters.\n");
    }

    if (strlen($password) > 4096) {
        exit("Password is too long.\n");
    }

    $users = new UserRepository($pdo);

    if ($users->findByEmail($email) !== null) {
        exit("An account with this email already exists.\n");
    }

    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    if (!is_string($passwordHash)) {
        exit("Password hashing failed.\n");
    }

    $userId = $users->create(
        $name,
        $email,
        $passwordHash,
        'admin',
        'active'
    );

    echo "\nAdministrator created successfully.\n";
    echo "Administrator ID: " . $userId . "\n";
    echo "Role: admin\n";
    echo "Status: active\n";
    echo "\nYou can now sign in at /admin/login.\n";

} catch (Throwable $exception) {
    fwrite(
        STDERR,
        "\nSetup failed: " . $exception->getMessage() . "\n"
    );

    exit(1);

} finally {
    if (isset($password)) {
        $password = '';
    }

    if (isset($passwordHash)) {
        $passwordHash = '';
    }
}
