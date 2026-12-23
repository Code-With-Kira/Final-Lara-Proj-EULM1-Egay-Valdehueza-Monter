<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Http\Request;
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

    public function show(Purchase $purchase)
    {
        $relations = ['supplier', 'user'];

        if (class_exists(PurchaseItem::class)) {
            $relations[] = 'purchaseItems.product';
            $relations[] = 'purchaseItems.productBatches';
        }

        if (class_exists(Payment::class)) {
            $relations[] = 'payments';
        }

        $purchase->load($relations);

        if (!class_exists(PurchaseItem::class)) {
            $purchase->setRelation('purchaseItems', collect());
        }

        if (!class_exists(Payment::class)) {
            $purchase->setRelation('payments', collect());
        }

        return view('purchases.show', compact('purchase'));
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
}
