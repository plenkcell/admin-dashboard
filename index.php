<?php
require 'vendor/autoload.php';

use Firebase\JWT\JWT;
use App\Core\Env;

Env::load();

$path = trim($_SERVER['REQUEST_URI'], '/');
$path = str_replace("003/", "", $path);

if ($path === "" || $path === "login") {
    require 'public/login.php';
    exit;
}

if (!isset($_COOKIE['token'])) {
    header("Location: /003/login");
    exit;
}

try {
    $decoded = JWT::decode($_COOKIE['token'], $_ENV['JWT_SECRET'], ['HS256']);
    $user = $decoded->data;
} catch (Exception $e) {
    header("Location: /003/login");
    exit;
}

$route = $_GET['url'] ?? 'login';

switch ($route) {

    case '':
    case 'login':
        require __DIR__ . '/public/login.php';
        break;

    case 'dashboard':
        require __DIR__ . '/public/dashboard.php';
        break;

    case 'audit-log':
        require __DIR__ . '/public/audit-log.php';
        break;

    default:
        http_response_code(404);
        echo "404 Page Not Found";
}
