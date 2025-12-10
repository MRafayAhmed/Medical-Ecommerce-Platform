@extends('layouts.admin')

@section('title', 'Manage Sellers')

@section('content')
@include('admin._navbar', ['hideAuth' => true])
<style>
    /* Page-specific styles only. Navbar/sidebar lives in admin._navbar */

    /* Containers */
    .buyers-container, .sellers-container { background:var(--card-bg); border-radius:14px; box-shadow:0 8px 22px rgba(2,6,23,0.06); padding:20px; margin:6px 0 24px 0 }

    .page-inner { width:100%; max-width:var(--page-max-width); margin:0 auto; padding:0 var(--main-gutter-right) 0 var(--main-gutter-left); box-sizing:border-box }

    .page-controls { display:flex; justify-content:space-between; align-items:center; gap:12px; margin:6px 0 12px 0; flex-wrap:wrap }
    .page-controls h2 { margin:0; font-size:20px; font-weight:700 }
    .page-controls .page-sub { margin:4px 0 0 0; color:rgba(44,62,80,0.65); font-size:13.5px; font-weight:600 }

    .filters { display:flex; gap:10px; align-items:center }
    .control-select { padding:9px 12px; border-radius:10px; border:1px solid var(--primary); background:var(--card-bg); color:var(--text-color); font-weight:600; min-width:160px; transition:box-shadow 140ms ease }
    .control-select:focus { outline:none; box-shadow:0 6px 18px rgba(0,86,179,0.10) }
    .control-btn { display:inline-flex; align-items:center; gap:8px; padding:9px 14px; border-radius:10px; border:none; cursor:pointer; font-weight:700; color:#fff; background:linear-gradient(180deg,var(--primary), color-mix(in srgb, var(--primary) 85%, black 15%)); box-shadow:0 6px 12px rgba(0,86,179,0.08) }

    .buyers-table, .sellers-table { overflow-x:auto; border-radius:10px }

    /* Action buttons (match buyers page styling) */
    .action-btn { border: none; padding: 8px 12px; border-radius: 10px; font-size: 13px; cursor: pointer; }
    .action-view { background: rgba(0,86,179,0.06); color: var(--primary); font-weight: 700; }
    .action-view:hover { background: var(--primary); color: #fff; }
    .action-delete { background: rgba(220,53,69,0.06); color: #dc3545; font-weight: 700; }
    .action-delete:hover { background: #dc3545; color: #fff; }
    table { width:100%; border-collapse:separate; border-spacing:0 }
    thead th { background: linear-gradient(180deg,var(--primary), color-mix(in srgb, var(--primary) 80%, black 20%)); color:#fff; font-weight:700; padding:12px 14px; text-align:left; position:sticky; top:0 }
    tbody td { padding:14px; vertical-align:middle; border-bottom:1px solid rgba(0,0,0,0.04) }

    .status-badge { padding:6px 12px; border-radius:999px; font-weight:700; font-size:13px }
    .status-verified{ background:rgba(40,167,69,0.08); color:#28a745 } .status-pending{ background:rgba(255,193,7,0.08); color:#ffb300 } .status-suspended{ background:rgba(244,67,54,0.08); color:#f44336 }

    @media (max-width:900px) { .page-controls { flex-direction:column; align-items:stretch } .filters{ flex-direction:column; width:100% } .control-select,.control-btn{ width:100% } .buyers-table table, .sellers-table table{ min-width:720px } }

</style>

{{-- Navbar / sidebar provided by admin._navbar partial included at top --}}

<div class="main-content" id="mainContent">
    <div class="page-inner">
        <div class="page-controls">
            <div>
                <h2>Manage Sellers</h2>
                <p class="page-sub">Manage and review registered sellers, their licenses, and performance.</p>
            </div>
            <div class="filters">
                <select id="sellerFilter" class="control-select">
                    <option value="all">All</option>
                    <option value="verified">Verified</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                </select>
                <button id="addSellerBtn" type="button" class="control-btn primary-btn"><i class="bi bi-person-plus-fill"></i> Add Seller</button>
                <button id="exportPdfBtn" type="button" class="control-btn primary-btn"><i class="bi bi-file-earmark-pdf"></i> Export PDF</button>
            </div>
        </div>

        <div class="sellers-container">
            <div class="sellers-table">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Store Name</th>
                            <th>Owner</th>
                            <th>License No</th>
                            <th>Status</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sellerTableBody">
                        <tr data-status="verified">
                            <td>1</td>
                            <td>MedPlus Store</td>
                            <td>Dr. Alice Cooper</td>
                            <td>LIC-458793</td>
                            <td><span class="status-badge status-verified">Verified</span></td>
                            <td>2025-09-12</td>
                            <td>
                                <button class="action-btn action-view" onclick="viewSeller('MedPlus Store','Dr. Alice Cooper','LIC-458793','Verified','2025-09-12','alice@medplus.com','+1 800 555 1234','/images/seller1.jpg',120,'$45,000')">View</button>
                                <button class="action-btn action-delete">Delete</button>
                            </td>
                        </tr>
                        <tr data-status="pending">
                            <td>2</td>
                            <td>HealthMart</td>
                            <td>John Carter</td>
                            <td>LIC-985632</td>
                            <td><span class="status-badge status-pending">Pending</span></td>
                            <td>2025-10-01</td>
                            <td>
                                <button class="action-btn action-view" onclick="viewSeller('HealthMart','John Carter','LIC-985632','Pending','2025-10-01','john@healthmart.com','+44 123 987 654','/images/seller2.jpg',58,'$18,000')">View</button>
                                <button class="action-btn action-delete">Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Seller Details Modal -->
<div id="sellerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Seller Details</h3>
            <span class="close-btn" onclick="closeSellerModal()">&times;</span>
        </div>
        <div class="seller-profile" id="sellerProfile"></div>
    </div>
</div>

<!-- Add Seller Modal -->
<div id="addSellerModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Seller</h3>
            <span class="close-btn" onclick="closeAddSellerModal()">&times;</span>
        </div>
        <form id="addSellerForm">
            <div style="display:flex;flex-direction:column;gap:10px">
                <input id="newSellerStore" name="store" type="text" placeholder="Store name" required style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                <input id="newSellerOwner" name="owner" type="text" placeholder="Owner name" required style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                <input id="newSellerLicense" name="license" type="text" placeholder="License number" style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                <input id="newSellerEmail" name="email" type="email" placeholder="Email" style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                <input id="newSellerPhone" name="phone" type="text" placeholder="Phone" style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                <select id="newSellerStatus" name="status" style="padding:10px;border:1px solid rgba(44,62,80,0.08);border-radius:8px">
                    <option value="verified">Verified</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                </select>
                <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:6px">
                    <button type="button" onclick="closeAddSellerModal()" class="action-btn" style="background:transparent;border:1px solid rgba(0,0,0,0.06);">Cancel</button>
                    <button type="submit" class="add-btn">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Seller page interactions
    const sellerFilter = document.getElementById('sellerFilter');
    const sellerTableBody = document.getElementById('sellerTableBody');
    const sellerModal = document.getElementById('sellerModal');
    const sellerProfile = document.getElementById('sellerProfile');

    // Add Seller modal
    const addSellerBtn = document.getElementById('addSellerBtn');
    const addSellerModal = document.getElementById('addSellerModal');
    const addSellerForm = document.getElementById('addSellerForm');

    function openAddSellerModal(){ if (addSellerModal) addSellerModal.style.display='flex'; }
    function closeAddSellerModal(){ if (addSellerModal) addSellerModal.style.display='none'; if (addSellerForm) addSellerForm.reset(); }
    if (addSellerBtn) addSellerBtn.addEventListener('click', () => { openAddSellerModal(); });

    if (addSellerForm) {
        addSellerForm.addEventListener('submit', function(e){
            e.preventDefault();
            const store = document.getElementById('newSellerStore').value.trim();
            const owner = document.getElementById('newSellerOwner').value.trim();
            const license = document.getElementById('newSellerLicense').value.trim();
            const email = document.getElementById('newSellerEmail').value.trim();
            const phone = document.getElementById('newSellerPhone').value.trim();
            const status = document.getElementById('newSellerStatus').value;
            if (!store || !owner) { alert('Store and owner are required.'); return; }
            const tr = document.createElement('tr');
            tr.dataset.status = status;
            const idx = sellerTableBody.querySelectorAll('tr').length + 1;
            tr.innerHTML = `
                <td>${idx}</td>
                <td>${escapeHtml(store)}</td>
                <td>${escapeHtml(owner)}</td>
                <td>${escapeHtml(license)}</td>
                <td><span class="status-badge ${status==='verified'?'status-verified': (status==='suspended'?'status-suspended':'status-pending')}">${status.charAt(0).toUpperCase()+status.slice(1)}</span></td>
                <td>${new Date().toISOString().slice(0,10)}</td>
                <td><button class="action-btn action-view" onclick="viewSeller('${escapeJs(store)}','${escapeJs(owner)}','${escapeJs(license)}','${escapeJs(status)}','${new Date().toISOString().slice(0,10)}','${escapeJs(email)}','${escapeJs(phone)}','','0','$0')">View</button> <button class="action-btn action-delete">Delete</button></td>
            `;
            sellerTableBody.appendChild(tr);
            closeAddSellerModal();
        });
    }

    // filter
    if (sellerFilter) sellerFilter.addEventListener('change', function(){ const v=this.value; sellerTableBody.querySelectorAll('tr').forEach(r=>{ r.style.display=(v==='all' || r.dataset.status===v)?'':'none'; }); });

    function viewSeller(store, owner, license, status, registered, email, phone, image, products, revenue){
        sellerProfile.innerHTML = `
            <img src="${image || '/images/default-seller.png'}" alt="Store Logo">
            <h4>${store}</h4>
            <p>Owned by <strong>${owner}</strong></p>
            <div class="seller-stats">
                <div class="seller-stat"><h5>${products}</h5><p>Total Products</p></div>
                <div class="seller-stat"><h5>${revenue}</h5><p>Total Revenue</p></div>
            </div>
            <p><strong>License No:</strong> ${license}</p>
            <p><strong>Status:</strong> ${status}</p>
            <p><strong>Email:</strong> ${email}</p>
            <p><strong>Phone:</strong> ${phone}</p>
            <p><strong>Registered:</strong> ${registered}</p>
        `;
        if (sellerModal) sellerModal.style.display='flex';
    }
    function closeSellerModal(){ if (sellerModal) sellerModal.style.display='none'; }
    window.onclick = function(e){ if (e.target === sellerModal) closeSellerModal(); if (e.target === addSellerModal) closeAddSellerModal(); };

    // escaping helpers
    function escapeHtml(s){ return String(s).replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c]; }); }
    function escapeJs(s){ return String(s).replace(/['"\\]/g, function(c){ return {'\\':'\\\\','"':'\\"','\'':'\\\''}[c]; }); }
</script>

<script>
    // Export/print sellers table
    (function(){
        const exportBtn = document.getElementById('exportPdfBtn'); if (!exportBtn) return;
        exportBtn.addEventListener('click', function(){
            const content = document.querySelector('.sellers-container'); if (!content) return alert('Nothing to export.');
            const styles = `body{font-family:Inter, Arial, sans-serif; color:#2c3e50; margin:20px} h2{color:#2c3e50} table{width:100%; border-collapse:collapse; margin-top:12px} th,td{padding:10px; border:1px solid #e6eef8; text-align:left} th{background:#0056b3; color:white}`;
            const win = window.open('', '_blank');
            try{ win.document.open(); win.document.write('<!doctype html><html><head><title>Sellers Export</title>'); win.document.write('<meta charset="utf-8">'); win.document.write('<style>'+styles+'</style>'); win.document.write('</head><body>'); win.document.write('<h2>Sellers — Export</h2>'); const table = content.querySelector('table'); if (table) win.document.write(table.outerHTML); else win.document.write(content.innerHTML); win.document.write('</body></html>'); win.document.close(); win.focus(); setTimeout(function(){ try{ win.print(); }catch(e){console.error(e);} try{ win.close(); }catch(e){} },500);
            }catch(err){ console.error('Export failed',err); try{ win.close(); }catch(e){} alert('Export failed in this browser.'); }
        });
    })();
</script>

<!-- navbar behavior is provided by admin._navbar partial -->

@endsection
