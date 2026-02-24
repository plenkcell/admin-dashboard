<?php

use App\Security\Csrf;
?>

<div id="passwordModal" class="modal-overlay hidden">

    <div class="modal-dialog">

        <div class="modal-header">
            <div class="modal-title">Ganti Password</div>

            <button class="modal-close" onclick="closePasswordModal()">
                <span></span>
                <span></span>
            </button>
        </div>

        <form id="passwordForm" class="modal-body">

            <input type="hidden" name="csrf" value="<?= Csrf::token() ?>">

            <label>Password Lama</label>
            <input type="password" name="old_password" required>

            <label>Password Baru</label>
            <input type="password" name="new_password" required>

            <div class="strength">
                <div id="strengthBar"></div>
            </div>

            <label>Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" required>

            <button class="btn-primary">Simpan Password</button>

        </form>

    </div>
</div>

<style>
    /* Overlay glass blur */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.25);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 999;
    }

    .modal-overlay.hidden {
        display: none;
    }

    /* Floating dialog */
    .modal-dialog {
        animation: springModal .35s cubic-bezier(.18, 1.25, .4, 1);
    }

    @keyframes springModal {
        0% {
            transform: scale(.9);
            opacity: 0;
        }

        70% {
            transform: scale(1.03);
        }

        100% {
            transform: scale(1);
        }
    }

    /* Header */
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    .modal-title {
        font-weight: 600;
        font-size: 18px;
    }

    /* Modern close button */
    .modal-close {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 10px;
        background: #f1f5f9;
        cursor: pointer;
        position: relative;
    }

    .modal-close span {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 14px;
        height: 2px;
        background: #333;
    }

    .modal-close span:first-child {
        transform: translate(-50%, -50%) rotate(45deg);
    }

    .modal-close span:last-child {
        transform: translate(-50%, -50%) rotate(-45deg);
    }

    .modal-close:hover {
        background: #e2e8f0;
    }

    /* Body */
    .modal-body {
        display: flex;
        flex-direction: column;
    }

    label {
        font-size: 13px;
        margin-top: 10px;
        margin-bottom: 4px;
    }

    input {
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        transition: .2s;
    }

    input:focus {
        outline: none;
        border-color: #1abc9c;
        box-shadow: 0 0 0 3px rgba(26, 188, 156, 0.2);
    }

    /* Button */
    .btn-primary {
        margin-top: 18px;
        padding: 13px;
        background: #1abc9c;
        border: none;
        color: white;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        transition: .2s;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
    }

    /* Animation */
    @keyframes modalEnter {
        from {
            transform: translateY(12px) scale(.96);
            opacity: 0;
        }

        to {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    }

    .strength {
        height: 6px;
        background: #e2e8f0;
        border-radius: 6px;
        margin-top: 6px;
    }

    #strengthBar {
        height: 100%;
        width: 0%;
        border-radius: 6px;
        transition: .3s;
    }
</style>

<script>
    const modal = document.getElementById("passwordModal");

    function openPasswordModal() {
        modal.classList.remove("hidden");
    }

    function closePasswordModal() {
        modal.classList.add("hidden");
    }

    /* click outside */
    modal.addEventListener("click", e => {
        if (e.target === modal) {
            closePasswordModal();
        }
    });

    /* ESC key */
    document.addEventListener("keydown", e => {
        if (e.key === "Escape") {
            closePasswordModal();
        }
    });

    /* submit */
    document.getElementById("passwordForm").addEventListener("submit", async function(e) {
        e.preventDefault();

        const payload = {
            old_password: this.old_password.value,
            new_password: this.new_password.value,
            confirm_password: this.confirm_password.value,
            csrf: this.csrf.value
        };

        const res = await fetch('api/auth/change_password.php', {
            method: 'POST',
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        });

        const data = await res.json();

        if (data.force_logout) {
            window.location = "login";
            return;
        }

        if (data.status === "success") {
            toast(data.message, "error");
            closePasswordModal();
        } else {
            alert(data.message);
        }
    });

    const strengthBar = document.getElementById("strengthBar");

    document.querySelector('input[name="new_password"]')
        .addEventListener("input", function() {

            let score = 0;
            const val = this.value;

            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const percent = score * 25;
            strengthBar.style.width = percent + "%";

            if (score <= 1) strengthBar.style.background = "#e74c3c";
            else if (score == 2) strengthBar.style.background = "#f39c12";
            else if (score == 3) strengthBar.style.background = "#3498db";
            else strengthBar.style.background = "#2ecc71";
        });
</script>