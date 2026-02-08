<?php

final class Database
{
    public static function pdo(): PDO
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // error jadi exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch array asosiatif
            PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statement asli
        ]);

        return $pdo;
    }
}