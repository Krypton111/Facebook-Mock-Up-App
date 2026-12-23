<?php
declare(strict_types=1);

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(array $settings): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $host = $settings['host'] ?? '127.0.0.1';
        $port = (int) ($settings['port'] ?? 3306);
        $name = $settings['name'] ?? 'instabam';
        $charset = $settings['charset'] ?? 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";

        self::$connection = new PDO(
            $dsn,
            (string) ($settings['username'] ?? ''),
            (string) ($settings['password'] ?? ''),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        return self::$connection;
    }
}
