<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $payment->PaymentID }} — Renzian's Handcraft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #e8e8e8;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px 16px 48px;
            min-height: 100vh;
        }

        /* ── Action Bar (hidden on print) ── */
        .action-bar {
            width: 100%;
            max-width: 360px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .btn-back {
            display: inline-flex; align-items: center; gap: 6px;
            background: #fff; color: #333;
            border: 1px solid #ccc;
            padding: 6px 14px; border-radius: 6px;
            font-size: 13px; font-weight: 600;
            text-decoration: none; cursor: pointer;
            font-family: Arial, sans-serif;
        }
        .btn-back:hover { background: #f5f5f5; }
        .btn-print {
            display: inline-flex; align-items: center; gap: 6px;
            background: #333; color: #fff;
            border: none; padding: 6px 16px;
            border-radius: 6px; font-size: 13px;
            font-weight: 600; cursor: pointer;
            font-family: Arial, sans-serif;
        }
        .btn-print:hover { background: #555; }

        /* ── Receipt Paper ── */
        .receipt {
            background: #fff;
            width: 100%;
            max-width: 360px;
            padding: 28px 28px 24px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            color: #111;
            line-height: 1.6;
        }

        /* ── Header ── */
        .r-header {
            text-align: center;
            margin-bottom: 16px;
        }
        .r-header .shop-name {
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .r-header .shop-sub {
            font-size: 11px;
            color: #555;
            margin-top: 2px;
        }

        /* ── Dividers ── */
        .divider-solid {
            border: none;
            border-top: 1px solid #333;
            margin: 10px 0;
        }
        .divider-dash {
            border: none;
            border-top: 1px dashed #aaa;
            margin: 10px 0;
        }
        .divider-equal {
            text-align: center;
            color: #aaa;
            font-size: 11px;
            margin: 6px 0;
            letter-spacing: 2px;
        }

        /* ── Meta rows ── */
        .meta { margin-bottom: 2px; font-size: 12px; color: #333; }

        /* ── Two-col row ── */
        .r-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            font-size: 12.5px;
            padding: 1px 0;
        }
        .r-row .r-lbl { color: #444; flex-shrink: 0; }
        .r-row .r-val { text-align: right; font-weight: 600; }

        /* ── Items ── */
        .item-block { margin: 4px 0; }
        .item-name { font-weight: 600; font-size: 12.5px; }
        .item-line {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #444;
            padding-left: 4px;
        }

        /* ── Totals ── */
        .total-line {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            padding: 1px 0;
        }
        .total-line.grand {
            font-size: 14px;
            font-weight: 700;
            padding-top: 4px;
        }

        /* ── Status ── */
        .r-status {
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 4px 0;
        }
        .r-status.paid    { color: #1a7a3a; }
        .r-status.partial { color: #b45309; }

        /* ── Footer ── */
        .r-footer {
            text-align: center;
            font-size: 11.5px;
            color: #555;
            margin-top: 6px;
            line-height: 1.8;
        }
        .r-footer .thank {
            font-weight: 700;
            font-size: 12px;
            color: #111;
        }

        /* ── Print ── */
        @media print {
            body { background: #fff; padding: 0; }
            .action-bar { display: none !important; }
            .receipt { max-width: 100%; padding: 0; }
            @page { margin: 10mm; }
        }
    </style>
</head>
<body>

@php
    $order       = $payment->order;
    $customer    = $order->customer;
    $delivery    = $order->delivery ?? null;
    $deliveryFee = ($delivery && $delivery->DeliveryType === 'door-to-door')
                    ? (float) $delivery->DeliveryFee : 0;

    // VAT computation (Philippine 12%)
    // TotalAmount is assumed VAT-inclusive; extract VAT-exclusive base and VAT
    $vatInclusive = (float) $order->TotalAmount;
    $vatRate      = 0.12;
    $vatExclusive = $vatInclusive / (1 + $vatRate);   // VATable sales (ex-VAT)
    $vatAmount    = $vatInclusive - $vatExclusive;     // 12% VAT portion

    $subtotal    = $vatInclusive;                      // subtotal shown = VAT-inclusive product total
    $due         = $subtotal + $deliveryFee;
    $paid        = (float) ($payment->AmountPaid ?? 0);
    $tendered    = (float) ($payment->AmountTendered ?? 0);
    $change      = $tendered > 0 ? ($tendered - $paid) : 0;
    $isPaid      = $payment->PaymentStatus === 'Paid';
    $isPartial   = $payment->PaymentStatus === 'Partial';
    $itemCount   = $order->details->sum('Quantity');
@endphp

{{-- Action Bar --}}
<div class="action-bar">
    <a href="{{ url()->previous() }}" class="btn-back">
        <i class="fa-solid fa-arrow-left fa-sm"></i> Back
    </a>
    <button class="btn-print" onclick="window.print()">
        <i class="fa-solid fa-print fa-sm"></i> Print
    </button>
</div>

{{-- Receipt --}}
<div class="receipt">

    {{-- Header --}}
    <div class="r-header">
        <div class="shop-name">Renzian's Handcraft</div>
        <div class="shop-sub">Official Payment Receipt</div>
    </div>

    <hr class="divider-solid">

    {{-- Meta --}}
    <div class="meta">Receipt # : <strong>#{{ $payment->PaymentID }}</strong></div>
    <div class="meta">Order #   : <strong>#{{ $order->OrderID }}</strong></div>
    <div class="meta">Date      : {{ $payment->PaymentDate
        ? \Carbon\Carbon::parse($payment->PaymentDate)->format('m/d/Y g:i A')
        : \Carbon\Carbon::now()->format('m/d/Y g:i A') }}</div>

    <hr class="divider-dash">

    {{-- Customer --}}
    <div class="r-row">
        <span class="r-lbl">Customer</span>
        <span class="r-val">{{ $customer->Name ?? 'N/A' }}</span>
    </div>
    <div class="r-row">
        <span class="r-lbl">Contact</span>
        <span class="r-val">{{ $customer->ContactNumber ?? '—' }}</span>
    </div>
    @if($customer->Address)
    <div class="r-row">
        <span class="r-lbl">Address</span>
        <span class="r-val" style="max-width:55%;word-break:break-word;">{{ $customer->Address }}</span>
    </div>
    @endif
    @if($delivery)
    <div class="r-row">
        <span class="r-lbl">Delivery</span>
        <span class="r-val">Door-to-Door</span>
    </div>
    @endif

    <hr class="divider-dash">

    {{-- Items --}}
    @foreach($order->details as $detail)
    <div class="item-block">
        <div class="item-name">{{ $detail->product->ProductName ?? 'N/A' }}</div>
        <div class="item-line">
            <span>{{ $detail->Quantity }} x ₱{{ number_format($detail->UnitPrice, 2) }}</span>
            <span>₱{{ number_format($detail->UnitPrice * $detail->Quantity, 2) }}</span>
        </div>
    </div>
    @endforeach

    <hr class="divider-dash">

    {{-- Totals ── --}}
    <div class="total-line">
        <span>VATable Sales</span>
        <span>₱{{ number_format($vatExclusive, 2) }}</span>
    </div>
    <div class="total-line">
        <span>VAT (12%)</span>
        <span>₱{{ number_format($vatAmount, 2) }}</span>
    </div>
    <div class="total-line">
        <span>Subtotal (VAT-incl.)</span>
        <span>₱{{ number_format($subtotal, 2) }}</span>
    </div>
    @if($deliveryFee > 0)
    <div class="total-line">
        <span>Delivery Fee</span>
        <span>₱{{ number_format($deliveryFee, 2) }}</span>
    </div>
    @endif

    <div class="divider-equal">================</div>

    <div class="total-line grand">
        <span>TOTAL</span>
        <span>₱{{ number_format($due, 2) }}</span>
    </div>

    <hr class="divider-dash">

    {{-- Payment Details --}}
    <div class="r-row">
        <span class="r-lbl">Method</span>
        <span class="r-val">{{ $payment->PaymentMethod ?? '—' }}</span>
    </div>
    @if($payment->ReferenceNumber)
    <div class="r-row">
        <span class="r-lbl">Reference #</span>
        <span class="r-val">{{ $payment->ReferenceNumber }}</span>
    </div>
    @endif
    @if($tendered > 0)
    <div class="r-row">
        <span class="r-lbl">Tendered</span>
        <span class="r-val">₱{{ number_format($tendered, 2) }}</span>
    </div>
    @endif
    <div class="r-row">
        <span class="r-lbl">Amount Paid</span>
        <span class="r-val">₱{{ number_format($paid, 2) }}</span>
    </div>
    @if($isPartial)
    <div class="r-row">
        <span class="r-lbl">Balance Due</span>
        <span class="r-val">₱{{ number_format($due - $paid, 2) }}</span>
    </div>
    @endif
    @if($tendered > 0 && $change >= 0)
    <div class="r-row">
        <span class="r-lbl">Change</span>
        <span class="r-val">₱{{ number_format($change, 2) }}</span>
    </div>
    @endif

    <hr class="divider-dash">

    <div style="font-size:12px;">TOTAL NUMBER OF ITEMS : {{ $itemCount }}</div>

    <hr class="divider-solid">

    {{-- Status --}}
    @if($isPaid)
        <div class="r-status paid">*** FULLY PAID ***</div>
    @elseif($isPartial)
        <div class="r-status partial">*** PARTIAL PAYMENT ***</div>
    @endif

    {{-- Footer --}}
    <div class="r-footer">
        <div class="thank">Thank you for your purchase!</div>
        <div>This is your official receipt.</div>
        <div>Renzian's Handcraft</div>
    </div>

</div>

</body>
</html>