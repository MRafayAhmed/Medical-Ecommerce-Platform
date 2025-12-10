@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
@include('admin._navbar', ['hideAuth' => true])
<style>
    .page-controls { display:flex; justify-content:space-between; align-items:center; gap:12px; margin:6px 0 12px 0; flex-wrap:wrap }
    .page-controls h2 { margin:0; font-size:20px; font-weight:700 }
    .page-controls .page-sub { margin:4px 0 0 0; color:rgba(44,62,80,0.65); font-size:13.5px; font-weight:600 }

    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .control-select { padding: 9px 12px; border-radius: 10px; border: 1px solid var(--primary); background: var(--card-bg); color: var(--text-color); font-weight: 600; min-width: 160px; transition: box-shadow 140ms ease }
    .control-select:focus { outline: none; box-shadow: 0 6px 18px rgba(0,86,179,0.10) }

    .control-btn { display:inline-flex; align-items:center; gap:8px; padding:9px 14px; border-radius:10px; border:none; cursor:pointer; font-weight:700; color:#fff; background: linear-gradient(180deg,var(--primary), color-mix(in srgb, var(--primary) 85%, black 15%)); box-shadow:0 6px 12px rgba(0,86,179,0.08) }
    .control-btn i { font-size:16px }
    .control-btn:hover { transform: translateY(-2px); box-shadow:0 10px 20px rgba(0,86,179,0.1) }

    /* Export button uses primary look like other pages */
    .export-btn { display:none; }

    .orders-container { background: var(--card-bg); border-radius:14px; box-shadow:0 8px 22px rgba(2,6,23,0.06); padding:20px; margin:6px 0 24px 0 }
    .orders-table { overflow-x:auto }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    thead th { background: linear-gradient(180deg,var(--primary), color-mix(in srgb, var(--primary) 80%, black 20%)); color:#fff; padding:12px; font-weight:700; font-size:15px; text-align:left; position:sticky; top:0 }

    td {
        padding: 12px;
        border-bottom: 1px solid #eee;
        font-size: 14px;
        color: #333;
    }

    tr:hover { background: rgba(0,86,179,0.03); transform: translateY(-2px); transition: all 0.15s ease }

    .status {
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 12px;
        display: inline-block;
    }

    .status.pending { background: #fff3cd; color: #856404; }
    .status.completed { background: #d4edda; color: #155724; }
    .status.cancelled { background: #f8d7da; color: #721c24; }

    .action-btn { border: none; padding: 8px 12px; border-radius: 10px; font-size: 13px; cursor: pointer; }
    .action-view { background: rgba(0,86,179,0.06); color: var(--primary); font-weight: 700; }
    .action-view:hover { background: var(--primary); color: #fff; }
    .action-delete { background: rgba(220,53,69,0.06); color: #dc3545; font-weight: 700; }
    .action-delete:hover { background: #dc3545; color: #fff; }
    .page-inner { width:100%; max-width:var(--page-max-width); margin:0 auto; padding:0 var(--main-gutter-right) 0 var(--main-gutter-left); box-sizing:border-box }

</style>

<div class="main-content" id="mainContent">
    <div class="page-inner">
    <div class="page-controls">
        <div>
            <h2>Manage Orders</h2>
            <p class="page-sub">Manage and review orders, statuses, and payments.</p>
        </div>
        <div class="filters">
            <select id="orderFilter" class="control-select">
                <option value="all">All</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <!-- small search removed from this page as requested -->
            <button id="addOrderBtn" class="control-btn primary-btn"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add New Order</button>
            <button id="exportPdfBtn" class="control-btn primary-btn" title="Export PDF"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Export PDF</button>
        </div>
    </div>

    <div class="orders-container">
        <div class="orders-table">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Buyer Name</th>
                    <th>Seller Name</th>
                    <th>Order Date & Time</th>
                    <th>Total Amount</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="orderTableBody">
                <tr data-status="completed">
                    <td>#ORD1023</td>
                    <td>John Doe</td>
                    <td>HealthPlus Store</td>
                    <td>2025-10-22 14:35</td>
                    <td>$250.00</td>
                    <td>Credit Card</td>
                    <td><span class="status completed">Completed</span></td>
                    <td class="action-btns">
                        <button class="action-btn action-view">View</button>
                        <button class="action-btn action-delete">Delete</button>
                    </td>
                </tr>
                <tr data-status="pending">
                    <td>#ORD1024</td>
                    <td>Mary Smith</td>
                    <td>MediZone</td>
                    <td>2025-10-23 09:12</td>
                    <td>$89.99</td>
                    <td>Cash on Delivery</td>
                    <td><span class="status pending">Pending</span></td>
                    <td class="action-btns">
                        <button class="action-btn action-view">View</button>
                        <button class="action-btn action-delete">Delete</button>
                    </td>
                </tr>
                <tr data-status="cancelled">
                    <td>#ORD1025</td>
                    <td>Ali Khan</td>
                    <td>CareMeds</td>
                    <td>2025-10-23 11:50</td>
                    <td>$120.00</td>
                    <td>PayPal</td>
                    <td><span class="status cancelled">Cancelled</span></td>
                    <td class="action-btns">
                        <button class="action-btn action-view">View</button>
                        <button class="action-btn action-delete">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    // filter selector
    const orderFilter = document.getElementById('orderFilter');
    const orderTableBody = document.getElementById('orderTableBody');
    if (orderFilter) {
        orderFilter.addEventListener('change', function() {
            const value = this.value;
            orderTableBody.querySelectorAll('tr').forEach(row => {
                row.style.display = (value === 'all' || row.dataset.status === value) ? '' : 'none';
            });
        });
    }

    // search input (guarded)
    const orderSearch = document.getElementById('orderSearch');
    if (orderSearch) {
        orderSearch.addEventListener('keyup', function () {
            const term = this.value.toLowerCase();
            orderTableBody.querySelectorAll('tr').forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }

    // Export PDF (client-side quick export)
    (function(){
        const exportBtn = document.getElementById('exportPdfBtn');
        if (!exportBtn) return;
        exportBtn.addEventListener('click', function () {
            const content = document.querySelector('.orders-container');
            if (!content) return alert('Nothing to export.');
            const styles = `body{font-family:Inter, Arial, sans-serif; color:#2c3e50; margin:20px} h2{color:#2c3e50} table{width:100%; border-collapse:collapse; margin-top:12px} th,td{padding:10px; border:1px solid #e6eef8; text-align:left} th{background:#0056b3; color:white}`;
            const win = window.open('', '_blank');
            try {
                win.document.open();
                win.document.write('<!doctype html><html><head><title>Orders Export</title>');
                win.document.write('<meta charset="utf-8">');
                win.document.write('<style>' + styles + '</style>');
                win.document.write('</head><body>');
                win.document.write('<h2>Orders — Export</h2>');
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
