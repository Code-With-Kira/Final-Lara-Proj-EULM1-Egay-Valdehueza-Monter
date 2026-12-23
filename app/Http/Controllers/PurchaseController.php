<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $dateToRules = ['nullable', 'date'];
        if ($request->filled('date_from')) {
            $dateToRules[] = 'after_or_equal:date_from';
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in(['draft', 'ordered', 'received', 'cancelled']),
            ],
            'date_from' => ['nullable', 'date'],
            'date_to' => $dateToRules,
        ]);

        $purchases = Purchase::with(['supplier', 'user'])
            ->when(!empty($filters['search']), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('purchase_number', 'ilike', "%{$search}%")
                        ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                            $supplierQuery->where('name', 'ilike', "%{$search}%")
                                ->orWhere('supplier_code', 'ilike', "%{$search}%");
                        });
                });
            })
            ->when(!empty($filters['status']), function ($query) use ($filters) {
                $query->where('status', $filters['status']);
            })
            ->when(!empty($filters['date_from']), function ($query) use ($filters) {
                $query->whereDate('purchase_date', '>=', $filters['date_from']);
            })
            ->when(!empty($filters['date_to']), function ($query) use ($filters) {
                $query->whereDate('purchase_date', '<=', $filters['date_to']);
            })
            ->latest('purchase_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $suppliers = Supplier::where('status', 'active')
            ->orderBy('name')
            ->get();

        $products = Product::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('purchases.index', compact('purchases', 'suppliers', 'products'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 'active')
            ->orderBy('name')
            ->get();

        $products = Product::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $preparedItems = collect($validated['items'])->map(function (array $item) {
            $quantity = (float) $item['quantity'];
            $unitCost = (float) $item['unit_cost'];

            return [
                'product_id' => (int) $item['product_id'],
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'subtotal' => round($quantity * $unitCost, 2),
            ];
        });

        $subtotal = round((float) $preparedItems->sum('subtotal'), 2);
        $discount = round((float) ($validated['discount_amount'] ?? 0), 2);

        if ($discount > $subtotal) {
            return back()
                ->withInput()
                ->withErrors(['discount_amount' => 'Discount cannot exceed the purchase subtotal.']);
        }

        $totalAmount = round($subtotal - $discount, 2);

        DB::transaction(function () use ($validated, $preparedItems, $subtotal, $discount, $totalAmount) {
            $purchase = Purchase::create([
                'supplier_id' => $validated['supplier_id'],
                'user_id' => Auth::id(),
                'purchase_number' => $this->generatePurchaseNumber(),
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => $totalAmount,
                'status' => 'draft',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        });

        return redirect()
            ->route('purchases.index')
            ->with('success', 'Purchase created successfully.');
    }

    public function show(Purchase $purchase)
    {
        $relations = [
            'supplier',
            'user',
            'purchaseItems.product',
            'purchaseItems.productBatches',
        ];

        if (class_exists(Payment::class)) {
            $relations[] = 'payments';
        }

        $purchase->load($relations);

        if (!class_exists(Payment::class)) {
            $purchase->setRelation('payments', collect());
        }

        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        if (!$purchase->isEditable()) {
            return redirect()
                ->route('purchases.show', $purchase)
                ->with('error', 'This purchase can no longer be edited.');
        }

        $purchase->load('purchaseItems');

        $suppliers = Supplier::orderBy('name')->get();
        $existingProductIds = $purchase->purchaseItems->pluck('product_id');

        $products = Product::query()
            ->where('status', 'active')
            ->when($existingProductIds->isNotEmpty(), function ($query) use ($existingProductIds) {
                $query->orWhereIn('id', $existingProductIds);
            })
            ->orderBy('name')
            ->get();

        return view('purchases.edit', compact('purchase', 'suppliers', 'products'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        if (!$purchase->isEditable()) {
            return redirect()
                ->route('purchases.show', $purchase)
                ->with('error', 'This purchase can no longer be edited.');
        }

        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['draft', 'ordered'])],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $preparedItems = collect($validated['items'])->map(function (array $item) {
            $quantity = (float) $item['quantity'];
            $unitCost = (float) $item['unit_cost'];

            return [
                'product_id' => (int) $item['product_id'],
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'subtotal' => round($quantity * $unitCost, 2),
            ];
        });

        $subtotal = round((float) $preparedItems->sum('subtotal'), 2);
        $discount = round((float) ($validated['discount_amount'] ?? 0), 2);

        if ($discount > $subtotal) {
            return back()
                ->withInput()
                ->withErrors(['discount_amount' => 'Discount cannot exceed the purchase subtotal.']);
        }

        $totalAmount = round($subtotal - $discount, 2);

        DB::transaction(function () use ($purchase, $validated, $preparedItems, $subtotal, $discount, $totalAmount) {
            $purchase->update([
                'supplier_id' => $validated['supplier_id'],
                'purchase_date' => $validated['purchase_date'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => $totalAmount,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $purchase->purchaseItems()->delete();

            foreach ($preparedItems as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        });

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', 'Purchase updated successfully.');
    }

    public function destroy(Purchase $purchase)
    {
        if (!$purchase->isEditable()) {
            return redirect()
                ->route('purchases.index')
                ->with('error', 'This purchase cannot be cancelled.');
        }

        $purchase->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('purchases.index')
            ->with('success', 'Purchase cancelled successfully.');
    }

    private function generatePurchaseNumber(): string
    {
        do {
            $number = 'PUR-' . now()->format('YmdHis') . '-' . strtoupper(substr(uniqid('', true), -5));
        } while (Purchase::where('purchase_number', $number)->exists());

        return $number;
    }
}
