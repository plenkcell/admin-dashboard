<?php
require '../../vendor/autoload.php';

header('Content-Type: application/json');

use App\Core\Env;
use App\Config\Database;
use App\Services\AuthService;
use App\Services\AuditService;
use App\Services\RefreshTokenService;

Env::load();

/*
|--------------------------------------------------------------------------
| Validate Input
|--------------------------------------------------------------------------
*/
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['username']) || !isset($data['password'])) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid request"]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Check User
|--------------------------------------------------------------------------
*/
$db = Database::connect();

$stmt = $db->prepare("SELECT * FROM users WHERE username=?");
$stmt->execute([$data['username']]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(401);
    echo json_encode(["message" => "User tidak ditemukan"]);
    exit;
}

if (!password_verify($data['password'], $user['password'])) {
    http_response_code(401);
    echo json_encode(["message" => "Password salah"]);
    exit;
}


/*
|--------------------------------------------------------------------------
| Generate Access Token
|--------------------------------------------------------------------------
*/
$accessToken = AuthService::generateToken($user);

/*
|--------------------------------------------------------------------------
| Generate Refresh Token (single-session)
|--------------------------------------------------------------------------
*/
$refreshToken = RefreshTokenService::generate($user['id']);

/*
|--------------------------------------------------------------------------
| Set Cookies
|--------------------------------------------------------------------------
*/
setcookie("token", $accessToken, time() + $_ENV['JWT_EXPIRE'], "/", "", false, true);
setcookie("refresh_token", $refreshToken, time() + $_ENV['REFRESH_EXPIRE'], "/", "", false, true);

/*
|--------------------------------------------------------------------------
| Audit Log
|--------------------------------------------------------------------------
*/
AuditService::log(
    $user['id'],
    "AUTH",
    "LOGIN",
    $user['id'],
    null,
    ["username" => $user['username']]
);

/*
|--------------------------------------------------------------------------
| Response
|--------------------------------------------------------------------------
*/
echo json_encode([
    "status" => "success",
    "user" => [
        "id" => $user['id'],
        "username" => $user['username'],
        "role_id" => $user['role_id']
    ]
]);
