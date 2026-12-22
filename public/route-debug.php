
<?php

declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');

echo "REQUEST URI: ";
echo $_SERVER['REQUEST_URI'] ?? 'NOT FOUND';

echo "\n\nSCRIPT NAME: ";
echo $_SERVER['SCRIPT_NAME'] ?? 'NOT FOUND';

echo "\n\nPHP SELF: ";
echo $_SERVER['PHP_SELF'] ?? 'NOT FOUND';

echo "\n\nDOCUMENT ROOT: ";
echo $_SERVER['DOCUMENT_ROOT'] ?? 'NOT FOUND';

echo "\n\nPARSED PATH: ";
echo parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

echo "\n";
