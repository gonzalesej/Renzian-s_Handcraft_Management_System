<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Deliveries — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #5d1c2a;
            --brand-light: #f5e6ea;
        }

body { background: #f5f5f5; font-family: 'DM Sans', sans-serif; }
        .sidebar {
            width: 220px;
            background: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 1050;
            transition: transform .25s ease;
            overflow-y: auto;
        }

        .sidebar-brand { padding: 16px; border-bottom: 1px solid #e5e7eb; text-align: center; }
        .sidebar-brand img { width: 100%; height: 120px; object-fit: contain; display: block; }

        .menu-label {
            font-size: 10px; color: #999; font-weight: 700;
            padding: 8px 16px 4px; text-transform: uppercase;
        }

        .menu-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 16px; color: var(--brand);
            text-decoration: none; font-size: 13px; font-weight: 500;
        }

        .menu-item:hover,
        .menu-item.active {
            background: var(--brand-light);
            border-radius: 6px;
            margin: 0 8px; padding: 9px 8px;
        }

        .menu-item i { width: 16px; text-align: center; }

        .sidebar-footer { padding: 16px; border-top: 1px solid #e5e7eb; margin-top: auto; }
        .sidebar-footer button {
            background: none; border: none; color: var(--brand);
            cursor: pointer; font-size: 13px; font-weight: 500;
            display: flex; align-items: center; gap: 8px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 1049;
        }
        .sidebar-overlay.active { display: block; }

        .main-wrapper {
            margin-left: 220px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .25s ease;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky; top: 0; z-index: 100;
        }

        .topbar h1 { font-size: 17px; color: #1a1a1a; font-weight: 700; margin: 0; }
        .topbar p  { font-size: 12px; color: #888; margin: 0; }

        .btn-menu {
            display: none;
            background: none; border: none;
            color: var(--brand); font-size: 20px;
            cursor: pointer; padding: 0; margin-right: 10px;
        }

        .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--brand); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px; flex-shrink: 0;
        }

        .content-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }

        .del-table thead th {
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .4px;
            color: #888; background: #f9f9f9;
            padding: 11px 13px;
            border-bottom: 1px solid #f0f0f0;
        }

        .del-table tbody td {
            padding: 11px 13px;
            font-size: 13px; color: #333;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .del-table tbody tr:hover { background: #fdf5f6; }

        .status-badge { font-size: 12px; font-weight: 700; background: transparent !important; }
        .status-delivered   { color: #065f46; }
        .status-pending     { color: #854d0e; }
        .status-cancelled   { color: #991b1b; }
        .status-out         { color: #1e40af; }
        .status-default     { color: #6b7280; }

        .del-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
            padding: 14px 16px;
            margin-bottom: 12px;
        }

        .del-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .del-card-id   { font-weight: 700; font-size: 14px; color: #1a1a1a; }
        .del-card-oid  { font-size: 12px; color: #888; }

        .del-card-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 6px 0;
            border-bottom: 1px solid #f3f3f3;
            font-size: 13px;
        }

        .del-card-row:last-child { border-bottom: none; }

        .del-card-lbl {
            font-size: 11px; font-weight: 700;
            text-transform: uppercase; color: #aaa;
            white-space: nowrap; margin-right: 10px;
            padding-top: 1px;
        }

        .del-card-val { color: #333; text-align: right; }

        .empty-msg { text-align: center; padding: 40px; color: #888; font-size: 14px; }
        .empty-msg i { font-size: 40px; margin-bottom: 12px; color: #ddd; display: block; }

        @media (max-width: 991.98px) {
            .sidebar          { transform: translateX(-100%); }
            .sidebar.open     { transform: translateX(0); }
            .main-wrapper     { margin-left: 0; }
            .btn-menu         { display: inline-block; }
            .desktop-table    { display: none !important; }
            .mobile-cards     { display: block !important; }
        }

        @media (min-width: 992px) {
            .desktop-table { display: block !important; }
            .mobile-cards  { display: none !important; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="overlay"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="/customer/dashboard">
            <img src="/img/logo.jpg" alt="Renzian's Handcraft">
        </a>
    </div>

    <nav class="sidebar-menu py-2 flex-grow-1">
        <div class="menu-label">Menu</div>
        <a href="/customer/dashboard"  class="menu-item"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="/customer/orders"     class="menu-item"><i class="fa-solid fa-clipboard-list"></i> My Orders</a>
        <a href="/customer/payments"   class="menu-item"><i class="fa-solid fa-credit-card"></i> My Payments</a>
        <a href="/customer/deliveries" class="menu-item active"><i class="fa-solid fa-truck"></i> Track My Delivery</a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="/logout">
            @csrf
            <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </div>
</div>

<div class="main-wrapper" id="mainWrapper">

    <div class="topbar">
        <div class="d-flex align-items-center">
            <button class="btn-menu" id="menuBtn" aria-label="Toggle menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div>
                <h1>My Deliveries</h1>
                <p>Track your delivery status here.</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <div class="p-3 p-md-4">

        {{-- DESKTOP TABLE --}}
        <div class="desktop-table">
            <div class="content-card">
                @if($deliveries->isEmpty())
                    <div class="empty-msg">
                        <i class="fa-solid fa-truck"></i>
                        No deliveries found.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table del-table mb-0">
                            <thead>
                                <tr>
                                    <th>Delivery ID</th>
                                    <th>Order(s)</th>
                                    <th>Delivery Type</th>
                                    <th>Address</th>
                                    <th>Delivery Fee</th>
                                    <th>Delivery Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deliveries as $delivery)
                                @php
                                    $status = $delivery->DeliveryStatus;
                                    $cls = match($status) {
                                        'Delivered'        => 'status-delivered',
                                        'Pending'          => 'status-pending',
                                        'Cancelled'        => 'status-cancelled',
                                        'Out for Delivery' => 'status-out',
                                        default            => 'status-default',
                                    };
                                    $orders = $delivery->orders();
                                    $orderCount = $orders->count();
                                @endphp
                                <tr>
                                    <td>#{{ $delivery->DeliveryID }}</td>
                                    <td>
                                        @if($orderCount > 1)
                                            All Orders
                                        @else
                                            #{{ optional($orders->first())->OrderID ?? '—' }}
                                        @endif
                                    </td>
                                    <td>{{ $delivery->DeliveryType ?? '—' }}</td>
                                    <td>{{ $delivery->Address ?? '—' }}</td>
                                    <td>₱{{ number_format($delivery->DeliveryFee, 2) }}</td>
                                    <td>{{ $delivery->DeliveryDate ? \Carbon\Carbon::parse($delivery->DeliveryDate)->format('M d, Y') : '—' }}</td>
                                    <td><span class="status-badge {{ $cls }}">{{ $status ?? 'N/A' }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- MOBILE CARDS --}}
        <div class="mobile-cards" style="display:none;">
            @if($deliveries->isEmpty())
                <div class="empty-msg">
                    <i class="fa-solid fa-truck"></i>
                    No deliveries found.
                </div>
            @else
                @foreach($deliveries as $delivery)
                @php
                    $status = $delivery->DeliveryStatus;
                    $cls = match($status) {
                        'Delivered'        => 'status-delivered',
                        'Pending'          => 'status-pending',
                        'Cancelled'        => 'status-cancelled',
                        'Out for Delivery' => 'status-out',
                        default            => 'status-default',
                    };
                    $orders = $delivery->orders();
                    $orderCount = $orders->count();
                @endphp
                <div class="del-card">
                    <div class="del-card-top">
                        <div>
                            <div class="del-card-id">Delivery #{{ $delivery->DeliveryID }}</div>
                            <div class="del-card-oid">
                                @if($orderCount > 1)
                                    All Orders
                                @else
                                    Order #{{ optional($orders->first())->OrderID ?? '—' }}
                                @endif
                            </div>
                        </div>
                        <span class="status-badge {{ $cls }}">{{ $status ?? 'N/A' }}</span>
                    </div>
                    <div class="del-card-row">
                        <span class="del-card-lbl">Type</span>
                        <span class="del-card-val">{{ $delivery->DeliveryType ?? '—' }}</span>
                    </div>
                    <div class="del-card-row">
                        <span class="del-card-lbl">Address</span>
                        <span class="del-card-val">{{ $delivery->Address ?? '—' }}</span>
                    </div>
                    <div class="del-card-row">
                        <span class="del-card-lbl">Fee</span>
                        <span class="del-card-val">₱{{ number_format($delivery->DeliveryFee, 2) }}</span>
                    </div>
                    <div class="del-card-row">
                        <span class="del-card-lbl">Delivery Date</span>
                        <span class="del-card-val">{{ $delivery->DeliveryDate ? \Carbon\Carbon::parse($delivery->DeliveryDate)->format('M d, Y') : '—' }}</span>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    function openSidebar()  { sidebar.classList.add('open');  overlay.classList.add('active'); }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); }

    menuBtn.addEventListener('click', () =>
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar()
    );

    overlay.addEventListener('click', closeSidebar);

    document.querySelectorAll('.menu-item').forEach(el =>
        el.addEventListener('click', () => { if (window.innerWidth < 992) closeSidebar(); })
    );
</script>
</body>
</html>