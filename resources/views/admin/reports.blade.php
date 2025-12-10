@extends('layouts.admin')

@section('title', 'Reports & Analytics')

@section('content')
@include('admin._navbar', ['hideAuth' => true])
<style>
    .page-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .page-controls h2 { margin: 0; font-size: 20px; font-weight: 700 }
    .page-controls .page-sub { margin: 4px 0 0 0; color: rgba(44,62,80,0.65); font-size: 13.5px; font-weight: 600 }

    .control-select { padding: 9px 12px; border-radius: 10px; border: 1px solid var(--primary); background: var(--card-bg); color: var(--text-color); font-weight: 600; min-width: 160px; transition: box-shadow 140ms ease }
    .control-select:focus { outline: none; box-shadow: 0 6px 18px rgba(0,86,179,0.10) }

    .filters select, .filters input {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
        font-size: 14px;
    }

    /* control (buttons) — use same look as other admin pages */
    .control-btn, .export-btn, .export-excel, .export-full {
        border: none;
        padding: 9px 14px;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 120ms ease, box-shadow 120ms ease;
        display: inline-flex; align-items:center; gap:8px;
    }

    .control-btn.primary { background: linear-gradient(180deg,var(--primary), color-mix(in srgb, var(--primary) 85%, black 15%)); color:#fff; box-shadow:0 6px 12px rgba(0,86,179,0.08); }
    .control-btn.positive { background: linear-gradient(180deg, #28a745, color-mix(in srgb, #28a745 85%, black 10%)); color:#fff; box-shadow:0 6px 12px rgba(40,167,69,0.06); }
    .control-btn.accent { background: linear-gradient(180deg, #6f42c1, color-mix(in srgb, #6f42c1 85%, black 10%)); color:#fff; box-shadow:0 6px 12px rgba(111,66,193,0.06); }
    .control-btn:hover { transform: translateY(-2px); box-shadow:0 10px 20px rgba(0,86,179,0.1); }

    .report-card { background: var(--card-bg); border-radius: 14px; box-shadow: 0 8px 22px rgba(2,6,23,0.06); padding: 18px; margin-bottom: 24px }

    .report-title { font-size: 18px; font-weight: 700; color: var(--text-color); margin-bottom: 12px }

    .report-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .kpi-box { background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, black 10%)); color: #fff; border-radius: 12px; padding: 18px; text-align:center; box-shadow: 0 6px 12px rgba(0,0,0,0.06) }

    .kpi-box h3 { font-size: 22px; margin: 0; }
    .kpi-box p { font-size: 14px; opacity: 0.9; margin-top: 5px; }

    canvas { width:100% !important; height:300px !important }

    .page-inner { width:100%; max-width:var(--page-max-width); margin:0 auto; padding:0 var(--main-gutter-right) 0 var(--main-gutter-left); box-sizing:border-box }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    thead th { background: linear-gradient(180deg,var(--primary), color-mix(in srgb, var(--primary) 80%, black 20%)); color:#fff; font-weight:700; padding:12px; text-align:left; position:sticky; top:0 }

    th, td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    /* table header moved above */

    tr:hover { background: rgba(0,86,179,0.03); transform: translateY(-2px); transition: all 0.15s ease }
</style>

<div class="main-content" id="mainContent">
    <div class="page-inner">
        <div id="reportContent">
    <div class="page-controls">
        <div>
            <h2>Reports & Analytics</h2>
            <p class="page-sub">View KPIs, sales trends, and exportable reports.</p>
        </div>
        <div class="filters">
            <select id="reportType" class="control-select">
                <option value="monthly">Monthly</option>
                <option value="weekly">Weekly</option>
                <option value="yearly">Yearly</option>
            </select>
            <input type="date" id="startDate">
            <!-- quick Export PDF removed; keep Full Report PDF -->
            <button id="exportExcelBtn" class="control-btn positive"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i> Export Excel</button>
            <button id="downloadFullReport" class="control-btn accent" title="Full report"><i class="bi bi-book" aria-hidden="true"></i> Full Report PDF</button>
        </div>
    </div>

    <!-- KPI Overview -->
    <div class="report-grid">
        <div class="kpi-box"><h3>$120,540</h3><p>Total Revenue</p></div>
        <div class="kpi-box"><h3>1,245</h3><p>Orders Completed</p></div>
        <div class="kpi-box"><h3>320</h3><p>Active Buyers</p></div>
        <div class="kpi-box"><h3>58</h3><p>Active Sellers</p></div>
    </div>

    <!-- Charts and Reports -->
    <div class="report-card"><div class="report-title">Sales Trend</div><canvas id="salesChart"></canvas></div>
    <div class="report-card"><div class="report-title">Order Status Overview</div><canvas id="orderChart"></canvas></div>

    <div class="report-card">
        <div class="report-title">🏷️ Top Selling Products</div>
        <table>
            <thead>
                <tr><th>Product</th><th>Category</th><th>Seller</th><th>Units Sold</th><th>Revenue</th></tr>
            </thead>
            <tbody>
                <tr><td>Paracetamol</td><td>Medicine</td><td>HealthPlus</td><td>320</td><td>$3,200</td></tr>
                <tr><td>Vitamin C</td><td>Supplements</td><td>CareMeds</td><td>280</td><td>$2,500</td></tr>
                <tr><td>BP Monitor</td><td>Device</td><td>MediZone</td><td>150</td><td>$7,800</td></tr>
                <tr><td>Face Mask</td><td>Protection</td><td>SafeLife</td><td>500</td><td>$1,200</td></tr>
            </tbody>
        </table>
    </div>

    <div class="report-card">
        <div class="report-title">👥 Buyer Activity Report</div>
        <table>
            <thead>
                <tr><th>Buyer Name</th><th>Email</th><th>Orders</th><th>Total Spent</th><th>Last Login</th><th>Status</th></tr>
            </thead>
            <tbody>
                <tr><td>John Doe</td><td>john@example.com</td><td>25</td><td>$2,800</td><td>2025-10-22</td><td style="color:green;">Active</td></tr>
                <tr><td>Mary Smith</td><td>mary@medmail.com</td><td>15</td><td>$1,600</td><td>2025-10-20</td><td style="color:orange;">Pending</td></tr>
                <tr><td>Ali Khan</td><td>ali@health.pk</td><td>12</td><td>$950</td><td>2025-10-19</td><td style="color:green;">Active</td></tr>
            </tbody>
        </table>
    </div>

    <div class="report-card">
        <div class="report-title">🏪 Seller Performance Report</div>
        <table>
            <thead>
                <tr><th>Store Name</th><th>Owner</th><th>Products Listed</th><th>Total Orders</th><th>Revenue</th><th>Status</th></tr>
            </thead>
            <tbody>
                <tr><td>HealthPlus</td><td>Dr. Ahmed</td><td>45</td><td>230</td><td>$12,000</td><td style="color:green;">Active</td></tr>
                <tr><td>MediZone</td><td>Sarah Lee</td><td>38</td><td>190</td><td>$10,400</td><td style="color:green;">Active</td></tr>
                <tr><td>CareMeds</td><td>Ali Raza</td><td>25</td><td>85</td><td>$4,800</td><td style="color:orange;">Pending</td></tr>
            </tbody>
        </table>
    </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
// use CSS theme colors for charts when available
const cssPrimary = getComputedStyle(document.documentElement).getPropertyValue('--primary').trim() || '#0056b3';
function hexToRgba(hex, alpha) {
    if (!hex) return `rgba(0,86,179,${alpha})`;
    hex = hex.replace('#','');
    const r = parseInt(hex.substring(0,2),16);
    const g = parseInt(hex.substring(2,4),16);
    const b = parseInt(hex.substring(4,6),16);
    return `rgba(${r},${g},${b},${alpha})`;
}

const salesCtx = document.getElementById('salesChart');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct'],
        datasets: [{
            label: 'Sales ($)',
            data: [9000,12000,8000,15000,18000,16000,19000,21000,25000,28000],
            borderColor: cssPrimary,
            backgroundColor: hexToRgba(cssPrimary, 0.08),
            tension: 0.3,
            fill: true
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

// Quick export (small PDF) - prints the visible report area
const exportBtn = document.getElementById('exportPdfBtn');
if (exportBtn) {
    exportBtn.addEventListener('click', function () {
        const content = document.getElementById('reportContent');
        if (!content) return alert('Nothing to export.');
        const styles = `body{font-family:Inter, Arial, sans-serif; color:#2c3e50; margin:20px} h2{color:#2c3e50} table{width:100%; border-collapse:collapse; margin-top:12px} th,td{padding:10px; border:1px solid #e6eef8; text-align:left} th{background:#0056b3; color:white}`;
        const win = window.open('', '_blank');
        try {
            win.document.open();
            win.document.write('<!doctype html><html><head><title>Reports Export</title>');
            win.document.write('<meta charset="utf-8">');
            win.document.write('<style>' + styles + '</style>');
            win.document.write('</head><body>');
            win.document.write('<h2>Reports — Export</h2>');
            win.document.write(content.innerHTML);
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
}

// Export first table as CSV (Excel-friendly)
const exportExcelBtn = document.getElementById('exportExcelBtn');
if (exportExcelBtn) {
    exportExcelBtn.addEventListener('click', function () {
        const firstTable = document.querySelector('.report-card table');
        if (!firstTable) return alert('No table available to export.');
        const rows = Array.from(firstTable.querySelectorAll('tr'));
        const csv = rows.map(r => Array.from(r.querySelectorAll('th,td')).map(c => '"' + c.innerText.replace(/"/g,'""') + '"').join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = 'report.csv'; document.body.appendChild(a); a.click(); URL.revokeObjectURL(url); a.remove();
    });
}

const orderCtx = document.getElementById('orderChart');
new Chart(orderCtx, {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'Pending', 'Cancelled'],
        datasets: [{
            data: [65, 25, 10],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545']
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

// Export Full Report PDF
document.getElementById("downloadFullReport").addEventListener("click", async function () {
    const { jsPDF } = window.jspdf;
    const report = document.getElementById("reportContent");
    const pdf = new jsPDF("p", "mm", "a4");
    const canvas = await html2canvas(report, { scale: 1.5 });
    const imgData = canvas.toDataURL("image/png");

    const imgWidth = 210;
    const pageHeight = 295;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;
    let heightLeft = imgHeight;
    let position = 0;

    pdf.addImage(imgData, "PNG", 0, position, imgWidth, imgHeight);
    heightLeft -= pageHeight;

    while (heightLeft > 0) {
        position = heightLeft - imgHeight;
        pdf.addPage();
        pdf.addImage(imgData, "PNG", 0, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;
    }

    pdf.save("MediEcom_Report.pdf");
});
</script>
@endsection
