@extends('layouts.seller')

@section('title', 'Inventory Management - Seller')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        margin: 0;
    }

    .btn-add-product {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #10b981, #34d399);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-add-product:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .alert-section {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        padding: 1.25rem 1.5rem;
        border-radius: 12px;
        border-left: 4px solid #f59e0b;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .alert-icon {
        font-size: 2rem;
    }

    .alert-content h4 {
        margin: 0 0 0.25rem 0;
        color: #92400e;
        font-weight: 700;
    }

    .alert-content p {
        margin: 0;
        color: #78350f;
        font-size: 0.95rem;
    }

    .alert-link {
        color: #92400e;
        font-weight: 700;
        text-decoration: underline;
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
    .stat-card.active { --stat-color: #10b981; }
    .stat-card.low-stock { --stat-color: #ef4444; }
    .stat-card.out-of-stock { --stat-color: #dc2626; }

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

    .inventory-controls {
        background: white;
        padding: 1.5rem;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        margin-bottom: 2rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
    }

    .search-box {
        flex: 1;
        min-width: 280px;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }

    .filter-dropdown {
        padding: 0.75rem 1.25rem;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: white;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .filter-dropdown:hover {
        border-color: #3b82f6;
    }

    .btn-bulk {
        padding: 0.75rem 1.25rem;
        background: #f3f4f6;
        color: #4b5563;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-bulk:hover {
        background: #e5e7eb;
    }

    .inventory-table-card {
        background: white;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .inventory-table {
        width: 100%;
        border-collapse: collapse;
    }

    .inventory-table thead {
        background: #f9fafb;
    }

    .inventory-table th {
        padding: 1.25rem 1rem;
        text-align: left;
        font-weight: 700;
        color: #374151;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
    }

    .inventory-table td {
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f3f4f6;
        color: #4b5563;
        font-size: 0.95rem;
    }

    .inventory-table tbody tr:hover {
        background: #f9fafb;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .product-image {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        object-fit: cover;
        background: #f3f4f6;
    }

    .product-details h4 {
        margin: 0 0 0.25rem 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #1f2937;
    }

    .product-details p {
        margin: 0;
        font-size: 0.8rem;
        color: #9ca3af;
    }

    .stock-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stock-badge.in-stock {
        background: #d1fae5;
        color: #065f46;
    }

    .stock-badge.low-stock {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-badge.out-of-stock {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-toggle {
        position: relative;
        display: inline-block;
        width: 48px;
        height: 26px;
    }

    .status-toggle input {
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
        border-radius: 26px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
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
        transform: translateX(22px);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-edit {
        background: #dbeafe;
        color: #1e40af;
    }

    .btn-edit:hover {
        background: #bfdbfe;
    }

    .btn-delete {
        background: #fee2e2;
        color: #991b1b;
    }

    .btn-delete:hover {
        background: #fecaca;
    }

    @media (max-width: 768px) {
        .inventory-table {
            font-size: 0.85rem;
        }

        .inventory-table th, .inventory-table td {
            padding: 0.75rem 0.5rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-header">
    <h1 class="page-title">📦 Inventory Management</h1>
    <a href="#" class="btn-add-product">
        <i class="bi bi-plus-circle"></i>
        Add New Product
    </a>
</div>

<!-- Low Stock Alert -->
<div class="alert-section">
    <div class="alert-icon">⚠️</div>
    <div class="alert-content">
        <h4>Low Stock Alert!</h4>
        <p>You have <strong>8 products</strong> with low stock levels. <a href="#" class="alert-link">View all low stock items</a></p>
    </div>
</div>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card total">
        <div class="stat-label">Total Products</div>
        <div class="stat-value">156</div>
    </div>
    <div class="stat-card active">
        <div class="stat-label">Active Products</div>
        <div class="stat-value">142</div>
    </div>
    <div class="stat-card low-stock">
        <div class="stat-label">Low Stock</div>
        <div class="stat-value">8</div>
    </div>
    <div class="stat-card out-of-stock">
        <div class="stat-label">Out of Stock</div>
        <div class="stat-value">3</div>
    </div>
</div>

<!-- Controls -->
<div class="inventory-controls">
    <div class="search-box">
        <i class="bi bi-search search-icon"></i>
        <input type="text" class="search-input" placeholder="Search products, SKU, or generic name...">
    </div>
    <select class="filter-dropdown">
        <option>All Categories</option>
        <option>Antibiotics</option>
        <option>Pain Relief</option>
        <option>Vitamins</option>
        <option>Diabetes</option>
        <option>Cardiovascular</option>
    </select>
    <select class="filter-dropdown">
        <option>Stock Status</option>
        <option>In Stock</option>
        <option>Low Stock</option>
        <option>Out of Stock</option>
    </select>
    <button class="btn-bulk">
        <i class="bi bi-upload"></i> Bulk Update
    </button>
</div>

<!-- Inventory Table -->
<div class="inventory-table-card">
    <table class="inventory-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Generic Name</th>
                <th>SKU</th>
                <th>Category</th>
                <th>Stock Level</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="product-info">
                        <div class="product-image">💊</div>
                        <div class="product-details">
                            <h4>Paracetamol 500mg</h4>
                            <p>Tablet</p>
                        </div>
                    </div>
                </td>
                <td>Acetaminophen</td>
                <td>MED-PAR-500</td>
                <td>Pain Relief</td>
                <td><span class="stock-badge in-stock">250 Units</span></td>
                <td>$12.50</td>
                <td>
                    <label class="status-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="product-info">
                        <div class="product-image">💊</div>
                        <div class="product-details">
                            <h4>Amoxicillin 250mg</h4>
                            <p>Capsule</p>
                        </div>
                    </div>
                </td>
                <td>Amoxicillin</td>
                <td>MED-AMX-250</td>
                <td>Antibiotics</td>
                <td><span class="stock-badge in-stock">180 Units</span></td>
                <td>$18.99</td>
                <td>
                    <label class="status-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="product-info">
                        <div class="product-image">💊</div>
                        <div class="product-details">
                            <h4>Insulin Glargine 100U</h4>
                            <p>Injectable</p>
                        </div>
                    </div>
                </td>
                <td>Insulin Glargine</td>
                <td>MED-INS-100</td>
                <td>Diabetes</td>
                <td><span class="stock-badge low-stock">15 Units</span></td>
                <td>$52.00</td>
                <td>
                    <label class="status-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="product-info">
                        <div class="product-image">💊</div>
                        <div class="product-details">
                            <h4>Vitamin D3 1000 IU</h4>
                            <p>Tablet</p>
                        </div>
                    </div>
                </td>
                <td>Cholecalciferol</td>
                <td>MED-VIT-D3</td>
                <td>Vitamins</td>
                <td><span class="stock-badge in-stock">420 Units</span></td>
                <td>$15.75</td>
                <td>
                    <label class="status-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="product-info">
                        <div class="product-image">💊</div>
                        <div class="product-details">
                            <h4>Metformin 500mg</h4>
                            <p>Tablet</p>
                        </div>
                    </div>
                </td>
                <td>Metformin HCl</td>
                <td>MED-MET-500</td>
                <td>Diabetes</td>
                <td><span class="stock-badge low-stock">8 Units</span></td>
                <td>$11.25</td>
                <td>
                    <label class="status-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="product-info">
                        <div class="product-image">💊</div>
                        <div class="product-details">
                            <h4>Omeprazole 20mg</h4>
                            <p>Capsule</p>
                        </div>
                    </div>
                </td>
                <td>Omeprazole</td>
                <td>MED-OME-20</td>
                <td>Digestive</td>
                <td><span class="stock-badge out-of-stock">0 Units</span></td>
                <td>$14.00</td>
                <td>
                    <label class="status-toggle">
                        <input type="checkbox">
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="product-info">
                        <div class="product-image">💊</div>
                        <div class="product-details">
                            <h4>Lisinopril 10mg</h4>
                            <p>Tablet</p>
                        </div>
                    </div>
                </td>
                <td>Lisinopril</td>
                <td>MED-LIS-10</td>
                <td>Cardiovascular</td>
                <td><span class="stock-badge in-stock">156 Units</span></td>
                <td>$16.25</td>
                <td>
                    <label class="status-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="product-info">
                        <div class="product-image">💊</div>
                        <div class="product-details">
                            <h4>Atorvastatin 20mg</h4>
                            <p>Tablet</p>
                        </div>
                    </div>
                </td>
                <td>Atorvastatin</td>
                <td>MED-ATO-20</td>
                <td>Cardiovascular</td>
                <td><span class="stock-badge in-stock">92 Units</span></td>
                <td>$21.00</td>
                <td>
                    <label class="status-toggle">
                        <input type="checkbox" checked>
                        <span class="toggle-slider"></span>
                    </label>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-edit"><i class="bi bi-pencil"></i></button>
                        <button class="btn-icon btn-delete"><i class="bi bi-trash"></i></button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

@endsection
