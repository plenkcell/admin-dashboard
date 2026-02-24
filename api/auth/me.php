<?php
require '../../vendor/autoload.php';

use Firebase\JWT\JWT;
use App\Core\Env;

Env::load();

if (!isset($_COOKIE['token'])) {
    http_response_code(401);
    exit;
}

try {
    JWT::decode($_COOKIE['token'], $_ENV['JWT_SECRET'], ['HS256']);
    echo json_encode(["status" => "ok"]);
} catch (Exception $e) {
    http_response_code(401);
}
