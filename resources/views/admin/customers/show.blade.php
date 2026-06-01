<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $customer->Name }} — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <style>
        :root { --brand: #5d1c2a; --brand-hover: #7a2438; --brand-light: #f5e6ea; }

        body { background: #f5f5f5; font-family: Arial, sans-serif; }

        /* Sidebar */
        .sidebar {
            width: 220px; background: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed; top: 0; left: 0;
            height: 100vh; overflow-y: auto;
            z-index: 1045; display: flex; flex-direction: column;
            transition: transform .25s ease;
        }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
        }
        .sidebar-brand { padding: 16px; border-bottom: 1px solid #e5e7eb; text-align: center; }
        .sidebar-brand img { width: 100%; height: 120px; object-fit: contain; display: block; }
        .sidebar-menu { padding: 12px 0; flex: 1; }
        .menu-label { font-size: 10px; color: #999; font-weight: 700; padding: 8px 16px 4px; text-transform: uppercase; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 9px 16px; color: var(--brand); text-decoration: none; font-size: 13px; font-weight: 500; }
        .menu-item:hover, .menu-item.active { background: var(--brand-light); border-radius: 6px; margin: 0 8px; padding: 9px 8px; }
        .menu-item i { width: 16px; text-align: center; }
        .sidebar-footer { padding: 16px; border-top: 1px solid #e5e7eb; }
        .sidebar-footer form button { background: none; border: none; color: var(--brand); cursor: pointer; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; }

        /* Backdrop */
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1044; }
        .sidebar-backdrop.show { display: block; }

        /* Main */
        .main { margin-left: 220px; min-height: 100vh; }
        @media (max-width: 991.98px) { .main { margin-left: 0; } }

        /* Topbar */
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
        .topbar h1 { font-size: 17px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .topbar p  { font-size: 12px; color: #888; margin: 0; }
        .hamburger { display: none; background: none; border: none; color: var(--brand); font-size: 20px; cursor: pointer; margin-right: 10px; padding: 0; }
        @media (max-width: 991.98px) { .hamburger { display: inline-block; } }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--brand); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }

        /* Page body */
        .page-body { padding: 24px; display: flex; flex-direction: column; gap: 20px; }
        @media (max-width: 575.98px) { .page-body { padding: 14px; gap: 14px; } }

        /* Back link */
        .back-link { display: inline-flex; align-items: center; gap: 6px; color: var(--brand); text-decoration: none; font-size: 13px; font-weight: 600; }
        .back-link:hover { text-decoration: underline; }

        /* Profile card */
        .profile-card { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.06); display: flex; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
        .profile-avatar { width: 60px; height: 60px; border-radius: 50%; background: var(--brand); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 700; flex-shrink: 0; }
        .profile-info { flex: 1; min-width: 200px; }
        .profile-info h2 { font-size: 18px; font-weight: 700; color: #1a1a1a; }
        .profile-info p  { font-size: 13px; color: #888; margin-top: 2px; }
        .profile-meta { display: flex; gap: 16px; margin-top: 10px; flex-wrap: wrap; }
        .profile-meta-item { font-size: 13px; color: #555; display: flex; align-items: center; gap: 6px; }
        .profile-meta-item i { color: var(--brand); }

        /* Stats row */
        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
        @media (max-width: 767.98px) { .stats-row { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 399.98px)  { .stats-row { grid-template-columns: 1fr 1fr; } }
        .stat-card { background: #fff; border-radius: 10px; padding: 16px 18px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
        .stat-label { font-size: 11px; color: #999; font-weight: 700; text-transform: uppercase; margin-bottom: 6px; }
        .stat-value { font-size: 20px; font-weight: 700; color: var(--brand); }
        .stat-sub   { font-size: 12px; color: #aaa; margin-top: 2px; }

        /* Section cards */
        .card { background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.06); border: none; }
        @media (max-width: 575.98px) { .card { padding: 14px; } }
        .card-header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .card-header-row h3 { font-size: 15px; font-weight: 700; color: #1a1a1a; display: flex; align-items: center; gap: 8px; margin: 0; }
        .card-header-row h3 i { color: var(--brand); }

        /* Table */
        table { width: 100%; border-collapse: collapse; }
        th { font-size: 11px; color: #888; font-weight: 600; padding: 8px 12px; text-align: left; border-bottom: 1px solid #f0f0f0; white-space: nowrap; }
        td { font-size: 13px; padding: 10px 12px; border-bottom: 1px solid #f9f9f9; color: #333; vertical-align: middle; }
        .empty-state { text-align: center; color: #aaa; font-size: 13px; padding: 24px; }

        /* Badges */
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: none; }
        .badge-pending    { color: #854d0e; font-weight: 700; }
        .badge-inprogress { color: #1e40af; font-weight: 700; }
        .badge-completed  { color: #065f46; font-weight: 700; }
        .badge-cancelled  { color: #991b1b; font-weight: 700; }
        .badge-paid       { color: #065f46; font-weight: 700; }
        .badge-unpaid     { color: #991b1b; font-weight: 700; }
        .badge-partial    { color: #854d0e; font-weight: 700; }
        .badge-delivered  { color: #065f46; font-weight: 700; }
        .badge-transit    { color: #1e40af; font-weight: 700; }
        .badge-preparing  { color: #854d0e; font-weight: 700; }

        /* Mobile row-cards for section tables */
        .mobile-cards { display: none; }
        @media (max-width: 575.98px) {
            .desktop-table { display: none; }
            .mobile-cards  { display: block; }
        }
        .mc { border: 1px solid #f0f0f0; border-radius: 8px; padding: 12px; margin-bottom: 8px; font-size: 13px; }
        .mc-label { font-size: 11px; color: #888; font-weight: 600; display: block; }
        .mc-value { color: #333; }
        .mc-id    { font-weight: 700; font-size: 13px; color: #1a1a1a; }
    </style>
</head>
<body>

<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-brand"><a href="/admin/dashboard"><img src="/img/logo.jpg" alt="Renzian's Handcraft"></a></div>
    <nav class="sidebar-menu">
        <div class="menu-label">Main</div>
        <a href="/admin/dashboard" class="menu-item"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <div class="menu-label">Transactions</div>
        <a href="/admin/orders" class="menu-item"><i class="fa-solid fa-clipboard-list"></i> Orders</a>
        <a href="/admin/production" class="menu-item"><i class="fa-solid fa-gears"></i> Production</a>
        <a href="/admin/payments" class="menu-item"><i class="fa-solid fa-credit-card"></i> Payments</a>
        <a href="/admin/deliveries" class="menu-item"><i class="fa-solid fa-truck"></i> Deliveries</a>
        <div class="menu-label">Management</div>
        <a href="/admin/customers" class="menu-item active"><i class="fa-solid fa-users"></i> Customers</a>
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
        <div style="display:flex;align-items:center;">
            <button class="hamburger" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <div>
                <h1>Customer Profile</h1>
                <p class="d-none d-sm-block">Viewing details for {{ $customer->Name }}</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <div class="page-body">

        <a href="/admin/customers" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Customers
        </a>

        {{-- Profile Card --}}
        <div class="profile-card">
            <div class="profile-avatar">{{ strtoupper(substr($customer->Name, 0, 1)) }}</div>
            <div class="profile-info">
                <h2>{{ $customer->Name }}</h2>
                <p>Customer account</p>
                <div class="profile-meta">
                    <span class="profile-meta-item"><i class="fa-solid fa-phone"></i> {{ $customer->ContactNumber ?? 'No contact number' }}</span>
                    <span class="profile-meta-item"><i class="fa-brands fa-facebook-messenger"></i> {{ $customer->MessengerAccount ?? 'No messenger account' }}</span>
                    <span class="profile-meta-item"><i class="fa-solid fa-user"></i> {{ optional($customer->user)->UserName ?? 'No username' }}</span>
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Total Orders</div>
                <div class="stat-value">{{ $orders->count() }}</div>
                <div class="stat-sub">All time</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Payments</div>
                <div class="stat-value">{{ $payments->count() }}</div>
                <div class="stat-sub">All time</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Deliveries</div>
                <div class="stat-value">{{ $deliveries->count() }}</div>
                <div class="stat-sub">All time</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Amount Paid</div>
                <div class="stat-value">₱{{ number_format($payments->sum('AmountPaid'), 2) }}</div>
                <div class="stat-sub">Total paid</div>
            </div>
        </div>

        {{-- Orders --}}
        <div class="card">
            <div class="card-header-row">
                <h3><i class="fa-solid fa-clipboard-list"></i> Orders</h3>
            </div>
            {{-- Desktop/Tablet --}}
            <div class="desktop-table" style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th><th>Order ID</th><th>Product</th><th>Quantity</th><th>Total Price</th><th>Status</th><th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $i => $order)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>#{{ $order->OrderID }}</td>
                            <td>@forelse($order->orderDetails as $detail){{ optional($detail->product)->ProductName ?? '—' }}@if(!$loop->last), @endif@empty —@endforelse</td>
                            <td>@forelse($order->orderDetails as $detail){{ $detail->Quantity ?? '—' }}@if(!$loop->last), @endif@empty —@endforelse</td>
                            <td>₱{{ number_format($order->TotalAmount ?? 0, 2) }}</td>
                            <td>
                                @php $s = strtolower($order->Status ?? ''); @endphp
                                @if($s === 'pending') <span class="badge badge-pending">Pending</span>
                                @elseif(str_contains($s, 'progress')) <span class="badge badge-inprogress">In Progress</span>
                                @elseif($s === 'completed') <span class="badge badge-completed">Completed</span>
                                @elseif($s === 'cancelled') <span class="badge badge-cancelled">Cancelled</span>
                                @else <span class="badge badge-pending">{{ $order->Status }}</span>
                                @endif
                            </td>
                            <td>{{ $order->OrderDate ? \Carbon\Carbon::parse($order->OrderDate)->format('M d, Y') : '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="empty-state">No orders found for this customer.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Mobile cards --}}
            <div class="mobile-cards">
                @forelse($orders as $i => $order)
                @php $s = strtolower($order->Status ?? ''); @endphp
                <div class="mc">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <span class="mc-id">#{{ $order->OrderID }}</span>
                        @if($s === 'pending') <span class="badge badge-pending">Pending</span>
                        @elseif(str_contains($s, 'progress')) <span class="badge badge-inprogress">In Progress</span>
                        @elseif($s === 'completed') <span class="badge badge-completed">Completed</span>
                        @elseif($s === 'cancelled') <span class="badge badge-cancelled">Cancelled</span>
                        @else <span class="badge badge-pending">{{ $order->Status }}</span>
                        @endif
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                        <div><span class="mc-label">Product</span><span class="mc-value">@forelse($order->orderDetails as $d){{ optional($d->product)->ProductName ?? '—' }}@if(!$loop->last), @endif@empty —@endforelse</span></div>
                        <div><span class="mc-label">Qty</span><span class="mc-value">@forelse($order->orderDetails as $d){{ $d->Quantity ?? '—' }}@if(!$loop->last), @endif@empty —@endforelse</span></div>
                        <div><span class="mc-label">Total</span><span class="mc-value">₱{{ number_format($order->TotalAmount ?? 0, 2) }}</span></div>
                        <div><span class="mc-label">Date</span><span class="mc-value">{{ $order->OrderDate ? \Carbon\Carbon::parse($order->OrderDate)->format('M d, Y') : '—' }}</span></div>
                    </div>
                </div>
                @empty
                <p class="empty-state">No orders found for this customer.</p>
                @endforelse
            </div>
        </div>

        {{-- Payments --}}
        <div class="card">
            <div class="card-header-row">
                <h3><i class="fa-solid fa-credit-card"></i> Payments</h3>
            </div>
            <div class="desktop-table" style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr><th>#</th><th>Payment ID</th><th>Order ID</th><th>Amount Paid</th><th>Status</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $i => $payment)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>#{{ $payment->PaymentID }}</td>
                            <td>#{{ $payment->OrderID }}</td>
                            <td>₱{{ number_format($payment->AmountPaid ?? 0, 2) }}</td>
                            <td>
                                @php $ps = strtolower($payment->PaymentStatus ?? ''); @endphp
                                @if($ps === 'paid') <span class="badge badge-paid">Paid</span>
                                @elseif($ps === 'unpaid') <span class="badge badge-unpaid">Unpaid</span>
                                @elseif(str_contains($ps, 'partial')) <span class="badge badge-partial">Partial</span>
                                @else <span class="badge badge-pending">{{ $payment->PaymentStatus }}</span>
                                @endif
                            </td>
                            <td>{{ $payment->PaymentDate ? \Carbon\Carbon::parse($payment->PaymentDate)->format('M d, Y') : '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="empty-state">No payments found for this customer.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mobile-cards">
                @forelse($payments as $i => $payment)
                @php $ps = strtolower($payment->PaymentStatus ?? ''); @endphp
                <div class="mc">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <span class="mc-id">#{{ $payment->PaymentID }}</span>
                        @if($ps === 'paid') <span class="badge badge-paid">Paid</span>
                        @elseif($ps === 'unpaid') <span class="badge badge-unpaid">Unpaid</span>
                        @elseif(str_contains($ps, 'partial')) <span class="badge badge-partial">Partial</span>
                        @else <span class="badge badge-pending">{{ $payment->PaymentStatus }}</span>
                        @endif
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                        <div><span class="mc-label">Order ID</span><span class="mc-value">#{{ $payment->OrderID }}</span></div>
                        <div><span class="mc-label">Amount Paid</span><span class="mc-value">₱{{ number_format($payment->AmountPaid ?? 0, 2) }}</span></div>
                        <div><span class="mc-label">Date</span><span class="mc-value">{{ $payment->PaymentDate ? \Carbon\Carbon::parse($payment->PaymentDate)->format('M d, Y') : '—' }}</span></div>
                    </div>
                </div>
                @empty
                <p class="empty-state">No payments found for this customer.</p>
                @endforelse
            </div>
        </div>

        {{-- Deliveries --}}
        <div class="card">
            <div class="card-header-row">
                <h3><i class="fa-solid fa-truck"></i> Deliveries</h3>
            </div>
            <div class="desktop-table" style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr><th>#</th><th>Delivery ID</th><th>Order ID</th><th>Address</th><th>Status</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse($deliveries as $i => $delivery)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>#{{ $delivery->DeliveryID }}</td>
                            <td>#{{ $delivery->OrderID }}</td>
                            <td>{{ $delivery->Address ?? '—' }}</td>
                            <td>
                                @php $ds = strtolower($delivery->DeliveryStatus ?? ''); @endphp
                                @if($ds === 'delivered') <span class="badge badge-delivered">Delivered</span>
                                @elseif(str_contains($ds, 'transit')) <span class="badge badge-transit">In Transit</span>
                                @elseif(str_contains($ds, 'prepar')) <span class="badge badge-preparing">Preparing</span>
                                @else <span class="badge badge-pending">{{ $delivery->DeliveryStatus }}</span>
                                @endif
                            </td>
                            <td>{{ $delivery->DeliveryDate ? \Carbon\Carbon::parse($delivery->DeliveryDate)->format('M d, Y') : '—' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="empty-state">No deliveries found for this customer.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mobile-cards">
                @forelse($deliveries as $i => $delivery)
                @php $ds = strtolower($delivery->DeliveryStatus ?? ''); @endphp
                <div class="mc">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <span class="mc-id">#{{ $delivery->DeliveryID }}</span>
                        @if($ds === 'delivered') <span class="badge badge-delivered">Delivered</span>
                        @elseif(str_contains($ds, 'transit')) <span class="badge badge-transit">In Transit</span>
                        @elseif(str_contains($ds, 'prepar')) <span class="badge badge-preparing">Preparing</span>
                        @else <span class="badge badge-pending">{{ $delivery->DeliveryStatus }}</span>
                        @endif
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                        <div><span class="mc-label">Order ID</span><span class="mc-value">#{{ $delivery->OrderID }}</span></div>
                        <div><span class="mc-label">Date</span><span class="mc-value">{{ $delivery->DeliveryDate ? \Carbon\Carbon::parse($delivery->DeliveryDate)->format('M d, Y') : '—' }}</span></div>
                        <div style="grid-column:1/-1;"><span class="mc-label">Address</span><span class="mc-value">{{ $delivery->Address ?? '—' }}</span></div>
                    </div>
                </div>
                @empty
                <p class="empty-state">No deliveries found for this customer.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('sidebarBackdrop').classList.toggle('show');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarBackdrop').classList.remove('show');
    }
</script>

</body>
</html>