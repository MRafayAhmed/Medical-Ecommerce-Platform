@extends('layouts.seller')

@section('title', 'Seller Dashboard')

@section('topbar_title', 'Seller Dashboard')

@section('content')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e40af 100%);
        padding: 2rem 2.5rem;
        border-radius: 16px;
        color: white;
        margin-bottom: 2.5rem;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.3);
        border: 1px solid rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        gap: 2rem;
    }

    .dashboard-header-avatar {
        width: 100px;
        height: 100px;
        border-radius: 16px;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        border: 3px solid rgba(255, 255, 255, 0.2);
        flex-shrink: 0;
        box-shadow: 0 8px 24px rgba(59, 130, 246, 0.3);
    }

    .dashboard-header-content {
        flex: 1;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.75rem;
        margin-bottom: 3rem;
    }

    .kpi-card {
        background: white;
        padding: 2rem 1.75rem;
        border-radius: 14px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, var(--card-accent), var(--card-accent-light));
    }

    .kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        border-color: rgba(0, 0, 0, 0.08);
    }

    .kpi-card.blue { --card-accent: #3b82f6; --card-accent-light: #60a5fa; }
    .kpi-card.green { --card-accent: #10b981; --card-accent-light: #34d399; }
    .kpi-card.orange { --card-accent: #f59e0b; --card-accent-light: #fbbf24; }
    .kpi-card.purple { --card-accent: #8b5cf6; --card-accent-light: #a78bfa; }
    .kpi-card.red { --card-accent: #ef4444; --card-accent-light: #f87171; }
    .kpi-card.teal { --card-accent: #14b8a6; --card-accent-light: #2dd4bf; }
    .kpi-card.indigo { --card-accent: #6366f1; --card-accent-light: #818cf8; }
    .kpi-card.emerald { --card-accent: #059669; --card-accent-light: #10b981; }

    .kpi-icon {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 1.25rem;
        background: linear-gradient(135deg, var(--card-accent), var(--card-accent-light));
        color: white;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    }

    .kpi-value {
        font-size: 2.25rem;
        font-weight: 900;
        color: #0f172a;
        margin: 0.75rem 0;
        line-height: 1;
        letter-spacing: -0.5px;
    }

    .kpi-label {
        color: #64748b;
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .kpi-change {
        font-size: 0.8rem;
        margin-top: 0.75rem;
        display: flex;
        align-items: center;
        gap: 4px;
        font-weight: 600;
    }

    .kpi-change.positive { color: #059669; }
    .kpi-change.negative { color: #dc2626; }

    .section-card {
        background: white;
        padding: 2.25rem;
        border-radius: 14px;
        box-shadow: 0 2px 16px rgba(0, 0, 0, 0.04);
        margin-bottom: 2.5rem;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        letter-spacing: -0.3px;
    }

    .section-title-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table th {
        background: #f8fafc;
        padding: 1.25rem 1rem;
        text-align: left;
        font-weight: 700;
        color: #334155;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        border-bottom: 2px solid #e2e8f0;
    }

    .orders-table td {
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #e2e8f0;
        color: #475569;
        font-size: 0.95rem;
        font-weight: 500;
    }

    .orders-table tr:hover {
        background: #f8fafc;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    .status-badge.pending { background: #fef3c7; color: #78350f; }
    .status-badge.packed { background: #dbeafe; color: #1e3a8a; }
    .status-badge.shipped { background: #e0e7ff; color: #3730a3; }
    .status-badge.delivered { background: #d1fae5; color: #065f46; }

    .btn-action {
        padding: 0.5rem 1.25rem;
        border-radius: 8px;
        border: none;
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-block;
        letter-spacing: 0.3px;
    }

    .btn-view {
        background: #eff6ff;
        color: #1e40af;
    }

    .btn-view:hover {
        background: #dbeafe;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 1.25rem;
        margin-top: 2rem;
    }

    .quick-action-btn {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        text-decoration: none;
        color: #1e293b;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 1rem;
        cursor: pointer;
        letter-spacing: -0.2px;
    }

    .quick-action-btn:hover {
        border-color: #1e40af;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(30, 64, 175, 0.15);
    }

    .quick-action-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 22px;
    }

    @media (max-width: 768px) {
        .kpi-grid {
            grid-template-columns: 1fr;
        }
        .dashboard-header {
            padding: 2rem 1.5rem;
            flex-direction: column;
            text-align: center;
        }
        .dashboard-header-content h1 {
            font-size: 1.5rem;
        }
        .action-buttons {
            justify-content: center;
        }
    }
</style>

<div class="dashboard-header">
    <div class="dashboard-header-avatar">🏪</div>
    <div class="dashboard-header-content">
        <h1>Welcome back, Store Owner! 👋</h1>
        <p>Manage your store, track orders, and grow your business.</p>
    </div>
</div>

<!-- Top-Level KPIs -->
<div class="kpi-grid">
    <div class="kpi-card blue">
        <div class="kpi-icon">📦</div>
        <div class="kpi-label">Total Orders</div>
        <div class="kpi-value">342</div>
        <div class="kpi-change positive">↑ 12.5% vs last month</div>
    </div>

    <div class="kpi-card orange">
        <div class="kpi-icon">⏳</div>
        <div class="kpi-label">Pending Orders</div>
        <div class="kpi-value">28</div>
        <div class="kpi-change">Awaiting shipment</div>
    </div>

    <div class="kpi-card green">
        <div class="kpi-icon">✅</div>
        <div class="kpi-label">Completed Orders</div>
        <div class="kpi-value">314</div>
        <div class="kpi-change positive">↑ 8.2% vs last week</div>
    </div>

    <div class="kpi-card purple">
        <div class="kpi-icon">💰</div>
        <div class="kpi-label">Total Revenue</div>
        <div class="kpi-value">$48,567</div>
        <div class="kpi-change positive">↑ 15.3% vs last month</div>
    </div>

    <div class="kpi-card indigo">
        <div class="kpi-icon">🏷️</div>
        <div class="kpi-label">Active Products</div>
        <div class="kpi-value">156</div>
        <div class="kpi-change">142 listed & active</div>
    </div>

    <div class="kpi-card red">
        <div class="kpi-icon">⚠️</div>
        <div class="kpi-label">Stock Alerts</div>
        <div class="kpi-value">8</div>
        <div class="kpi-change negative">Action required</div>
    </div>

    <div class="kpi-card teal">
        <div class="kpi-icon">👥</div>
        <div class="kpi-label">Customer Base</div>
        <div class="kpi-value">892</div>
        <div class="kpi-change positive">↑ 24 new customers</div>
    </div>

    <div class="kpi-card emerald">
        <div class="kpi-icon">💵</div>
        <div class="kpi-label">Available Balance</div>
        <div class="kpi-value">$12,340</div>
        <div class="kpi-change">Ready to withdraw</div>
    </div>
</div>

<!-- Recent Orders -->
<div class="section-card">
    <div class="section-title">
        <div class="section-title-icon">📋</div>
        Recent Transactions
    </div>

    <table class="orders-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Date</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>#ORD-2834</strong></td>
                <td>John Smith</td>
                <td>Paracetamol 500mg</td>
                <td>2</td>
                <td>Dec 10, 2025</td>
                <td>Card</td>
                <td><span class="status-badge pending">PENDING</span></td>
                <td><a href="{{ route('seller.orders') }}" class="btn-action btn-view">View</a></td>
            </tr>
            <tr>
                <td><strong>#ORD-2833</strong></td>
                <td>Sarah Johnson</td>
                <td>Vitamin D3</td>
                <td>1</td>
                <td>Dec 10, 2025</td>
                <td>COD</td>
                <td><span class="status-badge packed">PACKED</span></td>
                <td><a href="{{ route('seller.orders') }}" class="btn-action btn-view">View</a></td>
            </tr>
            <tr>
                <td><strong>#ORD-2832</strong></td>
                <td>Michael Brown</td>
                <td>Insulin Glargine</td>
                <td>3</td>
                <td>Dec 9, 2025</td>
                <td>Card</td>
                <td><span class="status-badge shipped">SHIPPED</span></td>
                <td><a href="{{ route('seller.orders') }}" class="btn-action btn-view">View</a></td>
            </tr>
            <tr>
                <td><strong>#ORD-2831</strong></td>
                <td>Emily Davis</td>
                <td>Amoxicillin 250mg</td>
                <td>1</td>
                <td>Dec 9, 2025</td>
                <td>Card</td>
                <td><span class="status-badge delivered">DELIVERED</span></td>
                <td><a href="{{ route('seller.orders') }}" class="btn-action btn-view">View</a></td>
            </tr>
            <tr>
                <td><strong>#ORD-2830</strong></td>
                <td>David Wilson</td>
                <td>Omeprazole 20mg</td>
                <td>2</td>
                <td>Dec 8, 2025</td>
                <td>COD</td>
                <td><span class="status-badge delivered">DELIVERED</span></td>
                <td><a href="{{ route('seller.orders') }}" class="btn-action btn-view">View</a></td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Quick Actions -->
<div class="section-card">
    <div class="section-title">
        <div class="section-title-icon">⚡</div>
        Quick Access
    </div>

    <div class="quick-actions">
        <a href="{{ route('seller.orders') }}" class="quick-action-btn">
            <div class="quick-action-icon">📦</div>
            <span>Manage Orders</span>
        </a>
        <a href="{{ route('seller.inventory') }}" class="quick-action-btn">
            <div class="quick-action-icon">📊</div>
            <span>Update Inventory</span>
        </a>
        <a href="{{ route('seller.financial') }}" class="quick-action-btn">
            <div class="quick-action-icon">💰</div>
            <span>View Earnings</span>
        </a>
        <a href="{{ route('seller.analytics') }}" class="quick-action-btn">
            <div class="quick-action-icon">📈</div>
            <span>View Analytics</span>
        </a>
    </div>
</div>

@endsection
