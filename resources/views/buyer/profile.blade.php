@extends('layouts.buyer')

@section('title', 'My Profile - Medi-Ecom')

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

    body { background: var(--bg-light); font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }

    /* TOPBAR */
    .topbar { position: fixed; left: 260px; right: 0; top: 0; height: 70px; background: white; box-shadow: var(--shadow); padding: 0 30px; display: flex; justify-content: space-between; align-items: center; z-index: 150; }
    .topbar-left { display:flex; align-items:center; gap:20px; }
    .breadcrumb { display:flex; align-items:center; gap:8px; font-size:14px; color:var(--text-muted); }
    .topbar-right { display:flex; align-items:center; gap:20px; }
    .topbar-icon { position:relative; cursor:pointer; font-size:22px; color:var(--secondary); transition: color 0.3s; }
    .topbar-icon:hover { color:var(--primary); }
    .topbar-icon .badge { position:absolute; top:-5px; right:-6px; background:var(--danger); color:white; font-size:10px; padding:2px 6px; border-radius:10px; }
    .topbar-profile img { width:40px; height:40px; border-radius:50%; object-fit:cover; }

    /* MAIN */
    .main-content { margin-left:260px; margin-top:70px; padding:30px; min-height: calc(100vh - 70px); }
    .profile-header { background: linear-gradient(135deg, #1a1f36 0%, #252d48 100%); border-radius: var(--border-radius); padding:30px; color:white; margin-bottom: 30px; }
    .profile-header-content { display:flex; align-items:center; gap:30px; }
    .profile-avatar { width:120px; height:120px; border-radius:50%; border: 4px solid rgba(255,255,255,0.3); object-fit:cover; }
    .avatar-edit-btn { position: absolute; bottom:5px; right:5px; width:35px; height:35px; border-radius:50%; background:var(--primary); color:white; border:3px solid white; display:flex; align-items:center; justify-content:center; cursor:pointer; }

    .section-card { background:white; border-radius:var(--border-radius); padding:25px; margin-bottom:30px; box-shadow:var(--shadow); }
</style>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>My Profile</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Profile</span>
            </div>
        </div>
    </div>

    <div class="topbar-right">
        <!-- Bell icon (layout JS will make this interactive) -->
        <div class="topbar-icon">
            <i class="bi bi-bell"></i>
            <span class="badge">3</span>
        </div>

        <!-- cart icon (keeps previous behavior) -->
        <a href="{{ route('buyer.cart') }}" class="topbar-icon" style="text-decoration:none; color:inherit;">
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
    <div class="profile-header">
        <div class="profile-header-content">
            <div style="position:relative;">
                <img src="https://ui-avatars.com/api/?name=John+Doe&background=0d6efd&color=fff&size=120" alt="Profile" class="profile-avatar">
                <button class="avatar-edit-btn"><i class="bi bi-camera"></i></button>
            </div>
            <div style="flex:1;">
                <h2>John Doe</h2>
                <p><i class="bi bi-envelope"></i> john.doe@email.com • <i class="bi bi-phone"></i> +92 300 1234567</p>
                <div style="display:flex; gap:10px; margin-top:10px;">
                    <div style="padding:6px 12px; background: rgba(255,255,255,0.12); border-radius:20px;">Verified</div>
                    <div style="padding:6px 12px; background: rgba(255,255,255,0.12); border-radius:20px;">Member since Jan 2024</div>
                </div>
            </div>
            <div style="display:flex; gap:30px; align-items:center;">
                <div style="text-align:center;"><div style="font-weight:700; font-size:20px;">24</div><div style="font-size:12px; color:var(--text-muted);">Orders</div></div>
                <div style="text-align:center;"><div style="font-weight:700; font-size:20px;">15</div><div style="font-size:12px; color:var(--text-muted);">Prescriptions</div></div>
                <div style="text-align:center;"><div style="font-weight:700; font-size:20px;">Rs. 12,500</div><div style="font-size:12px; color:var(--text-muted);">Total Spent</div></div>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 350px; gap:30px;">
        <div>
            <div class="section-card">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                    <h3 style="margin:0; display:flex; align-items:center; gap:8px;"><i class="bi bi-person-badge"></i> Personal Information</h3>
                    <button style="padding:8px 12px; border-radius:8px; border:none; background:var(--bg-light); color:var(--primary);">Edit</button>
                </div>
                <form>
                    <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:20px;">
                        <div>
                            <label style="font-size:13px; color:var(--text-muted);">First Name</label>
                            <input value="John" style="width:100%; padding:10px; border-radius:8px; border:1px solid #e9e9e9; margin-top:6px;" />
                        </div>
                        <div>
                            <label style="font-size:13px; color:var(--text-muted);">Last Name</label>
                            <input value="Doe" style="width:100%; padding:10px; border-radius:8px; border:1px solid #e9e9e9; margin-top:6px;" />
                        </div>
                    </div>
                    <div style="margin-top:20px; display:grid; grid-template-columns:repeat(2,1fr); gap:20px;">
                        <div>
                            <label style="font-size:13px; color:var(--text-muted);">Email</label>
                            <input value="john.doe@email.com" style="width:100%; padding:10px; border-radius:8px; border:1px solid #e9e9e9; margin-top:6px;" />
                        </div>
                        <div>
                            <label style="font-size:13px; color:var(--text-muted);">Phone</label>
                            <input value="+92 300 1234567" style="width:100%; padding:10px; border-radius:8px; border:1px solid #e9e9e9; margin-top:6px;" />
                        </div>
                    </div>
                    <div style="margin-top:20px; text-align:right;">
                        <button style="padding:10px 18px; border-radius:10px; border:none; background:var(--primary); color:white;">Save Changes</button>
                    </div>
                </form>
            </div>

            <div class="section-card">
                <h3 style="margin-top:0; margin-bottom:12px; display:flex; align-items:center; gap:8px;"><i class="bi bi-shield-check"></i> Security</h3>
                <p style="margin:0 0 12px 0; color:var(--text-muted);">Manage password and account security settings.</p>
                <div style="display:flex; gap:10px;">
                    <button style="padding:8px 12px; border:none; border-radius:8px; background:var(--bg-light);">Change Password</button>
                    <button style="padding:8px 12px; border:none; border-radius:8px; background:rgba(220,53,69,0.08); color:var(--danger);">Delete Account</button>
                </div>
            </div>
        </div>

        <div>
            <div class="section-card">
                <h4 style="margin:0 0 10px 0;">Addresses</h4>
                <div style="background:#fafafa; padding:12px; border-radius:10px; margin-bottom:10px;">
                    <strong>DHA Phase 6, Lahore</strong>
                    <div style="color:var(--text-muted); font-size:13px;">House 12, Street 7, DHA Phase 6, Lahore</div>
                </div>
                <div style="background:#fafafa; padding:12px; border-radius:10px;">
                    <strong>Clifton Block 5, Karachi</strong>
                    <div style="color:var(--text-muted); font-size:13px;">Near Hospital Road, Clifton, Karachi</div>
                </div>
            </div>

            <div class="section-card">
                <h4 style="margin:0 0 10px 0;">Preferences</h4>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <label style="font-size:13px; color:var(--text-muted);">Default Payment Method</label>
                    <select style="padding:10px; border-radius:8px; border:1px solid #eaeaea;">
                        <option>Cash on delivery</option>
                        <option>Credit / Debit card</option>
                        <option>JazzCash</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@extends('layouts.buyer')

@section('title', 'My Profile - Medi-Ecom')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    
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

    /* Profile Header */
    .profile-header {
        background: linear-gradient(135deg, #1a1f36 0%, #252d48 100%);
        border-radius: var(--border-radius);
        padding: 30px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }

    .profile-header-content {
        display: flex;
        align-items: center;
        gap: 30px;
        position: relative;
        z-index: 1;
    }

    .profile-avatar-wrapper {
        position: relative;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.3);
        object-fit: cover;
    }

    .avatar-edit-btn {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        border: 3px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
    }

    .profile-info h2 {
        margin: 0 0 5px 0;
        font-size: 28px;
    }

    .profile-info p {
        margin: 0 0 15px 0;
        opacity: 0.8;
        font-size: 14px;
    }

    .profile-badges {
        display: flex;
        gap: 10px;
    }

    .profile-badge {
        padding: 5px 15px;
        background: rgba(255,255,255,0.15);
        border-radius: 20px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .profile-badge.verified {
        background: rgba(25, 135, 84, 0.3);
    }

    .profile-stats {
        display: flex;
        gap: 40px;
        margin-left: auto;
    }

    .profile-stat {
        text-align: center;
    }

    .profile-stat-value {
        font-size: 24px;
        font-weight: 700;
    }

    .profile-stat-label {
        font-size: 12px;
        opacity: 0.8;
    }

    /* Profile Content */
    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 30px;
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

    .btn-edit {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 8px 15px;
        background: var(--bg-light);
        color: var(--primary);
        border: none;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-edit:hover {
        background: var(--primary);
        color: white;
    }

    /* Form Groups */
    .form-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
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

    .form-group input:disabled {
        background: var(--bg-light);
        color: var(--text-muted);
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon input {
        padding-left: 45px;
    }

    .input-with-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
    }

    /* Address Cards */
    .address-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .address-card {
        background: var(--bg-light);
        border-radius: 10px;
        padding: 20px;
        border: 2px solid transparent;
        cursor: pointer;
        transition: all 0.3s;
    }

    .address-card:hover {
        border-color: var(--primary);
    }

    .address-card.default {
        border-color: var(--success);
    }

    .address-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .address-type {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .address-type i {
        color: var(--primary);
    }

    .default-badge {
        background: var(--success);
        color: white;
        padding: 3px 10px;
        border-radius: 10px;
        font-size: 11px;
    }

    .address-text {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 15px;
    }

    .address-actions {
        display: flex;
        gap: 10px;
    }

    .address-actions button {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-address-edit {
        background: white;
        color: var(--primary);
        border: 1px solid var(--primary);
    }

    .btn-address-edit:hover {
        background: var(--primary);
        color: white;
    }

    .btn-address-delete {
        background: white;
        color: var(--danger);
        border: 1px solid var(--danger);
    }

    .btn-address-delete:hover {
        background: var(--danger);
        color: white;
    }

    .add-address-card {
        border: 2px dashed #ccc;
        background: transparent;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 150px;
        cursor: pointer;
    }

    .add-address-card:hover {
        border-color: var(--primary);
        background: rgba(13, 110, 253, 0.05);
    }

    .add-address-card i {
        font-size: 32px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }

    .add-address-card span {
        color: var(--text-muted);
        font-size: 14px;
    }

    /* Health Profile */
    .health-info-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .health-info-card {
        background: var(--bg-light);
        border-radius: 10px;
        padding: 15px;
        text-align: center;
    }

    .health-info-card i {
        font-size: 24px;
        color: var(--primary);
        margin-bottom: 8px;
    }

    .health-info-card h5 {
        margin: 0 0 5px 0;
        font-size: 13px;
        color: var(--text-muted);
    }

    .health-info-card p {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
    }

    /* Allergies & Conditions */
    .tags-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
    }

    .tag {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 6px 15px;
        background: var(--bg-light);
        border-radius: 20px;
        font-size: 13px;
    }

    .tag.allergy {
        background: rgba(220, 53, 69, 0.1);
        color: var(--danger);
    }

    .tag.condition {
        background: rgba(255, 193, 7, 0.1);
        color: #b38600;
    }

    .tag i {
        cursor: pointer;
    }

    .add-tag-btn {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 6px 15px;
        background: white;
        border: 1px dashed #ccc;
        border-radius: 20px;
        font-size: 13px;
        color: var(--text-muted);
        cursor: pointer;
        transition: all 0.3s;
    }

    .add-tag-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    /* Activity Section */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .activity-icon.order { background: rgba(13, 110, 253, 0.15); color: var(--primary); }
    .activity-icon.prescription { background: rgba(25, 135, 84, 0.15); color: var(--success); }
    .activity-icon.profile { background: rgba(255, 193, 7, 0.15); color: var(--warning); }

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
        white-space: nowrap;
    }

    /* Quick Links */
    .quick-links {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px;
        background: var(--bg-light);
        border-radius: 10px;
        text-decoration: none;
        color: var(--text-dark);
        transition: all 0.3s;
    }

    .quick-link:hover {
        background: var(--primary);
        color: white;
    }

    .quick-link i {
        font-size: 20px;
    }

    .quick-link span {
        font-size: 14px;
    }

    .quick-link .arrow {
        margin-left: auto;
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
        .profile-grid {
            grid-template-columns: 1fr;
        }
        .profile-header-content {
            flex-wrap: wrap;
        }
        .profile-stats {
            margin-left: 0;
            margin-top: 20px;
            width: 100%;
            justify-content: space-around;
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
        .form-row {
            grid-template-columns: 1fr;
        }
        .address-grid {
            grid-template-columns: 1fr;
        }
        .health-info-grid {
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
        <a href="{{ route('buyer.profile') }}" class="active"><i class="bi bi-person"></i><span>Profile</span></a>
        <a href="{{ route('buyer.settings') }}"><i class="bi bi-gear"></i><span>Settings</span></a>
        <a href="{{ route('buyer.support') }}"><i class="bi bi-headset"></i><span>Support</span></a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>

    <div class="ai-chat-widget">
        <h5><i class="bi bi-robot"></i> Ask Medi-AI</h5>
        <input type="text" placeholder="Help me update profile...">
    </div>
</div>
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-left">
        <div>
            <h4>My Profile</h4>
            <div class="breadcrumb">
                <a href="{{ route('buyer.dashboard') }}">Dashboard</a>
                <i class="bi bi-chevron-right"></i>
                <span>Profile</span>
            </div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="topbar-icon notification-wrapper" id="notificationButton" style="position: relative;">
            <i class="bi bi-bell"></i>
            <span class="badge" id="notifBadge">3</span>

            <!-- Notification dropdown -->
            <div id="notificationDropdown" class="notification-dropdown" style="display: none; position: absolute; right: 0; top: 44px; width: 360px; background: white; box-shadow: var(--shadow); border-radius: 12px; overflow: hidden; z-index: 300;">
                <div style="display:flex; align-items:center; justify-content:space-between; padding: 12px 14px; border-bottom: 1px solid #eee;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <h4 style="margin:0; font-size:14px;">Notifications</h4>
                        <small id="notifCountText" style="color:var(--text-muted);">3 new</small>
                    </div>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <button id="markAllReadBtn" style="background:transparent; border:none; color:var(--primary); cursor:pointer; font-size:13px;">Mark all read</button>
                        <button id="clearAllBtn" style="background:transparent; border:none; color:var(--danger); cursor:pointer; font-size:13px;">Clear</button>
                    </div>
                </div>

                <div id="notificationList" style="max-height: 320px; overflow:auto; padding: 10px 12px;">
                    <!-- sample items will be rendered by JS -->
                </div>

                <div style="padding: 10px 14px; border-top: 1px solid #eee; text-align:center; background:#fbfbfb;">
                    <a href="#" style="text-decoration:none; color:var(--primary); font-weight:600;">View all notifications</a>
                </div>
            </div>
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
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="profile-header-content">
            <div class="profile-avatar-wrapper">
                <img src="https://ui-avatars.com/api/?name=John+Doe&background=0d6efd&color=fff&size=120" alt="Profile" class="profile-avatar">
                <button class="avatar-edit-btn"><i class="bi bi-camera"></i></button>
            </div>
            <div class="profile-info">
                <h2>John Doe</h2>
                <p><i class="bi bi-envelope"></i> john.doe@email.com • <i class="bi bi-phone"></i> +880 1712-345678</p>
                <div class="profile-badges">
                    <span class="profile-badge verified"><i class="bi bi-patch-check-fill"></i> Verified</span>
                    <span class="profile-badge"><i class="bi bi-calendar"></i> Member since Jan 2024</span>
                    <span class="profile-badge"><i class="bi bi-star-fill"></i> Premium</span>
                </div>
            </div>
            <div class="profile-stats">
                <div class="profile-stat">
                    <div class="profile-stat-value">24</div>
                    <div class="profile-stat-label">Orders</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value">15</div>
                    <div class="profile-stat-label">Prescriptions</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value">৳12.5K</div>
                    <div class="profile-stat-label">Total Spent</div>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-grid">
        <div class="profile-main">
            <!-- Personal Information -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-person-badge"></i> Personal Information</h3>
                    <button class="btn-edit"><i class="bi bi-pencil"></i> Edit</button>
                </div>
                <form>
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" value="John">
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" value="Doe">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address</label>
                            <div class="input-with-icon">
                                <i class="bi bi-envelope"></i>
                                <input type="email" value="john.doe@email.com">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <div class="input-with-icon">
                                <i class="bi bi-phone"></i>
                                <input type="tel" value="+880 1712-345678">
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date of Birth</label>
                            <input type="date" value="1990-05-15">
                        </div>
                        <div class="form-group">
                            <label>Gender</label>
                            <select>
                                <option value="male" selected>Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Health Profile -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-heart-pulse"></i> Health Profile</h3>
                    <button class="btn-edit"><i class="bi bi-pencil"></i> Edit</button>
                </div>
                <div class="health-info-grid">
                    <div class="health-info-card">
                        <i class="bi bi-rulers"></i>
                        <h5>Height</h5>
                        <p>175 cm</p>
                    </div>
                    <div class="health-info-card">
                        <i class="bi bi-speedometer"></i>
                        <h5>Weight</h5>
                        <p>72 kg</p>
                    </div>
                    <div class="health-info-card">
                        <i class="bi bi-droplet"></i>
                        <h5>Blood Type</h5>
                        <p>O+</p>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <label>Known Allergies</label>
                    <div class="tags-container">
                        <span class="tag allergy"><i class="bi bi-exclamation-triangle"></i> Penicillin <i class="bi bi-x"></i></span>
                        <span class="tag allergy"><i class="bi bi-exclamation-triangle"></i> Sulfa Drugs <i class="bi bi-x"></i></span>
                        <button class="add-tag-btn"><i class="bi bi-plus"></i> Add Allergy</button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Medical Conditions</label>
                    <div class="tags-container">
                        <span class="tag condition"><i class="bi bi-clipboard2-pulse"></i> Diabetes Type 2 <i class="bi bi-x"></i></span>
                        <span class="tag condition"><i class="bi bi-clipboard2-pulse"></i> Hypertension <i class="bi bi-x"></i></span>
                        <button class="add-tag-btn"><i class="bi bi-plus"></i> Add Condition</button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Emergency Contact</label>
                    <div class="form-row">
                        <input type="text" placeholder="Name" value="Sarah Doe (Wife)">
                        <input type="tel" placeholder="Phone" value="+880 1723-456789">
                    </div>
                </div>
            </div>

            <!-- Delivery Addresses -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-geo-alt"></i> Delivery Addresses</h3>
                </div>
                <div class="address-grid">
                    <div class="address-card default">
                        <div class="address-header">
                            <span class="address-type"><i class="bi bi-house-door"></i> Home</span>
                            <span class="default-badge">Default</span>
                        </div>
                        <p class="address-text">
                            House 42, Street 5, Block C<br>
                            DHA Phase 6, Lahore 54792<br>
                            Pakistan
                        </p>
                        <div class="address-actions">
                            <button class="btn-address-edit"><i class="bi bi-pencil"></i> Edit</button>
                            <button class="btn-address-delete"><i class="bi bi-trash"></i> Delete</button>
                        </div>
                    </div>
                    <div class="address-card">
                        <div class="address-header">
                            <span class="address-type"><i class="bi bi-building"></i> Office</span>
                        </div>
                        <p class="address-text">
                            Tower 3, Floor 8<br>
                            Clifton Block 5, Karachi 75600<br>
                            Pakistan
                        </p>
                        <div class="address-actions">
                            <button class="btn-address-edit"><i class="bi bi-pencil"></i> Edit</button>
                            <button class="btn-address-delete"><i class="bi bi-trash"></i> Delete</button>
                        </div>
                    </div>
                    <div class="address-card add-address-card">
                        <i class="bi bi-plus-circle"></i>
                        <span>Add New Address</span>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <button class="save-btn">
                <i class="bi bi-check-lg"></i> Save Changes
            </button>
        </div>

        <div class="profile-sidebar">
            <!-- Quick Links -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-lightning"></i> Quick Links</h3>
                </div>
                <div class="quick-links">
                    <a href="{{ route('buyer.orders') }}" class="quick-link">
                        <i class="bi bi-bag"></i>
                        <span>My Orders</span>
                        <i class="bi bi-chevron-right arrow"></i>
                    </a>
                    <a href="{{ route('buyer.prescriptions') }}" class="quick-link">
                        <i class="bi bi-file-medical"></i>
                        <span>Prescriptions</span>
                        <i class="bi bi-chevron-right arrow"></i>
                    </a>
                    <a href="{{ route('buyer.health-records') }}" class="quick-link">
                        <i class="bi bi-clipboard-data"></i>
                        <span>Health Records</span>
                        <i class="bi bi-chevron-right arrow"></i>
                    </a>
                    <a href="{{ route('buyer.settings') }}" class="quick-link">
                        <i class="bi bi-shield-lock"></i>
                        <span>Privacy & Security</span>
                        <i class="bi bi-chevron-right arrow"></i>
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title"><i class="bi bi-clock-history"></i> Recent Activity</h3>
                </div>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon order">
                            <i class="bi bi-bag-check"></i>
                        </div>
                        <div class="activity-content">
                            <h5>Order Delivered</h5>
                            <p>Order #ORD-2024-001 delivered</p>
                        </div>
                        <span class="activity-time">2h ago</span>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon prescription">
                            <i class="bi bi-file-medical"></i>
                        </div>
                        <div class="activity-content">
                            <h5>Prescription Uploaded</h5>
                            <p>New prescription added</p>
                        </div>
                        <span class="activity-time">1d ago</span>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon profile">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div class="activity-content">
                            <h5>Profile Updated</h5>
                            <p>Health info updated</p>
                        </div>
                        <span class="activity-time">3d ago</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
