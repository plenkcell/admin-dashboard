function toast(msg, type = "success") {
    const el = document.createElement("div");
    el.className = "toast " + type;
    el.innerText = msg;

    document.body.appendChild(el);

    setTimeout(() => el.classList.add("show"), 50);
    setTimeout(() => {
        el.classList.remove("show");
        setTimeout(() => el.remove(), 300);
    }, 2500);
}
