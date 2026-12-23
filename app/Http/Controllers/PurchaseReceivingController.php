<?php

namespace App\Http\Controllers;

use App\Models\ProductBatch;
use App\Models\Purchase;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseReceivingController extends Controller
{
    public function create(Purchase $purchase)
    {
        if (!$purchase->isReceivable()) {
            return redirect()
                ->route('purchases.show', $purchase)
                ->with('error', 'Only ordered and not-yet-received purchases can be received.');
        }

        $purchase->load(['supplier', 'purchaseItems.product']);

        if ($purchase->purchaseItems->isEmpty()) {
            return redirect()
                ->route('purchases.show', $purchase)
                ->with('error', 'This purchase has no items to receive.');
        }

        return view('purchases.receive', compact('purchase'));
    }

    public function store(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_item_id' => [
                'required',
                'integer',
                'distinct',
                'exists:purchase_items,id',
            ],
            'items.*.batch_number' => ['required', 'string', 'max:100'],
            'items.*.manufacturing_date' => ['nullable', 'date'],
            'items.*.expiration_date' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($purchase, $validated) {
            $lockedPurchase = Purchase::whereKey($purchase->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedPurchase->status !== 'ordered'
                || $lockedPurchase->received_at !== null
            ) {
                throw ValidationException::withMessages([
                    'purchase' => 'This purchase is not eligible for receiving.',
                ]);
            }

            $purchaseItems = $lockedPurchase->purchaseItems()
                ->with('product')
                ->lockForUpdate()
                ->get();

            if ($purchaseItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'This purchase has no items to receive.',
                ]);
            }

            $submittedItems = collect($validated['items'])
                ->keyBy(fn (array $item) => (int) $item['purchase_item_id']);

            if ($submittedItems->count() !== $purchaseItems->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Every purchase item must have exactly one receiving batch.',
                ]);
            }

            foreach ($purchaseItems as $purchaseItem) {
                $receivingItem = $submittedItems->get((int) $purchaseItem->id);

                if (!$receivingItem) {
                    throw ValidationException::withMessages([
                        'items' => 'The receiving details do not match the purchase items.',
                    ]);
                }

                $product = $purchaseItem->product;
                $batchNumber = trim((string) $receivingItem['batch_number']);
                $manufacturingDate = !empty($receivingItem['manufacturing_date'])
                    ? $receivingItem['manufacturing_date']
                    : null;
                $expirationDate = !empty($receivingItem['expiration_date'])
                    ? $receivingItem['expiration_date']
                    : null;

                if ($batchNumber === '') {
                    throw ValidationException::withMessages([
                        'items' => "A batch number is required for {$product->name}.",
                    ]);
                }

                if ($product->requires_expiration && $expirationDate === null) {
                    throw ValidationException::withMessages([
                        'items' => "An expiration date is required for {$product->name}.",
                    ]);
                }

                if (
                    $manufacturingDate !== null
                    && $expirationDate !== null
                    && Carbon::parse($expirationDate)->lt(Carbon::parse($manufacturingDate))
                ) {
                    throw ValidationException::withMessages([
                        'items' => "The expiration date for {$product->name} must be on or after the manufacturing date.",
                    ]);
                }

                $batchExists = ProductBatch::where('product_id', $product->id)
                    ->where('batch_number', $batchNumber)
                    ->exists();

                if ($batchExists) {
                    throw ValidationException::withMessages([
                        'items' => "Batch number {$batchNumber} already exists for {$product->name}.",
                    ]);
                }

                $quantity = $purchaseItem->quantity;

                $batch = ProductBatch::create([
                    'product_id' => $product->id,
                    'purchase_item_id' => $purchaseItem->id,
                    'batch_number' => $batchNumber,
                    'manufacturing_date' => $manufacturingDate,
                    'expiration_date' => $expirationDate,
                    'quantity_received' => $quantity,
                    'quantity_remaining' => $quantity,
                    'unit_cost' => $purchaseItem->unit_cost,
                    'status' => 'available',
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'product_batch_id' => $batch->id,
                    'user_id' => Auth::id(),
                    'purchase_item_id' => $purchaseItem->id,
                    'sale_item_batch_id' => null,
                    'movement_type' => 'purchase_in',
                    'quantity' => $quantity,
                    'previous_stock' => 0,
                    'new_stock' => $quantity,
                    'reason' => 'Purchase receiving: ' . $lockedPurchase->purchase_number,
                    'movement_date' => now(),
                ]);
            }

            $lockedPurchase->update([
                'status' => 'received',
                'received_at' => now(),
            ]);
        });

        return redirect()
            ->route('purchases.show', $purchase)
            ->with('success', 'Purchase received successfully. Inventory batches and stock movements have been recorded.');
    }
}
