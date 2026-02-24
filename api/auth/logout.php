<?php
require '../../vendor/autoload.php';

header('Content-Type: application/json');

use App\Core\Env;
use App\Services\RefreshTokenService;
use App\Services\AuditService;
use Firebase\JWT\JWT;

Env::load();

/*
|--------------------------------------------------------------------------
| Get user from token (optional audit)
|--------------------------------------------------------------------------
*/
$userId = null;

if (isset($_COOKIE['token'])) {
    try {
        $decoded = JWT::decode($_COOKIE['token'], $_ENV['JWT_SECRET'], ['HS256']);
        $userId = $decoded->data->id ?? null;
    } catch (Exception $e) {
        // ignore
    }
}

/*
|--------------------------------------------------------------------------
| Revoke refresh token
|--------------------------------------------------------------------------
*/
if ($userId) {
    RefreshTokenService::deleteByUser($userId);
}

/*
|--------------------------------------------------------------------------
| Clear cookies
|--------------------------------------------------------------------------
*/
setcookie("token", "", time() - 3600, "/");
setcookie("refresh_token", "", time() - 3600, "/");

/*
|--------------------------------------------------------------------------
| Audit Log
|--------------------------------------------------------------------------
*/
AuditService::log(
    $userId,
    "AUTH",
    "LOGOUT",
    $userId,
    null,
    null
);

/*
|--------------------------------------------------------------------------
| Response
|--------------------------------------------------------------------------
*/
echo json_encode([
    "status" => "logout"
]);
