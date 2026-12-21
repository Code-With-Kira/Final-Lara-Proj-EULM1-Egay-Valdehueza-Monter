<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = today();

        // Sales summaries
        $todaySales = Sale::where('status', 'completed')
            ->whereDate('sale_date', $today)
            ->sum('total_amount');

        $todaySaleCount = Sale::where('status', 'completed')
            ->whereDate('sale_date', $today)
            ->count();

        $monthlySales = Sale::where('status', 'completed')
            ->whereMonth('sale_date', $today->month)
            ->whereYear('sale_date', $today->year)
            ->sum('total_amount');

        // Purchase summaries
        $todayPurchases = Purchase::where('status', 'received')
            ->whereDate('received_at', $today)
            ->sum('total_amount');

        $todayPurchaseCount = Purchase::where('status', 'received')
            ->whereDate('received_at', $today)
            ->count();

        // Product summaries
        $totalProducts = Product::where('status', 'active')->count();

        $lowStockProducts = Product::with('productBatches')
            ->where('status', 'active')
            ->get()
            ->filter(function ($product) use ($today) {
                $availableStock = $product->productBatches
                    ->filter(function ($batch) use ($today) {
                        return $batch->status === 'available'
                            && (float) $batch->quantity_remaining > 0
                            && (
                                $batch->expiration_date === null ||
                                $batch->expiration_date->gte($today)
                            );
                    })
                    ->sum('quantity_remaining');

                return $availableStock <= (float) $product->reorder_level;
            })
            ->values();

        // User summary
        $totalUsers = User::count();

        // Monthly sales chart data
        $monthStart = $today->copy()->startOfMonth();

        $salesRecords = Sale::where('status', 'completed')
            ->whereBetween('sale_date', [
                $monthStart->copy()->startOfDay(),
                $today->copy()->endOfDay(),
            ])
            ->get(['sale_date', 'total_amount']);

        $salesByDate = $salesRecords->groupBy(function ($sale) {
            return $sale->sale_date->format('Y-m-d');
        });

        $chartLabels = [];
        $chartValues = [];

        for (
            $date = $monthStart->copy();
            $date->lte($today);
            $date->addDay()
        ) {
            $dateKey = $date->format('Y-m-d');

            $chartLabels[] = $date->format('M d');

            $chartValues[] = round(
                (float) $salesByDate->get($dateKey, collect())->sum('total_amount'),
                2
            );
        }

        // Recent completed sales
        $recentSales = Sale::with(['customer', 'user'])
            ->where('status', 'completed')
            ->latest('sale_date')
            ->limit(5)
            ->get();

        return view('dashboard.dashboard', compact(
            'todaySales',
            'todaySaleCount',
            'monthlySales',
            'todayPurchases',
            'todayPurchaseCount',
            'totalProducts',
            'lowStockProducts',
            'totalUsers',
            'chartLabels',
            'chartValues',
            'recentSales'
        ));
    }
}
