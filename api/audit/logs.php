<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../app/Core/Env.php';
require_once __DIR__ . '/../../app/Config/Database.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Core\Env;
use App\Config\Database;

/*
|--------------------------------------------------------------------------
| Load ENV
|--------------------------------------------------------------------------
*/

Env::load(__DIR__ . '/../../.env');

$secret = Env::get('JWT_SECRET');

if (!$secret) {
    http_response_code(500);
    echo json_encode(["message" => "JWT secret not configured"]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Validate JWT from Cookie
|--------------------------------------------------------------------------
*/
if (!isset($_COOKIE['token'])) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized"]);
    exit;
}

try {

    $decoded = JWT::decode(
        $_COOKIE['token'],
        new Key($secret, 'HS256')
    );

    $userId = $decoded->data->id ?? null;
    $roleId = $decoded->data->role_id ?? null;

    // Admin only (role_id = 1 sesuai sistem Anda)
    if ($roleId != 1) {
        http_response_code(403);
        echo json_encode(["message" => "Forbidden"]);
        exit;
    }
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode(["message" => "Invalid token"]);
    exit;
}

/*
|--------------------------------------------------------------------------
| Database Connection
|--------------------------------------------------------------------------
*/
$db = Database::connect();

/*
|--------------------------------------------------------------------------
| Filters
|--------------------------------------------------------------------------
*/
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit  = isset($_GET['limit']) ? $_GET['limit'] : 20;
$from   = $_GET['from'] ?? null;
$to     = $_GET['to'] ?? null;
$module = $_GET['module'] ?? null;

$where = [];
$params = [];

/* Date filter */
if ($from && $to) {
    $where[] = "DATE(created_at) BETWEEN ? AND ?";
    $params[] = $from;
    $params[] = $to;
}

/* Module filter */
if ($module) {
    $where[] = "module = ?";
    $params[] = $module;
}

$whereSQL = "";
if (!empty($where)) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}

/*
|--------------------------------------------------------------------------
| Total Count
|--------------------------------------------------------------------------
*/
$countStmt = $db->prepare("SELECT COUNT(*) as total FROM audit_logs $whereSQL");
$countStmt->execute($params);
$total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

/*
|--------------------------------------------------------------------------
| Pagination Logic
|--------------------------------------------------------------------------
*/
if ($limit === "all") {
    $sql = "SELECT * FROM audit_logs $whereSQL ORDER BY created_at DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
} else {

    $limit  = (int)$limit;
    $offset = ($page - 1) * $limit;

    $sql = "SELECT * FROM audit_logs 
            $whereSQL 
            ORDER BY created_at DESC 
            LIMIT $limit OFFSET $offset";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
}

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Response
|--------------------------------------------------------------------------
*/
header('Content-Type: application/json');

echo json_encode([
    "status" => "success",
    "meta" => [
        "page"  => $limit === "all" ? 1 : $page,
        "limit" => $limit,
        "total" => (int)$total,
        "pages" => $limit === "all" ? 1 : ceil($total / $limit)
    ],
    "data" => $data
]);
