<?php

namespace App\Core;

class Config
{
    private static array $config;

    public static function load(): void
    {
        if (!isset(self::$config)) {
            self::$config = require __DIR__.'/../../.env.php';
        }
    }

    public static function db(?string $key = null)
    {
        self::load();

        return $key ? self::$config['db'][$key] ?? null : self::$config['db'];
    }

    public static function app(?string $key = null)
    {
        self::load();

        return $key ? self::$config['app'][$key] ?? null : self::$config['app'];
    }
}
