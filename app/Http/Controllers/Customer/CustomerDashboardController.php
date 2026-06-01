<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Delivery;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $customer = Customer::where('UserID', $user->UserID)->first();

        // Section 1: Status Overview
        // Active = anything that is not yet Completed or Cancelled
        $activeOrders = Order::where('CustomerID', $user->UserID)
            ->whereNotIn('Status', ['Completed', 'Cancelled'])
            ->count();

        // To Pay = Pending or Pending Payment
        $toPay = Order::where('CustomerID', $user->UserID)
    ->whereNotIn('Status', ['Completed', 'Cancelled'])
    ->whereHas('payment', function($q) {
        $q->whereIn('PaymentStatus', ['Unpaid', 'Partial', 'Pending Verification']);
    })
    ->count();
        $completedOrders = Order::where('CustomerID', $user->UserID)
            ->where('Status', 'Completed')
            ->count();

        // Section 2: Recent Activity (latest 5 orders)
        $recentOrders = Order::where('CustomerID', $user->UserID)
            ->orderByDesc('OrderID')
            ->take(5)
            ->get();

        return view('customer.dashboard', compact(
            'customer',
            'activeOrders',
            'toPay',
            'completedOrders',
            'recentOrders'
        ));
    }

    public function deliveries()
{
    $user = Auth::user();

    $deliveries = Delivery::where('CustomerID', $user->UserID)
        ->orderByDesc('DeliveryID')
        ->get();

    return view('customer.deliveries', compact('deliveries'));
}
}