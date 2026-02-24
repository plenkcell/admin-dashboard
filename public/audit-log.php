<?php
require __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use App\Core\Env;
use App\Services\AuditLogService;

Env::load();

/* Auth check */
if (!isset($_COOKIE['token'])) {
    header("Location: login");
    exit;
}

$decoded = JWT::decode($_COOKIE['token'], $_ENV['JWT_SECRET'], ['HS256']);
$user = $decoded->data;

/* Load logs */
$logs = AuditLogService::all();

/* Layout */
require __DIR__ . '/../app/Views/layout/header.php';
require __DIR__ . '/../app/Views/layout/topbar.php';
require __DIR__ . '/../app/Views/layout/sidebar.php';
require __DIR__ . '/../app/Views/audit-log.php';
require __DIR__ . '/../app/Views/modal/modal_json_viewer.php';
require __DIR__ . '/../app/Views/layout/footer.php';
