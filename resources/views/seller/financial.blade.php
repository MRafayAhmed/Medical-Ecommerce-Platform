@extends('layouts.seller')

@section('title', 'Financial Overview - Seller')

@section('content')
<style>
    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 2rem;
    }

    .earnings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .earning-card {
        background: linear-gradient(135deg, var(--card-from), var(--card-to));
        padding: 2rem;
        border-radius: 16px;
        color: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
    }

    .earning-card::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .earning-card.total { --card-from: #3b82f6; --card-to: #2563eb; }
    .earning-card.monthly { --card-from: #10b981; --card-to: #059669; }
    .earning-card.pending { --card-from: #f59e0b; --card-to: #d97706; }
    .earning-card.withdrawable { --card-from: #8b5cf6; --card-to: #7c3aed; }

    .earning-label {
        font-size: 0.9rem;
        opacity: 0.9;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
    }

    .earning-value {
        font-size: 2.5rem;
        font-weight: 900;
        margin: 0.5rem 0;
    }

    .earning-change {
        font-size: 0.85rem;
        opacity: 0.9;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .transaction-card {
        background: white;
        padding: 2rem;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        margin-bottom: 2rem;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .section-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .btn-withdraw {
        padding: 0.75rem 2rem;
        background: linear-gradient(135deg, #10b981, #34d399);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-withdraw:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .transaction-table {
        width: 100%;
        border-collapse: collapse;
    }

    .transaction-table thead {
        background: #f9fafb;
    }

    .transaction-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 700;
        color: #374151;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
    }

    .transaction-table td {
        padding: 1rem;
        border-bottom: 1px solid #f3f4f6;
        color: #4b5563;
        font-size: 0.95rem;
    }

    .transaction-table tbody tr:hover {
        background: #f9fafb;
    }

    .transaction-status {
        padding: 0.4rem 0.9rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
        text-transform: uppercase;
    }

    .transaction-status.completed { background: #d1fae5; color: #065f46; }
    .transaction-status.pending { background: #fef3c7; color: #92400e; }
    .transaction-status.processing { background: #dbeafe; color: #1e40af; }

    .amount-positive { color: #10b981; font-weight: 700; }
    .amount-negative { color: #ef4444; font-weight: 700; }

    @media (max-width: 768px) {
        .earnings-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<h1 class="page-title">💰 Financial Overview</h1>

<!-- Earnings Summary -->
<div class="earnings-grid">
    <div class="earning-card total">
        <div class="earning-label">Total Earnings</div>
        <div class="earning-value">$48,567</div>
        <div class="earning-change">↑ 15% from last month</div>
    </div>

    <div class="earning-card monthly">
        <div class="earning-label">Earnings This Month</div>
        <div class="earning-value">$8,234</div>
        <div class="earning-change">↑ $1,250 vs last month</div>
    </div>

    <div class="earning-card pending">
        <div class="earning-label">Pending Payments</div>
        <div class="earning-value">$2,890</div>
        <div class="earning-change">From 28 orders</div>
    </div>

    <div class="earning-card withdrawable">
        <div class="earning-label">Withdrawable Balance</div>
        <div class="earning-value">$12,340</div>
        <div class="earning-change">Available now</div>
    </div>
</div>

<!-- Transaction History -->
<div class="transaction-card">
    <div class="section-header">
        <h2 class="section-title">Transaction History</h2>
        <button class="btn-withdraw">💵 Withdraw Balance</button>
    </div>

    <table class="transaction-table">
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Order ID</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>#PAY-8934</td>
                <td>#ORD-2834</td>
                <td>Order Payment</td>
                <td class="amount-positive">+$24.50</td>
                <td>Dec 10, 2025</td>
                <td><span class="transaction-status completed">Completed</span></td>
            </tr>
            <tr>
                <td>#PAY-8933</td>
                <td>#ORD-2833</td>
                <td>Order Payment</td>
                <td class="amount-positive">+$18.99</td>
                <td>Dec 10, 2025</td>
                <td><span class="transaction-status completed">Completed</span></td>
            </tr>
            <tr>
                <td>#WD-445</td>
                <td>-</td>
                <td>Withdrawal</td>
                <td class="amount-negative">-$5,000</td>
                <td>Dec 9, 2025</td>
                <td><span class="transaction-status processing">Processing</span></td>
            </tr>
            <tr>
                <td>#PAY-8932</td>
                <td>#ORD-2832</td>
                <td>Order Payment</td>
                <td class="amount-positive">+$156.00</td>
                <td>Dec 9, 2025</td>
                <td><span class="transaction-status completed">Completed</span></td>
            </tr>
            <tr>
                <td>#PAY-8931</td>
                <td>#ORD-2831</td>
                <td>Order Payment</td>
                <td class="amount-positive">+$12.75</td>
                <td>Dec 9, 2025</td>
                <td><span class="transaction-status completed">Completed</span></td>
            </tr>
            <tr>
                <td>#PAY-8930</td>
                <td>#ORD-2830</td>
                <td>Order Payment</td>
                <td class="amount-positive">+$28.00</td>
                <td>Dec 8, 2025</td>
                <td><span class="transaction-status pending">Pending</span></td>
            </tr>
            <tr>
                <td>#PAY-8929</td>
                <td>#ORD-2829</td>
                <td>Order Payment</td>
                <td class="amount-positive">+$33.50</td>
                <td>Dec 8, 2025</td>
                <td><span class="transaction-status completed">Completed</span></td>
            </tr>
            <tr>
                <td>#PAY-8928</td>
                <td>#ORD-2828</td>
                <td>Refund</td>
                <td class="amount-negative">-$16.25</td>
                <td>Dec 7, 2025</td>
                <td><span class="transaction-status completed">Completed</span></td>
            </tr>
            <tr>
                <td>#PAY-8927</td>
                <td>#ORD-2827</td>
                <td>Order Payment</td>
                <td class="amount-positive">+$42.00</td>
                <td>Dec 7, 2025</td>
                <td><span class="transaction-status completed">Completed</span></td>
            </tr>
            <tr>
                <td>#WD-444</td>
                <td>-</td>
                <td>Withdrawal</td>
                <td class="amount-negative">-$3,500</td>
                <td>Dec 5, 2025</td>
                <td><span class="transaction-status completed">Completed</span></td>
            </tr>
        </tbody>
    </table>
</div>

@endsection
