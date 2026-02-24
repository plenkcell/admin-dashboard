<?php

namespace App\Security;

class Csrf
{
    private static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function token()
    {
        self::start();

        if (!isset($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    public static function validate($token)
    {
        self::start();

        if (!isset($_SESSION['csrf']) || $_SESSION['csrf'] !== $token) {
            http_response_code(403);
            echo json_encode(["message" => "CSRF invalid"]);
            exit;
        }
    }
}
