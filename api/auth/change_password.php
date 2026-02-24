<?php
require __DIR__ . '/../../vendor/autoload.php';

header('Content-Type: application/json');

use Firebase\JWT\JWT;
use App\Core\Env;
use App\Config\Database;
use App\Services\AuditService;
use App\Services\RefreshTokenService;
use App\Security\Csrf;

Env::load();

/*
|--------------------------------------------------------------------------
| JWT Auth
|--------------------------------------------------------------------------
*/
if (!isset($_COOKIE['token'])) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized"]);
    exit;
}

try {
    $decoded = JWT::decode($_COOKIE['token'], $_ENV['JWT_SECRET'], ['HS256']);
    $userId = $decoded->data->id;
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode(["message" => "Invalid token"]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Input JSON
|--------------------------------------------------------------------------
*/
$data = json_decode(file_get_contents("php://input"), true);

/*
|--------------------------------------------------------------------------
| CSRF Validate
|--------------------------------------------------------------------------
*/
Csrf::validate($data['csrf'] ?? '');

/*
|--------------------------------------------------------------------------
| Validate input
|--------------------------------------------------------------------------
*/
$old = $data['old_password'] ?? '';
$new = $data['new_password'] ?? '';
$confirm = $data['confirm_password'] ?? '';

if (!$old || !$new || !$confirm) {
    http_response_code(400);
    echo json_encode(["message" => "Form tidak lengkap"]);
    exit;
}

if ($new !== $confirm) {
    http_response_code(400);
    echo json_encode(["message" => "Password tidak sama"]);
    exit;
}

/*
|--------------------------------------------------------------------------
| DB check
|--------------------------------------------------------------------------
*/
$db = Database::connect();

$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user || !password_verify($old, $user['password'])) {
    http_response_code(401);
    echo json_encode(["message" => "Password lama salah"]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Update password
|--------------------------------------------------------------------------
*/
$newHash = password_hash($new, PASSWORD_BCRYPT);

$stmt = $db->prepare("UPDATE users SET password=? WHERE id=?");
$stmt->execute([$newHash, $userId]);

/*
|--------------------------------------------------------------------------
| Audit
|--------------------------------------------------------------------------
*/
AuditService::log(
    $userId,
    "AUTH",
    "CHANGE_PASSWORD",
    $userId,
    null,
    ["username" => $user['username']]
);

/*
|--------------------------------------------------------------------------
| Revoke session
|--------------------------------------------------------------------------
*/
RefreshTokenService::deleteByUser($userId);

setcookie("token", "", time() - 3600, "/");
setcookie("refresh_token", "", time() - 3600, "/");

echo json_encode([
    "status" => "success",
    "force_logout" => true
]);
