<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand:        #6b2737;
            --brand-hover:  #85303f;
            --brand-light:  #fdf0f2;
            --brand-mid:    #c4566a;
            --accent:       #d4a017;
            --sidebar-w:    220px;
            --radius:       10px;
            --shadow:       0 1px 6px rgba(0,0,0,0.07);
            --shadow-md:    0 4px 16px rgba(0,0,0,0.10);
        }

        *, *::before, *::after { box-sizing: border-box; }
        body { background: #f4f2f0; font-family: 'DM Sans', sans-serif; color: #1e1e1e; margin: 0; }

        /* ── Sidebar (matches Production) ── */
        .sidebar {
            width: var(--sidebar-w);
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

        .main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        @media (max-width: 767.98px) { .main { margin-left: 0; } }

        .topbar { background: #fff; border-bottom: 1px solid #e8e3e0; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
        .topbar-title { font-size: 16px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .topbar-sub { font-size: 12px; color: #999; margin: 0; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--brand); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
        .hamburger { display: none; background: none; border: none; color: var(--brand); font-size: 20px; margin-right: 10px; cursor: pointer; }
        @media (max-width: 767.98px) { .hamburger { display: inline-flex; align-items: center; } }

        .page-body { padding: 24px; flex: 1; }
        @media (max-width: 575.98px) { .page-body { padding: 14px; } }

        .stat-card { background: #fff; border-radius: var(--radius); padding: 16px 20px; box-shadow: var(--shadow); display: flex; align-items: center; justify-content: space-between; gap: 14px; border-left: 4px solid transparent; transition: box-shadow .18s; }
        .stat-card:hover { box-shadow: var(--shadow-md); }
        .stat-card.s-all      { border-left-color: var(--brand); }
        .stat-card.s-pending  { border-left-color: #f59e0b; }
        .stat-card.s-pickup   { border-left-color: #3b82f6; }
        .stat-card.s-delivery { border-left-color: #8b5cf6; }
        .stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .stat-icon.c-brand  { background: #fdf0f2; color: var(--brand); }
        .stat-icon.c-orange { background: #fef3c7; color: #d97706; }
        .stat-icon.c-blue   { background: #eff6ff; color: #2563eb; }
        .stat-icon.c-purple { background: #f5f3ff; color: #7c3aed; }
        .stat-label { font-size: 11px; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; margin: 0; }
        .stat-val {
            font-size: 26px;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.1;
            margin: 0;
        }
        .stat-val.c-orange { color: #d97706; }

        .filter-bar { background: #fff; border-radius: var(--radius); padding: 14px 18px; box-shadow: var(--shadow); margin-bottom: 16px; }
        .filter-bar .form-control, .filter-bar .form-select { font-size: 13px; height: 36px; border-color: #e0dbd8; border-radius: 7px; }
        .filter-bar .form-control:focus, .filter-bar .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(107,39,55,0.1); }

        .table-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
        .table-card-header { padding: 16px 20px 12px; border-bottom: 1px solid #f0ece9; display: flex; justify-content: space-between; align-items: center; }
        .table-card-header h3 { font-size: 14px; font-weight: 700; color: #1a1a1a; margin: 0; }
        table { font-size: 13px; }
        th { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; border-bottom: 2px solid #f0ece9 !important; }
        td { vertical-align: middle; border-color: #f8f5f3; }
        tbody tr { cursor: pointer; transition: background .12s; }
        tbody tr:hover { background: #fdf7f8 !important; }

        .badge-status { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 20px; white-space: nowrap; }
        .bs-pending     { background: none; color: #92400e; }
        .bs-inprogress  { background: none; color: #1e40af; }
        .bs-completed   { background: none; color: #065f46; }
        .bs-cancelled   { background: none; color: #991b1b; }
        .bs-pickup      { background: none; color: #1d4ed8; }
        .bs-delivery    { background: none; color: #6d28d9; }

        .badge-method { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 20px; white-space: nowrap; }
        .bm-delivery { background: none; color: #6d28d9; }
        .bm-pickup   { background: none; color: #166534; }
        .bm-none     { background: none; color: #888; }

        .badge-payment { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 20px; }
        .bp-paid    { background: none; color: #065f46; }
        .bp-unpaid  { background: none; color: #991b1b; }
        .bp-partial { background: none; color: #92400e; }

        .btn-brand { background: var(--brand); color: #fff; border: none; font-size: 12px; font-weight: 600; border-radius: 7px; padding: 6px 14px; transition: background .15s; }
        .btn-brand:hover { background: var(--brand-hover); color: #fff; }
        .btn-icon { border: none; border-radius: 6px; width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; cursor: pointer; transition: opacity .15s; text-decoration: none; }
        .btn-icon:hover { opacity: .8; }
        .bi-edit   { background: #fef3c7; color: #92400e; }
        .bi-delete { background: #fee2e2; color: #991b1b; }

        .modal-header { border-bottom: 1px solid #f0ece9; padding: 14px 20px; }
        .modal-footer { border-top: 1px solid #f0ece9; padding: 10px 20px; }
        .modal-body   { padding: 16px 20px; }
        .modal-title  { font-size: 14px; font-weight: 700; }
        .form-label   { font-size: 12px; font-weight: 600; color: #555; margin-bottom: 4px; }
        .form-control, .form-select { font-size: 13px; height: 36px; padding: 6px 10px; border-radius: 7px; border-color: #e0dbd8; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(107,39,55,0.1); }
        .form-control.textarea { height: auto; }

        .col-headers { display: grid; grid-template-columns: 1fr 70px 70px 30px; gap: 6px; font-size: 11px; color: #888; font-weight: 700; margin-bottom: 6px; }
        .product-row { display: grid; grid-template-columns: 1fr 70px 70px 30px; gap: 6px; align-items: center; margin-bottom: 6px; }
        .unit-price { font-size: 12px; color: #888; text-align: center; font-weight: 600; }
        .btn-remove-row { background: #fee2e2; color: #991b1b; border: none; border-radius: 6px; cursor: pointer; width: 28px; height: 28px; font-size: 14px; display: flex; align-items: center; justify-content: center; }
        .add-row-btn { background: none; border: 1px dashed var(--brand); color: var(--brand); border-radius: 7px; padding: 5px 12px; cursor: pointer; font-size: 12px; font-weight: 600; transition: background .15s; }
        .add-row-btn:hover { background: var(--brand-light); }
        .order-total { text-align: right; font-size: 14px; font-weight: 700; color: var(--brand); margin-top: 10px; padding-top: 10px; border-top: 1px solid #f0ece9; }

        .alert-success { background: #d1fae5; color: #065f46; border: none; border-radius: 8px; font-size: 13px; }
        .alert-danger  { background: #fee2e2; color: #991b1b; border: none; border-radius: 8px; font-size: 13px; }

        .page-link { color: var(--brand); font-size: 14px; border-radius: 6px !important; margin: 0 3px; padding: 6px 14px; }
        .page-item.active .page-link { background: var(--brand); border-color: var(--brand); }

        .empty-state { text-align: center; padding: 48px 20px; color: #aaa; }
        .empty-state i { font-size: 40px; margin-bottom: 12px; opacity: .4; }
        .empty-state p { font-size: 14px; margin: 0; }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar (matches Production sidebar) -->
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
        <a href="/admin/orders" class="menu-item active"><i class="fa-solid fa-clipboard-list"></i> Orders</a>
        <a href="/admin/production" class="menu-item"><i class="fa-solid fa-gears"></i> Production</a>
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

<div class="main">
    <div class="topbar">
        <div class="d-flex align-items-center">
            <button class="hamburger" onclick="toggleSidebar()" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div>
                <p class="topbar-title">Orders</p>
                <p class="topbar-sub">Manage and track all customer orders</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <div class="page-body">

        @if(session('success'))
            <div class="alert alert-success mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            </div>
        @endif

        <!-- ── Stat Cards (icon + label on left, number on right) ── -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card s-all">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon c-brand"><i class="fa-solid fa-clipboard-list"></i></div>
                        <p class="stat-label mb-0">Total Orders</p>
                    </div>
                    <p class="stat-val mb-0">{{ $status_counts['all'] }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card s-pending">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon c-orange"><i class="fa-solid fa-clock"></i></div>
                        <p class="stat-label mb-0">Pending</p>
                    </div>
                    <p class="stat-val c-orange mb-0">{{ $status_counts['Pending'] ?? 0 }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card s-pickup">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon c-blue"><i class="fa-solid fa-store"></i></div>
                        <p class="stat-label mb-0">Store Pickup</p>
                    </div>
                    <p class="stat-val mb-0">{{ $status_counts['pickup'] ?? 0 }}</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card s-delivery">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon c-purple"><i class="fa-solid fa-truck"></i></div>
                        <p class="stat-label mb-0">Deliveries</p>
                    </div>
                    <p class="stat-val mb-0">{{ $status_counts['delivery'] ?? 0 }}</p>
                </div>
            </div>
        </div>

        <div class="filter-bar mb-3">
            <form method="GET" action="/admin/orders">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0" style="border-color:#e0dbd8;">
                                <i class="fa-solid fa-search text-muted" style="font-size:12px;"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0"
                                placeholder="Search order ID or customer..." value="{{ $search }}" style="height:36px;">
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="Pending"          {{ request('status') == 'Pending'          ? 'selected' : '' }}>Pending</option>
                            <option value="In Progress"      {{ request('status') == 'In Progress'      ? 'selected' : '' }}>In Progress</option>
                            <option value="Ready for Pickup" {{ request('status') == 'Ready for Pickup' ? 'selected' : '' }}>Ready for Pickup</option>
                            <option value="Claimed"          {{ request('status') == 'Claimed'          ? 'selected' : '' }}>Claimed</option>
                            <option value="Out for Delivery" {{ request('status') == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                            <option value="Delivered"        {{ request('status') == 'Delivered'        ? 'selected' : '' }}>Delivered</option>
                            <option value="Completed"        {{ request('status') == 'Completed'        ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled"        {{ request('status') == 'Cancelled'        ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <select name="fulfillment" class="form-select form-select-sm">
                            <option value="">All Methods</option>
                            <option value="door-to-door" {{ request('fulfillment') == 'door-to-door' ? 'selected' : '' }}>Door-to-Door</option>
                            <option value="store-pickup" {{ request('fulfillment') == 'store-pickup' ? 'selected' : '' }}>Store Pickup</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-brand btn-sm flex-fill">
                            <i class="fa-solid fa-filter me-1"></i> Filter
                        </button>
                        @if($search || request('fulfillment') || request('status'))
                            <a href="/admin/orders" class="btn btn-sm btn-outline-secondary flex-fill">Clear</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-card-header">
                <h3><i class="fa-solid fa-list me-2" style="color:var(--brand);"></i>Order List</h3>
                <button class="btn btn-brand btn-sm" onclick="openAddModal()">
                    <i class="fa-solid fa-plus me-1"></i> New Order
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="padding-left:20px;">Order ID</th>
                            <th>Customer</th>
                            <th class="d-none d-md-table-cell">Fulfillment</th>
                            <th>Status</th>
                            <th class="d-none d-sm-table-cell">Payment</th>
                            <th class="d-none d-lg-table-cell">Date</th>
                            <th>Total</th>
                            <th style="min-width:80px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        @php
                            $statusClass = match($order->Status) {
                                'In Progress'      => 'bs-inprogress',
                                'Ready for Pickup' => 'bs-pickup',
                                'Claimed'          => 'bs-pickup',
                                'Out for Delivery' => 'bs-delivery',
                                'Delivered'        => 'bs-delivery',
                                'Completed'        => 'bs-completed',
                                'Cancelled'        => 'bs-cancelled',
                                default            => 'bs-pending',
                            };
                            $statusIcon = match($order->Status) {
                                'In Progress'      => 'fa-spinner',
                                'Ready for Pickup' => 'fa-store',
                                'Claimed'          => 'fa-hand-holding',
                                'Out for Delivery' => 'fa-truck',
                                'Delivered'        => 'fa-box-open',
                                'Completed'        => 'fa-circle-check',
                                'Cancelled'        => 'fa-circle-xmark',
                                default            => 'fa-clock',
                            };
                            $paymentStatus = $order->payment->PaymentStatus ?? 'Unpaid';
                            $payClass = match($paymentStatus) {
                                'Paid'    => 'bp-paid',
                                'Partial' => 'bp-partial',
                                default   => 'bp-unpaid',
                            };
                        @endphp

                        <tr onclick="window.location='/admin/orders/{{ $order->OrderID }}'">
                            <td style="padding-left:20px;">
                                <strong style="color:var(--brand);">#{{ $order->OrderID }}</strong>
                            </td>
                            <td>
                                <div style="font-weight:600;font-size:13px;">{{ $order->customer->Name ?? 'N/A' }}</div>
                                <div style="font-size:11px;color:#999;">{{ $order->customer->ContactNumber ?? '' }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                @if($order->FulfillmentMethod === 'door-to-door')
                                    <span class="badge-method bm-delivery"><i class="fa-solid fa-truck"></i> Delivery</span>
                                @elseif($order->FulfillmentMethod === 'store-pickup')
                                    <span class="badge-method bm-pickup"><i class="fa-solid fa-store"></i> Pickup</span>
                                @else
                                    <span class="badge-method bm-none"><i class="fa-solid fa-circle-question"></i> Not set</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-status {{ $statusClass }}">{{ $order->Status }}</span>
                            </td>
                            <td class="d-none d-sm-table-cell">
                                <span class="badge-payment {{ $payClass }}">{{ $paymentStatus }}</span>
                            </td>
                            <td class="d-none d-lg-table-cell" style="color:#777;font-size:12px;">
                                {{ \Carbon\Carbon::parse($order->OrderDate)->format('M d, Y') }}
                            </td>
                            <td style="font-weight:700;color:#1a1a1a;">
                                ₱{{ number_format($order->TotalAmount, 2) }}
                            </td>
                            <td onclick="event.stopPropagation();">
                                <div class="d-flex gap-1">
                                    @if($order->Status === 'Pending')
                                        <button class="btn-icon bi-edit" title="Update Status"
                                            onclick="event.stopPropagation(); openStatusModal({{ $order->OrderID }}, '{{ $order->Status }}', '{{ $order->FulfillmentMethod }}'); return false;">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                    @endif
                                    <form method="POST" action="/admin/orders/{{ $order->OrderID }}"
                                        onsubmit="return confirm('Delete order #{{ $order->OrderID }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-icon bi-delete" type="submit" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fa-solid fa-clipboard-list d-block"></i>
                                    <p>No orders found matching your criteria.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
            <div class="d-flex justify-content-end py-3 px-4" style="border-top:1px solid #f0ece9;">
                {{ $orders->appends(['search' => $search, 'status' => request('status'), 'fulfillment' => request('fulfillment')])->links() }}
            </div>
            @endif
        </div>

    </div>
</div>

<!-- ── Add Order Modal ── -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
        <div class="modal-content" style="border:none;border-radius:12px;box-shadow:0 8px 40px rgba(0,0,0,0.15);">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-plus me-2" style="color:var(--brand);"></i>Create New Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/admin/orders" id="orderForm">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Customer</label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">— Select Customer —</option>
                                @foreach($customers as $c)
                                <option value="{{ $c->UserID }}">{{ $c->Name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Order Date</label>
                            <input type="date" name="order_date" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Fulfillment Method</label>
                            <select name="fulfillment_method" class="form-select" required>
                                <option value="">— Select —</option>
                                <option value="store-pickup">🛍️ Store Pickup</option>
                                <option value="door-to-door">🚚 Door-to-Door</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Products</label>
                            <div class="col-headers px-1">
                                <span>Product</span><span>Qty</span><span>Price</span><span></span>
                            </div>
                            <div id="productRows"></div>
                            <button type="button" class="add-row-btn mt-2" onclick="addProductRow()">
                                <i class="fa-solid fa-plus"></i> Add product
                            </button>
                            <div class="order-total" id="orderTotal">Total: ₱0.00</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes <span style="color:#bbb;font-weight:400;">(optional)</span></label>
                            <textarea name="notes" class="form-control textarea" rows="2" placeholder="Special instructions..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i> Create Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── Status Update Modal ── -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:360px;">
        <div class="modal-content" style="border:none;border-radius:12px;box-shadow:0 8px 40px rgba(0,0,0,0.15);">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-pen me-2" style="color:var(--brand);"></i>Update Order #<span id="modalOrderId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="statusForm">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Order Status</label>
                        <select name="status" id="statusSelect" class="form-select" required>
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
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
const products = @json($products);
let rowIndex = 1;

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
function openAddModal() {
    document.getElementById('orderForm').reset();
    document.getElementById('productRows').innerHTML = `
        <div class="product-row">
            <select name="products[0][product_id]" class="form-select form-select-sm product-select" required onchange="updatePrice(this)">
                <option value="">— Select —</option>
                ${products.map(p => `<option value="${p.ProductID}" data-price="${p.Price}">${p.ProductName}</option>`).join('')}
            </select>
            <input type="number" name="products[0][quantity]" min="1" value="1"
                class="form-control form-control-sm qty-input" required onchange="recalcTotal()">
            <div class="unit-price">₱0.00</div>
            <button type="button" class="btn-remove-row" onclick="removeRow(this)">✕</button>
        </div>
    `;
    rowIndex = 1;
    recalcTotal();
    new bootstrap.Modal(document.getElementById('addModal')).show();
}
function updatePrice(select) {
    const row = select.closest('.product-row');
    const priceDiv = row.querySelector('.unit-price');
    const opt = select.options[select.selectedIndex];
    const price = opt ? parseFloat(opt.dataset.price) || 0 : 0;
    priceDiv.textContent = '₱' + price.toFixed(2);
    recalcTotal();
}
function recalcTotal() {
    let total = 0;
    document.querySelectorAll('.product-row').forEach(row => {
        const select = row.querySelector('.product-select');
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const opt = select ? select.options[select.selectedIndex] : null;
        const price = opt ? parseFloat(opt.dataset.price) || 0 : 0;
        total += price * qty;
    });
    document.getElementById('orderTotal').textContent = 'Total: ₱' + total.toFixed(2);
}
function addProductRow() {
    const container = document.getElementById('productRows');
    const div = document.createElement('div');
    div.className = 'product-row';
    div.innerHTML = `
        <select name="products[${rowIndex}][product_id]" class="form-select form-select-sm product-select" required onchange="updatePrice(this)">
            <option value="">— Select —</option>
            ${products.map(p => `<option value="${p.ProductID}" data-price="${p.Price}">${p.ProductName}</option>`).join('')}
        </select>
        <input type="number" name="products[${rowIndex}][quantity]" min="1" value="1"
            class="form-control form-control-sm qty-input" required onchange="recalcTotal()">
        <div class="unit-price">₱0.00</div>
        <button type="button" class="btn-remove-row" onclick="removeRow(this)">✕</button>
    `;
    container.appendChild(div);
    rowIndex++;
}
function removeRow(btn) {
    const rows = document.querySelectorAll('.product-row');
    if (rows.length > 1) { btn.closest('.product-row').remove(); recalcTotal(); }
}
function openStatusModal(orderId, status, fulfillment) {
    document.getElementById('statusForm').action = '/admin/orders/' + orderId;
    document.getElementById('statusSelect').value = status;
    document.getElementById('modalOrderId').textContent = orderId;
    new bootstrap.Modal(document.getElementById('statusModal')).show();
}
</script>
</body>
</html>