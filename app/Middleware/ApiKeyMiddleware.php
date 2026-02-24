<?php

namespace App\Middleware;

use App\Config\Database;

class ApiKeyMiddleware
{
    public static function handle()
    {
        $headers = getallheaders();

        $apiKey = null;

        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'x-api-key') {
                $apiKey = $value;
            }
        }

        if (!$apiKey) {
            http_response_code(401);
            echo json_encode(["message" => "API key required"]);
            exit;
        }

        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT id 
            FROM api_keys 
            WHERE api_key = ? AND is_active = 1
        ");

        $stmt->execute([$apiKey]);

        if (!$stmt->fetch()) {
            http_response_code(403);
            echo json_encode(["message" => "Invalid API key"]);
            exit;
        }
    }
}
