<?php

namespace App\Http\Controllers;

use App\Models\ProductBatch;
use App\Models\Sale;
use App\Models\SaleItemBatch;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class SaleCompletionController extends Controller
{
    public function create(Sale $sale)
    {
        if ($sale->status !== 'draft') {
            return redirect()
                ->route('sales.show', $sale)
                ->with('error', 'Only draft sales can be completed.');
        }

        $sale->load(['saleItems.product', 'payments']);

        $confirmedPayments = $sale->payments
            ->where('status', 'confirmed')
            ->sum('amount');

        $remainingAmount = max(
            0,
            round((float) $sale->total_amount - (float) $confirmedPayments, 2)
        );

        return view('sales.complete', compact(
            'sale',
            'confirmedPayments',
            'remainingAmount'
        ));
    }

    public function store(Request $request, Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            // Lock the sale so two requests cannot complete it simultaneously.
            $lockedSale = Sale::whereKey($sale->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSale->status !== 'draft') {
                throw ValidationException::withMessages([
                    'sale' => 'This sale is no longer eligible for completion.',
                ]);
            }

            // Only confirmed payments count toward the sale total.
            $confirmedPayments = $lockedSale->payments()
                ->where('status', 'confirmed')
                ->lockForUpdate()
                ->get();

            $confirmedTotal = round(
                (float) $confirmedPayments->sum('amount'),
                2
            );

            $saleTotal = round((float) $lockedSale->total_amount, 2);

            if ($confirmedTotal > $saleTotal) {
                throw ValidationException::withMessages([
                    'payments' => 'Confirmed payments exceed the sale total. Please review the payment records.',
                ]);
            }

            if ($confirmedTotal < $saleTotal) {
                $remaining = number_format($saleTotal - $confirmedTotal, 2);

                throw ValidationException::withMessages([
                    'payments' => "The sale cannot be completed. Confirmed payments are insufficient. Remaining balance: PHP {$remaining}.",
                ]);
            }

            $saleItems = $lockedSale->saleItems()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($saleItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'sale' => 'A sale must contain at least one item.',
                ]);
            }

            foreach ($saleItems as $saleItem) {
                $remainingToAllocate = (int) round(
                    (float) $saleItem->quantity * 1000
                );

                if ($remainingToAllocate <= 0) {
                    throw ValidationException::withMessages([
                        'sale' => 'A sale item has an invalid quantity.',
                    ]);
                }

                // FEFO: earliest expiration date first.
                // Batches without an expiration date are considered last.
                $batches = ProductBatch::where('product_id', $saleItem->product_id)
                    ->where('status', 'available')
                    ->where('quantity_remaining', '>', 0)
                    ->where(function ($query) {
                        $query->whereNull('expiration_date')
                            ->orWhereDate('expiration_date', '>=', today());
                    })
                    ->orderByRaw('expiration_date ASC NULLS LAST')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $availableQuantity = (int) round(
                    (float) $batches->sum('quantity_remaining') * 1000
                );

                if ($availableQuantity < $remainingToAllocate) {
                    $productName = $saleItem->product()->value('name');

                    throw ValidationException::withMessages([
                        'stock' => "Insufficient eligible stock for {$productName}. Required: "
                            . number_format($remainingToAllocate / 1000, 3)
                            . ', available: '
                            . number_format($availableQuantity / 1000, 3)
                            . '.',
                    ]);
                }

                foreach ($batches as $batch) {
                    if ($remainingToAllocate <= 0) {
                        break;
                    }

                    $previousStock = (int) round(
                        (float) $batch->quantity_remaining * 1000
                    );

                    $allocatedQuantity = min(
                        $previousStock,
                        $remainingToAllocate
                    );

                    $newStock = $previousStock - $allocatedQuantity;

                    $allocation = SaleItemBatch::create([
                        'sale_item_id' => $saleItem->id,
                        'product_batch_id' => $batch->id,
                        'quantity' => $this->formatQuantity($allocatedQuantity),
                    ]);

                    $batch->update([
                        'quantity_remaining' => $this->formatQuantity($newStock),
                        'status' => $newStock === 0 ? 'depleted' : 'available',
                    ]);

                    StockMovement::create([
                        'product_id' => $saleItem->product_id,
                        'product_batch_id' => $batch->id,
                        'user_id' => Auth::id(),
                        'purchase_item_id' => null,
                        'sale_item_batch_id' => $allocation->id,
                        'movement_type' => 'sale_out',
                        'quantity' => $this->formatQuantity($allocatedQuantity),
                        'previous_stock' => $this->formatQuantity($previousStock),
                        'new_stock' => $this->formatQuantity($newStock),
                        'reason' => 'Sale completion: ' . $lockedSale->invoice_number,
                        'movement_date' => now(),
                    ]);

                    $remainingToAllocate -= $allocatedQuantity;
                }

                if ($remainingToAllocate > 0) {
                    throw ValidationException::withMessages([
                        'stock' => 'The system could not allocate the complete quantity for a sale item.',
                    ]);
                }
            }

            // Mark completed only after every item has been allocated.
            $lockedSale->update([
                'status' => 'completed',
            ]);
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Sale completed successfully. Stock has been deducted using FEFO allocation.');
    }

    private function formatQuantity(int $quantity): string
    {
        return number_format($quantity / 1000, 3, '.', '');
    }
}
