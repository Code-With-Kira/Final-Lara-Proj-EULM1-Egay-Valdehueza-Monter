<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductBatchController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseReceivingController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SaleCompletionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InventoryAlertController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authenticated application routes
Route::middleware(['auth', 'active'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Master data
    Route::resource('categories', CategoryController::class)
        ->except(['destroy']);

    Route::resource('units', UnitController::class)
        ->except(['destroy']);

    Route::resource('suppliers', SupplierController::class)
        ->except(['destroy']);

    Route::resource('customers', CustomerController::class)
        ->except(['destroy']);

    Route::resource('products', ProductController::class)
        ->except(['destroy']);

    // Batch and stock movement history (read-only)
    Route::resource('product-batches', ProductBatchController::class)
        ->only(['index', 'show']);

    Route::resource('stock-movements', StockMovementController::class)
        ->only(['index', 'show']);

    // Purchasing
    Route::resource('purchases', PurchaseController::class)
        ->except(['destroy']);

    Route::get('/purchases/{purchase}/receive', [
        PurchaseReceivingController::class,
        'create',
    ])->name('purchases.receive.create');

    Route::post('/purchases/{purchase}/receive', [
        PurchaseReceivingController::class,
        'store',
    ])->name('purchases.receive.store');

    // Sales
    Route::resource('sales', SaleController::class)
        ->except(['destroy']);

    Route::get('/sales/{sale}/complete', [SaleCompletionController::class, 'create'])
        ->name('sales.completion.create');

    Route::post('/sales/{sale}/complete', [SaleCompletionController::class, 'store'])
        ->name('sales.complete');

    // Payments
    Route::resource('payments', PaymentController::class)
        ->except(['destroy']);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // Inventory alerts
    Route::get('/inventory-alerts', [
        InventoryAlertController::class,
        'index',
    ])->name('inventory-alerts.index');

    // Admin-only user management
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

    // Admin-only deletion actions
    Route::middleware('role:admin')->group(function () {

        Route::delete('/categories/{category}', [
            CategoryController::class,
            'destroy',
        ])->name('categories.destroy');

        Route::delete('/units/{unit}', [
            UnitController::class,
            'destroy',
        ])->name('units.destroy');

        Route::delete('/suppliers/{supplier}', [
            SupplierController::class,
            'destroy',
        ])->name('suppliers.destroy');

        Route::delete('/customers/{customer}', [
            CustomerController::class,
            'destroy',
        ])->name('customers.destroy');

        Route::delete('/products/{product}', [
            ProductController::class,
            'destroy',
        ])->name('products.destroy');

        Route::delete('/purchases/{purchase}', [
            PurchaseController::class,
            'destroy',
        ])->name('purchases.destroy');

        Route::delete('/sales/{sale}', [
            SaleController::class,
            'destroy',
        ])->name('sales.destroy');

        Route::delete('/payments/{payment}', [
            PaymentController::class,
            'destroy',
        ])->name('payments.destroy');
    });
    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Laravel Breeze authentication routes
require __DIR__ . '/auth.php';
