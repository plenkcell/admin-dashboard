<?php

namespace App\Services;

use Firebase\JWT\JWT;
use App\Config\JWTConfig;

class AuthService
{
    public static function generateToken($user)
    {
        $payload = [
            "iss" => JWTConfig::issuer(),
            "iat" => time(),
            "exp" => time() + JWTConfig::expire(),
            "data" => [
                "id" => $user['id'],
                "username" => $user['username'],
                "role_id" => $user['role_id']
            ]
        ];

        return JWT::encode($payload, JWTConfig::secret());
    }
}
