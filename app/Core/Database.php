<?php

namespace App\Core;

class Database
{
    private static ?\PDO $pdo = null;

    public static function pdo(): \PDO
    {
        if (!self::$pdo) {
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s',
                Config::db('host'), Config::db('port'), Config::db('name'), Config::db('charset'));
            self::$pdo = new \PDO($dsn, Config::db('user'), Config::db('pass'), [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ]);
        }

        return self::$pdo;
    }
}
