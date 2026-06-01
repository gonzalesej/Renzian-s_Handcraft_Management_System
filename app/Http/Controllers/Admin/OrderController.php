<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Customer;
use App\Models\Product;
use App\Models\WorkOrder;
use App\Models\MaterialUsage;
use App\Models\Material;
use App\Models\ProductMaterial;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
{
    $search      = $request->get('search', '');
    $fulfillment = $request->get('fulfillment', '');
    $status      = $request->get('status', '');

    $orders = Order::with(['customer', 'details.product', 'workOrder', 'payment'])
        ->when($search, function ($q) use ($search) {
            $q->where(function ($q2) use ($search) {
                $q2->whereHas('customer', function ($q3) use ($search) {
                    $q3->where('Name', 'like', "%$search%");
                })->orWhere('OrderID', 'like', "%$search%");
            });
        })
        ->when($fulfillment, function ($q) use ($fulfillment) {
            $q->where('FulfillmentMethod', $fulfillment);
        })
        ->when($status, function ($q) use ($status) {
            $q->where('Status', $status);
        })
        ->orderBy('OrderDate', 'desc')
        ->orderBy('OrderID', 'desc')
        ->paginate(10);

    $customers = Customer::orderBy('Name')->get();
    $products  = Product::orderBy('ProductName')->get();

    $status_counts = [
        'all'      => Order::count(),
        'Pending'  => Order::where('Status', 'Pending')->count(),
        'pickup'   => Order::where('FulfillmentMethod', 'store-pickup')->count(),
        'delivery' => Order::where('FulfillmentMethod', 'door-to-door')->count(),
    ];

    return view('admin.orders.index', compact(
        'orders', 'customers', 'products', 'search', 'status_counts'
    ));
}
    public function show($id)
    {
        $order = Order::with(['customer', 'details.product', 'workOrder', 'delivery'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'           => 'required|exists:customer,UserID',
            'order_date'            => 'required|date',
            'fulfillment_method'    => 'required|in:door-to-door,store-pickup',
            'products'              => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:product,ProductID',
            'products.*.quantity'   => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            $items = [];

            $merged = [];
            foreach ($request->products as $row) {
                $pid = $row['product_id'];
                if (isset($merged[$pid])) {
                    $merged[$pid]['quantity'] += $row['quantity'];
                } else {
                    $merged[$pid] = $row;
                }
            }

            foreach ($merged as $row) {
                $product  = Product::findOrFail($row['product_id']);
                $subtotal = $product->Price * $row['quantity'];
                $total   += $subtotal;
                $items[]  = [
                    'product'  => $product,
                    'quantity' => $row['quantity'],
                    'price'    => $product->Price,
                ];
            }

            $order = Order::create([
                'CustomerID'        => $request->customer_id,
                'OrderDate'         => $request->order_date,
                'TotalAmount'       => $total,
                'Status'            => 'Pending',
                'FulfillmentMethod' => $request->fulfillment_method,
                'Notes'             => $request->notes,
            ]);

            foreach ($items as $item) {
                OrderDetail::create([
                    'OrderID'   => $order->OrderID,
                    'ProductID' => $item['product']->ProductID,
                    'Quantity'  => $item['quantity'],
                    'UnitPrice' => $item['price'],
                    'Subtotal'  => $item['price'] * $item['quantity'],
                ]);
            }
        });

        return redirect()->route('admin.orders.index')->with('success', 'Order created successfully!');
    }

    public function update(Request $request, $id)
    {
        $order = Order::with(['workOrder', 'details'])->findOrFail($id);

        $request->validate([
            'status'             => 'required|in:Pending,In Progress',
            'fulfillment_method' => 'nullable|in:door-to-door,store-pickup',
        ]);

        $newStatus         = $request->status;
        $fulfillmentMethod = $request->fulfillment_method;
        $hasFulfillment    = $request->filled('fulfillment_method');

        try {
            DB::transaction(function () use ($order, $newStatus, $fulfillmentMethod, $hasFulfillment) {

                $updateData = ['Status' => $newStatus];
                if ($hasFulfillment) {
                    $updateData['FulfillmentMethod'] = $fulfillmentMethod;
                }
                $order->update($updateData);

                if ($newStatus === 'In Progress' && !$order->workOrder) {
                    $workOrder = WorkOrder::create([
                        'OrderID'          => $order->OrderID,
                        'ProductionStatus' => 'In Production',
                        'StartDate'        => now()->toDateString(),
                    ]);

                    foreach ($order->details as $detail) {
                        $productMaterials = ProductMaterial::where('ProductID', $detail->ProductID)->get();

                        foreach ($productMaterials as $pm) {
                            $deductAmount = $pm->QuantityUsed * $detail->Quantity;
                            $material     = Material::find($pm->MaterialID);

                            if (!$material || $material->StockQuantity < $deductAmount) {
                                throw new \Exception(
                                    "Insufficient stock for material: {$material->MaterialName}. " .
                                    "Available: {$material->StockQuantity}, Required: {$deductAmount}"
                                );
                            }
                        }

                        foreach ($productMaterials as $pm) {
                            $deductAmount = $pm->QuantityUsed * $detail->Quantity;

                            Material::where('MaterialID', $pm->MaterialID)
                                ->decrement('StockQuantity', $deductAmount);

                            MaterialUsage::create([
                                'WorkOrderID'  => $workOrder->WorkOrderID,
                                'MaterialID'   => $pm->MaterialID,
                                'QuantityUsed' => $deductAmount,
                            ]);
                        }
                    }
                }
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $message = $newStatus === 'In Progress'
            ? 'Order moved to Production! Work order created and inventory updated.'
            : 'Order status updated successfully!';

        return redirect()->route('admin.orders.index')->with('success', $message);
    }

    public function destroy($id)
    {
        $order = Order::with(['workOrder', 'details'])->findOrFail($id);

        DB::transaction(function () use ($order) {

            if ($order->workOrder) {
                $usages = MaterialUsage::where('WorkOrderID', $order->workOrder->WorkOrderID)->get();

                foreach ($usages as $usage) {
                    Material::where('MaterialID', $usage->MaterialID)
                        ->increment('StockQuantity', $usage->QuantityUsed);
                }

                MaterialUsage::where('WorkOrderID', $order->workOrder->WorkOrderID)->delete();
                $order->workOrder->delete();
            }

            $order->details()->delete();
            $order->delete();
        });

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted and inventory restored.');
    }

    // ── Update status from show page workflow buttons ──
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Progress,Ready for Pickup,Claimed,Out for Delivery,Delivered,Completed,Cancelled',
        ]);

        $order = Order::with(['workOrder', 'details', 'customer', 'payment'])->findOrFail($id);
        $newStatus = $request->input('status');

        // ── Block Out for Delivery if customer has not paid ──
        if ($newStatus === 'Out for Delivery') {
            $payment = $order->payment;
            $isPaid = $payment && in_array($payment->PaymentStatus, ['Paid', 'Partial']);
            if (!$isPaid) {
                return redirect()->back()->with('error',
                    'Cannot set "Out for Delivery" — customer has not fully paid yet. Current payment status: '
                    . ($payment->PaymentStatus ?? 'No payment record found') . '.'
                );
            }
            // Also check that a delivery record exists
            if (!$order->delivery) {
                return redirect()->back()->with('error',
                    'Cannot set "Out for Delivery" — no delivery record found for this order. Please add a delivery first.'
                );
            }
        }

        try {
            DB::transaction(function () use ($order, $newStatus) {

                if ($newStatus === 'In Progress' && !$order->workOrder) {
                    $workOrder = WorkOrder::create([
                        'OrderID'          => $order->OrderID,
                        'ProductionStatus' => 'In Production',
                        'StartDate'        => now()->toDateString(),
                    ]);

                    foreach ($order->details as $detail) {
                        $productMaterials = ProductMaterial::where('ProductID', $detail->ProductID)->get();

                        foreach ($productMaterials as $pm) {
                            $deductAmount = $pm->QuantityUsed * $detail->Quantity;
                            $material     = Material::find($pm->MaterialID);

                            if (!$material || $material->StockQuantity < $deductAmount) {
                                throw new \Exception(
                                    "Insufficient stock for material: {$material->MaterialName}. " .
                                    "Available: {$material->StockQuantity}, Required: {$deductAmount}"
                                );
                            }
                        }

                        foreach ($productMaterials as $pm) {
                            $deductAmount = $pm->QuantityUsed * $detail->Quantity;

                            Material::where('MaterialID', $pm->MaterialID)
                                ->decrement('StockQuantity', $deductAmount);

                            MaterialUsage::create([
                                'WorkOrderID'  => $workOrder->WorkOrderID,
                                'MaterialID'   => $pm->MaterialID,
                                'QuantityUsed' => $deductAmount,
                            ]);
                        }
                    }
                }

                $updateData = ['Status' => $newStatus];

                // ✅ AUTO-FILL ClaimedDate and ClaimedBy when marked as Claimed
                if ($newStatus === 'Claimed') {
                    $updateData['ClaimedDate'] = now()->toDateString();
                    $updateData['ClaimedBy']   = $order->customer->Name ?? 'Unknown';
                }

                $order->update($updateData);

                // Sync delivery status automatically
                if ($order->delivery) {
                    if ($newStatus === 'Out for Delivery') {
                        $order->delivery->update(['DeliveryStatus' => 'Out for Delivery']);
                    } elseif ($newStatus === 'Delivered' || $newStatus === 'Completed') {
                        $order->delivery->update(['DeliveryStatus' => 'Delivered']);
                    } elseif ($newStatus === 'Cancelled') {
                        $order->delivery->update(['DeliveryStatus' => 'Cancelled']);
                    }
                }
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Order status updated to "' . $newStatus . '".');
    }

    // ── Save pickup schedule ──
    public function updatePickup(Request $request, $id)
    {
        $request->validate([
            'pickup_date' => 'required|date',
            'pickup_time' => 'required',
            'claimed_date' => 'nullable|date',
            'claimed_by'   => 'nullable|string|max:255',
        ]);

        $order = Order::findOrFail($id);
        $order->PickupDate  = $request->input('pickup_date');
        $order->PickupTime  = $request->input('pickup_time');
        $order->ClaimedDate = $request->input('claimed_date');
        $order->ClaimedBy   = $request->input('claimed_by');
        $order->save();

        return redirect()->back()->with('success', 'Pickup schedule saved successfully.');
    }
}