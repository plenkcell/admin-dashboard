<?php

namespace App\Middleware;

use App\Services\PermissionService;

class PermissionMiddleware
{
    public static function allow($user, $permissionName)
    {
        $permissions = PermissionService::getPermissionsByRole($user->role_id);

        foreach ($permissions as $p) {
            if ($p['name'] === $permissionName) {
                return;
            }
        }

        http_response_code(403);
        exit("403 Forbidden");
    }
}
