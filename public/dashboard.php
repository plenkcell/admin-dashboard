<?php
require __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\ExpiredException;
use App\Core\Env;

Env::load();

/*
|--------------------------------------------------------------------------
| Auth Guard
|--------------------------------------------------------------------------
*/
if (!isset($_COOKIE['token'])) {
    header("Location: /003/login");
    exit;
}

$user = null;

try {
    $decoded = JWT::decode($_COOKIE['token'], $_ENV['JWT_SECRET'], ['HS256']);

    if (!isset($decoded->data)) {
        throw new Exception("Invalid token payload");
    }

    $user = $decoded->data;
} catch (ExpiredException $e) {
    setcookie("token", "", time() - 3600, "/");
    header("Location: /003/login");
    exit;
} catch (Exception $e) {
    header("Location: /003/login");
    exit;
}

/*
|--------------------------------------------------------------------------
| Load Layout (ABSOLUTE PATH)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/../app/Views/modal/modal_ganti_password.php';
require __DIR__ . '/../app/Views/layout/header.php';
require __DIR__ . '/../app/Views/layout/topbar.php';
require __DIR__ . '/../app/Views/layout/sidebar.php';
require __DIR__ . '/../app/Views/dashboard.php';
require __DIR__ . '/../app/Views/layout/footer.php';
