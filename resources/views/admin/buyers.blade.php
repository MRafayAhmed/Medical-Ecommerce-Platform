@extends('layouts.admin')

@section('title', 'Manage Buyers')

@section('content')
@include('admin._navbar', ['hideAuth' => true])
<style>
    /* Page-specific styles only (navbar/sidebar styles in _navbar.blade.php) */

    /* Buyers page specific theming to match dashboard cards */
    .buyers-container {
        background: var(--card-bg);
        border-radius: 14px;
        box-shadow: 0 8px 22px rgba(2,6,23,0.06);
        padding: 20px;
        margin: 6px 0 24px 0;
        transition: box-shadow 180ms ease, transform 180ms ease;
    }

    .buyers-container:hover { box-shadow: 0 12px 36px rgba(2,6,23,0.08); }

    /* Controls above the card */
    .page-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 6px 0 12px 0;
        flex-wrap: wrap;
    }
    .page-controls h2 { margin: 0; font-size: 20px; font-weight: 700; color: var(--text-color); }
    .page-controls .page-sub { margin: 4px 0 0 0; color: rgba(44,62,80,0.65); font-size: 13.5px; font-weight: 600; }
    .buyers-container .page-header { margin-bottom: 18px; }

    /* Unified control styles (select + buttons) */
    .filters { display: flex; gap: 10px; align-items: center; }
    .control-select {
        padding: 9px 12px;
        border-radius: 10px;
        border: 1px solid var(--primary); /* theme-blue border */
        background: var(--card-bg);
        color: var(--text-color);
        font-weight: 600;
        min-width: 160px;
        transition: box-shadow 140ms ease, border-color 120ms ease;
    }
    .control-select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 6px 18px rgba(0,86,179,0.10);
    }

    .control-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(180deg, var(--primary), color-mix(in srgb, var(--primary) 85%, black 15%));
        box-shadow: 0 6px 12px rgba(0,86,179,0.08);
    }
    .control-btn i { font-size: 16px; }
    .control-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,86,179,0.1); }

    /* make export button visually identical to add button */
    .primary-btn { /* kept for semantic clarity */ }

    @media (max-width: 720px) {
        .filters { flex-direction: column; align-items: stretch; }
        .control-select { width: 100%; }
        .control-btn { width: 100%; justify-content: center; }
    }

    /* Page container & table styling that fits the dashboard theme */
    .page-inner { width:100%; max-width:var(--page-max-width); margin:0 auto; padding:0 var(--main-gutter-right) 0 var(--main-gutter-left); box-sizing:border-box }

    /* Table styling that fits the dashboard theme */
    .buyers-table { overflow-x: auto; border-radius: 10px; background: transparent; }
    .buyers-table table { width: 100%; border-collapse: separate; border-spacing: 0; background: transparent; }
    .buyers-table thead th {
        background: linear-gradient(180deg, var(--primary), color-mix(in srgb, var(--primary) 80%, black 20%));
        color: #fff;
        font-weight: 700;
        padding: 12px 14px;
        text-align: left;
        position: sticky;
        top: 0;
        z-index: 2;
    }

    .buyers-table tbody td { padding: 14px; vertical-align: middle; border-bottom: 1px solid rgba(0,0,0,0.04); }
    .buyers-table tbody tr { background: transparent; transition: background 160ms ease, transform 140ms ease; }
    .buyers-table tbody tr:hover { background: rgba(0,86,179,0.03); transform: translateY(-2px); }

    .status-badge { padding: 6px 12px; border-radius: 999px; font-weight: 700; font-size: 13px; letter-spacing: 0.2px; }
    .status-verified { background: rgba(40,167,69,0.08); color: #28a745; }
    .status-pending { background: rgba(255,193,7,0.08); color: #ffb300; }

    /* Buttons that match dashboard look */
    .add-btn {
        background: linear-gradient(180deg, var(--primary), color-mix(in srgb, var(--primary) 85%, black 15%));
        color: #fff;
        border: none;
        padding: 9px 14px;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 6px 12px rgba(0,86,179,0.08);
    }
    .add-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,86,179,0.10); }

    .action-btn { border: none; padding: 8px 12px; border-radius: 10px; font-size: 13px; cursor: pointer; }
    .action-view { background: rgba(0,86,179,0.06); color: var(--primary); font-weight: 700; }
    .action-view:hover { background: var(--primary); color: #fff; }
    .action-delete { background: rgba(220,53,69,0.06); color: #dc3545; font-weight: 700; }
    .action-delete:hover { background: #dc3545; color: #fff; }

    @media (max-width: 720px) {
        .filters { flex-direction: column; align-items: stretch; }
        .filters input, .filters select { width: 100%; }
        .add-btn { width: 100%; }
    }

    /* Additional responsive fixes: improve stacking earlier and table scroll behavior */
    @media (max-width: 900px) {
        .page-controls { flex-direction: column; align-items: stretch; gap: 10px; }
        .filters { flex-direction: column; align-items: stretch; width: 100%; }
        .control-select, .control-btn { width: 100%; }
        .control-select { min-width: 0; }
        .topbar .search-bar { display: none; }
        .topbar .brand { display: block; }
        .main-content { padding-left: 12px; padding-right: 12px; }
        .buyers-table { overflow-x: auto; }
        .buyers-table table { min-width: 720px; }
        .buyers-table thead th, .buyers-table tbody td { padding: 8px; }
    }
</style>

<div class="main-content" id="mainContent">
    <div class="page-inner">
    <div class="page-controls">
        <div>
            <h2>Manage Buyers</h2>
            <p class="page-sub">Manage and review registered buyers, their status, and recent activity.</p>
        </div>
        <div class="filters">
            <select id="buyerFilter" class="control-select">
                <option value="all">All</option>
                <option value="verified">Verified</option>
                <option value="pending">Pending</option>
            </select>
            <button id="addBuyerBtn" type="button" class="control-btn primary-btn"><i class="bi bi-person-plus-fill" aria-hidden="true"></i> Add Buyer</button>
            <button id="exportPdfBtn" type="button" class="control-btn primary-btn" title="Export PDF"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Export PDF</button>
        </div>
    </div>

    <div class="buyers-container">

        <div class="buyers-table">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="buyerTableBody">
                    <tr data-status="verified">
                        <td>1</td>
                        <td>John Doe</td>
                        <td>john@example.com</td>
                        <td>+1 234 567 890</td>
                        <td><span class="status-badge status-verified">Verified</span></td>
                        <td>2025-09-15</td>
                        <td>
                            <button class="action-btn action-view" onclick="viewBuyer('John Doe', 'john@example.com', '+1 234 567 890', 'Verified', '2025-09-15')">View</button>
                            <button class="action-btn action-delete">Delete</button>
                        </td>
                    </tr>
                    <tr data-status="pending">
                        <td>2</td>
                        <td>Mary Smith</td>
                        <td>mary@healthmail.com</td>
                        <td>+44 7856 123456</td>
                        <td><span class="status-badge status-pending">Pending</span></td>
                        <td>2025-10-10</td>
                        <td>
                            <button class="action-btn action-view" onclick="viewBuyer('Mary Smith', 'mary@healthmail.com', '+44 7856 123456', 'Pending', '2025-10-10')">View</button>
                            <button class="action-btn action-delete">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</div>

<!-- Buyer Details Modal -->
<div id="buyerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Buyer Details</h3>
            <span class="close-btn" onclick="closeModal()">&times;</span>
        </div>
        <div class="buyer-info" id="buyerInfo"></div>
    </div>
</div>

<!-- Add Buyer Modal -->
<div id="addBuyerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Buyer</h3>
            <span class="close-btn" onclick="closeAddModal()">&times;</span>
        </div>
        <form id="addBuyerForm">
            <div style="display:flex;flex-direction:column;gap:10px">
                <input id="newBuyerName" name="name" type="text" placeholder="Full name" required style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                <input id="newBuyerEmail" name="email" type="email" placeholder="Email" required style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                <input id="newBuyerPhone" name="phone" type="text" placeholder="Phone" style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                <select id="newBuyerStatus" name="status" style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                    <option value="verified">Verified</option>
                    <option value="pending">Pending</option>
                </select>
                <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:6px">
                    <button type="button" onclick="closeAddModal()" class="action-btn" style="background:transparent;border:1px solid rgba(0,0,0,0.06);">Cancel</button>
                    <button type="submit" class="add-btn">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const buyerFilter = document.getElementById('buyerFilter');
    const buyerTableBody = document.getElementById('buyerTableBody');
    const modal = document.getElementById('buyerModal');
    const buyerInfo = document.getElementById('buyerInfo');

    // Add Buyer modal elements
    const addBuyerBtn = document.getElementById('addBuyerBtn');
    const addBuyerModal = document.getElementById('addBuyerModal');
    const addBuyerForm = document.getElementById('addBuyerForm');

    function openAddBuyerModal() {
        if (addBuyerModal) addBuyerModal.style.display = 'flex';
    }
    function closeAddModal() {
        if (addBuyerModal) addBuyerModal.style.display = 'none';
        if (addBuyerForm) addBuyerForm.reset();
    }

    if (addBuyerBtn) addBuyerBtn.addEventListener('click', (e) => { e.stopPropagation(); openAddBuyerModal(); });

    // Handle add-buyer form submission (client-side add)
    if (addBuyerForm) {
        addBuyerForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const name = document.getElementById('newBuyerName').value.trim();
            const email = document.getElementById('newBuyerEmail').value.trim();
            const phone = document.getElementById('newBuyerPhone').value.trim();
            const status = document.getElementById('newBuyerStatus').value;
            if (!name || !email) {
                alert('Name and email are required.');
                return;
            }
            // create new table row
            const tr = document.createElement('tr');
            tr.dataset.status = status;
            const idx = buyerTableBody.querySelectorAll('tr').length + 1;
            tr.innerHTML = `
                <td>${idx}</td>
                <td>${escapeHtml(name)}</td>
                <td>${escapeHtml(email)}</td>
                <td>${escapeHtml(phone)}</td>
                <td><span class="status-badge ${status === 'verified' ? 'status-verified' : 'status-pending'}">${status.charAt(0).toUpperCase() + status.slice(1)}</span></td>
                <td>${new Date().toISOString().slice(0,10)}</td>
                <td>
                    <button class="action-btn action-view" onclick="viewBuyer('${escapeJs(name)}','${escapeJs(email)}','${escapeJs(phone)}','${escapeJs(status)}','${new Date().toISOString().slice(0,10)}')">View</button>
                    <button class="action-btn action-delete">Delete</button>
                </td>
            `;
            buyerTableBody.appendChild(tr);
            closeAddModal();
        });
    }

    buyerFilter.addEventListener('change', function () {
        const value = this.value;
        buyerTableBody.querySelectorAll('tr').forEach(row => {
            row.style.display = (value === 'all' || row.dataset.status === value) ? '' : 'none';
        });
    });

    // removed inline search input; filtering is handled via the select filter above

    function viewBuyer(name, email, phone, status, joined) {
        buyerInfo.innerHTML = `
            <p><span>Name:</span> ${name}</p>
            <p><span>Email:</span> ${email}</p>
            <p><span>Phone:</span> ${phone}</p>
            <p><span>Status:</span> ${status}</p>
            <p><span>Joined:</span> ${joined}</p>
        `;
        modal.style.display = "flex";
    }

    function closeModal() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target === modal) closeModal();
        if (event.target === addBuyerModal) closeAddModal();
    }

    // Ensure modals are closed on fresh page load / refresh
    document.addEventListener('DOMContentLoaded', function () {
        try {
            if (modal) modal.style.display = 'none';
        } catch (e) {}
        try {
            if (addBuyerModal) addBuyerModal.style.display = 'none';
        } catch (e) {}
    });

    // simple escaping helpers for safety when inserting into DOM
    function escapeHtml(s) { return String(s).replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c]; }); }
    function escapeJs(s) { return String(s).replace(/['"\\]/g, function(c){ return {'\\':'\\\\','"':'\\"','\'':'\\\''}[c]; }); }
