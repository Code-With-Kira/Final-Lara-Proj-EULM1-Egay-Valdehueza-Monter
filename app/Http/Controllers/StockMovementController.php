<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SaleItemBatch;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $dateToRules = ['nullable', 'date'];
        if ($request->filled('date_from')) {
            $dateToRules[] = 'after_or_equal:date_from';
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'movement_type' => [
                'nullable',
                Rule::in([
                    'purchase_in',
                    'sale_out',
                    'adjustment_in',
                    'adjustment_out',
                    'opening_stock',
                    'return_in',
                    'write_off',
                ]),
            ],
            'date_from' => ['nullable', 'date'],
            'date_to' => $dateToRules,
        ]);

        $movements = StockMovement::with([
            'product',
            'productBatch',
            'user',
        ])
            ->when(!empty($filters['search']), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('reason', 'ilike', "%{$search}%")
                        ->orWhere('movement_type', 'ilike', "%{$search}%")
                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where('name', 'ilike', "%{$search}%")
                                ->orWhere('sku', 'ilike', "%{$search}%");
                        })
                        ->orWhereHas('productBatch', function ($batchQuery) use ($search) {
                            $batchQuery->where('batch_number', 'ilike', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filters['product_id']), function ($query) use ($filters) {
                $query->where('product_id', $filters['product_id']);
            })
            ->when(!empty($filters['movement_type']), function ($query) use ($filters) {
                $query->where('movement_type', $filters['movement_type']);
            })
            ->when(!empty($filters['date_from']), function ($query) use ($filters) {
                $query->whereDate('movement_date', '>=', $filters['date_from']);
            })
            ->when(!empty($filters['date_to']), function ($query) use ($filters) {
                $query->whereDate('movement_date', '<=', $filters['date_to']);
            })
            ->orderByDesc('movement_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        return view('stock-movements.index', compact('movements', 'products'));
    }

    public function show(StockMovement $stockMovement)
    {
        $relations = [
            'product',
            'productBatch',
            'user',
            'purchaseItem.purchase',
        ];

        if (class_exists(SaleItemBatch::class)) {
            $relations[] = 'saleItemBatch.saleItem.sale';
        }

        $stockMovement->load($relations);

        if (!class_exists(SaleItemBatch::class)) {
            $stockMovement->setRelation('saleItemBatch', null);
        }

        return view('stock-movements.show', compact('stockMovement'));
    }
}
