@extends('layouts.buyer')

@section('title', 'Medicine Reminders - Medi-Ecom')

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

    /* Stats Cards */
    .stats-grid {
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
        transition: transform 0.3s;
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

    /* Today's Reminders */
    .today-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 30px;
        color: white;
    }

    .today-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .today-header h3 {
        margin: 0;
        font-size: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .today-date {
        font-size: 14px;
        opacity: 0.9;
    }

    .timeline {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding: 10px 0;
    }

    .time-block {
        min-width: 200px;
        background: rgba(255,255,255,0.15);
        border-radius: 12px;
        padding: 15px;
        transition: all 0.3s;
    }

    .time-block.active {
        background: white;
        color: var(--text-dark);
    }

    .time-block.completed {
        opacity: 0.6;
    }

    .time-block-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .time-label {
        font-size: 13px;
        font-weight: 600;
    }

    .time-value {
        font-size: 12px;
        opacity: 0.8;
    }

    .time-block.active .time-value {
        color: var(--text-muted);
    }

    .time-medicines {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .time-medicine-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        background: rgba(255,255,255,0.2);
        border-radius: 8px;
        font-size: 13px;
    }

    .time-block.active .time-medicine-item {
        background: var(--bg-light);
    }

    .medicine-check {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid currentColor;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .medicine-check.checked {
        background: var(--success);
        border-color: var(--success);
        color: white;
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

    /* Reminder Cards */
    .reminders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
    }

    .reminder-card {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s;
        border-left: 4px solid var(--primary);
    }

    .reminder-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow);
    }

    .reminder-card.morning { border-left-color: #ffc107; }
    .reminder-card.afternoon { border-left-color: #0dcaf0; }
    .reminder-card.evening { border-left-color: #fd7e14; }
    .reminder-card.night { border-left-color: #6f42c1; }

    .reminder-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .reminder-medicine {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .medicine-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--primary);
    }

    .medicine-info h4 {
        margin: 0 0 3px 0;
        font-size: 15px;
        color: var(--text-dark);
    }

    .medicine-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .reminder-toggle {
        position: relative;
        width: 50px;
        height: 26px;
    }

    .reminder-toggle input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 26px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
    }

    .reminder-toggle input:checked + .toggle-slider {
        background-color: var(--success);
    }

    .reminder-toggle input:checked + .toggle-slider:before {
        transform: translateX(24px);
    }

    .reminder-schedule {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .schedule-tag {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        background: white;
        border-radius: 15px;
        font-size: 12px;
        color: var(--text-dark);
    }

    .schedule-tag i {
        color: var(--primary);
    }

    .reminder-days {
        display: flex;
        gap: 5px;
        margin-bottom: 15px;
    }

    .day-badge {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 600;
        background: white;
        color: var(--text-muted);
    }

    .day-badge.active {
        background: var(--primary);
        color: white;
    }

    .reminder-actions {
        display: flex;
        gap: 10px;
    }

    .reminder-actions button {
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

    .btn-edit {
        background: var(--primary);
        color: white;
        border: none;
    }

    .btn-edit:hover {
        background: var(--primary-dark);
    }

    .btn-delete {
        background: white;
        color: var(--danger);
        border: 1px solid var(--danger);
    }

    .btn-delete:hover {
        background: var(--danger);
        color: white;
    }

    /* Refill Reminders */
    .refill-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
    }

    .refill-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
        border-left: 4px solid var(--warning);
    }

    .refill-card.urgent {
        border-left-color: var(--danger);
        background: #fff5f5;
    }

    .refill-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: var(--warning);
    }

    .refill-card.urgent .refill-icon {
        color: var(--danger);
    }

    .refill-info {
        flex: 1;
    }

    .refill-info h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .refill-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .refill-btn {
        padding: 8px 15px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .refill-btn:hover {
        background: var(--primary-dark);
    }

    /* AI Suggestions */
    .ai-suggestions {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 30px;
        color: white;
    }

    .ai-suggestions h3 {
        margin: 0 0 15px 0;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .suggestion-items {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
    }

    .suggestion-item {
        background: rgba(255,255,255,0.15);
        border-radius: 10px;
        padding: 15px;
        display: flex;
        gap: 12px;
    }

    .suggestion-item i {
        font-size: 24px;
    }

    .suggestion-item h5 {
        margin: 0 0 5px 0;
        font-size: 14px;
    }

    .suggestion-item p {
        margin: 0;
        font-size: 12px;
        opacity: 0.9;
    }

    /* Notification Settings */
    .notification-settings {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 15px;
    }

    .notification-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
    }

    .notification-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .notification-info i {
        font-size: 24px;
        color: var(--primary);
    }

    .notification-info h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .notification-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .stats-grid {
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
        .stats-grid {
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
        <a href="{{ route('buyer.health-records') }}"><i class="bi bi-clipboard2-pulse"></i><span>Health Records</span></a>
        <a href="{{ route('buyer.reminders') }}" class="active"><i class="bi bi-calendar-check"></i><span>Reminders</span></a>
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
        <input type="text" placeholder="Set reminder for...">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>Reminders</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Reminders</span>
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
        <h2>⏰ Medicine Reminders</h2>
        <button class="btn-add">
            <i class="bi bi-plus-lg"></i> Add Reminder
        </button>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-alarm"></i></div>
            <div class="stat-info">
                <span class="stat-value">12</span>
                <span class="stat-label">Active Reminders</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-info">
                <span class="stat-value">6/8</span>
                <span class="stat-label">Today's Doses Taken</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-graph-up"></i></div>
            <div class="stat-info">
                <span class="stat-value">92%</span>
                <span class="stat-label">Weekly Adherence</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-info">
                <span class="stat-value">3</span>
                <span class="stat-label">Refill Alerts</span>
            </div>
        </div>
    </div>

    <!-- Today's Schedule -->
    <div class="today-section">
        <div class="today-header">
            <h3><i class="bi bi-calendar-day"></i> Today's Schedule</h3>
            <span class="today-date">Monday, December 9, 2024</span>
        </div>
        <div class="timeline">
            <div class="time-block completed">
                <div class="time-block-header">
                    <span class="time-label">🌅 Morning</span>
                    <span class="time-value">7:00 AM</span>
                </div>
                <div class="time-medicines">
                    <div class="time-medicine-item">
                        <span class="medicine-check checked"><i class="bi bi-check"></i></span>
                        Metformin 500mg
                    </div>
                    <div class="time-medicine-item">
                        <span class="medicine-check checked"><i class="bi bi-check"></i></span>
                        Vitamin D3
                    </div>
                </div>
            </div>
            <div class="time-block active">
                <div class="time-block-header">
                    <span class="time-label">☀️ Afternoon</span>
                    <span class="time-value">1:00 PM</span>
                </div>
                <div class="time-medicines">
                    <div class="time-medicine-item">
                        <span class="medicine-check"></span>
                        Omeprazole 20mg
                    </div>
                </div>
            </div>
            <div class="time-block">
                <div class="time-block-header">
                    <span class="time-label">🌆 Evening</span>
                    <span class="time-value">7:00 PM</span>
                </div>
                <div class="time-medicines">
                    <div class="time-medicine-item">
                        <span class="medicine-check"></span>
                        Metformin 500mg
                    </div>
                    <div class="time-medicine-item">
                        <span class="medicine-check"></span>
                        Amlodipine 5mg
                    </div>
                </div>
            </div>
            <div class="time-block">
                <div class="time-block-header">
                    <span class="time-label">🌙 Night</span>
                    <span class="time-value">10:00 PM</span>
                </div>
                <div class="time-medicines">
                    <div class="time-medicine-item">
                        <span class="medicine-check"></span>
                        Atorvastatin 20mg
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Suggestions -->
    <div class="ai-suggestions">
        <h3><i class="bi bi-robot"></i> AI Smart Suggestions</h3>
        <div class="suggestion-items">
            <div class="suggestion-item">
                <i class="bi bi-lightbulb"></i>
                <div>
                    <h5>Optimal Timing</h5>
                    <p>Take Vitamin D3 with breakfast for better absorption</p>
                </div>
            </div>
            <div class="suggestion-item">
                <i class="bi bi-water"></i>
                <div>
                    <h5>Stay Hydrated</h5>
                    <p>Drink water 30 mins before taking Metformin</p>
                </div>
            </div>
            <div class="suggestion-item">
                <i class="bi bi-moon"></i>
                <div>
                    <h5>Sleep Quality</h5>
                    <p>Take Atorvastatin at same time each night for best results</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Reminders -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-bell"></i> Active Reminders</h3>
        </div>
        <div class="reminders-grid">
            <!-- Reminder 1 -->
            <div class="reminder-card morning">
                <div class="reminder-header">
                    <div class="reminder-medicine">
                        <div class="medicine-icon"><i class="bi bi-capsule"></i></div>
                        <div class="medicine-info">
                            <h4>Metformin 500mg</h4>
                            <p>Take 1 tablet with meal</p>
                        </div>
                    </div>
                    <label class="reminder-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="reminder-schedule">
                    <span class="schedule-tag"><i class="bi bi-sunrise"></i> 7:00 AM</span>
                    <span class="schedule-tag"><i class="bi bi-sunset"></i> 7:00 PM</span>
                </div>
                <div class="reminder-days">
                    <span class="day-badge active">S</span>
                    <span class="day-badge active">M</span>
                    <span class="day-badge active">T</span>
                    <span class="day-badge active">W</span>
                    <span class="day-badge active">T</span>
                    <span class="day-badge active">F</span>
                    <span class="day-badge active">S</span>
                </div>
                <div class="reminder-actions">
                    <button class="btn-edit"><i class="bi bi-pencil"></i> Edit</button>
                    <button class="btn-delete"><i class="bi bi-trash"></i> Delete</button>
                </div>
            </div>

            <!-- Reminder 2 -->
            <div class="reminder-card afternoon">
                <div class="reminder-header">
                    <div class="reminder-medicine">
                        <div class="medicine-icon"><i class="bi bi-capsule-pill"></i></div>
                        <div class="medicine-info">
                            <h4>Omeprazole 20mg</h4>
                            <p>Take 1 capsule before lunch</p>
                        </div>
                    </div>
                    <label class="reminder-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="reminder-schedule">
                    <span class="schedule-tag"><i class="bi bi-sun"></i> 1:00 PM</span>
                </div>
                <div class="reminder-days">
                    <span class="day-badge active">S</span>
                    <span class="day-badge active">M</span>
                    <span class="day-badge active">T</span>
                    <span class="day-badge active">W</span>
                    <span class="day-badge active">T</span>
                    <span class="day-badge active">F</span>
                    <span class="day-badge active">S</span>
                </div>
                <div class="reminder-actions">
                    <button class="btn-edit"><i class="bi bi-pencil"></i> Edit</button>
                    <button class="btn-delete"><i class="bi bi-trash"></i> Delete</button>
                </div>
            </div>

            <!-- Reminder 3 -->
            <div class="reminder-card night">
                <div class="reminder-header">
                    <div class="reminder-medicine">
                        <div class="medicine-icon"><i class="bi bi-prescription2"></i></div>
                        <div class="medicine-info">
                            <h4>Atorvastatin 20mg</h4>
                            <p>Take 1 tablet at bedtime</p>
                        </div>
                    </div>
                    <label class="reminder-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="reminder-schedule">
                    <span class="schedule-tag"><i class="bi bi-moon"></i> 10:00 PM</span>
                </div>
                <div class="reminder-days">
                    <span class="day-badge active">S</span>
                    <span class="day-badge active">M</span>
                    <span class="day-badge active">T</span>
                    <span class="day-badge active">W</span>
                    <span class="day-badge active">T</span>
                    <span class="day-badge active">F</span>
                    <span class="day-badge active">S</span>
                </div>
                <div class="reminder-actions">
                    <button class="btn-edit"><i class="bi bi-pencil"></i> Edit</button>
                    <button class="btn-delete"><i class="bi bi-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Refill Reminders -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-arrow-repeat"></i> Refill Reminders</h3>
        </div>
        <div class="refill-grid">
            <div class="refill-card urgent">
                <div class="refill-icon"><i class="bi bi-exclamation-circle-fill"></i></div>
                <div class="refill-info">
                    <h5>Metformin 500mg</h5>
                    <p>Only 5 tablets left • Refill urgently</p>
                </div>
                <button class="refill-btn">Order Now</button>
            </div>
            <div class="refill-card">
                <div class="refill-icon"><i class="bi bi-clock-history"></i></div>
                <div class="refill-info">
                    <h5>Amlodipine 5mg</h5>
                    <p>12 tablets left • Refill in 7 days</p>
                </div>
                <button class="refill-btn">Order</button>
            </div>
            <div class="refill-card">
                <div class="refill-icon"><i class="bi bi-clock-history"></i></div>
                <div class="refill-info">
                    <h5>Vitamin D3 1000IU</h5>
                    <p>20 capsules left • Refill in 10 days</p>
                </div>
                <button class="refill-btn">Order</button>
            </div>
        </div>
    </div>

    <!-- Notification Settings -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-gear"></i> Notification Settings</h3>
        </div>
        <div class="notification-settings">
            <div class="notification-item">
                <div class="notification-info">
                    <i class="bi bi-phone-vibrate"></i>
                    <div>
                        <h5>Push Notifications</h5>
                        <p>Get alerts on your phone</p>
                    </div>
                </div>
                <label class="reminder-toggle">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <div class="notification-item">
                <div class="notification-info">
                    <i class="bi bi-envelope"></i>
                    <div>
                        <h5>Email Reminders</h5>
                        <p>Daily summary via email</p>
                    </div>
                </div>
                <label class="reminder-toggle">
                    <input type="checkbox">
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <div class="notification-item">
                <div class="notification-info">
                    <i class="bi bi-chat-dots"></i>
                    <div>
                        <h5>SMS Alerts</h5>
                        <p>Critical reminders via SMS</p>
                    </div>
                </div>
                <label class="reminder-toggle">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <div class="notification-item">
                <div class="notification-info">
                    <i class="bi bi-volume-up"></i>
                    <div>
                        <h5>Sound Alerts</h5>
                        <p>Audible reminder sounds</p>
                    </div>
                </div>
                <label class="reminder-toggle">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>
        </div>
    </div>
</div>

@endsection
