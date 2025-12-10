@extends('layouts.seller')

@section('title', 'Store Analytics - Seller')

@section('content')
<style>
    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 2rem;
    }

    .chart-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .chart-card {
        background: white;
        padding: 2rem;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    }

    .chart-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.5rem;
    }

    .chart-placeholder {
        width: 100%;
        height: 300px;
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-weight: 600;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .chart-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<h1 class="page-title">📈 Store Analytics</h1>

<div class="chart-grid">
    <div class="chart-card">
        <h3 class="chart-title">📊 Monthly Sales Chart</h3>
        <div class="chart-placeholder">Line/Bar Chart (Sales Trend)</div>
    </div>

    <div class="chart-card">
        <h3 class="chart-title">📦 Order Volume Chart</h3>
        <div class="chart-placeholder">Order Volume Over Time</div>
    </div>

    <div class="chart-card">
        <h3 class="chart-title">🏷️ Category-wise Sales</h3>
        <div class="chart-placeholder">Pie/Donut Chart (Sales by Category)</div>
    </div>

    <div class="chart-card">
        <h3 class="chart-title">💰 Revenue Growth</h3>
        <div class="chart-placeholder">Revenue Growth Trend</div>
    </div>
</div>

@endsection
