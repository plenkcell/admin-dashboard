<?php

namespace App\Security;

class RateLimiter
{
    public static function check($key, $limit = 5)
    {
        session_start();

        if (!isset($_SESSION['rate'][$key])) {
            $_SESSION['rate'][$key] = 0;
        }

        $_SESSION['rate'][$key]++;

        if ($_SESSION['rate'][$key] > $limit) {
            http_response_code(429);
            exit(json_encode(["message" => "Terlalu banyak percobaan"]));
        }
    }
}
