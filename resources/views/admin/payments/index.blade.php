<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments — Renzian's Handcraft</title>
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
            width: 220px; background: #fff; border-right: 1px solid #e5e7eb;
            position: fixed; top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column;
            overflow-y: auto; z-index: 1040; transition: transform 0.3s ease;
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
            font-weight: 700; font-size: 14px; flex-shrink: 0;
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

        /* ── Notification Bell ── */
        .notif-bell { position: relative; cursor: pointer; }
        .notif-bell i { font-size: 18px; color: var(--brand); }
        .notif-count {
            position: absolute; top: -6px; right: -6px;
            background: #dc2626; color: #fff;
            font-size: 10px; font-weight: 700;
            width: 17px; height: 17px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .notif-dropdown {
            display: none; position: absolute; top: 36px; right: 0;
            width: 300px; background: #fff; border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12); z-index: 1050; overflow: hidden;
        }
        @media (max-width: 400px) { .notif-dropdown { width: 260px; right: -40px; } }
        .notif-dropdown.open { display: block; }
        .notif-header { padding: 12px 16px; font-size: 13px; font-weight: 700; color: #1a1a1a; border-bottom: 1px solid #f0f0f0; }
        .notif-item { padding: 12px 16px; border-bottom: 1px solid #f9f9f9; }
        .notif-item:last-child { border-bottom: none; }
        .notif-item-title { font-size: 13px; font-weight: 600; color: #1a1a1a; }
        .notif-item-sub { font-size: 12px; color: #888; margin-top: 2px; }
        .notif-empty { padding: 16px; text-align: center; font-size: 13px; color: #aaa; }

        /* ── Stat Cards ── */
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 18px 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-left: 4px solid transparent;
        }
        .stat-label { font-size: 11px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.05em; }
        .stat-val   { font-size: 26px; font-weight: 800; line-height: 1.1; }

        .stat-total   { border-left-color: #5d1c2a; }
        .stat-total   .stat-val  { color: #1a1a1a; }

        .stat-paid    { border-left-color: #10b981; }
        .stat-paid    .stat-val  { color: #059669; }

        .stat-partial { border-left-color: #f59e0b; }
        .stat-partial .stat-val  { color: #b45309; }

        .stat-unpaid  { border-left-color: #ef4444; }
        .stat-unpaid  .stat-val  { color: #dc2626; }

        /* ── Pending verification alert ── */
        .pending-verify-alert {
            background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px;
            padding: 12px 16px; font-size: 13px; color: #1e40af; font-weight: 600;
            display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        }
        .pending-verify-alert a { margin-left: auto; color: #1e40af; font-size: 12px; text-decoration: underline; }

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
            padding: 0 32px 0 12px; color: #374151; min-width: 180px;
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

        /* ── Payments Card ── */
        .pay-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: hidden;
        }
        .pay-card-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 14px 18px; border-bottom: 1px solid #f3f4f6;
        }
        .pay-card-header h3 {
            font-size: 14px; font-weight: 700; color: #1a1a1a; margin: 0;
            display: flex; align-items: center; gap: 8px;
        }

        /* ── Buttons ── */
        .btn-brand   { background: var(--brand); color: #fff; border: none; font-size: 13px; font-weight: 600; border-radius: 8px; }
        .btn-brand:hover { background: var(--brand-hover); color: #fff; }
        .btn-archive { background: #f3f4f6; color: #374151; border: none; border-radius: 6px; }
        .btn-archive:hover { background: #e5e7eb; }
        .btn-confirm { background: #d1fae5; color: #065f46; border: none; border-radius: 6px; }
        .btn-confirm:hover { background: #a7f3d0; }
        .btn-receipt { background: #e0f2fe; color: #0369a1; border: none; border-radius: 6px; }
        .btn-receipt:hover { background: #bae6fd; }

        /* ── Table — compact ── */
        table { font-size: 12px; }
        th { font-size: 10px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; white-space: nowrap; }
        td { vertical-align: middle; white-space: nowrap; }
        .table > :not(caption) > * > * { padding: 9px 12px; }
        .table thead > * > * { padding: 8px 12px; background: #f9fafb; }
        tr.pending-verify-row { background: #eff6ff; }
        tr.pending-verify-row:hover { background: #dbeafe !important; }

        /* ── Action buttons inline ── */
        .action-group {
            display: flex;
            gap: 4px;
            flex-wrap: nowrap;
            align-items: center;
        }
        .action-group form { margin: 0; }
        .action-group .btn { padding: 4px 8px; font-size: 12px; line-height: 1.4; }

        /* ── Status Pills ── */
        .pill { font-size: 11px; font-weight: 600; border-radius: 20px; padding: 3px 9px; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap; }
        .pill-paid    { background: none; color: #065f46; }
.pill-partial { background: none; color: #92400e; }
.pill-unpaid  { background: none; color: #991b1b; }
.pill-pending { background: none; color: #1e40af; }

        /* ── Alert ── */
        .alert-success { background: #d1fae5; color: #065f46; border: none; border-radius: 8px; }

        /* ── Pagination ── */
        .pagination-container { padding: 12px 20px; }
        .pagination-container ul.pagination { gap: 4px; }
        .pagination-container .page-link { border-radius: 6px !important; border: 1px solid #e5e7eb; color: var(--brand); }
        .pagination-container .page-link:hover { color: var(--brand-hover); background: var(--brand-light); }
        .pagination-container .page-item.active .page-link { background-color: var(--brand) !important; border-color: var(--brand) !important; color: #fff !important; }
        .pagination-container .page-item.disabled .page-link { color: #aaa; }

        /* ── Form ── */
        .form-label { font-size: 12px; font-weight: 600; color: #555; }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand); box-shadow: 0 0 0 3px rgba(93,28,42,0.1);
        }
        .form-control[readonly] { background: #f9f9f9; color: #555; cursor: not-allowed; font-weight: 600; }

        /* ── Change box ── */
        .change-box {
            background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px;
            padding: 12px 16px; display: flex; justify-content: space-between; align-items: center;
        }
        .change-box.overpaid  { background: #fef9c3; border-color: #fde68a; }
        .change-box.exact     { background: #f0fdf4; border-color: #bbf7d0; }
        .change-box.underpaid { background: #fff1f2; border-color: #fecdd3; }
        .change-label  { font-size: 12px; color: #555; font-weight: 600; }
        .change-amount { font-size: 16px; font-weight: 800; }
        .order-due-hint { font-size: 12px; color: #888; margin-top: 4px; }
        .order-due-hint span { font-weight: 700; color: var(--brand); }

        /* ── Cash badge in modal ── */
        .cash-method-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: #f0fdf4; border: 2px solid #059669; border-radius: 8px;
            padding: 7px 14px; font-size: 12px; font-weight: 700; color: #059669;
        }

        #addModal .modal-dialog { max-width: 400px; }
        #addModal .modal-body { padding: 14px 20px; }
        #addModal .form-control,
        #addModal .form-select { height: 34px; padding: 6px 10px; font-size: 13px; }
        #addModal .mb-2 { margin-bottom: 8px !important; }
        #addModal .form-label { font-size: 11px; font-weight: 600; color: #555; margin-bottom: 3px; }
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
        <a href="/admin/payments" class="menu-item active"><i class="fa-solid fa-credit-card"></i> Payments</a>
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
                <h1>Payments</h1>
                <p>Track and manage customer payments</p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="notif-bell" onclick="toggleNotif()" id="notifBell">
                <i class="fa-solid fa-bell"></i>
                @if($notifications->count() > 0)
                    <span class="notif-count">{{ $notifications->count() }}</span>
                @endif
                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-header">
                        <i class="fa-solid fa-bell me-1"></i> Pending Confirmation ({{ $notifications->count() }})
                    </div>
                    @forelse($notifications as $notif)
                        <div class="notif-item">
                            <div class="notif-item-title">
                                Order #{{ $notif->OrderID }} — {{ $notif->order->customer->Name ?? 'N/A' }}
                            </div>
                            <div class="notif-item-sub">
                                ₱{{ number_format($notif->AmountPaid ?? 0, 2) }} via {{ $notif->PaymentMethod }}
                                · Ref: {{ $notif->ReferenceNumber ?? '—' }}
                            </div>
                        </div>
                    @empty
                        <div class="notif-empty">No pending confirmations 🎉</div>
                    @endforelse
                </div>
            </div>
            <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
        </div>
    </div>

    <!-- Page Body -->
    <div class="p-3 p-md-4" style="display:flex; flex-direction:column; gap:16px;">

        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        <!-- Stats -->
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-card stat-total">
                    <div class="stat-label">Total Payments</div>
                    <div class="stat-val">{{ $status_counts['all'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card stat-paid">
                    <div class="stat-label">Paid</div>
                    <div class="stat-val">{{ $status_counts['Paid'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card stat-partial">
                    <div class="stat-label">Partial</div>
                    <div class="stat-val">{{ $status_counts['Partial'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card stat-unpaid">
                    <div class="stat-label">Unpaid</div>
                    <div class="stat-val">{{ $status_counts['Unpaid'] }}</div>
                </div>
            </div>
        </div>

        <!-- Pending Verification Alert -->
        @if(isset($status_counts['Pending Verification']) && $status_counts['Pending Verification'] > 0)
        <div class="pending-verify-alert">
            <i class="fa-solid fa-clock"></i>
            {{ $status_counts['Pending Verification'] }} payment(s) are waiting for your confirmation.
            <a href="/admin/payments?status=Pending+Verification">View all →</a>
        </div>
        @endif

        <!-- Filter Bar -->
        <form method="GET" action="/admin/payments" id="filterForm">
            <div class="filter-bar">
                <div class="search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search by customer or payment ID...">
                </div>
                <select name="status" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="all"                  {{ $status === 'all'                  ? 'selected' : '' }}>All Statuses</option>
                    <option value="Paid"                 {{ $status === 'Paid'                 ? 'selected' : '' }}>Paid</option>
                    <option value="Partial"              {{ $status === 'Partial'              ? 'selected' : '' }}>Partial</option>
                    <option value="Unpaid"               {{ $status === 'Unpaid'               ? 'selected' : '' }}>Unpaid</option>
                    <option value="Pending Verification" {{ $status === 'Pending Verification' ? 'selected' : '' }}>
                        Pending Verification
                        @if(isset($status_counts['Pending Verification']) && $status_counts['Pending Verification'] > 0)
                            ({{ $status_counts['Pending Verification'] }})
                        @endif
                    </option>
                </select>
                <button type="submit" class="btn-filter">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                @if($search || $status !== 'all')
                    <a href="/admin/payments" class="btn-clear">✕ Clear</a>
                @endif
            </div>
        </form>

        <!-- Payment Records Card -->
        <div class="pay-card">
            <div class="pay-card-header">
                <h3><i class="fa-solid fa-list-ul" style="color:#6b7280;"></i> Payment Records</h3>
                <button class="btn btn-brand btn-sm" onclick="openAddModal()">
                    <i class="fa-solid fa-plus me-1"></i> Record Payment
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order</th>
                            <th class="d-none d-sm-table-cell">Customer</th>
                            <th class="d-none d-lg-table-cell">Date</th>
                            <th class="d-none d-md-table-cell">Method</th>
                            <th class="d-none d-xl-table-cell">Ref #</th>
                            <th class="d-none d-md-table-cell">Due</th>
                            <th>Paid</th>
                            <th class="d-none d-lg-table-cell">Change</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        @php
                            $isPendingVerification = $payment->PaymentStatus === 'Pending Verification';
                            $tendered = (float) ($payment->AmountTendered ?? 0);
                            $paid     = (float) ($payment->AmountPaid ?? 0);
                            $due      = (float) ($payment->AmountDue ?? 0);
                            $change   = $tendered > 0 ? ($tendered - $paid) : null;
                            $pillClass = match($payment->PaymentStatus) {
                                'Paid'                 => 'pill pill-paid',
                                'Partial'              => 'pill pill-partial',
                                'Pending Verification' => 'pill pill-pending',
                                default                => 'pill pill-unpaid',
                            };
                            $pillIcon = match($payment->PaymentStatus) {
                                'Paid'                 => 'fa-circle-check',
                                'Partial'              => 'fa-circle-half-stroke',
                                'Pending Verification' => 'fa-clock',
                                default                => 'fa-circle-xmark',
                            };
                        @endphp
                        <tr class="{{ $isPendingVerification ? 'pending-verify-row' : '' }}">
                            <td><strong>#{{ $payment->PaymentID }}</strong></td>
                            <td>#{{ $payment->OrderID }}</td>
                            <td class="d-none d-sm-table-cell">
                                <div style="font-weight:600;">{{ $payment->order->customer->Name ?? 'N/A' }}</div>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                {{ $payment->PaymentDate ? \Carbon\Carbon::parse($payment->PaymentDate)->format('M d, Y') : '—' }}
                            </td>
                            <td class="d-none d-md-table-cell">{{ $payment->PaymentMethod ?? '—' }}</td>
                            <td class="d-none d-xl-table-cell" style="font-size:11px;color:#555;">
                                {{ $payment->ReferenceNumber ?? '—' }}
                            </td>
                            <td class="d-none d-md-table-cell">₱{{ number_format($due, 2) }}</td>
                            <td>₱{{ number_format($paid, 2) }}</td>
                            <td class="d-none d-lg-table-cell">
                                @if($change !== null && $tendered > 0)
                                    @if($change > 0)
                                        <span style="color:#059669;font-weight:700;">₱{{ number_format($change, 2) }}</span>
                                    @elseif($change == 0)
                                        <span style="color:#059669;font-weight:700;">₱0.00</span>
                                    @else
                                        <span style="color:#dc2626;font-weight:700;">-₱{{ number_format(abs($change), 2) }}</span>
                                    @endif
                                @else
                                    <span style="color:#ccc;">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="{{ $pillClass }}">
    {{ $payment->PaymentStatus }}
</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    @if($isPendingVerification)
                                        <form method="POST" action="/admin/payments/{{ $payment->PaymentID }}/verify"
                                            onsubmit="return confirm('Confirm this payment?')">
                                            @csrf
                                            <button class="btn btn-confirm btn-sm" type="submit" title="Confirm Payment">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if(in_array($payment->PaymentStatus, ['Paid', 'Partial']))
                                        <a href="/admin/payments/{{ $payment->PaymentID }}/receipt"
                                           target="_blank" class="btn btn-receipt btn-sm" title="Print Receipt">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    @endif
                                    <form method="POST" action="/admin/payments/{{ $payment->PaymentID }}/archive"
                                        onsubmit="return confirm('Archive this payment?')">
                                        @csrf
                                        <button class="btn btn-archive btn-sm" type="submit" title="Archive">
                                            <i class="fa-solid fa-box-archive"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-5">
                                <i class="fa-solid fa-inbox" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
                                No payment records found.
                            </td>
                        </tr>
                        @endforelse

                        @if($payments->count() > 0)
                        <tr style="background:#fafafa;">
                            <td colspan="7" class="text-end fw-bold" style="color:#555;font-size:12px;">
                                {{ $status !== 'all' ? ucfirst($status) . ' Total Paid' : 'Filtered Total Paid' }}
                            </td>
                            <td style="font-weight:800;color:var(--brand);font-size:12px;">
                                ₱{{ number_format($filtered_total, 2) }}
                            </td>
                            <td colspan="3"></td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                {{ $payments->withQueryString()->links() }}
            </div>
        </div>

    </div>
</div>

<!-- ── Record Payment Modal ── -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-money-bill-wave me-2"></i>Record Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/admin/payments">
                @csrf
                <input type="hidden" name="payment_method" value="Cash">
                <div class="modal-body">

                    <div class="mb-2">
                        <label class="form-label">Order</label>
                        <select name="order_id" id="addOrderSelect" class="form-select form-select-sm" required onchange="updateAmountDue(this)">
                            <option value="" data-due="0">— Select Order —</option>
                            @foreach($available_orders as $order)
                                @php
                                    $deliveryFee = ($order->delivery && $order->delivery->DeliveryType === 'door-to-door')
                                                    ? (float) $order->delivery->DeliveryFee : 0;
                                    $totalDue = (float) $order->TotalAmount + $deliveryFee;
                                @endphp
                                <option value="{{ $order->OrderID }}" data-due="{{ $totalDue }}">
                                    #{{ $order->OrderID }} — {{ $order->customer->Name ?? 'N/A' }}
                                    (Due: ₱{{ number_format($totalDue, 2) }})
                                </option>
                            @endforeach
                        </select>
                        <div class="order-due-hint" id="duHint" style="display:none;">
                            Amount Due: <span id="dueDisplay">₱0.00</span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control form-control-sm" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Payment Method</label>
                        <div class="cash-method-badge">
                            <i class="fa-solid fa-money-bill-wave"></i> Cash
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Amount Due (₱)</label>
                            <input type="number" id="addAmountDue" class="form-control form-control-sm" readonly step="0.01" placeholder="0.00" tabindex="-1">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Amount Tendered (₱)</label>
                            <input type="number" id="addAmountTendered" name="amount_tendered" class="form-control form-control-sm" min="0" step="0.01" placeholder="0.00" oninput="calcChange()">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Amount Paid (₱)</label>
                        <input type="number" id="addAmountPaid" name="amount_paid" class="form-control form-control-sm" required min="0" step="0.01" placeholder="0.00" oninput="calcChange()">
                    </div>

                    <div class="change-box mb-2" id="changeBox" style="display:none; padding:10px 12px;">
                        <div>
                            <div class="change-label" id="changeLabel">Change</div>
                            <div style="font-size:11px;color:#888;margin-top:2px;" id="changeSubLabel"></div>
                        </div>
                        <div class="change-amount" id="changeAmount" style="font-size:14px;">₱0.00</div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" id="addPaymentStatus" class="form-select form-select-sm" required>
                            <option value="Unpaid">Unpaid</option>
                            <option value="Partial">Partial</option>
                            <option value="Paid">Paid</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm">Save Payment</button>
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
    window.addEventListener('resize', () => { if (window.innerWidth > 767) closeSidebar(); });

    function toggleNotif() {
        document.getElementById('notifDropdown').classList.toggle('open');
    }
    document.addEventListener('click', function(e) {
        const bell = document.getElementById('notifBell');
        if (bell && !bell.contains(e.target)) {
            document.getElementById('notifDropdown').classList.remove('open');
        }
    });

    function openAddModal() {
        document.getElementById('addOrderSelect').value = '';
        document.getElementById('addAmountDue').value = '';
        document.getElementById('addAmountTendered').value = '';
        document.getElementById('addAmountPaid').value = '';
        document.getElementById('addPaymentStatus').value = 'Unpaid';
        document.getElementById('changeBox').style.display = 'none';
        document.getElementById('duHint').style.display = 'none';
        new bootstrap.Modal(document.getElementById('addModal')).show();
    }

    function updateAmountDue(select) {
        const opt = select.options[select.selectedIndex];
        const due = parseFloat(opt.dataset.due) || 0;
        document.getElementById('addAmountDue').value = due.toFixed(2);
        document.getElementById('dueDisplay').textContent = '₱' + due.toFixed(2);
        document.getElementById('duHint').style.display = due > 0 ? 'block' : 'none';
        document.getElementById('addAmountTendered').value = '';
        document.getElementById('addAmountPaid').value = '';
        document.getElementById('changeBox').style.display = 'none';
    }

    function calcChange() {
        const due       = parseFloat(document.getElementById('addAmountDue').value)      || 0;
        const tendered  = parseFloat(document.getElementById('addAmountTendered').value) || 0;
        const paidInput = document.getElementById('addAmountPaid');
        const box       = document.getElementById('changeBox');
        const label     = document.getElementById('changeLabel');
        const sub       = document.getElementById('changeSubLabel');
        const amount    = document.getElementById('changeAmount');
        const status    = document.getElementById('addPaymentStatus');

        if (tendered >= due && due > 0) {
            paidInput.value = due.toFixed(2);
        }

        if (tendered <= 0) { box.style.display = 'none'; return; }

        box.style.display = 'flex';
        box.className = 'change-box mb-2';

        const change = tendered - due;

        if (change > 0) {
            box.classList.add('overpaid');
            label.textContent  = 'Change to give back';
            sub.textContent    = `Customer gave ₱${tendered.toFixed(2)}, due ₱${due.toFixed(2)}`;
            amount.style.color = '#b45309';
            amount.textContent = '₱' + change.toFixed(2);
            status.value = 'Paid';
        } else if (change === 0) {
            box.classList.add('exact');
            label.textContent  = 'Exact — no change';
            sub.textContent    = '';
            amount.style.color = '#059669';
            amount.textContent = '₱0.00';
            status.value = 'Paid';
        } else {
            box.classList.add('underpaid');
            label.textContent  = 'Insufficient — short by';
            sub.textContent    = `Tendered ₱${tendered.toFixed(2)}, need ₱${due.toFixed(2)}`;
            amount.style.color = '#dc2626';
            amount.textContent = '₱' + Math.abs(change).toFixed(2);
            status.value = tendered > 0 ? 'Partial' : 'Unpaid';
        }
    }
</script>
</body>
</html>