<div id="sidebar" class="sidebar">
    <div class="sidebar-title">ADMIN PANEL</div>

    <?php

    use App\Services\PermissionService;

    $menus = PermissionService::getMenuByRole($user->role_id);
    foreach ($menus as $menu):
    ?>
        <a class="menu-item" href="/003/<?= $menu['route'] ?>">
            <?= $menu['label'] ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="content">