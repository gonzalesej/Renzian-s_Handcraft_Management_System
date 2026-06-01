<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CustomerPaymentController;

// Login/Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Customer register
Route::get('/customer/register', [AuthController::class, 'showRegister'])->name('customer.register');
Route::post('/customer/register', [AuthController::class, 'register']);
Route::get('/customer/login', [AuthController::class, 'showCustomerLogin'])->name('customer.login');

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::post('/orders/{id}/pickup', [OrderController::class, 'updatePickup'])->name('orders.updatePickup');
    Route::resource('payments', PaymentController::class);
    Route::resource('production', ProductionController::class);
    Route::resource('products', ProductController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('deliveries', DeliveryController::class)->except(['show']);

    // Inventory — stock-in MUST be before the resource to avoid {inventory} catching it
    Route::post('/inventory/stock-in', [InventoryController::class, 'storeStockIn'])->name('inventory.stock-in');
    Route::resource('inventory', InventoryController::class);

    // Payment actions
    Route::post('/payments/{id}/verify',  [PaymentController::class, 'verify'])->name('payments.verify');
    Route::post('/payments/{id}/reject',  [PaymentController::class, 'reject'])->name('payments.reject');
    Route::post('/payments/{id}/archive', [PaymentController::class, 'archive'])->name('payments.archive');
    Route::get('/payments/{id}/receipt',  [PaymentController::class, 'receipt'])->name('payments.receipt');

    // Product Materials (sync only — used by Production deduction logic)
    Route::put('/products/{id}/materials', [ProductController::class, 'updateMaterials'])->name('products.materials.update');
});

// Customer routes
Route::middleware(['auth', 'customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::resource('orders', CustomerOrderController::class)->only(['index', 'show']);
    Route::resource('payments', CustomerPaymentController::class)->only(['index', 'store']);
    Route::get('/deliveries', [CustomerDashboardController::class, 'deliveries'])->name('deliveries');

    // Receipt
    Route::get('/payments/{id}/receipt', [CustomerPaymentController::class, 'receipt'])->name('payments.receipt');
});