@extends('layouts.admin')

@section('title', 'Manage Products')

@section('content')
@include('admin._navbar', ['hideAuth' => true])
<style>
    /* Use admin theme variables provided by admin._navbar for colors/spacings */

    /* Main content uses shared offsets from the navbar partial; keep some product-specific padding */
    .main-content {
        padding: 25px var(--main-gutter-right) 25px var(--main-gutter-left);
        min-height: calc(100vh - var(--topbar-height) - 24px);
        background: transparent; /* page background comes from the global admin theme */
    }

    .products-container {
        background: var(--card-bg);
        border-radius: 14px;
        box-shadow: 0 8px 22px rgba(2,6,23,0.06);
        padding: 20px;
    }

    .page-inner { width:100%; max-width:var(--page-max-width); margin:0 auto; padding:0 var(--main-gutter-right) 0 var(--main-gutter-left); box-sizing:border-box }

    /* header visuals moved to .page-controls (keeps top controls consistent with other admin pages) */

    .filters {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* page-controls and control styles to match Buyers/Sellers pages */
    .page-controls { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin: 6px 0 12px 0; flex-wrap: wrap }
    .page-controls h2 { margin: 0; font-size: 20px; font-weight: 700 }
    .page-controls .page-sub { margin: 4px 0 0 0; color: rgba(44,62,80,0.65); font-size: 13.5px; font-weight: 600 }

    .control-select { padding: 9px 12px; border-radius: 10px; border: 1px solid var(--primary); background: var(--card-bg); color: var(--text-color); font-weight: 600; min-width: 160px; transition: box-shadow 140ms ease }
    .control-select:focus { outline: none; box-shadow: 0 6px 18px rgba(0,86,179,0.10) }

    .control-btn { display: inline-flex; align-items: center; gap: 8px; padding: 9px 14px; border-radius: 10px; border: none; cursor: pointer; font-weight: 700; color: #fff; background: linear-gradient(180deg, var(--primary), color-mix(in srgb, var(--primary) 85%, black 15%)); box-shadow: 0 6px 12px rgba(0,86,179,0.08) }
    .control-btn i { font-size: 16px }
    .control-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,86,179,0.1) }

    .filters select,
    .filters input {
        padding: 10px 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
        background: white;
    }

    .add-btn, .export-btn {
        background: linear-gradient(180deg, var(--primary), color-mix(in srgb, var(--primary) 85%, black 15%));
        color: #fff;
        border: none;
        padding: 9px 14px;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 6px 12px rgba(0,86,179,0.08);
        transition: transform 120ms ease, box-shadow 120ms ease;
    }

    .add-btn:hover, .export-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,86,179,0.1);
    }

    .export-btns {
        display: flex;
        gap: 10px;
    }

    .products-table {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
        background: transparent;
    }

    thead {
        background: var(--primary);
        color: white;
    }

    th, td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    tbody tr {
        transition: all 0.3s;
    }

    tbody tr:hover {
        background: rgba(0,86,179,0.03);
        transform: scale(1.01);
    }

    /* Status Badges */
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 13px;
    }

    .status-instock { background: rgba(0, 200, 83, 0.1); color: #00c853; }
    .status-lowstock { background: rgba(255, 193, 7, 0.1); color: #ffb300; }
    .status-outofstock { background: rgba(244, 67, 54, 0.1); color: #f44336; }

    /* Action Buttons */
    /* Action buttons — aligned with Buyers / Sellers theme */
    .action-btn { border: none; padding: 8px 12px; border-radius: 10px; font-size: 13px; cursor: pointer; }
    .action-view { background: rgba(0,86,179,0.06); color: var(--primary); font-weight: 700; }
    .action-view:hover { background: var(--primary); color: #fff; }
    .action-delete { background: rgba(220,53,69,0.06); color: #dc3545; font-weight: 700; }
    .action-delete:hover { background: #dc3545; color: #fff; }

    /* Modal Styling */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.4);
        backdrop-filter: blur(3px);
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: var(--card-bg);
        margin: auto;
        padding: 25px;
        border-radius: 16px;
        width: 520px;
        max-width: 90%;
        box-shadow: 0 4px 12px var(--shadow);
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .modal-header h3 {
        color: var(--primary);
        font-weight: 600;
    }

    .close-btn {
        cursor: pointer;
        font-size: 22px;
        font-weight: bold;
        color: #999;
    }

    .close-btn:hover {
        color: var(--primary);
    }

    .product-detail {
        text-align: center;
    }

    .product-detail img {
        width: 90px;
        height: 90px;
        border-radius: 12px;
        object-fit: cover;
        margin-bottom: 10px;
        border: 3px solid var(--primary);
    }

    .product-detail h4 {
        color: var(--text-color);
        margin-bottom: 5px;
    }

    .product-detail p {
        color: gray;
        font-size: 14px;
        margin-bottom: 15px;
    }

</style>

<div class="main-content" id="mainContent">
    <div class="page-inner">
        <div class="page-controls">
            <div>
                <h2>Manage Products</h2>
                <p class="page-sub">Manage and review listed products, stock levels, and sellers.</p>
            </div>
            <div class="filters">
                <select id="productFilter" class="control-select">
                    <option value="all">All</option>
                    <option value="instock">In Stock</option>
                    <option value="lowstock">Low Stock</option>
                    <option value="outofstock">Out of Stock</option>
                </select>
                <button id="addProductBtn" class="control-btn primary-btn"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add Product</button>
                <button id="exportPdfBtn" class="control-btn primary-btn" title="Export PDF"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Export PDF</button>
            </div>
        </div>

    <div class="products-container">
        <div class="products-table">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Generic Name</th>
                        <th>Category</th>
                        <th>Seller</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productTableBody">
                    <tr data-status="instock">
                        <td>1</td>
                        <td>Panadol Extra</td>
                        <td>Paracetamol</td>
                        <td>Fever & Pain Relief</td>
                        <td>MedPlus Store</td>
                        <td>$4.50</td>
                        <td>500</td>
                        <td><span class="status-badge status-instock">In Stock</span></td>
                        <td>
                            <button class="action-btn action-view"
                                onclick="viewProduct('Panadol Extra','Paracetamol','Fever & Pain Relief','MedPlus Store','$4.50',500,'In Stock','/images/panadol.jpg','Painkiller used for fever and headache.')">
                                View
                            </button>
                            <button class="action-btn action-delete">Delete</button>
                        </td>
                    </tr>
                    <tr data-status="lowstock">
                        <td>2</td>
                        <td>Augmentin 625mg</td>
                        <td>Amoxicillin + Clavulanic Acid</td>
                        <td>Antibiotics</td>
                        <td>HealthMart</td>
                        <td>$9.00</td>
                        <td>35</td>
                        <td><span class="status-badge status-lowstock">Low Stock</span></td>
                        <td>
                            <button class="action-btn action-view"
                                onclick="viewProduct('Augmentin 625mg','Amoxicillin + Clavulanic Acid','Antibiotics','HealthMart','$9.00',35,'Low Stock','/images/augmentin.jpg','Antibiotic used for bacterial infections.')">
                                View
                            </button>
                            <button class="action-btn action-delete">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</div>

<!-- Product Modal -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Product Details</h3>
            <span class="close-btn" onclick="closeProductModal()">&times;</span>
        </div>
        <div class="product-detail" id="productDetail"></div>
    </div>
</div>

<script>
    const productFilter = document.getElementById('productFilter');
    const productTableBody = document.getElementById('productTableBody');
    const productSearch = document.getElementById('productSearch');
    const productModal = document.getElementById('productModal');
    const productDetail = document.getElementById('productDetail');

    productFilter.addEventListener('change', function () {
        const value = this.value;
        productTableBody.querySelectorAll('tr').forEach(row => {
            row.style.display = (value === 'all' || row.dataset.status === value) ? '' : 'none';
        });
    });

    // small product search input removed; only enable search behavior when element exists
    if (productSearch) {
        productSearch.addEventListener('keyup', function () {
            const term = this.value.toLowerCase();
            productTableBody.querySelectorAll('tr').forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
        });
    }

    // Export PDF button (client-side print/export similar to Buyers/Sellers pattern)
    (function(){
        const exportBtn = document.getElementById('exportPdfBtn');
        if (!exportBtn) return;
        exportBtn.addEventListener('click', function () {
            const content = document.querySelector('.products-container');
            if (!content) return alert('Nothing to export.');
            const styles = `body{font-family:Inter, Arial, sans-serif; color:#2c3e50; margin:20px} h2{color:#2c3e50} table{width:100%; border-collapse:collapse; margin-top:12px} th,td{padding:10px; border:1px solid #e6eef8; text-align:left} th{background:#0056b3; color:white}`;
            const win = window.open('', '_blank');
            try {
                win.document.open();
                win.document.write('<!doctype html><html><head><title>Products Export</title>');
                win.document.write('<meta charset="utf-8">');
                win.document.write('<style>' + styles + '</style>');
                win.document.write('</head><body>');
                win.document.write('<h2>Products — Export</h2>');
                const table = content.querySelector('table');
                if (table) win.document.write(table.outerHTML); else win.document.write(content.innerHTML);
                win.document.write('</body></html>');
                win.document.close();
                win.focus();
                setTimeout(function(){ try { win.print(); } catch(e) { console.error(e); } try { win.close(); } catch(e) {} }, 500);
            } catch (err) {
                console.error('Export failed', err);
                try { win.close(); } catch(e) {}
                alert('Export failed in this browser.');
            }
        });
    })();

    function viewProduct(name, generic, category, seller, price, stock, status, image, desc) {
        productDetail.innerHTML = `
            <img src="${image}" alt="Product Image">
            <h4>${name}</h4>
            <p><strong>Generic:</strong> ${generic}</p>
            <p><strong>Category:</strong> ${category}</p>
            <p><strong>Seller:</strong> ${seller}</p>
            <p><strong>Price:</strong> ${price}</p>
            <p><strong>Stock:</strong> ${stock}</p>
            <p><strong>Status:</strong> ${status}</p>
            <p><strong>Description:</strong> ${desc}</p>
        `;
        productModal.style.display = "flex";
    }

    function closeProductModal() {
        productModal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target === productModal) closeProductModal();
    }
</script>
@endsection
