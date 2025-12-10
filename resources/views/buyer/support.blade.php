@extends('layouts.buyer')

@section('title', 'Support - Medi-Ecom')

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

    /* Support Header */
    .support-header {
        background: var(--ai-gradient);
        border-radius: var(--border-radius);
        padding: 40px;
        color: white;
        margin-bottom: 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .support-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }

    .support-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }

    .support-header h2 {
        font-size: 32px;
        margin: 0 0 10px 0;
        position: relative;
        z-index: 1;
    }

    .support-header p {
        font-size: 16px;
        opacity: 0.9;
        margin: 0 0 25px 0;
        position: relative;
        z-index: 1;
    }

    .search-box {
        max-width: 600px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .search-box input {
        width: 100%;
        padding: 15px 50px 15px 20px;
        border: none;
        border-radius: 50px;
        font-size: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .search-box input:focus {
        outline: none;
    }

    .search-box button {
        position: absolute;
        right: 5px;
        top: 5px;
        bottom: 5px;
        width: 50px;
        border: none;
        background: var(--primary);
        color: white;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        transition: all 0.3s;
    }

    .search-box button:hover {
        background: var(--primary-dark);
    }

    /* Support Options */
    .support-options {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .support-option {
        background: white;
        border-radius: var(--border-radius);
        padding: 25px;
        text-align: center;
        box-shadow: var(--shadow);
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        color: var(--text-dark);
    }

    .support-option:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .support-option-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin: 0 auto 15px;
    }

    .support-option-icon.chat { background: rgba(13, 110, 253, 0.15); color: var(--primary); }
    .support-option-icon.call { background: rgba(25, 135, 84, 0.15); color: var(--success); }
    .support-option-icon.email { background: rgba(255, 193, 7, 0.15); color: var(--warning); }
    .support-option-icon.ticket { background: rgba(102, 126, 234, 0.15); color: #667eea; }

    .support-option h4 {
        margin: 0 0 5px 0;
        font-size: 16px;
    }

    .support-option p {
        margin: 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    /* Layout Grid */
    .support-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
    }

    /* Section Card */
    .section-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 25px;
        margin-bottom: 25px;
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

    /* FAQ Section */
    .faq-categories {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .faq-category {
        padding: 8px 20px;
        background: var(--bg-light);
        border-radius: 20px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
    }

    .faq-category:hover,
    .faq-category.active {
        background: var(--primary);
        color: white;
    }

    .faq-item {
        border: 1px solid #eee;
        border-radius: 10px;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .faq-question {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 20px;
        background: var(--bg-light);
        cursor: pointer;
        transition: all 0.3s;
    }

    .faq-question:hover {
        background: #e8ecf1;
    }

    .faq-question h5 {
        margin: 0;
        font-size: 14px;
        font-weight: 500;
        color: var(--text-dark);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .faq-question i {
        transition: transform 0.3s;
    }

    .faq-item.open .faq-question i {
        transform: rotate(180deg);
    }

    .faq-answer {
        padding: 0;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s;
    }

    .faq-item.open .faq-answer {
        padding: 15px 20px;
        max-height: 200px;
    }

    .faq-answer p {
        margin: 0;
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.7;
    }

    /* Help Articles */
    .help-articles {
        display: grid;
        gap: 15px;
    }

    .help-article {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
        text-decoration: none;
        color: var(--text-dark);
        transition: all 0.3s;
    }

    .help-article:hover {
        background: #e8ecf1;
        transform: translateX(5px);
    }

    .help-article-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: var(--primary);
        flex-shrink: 0;
    }

    .help-article-content h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
    }

    .help-article-content p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .help-article-arrow {
        margin-left: auto;
        color: var(--text-muted);
    }

    /* Contact Form */
    .contact-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .btn-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 15px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        background: var(--primary-dark);
    }

    /* Tickets */
    .ticket-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ticket-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .ticket-item:hover {
        background: #e8ecf1;
    }

    .ticket-status {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .ticket-status.open { background: var(--success); }
    .ticket-status.pending { background: var(--warning); }
    .ticket-status.closed { background: var(--secondary); }

    .ticket-info {
        flex: 1;
    }

    .ticket-info h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .ticket-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .ticket-badge {
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 500;
    }

    .ticket-badge.open { background: rgba(25, 135, 84, 0.15); color: var(--success); }
    .ticket-badge.pending { background: rgba(255, 193, 7, 0.15); color: #b38600; }
    .ticket-badge.closed { background: rgba(108, 117, 125, 0.15); color: var(--secondary); }

    /* Live Chat Widget */
    .live-chat {
        background: var(--ai-gradient);
        border-radius: var(--border-radius);
        padding: 20px;
        color: white;
        margin-bottom: 25px;
    }

    .live-chat-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .live-chat-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .live-chat-info h4 {
        margin: 0 0 3px 0;
        font-size: 16px;
    }

    .live-chat-info p {
        margin: 0;
        font-size: 12px;
        opacity: 0.8;
    }

    .online-indicator {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
    }

    .online-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #38ef7d;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .btn-chat {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px;
        background: white;
        color: #667eea;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-chat:hover {
        transform: scale(1.02);
    }

    /* Emergency Contact */
    .emergency-card {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border-radius: var(--border-radius);
        padding: 20px;
        color: white;
        margin-bottom: 25px;
    }

    .emergency-card h4 {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        margin: 0 0 15px 0;
    }

    .emergency-numbers {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .emergency-number {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: rgba(255,255,255,0.15);
        border-radius: 8px;
    }

    .emergency-number i {
        font-size: 18px;
    }

    .emergency-number span {
        font-size: 14px;
    }

    /* Contact Info */
    .contact-info-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .contact-info-item {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .contact-info-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        background: var(--bg-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: var(--primary);
    }

    .contact-info-text h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .contact-info-text p {
        margin: 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    /* Working Hours */
    .working-hours {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .working-hours h5 {
        font-size: 14px;
        color: var(--text-dark);
        margin: 0 0 15px 0;
    }

    .hours-grid {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .hours-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }

    .hours-row .day {
        color: var(--text-muted);
    }

    .hours-row .time {
        color: var(--text-dark);
        font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .support-options {
            grid-template-columns: repeat(2, 1fr);
        }
        .support-grid {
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

    @media (max-width: 576px) {
        .support-options {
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
        <a href="{{ route('buyer.reminders') }}"><i class="bi bi-calendar-check"></i><span>Reminders</span></a>
    </div>

    <div class="nav-section">
        <div class="nav-section-title">Account</div>
        <a href="{{ route('buyer.profile') }}"><i class="bi bi-person"></i><span>Profile</span></a>
        <a href="{{ route('buyer.settings') }}"><i class="bi bi-gear"></i><span>Settings</span></a>
        <a href="{{ route('buyer.support') }}" class="active"><i class="bi bi-headset"></i><span>Support</span></a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>

    <div class="ai-chat-widget">
        <h5><i class="bi bi-robot"></i> Ask Medi-AI</h5>
        <input type="text" placeholder="How can I help you?">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>Support Center</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Support</span>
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
    <!-- Support Header -->
    <div class="support-header">
        <h2>How can we help you?</h2>
        <p>Search our knowledge base or choose a support option below</p>
        <div class="search-box">
            <input type="text" placeholder="Search for help articles, FAQs...">
            <button><i class="bi bi-search"></i></button>
        </div>
    </div>

    <!-- Support Options -->
    <div class="support-options">
        <a href="#" class="support-option">
            <div class="support-option-icon chat">
                <i class="bi bi-chat-dots"></i>
            </div>
            <h4>Live Chat</h4>
            <p>Chat with our AI assistant</p>
        </a>
        <a href="tel:+8801712345678" class="support-option">
            <div class="support-option-icon call">
                <i class="bi bi-telephone"></i>
            </div>
            <h4>Call Us</h4>
            <p>Talk to support team</p>
        </a>
        <a href="mailto:support@medi-ecom.com" class="support-option">
            <div class="support-option-icon email">
                <i class="bi bi-envelope"></i>
            </div>
            <h4>Email Support</h4>
            <p>Get help via email</p>
        </a>
        <a href="#tickets" class="support-option">
            <div class="support-option-icon ticket">
                <i class="bi bi-ticket-perforated"></i>
            </div>
            <h4>Submit Ticket</h4>
            <p>Create a support ticket</p>
        </a>
    </div>

    <div class="support-grid">
        <div class="support-main">
            <!-- FAQ Section -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-question-circle"></i> Frequently Asked Questions</h3>
                </div>

                <div class="faq-categories">
                    <button class="faq-category active">All</button>
                    <button class="faq-category">Orders</button>
                    <button class="faq-category">Prescriptions</button>
                    <button class="faq-category">Payments</button>
                    <button class="faq-category">Delivery</button>
                    <button class="faq-category">Account</button>
                </div>

                <div class="faq-list">
                    <div class="faq-item open">
                        <div class="faq-question">
                            <h5><i class="bi bi-cart"></i> How do I track my order?</h5>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>You can track your order from the "My Orders" section in your dashboard. Click on any order to see detailed tracking information including real-time location updates and estimated delivery time.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <h5><i class="bi bi-file-medical"></i> How do I upload a prescription?</h5>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Go to the Prescriptions section and click "Upload Prescription". You can either take a photo directly or upload an existing image. Our AI will verify and process your prescription within minutes.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <h5><i class="bi bi-credit-card"></i> What payment methods are accepted?</h5>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>We accept all major payment methods including Credit/Debit cards (Visa, Mastercard), bKash, Nagad, Rocket, bank transfers, and Cash on Delivery (COD) for orders under ৳5000.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <h5><i class="bi bi-arrow-return-left"></i> What is the return policy?</h5>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>We accept returns within 7 days for unopened medicines and 24 hours for damaged products. Some medicines cannot be returned due to health regulations. Contact support for return requests.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-question">
                            <h5><i class="bi bi-truck"></i> How long does delivery take?</h5>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Standard delivery takes 2-4 business days. Express delivery (same day) is available in Karachi, Lahore, and Islamabad for orders placed before 2 PM. Emergency medicines can be delivered within 2-4 hours.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Help Articles -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-journal-text"></i> Popular Help Articles</h3>
                    <a href="#" style="color: var(--primary); text-decoration: none; font-size: 14px;">View All</a>
                </div>

                <div class="help-articles">
                    <a href="#" class="help-article">
                        <div class="help-article-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <div class="help-article-content">
                            <h5>How to Create an Account</h5>
                            <p>Step-by-step guide to register on Medi-Ecom</p>
                        </div>
                        <i class="bi bi-chevron-right help-article-arrow"></i>
                    </a>
                    <a href="#" class="help-article">
                        <div class="help-article-icon">
                            <i class="bi bi-capsule"></i>
                        </div>
                        <div class="help-article-content">
                            <h5>Ordering Prescription Medicines</h5>
                            <p>Learn how to order medicines that require prescriptions</p>
                        </div>
                        <i class="bi bi-chevron-right help-article-arrow"></i>
                    </a>
                    <a href="#" class="help-article">
                        <div class="help-article-icon">
                            <i class="bi bi-bell"></i>
                        </div>
                        <div class="help-article-content">
                            <h5>Setting Up Medicine Reminders</h5>
                            <p>Never miss a dose with AI-powered reminders</p>
                        </div>
                        <i class="bi bi-chevron-right help-article-arrow"></i>
                    </a>
                    <a href="#" class="help-article">
                        <div class="help-article-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="help-article-content">
                            <h5>Securing Your Account</h5>
                            <p>Best practices for keeping your health data safe</p>
                        </div>
                        <i class="bi bi-chevron-right help-article-arrow"></i>
                    </a>
                </div>
            </div>

            <!-- Submit Ticket -->
            <div class="section-card" id="tickets">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-ticket-perforated"></i> Submit a Support Ticket</h3>
                </div>

                <form class="contact-form">
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" placeholder="Brief description of your issue">
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select>
                            <option value="">Select a category</option>
                            <option value="order">Order Issue</option>
                            <option value="delivery">Delivery Problem</option>
                            <option value="payment">Payment Issue</option>
                            <option value="prescription">Prescription Help</option>
                            <option value="refund">Refund Request</option>
                            <option value="account">Account Issue</option>
                            <option value="technical">Technical Problem</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Order ID (if applicable)</label>
                        <input type="text" placeholder="e.g., ORD-2024-001">
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea placeholder="Please describe your issue in detail..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Attach Files (optional)</label>
                        <input type="file" multiple>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-send"></i> Submit Ticket
                    </button>
                </form>
            </div>
        </div>

        <div class="support-sidebar">
            <!-- Live Chat Widget -->
            <div class="live-chat">
                <div class="live-chat-header">
                    <div class="live-chat-avatar">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div class="live-chat-info">
                        <h4>Medi-AI Assistant</h4>
                        <div class="online-indicator">
                            <span class="online-dot"></span>
                            <span>Online 24/7</span>
                        </div>
                    </div>
                </div>
                <p style="font-size: 13px; opacity: 0.9; margin: 0 0 15px 0;">Get instant answers to your questions with our AI-powered assistant.</p>
                <button class="btn-chat">
                    <i class="bi bi-chat-dots"></i> Start Chat
                </button>
            </div>

            <!-- Emergency Contact -->
            <div class="emergency-card">
                <h4><i class="bi bi-exclamation-triangle-fill"></i> Emergency Contacts</h4>
                <div class="emergency-numbers">
                    <div class="emergency-number">
                        <i class="bi bi-telephone-fill"></i>
                        <span>999 - National Emergency</span>
                    </div>
                    <div class="emergency-number">
                        <i class="bi bi-hospital-fill"></i>
                        <span>16263 - Health Helpline</span>
                    </div>
                    <div class="emergency-number">
                        <i class="bi bi-capsule"></i>
                        <span>01800-123456 - Poison Control</span>
                    </div>
                </div>
            </div>

            <!-- My Tickets -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-inbox"></i> My Tickets</h3>
                </div>

                <div class="ticket-list">
                    <div class="ticket-item">
                        <div class="ticket-status open"></div>
                        <div class="ticket-info">
                            <h5>Order delayed - #TKT-001</h5>
                            <p>Submitted 2 hours ago</p>
                        </div>
                        <span class="ticket-badge open">Open</span>
                    </div>
                    <div class="ticket-item">
                        <div class="ticket-status pending"></div>
                        <div class="ticket-info">
                            <h5>Refund request - #TKT-002</h5>
                            <p>Submitted 1 day ago</p>
                        </div>
                        <span class="ticket-badge pending">Pending</span>
                    </div>
                    <div class="ticket-item">
                        <div class="ticket-status closed"></div>
                        <div class="ticket-info">
                            <h5>Payment issue - #TKT-003</h5>
                            <p>Resolved 3 days ago</p>
                        </div>
                        <span class="ticket-badge closed">Closed</span>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-geo-alt"></i> Contact Info</h3>
                </div>

                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Phone</h5>
                            <p>+880 1712-345678</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Email</h5>
                            <p>support@medi-ecom.com</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <div class="contact-info-text">
                            <h5>Address</h5>
                            <p>DHA Phase 6, Lahore 54792</p>
                        </div>
                    </div>
                </div>

                <div class="working-hours">
                    <h5>Working Hours</h5>
                    <div class="hours-grid">
                        <div class="hours-row">
                            <span class="day">Saturday - Thursday</span>
                            <span class="time">9:00 AM - 10:00 PM</span>
                        </div>
                        <div class="hours-row">
                            <span class="day">Friday</span>
                            <span class="time">2:00 PM - 10:00 PM</span>
                        </div>
                        <div class="hours-row">
                            <span class="day">Live Chat (AI)</span>
                            <span class="time">24/7</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // FAQ Toggle
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const item = question.parentElement;
            item.classList.toggle('open');
        });
    });

    // FAQ Category Filter
    document.querySelectorAll('.faq-category').forEach(cat => {
        cat.addEventListener('click', () => {
            document.querySelectorAll('.faq-category').forEach(c => c.classList.remove('active'));
            cat.classList.add('active');
        });
    });
</script>

@endsection
