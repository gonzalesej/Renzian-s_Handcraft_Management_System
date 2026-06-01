<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\WorkOrder;
use App\Models\Payment;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller {

    public function index(Request $request) {
        $search = $request->get('search', '');
        $customers = Customer::when($search, function($q) use ($search) {
                $q->where('Name', 'like', "%$search%")
                  ->orWhere('ContactNumber', 'like', "%$search%")
                  ->orWhere('MessengerAccount', 'like', "%$search%");
            })
            ->orderBy('Name')
            ->paginate(10);

        return view('admin.customers.index', compact('customers', 'search'));
    }

    public function show($id) {
        $customer   = Customer::with('user')->findOrFail($id);
        $orders     = Order::with('orderDetails.product')->where('CustomerID', $customer->UserID)->get();
        $payments   = Payment::whereIn('OrderID', $orders->pluck('OrderID'))->get();
        $deliveries = Delivery::whereIn('OrderID', $orders->pluck('OrderID'))->get();

        return view('admin.customers.show', compact('customer', 'orders', 'payments', 'deliveries'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Auto-create a user account for the customer
        $username = strtolower(str_replace(' ', '_', $request->name)) . rand(100, 999);

        $user = User::create([
            'UserName' => $username,
            'Password' => Hash::make('customer123'),
            'UserType' => 'Customer',
            'Email'    => null,
        ]);

        // Create customer profile linked to user
       DB::table('customer')->insert([
    'UserID'           => $user->UserID,
    'Name'             => $request->name,
    'ContactNumber'    => $request->contact_number ?? null,
    'MessengerAccount' => $request->messenger_account ?? null,
    'Address'          => $request->address ?? null,  // ← ADD THIS
]);

        return redirect('/admin/customers')->with('success', 'Customer added successfully!');
    }

    public function update(Request $request, $id) {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $customer->update([
    'Name'             => $request->name,
    'ContactNumber'    => $request->contact_number,
    'MessengerAccount' => $request->messenger_account,
    'Address'          => $request->address ?? null,  // ← ADD THIS
]);

        return redirect('/admin/customers')->with('success', 'Customer updated successfully!');
    }

    public function destroy($id) {
        $customer = Customer::findOrFail($id);

        // Get all orders for this customer
        $orders = Order::where('CustomerID', $customer->UserID)->get();

        foreach ($orders as $order) {
            // Delete order details
            OrderDetail::where('OrderID', $order->OrderID)->delete();

            // Delete work orders
            WorkOrder::where('OrderID', $order->OrderID)->delete();

            // Delete payments
            Payment::where('OrderID', $order->OrderID)->delete();

            // Delete deliveries
            Delivery::where('OrderID', $order->OrderID)->delete();

            // Delete the order
            $order->delete();
        }

        // Delete user account
        User::where('UserID', $customer->UserID)->delete();

        // Delete customer
        $customer->delete();

        return redirect('/admin/customers')->with('success', 'Customer deleted successfully!');
    }
}