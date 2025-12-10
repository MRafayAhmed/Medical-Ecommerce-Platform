@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    :root {
        --primary: #0056b3; /* deeper, professional blue */
        --bg-light: #f7f9fc; /* soft light background */
        --card-bg: #ffffff;
        --text-color: #2c3e50; /* dark, formal text */
        --sidebar-bg: #003366; /* professional navy */
        --topbar-bg: #ffffff;
        --shadow: rgba(0, 0, 0, 0.1);
        /* layout sizes */
        --sidebar-width: 200px;
        --sidebar-collapsed: 64px;
        --sidebar-gap: 100px; /* reduce visible gap between sidebar and main content */
        --topbar-height: 65px;
        --main-gutter-left: 18px; /* left gutter (near sidebar) */
        --main-gutter-right: 0px; /* right gutter (near page edge) - narrowed */
        --page-max-width: 2000px;
    }

    /* Hide the layout-level navbar (from layouts.admin) for this dashboard view to avoid duplicate topbars */
    .navbar { display: none !important; }

    body.dark-mode {
        --primary: #3399ff;
        --bg-light: #1e1e2e;
        --card-bg: #2c2c3e;
        --text-color: #e0e0e0;
        --topbar-bg: #1f1f2f;
        --sidebar-bg: var(--topbar-bg);
        --shadow: rgba(255, 255, 255, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--bg-light);
        margin: 0;
        padding: 0;
        color: var(--text-color);
        transition: background 0.5s ease, color 0.5s ease;
        overflow-x: hidden;
    }

    /* Main Content */
    .main-content {
        margin-left: calc(var(--sidebar-width) - var(--sidebar-gap));
        margin-top: calc(var(--topbar-height) + 8px);
        padding: 25px var(--main-gutter-right) 25px var(--main-gutter-left);
        transition: margin-left 0.3s ease;
    }

    .main-content.collapsed { margin-left: calc(var(--sidebar-collapsed) - var(--sidebar-gap)); }

    /* KPI Cards (aligned/consistent) */
    .kpi-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
        align-items: stretch;
        grid-auto-flow: dense;
    }

    .kpi-card {
        background: var(--card-bg);
        border-radius: 12px;
        box-shadow: 0 6px 14px rgba(0,0,0,0.06);
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        min-height: 86px;
        height: 100%;
    }

    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    }

    .kpi-icon {
        flex: 0 0 56px;
        height: 56px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: var(--primary);
        background: rgba(0,86,179,0.08);
    }

    .kpi-info {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 4px;
    }

    .kpi-info h3 {
        font-size: 14px;
        margin: 0;
        color: var(--text-color);
        font-weight: 600;
        letter-spacing: 0.2px;
    }

    .kpi-info p {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
        color: var(--primary);
    }

    @media (max-width: 640px) {
        .kpi-card { padding: 12px; min-height: 72px; }
        .kpi-icon { flex-basis: 48px; height: 48px; font-size: 18px; }
        .kpi-info p { font-size: 18px; }
    }

    .chart-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 22px;
        margin-top: 30px;
        grid-auto-rows: minmax(220px, auto);
    }

    /* Welcome header */
    .welcome-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .welcome-header h2 {
        margin: 0;
        font-size: 20px;
        color: var(--text-color);
        font-weight: 700;
    }

    .welcome-sub {
        margin: 0;
        color: rgba(44,62,80,0.65);
        font-size: 14px;
    }
    .platform-note {
        margin: 6px 0 0 0;
        color: rgba(44,62,80,0.55);
        font-size: 13px;
        font-style: italic;
    }


    .chart-box {
        background: var(--card-bg);
        border-radius: 10px;
        box-shadow: 0 4px 12px var(--shadow);
        padding: 18px;
        min-height: 260px;
        height: auto;
        display: flex;
        flex-direction: column;
    }

    /* Chart canvas wrapper: give a stable height and allow canvas to fill it.
       This prevents Chart.js measuring loops that cause infinite growth. */
    .chart-box .chart-canvas { flex: 1 1 auto; min-height: 180px; position: relative; }
    .chart-box .chart-canvas canvas { position: absolute; inset: 0; width: 100% !important; height: 100% !important; display: block; }

    /* Responsive min-heights for better visual balance on larger screens */
    @media (min-width: 900px) {
        .chart-box .chart-canvas { min-height: 220px; }
        .chart-box.span-2 .chart-canvas { min-height: 320px; }
    }

    @media (min-width: 1200px) {
        .chart-box .chart-canvas { min-height: 280px; }
        .chart-box.span-2 .chart-canvas { min-height: 420px; }
    }

    @media (min-width: 1600px) {
        .chart-box .chart-canvas { min-height: 340px; }
        .chart-box.span-2 .chart-canvas { min-height: 520px; }
    }

    /* utility to span two columns for a wide chart */
    .chart-box.span-2 { grid-column: span 2; min-height: 340px; }

    .recent-activity {
        margin-top: 30px;
        background: var(--card-bg);
        border-radius: 10px;
        box-shadow: 0 4px 12px var(--shadow);
        padding: 20px;
        font-size: 14px;
        width: 100%;
        box-sizing: border-box;
    }

    /* Responsive adjustments */
    @media (max-width: 1100px) {
        .chart-section { grid-template-columns: repeat(2, 1fr); }
        .chart-box.span-2 { grid-column: span 2; }
    }

    @media (max-width: 700px) {
        .kpi-cards { grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); }
        .chart-section { grid-template-columns: 1fr; }
        .chart-box { min-height: 220px; }
    }

    .recent-activity h4 {
        margin-bottom: 15px;
        font-weight: 600;
        color: var(--text-color);
    }

    .recent-activity ul li {
        padding: 6px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    /* Inner wrapper to constrain page width and provide gutters */
    .page-inner {
        width: 100%;
        max-width: var(--page-max-width); /* adjust this to narrow/widen main area */
        margin: 0 auto;
        padding: 0 var(--main-gutter-right) 0 var(--main-gutter-left); /* left/right gutters */
        box-sizing: border-box;
    }
</style>

@include('admin._navbar')

<div class="main-content" id="mainContent">
    <div class="page-inner">
    <div class="welcome-header">
        <div>
            <h2>Welcome back, {{ auth()->user()->name ?? 'Admin' }}</h2>
            <p class="welcome-sub">Good to see you — here’s a quick overview.</p>
            <p class="platform-note">This is a medical e‑commerce platform — marketplace for medicines and healthcare products.</p>
        </div>
    </div>
    <div class="kpi-cards">
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
            <div class="kpi-info">
                <h3>Total Buyers</h3>
                <p class="count" data-target="1245">0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-shop"></i></div>
            <div class="kpi-info">
                <h3>Total Sellers</h3>
                <p class="count" data-target="312">0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-cart-check"></i></div>
            <div class="kpi-info">
                <h3>Orders Today</h3>
                <p class="count" data-target="78">0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="kpi-info">
                <h3>Revenue</h3>
                <p class="count" data-target="24560">$0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-person-badge"></i></div>
            <div class="kpi-info">
                <h3>Pending Verifications</h3>
                <p class="count" data-target="9">0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-person-plus-fill"></i></div>
            <div class="kpi-info">
                <h3>New Signups</h3>
                <p class="count" data-target="34">0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-arrow-counterclockwise"></i></div>
            <div class="kpi-info">
                <h3>Returns Today</h3>
                <p class="count" data-target="2">0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-truck"></i></div>
            <div class="kpi-info">
                <h3>Avg Delivery (days)</h3>
                <p class="count" data-target="3">0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-chat-dots-fill"></i></div>
            <div class="kpi-info">
                <h3>Open Support Tickets</h3>
                <p class="count" data-target="16">0</p>
            </div>
        </div>
        <div class="kpi-card">
            <div class="kpi-icon"><i class="bi bi-currency-dollar"></i></div>
            <div class="kpi-info">
                <h3>Avg Order Value</h3>
                <p><span style="margin-right:6px;color:var(--text-color);font-weight:600;">$</span><span class="count" data-target="58">0</span></p>
            </div>
        </div>
    </div>

    <div class="chart-section">
        <div class="chart-box span-2 canvas-fill"><div class="chart-canvas"><canvas id="orderTrendChart"></canvas></div></div>
        <div class="chart-box canvas-fill"><div class="chart-canvas"><canvas id="revenueChart"></canvas></div></div>
        <div class="chart-box canvas-fill"><div class="chart-canvas"><canvas id="categoryChart"></canvas></div></div>
        <div class="chart-box canvas-fill"><div class="chart-canvas"><canvas id="userGrowthChart"></canvas></div></div>
        <div class="chart-box canvas-fill"><div class="chart-canvas"><canvas id="topProductsChart"></canvas></div></div>
    </div>

    <div class="recent-activity">
        <h4>Recent Activity</h4>
        <ul>
            <li>New buyer "John Doe" registered.</li>
            <li>Order #2025 completed successfully.</li>
            <li>Seller "MediMart" verified.</li>
            <li>New product “Smart Stethoscope” added.</li>
        </ul>
    </div>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const __charts = [];

    const orderCtx = document.getElementById('orderTrendChart').getContext('2d');
    const orderChart = new Chart(orderCtx, {
        type: 'line',
        data: {
            labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
            datasets: [{
                label: 'Orders',
                data: [45,60,75,50,90,110,95],
                borderColor: '#0056b3',
                backgroundColor: 'rgba(0,86,179,0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { maintainAspectRatio: false, responsive: true }
    });
    __charts.push(orderChart);
    setTimeout(()=>{ try{ orderChart.resize(); }catch(e){} }, 60);

    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun'],
            datasets: [{
                label: 'Revenue ($)',
                data: [12000,15000,14000,18000,20000,24000],
                backgroundColor: '#0056b3',
                borderRadius: 6
            }]
        },
        options: { maintainAspectRatio: false, responsive: true }
    });
    __charts.push(revenueChart);
    setTimeout(()=>{ try{ revenueChart.resize(); }catch(e){} }, 60);

    // --- Additional charts: Category distribution (doughnut) and User growth (line) ---
    const categoryEl = document.getElementById('categoryChart');
    if (categoryEl) {
        const categoryCtx = categoryEl.getContext('2d');
        const categoryChart = new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: ['Prescription Medicines', 'OTC Medicines', 'Wellness & Supplements', 'Medical Devices'],
                datasets: [{
                    label: 'Category Share',
                    data: [45, 28, 18, 9],
                    backgroundColor: ['#0056b3', '#28a745', '#f6c23e', '#6c5ce7'],
                    hoverOffset: 6
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 12 }
                    },
                    title: {
                        display: true,
                        text: 'Product Category Distribution'
                    }
                }
            }
        });
        __charts.push(categoryChart);
        setTimeout(()=>{ try{ categoryChart.resize(); }catch(e){} }, 60);
    }

    const userGrowthEl = document.getElementById('userGrowthChart');
    if (userGrowthEl) {
        const userGrowthCtx = userGrowthEl.getContext('2d');
        const userGrowthChart = new Chart(userGrowthCtx, {
            type: 'line',
            data: {
                labels: ['May','Jun','Jul','Aug','Sep','Oct','Nov'],
                datasets: [{
                    label: 'New Users',
                    data: [120, 180, 230, 300, 360, 420, 480],
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40,167,69,0.08)',
                    tension: 0.3,
                    fill: true,
                    pointRadius: 3
                }]
            },
            options: { maintainAspectRatio: false, responsive: true }
        });
        __charts.push(userGrowthChart);
        setTimeout(()=>{ try{ userGrowthChart.resize(); }catch(e){} }, 60);
    }

    // Top products / medicine sales (horizontal bar)
    const topProductsEl = document.getElementById('topProductsChart');
    if (topProductsEl) {
        const topProductsCtx = topProductsEl.getContext('2d');
        const topProductsChart = new Chart(topProductsCtx, {
            type: 'bar',
            data: {
                labels: ['Paracetamol', 'Cough Syrup', 'Vitamin C', 'Bandages', 'Insulin'],
                datasets: [{
                    label: 'Units Sold',
                    data: [420, 310, 280, 210, 160],
                    backgroundColor: ['#0056b3', '#3399ff', '#28a745', '#ffa726', '#8e44ad']
                }]
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                responsive: true,
                scales: { x: { ticks: { beginAtZero: true } } }
            }
        });
        __charts.push(topProductsChart);
        setTimeout(()=>{ try{ topProductsChart.resize(); }catch(e){} }, 60);
    }

    // Debounced resize to ensure charts resize cleanly without layout loops
    let __resizeTimer = null;
    window.addEventListener('resize', () => {
        if (__resizeTimer) clearTimeout(__resizeTimer);
        __resizeTimer = setTimeout(() => {
            __charts.forEach(chart => {
                try { chart.resize(); } catch (e) { /* ignore */ }
            });
        }, 150);
    });

    document.querySelectorAll('.count').forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const current = +counter.innerText.replace(/\D/g, '') || 0;
            const increment = target / 80;
            if (current < target) {
                counter.innerText = Math.ceil(current + increment).toLocaleString();
                requestAnimationFrame(updateCount);
            } else {
                counter.innerText = target.toLocaleString();
            }
        };
        updateCount();
    });
</script>
@endsection
