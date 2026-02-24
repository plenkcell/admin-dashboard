<?php

namespace App\Services;

use App\Config\Database;

class PermissionService
{
    public static function getMenuByRole($roleId)
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT p.*
            FROM permissions p
            JOIN role_permissions rp ON rp.permission_id = p.id
            WHERE rp.role_id = ?
            ORDER BY p.menu_group
        ");

        $stmt->execute([$roleId]);
        return $stmt->fetchAll();
    }

    public static function getPermissionsByRole($roleId)
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT p.*
            FROM permissions p
            JOIN role_permissions rp ON rp.permission_id = p.id
            WHERE rp.role_id = ?
        ");

        $stmt->execute([$roleId]);
        return $stmt->fetchAll();
    }
}
