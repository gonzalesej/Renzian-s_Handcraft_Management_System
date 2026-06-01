<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --brand: #5d1c2a;
            --brand-hover: #7a2438;
            --brand-light: #f5e6ea;
        }

        body { background: #f5f5f5; font-family: Arial, sans-serif; }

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
        .card-title-bar {
            font-size: 15px; font-weight: 700; color: #1a1a1a;
            padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; margin-bottom: 14px;
        }

        /* ── Detail rows ── */
        .detail-row {
            display: flex; justify-content: space-between; align-items: flex-start;
            padding: 9px 0; font-size: 13px; border-bottom: 1px solid #f9f9f9;
            gap: 12px;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { color: #888; font-weight: 500; flex-shrink: 0; }
        .detail-value { color: #1a1a1a; font-weight: 600; text-align: right; word-break: break-word; }

        /* ── Status badges ── */
       .badge-pending    { color: #854d0e; font-weight: 700; font-size: 12px; }
.badge-completed  { color: #065f46; font-weight: 700; font-size: 12px; }
.badge-cancelled  { color: #991b1b; font-weight: 700; font-size: 12px; }
.badge-processing { color: #1e40af; font-weight: 700; font-size: 12px; }
        /* ── Back button ── */
        .btn-back {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--brand); color: #fff;
            padding: 8px 16px; border-radius: 6px;
            font-size: 13px; font-weight: 600; text-decoration: none;
        }
        .btn-back:hover { background: var(--brand-hover); color: #fff; }

        /* ── Items table ── */
        .table { font-size: 13px; min-width: 420px; }
        .table th { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; border-bottom: 1px solid #f0f0f0; }
        .table td { vertical-align: middle; color: #333; border-bottom: 1px solid #f9f9f9; }

        /* ── Mobile item cards (xs only) ── --*/
        .items-cards { display: none; }
        @media (max-width: 575.98px) {
            .items-table-wrap { display: none; }
            .items-cards { display: block; }
        }
        .item-card {
            background: #fafafa; border: 1px solid #f0f0f0;
            border-radius: 8px; padding: 12px 14px; margin-bottom: 8px;
        }
        .item-name    { font-size: 13px; font-weight: 700; color: #1a1a1a; }
        .item-meta    { font-size: 12px; color: #888; margin-top: 4px; }
        .item-subtotal { font-size: 14px; font-weight: 800; color: var(--brand); margin-top: 6px; }

        /* ── Total row ── */
        .total-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0; font-size: 15px; font-weight: 700;
            color: var(--brand); border-top: 2px solid #f0f0f0; margin-top: 8px;
        }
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
                <h1>Order #{{ $order->OrderID }}</h1>
                <p>Order details and status</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <!-- Page Body -->
    <div class="p-3 p-md-4 d-flex flex-column gap-3">

        <!-- Back Button -->
        <div>
            <a href="/customer/orders" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i>
                <span class="d-none d-sm-inline">Back to My Orders</span>
                <span class="d-sm-none">Back</span>
            </a>
        </div>

        <!-- Order Information -->
        <div class="card p-3 p-md-4">
            <div class="card-title-bar">
                <i class="fa-solid fa-clipboard-list me-2"></i>Order Information
            </div>
            <div class="detail-row">
                <span class="detail-label">Order #</span>
                <span class="detail-value">#{{ $order->OrderID }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Order Date</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($order->OrderDate)->format('F d, Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value">
                    <span class="badge-{{ strtolower($order->Status) }}">{{ $order->Status }}</span>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Notes</span>
                <span class="detail-value">{{ $order->Notes ?? 'No notes' }}</span>
            </div>
        </div>

        <!-- Ordered Items -->
        <div class="card p-3 p-md-4">
            <div class="card-title-bar">
                <i class="fa-solid fa-basket-shopping me-2"></i>Ordered Items
            </div>

            {{-- Desktop / Tablet table --}}
            <div class="items-table-wrap table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th class="d-none d-sm-table-cell">Unit Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->details as $i => $detail)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $detail->product->ProductName ?? 'N/A' }}</strong></td>
                            <td class="d-none d-sm-table-cell">₱{{ number_format($detail->UnitPrice, 2) }}</td>
                            <td>{{ $detail->Quantity }}</td>
                            <td>₱{{ number_format($detail->UnitPrice * $detail->Quantity, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#aaa;padding:20px;">No items found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile item cards --}}
            <div class="items-cards">
                @forelse($order->details as $i => $detail)
                <div class="item-card">
                    <div class="item-name">{{ $detail->product->ProductName ?? 'N/A' }}</div>
                    <div class="item-meta">
                        Unit Price: ₱{{ number_format($detail->UnitPrice, 2) }} &nbsp;·&nbsp; Qty: {{ $detail->Quantity }}
                    </div>
                    <div class="item-subtotal">
                        ₱{{ number_format($detail->UnitPrice * $detail->Quantity, 2) }}
                    </div>
                </div>
                @empty
                <p style="text-align:center;color:#aaa;font-size:13px;padding:20px 0;">No items found.</p>
                @endforelse
            </div>

            <!-- Total -->
            <div class="total-row">
                <span>Total Amount</span>
                <span>₱{{ number_format($order->TotalAmount, 2) }}</span>
            </div>
        </div>

    </div><!-- /page body -->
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