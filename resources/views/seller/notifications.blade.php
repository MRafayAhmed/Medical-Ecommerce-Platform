@extends('layouts.seller')

@section('title', 'Notifications - Seller')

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

    .btn-mark-all {
        padding: 0.75rem 1.5rem;
        background: #f3f4f6;
        color: #4b5563;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    .notification-list {
        background: white;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .notification-item {
        padding: 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        gap: 1rem;
        transition: all 0.2s ease;
    }

    .notification-item:hover {
        background: #f9fafb;
    }

    .notification-item.unread {
        background: #eff6ff;
    }

    .notification-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .notification-icon.order { background: #dbeafe; }
    .notification-icon.stock { background: #fef3c7; }
    .notification-icon.payment { background: #d1fae5; }
    .notification-icon.document { background: #e0e7ff; }

    .notification-content {
        flex: 1;
    }

    .notification-title {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }

    .notification-body {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 0.5rem;
    }

    .notification-time {
        color: #9ca3af;
        font-size: 0.85rem;
    }

    .unread-badge {
        background: #3b82f6;
        color: white;
        font-size: 0.7rem;
        padding: 0.2rem 0.5rem;
        border-radius: 10px;
        margin-left: 0.5rem;
    }
</style>

<div class="page-header">
    <h1 class="page-title">🔔 Notifications</h1>
    <button class="btn-mark-all">Mark All as Read</button>
</div>

<div class="notification-list">
    <div class="notification-item unread">
        <div class="notification-icon order">📦</div>
        <div class="notification-content">
            <div class="notification-title">New Order Received <span class="unread-badge">New</span></div>
            <div class="notification-body">You have received a new order #ORD-2834 from John Smith.</div>
            <div class="notification-time">2 hours ago</div>
        </div>
    </div>

    <div class="notification-item unread">
        <div class="notification-icon stock">⚠️</div>
        <div class="notification-content">
            <div class="notification-title">Stock Running Low <span class="unread-badge">New</span></div>
            <div class="notification-body">Metformin 500mg stock is running low. Only 8 units remaining.</div>
            <div class="notification-time">5 hours ago</div>
        </div>
    </div>

    <div class="notification-item">
        <div class="notification-icon payment">💰</div>
        <div class="notification-content">
            <div class="notification-title">Payment Released</div>
            <div class="notification-body">Payment of $156.00 for order #ORD-2832 has been released to your account.</div>
            <div class="notification-time">1 day ago</div>
        </div>
    </div>

    <div class="notification-item">
        <div class="notification-icon order">❌</div>
        <div class="notification-content">
            <div class="notification-title">Order Cancelled</div>
            <div class="notification-body">Order #ORD-2828 has been cancelled by the buyer.</div>
            <div class="notification-time">2 days ago</div>
        </div>
    </div>

    <div class="notification-item">
        <div class="notification-icon document">📄</div>
        <div class="notification-content">
            <div class="notification-title">Document Verification Status</div>
            <div class="notification-body">Your license documents have been verified and approved.</div>
            <div class="notification-time">3 days ago</div>
        </div>
    </div>

    <div class="notification-item">
        <div class="notification-icon stock">⚠️</div>
        <div class="notification-content">
            <div class="notification-title">Stock Alert</div>
            <div class="notification-body">Omeprazole 20mg is out of stock. Please restock immediately.</div>
            <div class="notification-time">4 days ago</div>
        </div>
    </div>

    <div class="notification-item">
        <div class="notification-icon payment">💰</div>
        <div class="notification-content">
            <div class="notification-title">Withdrawal Processed</div>
            <div class="notification-body">Your withdrawal request of $5,000 is being processed.</div>
            <div class="notification-time">5 days ago</div>
        </div>
    </div>
</div>

@endsection
