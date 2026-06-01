<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', 'all');

        $deliveries = Delivery::with(['customer', 'order.customer'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('customer', function ($q2) use ($search) {
                    $q2->where('Name', 'like', "%$search%");
                })->orWhereHas('order.customer', function ($q2) use ($search) {
                    $q2->where('Name', 'like', "%$search%");
                })->orWhere('DeliveryID', 'like', "%$search%");
            })
            ->when($status !== 'all', function ($q) use ($status) {
                $q->where('DeliveryStatus', $status);
            })
            ->orderBy('DeliveryID', 'desc')
            ->paginate(10);

        $status_counts = [
            'all'              => Delivery::count(),
            'Pending'          => Delivery::where('DeliveryStatus', 'Pending')->count(),
            'Out for Delivery' => Delivery::where('DeliveryStatus', 'Out for Delivery')->count(),
            'Delivered'        => Delivery::where('DeliveryStatus', 'Delivered')->count(),
        ];

        // Get door-to-door orders that don't have a delivery record yet
        $deliveredOrderIDs = Delivery::whereNotNull('OrderID')->pluck('OrderID')->toArray();

        $available_orders = Order::whereIn('Status', ['Pending', 'Completed', 'Out for Delivery'])
            ->where('FulfillmentMethod', 'door-to-door')
            ->whereNotIn('OrderID', $deliveredOrderIDs)
            ->whereHas('payment', function ($q) {
                // Only orders that have a payment record (even unpaid/partial)
                $q->whereIn('PaymentStatus', ['Unpaid', 'Partial', 'Pending Verification', 'Paid']);
            })
            ->with('customer')
            ->orderBy('OrderID', 'desc')
            ->get();

        return view('admin.deliveries.index', compact(
            'deliveries', 'search', 'status', 'status_counts', 'available_orders'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'      => 'required|exists:orders,OrderID',
            'delivery_date' => 'required|date',
            'address'       => 'required|string|max:500',
            'delivery_fee'  => 'nullable|numeric|min:0',
        ]);

        $order = Order::with('customer')->findOrFail($request->order_id);

        // Block store-pickup orders from being added
        if ($order->FulfillmentMethod === 'store-pickup') {
            return redirect()->back()->with('error', 'Store Pickup orders cannot be added to Deliveries.');
        }

        Delivery::create([
            'OrderID'        => $order->OrderID,
            'CustomerID'     => $order->CustomerID,
            'DeliveryDate'   => $request->delivery_date,
            'DeliveryStatus' => 'Pending',
            'Address'        => $request->address ?? $order->customer->Address,
            'DeliveryType'   => 'door-to-door',
            'DeliveryFee'    => $request->delivery_fee ?? 0,
        ]);

        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Delivery record created successfully!');
    }

    public function update(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);

        $request->validate([
            'status'       => 'required|in:Pending,Out for Delivery,Delivered',
            'address'      => 'required|string|max:500',
            'delivery_fee' => 'nullable|numeric|min:0',
        ]);

        $delivery->update([
            'DeliveryStatus' => $request->status,
            'Address'        => $request->address,
            'DeliveryType'   => 'door-to-door',
            'DeliveryFee'    => $request->delivery_fee ?? $delivery->DeliveryFee,
        ]);

        // Auto-update Order status to Completed when delivery is Delivered
        if ($request->status === 'Delivered' && $delivery->OrderID) {
            Order::where('OrderID', $delivery->OrderID)
                ->update(['Status' => 'Completed']);
        }

        // NOTE: "Out for Delivery" order status is only set via OrderController
        // updateStatus() which enforces payment + delivery record checks.
        // Do NOT auto-update order status to "Out for Delivery" from here.

        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Delivery updated successfully!');
    }

    public function destroy($id)
    {
        Delivery::findOrFail($id)->delete();
        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Delivery deleted successfully!');
    }
}