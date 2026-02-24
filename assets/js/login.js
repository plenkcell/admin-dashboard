function togglePassword() {
    const input = document.getElementById("password");
    const btn = document.querySelector(".toggle-pass");

    if (input.type === "password") {
        input.type = "text";
        btn.innerText = "HIDE";
    } else {
        input.type = "password";
        btn.innerText = "SHOW";
    }
}

function showErrorModal(msg) {
    document.getElementById("loginErrorText").innerText = msg;
    document.getElementById("errorModal").classList.remove("hidden");
}

function closeErrorModal() {
    document.getElementById("errorModal").classList.add("hidden");
}

document.getElementById('loginForm').onsubmit = async e => {
    e.preventDefault();

    const btn = document.getElementById("loginBtn");
    btn.innerText = "Loading...";

    const res = await fetch('api/auth/login.php', {
        method: 'POST',
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            username: e.target.username.value,
            password: e.target.password.value,
            remember: e.target.remember.checked
        })
    });

    const data = await res.json();

    if (data.status === "success") {

        const role = data.role || "admin";

        switch (role) {
            case "admin":
                window.location = "dashboard";
                break;

            case "driver":
                window.location = "driver";
                break;

            case "farmasi":
                window.location = "farmasi";
                break;

            case "pasien":
                window.location = "pasien";
                break;

            case "manajemen":
                window.location = "manajemen";
                break;

            default:
                window.location = "dashboard";
        }

    } else {
        showErrorModal(data.message || "Login gagal");
        document.getElementById("loginBtn").innerText = "Login";
    }

};