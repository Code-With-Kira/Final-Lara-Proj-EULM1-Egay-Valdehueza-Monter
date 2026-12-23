<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in(['draft', 'completed', 'cancelled']),
            ],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $sales = Sale::with(['customer', 'user'])
            ->when(!empty($filters['search']), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('invoice_number', 'ilike', "%{$search}%")
                        ->orWhereHas('customer', function ($customerQuery) use ($search) {
                            $customerQuery->where('name', 'ilike', "%{$search}%")
                                ->orWhere('customer_code', 'ilike', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filters['status']), function ($query) use ($filters) {
                $query->where('status', $filters['status']);
            })
            ->when(!empty($filters['date_from']), function ($query) use ($filters) {
                $query->whereDate('sale_date', '>=', $filters['date_from']);
            })
            ->when(!empty($filters['date_to']), function ($query) use ($filters) {
                $query->whereDate('sale_date', '<=', $filters['date_to']);
            })
            ->latest('sale_date')
            ->paginate(10)
            ->withQueryString();

        $customers = Customer::where('status', 'active')
            ->orderBy('name')
            ->get();

        $products = Product::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('sales.index', compact('sales', 'customers', 'products'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')
            ->orderBy('name')
            ->get();

        $products = Product::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('sales.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'sale_date' => ['required', 'date'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
        ]);

        DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $saleItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->status !== 'active') {
                    abort(422, "Product {$product->name} is not active.");
                }

                $quantity = (float) $item['quantity'];

                if (round($quantity * 1000) !== $quantity * 1000) {
                    abort(422, 'Product quantities must have no more than three decimal places.');
                }

                $unitPrice = (float) $product->selling_price;
                $lineSubtotal = round($quantity * $unitPrice, 2);

                $subtotal += $lineSubtotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discount = round((float) ($validated['discount_amount'] ?? 0), 2);

            if ($discount > $subtotal) {
                abort(422, 'Discount cannot exceed the sale subtotal.');
            }

            $sale = Sale::create([
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => Auth::id(),
                'invoice_number' => $this->generateInvoiceNumber(),
                'sale_date' => $validated['sale_date'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => round($subtotal - $discount, 2),
                'status' => 'draft',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($saleItems as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        });

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sale draft created successfully. Record its payments before completing the sale.');
    }

    public function show(Sale $sale)
    {
        $sale->load([
            'customer',
            'user',
            'saleItems.product',
            'saleItems.saleItemBatches.productBatch',
            'payments',
        ]);

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        if (
            $sale->status !== 'draft'
            || $sale->payments()->exists()
            || $sale->saleItems()->whereHas('saleItemBatches')->exists()
        ) {
            return redirect()
                ->route('sales.show', $sale)
                ->with('error', 'Only draft sales without payments or stock allocations can be edited.');
        }

        $sale->load('saleItems');

        $customers = Customer::orderBy('name')->get();
        $products = Product::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('sales.edit', compact('sale', 'customers', 'products'));
    }

    public function update(Request $request, Sale $sale)
    {
        if (
            $sale->status !== 'draft'
            || $sale->payments()->exists()
            || $sale->saleItems()->whereHas('saleItemBatches')->exists()
        ) {
            return redirect()
                ->route('sales.show', $sale)
                ->with('error', 'Only draft sales without payments or stock allocations can be edited.');
        }

        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'sale_date' => ['required', 'date'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
        ]);

        DB::transaction(function () use ($sale, $validated) {
            $subtotal = 0;
            $saleItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($product->status !== 'active') {
                    abort(422, "Product {$product->name} is not active.");
                }

                $quantity = (float) $item['quantity'];

                if (round($quantity * 1000) !== $quantity * 1000) {
                    abort(422, 'Product quantities must have no more than three decimal places.');
                }

                $unitPrice = (float) $product->selling_price;
                $lineSubtotal = round($quantity * $unitPrice, 2);

                $subtotal += $lineSubtotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discount = round((float) ($validated['discount_amount'] ?? 0), 2);

            if ($discount > $subtotal) {
                abort(422, 'Discount cannot exceed the sale subtotal.');
            }

            $sale->update([
                'customer_id' => $validated['customer_id'] ?? null,
                'sale_date' => $validated['sale_date'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => round($subtotal - $discount, 2),
                'notes' => $validated['notes'] ?? null,
            ]);

            $sale->saleItems()->delete();

            foreach ($saleItems as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Sale draft updated successfully.');
    }

    public function destroy(Sale $sale)
    {
        if (
            $sale->status !== 'draft'
            || $sale->payments()->exists()
            || $sale->saleItems()->whereHas('saleItemBatches')->exists()
        ) {
            return redirect()
                ->route('sales.index')
                ->with('error', 'Only draft sales without payments or stock allocations can be cancelled.');
        }

        $sale->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sale cancelled successfully.');
    }

    private function generateInvoiceNumber(): string
    {
        do {
            $number = 'INV-' . now()->format('YmdHis') . '-' . strtoupper(substr(uniqid(), -5));
        } while (Sale::where('invoice_number', $number)->exists());

        return $number;
    }
}
