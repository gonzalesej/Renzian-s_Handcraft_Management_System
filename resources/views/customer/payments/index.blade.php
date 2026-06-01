<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Payments — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #5d1c2a;
            --brand-light: #f5e6ea;
        }

body { background: #f5f5f5; font-family: 'DM Sans', sans-serif; }
        /* SIDEBAR */
        .sidebar {
            width: 220px; background: #fff;
            border-right: 1px solid #e5e7eb;
            position: fixed; top: 0; left: 0;
            height: 100vh; display: flex;
            flex-direction: column; z-index: 1050;
            transition: transform .25s ease; overflow-y: auto;
        }
        .sidebar-brand { padding: 16px; border-bottom: 1px solid #e5e7eb; text-align: center; }
        .sidebar-brand img { width: 100%; height: 120px; object-fit: contain; display: block; }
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
        .sidebar-footer { padding: 16px; border-top: 1px solid #e5e7eb; margin-top: auto; }
        .sidebar-footer button {
            background: none; border: none; color: var(--brand);
            cursor: pointer; font-size: 13px; font-weight: 500;
            display: flex; align-items: center; gap: 8px;
        }

        /* OVERLAY */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.45); z-index: 1049;
        }
        .sidebar-overlay.active { display: block; }

        /* MAIN */
        .main-wrapper { margin-left: 220px; min-height: 100vh; display: flex; flex-direction: column; }

        /* TOPBAR */
        .topbar {
            background: #fff; border-bottom: 1px solid #e5e7eb;
            padding: 14px 20px; display: flex;
            justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar h1 { font-size: 17px; color: #1a1a1a; font-weight: 700; margin: 0; }
        .topbar p  { font-size: 12px; color: #888; margin: 0; }
        .btn-menu {
            display: none; background: none; border: none;
            color: var(--brand); font-size: 20px;
            cursor: pointer; padding: 0; margin-right: 10px;
        }
        .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--brand); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px; flex-shrink: 0;
        }

        /* CARDS */
        .content-card {
            background: #fff; border-radius: 10px;
            padding: 20px; box-shadow: 0 1px 4px rgba(0,0,0,.06);
            margin-bottom: 20px;
        }
        .card-header-row {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 16px; padding-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
        }
        .card-header-row h3 { font-size: 15px; font-weight: 700; color: #1a1a1a; margin: 0; }

        /* PAYMENT INFO */
        .balance-bar {
            background: #fff3cd; border: 1px solid #fde68a;
            border-radius: 8px; padding: 12px 16px;
            margin-bottom: 14px; display: flex;
            justify-content: space-between; align-items: center;
        }
        .balance-bar .label  { font-size: 12px; color: #854d0e; font-weight: 600; }
        .balance-bar .amount { font-size: 18px; font-weight: 800; color: #854d0e; }

        .payment-info-box {
            background: #f9f9f9; border: 1px solid #e5e7eb;
            border-radius: 8px; padding: 14px 16px;
            margin-bottom: 14px; font-size: 13px;
        }
        .payment-info-row { display: flex; justify-content: space-between; padding: 4px 0; }
        .payment-info-row span:first-child { color: #777; }
        .payment-info-row span:last-child  { font-weight: 700; color: #1a1a1a; }

        .account-box {
            background: #fdf4f6; border: 1px solid #f5c6ce;
            border-radius: 8px; padding: 14px 16px;
            margin-bottom: 14px; font-size: 13px;
        }
        .account-box .title { font-weight: 700; color: var(--brand); margin-bottom: 8px; font-size: 12px; text-transform: uppercase; }
        .account-box .detail { display: flex; justify-content: space-between; padding: 3px 0; }
        .account-box .detail span:first-child { color: #777; }
        .account-box .detail span:last-child  { font-weight: 700; color: #1a1a1a; }

        /* METHOD BUTTONS */
        .method-btn {
    border: 2px solid #e5e7eb; border-radius: 8px;
    padding: 8px 12px; text-align: center; cursor: pointer;
    font-size: 13px; font-weight: 600; color: #555;
    transition: all .15s; height: auto;
}
        .method-btn:hover   { border-color: var(--brand); color: var(--brand); }
        .method-btn.selected { border-color: var(--brand); background: #fdf4f6; color: var(--brand); }
        .method-btn i { display: block; font-size: 16px; margin-bottom: 4px; }

        /* FORM */
        .form-label { font-size: 12px; font-weight: 600; color: #555; margin-bottom: 5px; }
        .form-control, .form-select {
            padding: 8px 12px; border: 1px solid #e5e7eb;
            border-radius: 6px; font-size: 13px;
        }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: none; }

        .btn-submit {
            background: var(--brand); color: #fff;
            padding: 9px 20px; border: none; border-radius: 6px;
            font-size: 13px; font-weight: 600; cursor: pointer;
            display: inline-flex; align-items: center; gap: 6px;
            width: 100%; justify-content: center;
        }
        .btn-submit:hover { background: #7a2438; }

        /* WARNING BANNER */
        .warning-banner {
            background: #fff3cd; border: 1px solid #fde68a;
            border-radius: 8px; padding: 10px 14px;
            margin-bottom: 16px; font-size: 13px;
            color: #854d0e; font-weight: 600;
            display: flex; align-items: center; gap: 8px;
        }

        /* TABLE */
        .pay-table thead th {
            background: #f9f9f9; padding: 10px 14px;
            font-size: 11px; color: #888;
            text-transform: uppercase; font-weight: 700;
            border-bottom: 1px solid #e5e7eb;
        }
        .pay-table tbody td {
            padding: 12px 14px; border-bottom: 1px solid #f0f0f0;
            color: #1a1a1a; vertical-align: middle; font-size: 13px;
        }
        .pay-table tbody tr:hover { background: #fafafa; }

        /* BADGES */
        .badge-paid                 { color: #065f46; font-weight: 700; background: none !important; }
        .badge-partial              { color: #854d0e; font-weight: 700; background: none !important; }
        .badge-unpaid               { color: #991b1b; font-weight: 700; background: none !important; }
        .badge-pending-verification { color: #1e40af; font-weight: 700; background: none !important; }

        .divider { border: none; border-top: 1px solid #e5e7eb; margin: 6px 0; }

        /* Receipt link */
        .receipt-link {
            color: var(--brand); font-weight: 600; font-size: 12px;
            text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
        }
        .receipt-link:hover { text-decoration: underline; }

        /* MOBILE PAYMENT HISTORY CARDS */
        .pay-card {
            background: #fff; border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
            padding: 14px 16px; margin-bottom: 12px;
        }
        .pay-card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
        .pay-card-id  { font-weight: 700; font-size: 14px; color: #1a1a1a; }
        .pay-card-row {
            display: flex; justify-content: space-between;
            padding: 6px 0; border-bottom: 1px solid #f3f3f3; font-size: 13px;
        }
        .pay-card-row:last-child { border-bottom: none; }
        .pay-card-lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #aaa; white-space: nowrap; margin-right: 10px; }
        .pay-card-val { color: #333; text-align: right; }

        .empty { text-align: center; padding: 32px; color: #aaa; font-size: 13px; }

        /* BREAKPOINTS */
        @media (max-width: 991.98px) {
            .sidebar       { transform: translateX(-100%); }
            .sidebar.open  { transform: translateX(0); }
            .main-wrapper  { margin-left: 0; }
            .btn-menu      { display: inline-block; }
            .desktop-table { display: none !important; }
            .mobile-cards  { display: block !important; }
        }
        @media (min-width: 992px) {
            .desktop-table { display: block !important; }
            .mobile-cards  { display: none !important; }
        }
    </style>
</head>
<body>

<!-- Overlay -->
<div class="sidebar-overlay" id="overlay"></div>

<!-- Sidebar -->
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
        <a href="/customer/payments"   class="menu-item active"><i class="fa-solid fa-credit-card"></i> My Payments</a>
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
<div class="main-wrapper" id="mainWrapper">

    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center">
            <button class="btn-menu" id="menuBtn" aria-label="Toggle menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div>
                <h1>My Payments</h1>
                <p>View and manage your payment history</p>
            </div>
        </div>
        <div class="avatar">{{ strtoupper(substr(auth()->user()->UserName, 0, 1)) }}</div>
    </div>

    <!-- Content -->
    <div class="p-3 p-md-4">

        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        {{-- Orders Awaiting Payment --}}
        @if($unpaidOrders->count())
        @foreach($unpaidOrders as $order)
        <div class="warning-banner">
            <i class="fa-solid fa-triangle-exclamation"></i>
            You have {{ $unpaidOrders->count() }} order(s) waiting for payment.
        </div>

        @php
            $existingPayment = $order->payment;
            $deliveryFee     = ($order->delivery && $order->delivery->DeliveryType === 'door-to-door')
                                ? (float) $order->delivery->DeliveryFee : 0;
            $amountDue       = (float) $order->TotalAmount + $deliveryFee;
            $amountPaid      = (float) ($existingPayment->AmountPaid ?? 0);
            $remaining       = $amountDue - $amountPaid;
        @endphp
        <div class="content-card">
            <div class="card-header-row">
                <i class="fa-solid fa-file-invoice-dollar" style="color:var(--brand);"></i>
                <h3>Order #{{ $order->OrderID }} — Submit Payment</h3>
            </div>

            <div class="balance-bar">
                <div class="label">Remaining Balance</div>
                <div class="amount">₱{{ number_format($remaining, 2) }}</div>
            </div>

            <div class="payment-info-box">
                <div class="payment-info-row">
                    <span>Order Total</span>
                    <span>₱{{ number_format($order->TotalAmount, 2) }}</span>
                </div>
                @if($deliveryFee > 0)
                <div class="payment-info-row">
                    <span>Delivery Fee</span>
                    <span>₱{{ number_format($deliveryFee, 2) }}</span>
                </div>
                @endif
                <hr class="divider">
                <div class="payment-info-row">
                    <span><strong>Total Amount Due</strong></span>
                    <span><strong>₱{{ number_format($amountDue, 2) }}</strong></span>
                </div>
                <div class="payment-info-row">
                    <span>Already Paid</span>
                    <span style="color:#059669;">₱{{ number_format($amountPaid, 2) }}</span>
                </div>
                <div class="payment-info-row">
                    <span>Balance Due</span>
                    <span style="color:#dc2626;">₱{{ number_format($remaining, 2) }}</span>
                </div>
            </div>

            <form action="{{ route('customer.payments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->OrderID }}">

                <div class="mb-3">
                    <label class="form-label">Payment Method</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="method-btn" id="btn-gcash-{{ $order->OrderID }}"
                                onclick="selectMethod('gcash', {{ $order->OrderID }})">
                                <i class="fa-solid fa-mobile-screen-button" style="color:#0070FF;"></i>
                                GCash
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="method-btn" id="btn-bank-{{ $order->OrderID }}"
                                onclick="selectMethod('bank', {{ $order->OrderID }})">
                                <i class="fa-solid fa-building-columns" style="color:var(--brand);"></i>
                                Bank Transfer
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="method" id="method-{{ $order->OrderID }}" required>
                </div>

                {{-- GCash details --}}
                <div id="gcash-details-{{ $order->OrderID }}" class="account-box" style="display:none;">
                    <div class="title"><i class="fa-solid fa-mobile-screen-button"></i> GCash Details</div>
                    <div class="detail"><span>Name</span><span>Renzian's Handcraft</span></div>
                    <div class="detail"><span>GCash Number</span><span>0912-345-6789</span></div>
                </div>

                {{-- Bank details --}}
                <div id="bank-details-{{ $order->OrderID }}" class="account-box" style="display:none;">
                    <div class="title"><i class="fa-solid fa-building-columns"></i> Bank Transfer Details</div>
                    <div class="detail"><span>Bank</span><span>BDO</span></div>
                    <div class="detail"><span>Account Name</span><span>Renzian's Handcraft</span></div>
                    <div class="detail"><span>Account Number</span><span>1234-5678-9012</span></div>
                </div>

                <div class="row g-2 mb-3" id="ref-row-{{ $order->OrderID }}">
                    <div class="col-12 col-sm-6">
                        <label class="form-label">Reference Number <span style="color:#aaa;font-weight:400;">(if applicable)</span></label>
                        <input type="text" name="reference_number" class="form-control" placeholder="e.g. 1234567890">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label">Amount You Are Sending (₱)</label>
                        <input type="number" name="amount_paid" class="form-control" min="1" step="0.01"
                            placeholder="{{ number_format($remaining, 2) }}" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-paper-plane"></i> Submit Payment
                </button>
            </form>
        </div>
        @endforeach
        @endif

        {{-- Payment History --}}
        <div class="content-card">
            <div class="card-header-row">
                <i class="fa-solid fa-clock-rotate-left" style="color:var(--brand);"></i>
                <h3>Payment History</h3>
            </div>

            @if($payments->count())

                {{-- DESKTOP TABLE --}}
                <div class="desktop-table">
                    <div class="table-responsive">
                        <table class="table pay-table mb-0">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Amount Due</th>
                                    <th>Amount Paid</th>
                                    <th>Method</th>
                                    <th>Ref #</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                @php
                                    $statusClass = match($payment->PaymentStatus) {
                                        'Paid'                 => 'badge-paid',
                                        'Partial'              => 'badge-partial',
                                        'Pending Verification' => 'badge-pending-verification',
                                        default                => 'badge-unpaid',
                                    };
                                @endphp
                                <tr>
                                    <td><strong>#{{ $payment->OrderID }}</strong></td>
                                    <td>₱{{ number_format($payment->AmountDue ?? $payment->Amount, 2) }}</td>
                                    <td>₱{{ number_format($payment->AmountPaid ?? 0, 2) }}</td>
                                    <td>{{ $payment->PaymentMethod ?? '—' }}</td>
                                    <td style="font-size:12px;color:#555;">{{ $payment->ReferenceNumber ?? '—' }}</td>
                                    <td>{{ $payment->PaymentDate ? \Carbon\Carbon::parse($payment->PaymentDate)->format('M d, Y') : '—' }}</td>
                                    <td><span class="badge {{ $statusClass }}">{{ $payment->PaymentStatus }}</span></td>
                                    <td>
                                        @if(in_array($payment->PaymentStatus, ['Paid', 'Partial']))
                                            <a href="/customer/payments/{{ $payment->PaymentID }}/receipt"
                                               target="_blank" class="receipt-link">
                                                <i class="fa-solid fa-print"></i> Receipt
                                            </a>
                                        @else
                                            <span style="color:#ccc;font-size:12px;">—</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- MOBILE CARDS --}}
                <div class="mobile-cards" style="display:none;">
                    @foreach($payments as $payment)
                    @php
                        $statusClass = match($payment->PaymentStatus) {
                            'Paid'                 => 'badge-paid',
                            'Partial'              => 'badge-partial',
                            'Pending Verification' => 'badge-pending-verification',
                            default                => 'badge-unpaid',
                        };
                    @endphp
                    <div class="pay-card">
                        <div class="pay-card-top">
                            <div class="pay-card-id">Order #{{ $payment->OrderID }}</div>
                            <span class="badge {{ $statusClass }}">{{ $payment->PaymentStatus }}</span>
                        </div>
                        <div class="pay-card-row">
                            <span class="pay-card-lbl">Amount Due</span>
                            <span class="pay-card-val">₱{{ number_format($payment->AmountDue ?? $payment->Amount, 2) }}</span>
                        </div>
                        <div class="pay-card-row">
                            <span class="pay-card-lbl">Amount Paid</span>
                            <span class="pay-card-val">₱{{ number_format($payment->AmountPaid ?? 0, 2) }}</span>
                        </div>
                        <div class="pay-card-row">
                            <span class="pay-card-lbl">Method</span>
                            <span class="pay-card-val">{{ $payment->PaymentMethod ?? '—' }}</span>
                        </div>
                        <div class="pay-card-row">
                            <span class="pay-card-lbl">Ref #</span>
                            <span class="pay-card-val">{{ $payment->ReferenceNumber ?? '—' }}</span>
                        </div>
                        <div class="pay-card-row">
                            <span class="pay-card-lbl">Date</span>
                            <span class="pay-card-val">
                                {{ $payment->PaymentDate ? \Carbon\Carbon::parse($payment->PaymentDate)->format('M d, Y') : '—' }}
                            </span>
                        </div>
                        @if(in_array($payment->PaymentStatus, ['Paid', 'Partial']))
                        <div class="pay-card-row">
                            <span class="pay-card-lbl">Receipt</span>
                            <span class="pay-card-val">
                                <a href="/customer/payments/{{ $payment->PaymentID }}/receipt"
                                   target="_blank" class="receipt-link">
                                    <i class="fa-solid fa-print"></i> View Receipt
                                </a>
                            </span>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>

            @else
                <div class="empty">No payment history yet.</div>
            @endif
        </div>

    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    function openSidebar()  { sidebar.classList.add('open');    overlay.classList.add('active'); }
    function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); }

    menuBtn.addEventListener('click', () =>
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar()
    );
    overlay.addEventListener('click', closeSidebar);

    function selectMethod(type, orderId) {
        ['gcash', 'bank'].forEach(t => {
            document.getElementById('btn-' + t + '-' + orderId).classList.remove('selected');
            document.getElementById(t + '-details-' + orderId).style.display = 'none';
        });

        document.getElementById('btn-' + type + '-' + orderId).classList.add('selected');
        document.getElementById(type + '-details-' + orderId).style.display = 'block';

        const methodMap = { gcash: 'GCash', bank: 'Bank Transfer' };
        document.getElementById('method-' + orderId).value = methodMap[type];
    }
</script>
</body>
</html>