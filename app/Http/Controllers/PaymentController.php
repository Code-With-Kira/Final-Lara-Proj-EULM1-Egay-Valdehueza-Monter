<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Display payment records with search and filters.
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'payment_method' => [
                'nullable',
                Rule::in([
                    'cash',
                    'gcash',
                    'maya',
                    'bank_transfer',
                    'card',
                    'other',
                ]),
            ],
            'status' => [
                'nullable',
                Rule::in(['pending', 'confirmed', 'cancelled']),
            ],
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
        ]);

        $payments = Payment::with([
            'sale',
            'purchase',
            'user',
        ])
            ->when(!empty($filters['search']), function ($query) use ($filters) {
                $search = $filters['search'];

                $query->where(function ($query) use ($search) {
                    $query->where('reference_number', 'ilike', "%{$search}%")
                        ->orWhereHas('sale', function ($saleQuery) use ($search) {
                            $saleQuery->where(
                                'invoice_number',
                                'ilike',
                                "%{$search}%"
                            );
                        })
                        ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                            $purchaseQuery->where(
                                'purchase_number',
                                'ilike',
                                "%{$search}%"
                            );
                        });
                });
            })
            ->when(!empty($filters['payment_method']), function ($query) use ($filters) {
                $query->where('payment_method', $filters['payment_method']);
            })
            ->when(!empty($filters['status']), function ($query) use ($filters) {
                $query->where('status', $filters['status']);
            })
            ->when(!empty($filters['date_from']), function ($query) use ($filters) {
                $query->whereDate('payment_date', '>=', $filters['date_from']);
            })
            ->when(!empty($filters['date_to']), function ($query) use ($filters) {
                $query->whereDate('payment_date', '<=', $filters['date_to']);
            })
            ->latest('payment_date')
            ->paginate(15)
            ->withQueryString();

        $sales = Sale::where('status', 'draft')
            ->orderByDesc('sale_date')
            ->get();

        $purchases = Purchase::whereIn('status', [
            'draft',
            'ordered',
            'received',
        ])
            ->orderByDesc('purchase_date')
            ->get();

        return view('payments.index', compact('payments', 'sales', 'purchases'));
    }

    /**
     * Display the payment creation form.
     */
    public function create()
    {
        $sales = Sale::where('status', 'draft')
            ->orderByDesc('sale_date')
            ->get();

        $purchases = Purchase::whereIn('status', [
            'draft',
            'ordered',
            'received',
        ])
            ->orderByDesc('purchase_date')
            ->get();

        return view('payments.create', compact('sales', 'purchases'));
    }

    /**
     * Store a new pending payment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id' => [
                'nullable',
                'integer',
                'exists:sales,id',
                'required_without:purchase_id',
            ],
            'purchase_id' => [
                'nullable',
                'integer',
                'exists:purchases,id',
                'required_without:sale_id',
            ],
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
            'payment_method' => [
                'required',
                Rule::in([
                    'cash',
                    'gcash',
                    'maya',
                    'bank_transfer',
                    'card',
                    'other',
                ]),
            ],
            'reference_number' => [
                'nullable',
                'string',
                'max:255',
            ],
            'payment_date' => [
                'required',
                'date',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        if (
            !empty($validated['sale_id']) &&
            !empty($validated['purchase_id'])
        ) {
            throw ValidationException::withMessages([
                'sale_id' => 'A payment must belong to either a sale or a purchase, not both.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            $this->lockAndValidatePaymentTarget(
                $validated['sale_id'] ?? null,
                $validated['purchase_id'] ?? null
            );

            Payment::create([
                'sale_id' => $validated['sale_id'] ?? null,
                'purchase_id' => $validated['purchase_id'] ?? null,
                'user_id' => Auth::id(),
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'status' => 'pending',
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment record created successfully. It is currently pending confirmation.');
    }

    /**
     * Display an individual payment.
     */
    public function show(Payment $payment)
    {
        $payment->load([
            'sale',
            'purchase',
            'user',
        ]);

        return view('payments.show', compact('payment'));
    }

    /**
     * Display the pending payment edit form.
     */
    public function edit(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return redirect()
                ->route('payments.show', $payment)
                ->with('error', 'Only pending payments can be edited.');
        }

        $payment->load(['sale', 'purchase']);

        return view('payments.edit', compact('payment'));
    }

    /**
     * Update a pending payment or confirm/cancel it.
     */
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],
            'payment_method' => [
                'required',
                Rule::in([
                    'cash',
                    'gcash',
                    'maya',
                    'bank_transfer',
                    'card',
                    'other',
                ]),
            ],
            'reference_number' => [
                'nullable',
                'string',
                'max:255',
            ],
            'payment_date' => [
                'required',
                'date',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
            'status' => [
                'required',
                Rule::in(['pending', 'confirmed', 'cancelled']),
            ],
        ]);

        DB::transaction(function () use ($payment, $validated) {
            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'This payment has already been confirmed or cancelled and cannot be changed.',
                ]);
            }

            $this->lockAndValidatePaymentTarget(
                $lockedPayment->sale_id,
                $lockedPayment->purchase_id
            );

            if ($validated['status'] === 'confirmed') {
                $this->validatePaymentCoverage(
                    $lockedPayment,
                    (float) $validated['amount']
                );
            }

            $lockedPayment->update([
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Payment updated successfully.');
    }

    /**
     * Cancel a pending payment.
     * Financial records are not physically deleted.
     */
    public function destroy(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => 'Only pending payments can be cancelled.',
                ]);
            }

            $this->lockAndValidatePaymentTarget(
                $lockedPayment->sale_id,
                $lockedPayment->purchase_id
            );

            $lockedPayment->update([
                'status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment cancelled successfully.');
    }

    /**
     * Lock and validate the sale or purchase associated with a payment.
     */
    private function lockAndValidatePaymentTarget(
        ?int $saleId,
        ?int $purchaseId
    ): void {
        if (($saleId !== null) === ($purchaseId !== null)) {
            throw ValidationException::withMessages([
                'payment' => 'A payment must be associated with exactly one sale or purchase.',
            ]);
        }

        if ($saleId !== null) {
            $sale = Sale::whereKey($saleId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($sale->status !== 'draft') {
                throw ValidationException::withMessages([
                    'sale_id' => 'Payments can only be added to draft sales.',
                ]);
            }
        }

        if ($purchaseId !== null) {
            $purchase = Purchase::whereKey($purchaseId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($purchase->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'purchase_id' => 'Payments cannot be added to cancelled purchases.',
                ]);
            }
        }
    }

    /**
     * Prevent confirmed payments from exceeding the sale or purchase total.
     */
    private function validatePaymentCoverage(
        Payment $payment,
        float $newAmount
    ): void {
        if ($payment->sale_id !== null) {
            $totalAmount = (float) Sale::whereKey($payment->sale_id)
                ->value('total_amount');

            $confirmedAmount = (float) Payment::where('sale_id', $payment->sale_id)
                ->where('status', 'confirmed')
                ->where('id', '!=', $payment->id)
                ->lockForUpdate()
                ->get()
                ->sum('amount');
        } else {
            $totalAmount = (float) Purchase::whereKey($payment->purchase_id)
                ->value('total_amount');

            $confirmedAmount = (float) Payment::where('purchase_id', $payment->purchase_id)
                ->where('status', 'confirmed')
                ->where('id', '!=', $payment->id)
                ->lockForUpdate()
                ->get()
                ->sum('amount');
        }

        $newConfirmedTotal = round($confirmedAmount + $newAmount, 2);

        if ($newConfirmedTotal > round($totalAmount, 2)) {
            $remaining = max(
                0,
                round($totalAmount - $confirmedAmount, 2)
            );

            throw ValidationException::withMessages([
                'amount' => 'This payment exceeds the remaining balance of PHP '
                    . number_format($remaining, 2)
                    . '.',
            ]);
        }
    }
}
