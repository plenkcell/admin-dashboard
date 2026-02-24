<?php

namespace App\Core;

use Dotenv\Dotenv;

class Env
{
    public static function load()
    {
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
        $dotenv->load();
    }

    public static function get($key)
    {
        return $_ENV[$key] ?? null;
    }
}
date_default_timezone_set('Asia/Jakarta');