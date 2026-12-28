<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $driver = Env::get('DB_CONNECTION', 'mysql');
        $host = Env::get('DB_HOST', '127.0.0.1');
        $port = Env::get('DB_PORT', '3307');
        $database = Env::get('DB_DATABASE', 'ethiopia_elite_platform');
        $username = Env::get('DB_USERNAME', 'root');
        $password = Env::get('DB_PASSWORD', '');

        $sslCa = Env::get('DB_SSL_CA', '');
        $sslVerify = filter_var(
            Env::get('DB_SSL_VERIFY_SERVER_CERT', 'false'),
            FILTER_VALIDATE_BOOLEAN
        );

        if ($driver !== 'mysql') {
            throw new RuntimeException(
                'Unsupported database connection driver.'
            );
        }

        if (
            $host === null ||
            $port === null ||
            $database === null ||
            $username === null ||
            $password === null
        ) {
            throw new RuntimeException(
                'Database configuration is incomplete.'
            );
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $host,
            $port,
            $database
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if ($sslCa !== '') {
            if (!is_file($sslCa)) {
                throw new RuntimeException(
                    'The database SSL CA certificate file was not found.'
                );
            }

            $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = $sslVerify;
        }

        try {
            self::$connection = new PDO(
                $dsn,
                $username,
                $password,
                $options
            );

            return self::$connection;

        } catch (PDOException $exception) {
            error_log(
                'Database connection failed: ' . $exception->getMessage()
            );

            throw new RuntimeException(
                'Unable to connect to the application database.',
                0,
                $exception
            );
        }
    }
}
