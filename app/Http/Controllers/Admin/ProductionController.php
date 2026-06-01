<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Delivery;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Material;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');

        $workorders = WorkOrder::with([
            'order.customer',
            'order.orderDetails.product'
        ])
            ->whereIn('ProductionStatus', ['In Production', 'Completed'])
            ->when($status !== 'all', function ($q) use ($status) {
                $q->where('ProductionStatus', $status);
            })
            ->orderBy('WorkOrderID', 'desc')
            ->paginate(10);

        $status_counts = [
            'all'           => WorkOrder::whereIn('ProductionStatus', ['In Production', 'Completed'])->count(),
            'In Production' => WorkOrder::where('ProductionStatus', 'In Production')->count(),
            'Completed'     => WorkOrder::where('ProductionStatus', 'Completed')->count(),
        ];

        return view('admin.production.index', compact(
            'workorders', 'status', 'status_counts'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'production_status' => 'required|in:In Production,Completed',
        ]);

        $workorder      = WorkOrder::with(['order.delivery', 'order.orderDetails'])->findOrFail($id);
        $newStatus      = $request->production_status;
        $completionDate = $newStatus === 'Completed' ? now()->toDateString() : null;

        $workorder->update([
            'ProductionStatus' => $newStatus,
            'CompletionDate'   => $completionDate,
        ]);

        if ($newStatus === 'Completed') {

            $order = $workorder->order;

            // 1. CALCULATE CORRECT AMOUNT DUE (including delivery fee)
            $deliveryFee = ($order->delivery && $order->delivery->DeliveryType === 'door-to-door')
                            ? (float) $order->delivery->DeliveryFee : 0;
            $amountDue   = (float) $order->TotalAmount + $deliveryFee;

            // 2. AUTO-CREATE PAYMENT RECORD (only once per order)
            $alreadyHasPayment = Payment::where('OrderID', $workorder->OrderID)->exists();
            if (!$alreadyHasPayment) {
                Payment::create([
                    'OrderID'       => $workorder->OrderID,
                    'AmountDue'     => $amountDue,
                    'AmountPaid'    => 0,
                    'PaymentStatus' => 'Unpaid',
                    'PaymentDate'   => null,
                ]);
            }

            // 3. UPDATE ORDER STATUS based on fulfillment method
            if ($order->FulfillmentMethod === 'store-pickup') {
                $order->update(['Status' => 'Ready for Pickup']);
            } elseif ($order->FulfillmentMethod === 'door-to-door') {
                $order->update(['Status' => 'Pending']); // wait for payment + delivery record first
            } else {
                $order->update(['Status' => 'Completed']);
            }

            // 4. DEDUCT MATERIALS FROM INVENTORY
            foreach ($order->orderDetails as $detail) {
                $productMaterials = ProductMaterial::where('ProductID', $detail->ProductID)->get();

                foreach ($productMaterials as $pm) {
                    $material = Material::find($pm->MaterialID);
                    if ($material) {
                        $deductAmount = $pm->QuantityRequired * $detail->Quantity;
                        $material->StockQuantity = max(0, $material->StockQuantity - $deductAmount);
                        $material->save();
                    }
                }
            }
        }

        $message = $newStatus === 'Completed'
            ? 'Work order completed! Order moved to next step, payment record created, and inventory updated.'
            : 'Production status updated!';

        return redirect()->route('admin.production.index')->with('success', $message);
    }

    public function destroy($id)
    {
        $workorder = WorkOrder::with('order')->findOrFail($id);
        $workorder->order->update(['Status' => 'Pending']);
        $workorder->delete();

        return redirect()->route('admin.production.index')
            ->with('success', 'Work order deleted successfully!');
    }
}