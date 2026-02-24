<?php

use App\Helpers\DateHelper;
?>

<div class="audit-card">

    <div class="audit-header">
        <h2>Audit Log</h2>
        <div class="audit-summary">
            <div>Total Rows: <span id="totalCount">0</span></div>
        </div>

        <div class="audit-toolbar">
            <div class="date-group">
                <input type="date" id="fromDate">
                <input type="date" id="toDate">
            </div>

            <select id="moduleFilter" class="modern-select">
                <option value="">Semua Modul</option>
                <option value="AUTH">AUTH</option>
                <option value="USER">USER</option>
            </select>

            <button id="exportBtn" class="primary-btn">
                Export
            </button>
        </div>
    </div>

    <div class="table-modern-wrapper">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Time</th>
                    <th>User</th>
                    <th>Module</th>
                    <th>Action</th>
                    <th>Record</th>
                    <th>IP</th>
                    <th>Agent</th>
                    <th>Before</th>
                    <th>After</th>
                </tr>
            </thead>
            <tbody id="auditBody"></tbody>
        </table>
    </div>

    <div class="pagination-modern">

        <div class="page-size">
            <select id="limitSelect">
                <option value="10">10</option>
                <option value="20" selected>20</option>
                <option value="30">30</option>
                <option value="50">50</option>
                <option value="100">100</option>
                <option value="200">200</option>
            </select>
            <span>Rows</span>
        </div>

        <button id="prevBtn">←</button>
        <span id="pageInfo"></span>
        <button id="nextBtn">→</button>

    </div>

    <!-- JSON MODAL -->
    <div id="jsonModal" class="modal hidden">
        <div class="json-content">
            <div class="json-header">
                <h3>Audit JSON Viewer</h3>
                <button onclick="closeJSON()">✕</button>
            </div>
            <pre id="jsonOutput"></pre>
        </div>
    </div>

</div>

<link rel="stylesheet" href="./assets/css/audit.css">
<script src="./assets/js/audit.js"></script>