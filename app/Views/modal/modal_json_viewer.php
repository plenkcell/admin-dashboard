<div id="jsonModal" class="json-modal hidden">

    <div class="json-container">

        <div class="json-header">
            JSON Viewer
            <button onclick="closeJsonViewer()">✕</button>
        </div>

        <pre id="jsonContent"></pre>

    </div>
</div>

<style>
    .json-modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 999;
    }

    .json-modal.hidden {
        display: none;
    }

    .json-container {
        width: 700px;
        max-height: 80vh;
        background: #0f172a;
        color: #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
    }

    .json-header {
        background: #020617;
        padding: 12px;
        display: flex;
        justify-content: space-between;
    }

    #jsonContent {
        padding: 20px;
        overflow: auto;
    }
</style>

<script>
    function openJsonViewer(data) {
        const modal = document.getElementById("jsonModal");
        const content = document.getElementById("jsonContent");

        try {
            const parsed = JSON.parse(data);
            content.textContent = JSON.stringify(parsed, null, 2);
        } catch {
            content.textContent = data;
        }

        modal.classList.remove("hidden");
    }

    function closeJsonViewer() {
        document.getElementById("jsonModal").classList.add("hidden");
    }
</script>