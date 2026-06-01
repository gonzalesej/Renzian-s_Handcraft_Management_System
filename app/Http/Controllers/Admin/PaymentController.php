<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Delivery;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', 'all');

        $payments = Payment::with(['order.customer'])
            ->where('is_archived', false)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('order.customer', function ($q2) use ($search) {
                    $q2->where('Name', 'like', "%$search%");
                })->orWhere('PaymentID', 'like', "%$search%");
            })
            ->when($status !== 'all', function ($q) use ($status) {
                $q->where('PaymentStatus', $status);
            })
            ->orderBy('PaymentID', 'desc')
            ->paginate(10);

        $status_counts = [
            'all'                  => Payment::where('is_archived', false)->count(),
            'Paid'                 => Payment::where('is_archived', false)->where('PaymentStatus', 'Paid')->count(),
            'Partial'              => Payment::where('is_archived', false)->where('PaymentStatus', 'Partial')->count(),
            'Unpaid'               => Payment::where('is_archived', false)->where('PaymentStatus', 'Unpaid')->count(),
            'Pending Verification' => Payment::where('is_archived', false)->where('PaymentStatus', 'Pending Verification')->count(),
        ];

        $filtered_total = Payment::where('is_archived', false)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('order.customer', function ($q2) use ($search) {
                    $q2->where('Name', 'like', "%$search%");
                })->orWhere('PaymentID', 'like', "%$search%");
            })
            ->when($status !== 'all', function ($q) use ($status) {
                $q->where('PaymentStatus', $status);
            })
            ->sum('AmountPaid');

$available_orders = Order::whereIn('Status', ['Completed', 'Out for Delivery', 'Ready for Pickup', 'In Progress', 'Claimed'])            ->whereHas('payment', function ($q) {
                $q->whereIn('PaymentStatus', ['Unpaid', 'Partial']);
            })
            ->with(['customer', 'payment', 'delivery'])
            ->orderBy('OrderID', 'desc')
            ->get();

        $notifications = Payment::with('order.customer')
            ->where('is_archived', false)
            ->where('PaymentStatus', 'Pending Verification')
            ->orderBy('PaymentID', 'desc')
            ->get();

        return view('admin.payments.index', compact(
            'payments', 'search', 'status', 'status_counts', 'available_orders',
            'filtered_total', 'notifications'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'         => 'required|exists:orders,OrderID',
            'amount_paid'      => 'required|numeric|min:0',
            'amount_tendered'  => 'nullable|numeric|min:0',
            'payment_method'   => 'required|in:Cash,GCash,Bank Transfer',
            'reference_number' => 'nullable|string|max:100',
        ]);

        $order          = Order::with('delivery')->findOrFail($request->order_id);
        $amountPaid     = (float) $request->amount_paid;
        $amountTendered = (float) ($request->amount_tendered ?? 0);

        $deliveryFee = ($order->delivery && $order->delivery->DeliveryType === 'door-to-door')
                        ? (float) $order->delivery->DeliveryFee : 0;
        $amountDue   = (float) $order->TotalAmount + $deliveryFee;

        if ($amountPaid >= $amountDue) {
            $paymentStatus = 'Paid';
        } elseif ($amountPaid > 0) {
            $paymentStatus = 'Partial';
        } else {
            $paymentStatus = 'Unpaid';
        }

        $data = [
            'PaymentDate'     => now(),
            'PaymentMethod'   => $request->payment_method,
            'Amount'          => $amountDue,
            'AmountDue'       => $amountDue,
            'AmountPaid'      => $amountPaid,
            'AmountTendered'  => $amountTendered,
            'ReferenceNumber' => $request->reference_number,
            'PaymentStatus'   => $paymentStatus,
        ];

        $payment = Payment::where('OrderID', $request->order_id)->first();

        if ($payment) {
            $payment->update($data);
        } else {
            $data['OrderID'] = $request->order_id;
            $payment = Payment::create($data);
        }

        if ($paymentStatus === 'Paid') {
            $this->createDeliveryIfNeeded($request->order_id);
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment recorded successfully!');
    }

    public function verify($id)
    {
        $payment = Payment::with(['order.delivery'])->findOrFail($id);
        $order   = $payment->order;

        $deliveryFee = ($order->delivery && $order->delivery->DeliveryType === 'door-to-door')
                        ? (float) $order->delivery->DeliveryFee : 0;
        $amountDue   = (float) $order->TotalAmount + $deliveryFee;
        $amountPaid  = (float) ($payment->AmountPaid ?? 0);

        $newStatus = $amountPaid >= $amountDue ? 'Paid' : 'Partial';

        $payment->update([
            'PaymentStatus' => $newStatus,
            'PaymentDate'   => now(),
            'Amount'        => $amountDue,
            'AmountDue'     => $amountDue,
        ]);

        if ($newStatus === 'Paid') {
            $this->createDeliveryIfNeeded($payment->OrderID);
        }

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment confirmed successfully!');
    }

    public function receipt($id)
    {
        $payment = Payment::with(['order.customer', 'order.details.product', 'order.delivery'])
            ->findOrFail($id);

        return view('admin.payments.receipt', compact('payment'));
    }

    public function archive($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update(['is_archived' => true]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment archived successfully.');
    }

    private function createDeliveryIfNeeded($orderID)
    {
        $order = Order::with('customer')->findOrFail($orderID);

        // ✅ Skip delivery creation for store-pickup orders
        if ($order->FulfillmentMethod === 'store-pickup') {
            return;
        }

        if (Delivery::where('OrderID', $orderID)->exists()) {
            return;
        }

        Delivery::create([
            'OrderID'        => $orderID,
            'DeliveryStatus' => 'Pending',
            'DeliveryDate'   => now()->toDateString(),
            'DeliveryType'   => 'door-to-door',
            'Address'        => $order->customer->Address ?? null,
        ]);
    }
}