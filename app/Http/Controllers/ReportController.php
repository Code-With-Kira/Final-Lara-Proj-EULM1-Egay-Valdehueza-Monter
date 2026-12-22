<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'type' => ['nullable', Rule::in([
                'sales',
                'purchases',
                'inventory',
                'payments',
            ])],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'status' => ['nullable', 'string', 'max:30'],
        ]);

        $reportType = $validated['type'] ?? 'sales';

        $startDate = $validated['start_date']
            ?? today()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? today()->toDateString();

        $status = $validated['status'] ?? null;

        $records = collect();
        $summary = [
            'record_count' => 0,
            'total_amount' => 0,
            'total_quantity' => 0,
        ];

        switch ($reportType) {
            case 'sales':
                $query = Sale::with(['customer', 'user'])
                    ->whereBetween('sale_date', [
                        $startDate . ' 00:00:00',
                        $endDate . ' 23:59:59',
                    ]);

                if ($status !== null) {
                    $query->where('status', $status);
                }

                $summary['record_count'] = (clone $query)->count();
                $summary['total_amount'] = (clone $query)->sum('total_amount');

                $records = $query
                    ->latest('sale_date')
                    ->paginate(15)
                    ->withQueryString();

                break;

            case 'purchases':
                $query = Purchase::with(['supplier', 'user'])
                    ->whereBetween('purchase_date', [
                        $startDate,
                        $endDate,
                    ]);

                if ($status !== null) {
                    $query->where('status', $status);
                }

                $summary['record_count'] = (clone $query)->count();
                $summary['total_amount'] = (clone $query)->sum('total_amount');

                $records = $query
                    ->latest('purchase_date')
                    ->paginate(15)
                    ->withQueryString();

                break;

            case 'inventory':
                $query = StockMovement::with([
                    'product',
                    'productBatch',
                    'user',
                ])->whereBetween('movement_date', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59',
                ]);

                if ($status !== null) {
                    $query->where('movement_type', $status);
                }

                $summary['record_count'] = (clone $query)->count();
                $summary['total_quantity'] = (clone $query)->sum('quantity');

                $records = $query
                    ->latest('movement_date')
                    ->paginate(15)
                    ->withQueryString();

                break;

            case 'payments':
                $query = Payment::with([
                    'sale',
                    'purchase',
                    'user',
                ])->whereBetween('payment_date', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59',
                ]);

                if ($status !== null) {
                    $query->where('status', $status);
                }

                $summary['record_count'] = (clone $query)->count();
                $summary['total_amount'] = (clone $query)->sum('amount');

                $records = $query
                    ->latest('payment_date')
                    ->paginate(15)
                    ->withQueryString();

                break;
        }

        $filters = [
            'type' => $reportType,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
        ];

        return view('reports.index', compact(
            'reportType',
            'filters',
            'records',
            'summary'
        ));
    }
}
