<div id="errorModal" class="modal hidden">
    <div class="modal-box">
        <h3>Login Error</h3>
        <p id="loginErrorText"></p>
        <button onclick="closeErrorModal()">OK</button>
    </div>
</div>

<style>
    .modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hidden {
        display: none;
    }

    .modal-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        text-align: center;
        width: 300px;
    }
</style>