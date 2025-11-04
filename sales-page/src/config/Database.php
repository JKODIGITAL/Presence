<?php
/**
 * Database Connection Handler
 */

namespace IndicatorSales\Config;

use PDO;
use PDOException;

class Database {
    private static ?PDO $connection = null;

    public static function getConnection(): PDO {
        if (self::$connection === null) {
            $config = require __DIR__ . '/config.php';
            $db = $config['db'];

            try {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $db['host'],
                    $db['port'],
                    $db['database'],
                    $db['charset']
                );

                self::$connection = new PDO(
                    $dsn,
                    $db['username'],
                    $db['password'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );

                // Set timezone
                $appConfig = $config['app'];
                date_default_timezone_set($appConfig['timezone']);

            } catch (PDOException $e) {
                error_log("Database connection failed: " . $e->getMessage());
                throw new \Exception("Database connection failed. Please try again later.");
            }
        }

        return self::$connection;
    }

    public static function closeConnection(): void {
        self::$connection = null;
    }
}
