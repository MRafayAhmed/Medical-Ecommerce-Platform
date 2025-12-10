@extends('layouts.buyer')

@section('title', 'Health Records - Medi-Ecom')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --primary: #0d6efd;
        --primary-dark: #0a58ca;
        --secondary: #6c757d;
        --success: #198754;
        --warning: #ffc107;
        --danger: #dc3545;
        --info: #0dcaf0;
        --bg-light: #f0f4f8;
        --card-bg: #ffffff;
        --text-dark: #212529;
        --text-muted: #6c757d;
        --shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        --shadow-hover: 0 8px 25px rgba(0, 0, 0, 0.12);
        --border-radius: 12px;
        --ai-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --health-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }

    * { box-sizing: border-box; }

    body {
        background: var(--bg-light);
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
    }

    /* SIDEBAR */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 260px;
        height: 100vh;
        background: linear-gradient(180deg, #1a1f36 0%, #252d48 100%);
        color: white;
        padding: 20px 15px;
        box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        z-index: 200;
        overflow-y: auto;
    }

    .sidebar .logo {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 30px;
        text-align: center;
        padding: 15px;
        background: var(--ai-gradient);
        border-radius: var(--border-radius);
    }

    .sidebar .nav-section {
        margin-bottom: 20px;
    }

    .sidebar .nav-section-title {
        font-size: 11px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.5);
        margin-bottom: 10px;
        padding-left: 15px;
        letter-spacing: 1px;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        text-decoration: none;
        color: rgba(255,255,255,0.8);
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 5px;
        font-size: 14px;
        gap: 12px;
        transition: all 0.3s ease;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: rgba(255,255,255,0.1);
        color: white;
        transform: translateX(5px);
    }

    .sidebar a i {
        font-size: 18px;
        width: 24px;
        text-align: center;
    }

    .ai-chat-widget {
        background: var(--ai-gradient);
        border-radius: var(--border-radius);
        padding: 15px;
        margin-top: 20px;
    }

    .ai-chat-widget h5 {
        font-size: 14px;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ai-chat-widget input {
        width: 100%;
        padding: 10px 12px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        background: rgba(255,255,255,0.9);
    }

    /* TOPBAR */
    .topbar {
        position: fixed;
        left: 260px;
        right: 0;
        top: 0;
        height: 70px;
        background: white;
        box-shadow: var(--shadow);
        padding: 0 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 150;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .topbar-left h4 {
        margin: 0;
        font-weight: 600;
        color: var(--text-dark);
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: var(--text-muted);
    }

    .breadcrumb a {
        color: var(--primary);
        text-decoration: none;
    }

    .topbar-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .topbar-icon {
        position: relative;
        cursor: pointer;
        font-size: 22px;
        color: var(--secondary);
        transition: color 0.3s;
    }

    .topbar-icon:hover {
        color: var(--primary);
    }

    .topbar-icon .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: var(--danger);
        color: white;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 10px;
    }

    .topbar-profile img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    /* MAIN CONTENT */
    .main-content {
        margin-left: 260px;
        margin-top: 70px;
        padding: 30px;
        min-height: calc(100vh - 70px);
    }

    /* Page Header */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .header-actions {
        display: flex;
        gap: 12px;
    }

    .btn-add {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-add:hover {
        background: var(--primary-dark);
    }

    /* Health Overview Cards */
    .health-overview {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .health-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: var(--shadow);
        transition: transform 0.3s;
    }

    .health-card:hover {
        transform: translateY(-3px);
    }

    .health-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .health-card-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .health-card:nth-child(1) .health-card-icon {
        background: rgba(220, 53, 69, 0.15);
        color: var(--danger);
    }

    .health-card:nth-child(2) .health-card-icon {
        background: rgba(13, 110, 253, 0.15);
        color: var(--primary);
    }

    .health-card:nth-child(3) .health-card-icon {
        background: rgba(255, 193, 7, 0.15);
        color: var(--warning);
    }

    .health-card:nth-child(4) .health-card-icon {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .health-status {
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
    }

    .health-status.normal {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .health-status.warning {
        background: rgba(255, 193, 7, 0.15);
        color: #b38600;
    }

    .health-status.alert {
        background: rgba(220, 53, 69, 0.15);
        color: var(--danger);
    }

    .health-card-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .health-card-label {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }

    .health-card-date {
        font-size: 11px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* AI Health Insights */
    .ai-insights {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 30px;
        color: white;
    }

    .ai-insights-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .ai-insights-header i {
        font-size: 32px;
    }

    .ai-insights-header h3 {
        margin: 0;
        font-size: 20px;
    }

    .ai-insights-header p {
        margin: 5px 0 0 0;
        opacity: 0.9;
        font-size: 13px;
    }

    .insights-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .insight-card {
        background: rgba(255,255,255,0.15);
        border-radius: 10px;
        padding: 15px;
    }

    .insight-card h4 {
        margin: 0 0 8px 0;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .insight-card p {
        margin: 0;
        font-size: 12px;
        opacity: 0.9;
        line-height: 1.5;
    }

    /* Section Card */
    .section-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: var(--shadow);
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
    }

    .section-title i {
        color: var(--primary);
    }

    .view-all-btn {
        color: var(--primary);
        text-decoration: none;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Charts Grid */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
        margin-bottom: 30px;
    }

    .chart-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 25px;
        box-shadow: var(--shadow);
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .chart-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chart-title i {
        color: var(--primary);
    }

    .chart-period {
        display: flex;
        gap: 5px;
    }

    .chart-period button {
        padding: 5px 12px;
        border: none;
        border-radius: 15px;
        background: var(--bg-light);
        color: var(--text-muted);
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .chart-period button.active {
        background: var(--primary);
        color: white;
    }

    .chart-container {
        height: 250px;
    }

    /* Health Records List */
    .records-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .record-card {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s;
        border: 2px solid transparent;
    }

    .record-card:hover {
        border-color: var(--primary);
        background: white;
    }

    .record-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .record-type {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .record-type-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: white;
    }

    .record-type-icon.blood { color: var(--danger); }
    .record-type-icon.lab { color: var(--primary); }
    .record-type-icon.scan { color: var(--info); }
    .record-type-icon.checkup { color: var(--success); }

    .record-info h4 {
        margin: 0 0 3px 0;
        font-size: 15px;
        color: var(--text-dark);
    }

    .record-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .record-date {
        font-size: 12px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .record-results {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 15px;
    }

    .result-tag {
        padding: 5px 12px;
        background: white;
        border-radius: 15px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .result-tag.normal {
        color: var(--success);
    }

    .result-tag.abnormal {
        color: var(--danger);
    }

    .record-actions {
        display: flex;
        gap: 10px;
    }

    .record-actions button {
        flex: 1;
        padding: 8px;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .btn-view-record {
        background: var(--primary);
        color: white;
        border: none;
    }

    .btn-view-record:hover {
        background: var(--primary-dark);
    }

    .btn-download-record {
        background: white;
        color: var(--text-dark);
        border: 1px solid #e0e0e0;
    }

    .btn-download-record:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    /* Family Members */
    .family-grid {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding: 10px 0;
    }

    .family-card {
        min-width: 150px;
        background: var(--bg-light);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .family-card:hover,
    .family-card.active {
        background: var(--primary);
        color: white;
    }

    .family-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 28px;
    }

    .family-card:hover .family-avatar,
    .family-card.active .family-avatar {
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .family-name {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .family-relation {
        font-size: 12px;
        opacity: 0.8;
    }

    .add-family {
        border: 2px dashed #ccc;
        background: transparent;
    }

    .add-family:hover {
        border-color: var(--primary);
        background: rgba(13, 110, 253, 0.05);
        color: var(--primary);
    }

    /* Upload Zone */
    .upload-zone {
        border: 2px dashed #ccc;
        border-radius: 12px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        margin-top: 20px;
    }

    .upload-zone:hover {
        border-color: var(--primary);
        background: rgba(13, 110, 253, 0.05);
    }

    .upload-zone i {
        font-size: 48px;
        color: var(--text-muted);
        margin-bottom: 15px;
    }

    .upload-zone h4 {
        margin: 0 0 8px 0;
        color: var(--text-dark);
    }

    .upload-zone p {
        margin: 0;
        color: var(--text-muted);
        font-size: 13px;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .health-overview {
            grid-template-columns: repeat(2, 1fr);
        }
        .charts-grid {
            grid-template-columns: 1fr;
        }
        .insights-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 992px) {
        .sidebar {
            transform: translateX(-100%);
        }
        .main-content {
            margin-left: 0;
        }
        .topbar {
            left: 0;
        }
    }

    @media (max-width: 768px) {
        .health-overview {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">🩺 Medi-Ecom</div>
    
    <div class="nav-section">
        <div class="nav-section-title">Main</div>
        <a href="{{ route('buyer.dashboard') }}"><i class="bi bi-house-door"></i><span>Dashboard</span></a>
        <a href="{{ route('buyer.orders') }}"><i class="bi bi-bag-check"></i><span>My Orders</span></a>
        <a href="{{ route('buyer.cart') }}"><i class="bi bi-cart3"></i><span>Cart</span></a>
        <a href="{{ route('buyer.wishlist') }}"><i class="bi bi-heart"></i><span>Wishlist</span></a>
        <a href="{{ route('buyer.medicines') }}"><i class="bi bi-capsule"></i><span>My Medicines</span></a>
    </div>

    <div class="nav-section">
        <div class="nav-section-title">Health</div>
        <a href="{{ route('buyer.prescriptions') }}"><i class="bi bi-file-earmark-medical"></i><span>Prescriptions</span></a>
        <a href="{{ route('buyer.health-records') }}" class="active"><i class="bi bi-clipboard2-pulse"></i><span>Health Records</span></a>
        <a href="{{ route('buyer.reminders') }}"><i class="bi bi-calendar-check"></i><span>Reminders</span></a>
    </div>

    <div class="nav-section">
        <div class="nav-section-title">Account</div>
        <a href="{{ route('buyer.profile') }}"><i class="bi bi-person"></i><span>Profile</span></a>
        <a href="{{ route('buyer.settings') }}"><i class="bi bi-gear"></i><span>Settings</span></a>
        <a href="{{ route('buyer.support') }}"><i class="bi bi-headset"></i><span>Support</span></a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>

    <div class="ai-chat-widget">
        <h5><i class="bi bi-robot"></i> Ask Medi-AI</h5>
        <input type="text" placeholder="Analyze my health data...">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>Health Records</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Health Records</span>
            </div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="topbar-icon">
            <i class="bi bi-bell"></i>
            <span class="badge">3</span>
        </div>
        <a href="{{ route('buyer.cart') }}" class="topbar-icon" style="text-decoration: none; color: inherit;">
            <i class="bi bi-cart3"></i>
            <span class="badge">2</span>
        </a>
        <div class="topbar-profile">
            <img src="https://ui-avatars.com/api/?name=John+Doe&background=0d6efd&color=fff" alt="Profile">
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <h2>📊 Health Records</h2>
        <div class="header-actions">
            <button class="btn-add">
                <i class="bi bi-plus-lg"></i> Add Record
            </button>
        </div>
    </div>

    <!-- Family Members -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-people"></i> Family Members</h3>
        </div>
        <div class="family-grid">
            <div class="family-card active">
                <div class="family-avatar">👤</div>
                <div class="family-name">You</div>
                <div class="family-relation">Primary</div>
            </div>
            <div class="family-card">
                <div class="family-avatar">👩</div>
                <div class="family-name">Sarah</div>
                <div class="family-relation">Wife</div>
            </div>
            <div class="family-card">
                <div class="family-avatar">👦</div>
                <div class="family-name">Ahmed</div>
                <div class="family-relation">Son</div>
            </div>
            <div class="family-card">
                <div class="family-avatar">👴</div>
                <div class="family-name">Rahman</div>
                <div class="family-relation">Father</div>
            </div>
            <div class="family-card add-family">
                <div class="family-avatar"><i class="bi bi-plus-lg"></i></div>
                <div class="family-name">Add</div>
                <div class="family-relation">Member</div>
            </div>
        </div>
    </div>

    <!-- Health Overview -->
    <div class="health-overview">
        <div class="health-card">
            <div class="health-card-header">
                <div class="health-card-icon"><i class="bi bi-heart-pulse"></i></div>
                <span class="health-status normal">Normal</span>
            </div>
            <div class="health-card-value">72 <small>bpm</small></div>
            <div class="health-card-label">Heart Rate</div>
            <div class="health-card-date"><i class="bi bi-clock"></i> Updated 2 hours ago</div>
        </div>
        <div class="health-card">
            <div class="health-card-header">
                <div class="health-card-icon"><i class="bi bi-speedometer2"></i></div>
                <span class="health-status warning">Elevated</span>
            </div>
            <div class="health-card-value">130/85 <small>mmHg</small></div>
            <div class="health-card-label">Blood Pressure</div>
            <div class="health-card-date"><i class="bi bi-clock"></i> Updated today</div>
        </div>
        <div class="health-card">
            <div class="health-card-header">
                <div class="health-card-icon"><i class="bi bi-droplet"></i></div>
                <span class="health-status normal">Normal</span>
            </div>
            <div class="health-card-value">98 <small>mg/dL</small></div>
            <div class="health-card-label">Blood Sugar (Fasting)</div>
            <div class="health-card-date"><i class="bi bi-clock"></i> Updated yesterday</div>
        </div>
        <div class="health-card">
            <div class="health-card-header">
                <div class="health-card-icon"><i class="bi bi-calculator"></i></div>
                <span class="health-status warning">Overweight</span>
            </div>
            <div class="health-card-value">26.5 <small>BMI</small></div>
            <div class="health-card-label">Body Mass Index</div>
            <div class="health-card-date"><i class="bi bi-clock"></i> Updated 1 week ago</div>
        </div>
    </div>

    <!-- AI Health Insights -->
    <div class="ai-insights">
        <div class="ai-insights-header">
            <i class="bi bi-robot"></i>
            <div>
                <h3>AI Health Insights</h3>
                <p>Personalized health recommendations based on your records</p>
            </div>
        </div>
        <div class="insights-grid">
            <div class="insight-card">
                <h4><i class="bi bi-exclamation-triangle"></i> Blood Pressure Alert</h4>
                <p>Your blood pressure is slightly elevated. Consider reducing sodium intake and regular exercise. Consult your doctor if it persists.</p>
            </div>
            <div class="insight-card">
                <h4><i class="bi bi-check-circle"></i> Blood Sugar Stable</h4>
                <p>Your fasting blood sugar is within normal range. Keep maintaining your current diet and medication routine.</p>
            </div>
            <div class="insight-card">
                <h4><i class="bi bi-lightbulb"></i> BMI Recommendation</h4>
                <p>Your BMI indicates slight overweight. Aim for 30 minutes of daily exercise and consider a balanced diet plan.</p>
            </div>
        </div>
    </div>

    <!-- Health Charts -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="chart-header">
                <h4 class="chart-title"><i class="bi bi-graph-up"></i> Blood Pressure Trend</h4>
                <div class="chart-period">
                    <button>1W</button>
                    <button class="active">1M</button>
                    <button>3M</button>
                    <button>1Y</button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="bpChart"></canvas>
            </div>
        </div>
        <div class="chart-card">
            <div class="chart-header">
                <h4 class="chart-title"><i class="bi bi-droplet"></i> Blood Sugar Trend</h4>
                <div class="chart-period">
                    <button>1W</button>
                    <button class="active">1M</button>
                    <button>3M</button>
                    <button>1Y</button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="sugarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Health Records -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-folder2-open"></i> Recent Records</h3>
            <a href="#" class="view-all-btn">View All <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="records-grid">
            <!-- Blood Test Record -->
            <div class="record-card">
                <div class="record-header">
                    <div class="record-type">
                        <div class="record-type-icon blood"><i class="bi bi-droplet-fill"></i></div>
                        <div class="record-info">
                            <h4>Complete Blood Count</h4>
                            <p>Blood Test • Lab Corp</p>
                        </div>
                    </div>
                    <span class="record-date"><i class="bi bi-calendar"></i> Dec 5, 2024</span>
                </div>
                <div class="record-results">
                    <span class="result-tag normal"><i class="bi bi-check-circle"></i> Hemoglobin: Normal</span>
                    <span class="result-tag normal"><i class="bi bi-check-circle"></i> WBC: Normal</span>
                    <span class="result-tag abnormal"><i class="bi bi-exclamation-circle"></i> Cholesterol: High</span>
                </div>
                <div class="record-actions">
                    <button class="btn-view-record"><i class="bi bi-eye"></i> View</button>
                    <button class="btn-download-record"><i class="bi bi-download"></i> Download</button>
                </div>
            </div>

            <!-- Lab Report -->
            <div class="record-card">
                <div class="record-header">
                    <div class="record-type">
                        <div class="record-type-icon lab"><i class="bi bi-clipboard2-pulse"></i></div>
                        <div class="record-info">
                            <h4>Liver Function Test</h4>
                            <p>Lab Report • Aga Khan Hospital</p>
                        </div>
                    </div>
                    <span class="record-date"><i class="bi bi-calendar"></i> Nov 28, 2024</span>
                </div>
                <div class="record-results">
                    <span class="result-tag normal"><i class="bi bi-check-circle"></i> ALT: Normal</span>
                    <span class="result-tag normal"><i class="bi bi-check-circle"></i> AST: Normal</span>
                    <span class="result-tag normal"><i class="bi bi-check-circle"></i> Bilirubin: Normal</span>
                </div>
                <div class="record-actions">
                    <button class="btn-view-record"><i class="bi bi-eye"></i> View</button>
                    <button class="btn-download-record"><i class="bi bi-download"></i> Download</button>
                </div>
            </div>

            <!-- X-Ray -->
            <div class="record-card">
                <div class="record-header">
                    <div class="record-type">
                        <div class="record-type-icon scan"><i class="bi bi-image"></i></div>
                        <div class="record-info">
                            <h4>Chest X-Ray</h4>
                            <p>Imaging • Apollo Diagnostics</p>
                        </div>
                    </div>
                    <span class="record-date"><i class="bi bi-calendar"></i> Nov 15, 2024</span>
                </div>
                <div class="record-results">
                    <span class="result-tag normal"><i class="bi bi-check-circle"></i> No abnormalities detected</span>
                </div>
                <div class="record-actions">
                    <button class="btn-view-record"><i class="bi bi-eye"></i> View</button>
                    <button class="btn-download-record"><i class="bi bi-download"></i> Download</button>
                </div>
            </div>

            <!-- Annual Checkup -->
            <div class="record-card">
                <div class="record-header">
                    <div class="record-type">
                        <div class="record-type-icon checkup"><i class="bi bi-clipboard-check"></i></div>
                        <div class="record-info">
                            <h4>Annual Health Checkup</h4>
                            <p>Full Body • Shifa International Hospital</p>
                        </div>
                    </div>
                    <span class="record-date"><i class="bi bi-calendar"></i> Oct 20, 2024</span>
                </div>
                <div class="record-results">
                    <span class="result-tag normal"><i class="bi bi-check-circle"></i> Overall: Healthy</span>
                    <span class="result-tag warning"><i class="bi bi-exclamation-triangle"></i> Vitamin D: Low</span>
                </div>
                <div class="record-actions">
                    <button class="btn-view-record"><i class="bi bi-eye"></i> View</button>
                    <button class="btn-download-record"><i class="bi bi-download"></i> Download</button>
                </div>
            </div>
        </div>

        <!-- Upload Zone -->
        <div class="upload-zone">
            <i class="bi bi-cloud-arrow-up"></i>
            <h4>Upload Health Records</h4>
            <p>Drop your lab reports, prescriptions, or scan images here (PDF, JPG, PNG)</p>
        </div>
    </div>
</div>

<script>
    // Blood Pressure Chart
    const bpCtx = document.getElementById('bpChart').getContext('2d');
    new Chart(bpCtx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Systolic',
                data: [125, 130, 128, 130],
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Diastolic',
                data: [82, 85, 83, 85],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 60,
                    max: 160
                }
            }
        }
    });

    // Blood Sugar Chart
    const sugarCtx = document.getElementById('sugarChart').getContext('2d');
    new Chart(sugarCtx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Fasting',
                data: [95, 98, 92, 98],
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Post Meal',
                data: [140, 145, 138, 142],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 70,
                    max: 180
                }
            }
        }
    });
</script>

@endsection
