@extends('layouts.buyer')

@section('title', 'My Prescriptions - Medi-Ecom')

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
        --prescription-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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

    .btn-upload {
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

    .btn-upload:hover {
        background: var(--primary-dark);
    }

    .btn-scan {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: var(--ai-gradient);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-scan:hover {
        transform: scale(1.02);
    }

    /* Prescription Stats */
    .prescription-stats {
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

    /* AI Prescription Scanner */
    .ai-scanner-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: var(--border-radius);
        padding: 30px;
        margin-bottom: 30px;
        color: white;
    }

    .scanner-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .scanner-header i {
        font-size: 36px;
    }

    .scanner-header h3 {
        margin: 0;
        font-size: 22px;
    }

    .scanner-header p {
        margin: 5px 0 0 0;
        opacity: 0.9;
        font-size: 14px;
    }

    .upload-zone {
        background: rgba(255,255,255,0.1);
        border: 2px dashed rgba(255,255,255,0.4);
        border-radius: 12px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .upload-zone:hover {
        background: rgba(255,255,255,0.15);
        border-color: rgba(255,255,255,0.6);
    }

    .upload-zone i {
        font-size: 48px;
        margin-bottom: 15px;
        display: block;
    }

    .upload-zone h4 {
        margin: 0 0 8px 0;
        font-size: 18px;
    }

    .upload-zone p {
        margin: 0;
        opacity: 0.8;
        font-size: 13px;
    }

    .upload-options {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
    }

    .upload-option {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: white;
        color: #667eea;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: transform 0.3s;
    }

    .upload-option:hover {
        transform: scale(1.05);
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

    .filter-tabs {
        display: flex;
        gap: 10px;
    }

    .filter-btn {
        padding: 8px 16px;
        border: none;
        border-radius: 20px;
        background: var(--bg-light);
        color: var(--text-muted);
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: var(--primary);
        color: white;
    }

    /* Prescription Cards */
    .prescription-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
    }

    .prescription-card {
        background: var(--bg-light);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s;
        border: 2px solid transparent;
    }

    .prescription-card:hover {
        border-color: var(--primary);
        transform: translateY(-3px);
    }

    .prescription-card.expiring {
        border-left: 4px solid var(--warning);
    }

    .prescription-card.expired {
        border-left: 4px solid var(--danger);
        opacity: 0.7;
    }

    .prescription-header {
        background: white;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e0e0e0;
    }

    .prescription-id {
        font-weight: 600;
        color: var(--text-dark);
    }

    .prescription-status {
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 500;
    }

    .prescription-status.active {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .prescription-status.expiring {
        background: rgba(255, 193, 7, 0.15);
        color: #b38600;
    }

    .prescription-status.expired {
        background: rgba(220, 53, 69, 0.15);
        color: var(--danger);
    }

    .prescription-body {
        padding: 20px;
    }

    .doctor-info {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .doctor-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .doctor-details h4 {
        margin: 0 0 3px 0;
        font-size: 15px;
        color: var(--text-dark);
    }

    .doctor-details p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .prescription-medicines {
        margin-bottom: 15px;
    }

    .medicine-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        background: white;
        border-radius: 15px;
        font-size: 12px;
        margin: 3px;
        color: var(--text-dark);
    }

    .medicine-tag i {
        color: var(--primary);
    }

    .prescription-dates {
        display: flex;
        gap: 20px;
        font-size: 12px;
        color: var(--text-muted);
        margin-bottom: 15px;
    }

    .prescription-dates span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .prescription-dates i {
        color: var(--primary);
    }

    .prescription-actions {
        display: flex;
        gap: 10px;
    }

    .prescription-actions button {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .btn-view {
        background: var(--primary);
        color: white;
        border: none;
    }

    .btn-view:hover {
        background: var(--primary-dark);
    }

    .btn-order {
        background: var(--success);
        color: white;
        border: none;
    }

    .btn-order:hover {
        background: #157347;
    }

    .btn-download {
        background: white;
        color: var(--text-dark);
        border: 1px solid #e0e0e0;
    }

    .btn-download:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    /* AI Verification */
    .ai-verification {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ai-verification i {
        font-size: 20px;
        color: var(--success);
    }

    .ai-verification span {
        font-size: 12px;
        color: var(--success);
        font-weight: 500;
    }

    /* Recent Activity */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .activity-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
    }

    .activity-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .activity-icon.upload {
        background: rgba(13, 110, 253, 0.15);
        color: var(--primary);
    }

    .activity-icon.order {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .activity-icon.verify {
        background: rgba(102, 126, 234, 0.15);
        color: #667eea;
    }

    .activity-content {
        flex: 1;
    }

    .activity-content h5 {
        margin: 0 0 3px 0;
        font-size: 14px;
        color: var(--text-dark);
    }

    .activity-content p {
        margin: 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .activity-time {
        font-size: 12px;
        color: var(--text-muted);
    }

    /* Linked Doctors */
    .doctors-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
    }

    .doctor-card {
        background: var(--bg-light);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s;
    }

    .doctor-card:hover {
        background: white;
        box-shadow: var(--shadow);
    }

    .doctor-card-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 30px;
        box-shadow: var(--shadow);
    }

    .doctor-card h4 {
        margin: 0 0 5px 0;
        font-size: 15px;
        color: var(--text-dark);
    }

    .doctor-card p {
        margin: 0 0 10px 0;
        font-size: 12px;
        color: var(--text-muted);
    }

    .doctor-card .prescriptions-count {
        font-size: 12px;
        color: var(--primary);
        font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .prescription-stats {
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
        .prescription-stats {
            grid-template-columns: 1fr;
        }
        .header-actions {
            flex-direction: column;
        }
        .upload-options {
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
        <a href="{{ route('buyer.medicines') }}"><i class="bi bi-capsule"></i><span>My Medicines</span></a>
    </div>

    <div class="nav-section">
        <div class="nav-section-title">Health</div>
        <a href="{{ route('buyer.prescriptions') }}" class="active"><i class="bi bi-file-earmark-medical"></i><span>Prescriptions</span></a>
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
        <input type="text" placeholder="Ask about prescriptions...">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>My Prescriptions</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Prescriptions</span>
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
        <h2>📋 My Prescriptions</h2>
        <div class="header-actions">
            <button class="btn-scan">
                <i class="bi bi-robot"></i> AI Scan Prescription
            </button>
            <button class="btn-upload">
                <i class="bi bi-cloud-upload"></i> Upload Prescription
            </button>
        </div>
    </div>

    <!-- Prescription Stats -->
    <div class="prescription-stats">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-file-earmark-medical"></i></div>
            <div class="stat-info">
                <span class="stat-value">15</span>
                <span class="stat-label">Total Prescriptions</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-info">
                <span class="stat-value">12</span>
                <span class="stat-label">Active</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
            <div class="stat-info">
                <span class="stat-value">2</span>
                <span class="stat-label">Expiring Soon</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
            <div class="stat-info">
                <span class="stat-value">1</span>
                <span class="stat-label">Expired</span>
            </div>
        </div>
    </div>

    <!-- AI Prescription Scanner -->
    <div class="ai-scanner-section">
        <div class="scanner-header">
            <i class="bi bi-robot"></i>
            <div>
                <h3>AI Prescription Scanner</h3>
                <p>Upload your prescription and our AI will automatically extract medicine details for easy ordering</p>
            </div>
        </div>
        <div class="upload-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
            <i class="bi bi-cloud-arrow-up"></i>
            <h4>Drop your prescription here</h4>
            <p>Supports JPG, PNG, PDF (Max 10MB)</p>
            <div id="uploadPreview" style="display: none; margin-top: 15px;">
                <img id="previewImage" style="max-width: 200px; max-height: 200px; border-radius: 10px; border: 2px solid var(--success);">
                <p id="fileName" style="margin-top: 10px; font-weight: 500; color: var(--success);"></p>
            </div>
        </div>
        <input type="file" id="fileInput" accept="image/*,.pdf" style="display: none;">
        <input type="file" id="cameraInput" accept="image/*" capture="environment" style="display: none;">
        <div class="upload-options">
            <button class="upload-option" id="takePhotoBtn">
                <i class="bi bi-camera"></i> Take Photo
            </button>
            <button class="upload-option" id="browseFilesBtn">
                <i class="bi bi-folder"></i> Browse Files
            </button>
            <button class="upload-option" id="fromPhoneBtn">
                <i class="bi bi-phone"></i> From Phone
            </button>
        </div>
        <div id="uploadActions" style="display: none; margin-top: 20px; text-align: center;">
            <button class="btn-scan" id="analyzeBtn" style="margin-right: 10px;">
                <i class="bi bi-robot"></i> Analyze with AI
            </button>
            <button class="btn-upload" id="clearBtn" style="background: var(--danger);">
                <i class="bi bi-x-circle"></i> Clear
            </button>
        </div>
        <div id="analysisResult" style="display: none; margin-top: 20px; padding: 20px; background: rgba(25, 135, 84, 0.1); border-radius: 12px; border: 1px solid var(--success);">
            <h4 style="color: var(--success); margin-bottom: 15px;"><i class="bi bi-check-circle"></i> AI Analysis Complete</h4>
            <div id="extractedMedicines"></div>
        </div>
    </div>

    <!-- Camera Modal -->
    <div id="cameraModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: white; border-radius: 16px; padding: 20px; max-width: 640px; width: 95%; position: relative;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 style="margin: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="bi bi-camera-video" style="color: var(--primary);"></i> Take Prescription Photo
                </h3>
                <button id="closeCameraModal" style="background: none; border: none; font-size: 24px; cursor: pointer; color: var(--text-muted);">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div style="position: relative; background: #000; border-radius: 12px; overflow: hidden;">
                <video id="cameraStream" autoplay playsinline style="width: 100%; display: block; border-radius: 12px;"></video>
                <canvas id="cameraCanvas" style="display: none;"></canvas>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 15px; justify-content: center;">
                <button id="capturePhotoBtn" style="padding: 12px 30px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <i class="bi bi-camera"></i> Capture Photo
                </button>
                <button id="switchCameraBtn" style="padding: 12px 20px; background: var(--secondary); color: white; border: none; border-radius: 8px; cursor: pointer;">
                    <i class="bi bi-arrow-repeat"></i> Switch Camera
                </button>
            </div>
            <p style="text-align: center; margin-top: 10px; font-size: 13px; color: var(--text-muted);">
                <i class="bi bi-info-circle"></i> Position your prescription clearly in the frame
            </p>
        </div>
    </div>

    <!-- My Prescriptions -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-file-earmark-medical"></i> My Prescriptions</h3>
            <div class="filter-tabs">
                <button class="filter-btn active">All</button>
                <button class="filter-btn">Active</button>
                <button class="filter-btn">Expiring</button>
                <button class="filter-btn">Expired</button>
            </div>
        </div>
        <div class="prescription-grid">
            <!-- Prescription 1 -->
            <div class="prescription-card">
                <div class="prescription-header">
                    <span class="prescription-id">#RX-2024-001</span>
                    <span class="prescription-status active">Active</span>
                </div>
                <div class="prescription-body">
                    <div class="ai-verification">
                        <i class="bi bi-patch-check-fill"></i>
                        <span>AI Verified • All medicines identified</span>
                    </div>
                    <div class="doctor-info">
                        <div class="doctor-avatar">👨‍⚕️</div>
                        <div class="doctor-details">
                            <h4>Dr. Rahman Khan</h4>
                            <p>Cardiology • Shaukat Khanum Hospital</p>
                        </div>
                    </div>
                    <div class="prescription-medicines">
                        <span class="medicine-tag"><i class="bi bi-capsule"></i> Metformin 500mg</span>
                        <span class="medicine-tag"><i class="bi bi-capsule"></i> Amlodipine 5mg</span>
                        <span class="medicine-tag"><i class="bi bi-capsule"></i> Atorvastatin 20mg</span>
                    </div>
                    <div class="prescription-dates">
                        <span><i class="bi bi-calendar-event"></i> Issued: Dec 1, 2024</span>
                        <span><i class="bi bi-calendar-x"></i> Valid until: Mar 1, 2025</span>
                    </div>
                    <div class="prescription-actions">
                        <button class="btn-view"><i class="bi bi-eye"></i> View</button>
                        <button class="btn-order"><i class="bi bi-cart-plus"></i> Order</button>
                        <button class="btn-download"><i class="bi bi-download"></i></button>
                    </div>
                </div>
            </div>

            <!-- Prescription 2 -->
            <div class="prescription-card expiring">
                <div class="prescription-header">
                    <span class="prescription-id">#RX-2024-002</span>
                    <span class="prescription-status expiring">Expiring Soon</span>
                </div>
                <div class="prescription-body">
                    <div class="ai-verification">
                        <i class="bi bi-patch-check-fill"></i>
                        <span>AI Verified • All medicines identified</span>
                    </div>
                    <div class="doctor-info">
                        <div class="doctor-avatar">👩‍⚕️</div>
                        <div class="doctor-details">
                            <h4>Dr. Fatima Ahmed</h4>
                            <p>General Medicine • Aga Khan Hospital</p>
                        </div>
                    </div>
                    <div class="prescription-medicines">
                        <span class="medicine-tag"><i class="bi bi-capsule"></i> Omeprazole 20mg</span>
                        <span class="medicine-tag"><i class="bi bi-capsule"></i> Vitamin B Complex</span>
                    </div>
                    <div class="prescription-dates">
                        <span><i class="bi bi-calendar-event"></i> Issued: Sep 15, 2024</span>
                        <span><i class="bi bi-calendar-x"></i> Valid until: Dec 15, 2024</span>
                    </div>
                    <div class="prescription-actions">
                        <button class="btn-view"><i class="bi bi-eye"></i> View</button>
                        <button class="btn-order"><i class="bi bi-cart-plus"></i> Order</button>
                        <button class="btn-download"><i class="bi bi-download"></i></button>
                    </div>
                </div>
            </div>

            <!-- Prescription 3 -->
            <div class="prescription-card expired">
                <div class="prescription-header">
                    <span class="prescription-id">#RX-2024-003</span>
                    <span class="prescription-status expired">Expired</span>
                </div>
                <div class="prescription-body">
                    <div class="doctor-info">
                        <div class="doctor-avatar">👨‍⚕️</div>
                        <div class="doctor-details">
                            <h4>Dr. Karim Hossain</h4>
                            <p>Dermatology • Skin Care Clinic</p>
                        </div>
                    </div>
                    <div class="prescription-medicines">
                        <span class="medicine-tag"><i class="bi bi-capsule"></i> Cetirizine 10mg</span>
                        <span class="medicine-tag"><i class="bi bi-droplet"></i> Calamine Lotion</span>
                    </div>
                    <div class="prescription-dates">
                        <span><i class="bi bi-calendar-event"></i> Issued: Jun 1, 2024</span>
                        <span><i class="bi bi-calendar-x"></i> Expired: Sep 1, 2024</span>
                    </div>
                    <div class="prescription-actions">
                        <button class="btn-view"><i class="bi bi-eye"></i> View</button>
                        <button class="btn-download"><i class="bi bi-download"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Linked Doctors -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-person-badge"></i> My Doctors</h3>
        </div>
        <div class="doctors-grid">
            <div class="doctor-card">
                <div class="doctor-card-avatar">👨‍⚕️</div>
                <h4>Dr. Rahman Khan</h4>
                <p>Cardiology Specialist</p>
                <span class="prescriptions-count">5 Prescriptions</span>
            </div>
            <div class="doctor-card">
                <div class="doctor-card-avatar">👩‍⚕️</div>
                <h4>Dr. Fatima Ahmed</h4>
                <p>General Physician</p>
                <span class="prescriptions-count">8 Prescriptions</span>
            </div>
            <div class="doctor-card">
                <div class="doctor-card-avatar">👨‍⚕️</div>
                <h4>Dr. Karim Hossain</h4>
                <p>Dermatologist</p>
                <span class="prescriptions-count">2 Prescriptions</span>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="section-card">
        <div class="section-header">
            <h3 class="section-title"><i class="bi bi-clock-history"></i> Recent Activity</h3>
        </div>
        <div class="activity-list">
            <div class="activity-item">
                <div class="activity-icon upload">
                    <i class="bi bi-cloud-upload"></i>
                </div>
                <div class="activity-content">
                    <h5>Prescription Uploaded</h5>
                    <p>New prescription from Dr. Rahman Khan uploaded successfully</p>
                </div>
                <span class="activity-time">2 hours ago</span>
            </div>
            <div class="activity-item">
                <div class="activity-icon verify">
                    <i class="bi bi-robot"></i>
                </div>
                <div class="activity-content">
                    <h5>AI Verification Complete</h5>
                    <p>Prescription #RX-2024-001 verified - 3 medicines identified</p>
                </div>
                <span class="activity-time">2 hours ago</span>
            </div>
            <div class="activity-item">
                <div class="activity-icon order">
                    <i class="bi bi-cart-check"></i>
                </div>
                <div class="activity-content">
                    <h5>Medicines Ordered</h5>
                    <p>Order placed for Metformin, Amlodipine from prescription #RX-2024-001</p>
                </div>
                <span class="activity-time">1 day ago</span>
            </div>
        </div>
    </div>
</div>

<script>
// File Upload Functionality
const fileInput = document.getElementById('fileInput');
const cameraInput = document.getElementById('cameraInput');
const dropZone = document.getElementById('dropZone');
const uploadPreview = document.getElementById('uploadPreview');
const previewImage = document.getElementById('previewImage');
const fileNameEl = document.getElementById('fileName');
const uploadActions = document.getElementById('uploadActions');
const analysisResult = document.getElementById('analysisResult');
const extractedMedicines = document.getElementById('extractedMedicines');

// Take Photo Button
document.getElementById('takePhotoBtn').addEventListener('click', function(e) {
    e.stopPropagation();
    openCameraModal();
});

// Camera Modal Elements
const cameraModal = document.getElementById('cameraModal');
const cameraStream = document.getElementById('cameraStream');
const cameraCanvas = document.getElementById('cameraCanvas');
let currentStream = null;
let facingMode = 'environment'; // 'user' for front camera, 'environment' for back

async function openCameraModal() {
    cameraModal.style.display = 'flex';
    cameraModal.style.flexDirection = 'column';
    document.body.style.overflow = 'hidden';
    await startCamera();
}

async function startCamera() {
    try {
        // Stop any existing stream
        if (currentStream) {
            currentStream.getTracks().forEach(track => track.stop());
        }
        
        // Request camera access
        const constraints = {
            video: {
                facingMode: facingMode,
                width: { ideal: 1280 },
                height: { ideal: 720 }
            }
        };
        
        currentStream = await navigator.mediaDevices.getUserMedia(constraints);
        cameraStream.srcObject = currentStream;
    } catch (err) {
        console.error('Camera error:', err);
        alert('Unable to access camera. Please make sure you have granted camera permissions and your camera is not being used by another application.');
        closeCameraModal();
    }
}

function closeCameraModal() {
    cameraModal.style.display = 'none';
    document.body.style.overflow = 'auto';
    if (currentStream) {
        currentStream.getTracks().forEach(track => track.stop());
        currentStream = null;
    }
}

// Close camera modal
document.getElementById('closeCameraModal').addEventListener('click', closeCameraModal);

// Switch camera (front/back)
document.getElementById('switchCameraBtn').addEventListener('click', async function() {
    facingMode = facingMode === 'environment' ? 'user' : 'environment';
    await startCamera();
});

// Capture photo
document.getElementById('capturePhotoBtn').addEventListener('click', function() {
    const context = cameraCanvas.getContext('2d');
    cameraCanvas.width = cameraStream.videoWidth;
    cameraCanvas.height = cameraStream.videoHeight;
    context.drawImage(cameraStream, 0, 0, cameraCanvas.width, cameraCanvas.height);
    
    // Convert to blob
    cameraCanvas.toBlob(function(blob) {
        const file = new File([blob], 'prescription_photo_' + Date.now() + '.jpg', { type: 'image/jpeg' });
        processFile(file);
        closeCameraModal();
    }, 'image/jpeg', 0.9);
});

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && cameraModal.style.display === 'flex') {
        closeCameraModal();
    }
});

// Browse Files Button
document.getElementById('browseFilesBtn').addEventListener('click', function(e) {
    e.stopPropagation();
    fileInput.click();
});

// From Phone Button (same as browse on mobile)
document.getElementById('fromPhoneBtn').addEventListener('click', function(e) {
    e.stopPropagation();
    fileInput.click();
});

// Handle file selection
fileInput.addEventListener('change', handleFileSelect);
cameraInput.addEventListener('change', handleFileSelect);

function handleFileSelect(e) {
    const file = e.target.files[0];
    if (file) {
        processFile(file);
    }
}

// Drag and drop functionality
dropZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    dropZone.style.borderColor = 'var(--primary)';
    dropZone.style.background = 'rgba(13, 110, 253, 0.1)';
});

dropZone.addEventListener('dragleave', function(e) {
    e.preventDefault();
    dropZone.style.borderColor = '#dee2e6';
    dropZone.style.background = '#f8f9fa';
});

dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropZone.style.borderColor = '#dee2e6';
    dropZone.style.background = '#f8f9fa';
    
    const file = e.dataTransfer.files[0];
    if (file) {
        processFile(file);
    }
});

function processFile(file) {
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
            previewImage.src = e.target.result;
            previewImage.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        previewImage.style.display = 'none';
    }
    
    fileNameEl.textContent = file.name;
    uploadPreview.style.display = 'block';
    uploadActions.style.display = 'block';
    analysisResult.style.display = 'none';
    
    // Update drop zone text
    dropZone.querySelector('h4').textContent = 'File Ready for Analysis';
    dropZone.querySelector('i.bi-cloud-arrow-up').className = 'bi bi-check-circle-fill';
    dropZone.querySelector('i').style.color = 'var(--success)';
}

