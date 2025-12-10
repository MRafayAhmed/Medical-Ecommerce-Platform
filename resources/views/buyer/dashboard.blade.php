@extends('layouts.buyer')

@section('title', 'Buyer Dashboard - Medi-Ecom')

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

    .ai-chat-widget input::placeholder {
        color: #666;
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

    /* WELCOME HEADER - Component 1 */
    .welcome-header {
        background: linear-gradient(135deg, #1a1f36 0%, #252d48 100%);
        border-radius: var(--border-radius);
        padding: 30px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .welcome-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }

    .welcome-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .welcome-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 3px solid rgba(255,255,255,0.3);
        object-fit: cover;
    }

    .welcome-info h2 {
        margin: 0 0 5px 0;
        font-size: 26px;
        font-weight: 600;
    }

    .welcome-info p {
        margin: 0;
        opacity: 0.8;
        font-size: 14px;
    }

    .welcome-stats {
        display: flex;
        gap: 30px;
    }

    .welcome-stat {
        text-align: center;
        padding: 10px 20px;
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
    }

    .welcome-stat h3 {
        margin: 0;
        font-size: 24px;
    }

    .welcome-stat span {
        font-size: 12px;
        opacity: 0.8;
    }

    .welcome-quick-links {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .quick-link-btn {
        padding: 8px 16px;
        background: rgba(255,255,255,0.15);
        border: none;
        border-radius: 20px;
        color: white;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
    }

    .quick-link-btn:hover {
        background: rgba(255,255,255,0.25);
    }

    /* SECTION TITLES */
    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 25px 0 15px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: var(--primary);
    }

    .section-title .ai-badge {
        background: var(--ai-gradient);
        color: white;
        font-size: 10px;
        padding: 3px 8px;
        border-radius: 10px;
        font-weight: 500;
    }

    /* GRID LAYOUTS */
    .grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }

    .grid-5 {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
    }

    /* CARDS */
    .card {
        background: var(--card-bg);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow);
        padding: 20px;
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: var(--shadow-hover);
        transform: translateY(-3px);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .card-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
    }

    /* ORDER OVERVIEW - Component 3 */
    .order-card {
        text-align: center;
        cursor: pointer;
        border-left: 4px solid transparent;
    }

    .order-card.active { border-left-color: var(--primary); }
    .order-card.completed { border-left-color: var(--success); }
    .order-card.pending { border-left-color: var(--warning); }
    .order-card.cancelled { border-left-color: var(--danger); }
    .order-card.returns { border-left-color: var(--info); }

    .order-card .icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-size: 22px;
    }

    .order-card.active .icon { background: rgba(13, 110, 253, 0.1); color: var(--primary); }
    .order-card.completed .icon { background: rgba(25, 135, 84, 0.1); color: var(--success); }
    .order-card.pending .icon { background: rgba(255, 193, 7, 0.1); color: var(--warning); }
    .order-card.cancelled .icon { background: rgba(220, 53, 69, 0.1); color: var(--danger); }
    .order-card.returns .icon { background: rgba(13, 202, 240, 0.1); color: var(--info); }

    .order-card h3 {
        font-size: 28px;
        margin: 0;
        color: var(--text-dark);
    }

    .order-card span {
        font-size: 12px;
        color: var(--text-muted);
    }

    /* AI PRODUCT SUGGESTIONS - Component 2 */
    .ai-product-card {
        position: relative;
        overflow: hidden;
    }

    .ai-product-card .ai-tag {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--ai-gradient);
        color: white;
        font-size: 10px;
        padding: 3px 8px;
        border-radius: 10px;
    }

    .product-image {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin: 0 auto 10px;
        display: block;
    }

    .product-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0 0 5px 0;
        text-align: center;
    }

    .product-reason {
        font-size: 11px;
        color: var(--text-muted);
        text-align: center;
        margin-bottom: 10px;
    }

    .product-price {
        font-size: 16px;
        font-weight: 700;
        color: var(--primary);
        text-align: center;
        margin-bottom: 10px;
    }

    .btn-add-cart {
        width: 100%;
        padding: 8px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-add-cart:hover {
        background: var(--primary-dark);
    }

    /* QUICK ACCESS - Component 4 */
    .quick-access-card {
        display: flex;
        align-items: center;
        gap: 15px;
        cursor: pointer;
    }

    .quick-access-card .icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .quick-access-card .icon.prescription { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .quick-access-card .icon.saved { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
    .quick-access-card .icon.recent { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
    .quick-access-card .icon.upload { background: var(--health-gradient); color: white; }

    .quick-access-card h4 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .quick-access-card p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    /* AI PRESCRIPTION INSIGHTS - Component 5 */
    .prescription-insight-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
    }

    .prescription-insight-card h4 {
        margin: 0 0 15px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .insight-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: rgba(255,255,255,0.15);
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .insight-item i {
        font-size: 18px;
    }

    .insight-item span {
        font-size: 13px;
    }

    .insight-item.warning {
        background: rgba(255, 193, 7, 0.3);
    }

    .insight-item.success {
        background: rgba(25, 135, 84, 0.3);
    }

    /* HEALTH SPENDING - Component 6 */
    .chart-container {
        height: 250px;
        position: relative;
    }

    .spending-summary {
        display: flex;
        justify-content: space-around;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .spending-item {
        text-align: center;
    }

    .spending-item h4 {
        margin: 0;
        font-size: 18px;
        color: var(--text-dark);
    }

    .spending-item span {
        font-size: 12px;
        color: var(--text-muted);
    }

    /* REFILL REMINDERS - Component 8 */
    .refill-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px;
        background: #fff8e6;
        border-radius: 10px;
        margin-bottom: 10px;
        border-left: 4px solid var(--warning);
    }

    .refill-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .refill-info img {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }

    .refill-info h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
    }

    .refill-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .btn-reorder {
        padding: 8px 16px;
        background: var(--warning);
        color: #000;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    /* WISHLIST - Component 9 */
    .wishlist-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .wishlist-item:last-child {
        border-bottom: none;
    }

    .wishlist-item img {
        width: 50px;
        height: 50px;
        object-fit: contain;
        background: #f5f5f5;
        border-radius: 8px;
        padding: 5px;
    }

    .wishlist-item h5 {
        margin: 0 0 3px 0;
        font-size: 13px;
    }

    .wishlist-item span {
        font-size: 14px;
        font-weight: 600;
        color: var(--primary);
    }

    /* VERIFICATION STATUS - Component 10 */
    .verification-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    .verification-item:last-child {
        border-bottom: none;
    }

    .verification-item.verified i {
        color: var(--success);
    }

    .verification-item.pending i {
        color: var(--warning);
    }

    .verification-item.missing i {
        color: var(--danger);
    }

    .verification-item span {
        font-size: 13px;
    }

    /* QUICK ACTIONS - Component 11 */
    .action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: white;
        border: 2px dashed #ddd;
        border-radius: var(--border-radius);
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        color: var(--text-dark);
    }

    .action-btn:hover {
        border-color: var(--primary);
        background: rgba(13, 110, 253, 0.05);
    }

    .action-btn i {
        font-size: 28px;
        color: var(--primary);
        margin-bottom: 10px;
    }

    .action-btn span {
        font-size: 13px;
        text-align: center;
    }

    /* NOTIFICATIONS - Component 12 */
    .notification-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .notification-icon.order { background: rgba(13, 110, 253, 0.1); color: var(--primary); }
    .notification-icon.ai { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    .notification-icon.price { background: rgba(25, 135, 84, 0.1); color: var(--success); }
    .notification-icon.reminder { background: rgba(255, 193, 7, 0.1); color: var(--warning); }

    .notification-content h5 {
        margin: 0 0 3px 0;
        font-size: 13px;
    }

    .notification-content p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .notification-time {
        font-size: 11px;
        color: var(--text-muted);
        white-space: nowrap;
    }

    /* OFFERS - Component 13 */
    .offer-card {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
        padding: 20px;
        border-radius: var(--border-radius);
        text-align: center;
        cursor: pointer;
        transition: transform 0.3s;
    }

    .offer-card:hover {
        transform: scale(1.02);
    }

    .offer-card.diabetes {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .offer-card.first-order {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .offer-card h4 {
        margin: 0 0 5px 0;
        font-size: 22px;
    }

    .offer-card p {
        margin: 0;
        font-size: 13px;
        opacity: 0.9;
    }

    /* RECENT ACTIVITY - Component 14 */
    .activity-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .activity-dot.purchase { background: var(--success); }
    .activity-dot.wishlist { background: var(--danger); }
    .activity-dot.prescription { background: var(--primary); }
    .activity-dot.return { background: var(--warning); }

    .activity-content {
        flex: 1;
    }

    .activity-content p {
        margin: 0;
        font-size: 13px;
    }

    .activity-time {
        font-size: 11px;
        color: var(--text-muted);
    }

    /* STOCK ALERTS - Component 15 */
    .stock-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: #e8f5e9;
        border-radius: 8px;
        margin-bottom: 10px;
        border-left: 4px solid var(--success);
    }

    .stock-alert.low {
        background: #fff3e0;
        border-left-color: var(--warning);
    }

    .stock-alert img {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }

    .stock-alert h5 {
        margin: 0 0 3px 0;
        font-size: 13px;
    }

    .stock-alert p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    /* RESPONSIVE */
    @media (max-width: 1400px) {
        .grid-5 { grid-template-columns: repeat(4, 1fr); }
    }

    @media (max-width: 1200px) {
        .grid-4 { grid-template-columns: repeat(2, 1fr); }
        .grid-5 { grid-template-columns: repeat(3, 1fr); }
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
        .grid-3 { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .welcome-header { flex-direction: column; text-align: center; }
        .welcome-stats { margin-top: 20px; }
        .grid-2, .grid-3, .grid-4, .grid-5 { grid-template-columns: 1fr; }
    }
</style>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">🩺 Medi-Ecom</div>
    
    <div class="nav-section">
        <div class="nav-section-title">Main</div>
        <a href="{{ route('buyer.dashboard') }}" class="active"><i class="bi bi-house-door"></i><span>Dashboard</span></a>
        <a href="{{ route('buyer.orders') }}"><i class="bi bi-bag-check"></i><span>My Orders</span></a>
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

    <!-- Component 7: AI Chat Widget -->
    <div class="ai-chat-widget">
        <h5><i class="bi bi-robot"></i> Ask Medi-AI</h5>
        <input type="text" placeholder="e.g., Sugar-free cough syrup?">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <h4>Buyer Dashboard</h4>
        <div class="topbar-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Search medicines, health products...">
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

    <!-- Component 1: Welcome Header -->
    <div class="welcome-header">
        <div class="welcome-left">
            <img src="https://i.pravatar.cc/80?img=3" class="welcome-avatar" alt="Profile">
            <div class="welcome-info">
                <h2>Welcome back, John! 👋</h2>
                <p>Your AI-powered health assistant is ready to help you today.</p>
                <div class="welcome-quick-links">
                    <a href="{{ route('buyer.orders') }}" class="quick-link-btn"><i class="bi bi-cart3"></i> Orders</a>
                    <a href="{{ route('buyer.wishlist') }}" class="quick-link-btn"><i class="bi bi-heart"></i> Wishlist</a>
                    <a href="{{ route('buyer.support') }}" class="quick-link-btn"><i class="bi bi-headset"></i> Support</a>
                </div>
            </div>
        </div>
        <div class="welcome-stats">
            <div class="welcome-stat">
                <h3>12</h3>
                <span>Total Orders</span>
            </div>
            <div class="welcome-stat">
                <h3>Rs. 236,500</h3>
                <span>Total Spent</span>
            </div>
            <div class="welcome-stat">
                <h3>Rs. 33,600</h3>
                <span>Saved</span>
            </div>
        </div>
    </div>

    <!-- Component 3: Order Overview -->
    <h3 class="section-title"><i class="bi bi-box-seam"></i> Order Overview</h3>
    <div class="grid-5">
        <div class="card order-card active">
            <div class="icon"><i class="bi bi-truck"></i></div>
            <h3>3</h3>
            <span>Active Orders</span>
        </div>
        <div class="card order-card completed">
            <div class="icon"><i class="bi bi-check-circle"></i></div>
            <h3>24</h3>
            <span>Completed</span>
        </div>
        <div class="card order-card pending">
            <div class="icon"><i class="bi bi-clock"></i></div>
            <h3>2</h3>
            <span>Pending</span>
        </div>
        <div class="card order-card cancelled">
            <div class="icon"><i class="bi bi-x-circle"></i></div>
            <h3>1</h3>
            <span>Cancelled</span>
        </div>
        <div class="card order-card returns">
            <div class="icon"><i class="bi bi-arrow-return-left"></i></div>
            <h3>0</h3>
            <span>Returns</span>
        </div>
    </div>

    <!-- Component 2: AI Product Suggestions -->
    <h3 class="section-title"><i class="bi bi-robot"></i> AI-Powered Recommendations <span class="ai-badge">AI</span></h3>
    <div class="grid-4">
        <div class="card ai-product-card">
            <span class="ai-tag">Recommended</span>
            <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" class="product-image" alt="Vitamin C">
            <h4 class="product-name">Vitamin C 1000mg</h4>
            <p class="product-reason">Based on your past purchases</p>
            <p class="product-price">Rs. 3,600</p>
            <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
        </div>
        <div class="card ai-product-card">
            <span class="ai-tag">For Symptoms</span>
            <img src="https://cdn-icons-png.flaticon.com/512/3140/3140343.png" class="product-image" alt="Cold Medicine">
            <h4 class="product-name">Cold & Flu Relief</h4>
            <p class="product-reason">AI suggests for your symptoms</p>
            <p class="product-price">Rs. 2,350</p>
            <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
        </div>
        <div class="card ai-product-card">
            <span class="ai-tag">Restock</span>
            <img src="https://cdn-icons-png.flaticon.com/512/2965/2965560.png" class="product-image" alt="BP Monitor">
            <h4 class="product-name">Blood Pressure Strips</h4>
            <p class="product-reason">You may need to restock</p>
            <p class="product-price">Rs. 5,000</p>
            <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
        </div>
        <div class="card ai-product-card">
            <span class="ai-tag">Popular</span>
            <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" class="product-image" alt="Diabetes">
            <h4 class="product-name">Glucose Monitor</h4>
            <p class="product-reason">Popular in your area</p>
            <p class="product-price">Rs. 12,500</p>
            <button class="btn-add-cart"><i class="bi bi-cart-plus"></i> Add to Cart</button>
        </div>
    </div>

    <!-- Component 4: Quick Access Cards -->
    <h3 class="section-title"><i class="bi bi-lightning"></i> Quick Access</h3>
    <div class="grid-4">
        <div class="card quick-access-card">
            <div class="icon prescription"><i class="bi bi-file-earmark-medical"></i></div>
            <div>
                <h4>My Prescriptions</h4>
                <p>5 active prescriptions</p>
            </div>
        </div>
        <div class="card quick-access-card">
            <div class="icon saved"><i class="bi bi-heart"></i></div>
            <div>
                <h4>Saved Medicines</h4>
                <p>12 items saved</p>
            </div>
        </div>
        <div class="card quick-access-card">
            <div class="icon recent"><i class="bi bi-clock-history"></i></div>
            <div>
                <h4>Recently Viewed</h4>
                <p>8 products</p>
            </div>
        </div>
        <div class="card quick-access-card">
            <div class="icon upload"><i class="bi bi-upload"></i></div>
            <div>
                <h4>Upload Prescription</h4>
                <p>AI-powered OCR scan</p>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <!-- Left Column -->
        <div>
            <!-- Component 5: AI Prescription Insights -->
            <h3 class="section-title"><i class="bi bi-cpu"></i> AI Prescription Insights <span class="ai-badge">AI</span></h3>
            <div class="card prescription-insight-card">
                <h4><i class="bi bi-lightbulb"></i> Based on your recent prescription</h4>
                <div class="insight-item success">
                    <i class="bi bi-check-circle"></i>
                    <span>AI extracted 4 medicines from your prescription</span>
                </div>
                <div class="insight-item">
                    <i class="bi bi-arrow-down-circle"></i>
                    <span>3 cheaper alternatives found - Save up to Rs. 6,950</span>
                </div>
                <div class="insight-item warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    <span>Potential interaction: Aspirin + Ibuprofen</span>
                </div>
                <div class="insight-item">
                    <i class="bi bi-arrow-repeat"></i>
                    <span>1 medicine out of stock - substitute available</span>
                </div>
            </div>

            <!-- Component 6: Health Spending Analytics -->
            <h3 class="section-title"><i class="bi bi-graph-up"></i> Health Spending Analytics</h3>
            <div class="card">
                <div class="chart-container">
                    <canvas id="spendingChart"></canvas>
                </div>
                <div class="spending-summary">
                    <div class="spending-item">
                        <h4>Rs. 94,500</h4>
                        <span>This Month</span>
                    </div>
                    <div class="spending-item">
                        <h4>Rs. 23,650</h4>
                        <span>Saved</span>
                    </div>
                    <div class="spending-item">
                        <h4>18</h4>
                        <span>Orders</span>
                    </div>
                </div>
            </div>

            <!-- Component 8: Medicine Refill Reminders -->
            <h3 class="section-title"><i class="bi bi-bell"></i> Medicine Refill Reminders</h3>
            <div class="card">
                <div class="refill-card">
                    <div class="refill-info">
                        <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" alt="Medicine">
                        <div>
                            <h5>BP Tablets (Amlodipine)</h5>
                            <p>Purchased 30 days ago - Running low</p>
                        </div>
                    </div>
                    <button class="btn-reorder"><i class="bi bi-arrow-repeat"></i> Reorder</button>
                </div>
                <div class="refill-card">
                    <div class="refill-info">
                        <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" alt="Medicine">
                        <div>
                            <h5>Sugar Test Strips</h5>
                            <p>Only 5 strips remaining</p>
                        </div>
                    </div>
                    <button class="btn-reorder"><i class="bi bi-arrow-repeat"></i> Reorder</button>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div>
            <!-- Component 10: Verification Status -->
            <h3 class="section-title"><i class="bi bi-shield-check"></i> Verification Status</h3>
            <div class="card">
                <div class="verification-item verified">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Identity Verified</span>
                </div>
                <div class="verification-item verified">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Age Verified (for controlled medicines)</span>
                </div>
                <div class="verification-item pending">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Medical history incomplete</span>
                </div>
                <div class="verification-item missing">
                    <i class="bi bi-x-circle-fill"></i>
                    <span>Insurance details missing</span>
                </div>
            </div>

            <!-- Component 9: Wishlist -->
            <h3 class="section-title"><i class="bi bi-heart"></i> Saved Favorites</h3>
            <div class="card">
                <div class="wishlist-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" alt="Medicine">
                    <div>
                        <h5>Omega-3 Fish Oil Capsules</h5>
                        <span>Rs. 6,950</span>
                    </div>
                </div>
                <div class="wishlist-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965560.png" alt="Device">
                    <div>
                        <h5>Digital Thermometer Pro</h5>
                        <span>Rs. 5,550</span>
                    </div>
                </div>
                <div class="wishlist-item">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" alt="Medicine">
                    <div>
                        <h5>Multivitamin Daily Pack</h5>
                        <span>Rs. 8,900</span>
                    </div>
                </div>
            </div>

            <!-- Component 12: Notifications -->
            <h3 class="section-title"><i class="bi bi-bell"></i> Notifications</h3>
            <div class="card">
                <div class="notification-item">
                    <div class="notification-icon order"><i class="bi bi-truck"></i></div>
                    <div class="notification-content">
                        <h5>Order #12345 shipped</h5>
                        <p>Your order is on the way!</p>
                    </div>
                    <span class="notification-time">2h ago</span>
                </div>
                <div class="notification-item">
                    <div class="notification-icon ai"><i class="bi bi-robot"></i></div>
                    <div class="notification-content">
                        <h5>AI Suggestion</h5>
                        <p>Based on weather, consider Vitamin D</p>
                    </div>
                    <span class="notification-time">5h ago</span>
                </div>
                <div class="notification-item">
                    <div class="notification-icon price"><i class="bi bi-tag"></i></div>
                    <div class="notification-content">
                        <h5>Price Drop Alert</h5>
                        <p>Omega-3 is now 20% off!</p>
                    </div>
                    <span class="notification-time">1d ago</span>
                </div>
                <div class="notification-item">
                    <div class="notification-icon reminder"><i class="bi bi-clock"></i></div>
                    <div class="notification-content">
                        <h5>Refill Reminder</h5>
                        <p>Time to refill BP medicine</p>
                    </div>
                    <span class="notification-time">2d ago</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Component 11: Quick Actions -->
    <h3 class="section-title"><i class="bi bi-lightning-charge"></i> Quick Actions</h3>
    <div class="grid-4">
        <a href="{{ route('buyer.prescriptions') }}" class="action-btn">
            <i class="bi bi-upload"></i>
            <span>Upload Prescription<br>(AI OCR)</span>
        </a>
        <a href="{{ route('buyer.support') }}" class="action-btn">
            <i class="bi bi-headset"></i>
            <span>Contact Support</span>
        </a>
        <a href="{{ route('buyer.orders') }}" class="action-btn">
            <i class="bi bi-geo-alt"></i>
            <span>Track Order</span>
        </a>
        <a href="{{ route('buyer.medicines') }}" class="action-btn">
            <i class="bi bi-hospital"></i>
            <span>Emergency Pharmacy<br>Finder (AI)</span>
        </a>
    </div>

    <!-- Component 13: Featured Offers -->
    <h3 class="section-title"><i class="bi bi-gift"></i> Featured Medical Offers</h3>
    <div class="grid-3">
        <div class="offer-card diabetes">
            <h4>10% OFF</h4>
            <p>Diabetes Care Products</p>
        </div>
        <div class="offer-card first-order">
            <h4>FLAT 15% OFF</h4>
            <p>On Your First Order</p>
        </div>
        <div class="offer-card">
            <h4>FREE DELIVERY</h4>
            <p>Pharmacy Near You</p>
        </div>
    </div>

    <div class="grid-2">
        <!-- Component 14: Recent Activity -->
        <div>
            <h3 class="section-title"><i class="bi bi-activity"></i> Recent Activity</h3>
            <div class="card">
                <div class="activity-item">
                    <span class="activity-dot purchase"></span>
                    <div class="activity-content">
                        <p>Purchased <strong>Vitamin C Tablets</strong></p>
                    </div>
                    <span class="activity-time">2 hours ago</span>
                </div>
                <div class="activity-item">
                    <span class="activity-dot wishlist"></span>
                    <div class="activity-content">
                        <p>Added <strong>Omega-3</strong> to wishlist</p>
                    </div>
                    <span class="activity-time">5 hours ago</span>
                </div>
                <div class="activity-item">
                    <span class="activity-dot prescription"></span>
                    <div class="activity-content">
                        <p>Uploaded a <strong>prescription</strong> for scanning</p>
                    </div>
                    <span class="activity-time">1 day ago</span>
                </div>
                <div class="activity-item">
                    <span class="activity-dot return"></span>
                    <div class="activity-content">
                        <p>Started return for <strong>Order #12340</strong></p>
                    </div>
                    <span class="activity-time">3 days ago</span>
                </div>
            </div>
        </div>

        <!-- Component 15: Stock Alerts -->
        <div>
            <h3 class="section-title"><i class="bi bi-box-seam"></i> Medicine Stock Alerts</h3>
            <div class="card">
                <div class="stock-alert">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965567.png" alt="Medicine">
                    <div>
                        <h5>Vitamin D3 is back in stock!</h5>
                        <p>Your saved medicine is now available</p>
                    </div>
                </div>
                <div class="stock-alert low">
                    <img src="https://cdn-icons-png.flaticon.com/512/3140/3140343.png" alt="Medicine">
                    <div>
                        <h5>Only 3 left: Paracetamol 500mg</h5>
                        <p>Order soon before it runs out</p>
                    </div>
                </div>
                <div class="stock-alert">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" alt="Medicine">
                    <div>
                        <h5>Metformin restocked!</h5>
                        <p>Popular diabetes medicine available</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
// Health Spending Chart
const ctx = document.getElementById('spendingChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            label: 'Spending (Rs.)',
            data: [33360, 52820, 41700, 61160, 77840, 94500],
            borderColor: '#667eea',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            fill: true,
            tension: 0.4
        }, {
            label: 'Savings (Rs.)',
            data: [20, 35, 25, 45, 60, 85],
            borderColor: '#11998e',
            backgroundColor: 'rgba(17, 153, 142, 0.1)',
            fill: true,
            tension: 0.4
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
                beginAtZero: true
            }
        }
    }
});
</script>

@endsection
