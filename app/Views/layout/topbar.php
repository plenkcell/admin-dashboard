<?php

use App\Helpers\DateHelper;
?>

<div class="topbar">

    <button id="toggleSidebar" class="hamburger-btn">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <div class="topbar-title">
        Dashboard
    </div>

    <div class="user-menu">

        <div class="topbar-datetime">
            <div id="greetingText"></div>
            <div id="clockText"></div>
        </div>

        <div id="avatarBtn" class="avatar">
            <?= strtoupper(substr($user->username, 0, 1)) ?>
        </div>

        <div id="dropdownMenu" class="dropdown hidden">
            <div class="dropdown-user">
                <?= htmlspecialchars($user->username) ?>
            </div>

            <div class="dropdown-item" onclick="openPasswordModal()">
                Ganti Password
            </div>

            <div class="dropdown-item danger" onclick="logout()">
                Logout
            </div>
        </div>

    </div>

</div>