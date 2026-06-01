<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deliveries — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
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
        @media (max-width: 991.98px) {
            .hamburger { display: inline-flex; align-items: center; }
            .topbar p { display: none; }
            .topbar h1 { font-size: 15px; }
        }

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

        /* ── Delivery List Card ── */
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
        .pill-pending { background: none; color: #d97706; }
.pill-out     { background: none; color: #1e40af; }
.pill-done    { background: none; color: #065f46; }

        .badge-type {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 12px; font-weight: 500;
        }
        .badge-type-door { color: #333; }

        /* ── Mobile Cards ── */
        .mobile-cards { display: none; }
        @media (max-width: 767.98px) {
            .desktop-table { display: none; }
            .mobile-cards  { display: block; }
        }
        .dc {
            background: #fff; border: 1px solid #f0f0f0;
            border-radius: 10px; padding: 14px; margin-bottom: 10px;
            font-size: 13px; box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        .dc-id    { font-weight: 700; font-size: 14px; color: #1a1a1a; }
        .dc-label { font-size: 11px; color: #888; font-weight: 600; display: block; }
        .dc-value { color: #333; }

        /* ── Modals ── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.45); z-index: 1050;
            align-items: center; justify-content: center; padding: 16px;
        }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: #fff; border-radius: 10px; padding: 22px 24px 18px;
            width: 100%; max-width: 420px; max-height: 88vh;
            overflow-y: auto; box-shadow: 0 8px 30px rgba(0,0,0,.15);
        }
        @media (max-width: 480px) { .modal-box { max-width: 100%; padding: 16px; } }
        .modal-box h3 { font-size: 14px; font-weight: 700; margin-bottom: 14px; color: #1a1a1a; display: flex; align-items: center; gap: 6px; }
        .form-group { margin-bottom: 10px; }
        .form-group label { display: block; font-size: 12px; font-weight: 500; color: #555; margin-bottom: 4px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 7px 10px; border: 1px solid #ddd;
            border-radius: 6px; font-size: 13px; height: 36px;
        }
        .form-group textarea { height: 68px; resize: none; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(93,28,42,0.08);
        }
        .modal-footer-row { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
        .btn-cancel { background: #f1f1f1; color: #444; border: none; border-radius: 6px; padding: 7px 16px; font-size: 13px; cursor: pointer; }

        .order-summary {
            background: #f9f9f9; border: 1px solid #e5e7eb;
            border-radius: 6px; padding: 10px 12px;
            font-size: 12px; color: #555; margin-bottom: 10px;
            display: none;
        }
        .order-summary strong { color: #1a1a1a; }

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
            padding: 6px 12px; border-radius: 6px; font-size: 13px;
            border: 1px solid #e5e7eb; color: var(--brand); text-decoration: none;
        }
        .pagination-container .active span {
            background: var(--brand); color: #fff; border-color: var(--brand);
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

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
        <a href="/admin/orders"      class="menu-item"><i class="fa-solid fa-clipboard-list"></i> Orders</a>
        <a href="/admin/production"  class="menu-item"><i class="fa-solid fa-gears"></i> Production</a>
        <a href="/admin/payments"    class="menu-item"><i class="fa-solid fa-credit-card"></i> Payments</a>
        <a href="/admin/deliveries"  class="menu-item active"><i class="fa-solid fa-truck"></i> Deliveries</a>
        <div class="menu-label">Management</div>
        <a href="/admin/customers"   class="menu-item"><i class="fa-solid fa-users"></i> Customers</a>
        <a href="/admin/products"    class="menu-item"><i class="fa-solid fa-basket-shopping"></i> Products</a>
        <a href="/admin/inventory"   class="menu-item"><i class="fa-solid fa-boxes-stacked"></i> Inventory</a>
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
        <div style="display:flex;align-items:center;">
            <button class="hamburger" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <div>
                <h1>Deliveries</h1>
                <p>Track and manage order deliveries</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <div class="page-body p-3 p-md-4" style="display:flex; flex-direction:column; gap:16px;">

        @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        <!-- Filter Bar -->
        <form method="GET" action="/admin/deliveries">
            <div class="filter-bar">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" placeholder="Search by customer name or delivery ID..." value="{{ $search }}">
                </div>
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    @foreach(['all' => 'All Statuses', 'Pending' => 'Pending', 'Out for Delivery' => 'Out for Delivery', 'Delivered' => 'Delivered'] as $key => $label)
                        <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-filter">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                @if($search || $status !== 'all')
                    <a href="/admin/deliveries" class="btn-clear">✕ Clear</a>
                @endif
            </div>
        </form>

        <!-- Delivery List Card -->
        <div class="wo-card">
            <div class="wo-card-header">
                <h3><i class="fa-solid fa-truck" style="color:#6b7280;"></i> Delivery List</h3>
                <button class="btn btn-brand btn-sm px-3" onclick="openAddModal()">
                    <i class="fa-solid fa-plus"></i> Add Delivery
                </button>
            </div>

            {{-- Desktop / Tablet --}}
            <div class="table-responsive">
                <table class="table table-hover mb-0 desktop-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Address</th>
                            <th>Fee</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deliveries as $delivery)
                        @php
                            $statusLabel = $delivery->DeliveryStatus;
                            [$pillClass, $pillIcon] = match($statusLabel) {
                                'Delivered'        => ['pill-done', 'fa-circle-check'],
                                'Out for Delivery' => ['pill-out', 'fa-truck-fast'],
                                default            => ['pill-pending', 'fa-clock']
                            };
                            $customerName = $delivery->customer->Name
                                ?? $delivery->order->customer->Name
                                ?? 'N/A';
                            $orderLabel = $delivery->OrderID ? '#' . $delivery->OrderID : '—';
                        @endphp
                        <tr>
                            <td><strong>#{{ $delivery->DeliveryID }}</strong></td>
                            <td>{{ $orderLabel }}</td>
                            <td>
                                <div style="font-weight:600; color:#1a1a1a;">{{ $customerName }}</div>
                                <div style="font-size:11px; color:#999;">{{ $delivery->customer->ContactNumber ?? ($delivery->order->customer->ContactNumber ?? '') }}</div>
                            </td>
                            <td>{{ $delivery->DeliveryDate ? \Carbon\Carbon::parse($delivery->DeliveryDate)->format('M d, Y') : '—' }}</td>
                            <td>
                                @if($delivery->DeliveryType === 'door-to-door')
                                    <span class="badge-type badge-type-door">
                                        <i class="fa-solid fa-truck" style="font-size:10px;"></i> Door-to-Door
                                    </span>
                                @else
                                    <span class="badge-type" style="color:#059669;">
                                        <i class="fa-solid fa-store" style="font-size:10px;"></i> Pickup
                                    </span>
                                @endif
                            </td>
                            <td style="max-width:160px; white-space:normal; font-size:11px; color:#555;">{{ $delivery->Address }}</td>
                            <td>
                                @if($delivery->DeliveryType === 'door-to-door')
                                    ₱{{ number_format($delivery->DeliveryFee, 2) }}
                                @else
                                    <span style="color:#aaa;">—</span>
                                @endif
                            </td>
                            <td>
                               <span class="pill {{ $pillClass }}">
    {{ $statusLabel }}
</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <button class="btn btn-sm btn-edit"
                                        onclick="openEditModal(
                                            {{ $delivery->DeliveryID }},
                                            '{{ $delivery->DeliveryStatus }}',
                                            '{{ addslashes($delivery->Address) }}',
                                            '{{ $delivery->DeliveryFee }}',
                                            '{{ $delivery->DeliveryType }}'
                                        )">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form method="POST" action="/admin/deliveries/{{ $delivery->DeliveryID }}"
                                        onsubmit="return confirm('Delete this delivery?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-delete" type="submit">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="fa-solid fa-inbox" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
                                No deliveries found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div class="mobile-cards p-3">
                @forelse($deliveries as $delivery)
                @php
                    $statusLabel = $delivery->DeliveryStatus;
                    [$pillClass, $pillIcon] = match($statusLabel) {
                        'Delivered'        => ['pill-done', 'fa-circle-check'],
                        'Out for Delivery' => ['pill-out', 'fa-truck-fast'],
                        default            => ['pill-pending', 'fa-clock']
                    };
                    $customerName = $delivery->customer->Name
                        ?? $delivery->order->customer->Name
                        ?? 'N/A';
                    $orderLabel = $delivery->OrderID ? '#' . $delivery->OrderID : '—';
                @endphp
                <div class="dc">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                        <span class="dc-id">#{{ $delivery->DeliveryID }}</span>
                       <span class="pill {{ $pillClass }}">
    {{ $statusLabel }}
</span>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;">
                        <div><span class="dc-label">Order #</span><span class="dc-value">{{ $orderLabel }}</span></div>
                        <div>
                            <span class="dc-label">Date</span>
                            <span class="dc-value">{{ $delivery->DeliveryDate ? \Carbon\Carbon::parse($delivery->DeliveryDate)->format('M d, Y') : '—' }}</span>
                        </div>
                        <div><span class="dc-label">Customer</span><span class="dc-value">{{ $customerName }}</span></div>
                        <div>
                            <span class="dc-label">Fee</span>
                            <span class="dc-value">
                                @if($delivery->DeliveryType === 'door-to-door')
                                    ₱{{ number_format($delivery->DeliveryFee, 2) }}
                                @else
                                    <span style="color:#aaa;">—</span>
                                @endif
                            </span>
                        </div>
                        <div>
                            <span class="dc-label">Type</span>
                            @if($delivery->DeliveryType === 'door-to-door')
                                <span class="badge-type badge-type-door"><i class="fa-solid fa-truck" style="font-size:10px;"></i> Door-to-Door</span>
                            @else
                                <span class="badge-type" style="color:#059669;"><i class="fa-solid fa-store" style="font-size:10px;"></i> Pickup</span>
                            @endif
                        </div>
                        <div style="grid-column:1/-1;"><span class="dc-label">Address</span><span class="dc-value">{{ $delivery->Address }}</span></div>
                    </div>
                    <div style="display:flex;gap:8px;justify-content:flex-end;">
                        <button class="btn btn-sm btn-edit"
                            onclick="openEditModal(
                                {{ $delivery->DeliveryID }},
                                '{{ $delivery->DeliveryStatus }}',
                                '{{ addslashes($delivery->Address) }}',
                                '{{ $delivery->DeliveryFee }}',
                                '{{ $delivery->DeliveryType }}'
                            )">
                            <i class="fa-solid fa-pen"></i> Edit
                        </button>
                        <form method="POST" action="/admin/deliveries/{{ $delivery->DeliveryID }}"
                            onsubmit="return confirm('Delete this delivery?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-delete" type="submit">
                                <i class="fa-solid fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-center text-muted py-4">No deliveries found.</p>
                @endforelse
            </div>

            <div class="pagination-container">{{ $deliveries->withQueryString()->links() }}</div>
        </div>
    </div>
</div>

{{-- Add Delivery Modal --}}
<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <h3><i class="fa-solid fa-truck"></i> Add Delivery</h3>
        <form method="POST" action="/admin/deliveries">
            @csrf
            <div class="form-group">
                <label>Order <span style="color:#aaa;font-weight:400;">(Customer)</span></label>
                <select name="order_id" id="addOrderSelect" required onchange="onOrderChange(this)">
                    <option value="">— Select Order —</option>
                    @foreach($available_orders as $order)
                    <option
                        value="{{ $order->OrderID }}"
                        data-address="{{ $order->customer->Address ?? '' }}"
                        data-total="{{ number_format($order->TotalAmount, 2) }}"
                        data-customer="{{ $order->customer->Name ?? 'N/A' }}">
                        #{{ $order->OrderID }} — {{ $order->customer->Name ?? 'N/A' }}
                        (₱{{ number_format($order->TotalAmount, 2) }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="order-summary" id="addOrderSummary">
                <div style="display:flex;justify-content:space-between;">
                    <span>Customer</span>
                    <strong id="summaryCustomer">—</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:4px;">
                    <span>Order Total</span>
                    <strong id="summaryTotal">—</strong>
                </div>
            </div>

            <div class="form-group">
                <label>Delivery Date</label>
                <input type="date" name="delivery_date" required value="{{ date('Y-m-d') }}">
            </div>
            <div class="form-group">
                <label>Delivery Fee (₱)</label>
                <input type="number" name="delivery_fee" id="addDeliveryFee" step="0.01" min="0" placeholder="e.g. 50.00" value="0">
            </div>
            <div class="form-group">
                <label>Delivery Address</label>
                <textarea name="address" id="addAddress" placeholder="e.g. 123 Rizal St, Davao City" required></textarea>
            </div>
            <div class="modal-footer-row">
                <button type="button" class="btn-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn btn-brand btn-sm px-3">Save Delivery</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Delivery Modal --}}
<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <h3><i class="fa-solid fa-pen"></i> Edit Delivery</h3>
        <form method="POST" id="editForm">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="editStatus">
                    <option value="Pending">Pending</option>
                    <option value="Out for Delivery">Out for Delivery</option>
                    <option value="Delivered">Delivered</option>
                </select>
            </div>
            <div class="form-group" id="editFeeGroup">
                <label>Delivery Fee (₱)</label>
                <input type="number" name="delivery_fee" id="editFee" step="0.01" min="0">
            </div>
            <div class="form-group">
                <label>Delivery Address</label>
                <textarea name="address" id="editAddress" required></textarea>
            </div>
            <div class="modal-footer-row">
                <button type="button" class="btn-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn btn-brand btn-sm px-3">Update Delivery</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
    function openAddModal() {
        document.getElementById('addModal').classList.add('active');
    }
    function openEditModal(id, status, address, fee, type) {
        document.getElementById('editForm').action = '/admin/deliveries/' + id;
        document.getElementById('editAddress').value = address;
        document.getElementById('editFee').value     = fee;
        document.getElementById('editStatus').value  = status;
        document.getElementById('editFeeGroup').style.display = type === 'door-to-door' ? 'block' : 'none';
        document.getElementById('editModal').classList.add('active');
    }
    function closeModals() {
        document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active'));
    }
    function onOrderChange(select) {
        const option  = select.options[select.selectedIndex];
        const summary = document.getElementById('addOrderSummary');
        if (!option.value) {
            summary.style.display = 'none';
            document.getElementById('addAddress').value = '';
            return;
        }
        document.getElementById('addAddress').value = option.dataset.address || '';
        document.getElementById('summaryCustomer').textContent = option.dataset.customer;
        document.getElementById('summaryTotal').textContent    = '₱' + option.dataset.total;
        summary.style.display = 'block';
    }
</script>

</body>
</html>