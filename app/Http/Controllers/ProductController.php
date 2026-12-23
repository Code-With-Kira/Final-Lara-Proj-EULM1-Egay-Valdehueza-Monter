<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\PurchaseItem;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $relations = ['category', 'unit'];

        if (class_exists(ProductBatch::class)) {
            $relations['productBatches'] = function ($query) {
                $query->where('status', 'available')
                    ->where('quantity_remaining', '>', 0);
            };
        }

        $products = Product::with($relations)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($query) use ($search) {
                    $query->where('sku', 'ilike', "%{$search}%")
                        ->orWhere('name', 'ilike', "%{$search}%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'ilike', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'units'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('products.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'sku' => ['required', 'string', 'max:255', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'reorder_level' => ['required', 'numeric', 'min:0'],
            'requires_expiration' => ['required', 'boolean'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $relations = ['category', 'unit'];

        if (class_exists(ProductBatch::class)) {
            $relations['productBatches'] = function ($query) {
                $query->orderByRaw('expiration_date ASC NULLS LAST')
                    ->latest('id');
            };
        }

        $product->load($relations);

        if (!class_exists(ProductBatch::class)) {
            $product->setRelation('productBatches', collect());
        }

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'unit_id' => ['required', 'exists:units,id'],
            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'reorder_level' => ['required', 'numeric', 'min:0'],
            'requires_expiration' => ['required', 'boolean'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $hasBatches = class_exists(ProductBatch::class)
            ? $product->productBatches()->exists()
            : DB::table('product_batches')->where('product_id', $product->id)->exists();

        $hasPurchaseItems = class_exists(PurchaseItem::class)
            ? $product->purchaseItems()->exists()
            : DB::table('purchase_items')->where('product_id', $product->id)->exists();

        $hasSaleItems = class_exists(SaleItem::class)
            ? $product->saleItems()->exists()
            : DB::table('sale_items')->where('product_id', $product->id)->exists();

        $hasStockMovements = class_exists(StockMovement::class)
            ? $product->stockMovements()->exists()
            : DB::table('stock_movements')->where('product_id', $product->id)->exists();

        if ($hasBatches || $hasPurchaseItems || $hasSaleItems || $hasStockMovements) {
            return redirect()
                ->route('products.index')
                ->with('error', 'This product cannot be deleted because inventory or transaction records are associated with it.');
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
