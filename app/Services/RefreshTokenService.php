<?php

namespace App\Services;

use App\Config\Database;

class RefreshTokenService
{
    public static function generate($userId)
    {
        $db = Database::connect();

        $token = bin2hex(random_bytes(32));
        $expire = date("Y-m-d H:i:s", time() + $_ENV['REFRESH_EXPIRE']);

        // single-session → hapus token lama
        $stmt = $db->prepare("DELETE FROM refresh_tokens WHERE user_id=?");
        $stmt->execute([$userId]);

        $stmt = $db->prepare("
            INSERT INTO refresh_tokens (user_id,token,expires_at)
            VALUES (?,?,?)
        ");

        $stmt->execute([$userId, $token, $expire]);

        return $token;
    }

    public static function validate($token)
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT * FROM refresh_tokens
            WHERE token=? AND expires_at > NOW()
        ");

        $stmt->execute([$token]);
        return $stmt->fetch();
    }

    public static function deleteByUser($userId)
    {
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM refresh_tokens WHERE user_id=?");
        $stmt->execute([$userId]);
    }
}