</script>

<script>
    // Client-side Export/Print handler for buyers table
    (function(){
        const exportBtn = document.getElementById('exportPdfBtn');
        if (!exportBtn) return;
        exportBtn.addEventListener('click', function () {
            const content = document.querySelector('.buyers-container');
            if (!content) return alert('Nothing to export.');
            const styles = `body{font-family:Inter, Arial, sans-serif; color:#2c3e50; margin:20px} h2{color:#2c3e50} table{width:100%; border-collapse:collapse; margin-top:12px} th,td{padding:10px; border:1px solid #e6eef8; text-align:left} th{background:#0056b3; color:white}`;
            const win = window.open('', '_blank');
            try {
                win.document.open();
                win.document.write('<!doctype html><html><head><title>Buyers Export</title>');
                win.document.write('<meta charset="utf-8">');
                win.document.write('<style>' + styles + '</style>');
                win.document.write('</head><body>');
                win.document.write('<h2>Buyers — Export</h2>');
                const table = content.querySelector('table');
                if (table) win.document.write(table.outerHTML); else win.document.write(content.innerHTML);
                win.document.write('</body></html>');
                win.document.close();
                win.focus();
                setTimeout(function(){ try { win.print(); } catch(e) { console.error(e); } try { win.close(); } catch(e) {} }, 500);
            } catch (err) {
                console.error('Export failed', err);
                try { win.close(); } catch(e) {}
                alert('Export failed in this browser.');
            }
        });
    })();
</script>


@endsection
