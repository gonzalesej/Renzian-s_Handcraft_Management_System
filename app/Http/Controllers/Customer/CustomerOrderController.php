<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('CustomerID', Auth::user()->UserID)
            ->orderBy('OrderDate', 'desc')
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('OrderID', $id)
            ->where('CustomerID', Auth::user()->UserID)
            ->firstOrFail();

        return view('customer.orders.show', compact('order'));
    }
}