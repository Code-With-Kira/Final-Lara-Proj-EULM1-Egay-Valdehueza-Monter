<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\SaleItemBatch;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductBatchController extends Controller
{
    public function index(Request $request)
    {
        $expirationToRules = ['nullable', 'date'];
        if ($request->filled('expiration_from')) {
            $expirationToRules[] = 'after_or_equal:expiration_from';
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'status' => [
                'nullable',
                Rule::in([
                    'available',
                    'depleted',
                    'expired',
                    'quarantined',
                    'written_off',
                ]),
            ],
            'expiration_from' => ['nullable', 'date'],
            'expiration_to' => $expirationToRules,
        ]);

        $relations = ['product'];
        if (class_exists(PurchaseItem::class)) {
            $relations[] = 'purchaseItem';
        }

        $batches = ProductBatch::with($relations)
            ->when(!empty($filters['search']), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('batch_number', 'ilike', "%{$search}%")
                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where('name', 'ilike', "%{$search}%")
                                ->orWhere('sku', 'ilike', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filters['product_id']), function ($query) use ($filters) {
                $query->where('product_id', $filters['product_id']);
            })
            ->when(!empty($filters['status']), function ($query) use ($filters) {
                $query->where('status', $filters['status']);
            })
            ->when(!empty($filters['expiration_from']), function ($query) use ($filters) {
                $query->whereDate('expiration_date', '>=', $filters['expiration_from']);
            })
            ->when(!empty($filters['expiration_to']), function ($query) use ($filters) {
                $query->whereDate('expiration_date', '<=', $filters['expiration_to']);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        return view('product-batches.index', compact('batches', 'products'));
    }

    public function show(ProductBatch $productBatch)
    {
        $relations = ['product'];

        if (class_exists(PurchaseItem::class) && class_exists(Purchase::class)) {
            $relations[] = 'purchaseItem.purchase';
        }

        if (class_exists(SaleItemBatch::class)) {
            $relations[] = 'saleItemBatches.saleItem.sale';
        }

        if (class_exists(StockMovement::class)) {
            $relations[] = 'stockMovements.user';
        }

        $productBatch->load($relations);

        if (!class_exists(PurchaseItem::class) || !class_exists(Purchase::class)) {
            $productBatch->setRelation('purchaseItem', null);
        }

        if (!class_exists(SaleItemBatch::class)) {
            $productBatch->setRelation('saleItemBatches', collect());
        }

        if (!class_exists(StockMovement::class)) {
            $productBatch->setRelation('stockMovements', collect());
        }

        return view('product-batches.show', compact('productBatch'));
    }
}
