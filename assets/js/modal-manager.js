const ModalManager = {

    open(id) {
        const el = document.getElementById(id);
        if (el) el.classList.remove("hidden");
    },

    close(id) {
        const el = document.getElementById(id);
        if (el) el.classList.add("hidden");
    },

    closeAll() {
        document.querySelectorAll(".modal")
            .forEach(m => m.classList.add("hidden"));
    }
};

/* Helper global */
function openPasswordModal() {
    ModalManager.open("passwordModal");
}

function closePasswordModal() {
    ModalManager.close("passwordModal");
}

function openJsonViewer(data) {
    const modal = document.getElementById("jsonModal");
    const content = document.getElementById("jsonContent");

    try {
        const parsed = JSON.parse(data);
        content.textContent = JSON.stringify(parsed, null, 2);
    } catch {
        content.textContent = data;
    }

    ModalManager.open("jsonModal");
}

function closeJsonViewer() {
    ModalManager.close("jsonModal");
}
