<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #5d1c2a;
            --brand-hover: #7a2438;
            --brand-light: #f5e6ea;
        }

        body { background: #f5f5f5; font-family: 'DM Sans', sans-serif; margin: 0; }

        /* ── Sidebar ── */
        .sidebar {
            width: 220px; background: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed; top: 0; left: 0; bottom: 0;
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
            padding: 14px 20px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar h1 { font-size: 17px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .topbar p  { font-size: 12px; color: #888; margin: 0; }
        .avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--brand); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }
        .hamburger {
            display: none; background: none; border: none;
            color: var(--brand); font-size: 20px; cursor: pointer; margin-right: 10px;
        }
        @media (max-width: 991.98px) {
            .hamburger { display: inline-flex; align-items: center; }
            .topbar p { display: none; }
            .topbar h1 { font-size: 15px; }
        }

        /* ── Banners ── */
        .banner {
            border-radius: 8px; padding: 10px 16px;
            font-size: 13px; display: flex; align-items: center; gap: 8px;
        }
        .banner-warn    { background: #fffbeb; border: 1px solid #fcd34d; color: #78350f; }
        .banner-success { background: #d1fae5; color: #065f46; border: none; }

        /* ── Filter Bar (matches Production) ── */
        .filter-bar {
            background: #fff;
            border-radius: 10px;
            padding: 14px 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        .search-wrap {
            flex: 1; min-width: 200px; position: relative;
        }
        .search-wrap i {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            color: #aaa; font-size: 13px; pointer-events: none;
        }
        .search-wrap input {
            padding-left: 34px; border-radius: 8px;
            border: 1px solid #e5e7eb; font-size: 13px;
            height: 38px; width: 100%;
        }
        .search-wrap input:focus {
            outline: none; border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(93,28,42,0.08);
        }
        .filter-select {
            height: 38px; border-radius: 8px;
            border: 1px solid #e5e7eb; font-size: 13px;
            padding: 0 32px 0 12px; color: #374151; min-width: 150px;
            appearance: none;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23999' d='M6 8L1 3h10z'/%3E%3C/svg%3E") no-repeat right 12px center #fff;
        }
        .filter-select:focus {
            outline: none; border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(93,28,42,0.08);
        }
        .btn-filter {
            background: var(--brand); color: #fff; border: none;
            border-radius: 8px; height: 38px; padding: 0 20px;
            font-size: 13px; font-weight: 600;
            display: inline-flex; align-items: center; gap: 6px;
            cursor: pointer; white-space: nowrap; text-decoration: none;
        }
        .btn-filter:hover { background: var(--brand-hover); color: #fff; }
        .btn-clear {
            font-size: 13px; color: #888; text-decoration: none;
            white-space: nowrap; background: none; border: none; cursor: pointer;
        }

        /* ── Work Orders / Inventory Card (matches Production) ── */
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

        /* ── Tabs ── */
        .tabs { display: flex; padding: 0 20px; border-bottom: 1px solid #e5e7eb; }
        .tab-btn {
            background: none; border: none; border-bottom: 2px solid transparent;
            padding: 10px 18px; font-size: 13px; font-weight: 500;
            color: #888; cursor: pointer; margin-bottom: -1px;
        }
        .tab-btn.active { color: var(--brand); border-bottom-color: var(--brand); font-weight: 600; }
        .tab-btn:hover:not(.active) { color: #333; }

        /* ── Table (matches Production) ── */
        table { font-size: 13px; }
        th { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        td { vertical-align: middle; }
        .table > :not(caption) > * > * { padding: 13px 16px; }
        .table thead > * > * { padding: 10px 16px; background: #f9fafb; }

        /* ── Badges ── */
        .pill {
            font-size: 12px; font-weight: 600; border-radius: 20px;
            padding: 3px 10px; display: inline-flex; align-items: center; gap: 4px;
        }
        .pill-ok  { background: none; color: #065f46; }
.pill-low { background: none; color: #991b1b; }
        /* ── Buttons ── */
        .btn-brand { background: var(--brand); color: #fff; border: none; font-size: 13px; font-weight: 600; border-radius: 8px; }
        .btn-brand:hover { background: var(--brand-hover); color: #fff; }
        .btn-cancel { background: #f0f0f0; color: #555; border: none; font-size: 13px; border-radius: 6px; padding: 7px 14px; cursor: pointer; }

        /* ── Pagination ── */
        .pagination-container { padding: 12px 20px; }
        .pagination-container nav > div:first-child { display: none !important; }
        .pagination-container nav p { display: none !important; }
        .pagination-container p { display: none !important; }
        .pagination-container nav div:last-child {
            justify-content: flex-end !important;
            display: flex; gap: 6px;
        }

        /* ── Modals ── */
        .modal-header { border-bottom: 1px solid #f0f0f0; padding: 14px 20px; }
        .modal-footer { border-top: 1px solid #f0f0f0; padding: 10px 20px; }
        .modal-body   { padding: 16px 20px; }
        .modal-dialog { max-width: 360px; }
        .modal-title  { font-size: 14px !important; font-weight: 700; }
        .form-label   { font-size: 12px; font-weight: 600; color: #555; }
        .form-control { height: 34px; padding: 6px 10px; font-size: 13px; border-color: #e5e7eb; }
        .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 2px rgba(93,28,42,0.1); }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="/admin/dashboard">
            <img src="/img/logo.jpg" alt="Renzian's Handcraft">
        </a>
        <div style="font-size:13px; font-weight:700; color:var(--brand); margin-top:8px;"></div>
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
        <a href="/admin/products" class="menu-item"><i class="fa-solid fa-basket-shopping"></i> Products</a>
        <a href="/admin/inventory" class="menu-item active"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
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
        <div class="d-flex align-items-center">
            <button class="hamburger" onclick="toggleSidebar()" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div>
                <h1>Inventory</h1>
                <p>Manage your materials and stock levels</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <!-- Page Body -->
    <div class="p-3 p-md-4" style="display:flex; flex-direction:column; gap:16px;">

        @if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($low_stock_count > 0)
            <div class="banner banner-warn">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <strong>{{ $low_stock_count }} material(s)</strong> are at or below reorder level. Please restock soon.
            </div>
        @endif

        <!-- Inventory Card -->
        <div class="wo-card">
            <div class="wo-card-header">
                <h3><i class="fa-solid fa-boxes-stacked" style="color:#6b7280;"></i> Inventory Management</h3>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('list', this)">Inventory List</button>
                <button class="tab-btn" onclick="switchTab('stockin', this)">Stock In</button>
                <button class="tab-btn" onclick="switchTab('stockout', this)">Stock Out</button>
            </div>

            <!-- ── Inventory List Tab ── -->
            <div id="tab-list">

                <!-- Filter Bar (matches Production style) -->
                <div style="padding: 14px 16px; border-bottom: 1px solid #f3f4f6;">
                    <div class="filter-bar" style="box-shadow:none; padding:0; border-radius:0; background:transparent;">
                        <div class="search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="searchInput" placeholder="Search material..." oninput="filterTable()">
                        </div>
                        <select class="filter-select" id="filterStatus" onchange="filterTable()">
                            <option value="">All Status</option>
                            <option value="OK">In Stock</option>
                            <option value="Low">Low Stock</option>
                        </select>
                        <button type="button" class="btn-filter" onclick="filterTable()">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                        <button type="button" class="btn-clear" id="clearBtn" style="display:none;" onclick="clearFilters()">✕ Clear</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="invTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Material Name</th>
                                <th>Color</th>
                                <th>Qty</th>
                                <th>Reorder</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($materials as $i => $material)
                            @php $isLow = $material->StockQuantity <= $material->ReorderLevel; @endphp
                            <tr data-name="{{ strtolower($material->MaterialName) }}" data-status="{{ $isLow ? 'Low' : 'OK' }}">
                                <td>{{ $materials->firstItem() + $i }}</td>
                                <td><strong>{{ $material->MaterialName }}</strong></td>
                                <td>{{ $material->Color ?? '—' }}</td>
                                <td>{{ (int) $material->StockQuantity }}</td>
                                <td>{{ $material->ReorderLevel }}</td>
                                <td>
                                    @if($isLow)
<span class="pill pill-low">Low Stock</span>                                 
   @else
                                        <span class="pill pill-ok">In Stock</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="fa-solid fa-inbox" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
                                    No materials found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination-container">
                    {{ $materials->withQueryString()->links() }}
                </div>
            </div>

            <!-- ── Stock In Tab ── -->
            <div id="tab-stockin" style="display:none;">
                <div class="d-flex justify-content-end p-3 pb-0">
                    <button class="btn btn-brand btn-sm" data-bs-toggle="modal" data-bs-target="#stockInModal">
                        <i class="fa-solid fa-plus me-1"></i> Add Stock In
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Material Name</th>
                                <th>Qty</th>
                                <th>Date</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockIns ?? [] as $req)
                            <tr>
                                <td><strong>#{{ $req->id }}</strong></td>
                                <td>{{ $req->material_name }}</td>
                                <td>{{ $req->quantity }}</td>
                                <td>{{ \Carbon\Carbon::parse($req->created_at)->format('M d, Y') }}</td>
                                <td>{{ $req->note ?? '—' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="fa-solid fa-inbox" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
                                    No stock-in records yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ── Stock Out Tab ── -->
            <div id="tab-stockout" style="display:none;">
                <div class="d-flex justify-content-end p-3 pb-0">
                    <button class="btn btn-brand btn-sm" onclick="openStockOutModal()">
                        <i class="fa-solid fa-minus me-1"></i> Stock Out
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Material Name</th>
                                <th>Qty</th>
                                <th>Reason</th>
                                <th>Date</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockOuts ?? [] as $out)
                            <tr>
                                <td><strong>#{{ $out->id }}</strong></td>
                                <td>{{ $out->material_name }}</td>
                                <td>{{ $out->quantity }}</td>
                                <td>{{ $out->reason ?? '—' }}</td>
                                <td>{{ \Carbon\Carbon::parse($out->created_at)->format('M d, Y') }}</td>
                                <td>{{ $out->note ?? '—' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="fa-solid fa-inbox" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
                                    No stock-out records yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- /wo-card -->

    </div><!-- /page body -->
</div><!-- /main -->

<!-- ── Stock In Modal ── -->
<div class="modal fade" id="stockInModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-plus me-1"></i> Add Stock In</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.inventory.stock-in') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Material</label>
                        <select class="form-control" name="material_id" required style="height:auto;">
                            <option value="" disabled selected>Select material…</option>
                            @foreach($materials as $material)
                                <option value="{{ $material->MaterialID }}">{{ $material->MaterialName }}{{ $material->Color ? ' – '.$material->Color : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" min="1" required placeholder="e.g. 50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note <span style="font-weight:400;color:#aaa;">(optional)</span></label>
                        <input type="text" class="form-control" name="note" placeholder="e.g. Regular restock">
                    </div>
                </div>
                <div class="modal-footer d-flex gap-2 justify-content-end">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm px-3">Save Stock In</button>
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

    function switchTab(name, btn) {
        ['list','stockin','stockout'].forEach(t =>
            document.getElementById('tab-' + t).style.display = t === name ? '' : 'none'
        );
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    function filterTable() {
        const q = document.getElementById('searchInput').value.toLowerCase();
        const s = document.getElementById('filterStatus').value;
        let hasFilter = q || s;
        document.getElementById('clearBtn').style.display = hasFilter ? '' : 'none';
        document.querySelectorAll('#invTable tbody tr').forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const matchQ = (row.dataset.name || '').includes(q);
            const matchS = !s || row.dataset.status === s;
            row.style.display = matchQ && matchS ? '' : 'none';
        });
    }

    function clearFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('filterStatus').value = '';
        filterTable();
    }

    function openStockOutModal() { alert('Stock Out modal — wire up as needed.'); }

    const banner = document.getElementById('successBanner');
    if (banner) setTimeout(() => banner.style.display = 'none', 4000);
</script>
</body>
</html>