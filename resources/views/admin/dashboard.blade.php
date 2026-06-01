<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Renzian's Handcraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <style>
        :root {
            --brand: #5d1c2a;
            --brand-hover: #7a2438;
            --brand-light: #f5e6ea;
        }

        body { background: #f5f5f5; font-family: 'DM Sans', sans-serif; }

h1, h2, h3, .topbar h1, .card-header-custom h3 {
    font-family: 'DM Sans', sans-serif;
}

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

        /* Sidebar hidden on mobile/tablet */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: 4px 0 20px rgba(0,0,0,0.15); }
        }

        /* Sidebar overlay */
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
        .topbar p { font-size: 13px; color: #888; margin: 0; font-family: 'Nunito', sans-serif; }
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

        /* ── Alert bar ── */
        .alert-bar {
            background: #fff3cd; border: 1px solid #ffc107;
            color: #856404; padding: 10px 16px;
            border-radius: 8px; font-size: 13px;
        }

        /* ── Stat Cards ── */
        .stat-card {
            background: #fff; border-radius: 10px; padding: 16px 18px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            height: 100%;
        }
        .stat-label { font-size: 12px; color: #777; font-weight: 600; margin-bottom: 4px; }
        .stat-value { font-size: 22px; font-weight: 800; color: #1a1a1a; word-break: break-word; text-align: right; }
        .stat-icon {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px; flex-shrink: 0;
        }
        @media (max-width: 575.98px) {
            .stat-card { flex-direction: column; align-items: flex-start; gap: 8px; padding: 12px; }
            .stat-icon { width: 34px; height: 34px; font-size: 14px; }
            .stat-value { font-size: 18px; text-align: left; }
            .stat-label { font-size: 11px; }
        }

        /* ── Cards ── */
        .card { border: none; border-radius: 10px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .card-header-custom {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;
        }
        .card-header-custom h3 { font-size: 14px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .card-header-custom a { font-size: 12px; color: var(--brand); text-decoration: none; }

        /* ── Tables ── */
        table { font-size: 13px; min-width: 420px; }
        th { font-size: 11px; color: #888; font-weight: 600; }

        /* ── Status badges ── */
        .status-pending   { color: #b45309; font-weight: 700; font-size: 12px; }
        .status-progress  { color: #6d28d9; font-weight: 700; font-size: 12px; }
        .status-completed { color: #059669; font-weight: 700; font-size: 12px; }
        .status-cancelled { color: #dc2626; font-weight: 700; font-size: 12px; }
        .status-paid      { color: #059669; font-weight: 700; font-size: 12px; }
        .status-partial   { color: #b45309; font-weight: 700; font-size: 12px; }
        .status-unpaid    { color: #dc2626; font-weight: 700; font-size: 12px; }

        /* ── Quick Summary ── */
        .summary-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px 0; border-bottom: 1px solid #f5f5f5; font-size: 13px; color: #444;
        }
        .summary-item:last-child { border-bottom: none; }

        /* ── Low Stock ── */
        .stock-item { padding: 10px 0; border-bottom: 1px solid #f5f5f5; }
        .stock-item:last-child { border-bottom: none; }
        .stock-name { font-size: 13px; font-weight: 600; color: #1a1a1a; }
        .stock-color { font-size: 11px; color: #888; }
        .stock-bar-bg { background: #f0f0f0; border-radius: 4px; height: 6px; margin-top: 6px; }
        .stock-bar-fill { height: 6px; border-radius: 4px; }
        .stock-qty { font-size: 11px; color: #888; margin-top: 4px; }
        .empty-state { text-align: center; color: #aaa; font-size: 13px; padding: 20px; }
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
        <a href="/admin/dashboard" class="menu-item active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <div class="menu-label">Transactions</div>
        <a href="/admin/orders" class="menu-item"><i class="fa-solid fa-clipboard-list"></i> Orders</a>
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

<!-- Main -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-2">
            <button class="hamburger" onclick="toggleSidebar()" aria-label="Open menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back, {{ auth()->user()->UserName }}!</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <!-- Page Body -->
    <div class="p-3 p-md-4">

        @if($low_stock > 0)
        <div class="alert-bar mb-4">
            <i class="fa-solid fa-triangle-exclamation me-1"></i>
            <strong>{{ $low_stock }} material(s)</strong> are below reorder level — please restock before production.
        </div>
        @endif

        <!-- Stat Cards — 2 cols mobile, 3 cols tablet, 5 cols desktop -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-xl-auto flex-xl-fill">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#f5e6ea;color:#5d1c2a;"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div>
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-value">{{ $total_orders }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-auto flex-xl-fill">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-peso-sign"></i></div>
                    <div>
                        <div class="stat-label">Total Revenue</div>
                        <div class="stat-value" style="font-size:17px;">₱{{ number_format($total_revenue, 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-auto flex-xl-fill">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fff3cd;color:#856404;"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <div class="stat-label">Pending Orders</div>
                        <div class="stat-value">{{ $pending_orders }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-auto flex-xl-fill">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#ede9fe;color:#5b21b6;"><i class="fa-solid fa-gears"></i></div>
                    <div>
                        <div class="stat-label">In Production</div>
                        <div class="stat-value">{{ $active_production }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-auto flex-xl-fill">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#e0e7ff;color:#3730a3;"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <div class="stat-label">Total Customers</div>
                        <div class="stat-value">{{ $total_customers }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="row g-4 align-items-start">

            <!-- Left Column -->
            <div class="col-12 col-lg-8">
                <div class="d-flex flex-column gap-4">

                    <!-- Revenue Chart -->
                    <div class="card p-3">
                        <div class="card-header-custom">
                            <h3>Monthly Revenue (Last 6 Months)</h3>
                        </div>
                        <canvas id="revenueChart" height="100"></canvas>
                    </div>

                    <!-- Recent Orders -->
                    <div class="card p-3">
                        <div class="card-header-custom">
                            <h3>Recent Orders</h3>
                            <a href="/admin/orders">View all →</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th class="d-none d-sm-table-cell">Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recent_orders as $order)
                                    <tr>
                                        <td><strong>#{{ $order->OrderID }}</strong></td>
                                        <td>{{ $order->customer->Name ?? 'N/A' }}</td>
                                        <td class="d-none d-sm-table-cell">{{ \Carbon\Carbon::parse($order->OrderDate)->format('M d, Y') }}</td>
                                        <td>₱{{ number_format($order->TotalAmount, 2) }}</td>
                                        <td>
                                            @php
                                                $cls = match($order->Status) {
                                                    'Completed'   => 'status-completed',
                                                    'In Progress' => 'status-progress',
                                                    'Cancelled'   => 'status-cancelled',
                                                    default       => 'status-pending'
                                                };
                                            @endphp
                                            <span class="{{ $cls }}">{{ $order->Status }}</span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="empty-state">No orders yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Recent Payments -->
                    <div class="card p-3">
                        <div class="card-header-custom">
                            <h3>Recent Payments</h3>
                            <a href="/admin/payments">View all →</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Payment ID</th>
                                        <th>Customer</th>
                                        <th class="d-none d-sm-table-cell">Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recent_payments as $payment)
                                    <tr>
                                        <td><strong>#{{ $payment->PaymentID }}</strong></td>
                                        <td>{{ $payment->order->customer->Name ?? 'N/A' }}</td>
                                        <td class="d-none d-sm-table-cell">{{ \Carbon\Carbon::parse($payment->PaymentDate)->format('M d, Y') }}</td>
                                        <td>₱{{ number_format($payment->AmountPaid, 2) }}</td>
                                        <td>
                                            @php
                                                $cls = match($payment->PaymentStatus) {
                                                    'Paid'    => 'status-paid',
                                                    'Partial' => 'status-partial',
                                                    default   => 'status-unpaid'
                                                };
                                            @endphp
                                            <span class="{{ $cls }}">{{ $payment->PaymentStatus }}</span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="empty-state">No payments yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div><!-- /left col -->

            <!-- Right Column -->
            <div class="col-12 col-lg-4">
                <div class="d-flex flex-column gap-4">

                    <!-- Quick Summary -->
                    <div class="card p-3">
                        <div class="card-header-custom">
                            <h3>Quick Summary</h3>
                        </div>
                        <div class="summary-item">
                            <span>Unpaid / Partial</span>
                            <span style="font-weight:700;color:#dc2626;">{{ $unpaid }} orders</span>
                        </div>
                        <div class="summary-item">
                            <span>Low Stock Materials</span>
                            <span style="font-weight:700;color:#b45309;">{{ $low_stock }} items</span>
                        </div>
                        <div class="summary-item">
                            <span>Active Work Orders</span>
                            <span style="font-weight:700;color:#6d28d9;">{{ $active_production }} orders</span>
                        </div>
                        <div class="summary-item">
                            <span>Pending Orders</span>
                            <span style="font-weight:700;color:#b45309;">{{ $pending_orders }} orders</span>
                        </div>
                    </div>

                    <!-- Low Stock Alert -->
                    <div class="card p-3">
                        <div class="card-header-custom">
                            <h3>Low Stock Alert</h3>
                            <a href="/admin/inventory">View all →</a>
                        </div>
                        @forelse($low_stock_list as $item)
                        @php
                            $pct = $item->ReorderLevel > 0 ? min(100, ($item->StockQuantity / ($item->ReorderLevel * 2)) * 100) : 50;
                            $color = $pct < 30 ? '#B84040' : '#C07800';
                        @endphp
                        <div class="stock-item">
                            <div class="stock-name">{{ $item->MaterialName }}</div>
                            <div class="stock-color">{{ $item->Color }}</div>
                            <div class="stock-bar-bg">
                                <div class="stock-bar-fill" style="width:{{ $pct }}%;background:{{ $color }};"></div>
                            </div>
                            <div class="stock-qty">{{ (int) $item->StockQuantity }} left (reorder at {{ (int) $item->ReorderLevel }})</div>
                        </div>
                        @empty
                        <div class="empty-state">All materials are well stocked!</div>
                        @endforelse
                    </div>

                </div>
            </div><!-- /right col -->

        </div><!-- /content grid -->
    </div><!-- /page body -->
</div><!-- /main -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Chart
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($monthly_labels),
            datasets: [{
                label: 'Revenue (₱)',
                data: @json($monthly_revenue),
                backgroundColor: 'rgba(93, 28, 42, 0.08)',
                borderColor: '#5d1c2a',
                borderWidth: 2,
                pointBackgroundColor: '#5d1c2a',
                pointRadius: 4,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => '₱' + Number(ctx.raw).toLocaleString('en-PH', { minimumFractionDigits: 2 })
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: val => '₱' + val.toLocaleString() },
                    grid: { color: '#f0f0f0' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Sidebar toggle
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
    window.addEventListener('resize', () => {
        if (window.innerWidth > 991) closeSidebar();
    });
</script>

</body>
</html>