<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #{{ $order->OrderID }} — Renzian's Handcraft</title>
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
            --sidebar-w:    230px;
            --radius:       10px;
            --shadow:       0 1px 6px rgba(0,0,0,0.07);
            --shadow-md:    0 4px 16px rgba(0,0,0,0.10);
        }

        *, *::before, *::after { box-sizing: border-box; }
        body { background: #f4f2f0; font-family: 'DM Sans', sans-serif; color: #1e1e1e; margin: 0; }

        .sidebar {
            width: var(--sidebar-w); background: #fff; border-right: 1px solid #ede8e5;
            box-shadow: 1px 0 8px rgba(0,0,0,0.04); position: fixed; top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column; overflow-y: auto; z-index: 1040; transition: transform .3s ease;
        }
        .sidebar-brand { padding: 18px 16px 14px; border-bottom: 1px solid #f0ece9; text-align: center; }
        .sidebar-brand img { width: 100%; height: 120px; object-fit: contain; display: block; }
        .sidebar-brand-name { font-family: 'Playfair Display', serif; color: var(--brand); font-size: 13px; letter-spacing: .5px; margin-top: 8px; }
        .sidebar-menu { padding: 10px 0; flex: 1; }
        .menu-label { font-size: 9px; color: #b0a8a4; font-weight: 700; padding: 10px 18px 4px; text-transform: uppercase; letter-spacing: 1px; }
        .menu-item { display: flex; align-items: center; gap: 10px; padding: 9px 18px; color: var(--brand); text-decoration: none; font-size: 13px; font-weight: 500; transition: all .18s; margin: 1px 0; }
        .menu-item:hover { background: var(--brand-light); color: var(--brand); }
        .menu-item.active { background: var(--brand-light); color: var(--brand); font-weight: 700; border-left: 3px solid var(--brand); padding-left: 15px; }
        .menu-item i { width: 17px; text-align: center; font-size: 13px; color: var(--brand); }
        .sidebar-footer { padding: 14px 18px; border-top: 1px solid #f0ece9; }
        .sidebar-footer button { background: none; border: none; color: var(--brand); cursor: pointer; font-size: 13px; font-weight: 500; display: flex; align-items: center; gap: 8px; transition: opacity .15s; opacity: .75; }
        .sidebar-footer button:hover { opacity: 1; }
        @media (max-width: 767.98px) { .sidebar { transform: translateX(-100%); } .sidebar.show { transform: translateX(0); } }

        .main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        @media (max-width: 767.98px) { .main { margin-left: 0; } }

        .topbar { background: #fff; border-bottom: 1px solid #e8e3e0; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
        .topbar-title { font-size: 16px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .topbar-sub { font-size: 12px; color: #999; margin: 0; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--brand); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; flex-shrink: 0; }
        .hamburger { display: none; background: none; border: none; color: var(--brand); font-size: 20px; margin-right: 10px; }
        @media (max-width: 767.98px) { .hamburger { display: inline-flex; } }

        .page-body { padding: 24px; flex: 1; }
        @media (max-width: 575.98px) { .page-body { padding: 14px; } }

        .info-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
        .info-card-header { padding: 14px 20px; border-bottom: 1px solid #f0ece9; display: flex; align-items: center; gap: 8px; }
        .info-card-header h4 { font-size: 14px; font-weight: 700; color: #1a1a1a; margin: 0; }
        .info-card-icon { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; }
        .info-card-body { padding: 18px 20px; }

        .info-label { font-size: 11px; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; display: block; margin-bottom: 4px; }
        .info-val   { font-size: 14px; color: #1a1a1a; font-weight: 500; display: block; }

        .badge-status { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 20px; white-space: nowrap; }
        .bs-pending     { background: none; color: #92400e; }
        .bs-inprogress  { background: none; color: #1e40af; }
        .bs-completed   { background: none; color: #065f46; }
        .bs-cancelled   { background: none; color: #991b1b; }

        .badge-payment { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 20px; }
        .bp-paid    { background: none; color: #065f46; }
        .bp-unpaid  { background: none; color: #991b1b; }
        .bp-partial { background: none; color: #92400e; }

        .badge-method { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 20px; }
        .bm-delivery { background: none; color: #6d28d9; }
        .bm-pickup   { background: none; color: #166534; }
        .bm-none     { background: none; color: #888; }

        .workflow-steps { display: flex; align-items: center; gap: 0; padding: 18px 20px; overflow-x: auto; }
        .step-dot { width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; flex-shrink: 0; border: 2px solid transparent; transition: all .2s; }
        .step-dot.done    { background: var(--brand); color: #fff; border-color: var(--brand); }
        .step-dot.current { background: #fff; color: var(--brand); border-color: var(--brand); box-shadow: 0 0 0 4px var(--brand-light); }
        .step-dot.future  { background: #f0ece9; color: #bbb; border-color: #e0dbd8; }
        .step-label { font-size: 10px; font-weight: 600; color: #888; text-align: center; margin-top: 5px; white-space: nowrap; }
        .step-label.active { color: var(--brand); }
        .step-connector { height: 2px; flex: 1; min-width: 20px; background: #e0dbd8; margin: 0 4px; }
        .step-connector.done { background: var(--brand); }
        .step-item { display: flex; flex-direction: column; align-items: center; min-width: 56px; }

        table { font-size: 13px; }
        th { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; border-bottom: 2px solid #f0ece9 !important; }
        td { vertical-align: middle; border-color: #f8f5f3; }
        .total-row td { font-weight: 700; color: #1a1a1a; background: #fafaf9; border-top: 2px solid #f0ece9 !important; }

        .btn-brand  { background: var(--brand); color: #fff; border: none; font-size: 13px; font-weight: 600; border-radius: 7px; padding: 7px 16px; transition: background .15s; }
        .btn-brand:hover { background: var(--brand-hover); color: #fff; }
        .btn-action { border: none; border-radius: 7px; font-size: 12px; font-weight: 600; padding: 6px 14px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: opacity .15s; }
        .btn-action:hover { opacity: .85; }
        .btn-preparing { background: #fef3c7; color: #92400e; }
        .btn-ready     { background: #dbeafe; color: #1e40af; }
        .btn-claimed   { background: #e0f2fe; color: #075985; }
        .btn-complete  { background: #d1fae5; color: #065f46; }
        .btn-cancel    { background: #fee2e2; color: #991b1b; }
        .btn-out       { background: #ede9fe; color: #5b21b6; }

        .method-card-pickup   { border-left: 4px solid #2563eb; }
        .method-card-delivery { border-left: 4px solid #7c3aed; }
        .pickup-field { background: #f8f7f6; border-radius: 8px; padding: 10px 14px; }
        .pickup-field .pf-label { font-size: 11px; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; margin-bottom: 3px; }
        .pickup-field .pf-val   { font-size: 14px; font-weight: 600; color: #1a1a1a; }

        .alert-success { background: #d1fae5; color: #065f46; border: none; border-radius: 8px; font-size: 13px; }
        .alert-danger  { background: #fee2e2; color: #991b1b; border: none; border-radius: 8px; font-size: 13px; }
        .alert-info    { background: #eff6ff; color: #1e40af; border: none; border-radius: 8px; font-size: 13px; }

        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 1039; }
        .sidebar-overlay.show { display: block; }

        .modal-header { border-bottom: 1px solid #f0ece9; padding: 14px 20px; }
        .modal-footer { border-top: 1px solid #f0ece9; padding: 10px 20px; }
        .modal-body   { padding: 16px 20px; }
        .modal-title  { font-size: 14px; font-weight: 700; }
        .form-label   { font-size: 12px; font-weight: 600; color: #555; margin-bottom: 4px; }
        .form-control, .form-select { font-size: 13px; height: 36px; padding: 6px 10px; border-radius: 7px; border-color: #e0dbd8; }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(107,39,55,0.1); }
        .form-control.textarea { height: auto; }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <a href="/admin/dashboard"><img src="/img/logo.jpg" alt="Renzian's Handcraft"></a>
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
            <button class="hamburger" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
            <div>
                <p class="topbar-title">Order #{{ $order->OrderID }}</p>
                <p class="topbar-sub">Order details &amp; management</p>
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

        <!-- Back button -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <a href="/admin/orders" class="btn btn-sm btn-secondary d-flex align-items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Back to Orders
            </a>
            @if($order->Status !== 'Completed' && $order->Status !== 'Cancelled')
            <div class="d-flex gap-2 flex-wrap">
                @if(!$order->FulfillmentMethod)
                <button class="btn btn-sm" style="background:#f0fdf4;color:#166534;border:none;font-weight:600;" onclick="openFulfillmentModal()">
                    <i class="fa-solid fa-truck me-1"></i> Set Fulfillment
                </button>
                @endif
                @if($order->FulfillmentMethod === 'store-pickup')
                <button class="btn btn-sm" style="background:#eff6ff;color:#1e40af;border:none;font-weight:600;" onclick="openPickupModal()">
                    <i class="fa-solid fa-calendar me-1"></i> Schedule Pickup
                </button>
                @endif
            </div>
            @endif
        </div>

        @php
            $statusClass = match($order->Status) {
                'In Progress' => 'bs-inprogress',
                'Completed'   => 'bs-completed',
                'Cancelled'   => 'bs-cancelled',
                default       => 'bs-pending',
            };
            $paymentStatus = $order->payment->PaymentStatus ?? 'Unpaid';
            $payClass = match($paymentStatus) {
                'Paid'    => 'bp-paid',
                'Partial' => 'bp-partial',
                default   => 'bp-unpaid',
            };
        @endphp

        <!-- Workflow Steps -->
        @php
            $isPickup   = $order->FulfillmentMethod === 'store-pickup';
            $isDelivery = $order->FulfillmentMethod === 'door-to-door';
            $pickupSteps   = ['Pending','In Progress','Ready for Pickup','Claimed','Completed'];
            $deliverySteps = ['Pending','In Progress','Out for Delivery','Delivered','Completed'];
            $workflowSteps = $isPickup ? $pickupSteps : ($isDelivery ? $deliverySteps : []);
            $currentIdx    = array_search($order->Status, $workflowSteps);
        @endphp

        @if(!empty($workflowSteps) && $order->Status !== 'Cancelled')
        <div class="info-card mb-3">
            <div class="info-card-header">
                <div class="info-card-icon" style="background:#fdf0f2;color:var(--brand);"><i class="fa-solid fa-route"></i></div>
                <h4>Order Progress</h4>
                <span class="ms-auto" style="font-size:12px;color:#888;">
                    @if($isPickup) Store Pickup Workflow @else Delivery Workflow @endif
                </span>
            </div>
            <div class="workflow-steps">
                @foreach($workflowSteps as $i => $step)
                    @php
                        $isDone    = $currentIdx !== false && $i < $currentIdx;
                        $isCurrent = $currentIdx !== false && $i === $currentIdx;
                        $isFuture  = $currentIdx === false || $i > $currentIdx;
                    @endphp
                    <div class="step-item">
                        <div class="step-dot {{ $isDone ? 'done' : ($isCurrent ? 'current' : 'future') }}">
                            @if($isDone)
                                <i class="fa-solid fa-check" style="font-size:11px;"></i>
                            @else
                                {{ $i + 1 }}
                            @endif
                        </div>
                        <div class="step-label {{ $isCurrent ? 'active' : ($isDone ? 'done-label' : '') }}" style="max-width:60px;">
                            {{ $step }}
                        </div>
                    </div>
                    @if(!$loop->last)
                        <div class="step-connector {{ $isDone ? 'done' : '' }}" style="margin-bottom:18px;"></div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        <div class="row g-3">
            <!-- LEFT COLUMN -->
            <div class="col-12 col-lg-8 d-flex flex-column gap-3">

                <!-- Order Information -->
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon" style="background:#fdf0f2;color:var(--brand);"><i class="fa-solid fa-clipboard-list"></i></div>
                        <h4>Order Information</h4>
                    </div>
                    <div class="info-card-body">
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <span class="info-label">Order ID</span>
                                <span class="info-val" style="color:var(--brand);font-weight:700;">#{{ $order->OrderID }}</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <span class="info-label">Order Date</span>
                                <span class="info-val">{{ \Carbon\Carbon::parse($order->OrderDate)->format('M d, Y') }}</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <span class="info-label">Status</span>
                                <span class="badge-status {{ $statusClass }}">{{ $order->Status }}</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <span class="info-label">Payment</span>
                                <span class="badge-payment {{ $payClass }}">{{ $paymentStatus }}</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <span class="info-label">Fulfillment</span><br>
                                @if($order->FulfillmentMethod === 'door-to-door')
                                    <span class="badge-method bm-delivery"><i class="fa-solid fa-truck"></i> Door-to-Door</span>
                                @elseif($order->FulfillmentMethod === 'store-pickup')
                                    <span class="badge-method bm-pickup"><i class="fa-solid fa-store"></i> Store Pickup</span>
                                @else
                                    <span class="badge-method bm-none"><i class="fa-solid fa-circle-question"></i> Not Set</span>
                                @endif
                            </div>
                            <div class="col-6 col-md-3">
                                <span class="info-label">Total Amount</span>
                                <span class="info-val" style="font-size:18px;color:var(--brand);font-weight:700;">₱{{ number_format($order->TotalAmount, 2) }}</span>
                            </div>
                            @if($order->Notes)
                            <div class="col-12">
                                <span class="info-label">Notes</span>
                                <span class="info-val" style="font-size:13px;color:#555;">{{ $order->Notes }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Ordered Items -->
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon" style="background:#fff7ed;color:#c2410c;"><i class="fa-solid fa-basket-shopping"></i></div>
                        <h4>Ordered Items</h4>
                        <span class="ms-auto" style="font-size:12px;color:#888;">{{ $order->details->count() }} item(s)</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="padding-left:20px;">#</th>
                                    <th>Product</th>
                                    <th class="d-none d-sm-table-cell">Unit Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->details as $i => $detail)
                                <tr>
                                    <td style="padding-left:20px;color:#888;">{{ $i + 1 }}</td>
                                    <td>
                                        <div style="font-weight:600;">{{ $detail->product->ProductName ?? 'N/A' }}</div>
                                        @if($detail->product->Description ?? null)
                                        <div style="font-size:11px;color:#aaa;">{{ Str::limit($detail->product->Description, 40) }}</div>
                                        @endif
                                    </td>
                                    <td class="d-none d-sm-table-cell">₱{{ number_format($detail->UnitPrice, 2) }}</td>
                                    <td><span style="font-weight:600;">{{ $detail->Quantity }}</span></td>
                                    <td style="font-weight:600;">₱{{ number_format($detail->UnitPrice * $detail->Quantity, 2) }}</td>
                                </tr>
                                @endforeach
                                <tr class="total-row">
                                    <td colspan="3" class="text-end d-none d-sm-table-cell" style="padding-right:20px;">Total Amount</td>
                                    <td colspan="2" class="d-table-cell d-sm-none">Total</td>
                                    <td style="font-size:15px;color:var(--brand);">₱{{ number_format($order->TotalAmount, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PICKUP INFORMATION -->
                @if($order->FulfillmentMethod === 'store-pickup')
                <div class="info-card method-card-pickup">
                    <div class="info-card-header">
                        <div class="info-card-icon" style="background:#eff6ff;color:#2563eb;"><i class="fa-solid fa-store"></i></div>
                        <h4>Pickup Information</h4>
                        <div class="ms-auto d-flex gap-2">
                            @if($order->Status === 'Pending')
                            <form method="POST" action="/admin/orders/{{ $order->OrderID }}/status">
                                @csrf
                                <input type="hidden" name="status" value="In Progress">
                                <button type="submit" class="btn-action btn-preparing"><i class="fa-solid fa-scissors"></i> Mark In Progress</button>
                            </form>
                            @elseif($order->Status === 'In Progress')
                            <form method="POST" action="/admin/orders/{{ $order->OrderID }}/status">
                                @csrf
                                <input type="hidden" name="status" value="Ready for Pickup">
                                <button type="submit" class="btn-action btn-ready"><i class="fa-solid fa-bell"></i> Ready for Pickup</button>
                            </form>
                            @elseif($order->Status === 'Ready for Pickup')
                            <form method="POST" action="/admin/orders/{{ $order->OrderID }}/status">
                                @csrf
                                <input type="hidden" name="status" value="Claimed">
                                <button type="submit" class="btn-action btn-claimed"><i class="fa-solid fa-hand-holding"></i> Mark Claimed</button>
                            </form>
                            @elseif($order->Status === 'Claimed')
                            <form method="POST" action="/admin/orders/{{ $order->OrderID }}/status">
                                @csrf
                                <input type="hidden" name="status" value="Completed">
                                <button type="submit" class="btn-action btn-complete"><i class="fa-solid fa-circle-check"></i> Complete Order</button>
                            </form>
                            @endif
                        </div>
                    </div>
                    <div class="info-card-body">
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <div class="pickup-field">
                                    <div class="pf-label">Pickup Date</div>
                                    <div class="pf-val">{{ $order->PickupDate ? \Carbon\Carbon::parse($order->PickupDate)->format('M d, Y') : '—' }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="pickup-field">
                                    <div class="pf-label">Pickup Time</div>
                                    <div class="pf-val">{{ $order->PickupTime ? \Carbon\Carbon::parse($order->PickupTime)->format('h:i A') : '—' }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="pickup-field">
                                    <div class="pf-label">Claimed Date</div>
                                    <div class="pf-val">{{ $order->ClaimedDate ? \Carbon\Carbon::parse($order->ClaimedDate)->format('M d, Y') : '—' }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="pickup-field">
                                    <div class="pf-label">Claimed By</div>
                                    <div class="pf-val">{{ $order->ClaimedBy ?? '—' }}</div>
                                </div>
                            </div>
                        </div>
                        @if(!$order->PickupDate)
                        <div class="alert alert-info mt-3 d-flex align-items-center gap-2" style="font-size:12px;">
                            <i class="fa-solid fa-circle-info"></i>
                            No pickup schedule set yet. Use the <strong>Schedule Pickup</strong> button above to set a date and time.
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                @if($order->FulfillmentMethod === 'door-to-door')
                <div class="info-card method-card-delivery">
                    <div class="info-card-header">
                        <div class="info-card-icon" style="background:#f5f3ff;color:#6d28d9;"><i class="fa-solid fa-truck"></i></div>
                        <h4>Delivery</h4>
                    </div>
                    <div class="info-card-body">
                        @if($order->delivery)
                       <div class="d-flex align-items-center gap-3">
    <i class="fa-solid fa-circle-check" style="color:#065f46;font-size:20px;"></i>
    <div>
        <div style="font-weight:600;font-size:14px;">Delivery record exists</div>
        <div style="font-size:12px;color:#888;">Manage delivery details in the Deliveries module.</div>
    </div>
</div>
                        @else
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-info" style="color:#1e40af;font-size:20px;"></i>
                            <div>
                                <div style="font-weight:600;font-size:14px;">No delivery record yet</div>
                                <div style="font-size:12px;color:#888;">A delivery record will be created automatically once the fulfillment method is confirmed.</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- No fulfillment set -->
                @if(!$order->FulfillmentMethod)
                <div class="info-card">
                    <div class="info-card-body text-center py-4">
                        <i class="fa-solid fa-truck-ramp-box text-muted" style="font-size:36px;opacity:.3;"></i>
                        <p style="font-size:13px;color:#aaa;margin-top:12px;margin-bottom:12px;">Fulfillment method has not been set for this order.</p>
                        <button class="btn btn-brand btn-sm" onclick="openFulfillmentModal()">
                            <i class="fa-solid fa-truck me-1"></i> Set Fulfillment Method
                        </button>
                    </div>
                </div>
                @endif

            </div><!-- /left col -->

            <!-- RIGHT COLUMN -->
            <div class="col-12 col-lg-4 d-flex flex-column gap-3">

                <!-- Customer Card -->
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon" style="background:#f0fdf4;color:#166534;"><i class="fa-solid fa-user"></i></div>
                        <h4>Customer</h4>
                    </div>
                    <div class="info-card-body d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:42px;height:42px;border-radius:50%;background:var(--brand);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:16px;flex-shrink:0;">
                                {{ strtoupper(substr($order->customer->Name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:700;font-size:14px;">{{ $order->customer->Name ?? 'N/A' }}</div>
                                <div style="font-size:12px;color:#888;">Customer</div>
                            </div>
                        </div>
                        <div>
                            <span class="info-label">Contact Number</span>
                            <span class="info-val" style="font-size:13px;">{{ $order->customer->ContactNumber ?? '—' }}</span>
                        </div>
                        <div>
                            <span class="info-label">Messenger / Social</span>
                            <span class="info-val" style="font-size:13px;">{{ $order->customer->MessengerAccount ?? '—' }}</span>
                        </div>
                        <div>
                            <span class="info-label">Address</span>
                            <span class="info-val" style="font-size:13px;">{{ $order->customer->Address ?? '—' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                @if($order->Status !== 'Completed' && $order->Status !== 'Cancelled')
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon" style="background:#fff7ed;color:#c2410c;"><i class="fa-solid fa-bolt"></i></div>
                        <h4>Quick Actions</h4>
                    </div>
                    <div class="info-card-body d-flex flex-column gap-2">
                        @if(!$order->FulfillmentMethod)
                        <button class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2"
                            style="background:#f0fdf4;color:#166534;border:none;font-weight:600;border-radius:7px;padding:7px 16px;"
                            onclick="openFulfillmentModal()">
                            <i class="fa-solid fa-truck"></i> Set Fulfillment Method
                        </button>
                        @endif
                       
                        <form method="POST" action="/admin/orders/{{ $order->OrderID }}/status" class="m-0">
                            @csrf
                            <input type="hidden" name="status" value="Cancelled">
                            <button type="submit" class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2"
                                style="background:#fee2e2;color:#991b1b;border:none;font-weight:600;border-radius:7px;padding:7px 16px;"
                                onclick="return confirm('Cancel this order?')">
                                <i class="fa-solid fa-circle-xmark"></i> Cancel Order
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Order Summary -->
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-icon" style="background:#fdf0f2;color:var(--brand);"><i class="fa-solid fa-receipt"></i></div>
                        <h4>Order Summary</h4>
                    </div>
                    <div class="info-card-body">
                        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #f0ece9;font-size:13px;">
                            <span style="color:#666;">Items Subtotal</span>
                            <span style="font-weight:600;">₱{{ number_format($order->TotalAmount, 2) }}</span>
                        </div>
                        @if($order->FulfillmentMethod === 'door-to-door' && $order->delivery)
                        <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid #f0ece9;font-size:13px;">
                            <span style="color:#666;">Delivery Fee</span>
                            <span style="font-weight:600;">₱{{ number_format($order->delivery?->DeliveryFee ?? 0, 2) }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between py-2 mt-1">
                            <span style="font-weight:700;font-size:14px;">Total</span>
                            <span style="font-weight:700;font-size:16px;color:var(--brand);">
                                ₱{{ number_format($order->TotalAmount + ($order->delivery?->DeliveryFee ?? 0), 2) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2" style="border-top:1px solid #f0ece9;margin-top:2px;">
                            <span style="font-size:12px;color:#888;">Payment Status</span>
                            <span class="badge-payment {{ $payClass }}">{{ $paymentStatus }}</span>
                        </div>
                    </div>
                </div>

            </div><!-- /right col -->
        </div>

    </div>
</div>

<!-- ── Fulfillment Method Modal ── -->
<div class="modal fade" id="fulfillmentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
        <div class="modal-content" style="border:none;border-radius:12px;box-shadow:0 8px 40px rgba(0,0,0,0.15);">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-truck me-2" style="color:var(--brand);"></i>Set Fulfillment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/admin/orders/{{ $order->OrderID }}">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="{{ $order->Status }}">
                <input type="hidden" name="payment_status" value="{{ $order->PaymentStatus ?? 'Unpaid' }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Fulfillment Method</label>
                        <select name="fulfillment_method" class="form-select" required>
                            <option value="">— Select Method —</option>
                            <option value="store-pickup" {{ $order->FulfillmentMethod === 'store-pickup' ? 'selected' : '' }}>🛍️ Store Pickup</option>
                            <option value="door-to-door" {{ $order->FulfillmentMethod === 'door-to-door' ? 'selected' : '' }}>🚚 Door-to-Door Delivery</option>
                        </select>
                    </div>
                    <div class="alert alert-info" style="font-size:12px;padding:10px 14px;">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        <strong>Door-to-Door</strong> orders will automatically appear in the <strong>Deliveries</strong> module.
                        <strong>Store Pickup</strong> orders are managed here only.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm">Save Method</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── Pickup Schedule Modal ── -->
@if($order->FulfillmentMethod === 'store-pickup')
<div class="modal fade" id="pickupModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content" style="border:none;border-radius:12px;box-shadow:0 8px 40px rgba(0,0,0,0.15);">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-calendar-alt me-2" style="color:#2563eb;"></i>Schedule Pickup</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/admin/orders/{{ $order->OrderID }}/pickup">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Pickup Date</label>
                            <input type="date" name="pickup_date" class="form-control" value="{{ $order->PickupDate ?? '' }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Pickup Time</label>
                            <input type="time" name="pickup_time" class="form-control" value="{{ $order->PickupTime ?? '' }}" required>
                        </div>
                        @if($order->Status === 'Claimed' || $order->Status === 'Completed')
                        <div class="col-6">
                            <label class="form-label">Claimed Date</label>
                            <input type="date" name="claimed_date" class="form-control" value="{{ $order->ClaimedDate ?? '' }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Claimed By</label>
                            <input type="text" name="claimed_by" class="form-control" placeholder="Name of person who claimed" value="{{ $order->ClaimedBy ?? '' }}">
                        </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm">Save Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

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

function openFulfillmentModal() { new bootstrap.Modal(document.getElementById('fulfillmentModal')).show(); }
function openPickupModal() {
    const el = document.getElementById('pickupModal');
    if (el) new bootstrap.Modal(el).show();
}
</script>
</body>
</html>