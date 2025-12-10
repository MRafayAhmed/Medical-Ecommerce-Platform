@extends('layouts.buyer')

@section('title', 'Shopping Cart - Medi-Ecom')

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

    /* AI Chat Widget in Sidebar */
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

    .page-header-actions {
        display: flex;
        gap: 10px;
    }

    .btn-continue-shopping {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: white;
        color: var(--primary);
        border: 2px solid var(--primary);
        border-radius: 8px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-continue-shopping:hover {
        background: var(--primary);
        color: white;
    }

    /* CART LAYOUT */
    .cart-container {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 25px;
    }

    /* CART ITEMS SECTION */
    .cart-items-section {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 25px;
        border-bottom: 1px solid #e9ecef;
    }

    .cart-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cart-header h3 .count {
        background: var(--primary);
        color: white;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 13px;
    }

    .select-all {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: var(--text-muted);
        cursor: pointer;
    }

    .select-all input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    /* CART ITEM */
    .cart-item {
        display: grid;
        grid-template-columns: auto 1fr auto auto auto;
        gap: 20px;
        align-items: center;
        padding: 20px 25px;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.3s;
    }

    .cart-item:hover {
        background: #f8f9fa;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .item-checkbox {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .item-image {
        width: 90px;
        height: 90px;
        background: #f8f9fa;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .item-image img {
        max-width: 70px;
        max-height: 70px;
        object-fit: contain;
    }

    .item-details {
        flex: 1;
    }

    .item-details h4 {
        margin: 0 0 5px;
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .item-details p {
        margin: 0 0 8px;
        font-size: 13px;
        color: var(--text-muted);
    }

    .item-tags {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .item-tag {
        font-size: 11px;
        padding: 3px 10px;
        border-radius: 20px;
        background: #e9ecef;
        color: var(--secondary);
    }

    .item-tag.prescription {
        background: rgba(13, 110, 253, 0.1);
        color: var(--primary);
    }

    .item-tag.ai-suggested {
        background: var(--ai-gradient);
        color: white;
    }

    .item-tag.discount {
        background: rgba(25, 135, 84, 0.1);
        color: var(--success);
    }

    .item-quantity {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        border: 1px solid #dee2e6;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .qty-btn:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .qty-input {
        width: 50px;
        height: 32px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        text-align: center;
        font-weight: 600;
    }

    .item-price {
        text-align: right;
        min-width: 100px;
    }

    .item-price .current {
        font-size: 18px;
        font-weight: 700;
        color: var(--primary);
    }

    .item-price .original {
        font-size: 13px;
        color: var(--text-muted);
        text-decoration: line-through;
    }

    .item-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .item-action-btn {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .item-action-btn.wishlist {
        background: rgba(220, 53, 69, 0.1);
        color: var(--danger);
    }

    .item-action-btn.wishlist:hover {
        background: var(--danger);
        color: white;
    }

    .item-action-btn.delete {
        background: rgba(108, 117, 125, 0.1);
        color: var(--secondary);
    }

    .item-action-btn.delete:hover {
        background: var(--danger);
        color: white;
    }

    /* PRESCRIPTION REQUIRED ALERT */
    .prescription-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 25px;
        background: rgba(13, 110, 253, 0.08);
        border-left: 4px solid var(--primary);
    }

    .prescription-alert i {
        font-size: 24px;
        color: var(--primary);
    }

    .prescription-alert-text h5 {
        margin: 0 0 3px;
        font-size: 14px;
        color: var(--text-dark);
    }

    .prescription-alert-text p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .prescription-alert .btn-upload {
        margin-left: auto;
        padding: 8px 16px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ORDER SUMMARY SECTION */
    .order-summary-section {
        position: sticky;
        top: 100px;
    }

    .summary-card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .summary-header {
        padding: 20px;
        border-bottom: 1px solid #e9ecef;
    }

    .summary-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
    }

    .summary-body {
        padding: 20px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 14px;
    }

    .summary-row.total {
        border-top: 2px solid #e9ecef;
        margin-top: 10px;
        padding-top: 15px;
        font-size: 18px;
        font-weight: 700;
    }

    .summary-row.total .value {
        color: var(--primary);
    }

    .summary-row.savings {
        color: var(--success);
    }

    .summary-row.savings .value {
        font-weight: 600;
    }

    /* COUPON SECTION */
    .coupon-section {
        padding: 0 20px 20px;
        border-bottom: 1px solid #e9ecef;
    }

    .coupon-input-group {
        display: flex;
        gap: 8px;
    }

    .coupon-input {
        flex: 1;
        padding: 12px 15px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 14px;
    }

    .coupon-input:focus {
        outline: none;
        border-color: var(--primary);
    }

    .btn-apply-coupon {
        padding: 12px 20px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-apply-coupon:hover {
        background: var(--primary-dark);
    }

    .applied-coupon {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 15px;
        background: rgba(25, 135, 84, 0.1);
        border-radius: 8px;
        margin-top: 10px;
    }

    .applied-coupon .coupon-name {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--success);
        font-weight: 500;
    }

    .applied-coupon .remove-coupon {
        background: none;
        border: none;
        color: var(--danger);
        cursor: pointer;
        font-size: 18px;
    }

    /* DELIVERY OPTIONS */
    .delivery-section {
        padding: 20px;
        border-bottom: 1px solid #e9ecef;
    }

    .delivery-section h4 {
        margin: 0 0 15px;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .delivery-option {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .delivery-option:hover {
        border-color: var(--primary);
    }

    .delivery-option.selected {
        border-color: var(--primary);
        background: rgba(13, 110, 253, 0.05);
    }

    .delivery-option input {
        margin-right: 12px;
    }

    .delivery-option-info {
        flex: 1;
    }

    .delivery-option-info h5 {
        margin: 0 0 2px;
        font-size: 14px;
        font-weight: 500;
    }

    .delivery-option-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .delivery-option .price {
        font-weight: 600;
        color: var(--text-dark);
    }

    .delivery-option .price.free {
        color: var(--success);
    }

    /* CHECKOUT BUTTON */
    .checkout-section {
        padding: 20px;
    }

    .btn-checkout {
        width: 100%;
        padding: 15px;
        background: var(--ai-gradient);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }

    .secure-checkout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 12px;
        font-size: 12px;
        color: var(--text-muted);
    }

    .secure-checkout i {
        color: var(--success);
    }

    /* AI RECOMMENDATIONS SECTION */
    .ai-recommendations {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        margin-top: 25px;
        overflow: hidden;
    }

    .ai-recommendations-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 25px;
        background: var(--ai-gradient);
        color: white;
    }

    .ai-recommendations-header h3 {
        margin: 0;
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ai-recommendations-body {
        padding: 20px 25px;
    }

    .recommendation-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .recommendation-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        transition: all 0.3s;
        cursor: pointer;
    }

    .recommendation-card:hover {
        background: white;
        box-shadow: var(--shadow);
        transform: translateY(-3px);
    }

    .recommendation-card img {
        width: 60px;
        height: 60px;
        object-fit: contain;
        margin-bottom: 10px;
    }

    .recommendation-card h5 {
        margin: 0 0 5px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .recommendation-card p {
        margin: 0 0 8px;
        font-size: 11px;
        color: var(--text-muted);
    }

    .recommendation-card .price {
        font-size: 14px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 10px;
    }

    .recommendation-card .btn-add {
        width: 100%;
        padding: 8px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .recommendation-card .btn-add:hover {
        background: var(--primary-dark);
    }

    /* DRUG INTERACTION WARNING */
    .interaction-warning {
        background: rgba(255, 193, 7, 0.1);
        border: 1px solid var(--warning);
        border-radius: var(--border-radius);
        padding: 20px 25px;
        margin-top: 25px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .interaction-warning i {
        font-size: 28px;
        color: var(--warning);
    }

    .interaction-warning-content h4 {
        margin: 0 0 8px;
        font-size: 16px;
        color: var(--text-dark);
    }

    .interaction-warning-content p {
        margin: 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .interaction-warning .btn-learn-more {
        margin-left: auto;
        padding: 8px 16px;
        background: var(--warning);
        color: var(--text-dark);
        border: none;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        white-space: nowrap;
    }

    /* SAVINGS CARD */
    .savings-card {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border-radius: var(--border-radius);
        padding: 20px;
        color: white;
        margin-top: 20px;
    }

    .savings-card h4 {
        margin: 0 0 10px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .savings-card .savings-amount {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .savings-card p {
        margin: 0;
        font-size: 12px;
        opacity: 0.9;
    }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .cart-container {
            grid-template-columns: 1fr;
        }

        .order-summary-section {
            position: static;
        }

        .recommendation-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .sidebar { width: 80px; padding: 15px 10px; }
        .sidebar .logo { font-size: 18px; padding: 10px; }
        .sidebar .nav-section-title { display: none; }
        .sidebar a span { display: none; }
        .sidebar a { justify-content: center; padding: 12px; }
        .sidebar .ai-chat-widget { display: none; }
        .topbar { left: 80px; }
        .main-content { margin-left: 80px; }
    }

    @media (max-width: 768px) {
        .cart-item {
            grid-template-columns: auto 1fr;
            gap: 15px;
        }

        .item-checkbox { grid-column: 1; grid-row: 1; }
        .item-image { grid-column: 2; grid-row: 1; justify-self: start; }
        .item-details { grid-column: 1 / -1; grid-row: 2; }
        .item-quantity { grid-column: 1; grid-row: 3; }
        .item-price { grid-column: 2; grid-row: 3; text-align: left; }
        .item-actions { grid-column: 1 / -1; grid-row: 4; flex-direction: row; }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .recommendation-grid {
            grid-template-columns: 1fr 1fr;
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
        <a href="{{ route('buyer.cart') }}" class="active"><i class="bi bi-cart3"></i><span>Cart</span></a>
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
            <h4>Shopping Cart</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Cart</span>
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
            <img src="https://ui-avatars.com/api/?name=John+Doe&background=0d6efd&color=fff" alt="Profile">
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2><i class="bi bi-cart3"></i> Shopping Cart</h2>
            <p>Review your items and proceed to checkout</p>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('buyer.medicines') }}" class="btn-continue-shopping">
                <i class="bi bi-arrow-left"></i> Continue Shopping
            </a>
        </div>
    </div>

    <!-- Prescription Alert -->
    <div class="prescription-alert">
        <i class="bi bi-file-earmark-medical"></i>
        <div class="prescription-alert-text">
            <h5>Prescription Required</h5>
            <p>2 items in your cart require a valid prescription to complete checkout</p>
        </div>
        <button class="btn-upload" id="openPrescriptionModal"><i class="bi bi-upload"></i> Upload Prescription</button>
    </div>

    <!-- Prescription Upload Modal -->
    <div id="prescriptionModal" class="prescription-modal" style="display: none;">
        <div class="modal-overlay" onclick="closePrescriptionModal()"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="bi bi-file-earmark-medical"></i> Upload Prescription</h3>
                <button class="modal-close" onclick="closePrescriptionModal()"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body">
                <div class="upload-zone-modal" id="dropZoneModal">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <h4>Drop your prescription here</h4>
                    <p>Supports JPG, PNG, PDF (Max 10MB)</p>
                    <div id="uploadPreviewModal" style="display: none; margin-top: 15px;">
                        <img id="previewImageModal" style="max-width: 200px; max-height: 200px; border-radius: 10px; border: 2px solid var(--success);">
                        <p id="fileNameModal" style="margin-top: 10px; font-weight: 500; color: var(--success);"></p>
                    </div>
                </div>
                <input type="file" id="fileInputModal" accept="image/*,.pdf" style="display: none;">
                <input type="file" id="cameraInputModal" accept="image/*" capture="environment" style="display: none;">
                <div class="upload-options-modal">
                    <button class="upload-option-btn" id="takePhotoBtnModal">
                        <i class="bi bi-camera"></i>
                        <span>Take Photo</span>
                    </button>
                    <button class="upload-option-btn" id="browseFilesBtnModal">
                        <i class="bi bi-folder"></i>
                        <span>Browse Files</span>
                    </button>
                </div>
                <div id="uploadActionsModal" style="display: none; margin-top: 20px;">
                    <button class="btn-analyze" id="analyzeBtnModal">
                        <i class="bi bi-robot"></i> Analyze with AI
                    </button>
                    <button class="btn-clear" id="clearBtnModal">
                        <i class="bi bi-x-circle"></i> Clear
                    </button>
                </div>
                <div id="analysisResultModal" style="display: none;"></div>
            </div>
        </div>
    </div>

    <!-- Camera Modal for Cart -->
    <div id="cameraModalCart" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: white; border-radius: 16px; padding: 20px; max-width: 640px; width: 95%; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="margin: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="bi bi-camera-video" style="color: var(--primary);"></i> Take Prescription Photo
                </h3>
                <button id="closeCameraModalCart" style="background: none; border: none; font-size: 24px; cursor: pointer; color: var(--text-muted);">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div style="position: relative; background: #000; border-radius: 12px; overflow: hidden;">
                <video id="cameraStreamCart" autoplay playsinline style="width: 100%; display: block; border-radius: 12px;"></video>
                <canvas id="cameraCanvasCart" style="display: none;"></canvas>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 15px; justify-content: center;">
                <button id="capturePhotoBtnCart" style="padding: 12px 30px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <i class="bi bi-camera"></i> Capture Photo
                </button>
                <button id="switchCameraBtnCart" style="padding: 12px 20px; background: var(--secondary); color: white; border: none; border-radius: 8px; cursor: pointer;">
                    <i class="bi bi-arrow-repeat"></i> Switch Camera
                </button>
            </div>
            <p style="text-align: center; margin-top: 10px; font-size: 13px; color: var(--text-muted);">
                <i class="bi bi-info-circle"></i> Position your prescription clearly in the frame
            </p>
        </div>
    </div>

    <style>
        .prescription-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }
        .modal-content {
            position: relative;
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease;
        }
        @keyframes modalSlideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-bottom: 1px solid #e9ecef;
            background: var(--ai-gradient);
            color: white;
            border-radius: 16px 16px 0 0;
        }
        .modal-header h3 {
            margin: 0;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .modal-close {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }
        .modal-close:hover {
            background: rgba(255,255,255,0.3);
        }
        .modal-body {
            padding: 25px;
        }
        .upload-zone-modal {
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            background: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-zone-modal:hover {
            border-color: var(--primary);
            background: rgba(13, 110, 253, 0.05);
        }
        .upload-zone-modal i {
            font-size: 48px;
            color: var(--primary);
            margin-bottom: 15px;
        }
        .upload-zone-modal h4 {
            margin: 0 0 8px;
            color: var(--text-dark);
        }
        .upload-zone-modal p {
            margin: 0;
            font-size: 13px;
            color: var(--text-muted);
        }
        .upload-options-modal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        .upload-option-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 20px;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .upload-option-btn:hover {
            border-color: var(--primary);
            background: rgba(13, 110, 253, 0.05);
        }
        .upload-option-btn i {
            font-size: 28px;
            color: var(--primary);
        }
        .upload-option-btn span {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-dark);
        }
        .btn-analyze {
            width: 100%;
            padding: 14px;
            background: var(--ai-gradient);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 10px;
        }
        .btn-clear {
            width: 100%;
            padding: 12px;
            background: white;
            color: var(--danger);
            border: 2px solid var(--danger);
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-clear:hover {
            background: var(--danger);
            color: white;
        }
    </style>

    <!-- Cart Container -->
    <div class="cart-container" style="margin-top: 25px;">
        <!-- Cart Items Section -->
        <div class="cart-items-section">
            <div class="cart-header">
                <h3><i class="bi bi-bag"></i> Your Items <span class="count">5</span></h3>
                <label class="select-all">
                    <input type="checkbox" checked> Select All
                </label>
            </div>

            <!-- Cart Item 1 -->
            <div class="cart-item">
                <input type="checkbox" class="item-checkbox" checked>
                <div class="item-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" alt="Amlodipine">
                </div>
                <div class="item-details">
                    <h4>Amlodipine 5mg</h4>
                    <p>For Blood Pressure | Strip of 30 tablets | Pfizer</p>
                    <div class="item-tags">
                        <span class="item-tag prescription"><i class="bi bi-shield-check"></i> Prescription Required</span>
                        <span class="item-tag ai-suggested"><i class="bi bi-robot"></i> AI Suggested</span>
                    </div>
                </div>
                <div class="item-quantity">
                    <button class="qty-btn">-</button>
                    <input type="text" class="qty-input" value="2">
                    <button class="qty-btn">+</button>
                </div>
                <div class="item-price">
                    <div class="current">Rs. 3,500</div>
                    <div class="original">Rs. 4,170</div>
                </div>
                <div class="item-actions">
                    <button class="item-action-btn wishlist" title="Move to Wishlist"><i class="bi bi-heart"></i></button>
                    <button class="item-action-btn delete" title="Remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>

            <!-- Cart Item 2 -->
            <div class="cart-item">
                <input type="checkbox" class="item-checkbox" checked>
                <div class="item-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" alt="Metformin">
                </div>
                <div class="item-details">
                    <h4>Metformin 500mg</h4>
                    <p>For Diabetes | Strip of 30 tablets | Getz Pharma</p>
                    <div class="item-tags">
                        <span class="item-tag prescription"><i class="bi bi-shield-check"></i> Prescription Required</span>
                        <span class="item-tag discount"><i class="bi bi-tag"></i> 15% OFF</span>
                    </div>
                </div>
                <div class="item-quantity">
                    <button class="qty-btn">-</button>
                    <input type="text" class="qty-input" value="1">
                    <button class="qty-btn">+</button>
                </div>
                <div class="item-price">
                    <div class="current">Rs. 2,500</div>
                    <div class="original">Rs. 2,940</div>
                </div>
                <div class="item-actions">
                    <button class="item-action-btn wishlist" title="Move to Wishlist"><i class="bi bi-heart"></i></button>
                    <button class="item-action-btn delete" title="Remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>

            <!-- Cart Item 3 -->
            <div class="cart-item">
                <input type="checkbox" class="item-checkbox" checked>
                <div class="item-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/3140/3140343.png" alt="Vitamin C">
                </div>
                <div class="item-details">
                    <h4>Vitamin C 1000mg</h4>
                    <p>Immunity Booster | Bottle of 60 tablets | Nutrifactor</p>
                    <div class="item-tags">
                        <span class="item-tag"><i class="bi bi-check-circle"></i> No Prescription Needed</span>
                    </div>
                </div>
                <div class="item-quantity">
                    <button class="qty-btn">-</button>
                    <input type="text" class="qty-input" value="1">
                    <button class="qty-btn">+</button>
                </div>
                <div class="item-price">
                    <div class="current">Rs. 3,600</div>
                </div>
                <div class="item-actions">
                    <button class="item-action-btn wishlist" title="Move to Wishlist"><i class="bi bi-heart"></i></button>
                    <button class="item-action-btn delete" title="Remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>

            <!-- Cart Item 4 -->
            <div class="cart-item">
                <input type="checkbox" class="item-checkbox" checked>
                <div class="item-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965560.png" alt="BP Monitor">
                </div>
                <div class="item-details">
                    <h4>Digital Blood Pressure Monitor</h4>
                    <p>Health Device | Automatic BP Monitor | Omron</p>
                    <div class="item-tags">
                        <span class="item-tag"><i class="bi bi-check-circle"></i> No Prescription Needed</span>
                        <span class="item-tag ai-suggested"><i class="bi bi-robot"></i> Recommended for You</span>
                    </div>
                </div>
                <div class="item-quantity">
                    <button class="qty-btn">-</button>
                    <input type="text" class="qty-input" value="1">
                    <button class="qty-btn">+</button>
                </div>
                <div class="item-price">
                    <div class="current">Rs. 12,500</div>
                </div>
                <div class="item-actions">
                    <button class="item-action-btn wishlist" title="Move to Wishlist"><i class="bi bi-heart"></i></button>
                    <button class="item-action-btn delete" title="Remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>

            <!-- Cart Item 5 -->
            <div class="cart-item">
                <input type="checkbox" class="item-checkbox" checked>
                <div class="item-image">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" alt="Panadol">
                </div>
                <div class="item-details">
                    <h4>Panadol Extra 500mg</h4>
                    <p>Pain Relief | Strip of 10 tablets | GSK</p>
                    <div class="item-tags">
                        <span class="item-tag"><i class="bi bi-check-circle"></i> No Prescription Needed</span>
                        <span class="item-tag discount"><i class="bi bi-tag"></i> Buy 2 Get 1 Free</span>
                    </div>
                </div>
                <div class="item-quantity">
                    <button class="qty-btn">-</button>
                    <input type="text" class="qty-input" value="3">
                    <button class="qty-btn">+</button>
                </div>
                <div class="item-price">
                    <div class="current">Rs. 450</div>
                </div>
                <div class="item-actions">
                    <button class="item-action-btn wishlist" title="Move to Wishlist"><i class="bi bi-heart"></i></button>
                    <button class="item-action-btn delete" title="Remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>

        <!-- Order Summary Section -->
        <div class="order-summary-section">
            <div class="summary-card">
                <div class="summary-header">
                    <h3><i class="bi bi-receipt"></i> Order Summary</h3>
                </div>
                <div class="summary-body">
                    <div class="summary-row">
                        <span>Subtotal (5 items)</span>
                        <span>Rs. 22,550</span>
                    </div>
                    <div class="summary-row">
                        <span>Medicine Discount</span>
                        <span class="text-success">-Rs. 1,110</span>
                    </div>
                    <div class="summary-row">
                        <span>Coupon Discount</span>
                        <span class="text-success">-Rs. 1,000</span>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span>Rs. 200</span>
                    </div>
                    <div class="summary-row savings">
                        <span><i class="bi bi-piggy-bank"></i> Total Savings</span>
                        <span class="value">Rs. 2,110</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="value">Rs. 20,640</span>
                    </div>
                </div>

                <!-- Coupon Section -->
                <div class="coupon-section">
                    <div class="coupon-input-group">
                        <input type="text" class="coupon-input" placeholder="Enter coupon code">
                        <button class="btn-apply-coupon">Apply</button>
                    </div>
                    <div class="applied-coupon">
                        <div class="coupon-name">
                            <i class="bi bi-ticket-perforated"></i> MEDI1000 Applied
                        </div>
                        <button class="remove-coupon"><i class="bi bi-x"></i></button>
                    </div>
                </div>

                <!-- Delivery Options -->
                <div class="delivery-section">
                    <h4><i class="bi bi-truck"></i> Delivery Options</h4>
                    <div class="delivery-option selected">
                        <input type="radio" name="delivery" checked>
                        <div class="delivery-option-info">
                            <h5>Standard Delivery</h5>
                            <p>Delivery in 2-4 business days</p>
                        </div>
                        <span class="price">Rs. 200</span>
                    </div>
                    <div class="delivery-option">
                        <input type="radio" name="delivery">
                        <div class="delivery-option-info">
                            <h5>Express Delivery</h5>
                            <p>Same day delivery (Order before 2 PM)</p>
                        </div>
                        <span class="price">Rs. 500</span>
                    </div>
                    <div class="delivery-option">
                        <input type="radio" name="delivery">
                        <div class="delivery-option-info">
                            <h5>Free Delivery</h5>
                            <p>Orders above Rs. 25,000</p>
                        </div>
                        <span class="price free">Free</span>
                    </div>
                </div>

                <!-- Checkout Button -->
                <div class="checkout-section">
                    <button class="btn-checkout">
                        <i class="bi bi-shield-check"></i> Proceed to Checkout
                    </button>
                    <div class="secure-checkout">
                        <i class="bi bi-lock-fill"></i>
                        Secure checkout powered by SSL encryption
                    </div>
                </div>
            </div>

            <!-- Savings Card -->
            <div class="savings-card">
                <h4><i class="bi bi-trophy"></i> Great Job!</h4>
                <div class="savings-amount">Rs. 2,110</div>
                <p>You're saving with AI-powered price optimization and coupons</p>
            </div>
        </div>
    </div>

    <!-- Drug Interaction Warning -->
    <div class="interaction-warning">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div class="interaction-warning-content">
            <h4>AI Drug Interaction Alert</h4>
            <p>Our AI has detected a potential mild interaction between Amlodipine and Metformin. This is generally safe, but please consult your doctor if you experience any unusual symptoms.</p>
        </div>
        <button class="btn-learn-more"><i class="bi bi-info-circle"></i> Learn More</button>
    </div>

    <!-- AI Recommendations -->
    <div class="ai-recommendations">
        <div class="ai-recommendations-header">
            <h3><i class="bi bi-robot"></i> AI Recommended - Frequently Bought Together</h3>
        </div>
        <div class="ai-recommendations-body">
            <div class="recommendation-grid">
                <div class="recommendation-card">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" alt="Omega-3">
                    <h5>Omega-3 Fish Oil</h5>
                    <p>Heart Health Support</p>
                    <div class="price">Rs. 2,800</div>
                    <button class="btn-add"><i class="bi bi-plus"></i> Add to Cart</button>
                </div>
                <div class="recommendation-card">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" alt="Glucose Strips">
                    <h5>Glucose Test Strips</h5>
                    <p>Pack of 50 strips</p>
                    <div class="price">Rs. 1,500</div>
                    <button class="btn-add"><i class="bi bi-plus"></i> Add to Cart</button>
                </div>
                <div class="recommendation-card">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965560.png" alt="Pill Organizer">
                    <h5>Weekly Pill Organizer</h5>
                    <p>7-Day Medicine Box</p>
                    <div class="price">Rs. 650</div>
                    <button class="btn-add"><i class="bi bi-plus"></i> Add to Cart</button>
                </div>
                <div class="recommendation-card">
                    <img src="https://cdn-icons-png.flaticon.com/512/3140/3140343.png" alt="Vitamin D">
                    <h5>Vitamin D3 5000IU</h5>
                    <p>Bone & Immunity</p>
                    <div class="price">Rs. 1,200</div>
                    <button class="btn-add"><i class="bi bi-plus"></i> Add to Cart</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Quantity buttons functionality
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.qty-input');
            let value = parseInt(input.value);
            
            if (this.textContent === '+') {
                input.value = value + 1;
            } else if (value > 1) {
                input.value = value - 1;
            }
        });
    });

    // Select all functionality
    document.querySelector('.select-all input').addEventListener('change', function() {
        document.querySelectorAll('.item-checkbox').forEach(cb => {
            cb.checked = this.checked;
        });
    });

    // Delivery option selection
    document.querySelectorAll('.delivery-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.delivery-option').forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    // Remove coupon
    document.querySelector('.remove-coupon')?.addEventListener('click', function() {
        this.closest('.applied-coupon').style.display = 'none';
    });

    // Prescription Modal Functionality
    const prescriptionModal = document.getElementById('prescriptionModal');
    const fileInputModal = document.getElementById('fileInputModal');
    const cameraInputModal = document.getElementById('cameraInputModal');
    const dropZoneModal = document.getElementById('dropZoneModal');
    const uploadPreviewModal = document.getElementById('uploadPreviewModal');
    const previewImageModal = document.getElementById('previewImageModal');
    const fileNameModalEl = document.getElementById('fileNameModal');
    const uploadActionsModal = document.getElementById('uploadActionsModal');
    const analysisResultModal = document.getElementById('analysisResultModal');

    // Open modal
    document.getElementById('openPrescriptionModal').addEventListener('click', function() {
        prescriptionModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });

    // Close modal function
    function closePrescriptionModal() {
        prescriptionModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && prescriptionModal.style.display === 'flex') {
            closePrescriptionModal();
        }
        if (e.key === 'Escape' && cameraModalCart.style.display === 'flex') {
            closeCameraModalCart();
        }
    });

    // Camera Modal Elements for Cart
    const cameraModalCart = document.getElementById('cameraModalCart');
    const cameraStreamCart = document.getElementById('cameraStreamCart');
    const cameraCanvasCart = document.getElementById('cameraCanvasCart');
    let currentStreamCart = null;
    let facingModeCart = 'environment';

    async function openCameraModalCart() {
        cameraModalCart.style.display = 'flex';
        cameraModalCart.style.flexDirection = 'column';
        await startCameraCart();
    }

    async function startCameraCart() {
        try {
            if (currentStreamCart) {
                currentStreamCart.getTracks().forEach(track => track.stop());
            }
            
            const constraints = {
                video: {
                    facingMode: facingModeCart,
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                }
            };
            
            currentStreamCart = await navigator.mediaDevices.getUserMedia(constraints);
            cameraStreamCart.srcObject = currentStreamCart;
        } catch (err) {
            console.error('Camera error:', err);
            alert('Unable to access camera. Please make sure you have granted camera permissions and your camera is not being used by another application.');
            closeCameraModalCart();
        }
    }

    function closeCameraModalCart() {
        cameraModalCart.style.display = 'none';
        if (currentStreamCart) {
            currentStreamCart.getTracks().forEach(track => track.stop());
            currentStreamCart = null;
        }
    }

    document.getElementById('closeCameraModalCart').addEventListener('click', closeCameraModalCart);

    document.getElementById('switchCameraBtnCart').addEventListener('click', async function() {
        facingModeCart = facingModeCart === 'environment' ? 'user' : 'environment';
        await startCameraCart();
    });

    document.getElementById('capturePhotoBtnCart').addEventListener('click', function() {
        const context = cameraCanvasCart.getContext('2d');
        cameraCanvasCart.width = cameraStreamCart.videoWidth;
        cameraCanvasCart.height = cameraStreamCart.videoHeight;
        context.drawImage(cameraStreamCart, 0, 0, cameraCanvasCart.width, cameraCanvasCart.height);
        
        cameraCanvasCart.toBlob(function(blob) {
            const file = new File([blob], 'prescription_photo_' + Date.now() + '.jpg', { type: 'image/jpeg' });
            processFileModal(file);
            closeCameraModalCart();
        }, 'image/jpeg', 0.9);
    });

    // Take Photo Button - Opens Camera
    document.getElementById('takePhotoBtnModal').addEventListener('click', function() {
        openCameraModalCart();
    });

    // Browse Files Button
    document.getElementById('browseFilesBtnModal').addEventListener('click', function() {
        fileInputModal.click();
    });

    // Click on drop zone
    dropZoneModal.addEventListener('click', function() {
        fileInputModal.click();
    });

    // Handle file selection
    fileInputModal.addEventListener('change', handleFileSelectModal);
    cameraInputModal.addEventListener('change', handleFileSelectModal);

    function handleFileSelectModal(e) {
        const file = e.target.files[0];
        if (file) {
            processFileModal(file);
        }
    }

    // Drag and drop functionality
    dropZoneModal.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.borderColor = 'var(--primary)';
        this.style.background = 'rgba(13, 110, 253, 0.1)';
    });

    dropZoneModal.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.borderColor = '#dee2e6';
        this.style.background = '#f8f9fa';
    });

    dropZoneModal.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.borderColor = '#dee2e6';
        this.style.background = '#f8f9fa';
        
        const file = e.dataTransfer.files[0];
        if (file) {
            processFileModal(file);
        }
    });

    function processFileModal(file) {
        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
        if (!validTypes.includes(file.type)) {
            alert('Please upload a valid image (JPG, PNG) or PDF file.');
            return;
        }
        
        // Validate file size (10MB max)
        if (file.size > 10 * 1024 * 1024) {
            alert('File size must be less than 10MB.');
            return;
        }
        
        // Show preview
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImageModal.src = e.target.result;
                previewImageModal.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            previewImageModal.style.display = 'none';
        }
        
        fileNameModalEl.textContent = file.name;
        uploadPreviewModal.style.display = 'block';
        uploadActionsModal.style.display = 'block';
        analysisResultModal.style.display = 'none';
        
        // Update drop zone text
        dropZoneModal.querySelector('h4').textContent = 'File Ready for Analysis';
        dropZoneModal.querySelector('i').className = 'bi bi-check-circle-fill';
        dropZoneModal.querySelector('i').style.color = 'var(--success)';
    }

    // Clear button
    document.getElementById('clearBtnModal').addEventListener('click', function() {
        fileInputModal.value = '';
        cameraInputModal.value = '';
        uploadPreviewModal.style.display = 'none';
        uploadActionsModal.style.display = 'none';
        analysisResultModal.style.display = 'none';
        dropZoneModal.querySelector('h4').textContent = 'Drop your prescription here';
        dropZoneModal.querySelector('i').className = 'bi bi-cloud-arrow-up';
        dropZoneModal.querySelector('i').style.color = '';
    });

    // Analyze button - Simulate AI analysis
    document.getElementById('analyzeBtnModal').addEventListener('click', function() {
        const btn = this;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Analyzing...';
        btn.disabled = true;
        
        // Simulate AI processing
        setTimeout(function() {
            btn.innerHTML = '<i class="bi bi-robot"></i> Analyze with AI';
            btn.disabled = false;
            
            // Show simulated results
            analysisResultModal.innerHTML = `
                <div style="margin-top: 20px; padding: 20px; background: rgba(25, 135, 84, 0.1); border-radius: 12px; border: 1px solid var(--success);">
                    <h4 style="color: var(--success); margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                        <i class="bi bi-check-circle-fill"></i> Prescription Verified!
                    </h4>
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 15px;">
                        AI has verified your prescription. You can now proceed to checkout.
                    </p>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 10px; padding: 10px; background: white; border-radius: 8px;">
                            <i class="bi bi-capsule" style="color: var(--primary);"></i>
                            <span style="flex: 1; font-size: 14px;"><strong>Amlodipine 5mg</strong> - Verified ✓</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px; padding: 10px; background: white; border-radius: 8px;">
                            <i class="bi bi-capsule" style="color: var(--primary);"></i>
                            <span style="flex: 1; font-size: 14px;"><strong>Metformin 500mg</strong> - Verified ✓</span>
                        </div>
                    </div>
                    <button onclick="closePrescriptionModal()" style="width: 100%; margin-top: 15px; padding: 12px; background: var(--success); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                        <i class="bi bi-check-lg"></i> Continue to Checkout
                    </button>
                </div>
            `;
            analysisResultModal.style.display = 'block';
        }, 2000);
    });
</script>

@endsection
