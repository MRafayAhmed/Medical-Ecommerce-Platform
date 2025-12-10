@extends('layouts.seller')

@section('title', 'Orders Management - Seller')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        margin: 0;
    }

    .filter-section {
        background: white;
        padding: 1.5rem;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        margin-bottom: 2rem;
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .filter-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-input, .filter-select {
        padding: 0.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .filter-input:focus, .filter-select:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn-filter {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }

    .btn-reset {
        padding: 0.75rem 1.5rem;
        background: #f3f4f6;
        color: #4b5563;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-reset:hover {
        background: #e5e7eb;
    }

    .orders-card {
        background: white;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table thead {
        background: #f9fafb;
    }

    .orders-table th {
        padding: 1.25rem 1rem;
        text-align: left;
        font-weight: 700;
        color: #374151;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
    }

    .orders-table td {
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        color: #4b5563;
        font-size: 0.95rem;
    }

    .orders-table tbody tr:hover {
        background: #f9fafb;
    }

    .order-id {
        font-weight: 700;
        color: #3b82f6;
        text-decoration: none;
    }

    .order-id:hover {
        text-decoration: underline;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge.packed {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-badge.shipped {
        background: #ddd6fe;
        color: #5b21b6;
    }

    .status-badge.delivered {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        border: none;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-view {
        background: #eff6ff;
        color: #1e40af;
    }

    .btn-view:hover {
        background: #dbeafe;
    }

    .btn-update {
        background: #f0fdf4;
        color: #166534;
    }

    .btn-update:hover {
        background: #dcfce7;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border-left: 4px solid var(--stat-color);
    }

    .stat-card.total { --stat-color: #3b82f6; }
    .stat-card.pending { --stat-color: #f59e0b; }
    .stat-card.shipped { --stat-color: #8b5cf6; }
    .stat-card.delivered { --stat-color: #10b981; }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #1f2937;
        margin: 0.5rem 0;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        margin-top: 2rem;
        padding: 1rem;
    }

    .pagination-btn {
        padding: 0.5rem 1rem;
        border: 1px solid #e5e7eb;
        background: white;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        color: #4b5563;
        transition: all 0.2s ease;
    }

    .pagination-btn:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .pagination-btn.active {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }

    @media (max-width: 768px) {
        .orders-table {
            font-size: 0.85rem;
        }

        .orders-table th, .orders-table td {
            padding: 0.75rem 0.5rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <h1 class="page-title">📦 Orders Management</h1>
</div>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card total">
        <div class="stat-label">Total Orders</div>
        <div class="stat-value">342</div>
    </div>
    <div class="stat-card pending">
        <div class="stat-label">Pending</div>
        <div class="stat-value">28</div>
    </div>
    <div class="stat-card shipped">
        <div class="stat-label">Shipped</div>
        <div class="stat-value">45</div>
    </div>
    <div class="stat-card delivered">
        <div class="stat-label">Delivered</div>
        <div class="stat-value">269</div>
    </div>
</div>

<!-- Filters -->
<div class="filter-section">
    <div class="filter-grid">
        <div class="filter-group">
            <label class="filter-label">Date Range</label>
            <input type="date" class="filter-input" placeholder="From Date">
        </div>
        <div class="filter-group">
            <label class="filter-label">&nbsp;</label>
            <input type="date" class="filter-input" placeholder="To Date">
        </div>
        <div class="filter-group">
            <label class="filter-label">Status</label>
            <select class="filter-select">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="packed">Packed</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>
        <div class="filter-group">
            <label class="filter-label">Payment Method</label>
            <select class="filter-select">
                <option value="">All Methods</option>
                <option value="card">Credit/Debit Card</option>
                <option value="cod">Cash on Delivery</option>
                <option value="wallet">Wallet</option>
            </select>
        </div>
    </div>
    <div style="display: flex; gap: 1rem;">
        <button class="btn-filter">Apply Filters</button>
        <button class="btn-reset">Reset</button>
    </div>
</div>

<!-- Orders Table -->
<div class="orders-card">
    <table class="orders-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Buyer Name</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Order Date</th>
                <th>Payment</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><a href="#" class="order-id">#ORD-2834</a></td>
                <td>John Smith</td>
                <td>Paracetamol 500mg</td>
                <td>2</td>
                <td>Dec 10, 2025</td>
                <td>Card</td>
                <td>$24.50</td>
                <td><span class="status-badge pending">Pending</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-view">View</button>
                        <button class="btn-action btn-update">Update</button>
                    </div>
                </td>
            </tr>
            <tr>
                <td><a href="#" class="order-id">#ORD-2833</a></td>
                <td>Sarah Johnson</td>
                <td>Vitamin D3 1000 IU</td>
                <td>1</td>
                <td>Dec 10, 2025</td>
                <td>COD</td>
                <td>$18.99</td>
                <td><span class="status-badge packed">Packed</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-view">View</button>
                        <button class="btn-action btn-update">Update</button>
                    </div>
                </td>
            </tr>
            <tr>
                <td><a href="#" class="order-id">#ORD-2832</a></td>
                <td>Michael Brown</td>
                <td>Insulin Glargine 100U</td>
                <td>3</td>
                <td>Dec 9, 2025</td>
                <td>Card</td>
                <td>$156.00</td>
                <td><span class="status-badge shipped">Shipped</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-view">View</button>
                        <button class="btn-action btn-update">Update</button>
                    </div>
                </td>
            </tr>
            <tr>
                <td><a href="#" class="order-id">#ORD-2831</a></td>
                <td>Emily Davis</td>
                <td>Amoxicillin 250mg</td>
                <td>1</td>
                <td>Dec 9, 2025</td>
                <td>Card</td>
                <td>$12.75</td>
                <td><span class="status-badge delivered">Delivered</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-view">View</button>
                    </div>
                </td>
            </tr>
            <tr>
                <td><a href="#" class="order-id">#ORD-2830</a></td>
                <td>David Wilson</td>
                <td>Omeprazole 20mg</td>
                <td>2</td>
                <td>Dec 8, 2025</td>
                <td>COD</td>
                <td>$28.00</td>
                <td><span class="status-badge delivered">Delivered</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-view">View</button>
                    </div>
                </td>
            </tr>
            <tr>
                <td><a href="#" class="order-id">#ORD-2829</a></td>
                <td>Lisa Anderson</td>
                <td>Metformin 500mg</td>
                <td>3</td>
                <td>Dec 8, 2025</td>
                <td>Wallet</td>
                <td>$33.50</td>
                <td><span class="status-badge shipped">Shipped</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-view">View</button>
                        <button class="btn-action btn-update">Update</button>
                    </div>
                </td>
            </tr>
            <tr>
                <td><a href="#" class="order-id">#ORD-2828</a></td>
                <td>Robert Martinez</td>
                <td>Lisinopril 10mg</td>
                <td>1</td>
                <td>Dec 7, 2025</td>
                <td>Card</td>
                <td>$16.25</td>
                <td><span class="status-badge cancelled">Cancelled</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-view">View</button>
                    </div>
                </td>
            </tr>
            <tr>
                <td><a href="#" class="order-id">#ORD-2827</a></td>
                <td>Jennifer Taylor</td>
                <td>Atorvastatin 20mg</td>
                <td>2</td>
                <td>Dec 7, 2025</td>
                <td>COD</td>
                <td>$42.00</td>
                <td><span class="status-badge delivered">Delivered</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-view">View</button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="pagination">
        <button class="pagination-btn">Previous</button>
        <button class="pagination-btn active">1</button>
        <button class="pagination-btn">2</button>
        <button class="pagination-btn">3</button>
        <button class="pagination-btn">4</button>
        <button class="pagination-btn">Next</button>
    </div>
</div>

@endsection
