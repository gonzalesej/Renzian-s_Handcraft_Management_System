<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\WorkOrder;
use App\Models\Material;
use App\Models\Customer;
use Carbon\Carbon;

class DashboardController extends Controller {
    public function index() {
        $total_orders      = Order::count();
        $total_revenue     = Payment::where('PaymentStatus', 'Paid')->sum('AmountPaid');
        $pending_orders    = Order::where('Status', 'Pending')->count();
        $active_production = WorkOrder::where('ProductionStatus', 'In Production')->count();
        $low_stock         = Material::whereColumn('StockQuantity', '<=', 'ReorderLevel')->count();
        $unpaid            = Payment::whereIn('PaymentStatus', ['Partial', 'Unpaid'])->count();
        $total_customers   = Customer::count();

        $recent_orders = Order::with('customer')
            ->orderBy('OrderDate', 'desc')
            ->take(7)
            ->get();

        $recent_payments = Payment::with('order.customer')
            ->orderBy('PaymentDate', 'desc')
            ->take(5)
            ->get();

        $low_stock_list = Material::whereColumn('StockQuantity', '<=', 'ReorderLevel')
            ->orderBy('StockQuantity', 'asc')
            ->take(5)
            ->get();

        // Monthly revenue for last 6 months
        $monthly_revenue = [];
        $monthly_labels  = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthly_labels[]  = $month->format('M Y');
            $monthly_revenue[] = Payment::where('PaymentStatus', 'Paid')
                ->whereYear('PaymentDate', $month->year)
                ->whereMonth('PaymentDate', $month->month)
                ->sum('AmountPaid');
        }

        return view('admin.dashboard', compact(
            'total_orders', 'total_revenue', 'pending_orders',
            'active_production', 'low_stock', 'unpaid',
            'total_customers', 'recent_orders', 'recent_payments',
            'low_stock_list', 'monthly_revenue', 'monthly_labels'
        ));
    }
}