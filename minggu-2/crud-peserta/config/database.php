<?php
declare(strict_types=1);

/**
 * Class Database untuk mengelola koneksi PDO ke MySQL (db_magang).
 */
class Database
{
    private static ?PDO $pdo = null;

    public static function koneksi(): PDO
    {
        if (self::$pdo === null) {
            $host = '127.0.0.1';
            $db   = 'db_magang';
            $user = 'root';
            $pass = ''; // default Laragon kosong
            $dsn  = "mysql:host={$host};dbname={$db};charset=utf8mb4";

            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }

        return self::$pdo;
    }
}