// Clear button
document.getElementById('clearBtn').addEventListener('click', function() {
    fileInput.value = '';
    cameraInput.value = '';
    uploadPreview.style.display = 'none';
    uploadActions.style.display = 'none';
    analysisResult.style.display = 'none';
    dropZone.querySelector('h4').textContent = 'Drop your prescription here';
    dropZone.querySelector('i').className = 'bi bi-cloud-arrow-up';
    dropZone.querySelector('i').style.color = '';
});

// Analyze button - Simulate AI analysis
document.getElementById('analyzeBtn').addEventListener('click', function() {
    const btn = this;
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Analyzing...';
    btn.disabled = true;
    
    // Simulate AI processing
    setTimeout(function() {
        btn.innerHTML = '<i class="bi bi-robot"></i> Analyze with AI';
        btn.disabled = false;
        
        // Show simulated results
        extractedMedicines.innerHTML = `
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 10px; padding: 12px; background: white; border-radius: 8px;">
                    <i class="bi bi-capsule" style="font-size: 20px; color: var(--primary);"></i>
                    <div style="flex: 1;">
                        <strong>Amlodipine 5mg</strong>
                        <p style="margin: 0; font-size: 12px; color: var(--text-muted);">Once daily - 30 tablets</p>
                    </div>
                    <button style="padding: 6px 12px; background: var(--primary); color: white; border: none; border-radius: 6px; cursor: pointer;">Add to Cart</button>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; padding: 12px; background: white; border-radius: 8px;">
                    <i class="bi bi-capsule" style="font-size: 20px; color: var(--primary);"></i>
                    <div style="flex: 1;">
                        <strong>Metformin 500mg</strong>
                        <p style="margin: 0; font-size: 12px; color: var(--text-muted);">Twice daily - 60 tablets</p>
                    </div>
                    <button style="padding: 6px 12px; background: var(--primary); color: white; border: none; border-radius: 6px; cursor: pointer;">Add to Cart</button>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; padding: 12px; background: white; border-radius: 8px;">
                    <i class="bi bi-capsule" style="font-size: 20px; color: var(--primary);"></i>
                    <div style="flex: 1;">
                        <strong>Atorvastatin 20mg</strong>
                        <p style="margin: 0; font-size: 12px; color: var(--text-muted);">Once daily at night - 30 tablets</p>
                    </div>
                    <button style="padding: 6px 12px; background: var(--primary); color: white; border: none; border-radius: 6px; cursor: pointer;">Add to Cart</button>
                </div>
            </div>
            <div style="margin-top: 15px; padding: 12px; background: rgba(255, 193, 7, 0.1); border-radius: 8px; border-left: 4px solid var(--warning);">
                <p style="margin: 0; font-size: 13px;"><i class="bi bi-info-circle"></i> <strong>AI Note:</strong> We detected Dr. Rahman Khan's prescription dated Dec 5, 2024. Valid until Jun 5, 2025.</p>
            </div>
            <button style="width: 100%; margin-top: 15px; padding: 12px; background: var(--ai-gradient); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                <i class="bi bi-cart-plus"></i> Add All Medicines to Cart
            </button>
        `;
        analysisResult.style.display = 'block';
    }, 2000);
});
</script>

@endsection
