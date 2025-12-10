@extends('layouts.seller')

@section('title', 'Settings - Seller')

@section('content')
<style>
    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 2rem;
    }

    .settings-card {
        background: white;
        padding: 2rem;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.5rem;
    }

    .setting-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .setting-item:last-child {
        border-bottom: none;
    }

    .setting-info h4 {
        font-weight: 600;
        color: #1f2937;
        margin: 0 0 0.25rem 0;
    }

    .setting-info p {
        color: #6b7280;
        font-size: 0.9rem;
        margin: 0;
    }

    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 52px;
        height: 28px;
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
        background-color: #cbd5e0;
        transition: .3s;
        border-radius: 28px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }

    input:checked + .toggle-slider {
        background-color: #10b981;
    }

    input:checked + .toggle-slider:before {
        transform: translateX(24px);
    }

    .btn-save {
        padding: 0.75rem 2rem;
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
    }

    .btn-logout {
        padding: 0.75rem 2rem;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-logout:hover {
        background: #dc2626;
    }
</style>

<h1 class="page-title">⚙️ Settings</h1>

<div class="settings-card">
    <h3 class="section-title">Notification Preferences</h3>
    
    <div class="setting-item">
        <div class="setting-info">
            <h4>New Order Notifications</h4>
            <p>Get notified when you receive new orders</p>
        </div>
        <label class="toggle-switch">
            <input type="checkbox" checked>
            <span class="toggle-slider"></span>
        </label>
    </div>

    <div class="setting-item">
        <div class="setting-info">
            <h4>Low Stock Alerts</h4>
            <p>Receive alerts when products are running low</p>
        </div>
        <label class="toggle-switch">
            <input type="checkbox" checked>
            <span class="toggle-slider"></span>
        </label>
    </div>

    <div class="setting-item">
        <div class="setting-info">
            <h4>Payment Notifications</h4>
            <p>Get notified about payment releases</p>
        </div>
        <label class="toggle-switch">
            <input type="checkbox" checked>
            <span class="toggle-slider"></span>
        </label>
    </div>

    <div class="setting-item">
        <div class="setting-info">
            <h4>Email Notifications</h4>
            <p>Receive notifications via email</p>
        </div>
        <label class="toggle-switch">
            <input type="checkbox" checked>
            <span class="toggle-slider"></span>
        </label>
    </div>

    <div class="setting-item">
        <div class="setting-info">
            <h4>SMS Notifications</h4>
            <p>Receive notifications via SMS</p>
        </div>
        <label class="toggle-switch">
            <input type="checkbox">
            <span class="toggle-slider"></span>
        </label>
    </div>
</div>

<div class="settings-card">
    <h3 class="section-title">Payment Settings</h3>
    
    <div class="setting-item">
        <div class="setting-info">
            <h4>Bank Account</h4>
            <p>****1234 - Chase Bank</p>
        </div>
        <button class="btn-save" style="padding: 0.5rem 1.5rem;">Edit</button>
    </div>

    <div class="setting-item">
        <div class="setting-info">
            <h4>Minimum Withdrawal Amount</h4>
            <p>$1,000</p>
        </div>
        <button class="btn-save" style="padding: 0.5rem 1.5rem;">Change</button>
    </div>
</div>

<div class="settings-card">
    <h3 class="section-title">Store Policy</h3>
    
    <div class="setting-item">
        <div class="setting-info">
            <h4>Return Policy</h4>
            <p>30-day return policy for unopened items</p>
        </div>
        <button class="btn-save" style="padding: 0.5rem 1.5rem;">Edit</button>
    </div>

    <div class="setting-item">
        <div class="setting-info">
            <h4>Shipping Policy</h4>
            <p>Free shipping on orders above $50</p>
        </div>
        <button class="btn-save" style="padding: 0.5rem 1.5rem;">Edit</button>
    </div>
</div>

<div class="settings-card">
    <h3 class="section-title">Account Actions</h3>
    
    <div style="display: flex; gap: 1rem;">
        <button class="btn-save">Save All Settings</button>
        <a href="{{ route('seller.login') }}" class="btn-logout" style="text-decoration: none; display: inline-block;">Logout</a>
    </div>
</div>

@endsection
