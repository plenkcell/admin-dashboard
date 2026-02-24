<?php

namespace App\Config;

use App\Core\Env;
use PDO;

class Database
{
    public static function connect()
    {
        $dsn = "mysql:host=" . Env::get('DB_HOST') .
            ";dbname=" . Env::get('DB_NAME') .
            ";charset=utf8mb4";

        return new PDO(
            $dsn,
            Env::get('DB_USER'),
            Env::get('DB_PASS'),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
}
