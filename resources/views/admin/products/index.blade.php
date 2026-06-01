<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #5d1c2a;
            --brand-hover: #7a2438;
            --brand-light: #f5e6ea;
        }

body { background: #f5f5f5; font-family: 'DM Sans', sans-serif; }
        /* ── Sidebar ── */
        .sidebar {
            width: 220px;
            background: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column;
            overflow-y: auto; z-index: 1040;
            transition: transform 0.25s ease;
        }
        .sidebar-brand { padding: 16px; border-bottom: 1px solid #e5e7eb; text-align: center; }
        .sidebar-brand img { width: 100%; height: 120px; object-fit: contain; display: block; }
        .sidebar-menu { padding: 12px 0; flex: 1; }
        .menu-label { font-size: 10px; color: #999; font-weight: 700; padding: 8px 16px 4px; text-transform: uppercase; }
        .menu-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 16px; color: var(--brand);
            text-decoration: none; font-size: 13px; font-weight: 500;
        }
        .menu-item:hover, .menu-item.active {
            background: var(--brand-light); border-radius: 6px; margin: 0 8px; padding: 9px 8px;
        }
        .menu-item i { width: 16px; text-align: center; }
        .sidebar-footer { padding: 16px; border-top: 1px solid #e5e7eb; }
        .sidebar-footer button {
            background: none; border: none; color: var(--brand);
            cursor: pointer; font-size: 13px; font-weight: 500;
            display: flex; align-items: center; gap: 8px;
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: 4px 0 20px rgba(0,0,0,0.15); }
        }

        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.4); z-index: 1039;
        }
        .sidebar-overlay.show { display: block; }

        /* ── Main ── */
        .main { margin-left: 220px; min-height: 100vh; display: flex; flex-direction: column; }
        @media (max-width: 991.98px) { .main { margin-left: 0; } }

        /* ── Topbar ── */
        .topbar {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: 14px 24px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100; gap: 12px;
        }
        .topbar h1 { font-size: 18px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .topbar p { font-size: 13px; color: #888; margin: 0; }
        .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--brand); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px; flex-shrink: 0;
        }
        .hamburger {
            display: none; background: none; border: none;
            color: var(--brand); font-size: 20px;
            cursor: pointer; padding: 4px 8px; border-radius: 6px;
        }
        .hamburger:hover { background: var(--brand-light); }
        @media (max-width: 991.98px) { .hamburger { display: inline-flex; align-items: center; } }
        @media (max-width: 575.98px) { .topbar p { display: none; } .topbar h1 { font-size: 15px; } }

        /* ── wo-card ── */
        .wo-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        .wo-card-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 20px; border-bottom: 1px solid #f3f4f6;
        }
        .wo-card-header h3 {
            font-size: 14px; font-weight: 700; color: #1a1a1a; margin: 0;
            display: flex; align-items: center; gap: 8px;
        }

        /* ── Table ── */
        table { font-size: 13px; }
        th { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        td { vertical-align: middle; }
        .table > :not(caption) > * > * { padding: 13px 16px; }
        .table thead > * > * { padding: 10px 16px; background: #f9fafb; }

        /* ── Buttons ── */
        .btn-brand { background: var(--brand); color: #fff; border: none; font-size: 13px; font-weight: 600; }
        .btn-brand:hover { background: var(--brand-hover); color: #fff; }
        .btn-edit { background: #fff3cd; color: #856404; border: none; border-radius: 6px; }
        .btn-delete { background: #fee2e2; color: #991b1b; border: none; border-radius: 6px; }
        .btn-cancel { background: #f5f5f5; color: #555; border: none; cursor: pointer; border-radius: 6px; }

        /* ── Alert ── */
        .alert-success { background: #d1fae5; color: #065f46; border: none; border-radius: 8px; font-size: 13px; }

        /* ── Mobile cards ── */
        .mobile-cards { display: none; }
        @media (max-width: 575.98px) {
            .desktop-table { display: none; }
            .mobile-cards { display: block; padding: 12px; }
        }
        .dc { background: #fff; border: 1px solid #f0f0f0; border-radius: 8px; padding: 14px; margin-bottom: 10px; font-size: 13px; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
        .dc-name  { font-weight: 700; font-size: 14px; color: var(--brand); }
        .dc-label { font-size: 11px; color: #888; font-weight: 600; display: block; }
        .dc-value { color: #333; }

        /* ── Pagination ── */
        .pagination-container { padding: 12px 20px; }
        .pagination-container nav > div:first-child { display: none !important; }
        .pagination-container nav p { display: none !important; }
        .pagination-container nav div:last-child {
            justify-content: flex-end !important;
            display: flex; gap: 6px;
        }

        /* ── Modal ── */
        .modal-header { border-bottom: 1px solid #f0f0f0; padding: 12px 20px; }
        .modal-footer { border-top: 1px solid #f0f0f0; padding: 10px 20px; }
        .modal-body { padding: 16px 20px; }
        .modal-dialog { max-width: 360px; }
        .modal-title { font-size: 14px !important; }
        .form-label { font-size: 12px; font-weight: 600; color: #555; }
        .form-control { height: 34px; padding: 6px 10px; font-size: 13px; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 2px rgba(93,28,42,0.1); }
        .modal-body .mb-3, .modal-body .mb-2 { margin-bottom: 10px !important; }
    </style>
</head>
<body>

<!-- Sidebar overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="/admin/dashboard">
            <img src="/img/logo.jpg" alt="Renzian's Handcraft">
        </a>
    </div>
    <nav class="sidebar-menu">
        <div class="menu-label">Main</div>
        <a href="/admin/dashboard" class="menu-item"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <div class="menu-label">Transactions</div>
        <a href="/admin/orders" class="menu-item"><i class="fa-solid fa-clipboard-list"></i> Orders</a>
        <a href="/admin/production" class="menu-item"><i class="fa-solid fa-gears"></i> Production</a>
        <a href="/admin/payments" class="menu-item"><i class="fa-solid fa-credit-card"></i> Payments</a>
        <a href="/admin/deliveries" class="menu-item"><i class="fa-solid fa-truck"></i> Deliveries</a>
        <div class="menu-label">Management</div>
        <a href="/admin/customers" class="menu-item"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="/admin/products" class="menu-item active"><i class="fa-solid fa-basket-shopping"></i> Products</a>
        <a href="/admin/inventory" class="menu-item"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="/logout">
            @csrf
            <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </div>
</div>

<!-- Main -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-2">
            <button class="hamburger" onclick="toggleSidebar()" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div>
                <h1>Products</h1>
                <p>Manage your handcraft products</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <!-- Page Body -->
    <div class="p-3 p-md-4" style="display:flex; flex-direction:column; gap:16px;">

        @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        <!-- Products Card -->
        <div class="wo-card">
            <div class="wo-card-header">
                <h3><i class="fa-solid fa-list-ul" style="color:#6b7280;"></i> Product List</h3>
                <button class="btn btn-brand btn-sm" onclick="openAddModal()">
                    <i class="fa-solid fa-plus"></i> Add Product
                </button>
            </div>

            {{-- Desktop/Tablet: scrollable table --}}
            <div class="desktop-table table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product Name</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $i => $product)
                        <tr>
                            <td>{{ $products->firstItem() + $i }}</td>
                            <td><strong>{{ $product->ProductName }}</strong></td>
                            <td>{{ $product->ProductType }}</td>
                            <td>₱{{ number_format($product->Price, 2) }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-edit btn-sm"
                                        onclick="openEditModal({{ $product->ProductID }}, '{{ addslashes($product->ProductName) }}', '{{ addslashes($product->ProductType) }}', {{ $product->Price }})">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form method="POST" action="/admin/products/{{ $product->ProductID }}"
                                          onsubmit="return confirm('Delete this product?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-delete btn-sm" type="submit">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="fa-solid fa-inbox" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
                                No products found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile: card layout --}}
            <div class="mobile-cards">
                @forelse($products as $i => $product)
                <div class="dc">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                        <span class="dc-name">{{ $product->ProductName }}</span>
                        <span style="font-size:11px;color:#aaa;">#{{ $products->firstItem() + $i }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;">
                        <div><span class="dc-label">Type</span><span class="dc-value">{{ $product->ProductType }}</span></div>
                        <div><span class="dc-label">Price</span><span class="dc-value">₱{{ number_format($product->Price, 2) }}</span></div>
                    </div>
                    <div style="display:flex;gap:8px;justify-content:flex-end;">
                        <button class="btn btn-sm btn-edit"
                            onclick="openEditModal({{ $product->ProductID }}, '{{ addslashes($product->ProductName) }}', '{{ addslashes($product->ProductType) }}', {{ $product->Price }})">
                            <i class="fa-solid fa-pen"></i> Edit
                        </button>
                        <form method="POST" action="/admin/products/{{ $product->ProductID }}"
                              onsubmit="return confirm('Delete this product?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-delete" type="submit">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <p style="text-align:center;color:#aaa;font-size:13px;padding:30px;">No products found.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                {{ $products->withQueryString()->links() }}
            </div>
        </div>

    </div>
</div>

<!-- ── Add Modal ── -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-plus me-1"></i> Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/admin/products">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control form-control-sm" name="product_name" required placeholder="e.g. Woven Basket">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Type</label>
                        <input type="text" class="form-control form-control-sm" name="product_type" required placeholder="e.g. Basket, Bag, Decor">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Price (₱)</label>
                        <input type="number" class="form-control form-control-sm" name="price" required min="0" step="0.01" placeholder="e.g. 250.00">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── Edit Modal ── -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-pen me-1"></i> Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control form-control-sm" name="product_name" id="editName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Type</label>
                        <input type="text" class="form-control form-control-sm" name="product_type" id="editType" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Price (₱)</label>
                        <input type="number" class="form-control form-control-sm" name="price" id="editPrice" required min="0" step="0.01">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm">Update Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
    window.addEventListener('resize', () => { if (window.innerWidth > 991) closeSidebar(); });

    function openAddModal() {
        new bootstrap.Modal(document.getElementById('addModal')).show();
    }
    function openEditModal(id, name, type, price) {
        document.getElementById('editName').value  = name;
        document.getElementById('editType').value  = type;
        document.getElementById('editPrice').value = price;
        document.getElementById('editForm').action = '/admin/products/' + id;
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }
</script>

</body>
</html>