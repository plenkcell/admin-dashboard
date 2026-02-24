<?php

namespace App\Services;

use App\Config\Database;

class AuditLogService
{
    public static function all()
    {
        $db = Database::connect();

        $stmt = $db->query("
            SELECT *
            FROM audit_logs
            ORDER BY created_at DESC
            LIMIT 200
        ");

        return $stmt->fetchAll();
    }
}
