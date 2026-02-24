let page = 1;
let limit = 20;
let totalRows = 0;

/* =========================
   INIT
========================= */

document.addEventListener("DOMContentLoaded", () => {

    const today = new Date().toISOString().split('T')[0];

    const fromInput = document.getElementById("fromDate");
    const toInput = document.getElementById("toDate");

    if (fromInput && toInput) {
        fromInput.value = today;
        toInput.value = today;
    }

    bindEvents();
    loadAudit();
});

/* =========================
   LOAD DATA
========================= */

async function loadAudit() {

    try {

        const from = document.getElementById("fromDate")?.value || "";
        const to = document.getElementById("toDate")?.value || "";
        const module = document.getElementById("moduleFilter")?.value || "";

        let url = `./api/audit/logs.php?`;

        if (limit !== "all") {
            url += `page=${page}&limit=${limit}`;
        }

        if (from) url += `&from=${from}`;
        if (to) url += `&to=${to}`;
        if (module) url += `&module=${module}`;

        const res = await fetch(url, {
            method: "GET",
            credentials: "same-origin"
        });

        const json = await res.json();

        if (!json.data) return;

        totalRows = json.total ?? json.data.length;

        renderTable(json.data);
        updatePagination();

        const totalEl = document.getElementById("totalCount");
        if (totalEl) totalEl.innerText = totalRows;

    } catch (err) {
        console.error("Load Audit Error:", err);
    }
}

/* =========================
   TABLE RENDER
========================= */

function renderTable(rows) {

    const body = document.getElementById("auditBody");
    if (!body) return;

    body.innerHTML = "";

    rows.forEach(r => {

        const beforeBtn = r.before_data
            ? `<button class="json-btn" onclick='event.stopPropagation(); openJSON(${JSON.stringify(JSON.stringify(r.before_data))})'>View</button>`
            : "-";

        const afterBtn = r.after_data
            ? `<button class="json-btn" onclick='event.stopPropagation(); openJSON(${JSON.stringify(JSON.stringify(r.after_data))})'>View</button>`
            : "-";

        body.innerHTML += `
        <tr onclick="toggleDetail(${r.id})">
            <td>${r.id}</td>
            <td>
                ${indoDate(r.created_at)}<br>
                <small>${indoTime(r.created_at)}</small>
            </td>
            <td>${r.user_id ?? '-'}</td>
            <td>${r.module ?? '-'}</td>
            <td>${r.action ?? '-'}</td>
            <td>${r.record_id ?? '-'}</td>
            <td>${r.ip_address ?? '-'}</td>
            <td>${r.user_agent ?? '-'}</td>
            <td>${beforeBtn}</td>
            <td>${afterBtn}</td>
        </tr>

        <tr id="detail-${r.id}" style="display:none;">
            <td colspan="10" style="background:#f8fafc;">
                <strong>User Agent:</strong> ${r.user_agent ?? '-'}
            </td>
        </tr>
        `;
    });
}

/* =========================
   DATE FORMAT
========================= */

function indoDate(datetime) {
    const d = new Date(datetime);
    return d.toLocaleDateString("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric"
    });
}

function indoTime(datetime) {
    const d = new Date(datetime);
    return d.toLocaleTimeString("id-ID", {
        hour: "2-digit",
        minute: "2-digit"
    });
}

/* =========================
   PAGINATION
========================= */

function updatePagination() {

    const pageInfo = document.getElementById("pageInfo");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    if (!pageInfo || !prevBtn || !nextBtn) return;

    if (limit === "all") {
        pageInfo.innerText = `All (${totalRows})`;
        prevBtn.disabled = true;
        nextBtn.disabled = true;
        return;
    }

    const totalPages = Math.ceil(totalRows / limit);

    pageInfo.innerText = `Page ${page} of ${totalPages}`;
    prevBtn.disabled = page <= 1;
    nextBtn.disabled = page >= totalPages;
}

/* =========================
   EVENTS
========================= */

function bindEvents() {

    const limitSelect = document.getElementById("limitSelect");
    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");
    const moduleFilter = document.getElementById("moduleFilter");
    const fromDate = document.getElementById("fromDate");
    const toDate = document.getElementById("toDate");
    const exportBtn = document.getElementById("exportBtn");

    if (limitSelect)
        limitSelect.onchange = (e) => {
            limit = e.target.value === "all" ? "all" : parseInt(e.target.value);
            page = 1;
            loadAudit();
        };

    if (nextBtn)
        nextBtn.onclick = () => {
            page++;
            loadAudit();
        };

    if (prevBtn)
        prevBtn.onclick = () => {
            if (page > 1) {
                page--;
                loadAudit();
            }
        };

    if (moduleFilter) moduleFilter.onchange = loadAudit;
    if (fromDate) fromDate.onchange = loadAudit;
    if (toDate) toDate.onchange = loadAudit;

    if (exportBtn)
        exportBtn.onclick = () => {
            window.location = "./api/audit/export.php";
        };
}

/* =========================
   DETAIL TOGGLE
========================= */

function toggleDetail(id) {
    const row = document.getElementById(`detail-${id}`);
    if (!row) return;
    row.style.display = row.style.display === "none" ? "table-row" : "none";
}

document.addEventListener("click", function (e) {
    const btn = e.target.closest(".btn-view-json");
    if (!btn) return;

    const jsonData = btn.dataset.json;
    if (!jsonData) return;

    try {
        const parsed = JSON.parse(jsonData);
        openJsonModal(parsed);
    } catch {
        openJsonModal({ error: "Invalid JSON" });
    }
});
/* ===============================
   JSON MODAL SAFE VERSION
================================ */

const jsonModal = document.getElementById("jsonModal");
const jsonContent = document.getElementById("jsonContent");
const jsonCloseBtn = document.getElementById("jsonCloseBtn");

/* OPEN MODAL */
function openJsonModal(data) {
    if (!jsonModal) return;

    jsonContent.textContent = JSON.stringify(data, null, 2);
    jsonModal.classList.remove("hidden");
}

/* CLOSE MODAL */
function closeJsonModal() {
    if (!jsonModal) return;

    jsonModal.classList.add("hidden");
    jsonContent.textContent = "";
}

/* CLOSE BUTTON */
if (jsonCloseBtn) {
    jsonCloseBtn.addEventListener("click", closeJsonModal);
}

/* CLICK OUTSIDE TO CLOSE */
if (jsonModal) {
    jsonModal.addEventListener("click", function (e) {
        if (e.target === jsonModal) {
            closeJsonModal();
        }
    });
}