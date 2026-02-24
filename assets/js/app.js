const sidebar = document.getElementById("sidebar");
const content = document.querySelector(".content");
const toggleBtn = document.getElementById("toggleSidebar");

toggleBtn.onclick = () => {

    toggleBtn.classList.toggle("active");

    if (window.innerWidth < 768) {
        sidebar.classList.toggle("show");
    } else {
        sidebar.classList.toggle("hidden");
        content.classList.toggle("full");
    }
};

const avatarBtn = document.getElementById("avatarBtn");
const dropdown = document.getElementById("dropdownMenu");

avatarBtn.onclick = () => {
    dropdown.classList.toggle("hidden");
};

window.onclick = function (e) {
    if (!e.target.closest(".user-menu")) {
        dropdown.classList.add("hidden");
    }
};

function changePassword() {
    alert("Halaman ganti password");
}

async function logout() {
    await fetch('api/auth/logout.php');
    window.location = "login";
}

function updateClock() {
    const now = new Date();

    const hari = [
        "Minggu", "Senin", "Selasa", "Rabu",
        "Kamis", "Jumat", "Sabtu"
    ];

    const bulan = [
        "Januari", "Februari", "Maret", "April",
        "Mei", "Juni", "Juli", "Agustus",
        "September", "Oktober", "November", "Desember"
    ];

    const h = now.getHours().toString().padStart(2, '0');
    const m = now.getMinutes().toString().padStart(2, '0');

    const tanggal =
        hari[now.getDay()] + ", " +
        now.getDate() + " " +
        bulan[now.getMonth()] + " " +
        now.getFullYear();

    const jam = `${h}:${m} WIB`;

    document.getElementById("clockText").innerText =
        tanggal + " • " + jam;

    /* GREETING */
    let greeting = "Selamat Malam";

    if (h >= 5 && h < 11) greeting = "Selamat Pagi";
    else if (h < 15) greeting = "Selamat Siang";
    else if (h < 18) greeting = "Selamat Sore";

    document.getElementById("greetingText").innerText = greeting;
}

setInterval(updateClock, 1000);
updateClock();
