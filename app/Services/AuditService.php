<?php
namespace App\Services;

use App\Config\Database;

class AuditService
{
    public static function log($userId,$module,$action,$recordId=null,$before=null,$after=null)
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            INSERT INTO audit_logs
            (user_id,module,action,record_id,before_data,after_data,ip_address,user_agent)
            VALUES (?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $userId,
            $module,
            $action,
            $recordId,
            json_encode($before),
            json_encode($after),
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    }
}
