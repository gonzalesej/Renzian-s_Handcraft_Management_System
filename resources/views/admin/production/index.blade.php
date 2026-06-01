<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Production — Renzian's Handcraft</title>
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
            transition: transform 0.3s ease;
        }
        .sidebar-brand { padding: 16px; border-bottom: 1px solid #e5e7eb; text-align: center; }
        .sidebar-brand img { width: 100%; height: 120px; object-fit: contain; display: block; }
        .sidebar-brand-name { font-size: 13px; font-weight: 700; color: var(--brand); margin-top: 8px; }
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
        @media (max-width: 767.98px) {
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
        @media (max-width: 767.98px) { .main { margin-left: 0; } }

        /* ── Topbar ── */
        .topbar {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: 14px 20px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar h1 { font-size: 17px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .topbar p { font-size: 12px; color: #888; margin: 0; }
        .avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--brand); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }
        .hamburger {
            display: none; background: none; border: none;
            color: var(--brand); font-size: 20px;
            cursor: pointer; margin-right: 10px;
        }
        @media (max-width: 767.98px) {
            .hamburger { display: inline-flex; align-items: center; }
            .topbar p { display: none; }
            .topbar h1 { font-size: 15px; }
        }

        /* ── Stat Cards ── */
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 18px 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-left: 4px solid transparent;
        }
        .stat-icon {
            width: 46px; height: 46px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .stat-label { font-size: 11px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.05em; }
        .stat-val   { font-size: 26px; font-weight: 800; line-height: 1.1; }

        .stat-total  { border-left-color: #5d1c2a; }
        .stat-total  .stat-icon { background: #f5e6ea; color: #5d1c2a; }
        .stat-total  .stat-val  { color: #1a1a1a; }

        .stat-inprod { border-left-color: #f59e0b; }
        .stat-inprod .stat-icon { background: #fef3c7; color: #d97706; }
        .stat-inprod .stat-val  { color: #1e40af; }

        .stat-done   { border-left-color: #10b981; }
        .stat-done   .stat-icon { background: #d1fae5; color: #059669; }
        .stat-done   .stat-val  { color: #065f46; }

        /* ── Info Banner ── */
        .info-banner {
            background: #eff6ff;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 13px;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-banner i { color: #3b82f6; flex-shrink: 0; }

        /* ── Filter Bar ── */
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
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23999' d='M6 8L1 3h10z'/%3E%3C/svg%3E") no-repeat right 12px center;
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

        /* ── Work Orders Card ── */
        .wo-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        .wo-card-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 14px 18px; border-bottom: 1px solid #f3f4f6;
        }
        .wo-card-header h3 {
            font-size: 14px; font-weight: 700; color: #1a1a1a; margin: 0;
            display: flex; align-items: center; gap: 8px;
        }

        /* ── Buttons ── */
        .btn-brand  { background: var(--brand); color: #fff; border: none; font-size: 13px; font-weight: 600; border-radius: 8px; }
        .btn-brand:hover { background: var(--brand-hover); color: #fff; }
        .btn-edit   { background: #fff3cd; color: #856404; border: none; border-radius: 6px; }
        .btn-edit:hover { background: #fde68a; }
        .btn-delete { background: #fee2e2; color: #991b1b; border: none; border-radius: 6px; }
        .btn-delete:hover { background: #fecaca; }

        /* ── Table — compact ── */
        table { font-size: 12px; }
        th { font-size: 10px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; white-space: nowrap; }
        td { vertical-align: middle; white-space: nowrap; }
        .table > :not(caption) > * > * { padding: 9px 12px; }
        .table thead > * > * { padding: 8px 12px; background: #f9fafb; }

        /* ── Action buttons inline ── */
        .action-group {
            display: flex;
            gap: 4px;
            flex-wrap: nowrap;
            align-items: center;
        }
        .action-group form { margin: 0; }
        .action-group .btn { padding: 4px 8px; font-size: 12px; line-height: 1.4; }

        /* Status pill badges */
        .pill {
            font-size: 11px; font-weight: 600; border-radius: 20px;
            padding: 3px 9px; display: inline-flex; align-items: center; gap: 4px;
            white-space: nowrap;
        }
        .pill-inprod { background: none; color: #1e40af; }
        .pill-done   { background: none; color: #065f46; }
        /* ── Alert ── */
        .alert-success { background: #d1fae5; color: #065f46; border: none; border-radius: 8px; }

        /* ── Form ── */
        .form-label { font-size: 12px; font-weight: 600; color: #555; }
        .form-select:focus, .form-control:focus {
            border-color: var(--brand); box-shadow: 0 0 0 3px rgba(93,28,42,0.1);
        }

        /* Pagination */
        .pagination-container { padding: 12px 20px; }
        .pagination-container nav > div:first-child { display: none !important; }
        .pagination-container nav p { display: none !important; }
        .pagination-container p { display: none !important; }
       .pagination-container nav div:last-child {
    justify-content: flex-end !important;
    display: flex; gap: 6px;
}
.pagination-container a, .pagination-container span {
    padding: 6px 14px; border-radius: 6px; font-size: 14px;
    border: 1px solid #e5e7eb; color: var(--brand); text-decoration: none;
}
.pagination-container .active span {
    background: var(--brand); color: #fff; border-color: var(--brand);
}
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
        <div class="sidebar-brand-name"></div>
    </div>
    <nav class="sidebar-menu">
        <div class="menu-label">Main</div>
        <a href="/admin/dashboard" class="menu-item"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <div class="menu-label">Transactions</div>
        <a href="/admin/orders" class="menu-item"><i class="fa-solid fa-clipboard-list"></i> Orders</a>
        <a href="/admin/production" class="menu-item active"><i class="fa-solid fa-gears"></i> Production</a>
        <a href="/admin/payments" class="menu-item"><i class="fa-solid fa-credit-card"></i> Payments</a>
        <a href="/admin/deliveries" class="menu-item"><i class="fa-solid fa-truck"></i> Deliveries</a>
        <div class="menu-label">Management</div>
        <a href="/admin/customers" class="menu-item"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="/admin/products" class="menu-item"><i class="fa-solid fa-basket-shopping"></i> Products</a>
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
        <div class="d-flex align-items-center">
            <button class="hamburger" onclick="toggleSidebar()" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div>
                <h1>Production</h1>
                <p>Manage work orders and production status</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <!-- Page Body -->
    <div class="p-3 p-md-4" style="display:flex; flex-direction:column; gap:16px;">

        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        <!-- Stats -->
        <div class="row g-3">
            <div class="col-12 col-sm-4">
                <div class="stat-card stat-total">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div class="stat-icon"><i class="fa-solid fa-gears"></i></div>
                        <div class="stat-label">Total Work Orders</div>
                    </div>
                    <div class="stat-val">{{ $status_counts['all'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="stat-card stat-inprod">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                        <div class="stat-label">In Production</div>
                    </div>
                    <div class="stat-val">{{ $status_counts['In Production'] }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="stat-card stat-done">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                        <div class="stat-label">Completed</div>
                    </div>
                    <div class="stat-val">{{ $status_counts['Completed'] }}</div>
                </div>
            </div>
        </div>

        <!-- Info Banner -->
        <div class="info-banner">
            <i class="fa-solid fa-circle-info"></i>
            <span>
                This page shows <strong>In Progress</strong> work orders. Once marked <strong>Completed</strong>, the order moves automatically to the <strong>Payments</strong> module.
            </span>
        </div>

        <!-- Filter Bar -->
        <form method="GET" action="/admin/production">
            <div class="filter-bar">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search work order ID or customer...">
                </div>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="all"           {{ ($status ?? 'all') === 'all'        ? 'selected' : '' }}>All Statuses</option>
                    <option value="In Production" {{ ($status ?? '') === 'In Production' ? 'selected' : '' }}>In Production</option>
                    <option value="Completed"     {{ ($status ?? '') === 'Completed'     ? 'selected' : '' }}>Completed</option>
                </select>
                <button type="submit" class="btn-filter">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                @if(($status ?? 'all') !== 'all' || request('search'))
                    <a href="/admin/production" class="btn-clear">✕ Clear</a>
                @endif
            </div>
        </form>

        <!-- Work Orders Card -->
        <div class="wo-card">
            <div class="wo-card-header">
                <h3><i class="fa-solid fa-list-ul" style="color:#6b7280;"></i> Work Order List</h3>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>WO #</th>
                            <th>Product</th>
                            <th>Customer</th>
                            <th>Start Date</th>
                            <th>Completion Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($workorders as $wo)
                        <tr>
                            <td><strong>#{{ $wo->WorkOrderID }}</strong></td>

                            <td style="max-width:200px; white-space:normal;">
                                {{ $wo->order ? ($wo->order->orderDetails->pluck('product.ProductName')->filter()->join(', ') ?: 'N/A') : 'N/A' }}
                            </td>

                            <td>
                                <div style="font-weight:600; color:#1a1a1a;">{{ $wo->order->customer->Name ?? 'N/A' }}</div>
                                <div style="font-size:11px; color:#999;">{{ $wo->order->customer->ContactNumber ?? '' }}</div>
                            </td>

                            <td>{{ \Carbon\Carbon::parse($wo->StartDate)->format('M d, Y') }}</td>

                            <td>
                                {{ $wo->CompletionDate
                                    ? \Carbon\Carbon::parse($wo->CompletionDate)->format('M d, Y')
                                    : '—' }}
                            </td>

                            <td>
                                @if($wo->ProductionStatus === 'Completed')
                                    <span class="pill pill-done">Completed</span>
                                @else
                                    <span class="pill pill-inprod">In Production</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">
                                    @if($wo->ProductionStatus === 'In Production')
                                        <button class="btn btn-edit btn-sm"
                                            onclick="openStatusModal({{ $wo->WorkOrderID }}, '{{ $wo->ProductionStatus }}')">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    @endif
                                    <form method="POST" action="/admin/production/{{ $wo->WorkOrderID }}"
                                        onsubmit="return confirm('Delete this work order?')">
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
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fa-solid fa-inbox" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
                                No work orders found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                {{ $workorders->appends(['status' => $status, 'search' => request('search')])->links() }}
            </div>
        </div>

    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Work Order #<span id="modalWoId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="statusForm">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Production Status</label>
                        <select name="production_status" id="statusSelect" class="form-select">
                            <option value="In Production">In Production</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm">Update</button>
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
    window.addEventListener('resize', () => {
        if (window.innerWidth > 767) closeSidebar();
    });

    function openStatusModal(id, currentStatus) {
        document.getElementById('statusForm').action = '/admin/production/' + id;
        document.getElementById('statusSelect').value = currentStatus;
        document.getElementById('modalWoId').textContent = id;
        new bootstrap.Modal(document.getElementById('statusModal')).show();
    }
</script>

</body>
</html>