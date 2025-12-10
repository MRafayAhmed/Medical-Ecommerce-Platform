@extends('layouts.seller')

@section('title', 'Shipping & Logistics - Seller')

@section('content')
<style>
    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 2rem;
    }

    .shipping-card {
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

    .shipping-table {
        width: 100%;
        border-collapse: collapse;
    }

    .shipping-table thead {
        background: #f9fafb;
    }

    .shipping-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 700;
        color: #374151;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
    }

    .shipping-table td {
        padding: 1rem;
        border-bottom: 1px solid #f3f4f6;
        color: #4b5563;
        font-size: 0.95rem;
    }

    .shipping-table tbody tr:hover {
        background: #f9fafb;
    }

    .btn-action {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        border: none;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-right: 0.5rem;
    }

    .btn-update {
        background: #dbeafe;
        color: #1e40af;
    }

    .btn-invoice {
        background: #d1fae5;
        color: #065f46;
    }

    .btn-packing {
        background: #fef3c7;
        color: #92400e;
    }

    .courier-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .courier-card {
        padding: 1.5rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        transition: all 0.2s ease;
    }

    .courier-card:hover {
        border-color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
    }

    .courier-name {
        font-weight: 700;
        font-size: 1.1rem;
        color: #1f2937;
        margin-bottom: 0.5rem;
    }

    .courier-details {
        color: #6b7280;
        font-size: 0.9rem;
    }
</style>

<h1 class="page-title">🚚 Shipping & Logistics</h1>

<div class="shipping-card">
    <h3 class="section-title">Courier Partners</h3>
    <div class="courier-info">
        <div class="courier-card">
            <div class="courier-name">FedEx Express</div>
            <div class="courier-details">
                <p><strong>Contact:</strong> +1 800 463 3339</p>
                <p><strong>Avg Delivery:</strong> 2-3 days</p>
            </div>
        </div>

        <div class="courier-card">
            <div class="courier-name">DHL Express</div>
            <div class="courier-details">
                <p><strong>Contact:</strong> +1 800 225 5345</p>
                <p><strong>Avg Delivery:</strong> 1-2 days</p>
            </div>
        </div>

        <div class="courier-card">
            <div class="courier-name">UPS Ground</div>
            <div class="courier-details">
                <p><strong>Contact:</strong> +1 800 742 5877</p>
                <p><strong>Avg Delivery:</strong> 3-5 days</p>
            </div>
        </div>
    </div>
</div>

<div class="shipping-card">
    <h3 class="section-title">Manage Delivery Status</h3>
    <table class="shipping-table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Courier</th>
                <th>Tracking ID</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>#ORD-2834</td>
                <td>John Smith</td>
                <td>FedEx</td>
                <td>FX-892341</td>
                <td>Packed</td>
                <td>
                    <button class="btn-action btn-update">Update Status</button>
                    <button class="btn-action btn-invoice">Invoice</button>
                    <button class="btn-action btn-packing">Packing Slip</button>
                </td>
            </tr>
            <tr>
                <td>#ORD-2833</td>
                <td>Sarah Johnson</td>
                <td>DHL</td>
                <td>DHL-672189</td>
                <td>Shipped</td>
                <td>
                    <button class="btn-action btn-update">Update Status</button>
                    <button class="btn-action btn-invoice">Invoice</button>
                    <button class="btn-action btn-packing">Packing Slip</button>
                </td>
            </tr>
            <tr>
                <td>#ORD-2832</td>
                <td>Michael Brown</td>
                <td>UPS</td>
                <td>UPS-445823</td>
                <td>In Transit</td>
                <td>
                    <button class="btn-action btn-update">Update Status</button>
                    <button class="btn-action btn-invoice">Invoice</button>
                    <button class="btn-action btn-packing">Packing Slip</button>
                </td>
            </tr>
            <tr>
                <td>#ORD-2831</td>
                <td>Emily Davis</td>
                <td>FedEx</td>
                <td>FX-892340</td>
                <td>Delivered</td>
                <td>
                    <button class="btn-action btn-invoice">Invoice</button>
                    <button class="btn-action btn-packing">Packing Slip</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

@endsection
