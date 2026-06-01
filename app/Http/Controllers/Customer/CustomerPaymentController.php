<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerPaymentController extends Controller
{
    public function index()
    {
        $userID = Auth::user()->UserID;

        $payments = Payment::whereHas('order', function ($q) use ($userID) {
                $q->where('CustomerID', $userID);
            })
            ->with('order')
            ->orderBy('PaymentID', 'desc')
            ->get();

        $unpaidOrders = Order::where('CustomerID', $userID)
    ->whereNotIn('Status', ['Cancelled'])
    ->whereHas('payment', function ($q) {
        $q->whereIn('PaymentStatus', ['Unpaid', 'Partial']);
    })
    ->with(['payment', 'delivery'])
    ->get();

        return view('customer.payments.index', compact('payments', 'unpaidOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'         => 'required|exists:orders,OrderID',
            'method'           => 'required|in:GCash,Bank Transfer,Cash',
            'reference_number' => 'nullable|string|max:100',
            'amount_paid'      => 'required|numeric|min:1',
        ]);

        $order       = Order::with('delivery')->findOrFail($request->order_id);
        $payment     = Payment::where('OrderID', $request->order_id)->first();

        $deliveryFee = ($order->delivery && $order->delivery->DeliveryType === 'door-to-door')
                        ? (float) $order->delivery->DeliveryFee : 0;
        $amountDue   = (float) $order->TotalAmount + $deliveryFee;
        $amountPaid  = (float) $request->amount_paid;

        if ($payment) {
            $payment->update([
                'PaymentMethod'   => $request->method,
                'PaymentDate'     => now()->toDateString(),
                'Amount'          => $amountDue,
                'AmountDue'       => $amountDue,
                'AmountPaid'      => $amountPaid,
                'ReferenceNumber' => $request->reference_number,
                'PaymentStatus'   => 'Pending Verification',
            ]);
        } else {
            Payment::create([
                'OrderID'         => $request->order_id,
                'PaymentDate'     => now()->toDateString(),
                'Amount'          => $amountDue,
                'AmountDue'       => $amountDue,
                'AmountPaid'      => $amountPaid,
                'PaymentMethod'   => $request->method,
                'ReferenceNumber' => $request->reference_number,
                'PaymentStatus'   => 'Pending Verification',
            ]);
        }

        return redirect()->route('customer.payments.index')
            ->with('success', 'Payment submitted! Please wait for admin confirmation.');
    }

    public function receipt($id)
    {
        $payment = Payment::with(['order.customer', 'order.details.product', 'order.delivery'])
            ->whereHas('order', function ($q) {
                $q->where('CustomerID', Auth::user()->UserID);
            })
            ->findOrFail($id);

        return view('customer.payments.receipt', compact('payment'));
    }
}