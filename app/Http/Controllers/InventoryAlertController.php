<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatch;
use Illuminate\Http\Request;

class InventoryAlertController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $days = (int) ($validated['days'] ?? 30);

        $today = today();
        $expirationLimit = $today->copy()->addDays($days);

        // Derive eligible stock for active products strictly from non-expired available batches.
        $products = Product::with([
            'unit',
            'productBatches' => function ($query) {
                $query->where('status', 'available')
                    ->where('quantity_remaining', '>', 0);
            },
        ])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $lowStockProducts = $products
            ->map(function (Product $product) use ($today) {
                $product->setAttribute(
                    'available_stock',
                    $product->eligibleAvailableStock($today)
                );

                return $product;
            })
            ->filter(function (Product $product) {
                return (float) $product->available_stock
                    <= (float) $product->reorder_level;
            })
            ->values();

        // Available batches with stock expiring within the selected warning period.
        $expiringBatches = ProductBatch::with('product')
            ->where('status', 'available')
            ->where('quantity_remaining', '>', 0)
            ->whereNotNull('expiration_date')
            ->whereDate('expiration_date', '>=', $today)
            ->whereDate('expiration_date', '<=', $expirationLimit)
            ->orderBy('expiration_date')
            ->get();

        // Available batches past expiration that still carry remaining stock.
        $expiredBatches = ProductBatch::with('product')
            ->where('status', 'available')
            ->where('quantity_remaining', '>', 0)
            ->whereNotNull('expiration_date')
            ->whereDate('expiration_date', '<', $today)
            ->orderBy('expiration_date')
            ->get();

        $alertCounts = [
            'low_stock' => $lowStockProducts->count(),
            'expiring' => $expiringBatches->count(),
            'expired' => $expiredBatches->count(),
        ];

        return view('inventory-alerts.index', compact(
            'days',
            'lowStockProducts',
            'expiringBatches',
            'expiredBatches',
            'alertCounts'
        ));
    }
}
