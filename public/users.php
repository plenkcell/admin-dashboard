<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Middleware\PermissionMiddleware;

PermissionMiddleware::allow($user, 'users.manage');
