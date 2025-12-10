@extends('layouts.buyer')

@section('title', 'My Medicines - Medi-Ecom')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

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
        --medicine-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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

    /* Medicine Stats */
    .medicine-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: var(--shadow);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-card:nth-child(1) .stat-icon {
        background: rgba(13, 110, 253, 0.15);
        color: var(--primary);
    }

    .stat-card:nth-child(2) .stat-icon {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .stat-card:nth-child(3) .stat-icon {
        background: rgba(255, 193, 7, 0.15);
        color: var(--warning);
    }

    .stat-card:nth-child(4) .stat-icon {
        background: rgba(220, 53, 69, 0.15);
        color: var(--danger);
    }

    .stat-info {
        flex: 1;
    }

    .stat-value {
        font-size: 26px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .stat-label {
        font-size: 13px;
        color: var(--text-muted);
    }

    /* AI Medicine Alert */
    .ai-medicine-alert {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 30px;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .alert-content {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .alert-icon {
        font-size: 48px;
    }

    .alert-text h3 {
        margin: 0 0 5px 0;
        font-size: 20px;
    }

    .alert-text p {
        margin: 0;
        opacity: 0.9;
        font-size: 14px;
    }

    .alert-action {
        padding: 12px 25px;
        background: white;
        color: #667eea;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.3s;
    }

    .alert-action:hover {
        transform: scale(1.05);
    }

    /* Current Medications Section */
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

    /* Medicine Cards */
    .medicine-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
    }

    .medicine-card {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        gap: 15px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .medicine-card:hover {
        border-color: var(--primary);
        background: white;
    }

    .medicine-card.urgent {
        border-left: 4px solid var(--danger);
    }

    .medicine-card.refill-soon {
        border-left: 4px solid var(--warning);
    }

    .medicine-image {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .medicine-image i {
        font-size: 36px;
        color: var(--primary);
    }

    .medicine-details {
        flex: 1;
    }

    .medicine-name {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .medicine-dosage {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .medicine-schedule {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    .schedule-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        color: var(--text-muted);
    }

    .schedule-item i {
        color: var(--primary);
    }

    .medicine-status {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-badge.active {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .status-badge.low-stock {
        background: rgba(255, 193, 7, 0.15);
        color: #b38600;
    }

    .status-badge.expired {
        background: rgba(220, 53, 69, 0.15);
        color: var(--danger);
    }

    .refill-info {
        font-size: 12px;
        color: var(--danger);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .medicine-actions {
        display: flex;
        gap: 8px;
        margin-top: 10px;
    }

    .medicine-actions button {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-reorder {
        background: var(--primary);
        color: white;
        border: none;
    }

    .btn-reorder:hover {
        background: var(--primary-dark);
    }

    .btn-details {
        background: white;
        color: var(--text-dark);
        border: 1px solid #e0e0e0;
    }

    .btn-details:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    /* Medication Schedule */
    .schedule-timeline {
        display: flex;
        gap: 20px;
        overflow-x: auto;
        padding: 10px 0;
    }

    .time-slot {
        min-width: 140px;
        background: var(--bg-light);
        border-radius: 12px;
        padding: 15px;
        text-align: center;
    }

    .time-slot.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .time-label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .time-value {
        font-size: 12px;
        opacity: 0.8;
        margin-bottom: 10px;
    }

    .time-medicines {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .time-medicine {
        font-size: 11px;
        background: rgba(255,255,255,0.2);
        padding: 4px 8px;
        border-radius: 10px;
    }

    .time-slot:not(.active) .time-medicine {
        background: white;
    }

    /* Drug Interactions */
    .interaction-warning {
        background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
        border-radius: 12px;
        padding: 20px;
        border-left: 4px solid var(--danger);
    }

    .interaction-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .interaction-header i {
        font-size: 24px;
        color: var(--danger);
    }

    .interaction-header h4 {
        margin: 0;
        color: var(--danger);
    }

    .interaction-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 10px;
        background: white;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .interaction-drugs {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
    }

    .drug-name {
        background: var(--bg-light);
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 13px;
        font-weight: 500;
    }

    .interaction-type {
        font-size: 12px;
        color: var(--danger);
        font-weight: 500;
    }

    /* Add Medicine Form */
    .add-medicine-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }

    .add-medicine-btn:hover {
        background: var(--primary-dark);
    }

    /* Purchase History */
    .purchase-table {
        width: 100%;
        border-collapse: collapse;
    }

    .purchase-table th,
    .purchase-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
    }

    .purchase-table th {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
    }

    .purchase-table td {
        font-size: 14px;
    }

    .purchase-product {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .purchase-product-img {
        width: 45px;
        height: 45px;
        border-radius: 8px;
        background: var(--bg-light);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .purchase-product-img i {
        font-size: 20px;
        color: var(--primary);
    }

    .purchase-status {
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 500;
    }

    .purchase-status.delivered {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .purchase-status.processing {
        background: rgba(255, 193, 7, 0.15);
        color: #b38600;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .medicine-stats {
            grid-template-columns: repeat(2, 1fr);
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
        .medicine-stats {
            grid-template-columns: 1fr;
        }
        .ai-medicine-alert {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }
        .alert-content {
            flex-direction: column;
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
        <a href="{{ route('buyer.medicines') }}" class="active"><i class="bi bi-capsule"></i><span>My Medicines</span></a>
    </div>

    <div class="nav-section">
        <div class="nav-section-title">Health</div>
        <a href="{{ route('buyer.prescriptions') }}"><i class="bi bi-file-earmark-medical"></i><span>Prescriptions</span></a>
        <a href="{{ route('buyer.health-records') }}"><i class="bi bi-clipboard2-pulse"></i><span>Health Records</span></a>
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
        <input type="text" placeholder="Check drug interactions...">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>My Medicines</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>My Medicines</span>
            </div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="topbar-icon">
            <i class="bi bi-bell"></i>
            <span class="badge">5</span>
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
        <h2>💊 My Medicines</h2>
        <button class="add-medicine-btn">
            <i class="bi bi-plus-lg"></i> Add Medicine
        </button>
    </div>

    <!-- Medicine Stats -->
    <div class="medicine-stats">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-capsule"></i></div>
            <div class="stat-info">
                <span class="stat-value">12</span>
                <span class="stat-label">Active Medicines</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-info">
                <span class="stat-value">8</span>
                <span class="stat-label">Doses Today</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
            <div class="stat-info">
                <span class="stat-value">3</span>
                <span class="stat-label">Need Refill</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-info">
                <span class="stat-value">1</span>
                <span class="stat-label">Expiring Soon</span>
            </div>
        </div>
    </div>

    <!-- AI Medicine Alert -->
    <div class="ai-medicine-alert">
        <div class="alert-content">
            <div class="alert-icon">🤖</div>
            <div class="alert-text">
                <h3>AI Refill Reminder</h3>
                <p>3 medicines are running low and need to be refilled within the next week. Order now to avoid missing doses.</p>
            </div>
        </div>
        <button class="alert-action">Reorder All</button>
    </div>

    <!-- Today's Medication Schedule -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-calendar-day"></i> Today's Schedule</h3>
            <a href="#" class="view-all-btn">View Full Schedule <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="schedule-timeline">
            <div class="time-slot">
                <div class="time-label">Morning</div>
                <div class="time-value">7:00 AM</div>
                <div class="time-medicines">
                    <span class="time-medicine">Metformin</span>
                    <span class="time-medicine">Vitamin D3</span>
                </div>
            </div>
            <div class="time-slot active">
                <div class="time-label">Afternoon</div>
                <div class="time-value">1:00 PM</div>
                <div class="time-medicines">
                    <span class="time-medicine">Omeprazole</span>
                </div>
            </div>
            <div class="time-slot">
                <div class="time-label">Evening</div>
                <div class="time-value">7:00 PM</div>
                <div class="time-medicines">
                    <span class="time-medicine">Metformin</span>
                    <span class="time-medicine">Amlodipine</span>
                </div>
            </div>
            <div class="time-slot">
                <div class="time-label">Night</div>
                <div class="time-value">10:00 PM</div>
                <div class="time-medicines">
                    <span class="time-medicine">Atorvastatin</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Medications -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-capsule"></i> Current Medications</h3>
            <a href="#" class="view-all-btn">View All <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="medicine-grid">
            <!-- Medicine 1 -->
            <div class="medicine-card urgent">
                <div class="medicine-image">
                    <i class="bi bi-capsule-pill"></i>
                </div>
                <div class="medicine-details">
                    <div class="medicine-name">Metformin 500mg</div>
                    <div class="medicine-dosage">Take 1 tablet twice daily after meals</div>
                    <div class="medicine-schedule">
                        <span class="schedule-item"><i class="bi bi-sunrise"></i> Morning</span>
                        <span class="schedule-item"><i class="bi bi-sunset"></i> Evening</span>
                    </div>
                    <div class="medicine-status">
                        <span class="status-badge active">Active</span>
                        <span class="refill-info"><i class="bi bi-exclamation-circle"></i> 5 pills left</span>
                    </div>
                    <div class="medicine-actions">
                        <button class="btn-reorder"><i class="bi bi-arrow-repeat"></i> Reorder</button>
                        <button class="btn-details">Details</button>
                    </div>
                </div>
            </div>

            <!-- Medicine 2 -->
            <div class="medicine-card refill-soon">
                <div class="medicine-image">
                    <i class="bi bi-capsule"></i>
                </div>
                <div class="medicine-details">
                    <div class="medicine-name">Amlodipine 5mg</div>
                    <div class="medicine-dosage">Take 1 tablet once daily</div>
                    <div class="medicine-schedule">
                        <span class="schedule-item"><i class="bi bi-sunset"></i> Evening</span>
                    </div>
                    <div class="medicine-status">
                        <span class="status-badge active">Active</span>
                        <span class="refill-info"><i class="bi bi-clock"></i> Refill in 7 days</span>
                    </div>
                    <div class="medicine-actions">
                        <button class="btn-reorder"><i class="bi bi-arrow-repeat"></i> Reorder</button>
                        <button class="btn-details">Details</button>
                    </div>
                </div>
            </div>

            <!-- Medicine 3 -->
            <div class="medicine-card">
                <div class="medicine-image">
                    <i class="bi bi-prescription2"></i>
                </div>
                <div class="medicine-details">
                    <div class="medicine-name">Atorvastatin 20mg</div>
                    <div class="medicine-dosage">Take 1 tablet at bedtime</div>
                    <div class="medicine-schedule">
                        <span class="schedule-item"><i class="bi bi-moon"></i> Night</span>
                    </div>
                    <div class="medicine-status">
                        <span class="status-badge active">Active</span>
                    </div>
                    <div class="medicine-actions">
                        <button class="btn-reorder"><i class="bi bi-arrow-repeat"></i> Reorder</button>
                        <button class="btn-details">Details</button>
                    </div>
                </div>
            </div>

            <!-- Medicine 4 -->
            <div class="medicine-card">
                <div class="medicine-image">
                    <i class="bi bi-droplet"></i>
                </div>
                <div class="medicine-details">
                    <div class="medicine-name">Vitamin D3 1000IU</div>
                    <div class="medicine-dosage">Take 1 capsule daily with food</div>
                    <div class="medicine-schedule">
                        <span class="schedule-item"><i class="bi bi-sunrise"></i> Morning</span>
                    </div>
                    <div class="medicine-status">
                        <span class="status-badge active">Active</span>
                    </div>
                    <div class="medicine-actions">
                        <button class="btn-reorder"><i class="bi bi-arrow-repeat"></i> Reorder</button>
                        <button class="btn-details">Details</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Drug Interaction Warning -->
    <div class="section-card">
        <div class="interaction-warning">
            <div class="interaction-header">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <h4>AI Drug Interaction Alert</h4>
            </div>
            <div class="interaction-item">
                <div class="interaction-drugs">
                    <span class="drug-name">Metformin</span>
                    <i class="bi bi-arrow-left-right"></i>
                    <span class="drug-name">Alcohol</span>
                </div>
                <span class="interaction-type">Moderate Risk - Avoid alcohol while taking Metformin</span>
            </div>
            <div class="interaction-item">
                <div class="interaction-drugs">
                    <span class="drug-name">Atorvastatin</span>
                    <i class="bi bi-arrow-left-right"></i>
                    <span class="drug-name">Grapefruit</span>
                </div>
                <span class="interaction-type">Minor Risk - Limit grapefruit consumption</span>
            </div>
        </div>
    </div>

    <!-- Purchase History -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-clock-history"></i> Recent Purchases</h3>
            <a href="{{ route('buyer.orders') }}" class="view-all-btn">View All Orders <i class="bi bi-chevron-right"></i></a>
        </div>
        <table class="purchase-table">
            <thead>
                <tr>
                    <th>Medicine</th>
                    <th>Quantity</th>
                    <th>Date</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="purchase-product">
                            <div class="purchase-product-img"><i class="bi bi-capsule"></i></div>
                            <span>Metformin 500mg</span>
                        </div>
                    </td>
                    <td>60 tablets</td>
                    <td>Dec 5, 2024</td>
                    <td>৳425</td>
                    <td><span class="purchase-status delivered">Delivered</span></td>
                </tr>
                <tr>
                    <td>
                        <div class="purchase-product">
                            <div class="purchase-product-img"><i class="bi bi-capsule"></i></div>
                            <span>Amlodipine 5mg</span>
                        </div>
                    </td>
                    <td>30 tablets</td>
                    <td>Dec 3, 2024</td>
                    <td>৳280</td>
                    <td><span class="purchase-status delivered">Delivered</span></td>
                </tr>
                <tr>
                    <td>
                        <div class="purchase-product">
                            <div class="purchase-product-img"><i class="bi bi-droplet"></i></div>
                            <span>Vitamin D3 1000IU</span>
                        </div>
                    </td>
                    <td>90 capsules</td>
                    <td>Nov 28, 2024</td>
                    <td>৳650</td>
                    <td><span class="purchase-status delivered">Delivered</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
