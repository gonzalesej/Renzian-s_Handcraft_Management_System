<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand:       #5d1c2a;
            --brand-hover: #7a2438;
            --brand-light: #f5e6ea;
            --brand-mid:   #8b2a3e;
        }

        body { background: #f7f3f0; font-family: 'DM Sans', sans-serif; }

        /* Sidebar */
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
        .menu-label { font-size: 10px; color: #999; font-weight: 700; padding: 8px 16px 4px; text-transform: uppercase; letter-spacing: .06em; }
        .menu-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 16px; color: var(--brand);
            text-decoration: none; font-size: 13px; font-weight: 500;
            border-radius: 0; transition: background .15s;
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

        /* Main */
        .main { margin-left: 220px; min-height: 100vh; display: flex; flex-direction: column; }
        @media (max-width: 991.98px) { .main { margin-left: 0; } }

        /* Topbar */
        .topbar {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: 14px 24px;
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100; gap: 12px;
        }
        .topbar h1 { font-size: 18px; font-weight: 700; color: #1a1a1a; margin: 0; font-family: 'Lora', serif; }
        .topbar p { font-size: 13px; color: #888; margin: 0; }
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

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #5d1c2a 0%, #7a2438 60%, #9b3050 100%);
            border-radius: 14px; padding: 28px 32px;
            color: #fff; position: relative; overflow: hidden;
        }
        .welcome-banner::before {
            content: '';
            position: absolute; right: -30px; top: -30px;
            width: 160px; height: 160px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
        }
        .welcome-banner::after {
            content: '';
            position: absolute; right: 40px; bottom: -50px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
        }
        .welcome-banner h2 { font-size: 22px; font-weight: 700; margin-bottom: 6px; font-family: 'Lora', serif; }
        .welcome-banner p  { font-size: 13px; opacity: 0.82; margin: 0; }
        @media (max-width: 575.98px) {
            .welcome-banner { padding: 18px 20px; }
            .welcome-banner h2 { font-size: 18px; }
        }

        /* Stat Cards */
        .stat-card {
            background: #fff; border-radius: 12px;
            padding: 20px 22px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.06);
            display: flex; align-items: center; justify-content: space-between;
            height: 100%; border-left: 4px solid transparent;
            transition: transform .15s, box-shadow .15s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(93,28,42,0.10); }
        .stat-card.active-orders { border-left-color: #3b82f6; }
        .stat-card.to-pay        { border-left-color: #f59e0b; }
        .stat-card.completed     { border-left-color: #10b981; }

        .stat-left { display: flex; flex-direction: column; justify-content: center; }
        .stat-left p  { font-size: 12px; color: #888; margin: 0 0 6px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .stat-left h3 { font-size: 32px; font-weight: 800; color: #1a1a1a; margin: 0; line-height: 1; }

        .stat-icon {
            width: 46px; height: 46px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 19px; flex-shrink: 0;
        }
        .stat-icon.blue   { background: #eff6ff; color: #3b82f6; }
        .stat-icon.yellow { background: #fef9c3; color: #b45309; }
        .stat-icon.green  { background: #d1fae5; color: #065f46; }

        @media (max-width: 575.98px) {
            .stat-card { padding: 14px 16px; }
            .stat-left h3 { font-size: 24px; }
            .stat-icon { width: 38px; height: 38px; font-size: 16px; border-radius: 10px; }
        }

        /* Section Headers */
        .section-label {
            font-size: 11px; font-weight: 700; color: #999;
            text-transform: uppercase; letter-spacing: .08em; margin-bottom: 14px;
        }

        /* Recent Activity */
        .activity-card {
            background: #fff; border-radius: 12px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.06); overflow: hidden;
        }
        .activity-header {
            padding: 16px 20px; border-bottom: 1px solid #f0f0f0;
            display: flex; align-items: center; justify-content: space-between;
        }
        .activity-header h6 {
            margin: 0; font-size: 14px; font-weight: 700; color: #1a1a1a;
            display: flex; align-items: center; gap: 8px;
        }
        .activity-header a { font-size: 12px; color: var(--brand); text-decoration: none; font-weight: 600; }
        .activity-header a:hover { text-decoration: underline; }

        .activity-table { width: 100%; border-collapse: collapse; }
        .activity-table th {
            font-size: 11px; font-weight: 700; color: #aaa;
            text-transform: uppercase; letter-spacing: .06em;
            padding: 12px 20px 10px; text-align: left; background: #fafafa;
            border-bottom: 1px solid #f0f0f0;
        }
        .activity-table td {
            padding: 13px 20px; border-bottom: 1px solid #f7f7f7;
            font-size: 13px; color: #333; vertical-align: middle;
        }
        .activity-table tr:last-child td { border-bottom: none; }
        .activity-table tr:hover td { background: #fdfaf9; }

        .order-id { font-weight: 700; color: var(--brand); font-family: 'Lora', serif; }
        .order-date { color: #aaa; font-size: 12px; }

        /* Status Text Colors (no pill) */
        .status-text { font-size: 13px; font-weight: 700; }
        .status-pending    { color: #b45309; }
        .status-processing { color: #1e40af; }
        .status-paid       { color: #1e40af; }
        .status-delivered  { color: #065f46; }
        .status-cancelled  { color: #991b1b; }
        .status-completed  { color: #065f46; }

        /* Empty State */
        .empty-state { padding: 48px 24px; text-align: center; }
        .empty-icon {
            width: 72px; height: 72px; border-radius: 50%;
            background: var(--brand-light); color: var(--brand);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; margin: 0 auto 18px;
        }
        .empty-state h6 { font-size: 15px; font-weight: 700; color: #333; margin-bottom: 8px; }
        .empty-state p  { font-size: 13px; color: #999; max-width: 320px; margin: 0 auto; line-height: 1.6; }

        /* Profile Summary */
        .profile-card {
            background: #fff; border-radius: 12px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.06); overflow: hidden;
        }
        .profile-header {
            padding: 16px 20px; border-bottom: 1px solid #f0f0f0;
            display: flex; align-items: center; gap: 8px;
        }
        .profile-header h6 { margin: 0; font-size: 14px; font-weight: 700; color: #1a1a1a; }

        .profile-body { padding: 20px; display: flex; flex-direction: column; gap: 16px; }
        .profile-row { display: flex; align-items: flex-start; gap: 14px; }
        .profile-icon {
            width: 38px; height: 38px; border-radius: 9px;
            background: var(--brand-light); color: var(--brand);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
        }
        .profile-info label { font-size: 10px; font-weight: 700; color: #bbb; text-transform: uppercase; letter-spacing: .06em; display: block; margin-bottom: 2px; }
        .profile-info span  { font-size: 13px; color: #333; font-weight: 500; }
        .profile-info span.empty-val { color: #bbb; font-style: italic; }

        @media (max-width: 575.98px) {
            .activity-table th, .activity-table td { padding: 10px 14px; }
            .activity-table .hide-mobile { display: none; }
        }
    </style>
</head>
<body>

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
        <a href="/customer/dashboard" class="menu-item active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="/customer/orders"    class="menu-item"><i class="fa-solid fa-clipboard-list"></i> My Orders</a>
        <a href="/customer/payments"  class="menu-item"><i class="fa-solid fa-credit-card"></i> My Payments</a>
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
                <h1>Dashboard</h1>
                {{-- ← Fixed: show full name instead of username --}}
                <p>Welcome back, {{ $customer->Name ?? auth()->user()->UserName }}!</p>
            </div>
        </div>
        {{-- ← Fixed: avatar initial from full name --}}
        <div class="avatar">{{ strtoupper(substr($customer->Name ?? auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <!-- Page Body -->
    <div class="p-3 p-md-4 d-flex flex-column gap-4">

        <!-- Welcome Banner -->
        <div class="welcome-banner">
            {{-- ← Fixed: show full name --}}
            <h2>Hello, {{ $customer->Name ?? auth()->user()->UserName }}! 👋</h2>
            <p>Welcome to Renzian's Handcraft. Here's a quick look at your account.</p>
        </div>

        {{-- SECTION 1: Status Overview --}}
        <div>
            <div class="section-label">Status Overview</div>
            <div class="row g-3">
                {{-- Active Orders --}}
                <div class="col-12 col-sm-4">
                    <div class="stat-card active-orders">
                        <div class="stat-left">
                            <p>My Orders</p>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <h3 class="mb-0" style="font-size:32px;font-weight:800;color:#1a1a1a;">{{ $activeOrders ?? 0 }}</h3>
                            <div class="stat-icon blue"><i class="fa-solid fa-box-open"></i></div>
                        </div>
                    </div>
                </div>

                {{-- To Pay --}}
                <div class="col-6 col-sm-4">
                    <div class="stat-card to-pay">
                        <div class="stat-left">
                            <p>To Pay</p>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <h3 class="mb-0" style="font-size:32px;font-weight:800;color:#1a1a1a;">{{ $toPay ?? 0 }}</h3>
                            <div class="stat-icon yellow"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                        </div>
                    </div>
                </div>

                {{-- Completed Orders --}}
                <div class="col-6 col-sm-4">
                    <div class="stat-card completed">
                        <div class="stat-left">
                            <p>Completed Orders</p>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <h3 class="mb-0" style="font-size:32px;font-weight:800;color:#1a1a1a;">{{ $completedOrders ?? 0 }}</h3>
                            <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
                        </div>
                    </div>
                </div>
            </div> {{-- ← Fixed: closed the row div here --}}
        </div>

        {{-- SECTION 2: Recent Activity --}}
        <div>
            <div class="section-label">Recent Activity</div>
            <div class="activity-card">
                <div class="activity-header">
                    <h6><i class="fa-solid fa-clock-rotate-left" style="color:var(--brand);font-size:13px;"></i> Latest Order Updates</h6>
                    <a href="/customer/orders">View all <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i></a>
                </div>

                @if(isset($recentOrders) && $recentOrders->count() > 0)
                    <table class="activity-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Status</th>
                                <th class="hide-mobile">Last Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td>
                                    <span class="order-id">#{{ $order->OrderID }}</span>
                                </td>
                                <td>
                                    @php
                                        $status = strtolower($order->Status ?? '');
                                        $textClass = match(true) {
                                            str_contains($status, 'pending payment'), str_contains($status, 'pending') => 'status-pending',
                                            str_contains($status, 'processing')                                        => 'status-processing',
                                            str_contains($status, 'paid')                                             => 'status-paid',
                                            str_contains($status, 'delivered')                                        => 'status-delivered',
                                            str_contains($status, 'cancelled')                                        => 'status-cancelled',
                                            str_contains($status, 'completed')                                        => 'status-completed',
                                            default                                                                   => 'status-pending',
                                        };
                                    @endphp
                                    <span class="status-text {{ $textClass }}">
                                        {{ ucfirst($order->Status ?? 'Pending') }}
                                    </span>
                                </td>
                                <td class="hide-mobile">
                                    <span class="order-date">
                                        {{ isset($order->OrderDate) ? \Carbon\Carbon::parse($order->OrderDate)->format('M d, Y') : '—' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    {{-- Empty State --}}
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
                        <h6>No orders yet</h6>
                        <p>Welcome! You haven't placed any orders yet. Once you place an order via call or Messenger, it will appear here for tracking.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- SECTION 3: My Profile Summary --}}
        <div>
            <div class="section-label">My Information</div>
            <div class="profile-card">
                <div class="profile-header">
                    <h6><i class="fa-solid fa-circle-user" style="color:var(--brand);"></i> My Profile Summary</h6>
                </div>
                <div class="profile-body">

                    <div class="profile-row">
                        <div class="profile-icon"><i class="fa-solid fa-user"></i></div>
                        <div class="profile-info">
                            <label>Full Name</label>
                            <span>{{ $customer->Name ?? auth()->user()->UserName ?? 'Not set' }}</span>
                        </div>
                    </div>

                    <div class="profile-row">
                        <div class="profile-icon"><i class="fa-solid fa-phone"></i></div>
                        <div class="profile-info">
                            <label>Contact Number</label>
                            @if(!empty($customer->ContactNumber))
                                <span>{{ $customer->ContactNumber }}</span>
                            @else
                                <span class="empty-val">No contact number on file</span>
                            @endif
                        </div>
                    </div>

                    <div class="profile-row">
                        <div class="profile-icon"><i class="fa-brands fa-facebook-messenger"></i></div>
                        <div class="profile-info">
                            <label>Messenger Account</label>
                            @if(!empty($customer->MessengerAccount))
                                <span>{{ $customer->MessengerAccount }}</span>
                            @else
                                <span class="empty-val">No Messenger account on file</span>
                            @endif
                        </div>
                    </div>

                </div>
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