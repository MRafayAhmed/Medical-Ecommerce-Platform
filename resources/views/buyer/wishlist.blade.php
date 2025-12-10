@extends('layouts.buyer')

@section('title', 'My Wishlist - Medi-Ecom')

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
        --wishlist-gradient: linear-gradient(135deg, #ff6b6b 0%, #ee5a5a 100%);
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

    .topbar-search {
        display: flex;
        align-items: center;
        background: var(--bg-light);
        border-radius: 25px;
        padding: 8px 15px;
        gap: 10px;
    }

    .topbar-search input {
        border: none;
        background: transparent;
        outline: none;
        width: 250px;
        font-size: 14px;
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

    /* Wishlist Stats */
    .wishlist-stats {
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

    .stat-card.wishlist-count {
        border-left: 4px solid #ff6b6b;
    }

    .stat-card.price-drop {
        border-left: 4px solid var(--success);
    }

    .stat-card.back-in-stock {
        border-left: 4px solid var(--info);
    }

    .stat-card.ready-to-buy {
        border-left: 4px solid var(--warning);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-card.wishlist-count .stat-icon {
        background: rgba(255, 107, 107, 0.15);
        color: #ff6b6b;
    }

    .stat-card.price-drop .stat-icon {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .stat-card.back-in-stock .stat-icon {
        background: rgba(13, 202, 240, 0.15);
        color: var(--info);
    }

    .stat-card.ready-to-buy .stat-icon {
        background: rgba(255, 193, 7, 0.15);
        color: var(--warning);
    }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: var(--text-dark);
    }

    .stat-label {
        font-size: 13px;
        color: var(--text-muted);
    }

    /* Wishlist Controls */
    .wishlist-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .filter-tabs {
        display: flex;
        gap: 10px;
    }

    .filter-btn {
        padding: 10px 20px;
        border: none;
        border-radius: 25px;
        background: white;
        color: var(--text-muted);
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: var(--shadow);
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: var(--wishlist-gradient);
        color: white;
    }

    .sort-dropdown {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sort-dropdown select {
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        background: white;
    }

    /* Wishlist Grid */
    .wishlist-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    /* Product Card */
    .product-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: all 0.3s ease;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .product-badges {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        z-index: 10;
    }

    .badge-item {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-prescription {
        background: rgba(220, 53, 69, 0.9);
        color: white;
    }

    .badge-discount {
        background: rgba(25, 135, 84, 0.9);
        color: white;
    }

    .badge-new {
        background: rgba(13, 110, 253, 0.9);
        color: white;
    }

    .badge-low-stock {
        background: rgba(255, 193, 7, 0.9);
        color: #333;
    }

    .wishlist-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        background: white;
        color: #ff6b6b;
        font-size: 18px;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        z-index: 10;
    }

    .wishlist-btn:hover {
        background: #ff6b6b;
        color: white;
        transform: scale(1.1);
    }

    .product-image {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .product-image img {
        max-width: 80%;
        max-height: 160px;
        object-fit: contain;
    }

    .product-image .placeholder-icon {
        font-size: 60px;
        color: #dee2e6;
    }

    .product-info {
        padding: 20px;
    }

    .product-category {
        font-size: 12px;
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .product-name {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-brand {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }

    .product-pricing {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .current-price {
        font-size: 20px;
        font-weight: 700;
        color: var(--success);
    }

    .original-price {
        font-size: 14px;
        color: var(--text-muted);
        text-decoration: line-through;
    }

    .discount-percent {
        font-size: 12px;
        color: white;
        background: var(--success);
        padding: 2px 8px;
        border-radius: 10px;
    }

    .price-alert {
        background: rgba(25, 135, 84, 0.1);
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--success);
    }

    .price-alert i {
        font-size: 14px;
    }

    .stock-status {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .stock-status.in-stock {
        color: var(--success);
    }

    .stock-status.low-stock {
        color: var(--warning);
    }

    .stock-status.out-of-stock {
        color: var(--danger);
    }

    .product-actions {
        display: flex;
        gap: 10px;
    }

    .btn-add-cart {
        flex: 1;
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        background: var(--primary);
        color: white;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .btn-add-cart:hover {
        background: var(--primary-dark);
    }

    .btn-add-cart:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .btn-remove {
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        background: white;
        color: var(--text-muted);
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-remove:hover {
        border-color: var(--danger);
        color: var(--danger);
        background: rgba(220, 53, 69, 0.05);
    }

    /* AI Recommendations Section */
    .ai-recommendations {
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
    }

    .section-title i {
        color: var(--primary);
    }

    .ai-badge {
        background: var(--ai-gradient);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .recommendations-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }

    .recommendation-card {
        background: var(--bg-light);
        border-radius: 10px;
        padding: 15px;
        display: flex;
        gap: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .recommendation-card:hover {
        background: #e8f4fd;
        transform: translateX(5px);
    }

    .recommendation-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .recommendation-image i {
        font-size: 24px;
        color: var(--primary);
    }

    .recommendation-info {
        flex: 1;
    }

    .recommendation-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .recommendation-reason {
        font-size: 11px;
        color: var(--text-muted);
        margin-bottom: 5px;
    }

    .recommendation-price {
        font-size: 14px;
        font-weight: 700;
        color: var(--success);
    }

    /* Price Drop Alerts */
    .price-alerts-section {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 30px;
    }

    .price-alerts-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .price-alerts-header i {
        font-size: 28px;
        color: var(--success);
    }

    .price-alerts-header h3 {
        margin: 0;
        font-size: 20px;
        color: var(--success);
    }

    .price-alert-items {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 15px;
    }

    .price-alert-card {
        background: white;
        border-radius: 10px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .price-alert-image {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        background: var(--bg-light);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .price-alert-image i {
        font-size: 28px;
        color: var(--primary);
    }

    .price-alert-info {
        flex: 1;
    }

    .price-alert-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .price-comparison {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 5px;
    }

    .old-price {
        font-size: 13px;
        color: var(--text-muted);
        text-decoration: line-through;
    }

    .new-price {
        font-size: 16px;
        font-weight: 700;
        color: var(--success);
    }

    .savings-badge {
        background: var(--success);
        color: white;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 600;
    }

    .price-alert-action {
        padding: 8px 15px;
        border: none;
        border-radius: 8px;
        background: var(--success);
        color: white;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .price-alert-action:hover {
        background: #157347;
    }

    /* Collections/Lists */
    .wishlist-collections {
        background: white;
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: var(--shadow);
    }

    .collections-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }

    .collection-card {
        background: var(--bg-light);
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .collection-card:hover {
        border-color: var(--primary);
        transform: translateY(-3px);
    }

    .collection-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 24px;
        color: var(--primary);
        box-shadow: var(--shadow);
    }

    .collection-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .collection-count {
        font-size: 12px;
        color: var(--text-muted);
    }

    .add-collection {
        border: 2px dashed #ccc;
        background: transparent;
    }

    .add-collection:hover {
        border-color: var(--primary);
        background: rgba(13, 110, 253, 0.05);
    }

    .add-collection .collection-icon {
        background: transparent;
        box-shadow: none;
        color: #999;
    }

    /* Quick Actions */
    .quick-actions {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .quick-action-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .quick-action-btn.primary {
        background: var(--primary);
        color: white;
        border: none;
    }

    .quick-action-btn.primary:hover {
        background: var(--primary-dark);
    }

    .quick-action-btn.outline {
        background: white;
        color: var(--text-dark);
        border: 1px solid #e0e0e0;
    }

    .quick-action-btn.outline:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    /* Empty State */
    .empty-wishlist {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
    }

    .empty-wishlist i {
        font-size: 80px;
        color: #dee2e6;
        margin-bottom: 20px;
    }

    .empty-wishlist h3 {
        font-size: 24px;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .empty-wishlist p {
        color: var(--text-muted);
        margin-bottom: 20px;
    }

    .empty-wishlist .btn-browse {
        padding: 12px 30px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .wishlist-stats {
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
        .wishlist-stats {
            grid-template-columns: 1fr;
        }
        
        .wishlist-controls {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filter-tabs {
            overflow-x: auto;
            padding-bottom: 10px;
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
        <a href="{{ route('buyer.wishlist') }}" class="active"><i class="bi bi-heart"></i><span>Wishlist</span></a>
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
        <input type="text" placeholder="Find similar products...">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>My Wishlist</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Wishlist</span>
            </div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="topbar-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search wishlist...">
        </div>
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
        <h2>❤️ My Wishlist</h2>
    </div>

    <!-- Wishlist Stats -->
    <div class="wishlist-stats">
        <div class="stat-card wishlist-count">
            <div class="stat-icon"><i class="bi bi-heart-fill"></i></div>
            <div class="stat-info">
                <span class="stat-value">24</span>
                <span class="stat-label">Total Items</span>
            </div>
        </div>
        <div class="stat-card price-drop">
            <div class="stat-icon"><i class="bi bi-graph-down-arrow"></i></div>
            <div class="stat-info">
                <span class="stat-value">5</span>
                <span class="stat-label">Price Drops</span>
            </div>
        </div>
        <div class="stat-card back-in-stock">
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            <div class="stat-info">
                <span class="stat-value">3</span>
                <span class="stat-label">Back in Stock</span>
            </div>
        </div>
        <div class="stat-card ready-to-buy">
            <div class="stat-icon"><i class="bi bi-bag-check"></i></div>
            <div class="stat-info">
                <span class="stat-value">18</span>
                <span class="stat-label">Ready to Buy</span>
            </div>
        </div>
    </div>

    <!-- Price Drop Alerts -->
    <div class="price-alerts-section">
        <div class="price-alerts-header">
            <i class="bi bi-tag-fill"></i>
            <h3>Price Drop Alerts!</h3>
            <span class="ai-badge"><i class="bi bi-robot"></i> AI Tracked</span>
        </div>
        <div class="price-alert-items">
            <div class="price-alert-card">
                <div class="price-alert-image">
                    <i class="bi bi-capsule"></i>
                </div>
                <div class="price-alert-info">
                    <div class="price-alert-name">Vitamin D3 Supplements</div>
                    <div class="price-comparison">
                        <span class="old-price">৳850</span>
                        <span class="new-price">৳680</span>
                        <span class="savings-badge">Save 20%</span>
                    </div>
                </div>
                <button class="price-alert-action"><i class="bi bi-cart-plus"></i> Buy Now</button>
            </div>
            <div class="price-alert-card">
                <div class="price-alert-image">
                    <i class="bi bi-thermometer-half"></i>
                </div>
                <div class="price-alert-info">
                    <div class="price-alert-name">Digital Thermometer Pro</div>
                    <div class="price-comparison">
                        <span class="old-price">৳1,200</span>
                        <span class="new-price">৳899</span>
                        <span class="savings-badge">Save 25%</span>
                    </div>
                </div>
                <button class="price-alert-action"><i class="bi bi-cart-plus"></i> Buy Now</button>
            </div>
            <div class="price-alert-card">
                <div class="price-alert-image">
                    <i class="bi bi-heart-pulse"></i>
                </div>
                <div class="price-alert-info">
                    <div class="price-alert-name">Blood Pressure Monitor</div>
                    <div class="price-comparison">
                        <span class="old-price">৳3,500</span>
                        <span class="new-price">৳2,799</span>
                        <span class="savings-badge">Save 20%</span>
                    </div>
                </div>
                <button class="price-alert-action"><i class="bi bi-cart-plus"></i> Buy Now</button>
            </div>
        </div>
    </div>

    <!-- Wishlist Controls -->
    <div class="wishlist-controls">
        <div class="filter-tabs">
            <button class="filter-btn active" data-filter="all">All Items</button>
            <button class="filter-btn" data-filter="medicines">Medicines</button>
            <button class="filter-btn" data-filter="devices">Health Devices</button>
            <button class="filter-btn" data-filter="supplements">Supplements</button>
            <button class="filter-btn" data-filter="personal-care">Personal Care</button>
        </div>
        <div class="sort-dropdown">
            <label>Sort by:</label>
            <select>
                <option>Recently Added</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>Discount</option>
                <option>Availability</option>
            </select>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <button class="quick-action-btn primary">
            <i class="bi bi-cart-plus"></i> Add All to Cart
        </button>
        <button class="quick-action-btn outline">
            <i class="bi bi-share"></i> Share Wishlist
        </button>
        <button class="quick-action-btn outline">
            <i class="bi bi-bell"></i> Set Price Alerts
        </button>
        <button class="quick-action-btn outline">
            <i class="bi bi-trash"></i> Clear Wishlist
        </button>
    </div>

    <!-- Wishlist Grid -->
    <div class="wishlist-grid">
        <!-- Product 1 -->
        <div class="product-card">
            <div class="product-badges">
                <span class="badge-item badge-prescription">Rx Required</span>
                <span class="badge-item badge-discount">15% OFF</span>
            </div>
            <button class="wishlist-btn"><i class="bi bi-heart-fill"></i></button>
            <div class="product-image">
                <i class="bi bi-capsule placeholder-icon"></i>
            </div>
            <div class="product-info">
                <div class="product-category">Prescription Medicine</div>
                <h4 class="product-name">Metformin 500mg Tablets</h4>
                <div class="product-brand">By Sun Pharma • 60 Tablets</div>
                <div class="product-pricing">
                    <span class="current-price">৳425</span>
                    <span class="original-price">৳500</span>
                    <span class="discount-percent">15% off</span>
                </div>
                <div class="stock-status in-stock">
                    <i class="bi bi-check-circle-fill"></i> In Stock
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                    <button class="btn-remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>

        <!-- Product 2 -->
        <div class="product-card">
            <div class="product-badges">
                <span class="badge-item badge-new">New</span>
            </div>
            <button class="wishlist-btn"><i class="bi bi-heart-fill"></i></button>
            <div class="product-image">
                <i class="bi bi-smartwatch placeholder-icon"></i>
            </div>
            <div class="product-info">
                <div class="product-category">Health Device</div>
                <h4 class="product-name">Smart Blood Glucose Monitor</h4>
                <div class="product-brand">By Accu-Chek • Wireless</div>
                <div class="product-pricing">
                    <span class="current-price">৳4,500</span>
                </div>
                <div class="price-alert">
                    <i class="bi bi-bell-fill"></i>
                    Price dropped by ৳500 yesterday!
                </div>
                <div class="stock-status in-stock">
                    <i class="bi bi-check-circle-fill"></i> In Stock
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                    <button class="btn-remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>

        <!-- Product 3 -->
        <div class="product-card">
            <div class="product-badges">
                <span class="badge-item badge-low-stock">Only 3 Left</span>
            </div>
            <button class="wishlist-btn"><i class="bi bi-heart-fill"></i></button>
            <div class="product-image">
                <i class="bi bi-droplet placeholder-icon"></i>
            </div>
            <div class="product-info">
                <div class="product-category">Supplements</div>
                <h4 class="product-name">Omega-3 Fish Oil Capsules</h4>
                <div class="product-brand">By Nature's Bounty • 120 Softgels</div>
                <div class="product-pricing">
                    <span class="current-price">৳1,850</span>
                    <span class="original-price">৳2,200</span>
                    <span class="discount-percent">16% off</span>
                </div>
                <div class="stock-status low-stock">
                    <i class="bi bi-exclamation-triangle-fill"></i> Low Stock
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                    <button class="btn-remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>

        <!-- Product 4 -->
        <div class="product-card">
            <button class="wishlist-btn"><i class="bi bi-heart-fill"></i></button>
            <div class="product-image">
                <i class="bi bi-bandaid placeholder-icon"></i>
            </div>
            <div class="product-info">
                <div class="product-category">First Aid</div>
                <h4 class="product-name">Premium First Aid Kit - 150 Pieces</h4>
                <div class="product-brand">By MediCare • Complete Set</div>
                <div class="product-pricing">
                    <span class="current-price">৳2,100</span>
                </div>
                <div class="stock-status in-stock">
                    <i class="bi bi-check-circle-fill"></i> In Stock
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                    <button class="btn-remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>

        <!-- Product 5 -->
        <div class="product-card">
            <div class="product-badges">
                <span class="badge-item badge-discount">20% OFF</span>
            </div>
            <button class="wishlist-btn"><i class="bi bi-heart-fill"></i></button>
            <div class="product-image">
                <i class="bi bi-heart-pulse placeholder-icon"></i>
            </div>
            <div class="product-info">
                <div class="product-category">Health Device</div>
                <h4 class="product-name">Digital Blood Pressure Monitor</h4>
                <div class="product-brand">By Omron • Automatic</div>
                <div class="product-pricing">
                    <span class="current-price">৳3,200</span>
                    <span class="original-price">৳4,000</span>
                    <span class="discount-percent">20% off</span>
                </div>
                <div class="stock-status in-stock">
                    <i class="bi bi-check-circle-fill"></i> In Stock
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                    <button class="btn-remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>

        <!-- Product 6 - Out of Stock -->
        <div class="product-card">
            <button class="wishlist-btn"><i class="bi bi-heart-fill"></i></button>
            <div class="product-image">
                <i class="bi bi-virus placeholder-icon"></i>
            </div>
            <div class="product-info">
                <div class="product-category">Personal Care</div>
                <h4 class="product-name">N95 Respiratory Masks (Box of 20)</h4>
                <div class="product-brand">By 3M • Medical Grade</div>
                <div class="product-pricing">
                    <span class="current-price">৳1,500</span>
                </div>
                <div class="stock-status out-of-stock">
                    <i class="bi bi-x-circle-fill"></i> Out of Stock
                </div>
                <div class="product-actions">
                    <button class="btn-add-cart" disabled><i class="bi bi-bell"></i> Notify Me</button>
                    <button class="btn-remove"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Wishlist Collections -->
    <div class="wishlist-collections">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-collection"></i> My Collections</h3>
            <span class="ai-badge">Organize Items</span>
        </div>
        <div class="collections-grid">
            <div class="collection-card">
                <div class="collection-icon"><i class="bi bi-capsule"></i></div>
                <div class="collection-name">Monthly Medicines</div>
                <div class="collection-count">8 items</div>
            </div>
            <div class="collection-card">
                <div class="collection-icon"><i class="bi bi-heart-pulse"></i></div>
                <div class="collection-name">Health Devices</div>
                <div class="collection-count">5 items</div>
            </div>
            <div class="collection-card">
                <div class="collection-icon"><i class="bi bi-droplet"></i></div>
                <div class="collection-name">Supplements</div>
                <div class="collection-count">6 items</div>
            </div>
            <div class="collection-card">
                <div class="collection-icon"><i class="bi bi-gift"></i></div>
                <div class="collection-name">Gift Ideas</div>
                <div class="collection-count">5 items</div>
            </div>
            <div class="collection-card add-collection">
                <div class="collection-icon"><i class="bi bi-plus-lg"></i></div>
                <div class="collection-name">Create New</div>
                <div class="collection-count">Collection</div>
            </div>
        </div>
    </div>

    <!-- AI Recommendations -->
    <div class="ai-recommendations">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-robot"></i> AI Recommendations</h3>
            <span class="ai-badge">Based on your wishlist</span>
        </div>
        <div class="recommendations-grid">
            <div class="recommendation-card">
                <div class="recommendation-image">
                    <i class="bi bi-capsule"></i>
                </div>
                <div class="recommendation-info">
                    <div class="recommendation-name">Multivitamin Complex</div>
                    <div class="recommendation-reason">Often bought with Omega-3</div>
                    <div class="recommendation-price">৳950</div>
                </div>
            </div>
            <div class="recommendation-card">
                <div class="recommendation-image">
                    <i class="bi bi-droplet-half"></i>
                </div>
                <div class="recommendation-info">
                    <div class="recommendation-name">Glucometer Strips (50)</div>
                    <div class="recommendation-reason">Works with your monitor</div>
                    <div class="recommendation-price">৳1,200</div>
                </div>
            </div>
            <div class="recommendation-card">
                <div class="recommendation-image">
                    <i class="bi bi-prescription2"></i>
                </div>
                <div class="recommendation-info">
                    <div class="recommendation-name">Pill Organizer Weekly</div>
                    <div class="recommendation-reason">For your medications</div>
                    <div class="recommendation-price">৳350</div>
                </div>
            </div>
            <div class="recommendation-card">
                <div class="recommendation-image">
                    <i class="bi bi-thermometer-half"></i>
                </div>
                <div class="recommendation-info">
                    <div class="recommendation-name">Infrared Thermometer</div>
                    <div class="recommendation-reason">Popular health device</div>
                    <div class="recommendation-price">৳1,800</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
