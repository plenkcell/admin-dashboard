<?php
namespace App\Config;

use App\Core\Env;

class JWTConfig
{
    public static function secret()
    {
        return Env::get('JWT_SECRET');
    }

    public static function issuer()
    {
        return Env::get('JWT_ISSUER');
    }

    public static function expire()
    {
        return (int) Env::get('JWT_EXPIRE');
    }
}
