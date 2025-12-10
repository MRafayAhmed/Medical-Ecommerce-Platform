@extends('layouts.buyer')

@section('title', 'My Orders - Medi-Ecom')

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

    .topbar-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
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

    /* PAGE HEADER */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .page-header p {
        margin: 5px 0 0;
        color: var(--text-muted);
        font-size: 14px;
    }

    /* ORDER STATS */
    .order-stats {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 20px;
        text-align: center;
        box-shadow: var(--shadow);
        cursor: pointer;
        transition: all 0.3s ease;
        border-bottom: 3px solid transparent;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-hover);
    }

    .stat-card.active { border-bottom-color: var(--primary); background: rgba(13, 110, 253, 0.05); }
    .stat-card.processing { border-bottom-color: var(--info); }
    .stat-card.shipped { border-bottom-color: var(--warning); }
    .stat-card.delivered { border-bottom-color: var(--success); }
    .stat-card.cancelled { border-bottom-color: var(--danger); }

    .stat-card .icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 20px;
    }

    .stat-card.active .icon { background: rgba(13, 110, 253, 0.1); color: var(--primary); }
    .stat-card.processing .icon { background: rgba(13, 202, 240, 0.1); color: var(--info); }
    .stat-card.shipped .icon { background: rgba(255, 193, 7, 0.1); color: var(--warning); }
    .stat-card.delivered .icon { background: rgba(25, 135, 84, 0.1); color: var(--success); }
    .stat-card.cancelled .icon { background: rgba(220, 53, 69, 0.1); color: var(--danger); }

    .stat-card h3 {
        font-size: 26px;
        margin: 0;
        color: var(--text-dark);
    }

    .stat-card span {
        font-size: 12px;
        color: var(--text-muted);
    }

    /* FILTERS & SEARCH */
    .filters-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: var(--shadow);
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 8px 16px;
        border: 1px solid #ddd;
        background: white;
        border-radius: 20px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .search-box {
        display: flex;
        align-items: center;
        background: var(--bg-light);
        border-radius: 25px;
        padding: 8px 15px;
        gap: 10px;
    }

    .search-box input {
        border: none;
        background: transparent;
        outline: none;
        width: 220px;
        font-size: 14px;
    }

    .date-filter {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .date-filter input {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 13px;
    }

    /* ORDERS LIST */
    .orders-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .order-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .order-card:hover {
        box-shadow: var(--shadow-hover);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background: var(--bg-light);
        border-bottom: 1px solid #eee;
    }

    .order-header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .order-id {
        font-weight: 700;
        color: var(--text-dark);
    }

    .order-date {
        font-size: 13px;
        color: var(--text-muted);
    }

    .order-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .order-status.processing { background: rgba(13, 202, 240, 0.15); color: #0aa2c0; }
    .order-status.shipped { background: rgba(255, 193, 7, 0.15); color: #997404; }
    .order-status.delivered { background: rgba(25, 135, 84, 0.15); color: var(--success); }
    .order-status.cancelled { background: rgba(220, 53, 69, 0.15); color: var(--danger); }
    .order-status.pending { background: rgba(108, 117, 125, 0.15); color: var(--secondary); }

    .order-body {
        padding: 20px;
    }

    .order-items {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .order-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
    }

    .order-item-image {
        width: 70px;
        height: 70px;
        background: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
    }

    .order-item-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .order-item-details {
        flex: 1;
    }

    .order-item-details h4 {
        margin: 0 0 5px;
        font-size: 15px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .order-item-details p {
        margin: 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .order-item-details .prescription-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: var(--ai-gradient);
        color: white;
        font-size: 10px;
        padding: 2px 8px;
        border-radius: 10px;
        margin-top: 5px;
    }

    .order-item-qty {
        text-align: center;
        padding: 0 20px;
    }

    .order-item-qty span {
        display: block;
        font-size: 12px;
        color: var(--text-muted);
    }

    .order-item-qty strong {
        font-size: 16px;
        color: var(--text-dark);
    }

    .order-item-price {
        text-align: right;
        min-width: 100px;
    }

    .order-item-price .price {
        font-size: 16px;
        font-weight: 700;
        color: var(--primary);
    }

    .order-item-price .original {
        font-size: 12px;
        color: var(--text-muted);
        text-decoration: line-through;
    }

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        border-top: 1px solid #eee;
        background: #fafafa;
    }

    .order-summary {
        display: flex;
        align-items: center;
        gap: 30px;
    }

    .order-summary-item {
        text-align: center;
    }

    .order-summary-item span {
        display: block;
        font-size: 11px;
        color: var(--text-muted);
        text-transform: uppercase;
    }

    .order-summary-item strong {
        font-size: 16px;
        color: var(--text-dark);
    }

    .order-actions {
        display: flex;
        gap: 10px;
    }

    .btn-action {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-action.primary {
        background: var(--primary);
        color: white;
        border: none;
    }

    .btn-action.primary:hover {
        background: var(--primary-dark);
    }

    .btn-action.outline {
        background: white;
        color: var(--text-dark);
        border: 1px solid #ddd;
    }

    .btn-action.outline:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .btn-action.danger {
        background: white;
        color: var(--danger);
        border: 1px solid var(--danger);
    }

    .btn-action.danger:hover {
        background: var(--danger);
        color: white;
    }

    /* TRACKING TIMELINE */
    .tracking-section {
        margin-top: 15px;
        padding: 15px;
        background: white;
        border-radius: 10px;
        border: 1px dashed #ddd;
    }

    .tracking-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--text-dark);
    }

    .tracking-timeline {
        display: flex;
        justify-content: space-between;
        position: relative;
    }

    .tracking-timeline::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 30px;
        right: 30px;
        height: 3px;
        background: #eee;
    }

    .tracking-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .tracking-step .icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .tracking-step.completed .icon {
        background: var(--success);
        color: white;
    }

    .tracking-step.current .icon {
        background: var(--primary);
        color: white;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
        100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
    }

    .tracking-step span {
        font-size: 11px;
        color: var(--text-muted);
        text-align: center;
    }

    .tracking-step.completed span,
    .tracking-step.current span {
        color: var(--text-dark);
        font-weight: 500;
    }

    /* PRESCRIPTION ORDERS BADGE */
    .prescription-order-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
    }

    /* REORDER SECTION */
    .reorder-suggestion {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: var(--border-radius);
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .reorder-suggestion h4 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .reorder-suggestion p {
        margin: 0;
        font-size: 13px;
        opacity: 0.9;
    }

    .btn-reorder {
        padding: 10px 20px;
        background: white;
        color: #667eea;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-reorder:hover {
        transform: scale(1.05);
    }

    /* PAGINATION */
    .pagination-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 25px;
        padding: 15px 20px;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
    }

    .pagination-info {
        font-size: 14px;
        color: var(--text-muted);
    }

    .pagination-buttons {
        display: flex;
        gap: 5px;
    }

    .page-btn {
        width: 36px;
        height: 36px;
        border: 1px solid #ddd;
        background: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .page-btn:hover,
    .page-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
    }

    .empty-state i {
        font-size: 60px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        margin: 0 0 10px;
        color: var(--text-dark);
    }

    .empty-state p {
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .order-stats { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 992px) {
        .sidebar { width: 80px; padding: 15px 10px; }
        .sidebar .logo { font-size: 18px; padding: 10px; }
        .sidebar .nav-section-title { display: none; }
        .sidebar a span { display: none; }
        .sidebar a { justify-content: center; padding: 12px; }
        .topbar { left: 80px; }
        .main-content { margin-left: 80px; }
        .order-stats { grid-template-columns: repeat(2, 1fr); }
        .filters-section { flex-direction: column; align-items: stretch; }
    }

    @media (max-width: 768px) {
        .order-stats { grid-template-columns: 1fr; }
        .order-header { flex-direction: column; gap: 10px; align-items: flex-start; }
        .order-item { flex-direction: column; text-align: center; }
        .order-item-qty, .order-item-price { text-align: center; padding: 10px 0; }
        .order-footer { flex-direction: column; gap: 15px; }
        .order-summary { flex-wrap: wrap; justify-content: center; }
        .tracking-timeline { flex-wrap: wrap; gap: 15px; }
        .tracking-timeline::before { display: none; }
    }
</style>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">🩺 Medi-Ecom</div>
    
    <div class="nav-section">
        <div class="nav-section-title">Main</div>
        <a href="{{ route('buyer.dashboard') }}"><i class="bi bi-house-door"></i><span>Dashboard</span></a>
        <a href="{{ route('buyer.orders') }}" class="active"><i class="bi bi-bag-check"></i><span>My Orders</span></a>
        <a href="{{ route('buyer.cart') }}"><i class="bi bi-cart3"></i><span>Cart</span></a>
        <a href="{{ route('buyer.wishlist') }}"><i class="bi bi-heart"></i><span>Wishlist</span></a>
        <a href="{{ route('buyer.medicines') }}"><i class="bi bi-capsule"></i><span>My Medicines</span></a>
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
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>My Orders</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>My Orders</span>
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
            <span class="badge">3</span>
        </a>
        <div class="topbar-profile">
            <img src="https://i.pravatar.cc/40?img=3" alt="Profile">
            <span>John Doe</span>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>My Orders</h2>
            <p>Track and manage all your medicine orders</p>
        </div>
        <a href="#" class="btn-action primary">
            <i class="bi bi-plus-circle"></i> New Order
        </a>
    </div>

    <!-- AI Reorder Suggestion -->
    <div class="reorder-suggestion">
        <div>
            <h4><i class="bi bi-robot"></i> AI Reorder Suggestion</h4>
            <p>Based on your purchase history, it's time to reorder your BP tablets and Metformin.</p>
        </div>
        <button class="btn-reorder"><i class="bi bi-arrow-repeat"></i> Quick Reorder</button>
    </div>

    <!-- Order Stats -->
    <div class="order-stats">
        <div class="stat-card active">
            <div class="icon"><i class="bi bi-bag"></i></div>
            <h3>30</h3>
            <span>All Orders</span>
        </div>
        <div class="stat-card processing">
            <div class="icon"><i class="bi bi-hourglass-split"></i></div>
            <h3>3</h3>
            <span>Processing</span>
        </div>
        <div class="stat-card shipped">
            <div class="icon"><i class="bi bi-truck"></i></div>
            <h3>2</h3>
            <span>Shipped</span>
        </div>
        <div class="stat-card delivered">
            <div class="icon"><i class="bi bi-check-circle"></i></div>
            <h3>24</h3>
            <span>Delivered</span>
        </div>
        <div class="stat-card cancelled">
            <div class="icon"><i class="bi bi-x-circle"></i></div>
            <h3>1</h3>
            <span>Cancelled</span>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="filters-section">
        <div class="filter-group">
            <button class="filter-btn active">All Orders</button>
            <button class="filter-btn">Processing</button>
            <button class="filter-btn">Shipped</button>
            <button class="filter-btn">Delivered</button>
            <button class="filter-btn">Cancelled</button>
            <button class="filter-btn">
                <i class="bi bi-prescription2"></i> Prescription Orders
            </button>
        </div>
        <div class="filter-group">
            <div class="date-filter">
                <input type="date" placeholder="From">
                <span>to</span>
                <input type="date" placeholder="To">
            </div>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search by Order ID, Medicine...">
            </div>
        </div>
    </div>

    <!-- Orders List -->
    <div class="orders-container">

        <!-- Order 1 - Shipped with Tracking -->
        <div class="order-card">
            <div class="order-header">
                <div class="order-header-left">
                    <span class="order-id">Order #MED-2024-12345</span>
                    <span class="order-date"><i class="bi bi-calendar3"></i> Dec 7, 2024</span>
                    <span class="prescription-order-badge"><i class="bi bi-prescription2"></i> Prescription Order</span>
                </div>
                <span class="order-status shipped">Shipped</span>
            </div>
            <div class="order-body">
                <div class="order-items">
                    <div class="order-item">
                        <div class="order-item-image">
                            <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" alt="Medicine">
                        </div>
                        <div class="order-item-details">
                            <h4>Amlodipine 5mg Tablets</h4>
                            <p>For Blood Pressure | Strip of 30 tablets</p>
                            <span class="prescription-tag"><i class="bi bi-shield-check"></i> Prescription Verified</span>
                        </div>
                        <div class="order-item-qty">
                            <span>Qty</span>
                            <strong>2</strong>
                        </div>
                        <div class="order-item-price">
                            <span class="original">Rs. 4,170</span>
                            <span class="price">Rs. 3,475</span>
                        </div>
                    </div>
                    <div class="order-item">
                        <div class="order-item-image">
                            <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" alt="Medicine">
                        </div>
                        <div class="order-item-details">
                            <h4>Metformin 500mg</h4>
                            <p>For Diabetes | Strip of 30 tablets</p>
                            <span class="prescription-tag"><i class="bi bi-shield-check"></i> Prescription Verified</span>
                        </div>
                        <div class="order-item-qty">
                            <span>Qty</span>
                            <strong>1</strong>
                        </div>
                        <div class="order-item-price">
                            <span class="price">Rs. 2,500</span>
                        </div>
                    </div>
                </div>

                <!-- Tracking Timeline -->
                <div class="tracking-section">
                    <div class="tracking-title">
                        <i class="bi bi-geo-alt"></i> Track Shipment
                    </div>
                    <div class="tracking-timeline">
                        <div class="tracking-step completed">
                            <div class="icon"><i class="bi bi-check"></i></div>
                            <span>Order Placed<br>Dec 7</span>
                        </div>
                        <div class="tracking-step completed">
                            <div class="icon"><i class="bi bi-check"></i></div>
                            <span>Confirmed<br>Dec 7</span>
                        </div>
                        <div class="tracking-step completed">
                            <div class="icon"><i class="bi bi-check"></i></div>
                            <span>Packed<br>Dec 8</span>
                        </div>
                        <div class="tracking-step current">
                            <div class="icon"><i class="bi bi-truck"></i></div>
                            <span>Shipped<br>Dec 9</span>
                        </div>
                        <div class="tracking-step">
                            <div class="icon"><i class="bi bi-house"></i></div>
                            <span>Delivered<br>Expected Dec 11</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-footer">
                <div class="order-summary">
                    <div class="order-summary-item">
                        <span>Items</span>
                        <strong>3</strong>
                    </div>
                    <div class="order-summary-item">
                        <span>Subtotal</span>
                        <strong>Rs. 9,450</strong>
                    </div>
                    <div class="order-summary-item">
                        <span>Discount</span>
                        <strong style="color: var(--success);">-Rs. 1,390</strong>
                    </div>
                    <div class="order-summary-item">
                        <span>Total</span>
                        <strong style="color: var(--primary);">Rs. 8,060</strong>
                    </div>
                </div>
                <div class="order-actions">
                    <a href="#" class="btn-action primary"><i class="bi bi-geo-alt"></i> Track Order</a>
                    <a href="#" class="btn-action outline"><i class="bi bi-file-text"></i> Invoice</a>
                    <a href="#" class="btn-action outline"><i class="bi bi-headset"></i> Support</a>
                </div>
            </div>
        </div>

        <!-- Order 2 - Processing -->
        <div class="order-card">
            <div class="order-header">
                <div class="order-header-left">
                    <span class="order-id">Order #MED-2024-12344</span>
                    <span class="order-date"><i class="bi bi-calendar3"></i> Dec 8, 2024</span>
                </div>
                <span class="order-status processing">Processing</span>
            </div>
            <div class="order-body">
                <div class="order-items">
                    <div class="order-item">
                        <div class="order-item-image">
                            <img src="https://cdn-icons-png.flaticon.com/512/3140/3140343.png" alt="Medicine">
                        </div>
                        <div class="order-item-details">
                            <h4>Vitamin C 1000mg</h4>
                            <p>Immunity Booster | Bottle of 60 tablets</p>
                        </div>
                        <div class="order-item-qty">
                            <span>Qty</span>
                            <strong>1</strong>
                        </div>
                        <div class="order-item-price">
                            <span class="price">Rs. 4,170</span>
                        </div>
                    </div>
                    <div class="order-item">
                        <div class="order-item-image">
                            <img src="https://cdn-icons-png.flaticon.com/512/2965/2965560.png" alt="Device">
                        </div>
                        <div class="order-item-details">
                            <h4>Digital Blood Pressure Monitor</h4>
                            <p>Health Device | Automatic BP Monitor</p>
                        </div>
                        <div class="order-item-qty">
                            <span>Qty</span>
                            <strong>1</strong>
                        </div>
                        <div class="order-item-price">
                            <span class="price">Rs. 12,510</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-footer">
                <div class="order-summary">
                    <div class="order-summary-item">
                        <span>Items</span>
                        <strong>2</strong>
                    </div>
                    <div class="order-summary-item">
                        <span>Total</span>
                        <strong style="color: var(--primary);">Rs. 16,680</strong>
                    </div>
                </div>
                <div class="order-actions">
                    <a href="#" class="btn-action outline"><i class="bi bi-eye"></i> View Details</a>
                    <a href="#" class="btn-action danger"><i class="bi bi-x-circle"></i> Cancel Order</a>
                </div>
            </div>
        </div>

        <!-- Order 3 - Delivered -->
        <div class="order-card">
            <div class="order-header">
                <div class="order-header-left">
                    <span class="order-id">Order #MED-2024-12340</span>
                    <span class="order-date"><i class="bi bi-calendar3"></i> Nov 28, 2024</span>
                    <span class="prescription-order-badge"><i class="bi bi-prescription2"></i> Prescription Order</span>
                </div>
                <span class="order-status delivered">Delivered</span>
            </div>
            <div class="order-body">
                <div class="order-items">
                    <div class="order-item">
                        <div class="order-item-image">
                            <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" alt="Medicine">
                        </div>
                        <div class="order-item-details">
                            <h4>Paracetamol 500mg</h4>
                            <p>Pain Relief | Strip of 10 tablets</p>
                        </div>
                        <div class="order-item-qty">
                            <span>Qty</span>
                            <strong>3</strong>
                        </div>
                        <div class="order-item-price">
                            <span class="price">Rs. 1,660</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-footer">
                <div class="order-summary">
                    <div class="order-summary-item">
                        <span>Items</span>
                        <strong>3</strong>
                    </div>
                    <div class="order-summary-item">
                        <span>Total</span>
                        <strong style="color: var(--primary);">Rs. 1,660</strong>
                    </div>
                    <div class="order-summary-item">
                        <span>Delivered On</span>
                        <strong>Nov 30, 2024</strong>
                    </div>
                </div>
                <div class="order-actions">
                    <a href="#" class="btn-action primary"><i class="bi bi-arrow-repeat"></i> Reorder</a>
                    <a href="#" class="btn-action outline"><i class="bi bi-star"></i> Rate & Review</a>
                    <a href="#" class="btn-action outline"><i class="bi bi-file-text"></i> Invoice</a>
                    <a href="#" class="btn-action outline"><i class="bi bi-arrow-return-left"></i> Return</a>
                </div>
            </div>
        </div>

        <!-- Order 4 - Cancelled -->
        <div class="order-card">
            <div class="order-header">
                <div class="order-header-left">
                    <span class="order-id">Order #MED-2024-12335</span>
                    <span class="order-date"><i class="bi bi-calendar3"></i> Nov 20, 2024</span>
                </div>
                <span class="order-status cancelled">Cancelled</span>
            </div>
            <div class="order-body">
                <div class="order-items">
                    <div class="order-item">
                        <div class="order-item-image">
                            <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" alt="Medicine">
                        </div>
                        <div class="order-item-details">
                            <h4>Glucose Test Strips</h4>
                            <p>Diabetes Care | Pack of 50 strips</p>
                        </div>
                        <div class="order-item-qty">
                            <span>Qty</span>
                            <strong>2</strong>
                        </div>
                        <div class="order-item-price">
                            <span class="price">Rs. 6,670</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="order-footer">
                <div class="order-summary">
                    <div class="order-summary-item">
                        <span>Reason</span>
                        <strong style="color: var(--danger);">Out of Stock</strong>
                    </div>
                    <div class="order-summary-item">
                        <span>Refund</span>
                        <strong style="color: var(--success);">Rs. 6,670 (Processed)</strong>
                    </div>
                </div>
                <div class="order-actions">
                    <a href="#" class="btn-action primary"><i class="bi bi-arrow-repeat"></i> Reorder</a>
                    <a href="#" class="btn-action outline"><i class="bi bi-headset"></i> Contact Support</a>
                </div>
            </div>
        </div>

    </div>

    <!-- Pagination -->
    <div class="pagination-section">
        <div class="pagination-info">
            Showing 1-4 of 30 orders
        </div>
        <div class="pagination-buttons">
            <button class="page-btn"><i class="bi bi-chevron-left"></i></button>
            <button class="page-btn active">1</button>
            <button class="page-btn">2</button>
            <button class="page-btn">3</button>
            <button class="page-btn">...</button>
            <button class="page-btn">8</button>
            <button class="page-btn"><i class="bi bi-chevron-right"></i></button>
        </div>
    </div>

</div>

@endsection
