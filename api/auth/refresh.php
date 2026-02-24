<?php
require '../../vendor/autoload.php';

use App\Core\Env;
use App\Services\RefreshTokenService;
use App\Services\AuthService;
use App\Config\Database;

Env::load();

if (!isset($_COOKIE['refresh_token'])) {
    http_response_code(401);
    exit;
}

$data = RefreshTokenService::validate($_COOKIE['refresh_token']);

if (!$data) {
    http_response_code(401);
    exit;
}

// ambil user
$db = Database::connect();
$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$data['user_id']]);
$user = $stmt->fetch();

$token = AuthService::generateToken($user);

setcookie("token", $token, time() + $_ENV['JWT_EXPIRE'], "/");

echo json_encode(["status" => "refreshed"]);
