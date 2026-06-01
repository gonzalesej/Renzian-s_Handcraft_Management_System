<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders — Renzian's Handcraft</title>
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
            padding: 14px 24px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100; gap: 12px;
        }
        .topbar h1 { font-size: 18px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .topbar p  { font-size: 13px; color: #888; margin: 0; }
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

        /* ── Card ── */
        .card { border: none; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }

        /* ── Table ── */
        .table { font-size: 13px; min-width: 480px; }
        .table th { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; border-bottom: 1px solid #e5e7eb; background: #f9f9f9; }
        .table td { vertical-align: middle; color: #1a1a1a; border-bottom: 1px solid #f0f0f0; }
        .table tbody tr:hover { background: #fafafa; }

        /* ── Status badges ── */
        .badge-pending    { color: #854d0e; font-weight: 700; font-size: 12px; }
        .badge-completed  { color: #065f46; font-weight: 700; font-size: 12px; }
        .badge-cancelled  { color: #991b1b; font-weight: 700; font-size: 12px; }
        .badge-processing { color: #1e40af; font-weight: 700; font-size: 12px; }

        /* ── View button ── */
        .btn-view {
            background: var(--brand); color: #fff;
            padding: 5px 12px; border-radius: 6px;
            font-size: 12px; text-decoration: none; font-weight: 600;
            display: inline-flex; align-items: center; gap: 4px;
        }
        .btn-view:hover { background: var(--brand-hover); color: #fff; }

        /* ── Mobile order cards (xs only) ── */
        .order-cards { display: none; }
        @media (max-width: 575.98px) {
            .order-table-wrap { display: none; }
            .order-cards { display: block; }
        }
        .order-card {
            background: #fff; border-radius: 10px;
            padding: 14px 16px; margin-bottom: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .order-card-head { display: flex; justify-content: space-between; align-items: flex-start; }
        .order-id   { font-size: 14px; font-weight: 700; color: #1a1a1a; }
        .order-date { font-size: 12px; color: #888; margin-top: 2px; }
        .order-amount { font-size: 15px; font-weight: 800; color: var(--brand); margin-top: 8px; }
        .order-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }

        /* ── Empty state ── */
        .empty-state { text-align: center; padding: 48px 24px; color: #888; }
        .empty-state i { font-size: 40px; color: #ddd; margin-bottom: 12px; display: block; }
        .empty-state p { font-size: 13px; margin: 0; }

        /* ── Pagination ── */
        .pagination .page-link { color: var(--brand); font-size: 13px; }
        .pagination .page-item.active .page-link { background: var(--brand); border-color: var(--brand); }
    </style>
</head>
<body>

<!-- Sidebar overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="/customer/dashboard">
            <img src="/img/logo.jpg" alt="Renzian's Handcraft">
        </a>
    </div>
    <nav class="sidebar-menu">
        <div class="menu-label">Menu</div>
        <a href="/customer/dashboard" class="menu-item"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="/customer/orders" class="menu-item active"><i class="fa-solid fa-clipboard-list"></i> My Orders</a>
        <a href="/customer/payments" class="menu-item"><i class="fa-solid fa-credit-card"></i> My Payments</a>
        <a href="/customer/deliveries" class="menu-item"><i class="fa-solid fa-truck"></i> Track My Delivery</a>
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
                <h1>My Orders</h1>
                <p>Track the status of your orders</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <!-- Page Body -->
    <div class="p-3 p-md-4">
        <div class="card p-3">

            @if($orders->count())

                {{-- ── Desktop / Tablet Table (hidden on xs) ── --}}
                <div class="order-table-wrap table-responsive">
                    <table class="table table-hover mb-2">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th class="d-none d-sm-table-cell">Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td><strong>#{{ $order->OrderID }}</strong></td>
                                <td class="d-none d-sm-table-cell">
                                    {{ \Carbon\Carbon::parse($order->OrderDate)->format('M d, Y') }}
                                </td>
                                <td>₱{{ number_format($order->TotalAmount, 2) }}</td>
                                <td>
                                    <span class="badge-{{ strtolower($order->Status) }}">
                                        {{ $order->Status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="/customer/orders/{{ $order->OrderID }}" class="btn-view">
    View
</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- ── Mobile Cards (xs only) ── --}}
                <div class="order-cards">
                    @foreach($orders as $order)
                    <div class="order-card">
                        <div class="order-card-head">
                            <div>
                                <div class="order-id">#{{ $order->OrderID }}</div>
                                <div class="order-date">
                                    {{ \Carbon\Carbon::parse($order->OrderDate)->format('M d, Y') }}
                                </div>
                            </div>
                            <span class="badge-{{ strtolower($order->Status) }}">{{ $order->Status }}</span>
                        </div>
                        <div class="order-amount">₱{{ number_format($order->TotalAmount, 2) }}</div>
                        <div class="order-footer">
                            <a href="/customer/orders/{{ $order->OrderID }}" class="btn-view">
    View Details
</a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $orders->links() }}
                </div>

            @else
                <div class="empty-state">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <p>You have no orders yet.</p>
                </div>
            @endif

        </div>
    </div>

</div><!-- /main -->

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
</script>

</body>
</html>