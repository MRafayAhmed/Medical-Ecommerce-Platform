@extends('layouts.buyer')

@section('title', 'Settings - Medi-Ecom')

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

    /* Settings Layout */
    .settings-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 30px;
    }

    /* Settings Navigation */
    .settings-nav {
        background: white;
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: var(--shadow);
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .settings-nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .settings-nav-item:hover {
        background: var(--bg-light);
    }

    .settings-nav-item.active {
        background: var(--primary);
        color: white;
    }

    .settings-nav-item i {
        font-size: 20px;
    }

    .settings-nav-item span {
        font-size: 14px;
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
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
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

    .section-subtitle {
        font-size: 13px;
        color: var(--text-muted);
        margin-top: 5px;
    }

    /* Settings Items */
    .settings-group {
        margin-bottom: 25px;
    }

    .settings-group-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 15px;
    }

    .settings-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .settings-item-info {
        flex: 1;
    }

    .settings-item-info h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .settings-item-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    /* Toggle Switch */
    .toggle-switch {
        position: relative;
        width: 50px;
        height: 26px;
    }

    .toggle-switch input {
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
        background: #ccc;
        border-radius: 34px;
        transition: 0.4s;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background: white;
        border-radius: 50%;
        transition: 0.4s;
    }

    .toggle-switch input:checked + .toggle-slider {
        background: var(--primary);
    }

    .toggle-switch input:checked + .toggle-slider:before {
        transform: translateX(24px);
    }

    /* Select Dropdown */
    .settings-select {
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        min-width: 150px;
        background: white;
        cursor: pointer;
    }

    .settings-select:focus {
        outline: none;
        border-color: var(--primary);
    }

    /* Security Items */
    .security-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: var(--bg-light);
        border-radius: 10px;
        margin-bottom: 15px;
    }

    .security-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .security-icon.password { background: rgba(13, 110, 253, 0.15); color: var(--primary); }
    .security-icon.twofa { background: rgba(25, 135, 84, 0.15); color: var(--success); }
    .security-icon.sessions { background: rgba(255, 193, 7, 0.15); color: var(--warning); }
    .security-icon.delete { background: rgba(220, 53, 69, 0.15); color: var(--danger); }

    .security-info {
        flex: 1;
    }

    .security-info h5 {
        margin: 0 0 5px 0;
        font-size: 15px;
        color: var(--text-dark);
    }

    .security-info p {
        margin: 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .security-status {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        margin-top: 5px;
    }

    .security-status.enabled {
        color: var(--success);
    }

    .security-status.disabled {
        color: var(--danger);
    }

    .btn-security {
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
    }

    .btn-security.primary {
        background: var(--primary);
        color: white;
    }

    .btn-security.primary:hover {
        background: var(--primary-dark);
    }

    .btn-security.danger {
        background: white;
        color: var(--danger);
        border: 1px solid var(--danger);
    }

    .btn-security.danger:hover {
        background: var(--danger);
        color: white;
    }

    /* Privacy Settings */
    .privacy-level {
        display: flex;
        gap: 15px;
        margin-top: 15px;
    }

    .privacy-option {
        flex: 1;
        padding: 15px;
        border: 2px solid #ddd;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .privacy-option:hover {
        border-color: var(--primary);
    }

    .privacy-option.active {
        border-color: var(--primary);
        background: rgba(13, 110, 253, 0.05);
    }

    .privacy-option i {
        font-size: 28px;
        color: var(--primary);
        margin-bottom: 10px;
    }

    .privacy-option h5 {
        margin: 0 0 5px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .privacy-option p {
        margin: 0;
        font-size: 11px;
        color: var(--text-muted);
    }

    /* Theme Selection */
    .theme-options {
        display: flex;
        gap: 15px;
        margin-top: 15px;
    }

    .theme-option {
        flex: 1;
        padding: 20px;
        border: 2px solid #ddd;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
        text-align: center;
    }

    .theme-option:hover {
        border-color: var(--primary);
    }

    .theme-option.active {
        border-color: var(--primary);
    }

    .theme-preview {
        height: 80px;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .theme-preview.light {
        background: linear-gradient(135deg, #f0f4f8 0%, #e0e8f0 100%);
        border: 1px solid #ddd;
    }

    .theme-preview.dark {
        background: linear-gradient(135deg, #1a1f36 0%, #252d48 100%);
    }

    .theme-preview.auto {
        background: linear-gradient(90deg, #f0f4f8 50%, #1a1f36 50%);
    }

    .theme-option h5 {
        margin: 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    /* Connected Accounts */
    .connected-account {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .connected-account img {
        width: 40px;
        height: 40px;
        border-radius: 8px;
    }

    .connected-account-info {
        flex: 1;
    }

    .connected-account-info h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .connected-account-info p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .btn-disconnect {
        padding: 8px 15px;
        background: white;
        color: var(--danger);
        border: 1px solid var(--danger);
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-disconnect:hover {
        background: var(--danger);
        color: white;
    }

    .btn-connect {
        padding: 8px 15px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-connect:hover {
        background: var(--primary-dark);
    }

    /* Language Selection */
    .language-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 15px;
    }

    .language-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .language-option:hover {
        border-color: var(--primary);
    }

    .language-option.active {
        border-color: var(--primary);
        background: rgba(13, 110, 253, 0.05);
    }

    .language-option span {
        font-size: 14px;
    }

    /* Save Button */
    .save-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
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

    .save-btn:hover {
        background: var(--primary-dark);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .settings-layout {
            grid-template-columns: 1fr;
        }
        .settings-nav {
            position: static;
            display: flex;
            overflow-x: auto;
            gap: 10px;
            padding: 15px;
        }
        .settings-nav-item {
            white-space: nowrap;
            margin-bottom: 0;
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
        .theme-options {
            flex-direction: column;
        }
        .privacy-level {
            flex-direction: column;
        }
        .language-grid {
            grid-template-columns: repeat(2, 1fr);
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
        <a href="{{ route('buyer.settings') }}" class="active"><i class="bi bi-gear"></i><span>Settings</span></a>
        <a href="{{ route('buyer.support') }}"><i class="bi bi-headset"></i><span>Support</span></a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>

    <div class="ai-chat-widget">
        <h5><i class="bi bi-robot"></i> Ask Medi-AI</h5>
        <input type="text" placeholder="Help with settings...">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>Settings</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Settings</span>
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
    <div class="settings-layout">
        <!-- Settings Navigation -->
        <div class="settings-nav">
            <div class="settings-nav-item active">
                <i class="bi bi-gear"></i>
                <span>General</span>
            </div>
            <div class="settings-nav-item">
                <i class="bi bi-bell"></i>
                <span>Notifications</span>
            </div>
            <div class="settings-nav-item">
                <i class="bi bi-shield-lock"></i>
                <span>Security</span>
            </div>
            <div class="settings-nav-item">
                <i class="bi bi-eye"></i>
                <span>Privacy</span>
            </div>
            <div class="settings-nav-item">
                <i class="bi bi-palette"></i>
                <span>Appearance</span>
            </div>
            <div class="settings-nav-item">
                <i class="bi bi-link-45deg"></i>
                <span>Connected</span>
            </div>
        </div>

        <!-- Settings Content -->
        <div class="settings-content">
            <!-- General Settings -->
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <h3 class="section-title"><i class="bi bi-gear"></i> General Settings</h3>
                        <p class="section-subtitle">Manage your account preferences</p>
                    </div>
                </div>

                <div class="settings-group">
                    <div class="settings-group-title">Language & Region</div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Language</h5>
                            <p>Select your preferred language</p>
                        </div>
                        <select class="settings-select">
                            <option value="en" selected>English</option>
                            <option value="bn">বাংলা (Bengali)</option>
                            <option value="hi">हिंदी (Hindi)</option>
                            <option value="ar">العربية (Arabic)</option>
                        </select>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Currency</h5>
                            <p>Display prices in your preferred currency</p>
                        </div>
                        <select class="settings-select">
                            <option value="pkr" selected>Rs. PKR</option>
                            <option value="usd">$ USD</option>
                            <option value="inr">₹ INR</option>
                            <option value="gbp">£ GBP</option>
                        </select>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Time Zone</h5>
                            <p>Your local time zone for reminders</p>
                        </div>
                        <select class="settings-select">
                            <option value="asia/karachi" selected>Asia/Karachi (GMT+5)</option>
                            <option value="asia/kolkata">Asia/Kolkata (GMT+5:30)</option>
                            <option value="utc">UTC (GMT+0)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Notification Settings -->
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <h3 class="section-title"><i class="bi bi-bell"></i> Notification Settings</h3>
                        <p class="section-subtitle">Control how you receive updates</p>
                    </div>
                </div>

                <div class="settings-group">
                    <div class="settings-group-title">Email Notifications</div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Order Updates</h5>
                            <p>Receive updates about your orders</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Prescription Alerts</h5>
                            <p>Get notified when prescriptions expire</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Promotional Emails</h5>
                            <p>Special offers and discounts</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Health Tips</h5>
                            <p>Weekly health tips and advice</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="settings-group">
                    <div class="settings-group-title">Push Notifications</div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Medicine Reminders</h5>
                            <p>Get reminded to take your medicines</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Refill Alerts</h5>
                            <p>Notify when medicines need refilling</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Price Drop Alerts</h5>
                            <p>Alert when wishlist items go on sale</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="settings-group">
                    <div class="settings-group-title">SMS Notifications</div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Order Delivery SMS</h5>
                            <p>Receive SMS when order is out for delivery</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>OTP & Security</h5>
                            <p>Required for account security</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked disabled>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <h3 class="section-title"><i class="bi bi-shield-lock"></i> Security Settings</h3>
                        <p class="section-subtitle">Protect your account</p>
                    </div>
                </div>

                <div class="security-item">
                    <div class="security-icon password">
                        <i class="bi bi-key"></i>
                    </div>
                    <div class="security-info">
                        <h5>Password</h5>
                        <p>Last changed 30 days ago</p>
                        <div class="security-status enabled">
                            <i class="bi bi-check-circle-fill"></i> Strong password
                        </div>
                    </div>
                    <button class="btn-security primary">Change Password</button>
                </div>

                <div class="security-item">
                    <div class="security-icon twofa">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="security-info">
                        <h5>Two-Factor Authentication</h5>
                        <p>Add an extra layer of security</p>
                        <div class="security-status enabled">
                            <i class="bi bi-check-circle-fill"></i> Enabled via SMS
                        </div>
                    </div>
                    <button class="btn-security primary">Manage 2FA</button>
                </div>

                <div class="security-item">
                    <div class="security-icon sessions">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <div class="security-info">
                        <h5>Active Sessions</h5>
                        <p>3 devices currently logged in</p>
                    </div>
                    <button class="btn-security primary">View Sessions</button>
                </div>

                <div class="security-item">
                    <div class="security-icon delete">
                        <i class="bi bi-trash3"></i>
                    </div>
                    <div class="security-info">
                        <h5>Delete Account</h5>
                        <p>Permanently delete your account and data</p>
                    </div>
                    <button class="btn-security danger">Delete Account</button>
                </div>
            </div>

            <!-- Privacy Settings -->
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <h3 class="section-title"><i class="bi bi-eye"></i> Privacy Settings</h3>
                        <p class="section-subtitle">Control your data and privacy</p>
                    </div>
                </div>

                <div class="settings-group">
                    <div class="settings-group-title">Data Privacy</div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Health Data Sharing</h5>
                            <p>Share health data with doctors for better recommendations</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>AI Personalization</h5>
                            <p>Allow AI to analyze your data for better suggestions</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Order History Analytics</h5>
                            <p>Use order history for recommendations</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <div class="settings-group">
                    <div class="settings-group-title">Profile Visibility</div>
                    <div class="privacy-level">
                        <div class="privacy-option active">
                            <i class="bi bi-lock"></i>
                            <h5>Private</h5>
                            <p>Only you can see your profile</p>
                        </div>
                        <div class="privacy-option">
                            <i class="bi bi-people"></i>
                            <h5>Friends</h5>
                            <p>Visible to connected users</p>
                        </div>
                        <div class="privacy-option">
                            <i class="bi bi-globe"></i>
                            <h5>Public</h5>
                            <p>Visible to everyone</p>
                        </div>
                    </div>
                </div>

                <div class="settings-item" style="margin-top: 20px;">
                    <div class="settings-item-info">
                        <h5>Download My Data</h5>
                        <p>Get a copy of all your data</p>
                    </div>
                    <button class="btn-security primary">Request Data</button>
                </div>
            </div>

            <!-- Appearance Settings -->
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <h3 class="section-title"><i class="bi bi-palette"></i> Appearance</h3>
                        <p class="section-subtitle">Customize how the app looks</p>
                    </div>
                </div>

                <div class="settings-group">
                    <div class="settings-group-title">Theme</div>
                    <div class="theme-options">
                        <div class="theme-option active">
                            <div class="theme-preview light"></div>
                            <h5>Light</h5>
                        </div>
                        <div class="theme-option">
                            <div class="theme-preview dark"></div>
                            <h5>Dark</h5>
                        </div>
                        <div class="theme-option">
                            <div class="theme-preview auto"></div>
                            <h5>Auto</h5>
                        </div>
                    </div>
                </div>

                <div class="settings-group" style="margin-top: 25px;">
                    <div class="settings-group-title">Display</div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Font Size</h5>
                            <p>Adjust text size</p>
                        </div>
                        <select class="settings-select">
                            <option value="small">Small</option>
                            <option value="medium" selected>Medium</option>
                            <option value="large">Large</option>
                        </select>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Compact Mode</h5>
                            <p>Show more content on screen</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="settings-item">
                        <div class="settings-item-info">
                            <h5>Animations</h5>
                            <p>Enable smooth animations</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Connected Accounts -->
            <div class="section-card">
                <div class="section-header">
                    <div>
                        <h3 class="section-title"><i class="bi bi-link-45deg"></i> Connected Accounts</h3>
                        <p class="section-subtitle">Manage your linked accounts</p>
                    </div>
                </div>

                <div class="connected-account">
                    <img src="https://cdn-icons-png.flaticon.com/512/2991/2991148.png" alt="Google">
                    <div class="connected-account-info">
                        <h5>Google</h5>
                        <p>john.doe@gmail.com</p>
                    </div>
                    <button class="btn-disconnect">Disconnect</button>
                </div>

                <div class="connected-account">
                    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
                    <div class="connected-account-info">
                        <h5>Facebook</h5>
                        <p>Not connected</p>
                    </div>
                    <button class="btn-connect">Connect</button>
                </div>

                <div class="connected-account">
                    <img src="https://cdn-icons-png.flaticon.com/512/152/152752.png" alt="Apple">
                    <div class="connected-account-info">
                        <h5>Apple</h5>
                        <p>Not connected</p>
                    </div>
                    <button class="btn-connect">Connect</button>
                </div>

                <div class="connected-account">
                    <img src="https://cdn-icons-png.flaticon.com/512/3820/3820331.png" alt="Health App">
                    <div class="connected-account-info">
                        <h5>Health App</h5>
                        <p>Syncing health data</p>
                    </div>
                    <button class="btn-disconnect">Disconnect</button>
                </div>
            </div>

            <!-- Save Button -->
            <button class="save-btn">
                <i class="bi bi-check-lg"></i> Save All Settings
            </button>
        </div>
    </div>
</div>

@endsection
