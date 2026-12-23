
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Sale Details</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Invoice: {{ $sale->invoice_number }}
                </p>
            </div>

            <a href="{{ route('sales.index') }}"
                class="text-sm font-medium text-green-700 hover:text-green-900">
                Back to Sales
            </a>
        </div>
    </x-slot>

    @php
        $statusColors = [
            'draft' => 'bg-gray-100 text-gray-700',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];

        $confirmedTotal = $sale->payments
            ->where('status', 'confirmed')
            ->sum('amount');

        $remainingAmount = max(
            0,
            round((float) $sale->total_amount - (float) $confirmedTotal, 2)
        );
    @endphp

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Sale Information
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $sale->invoice_number }}
                    </p>
                </div>

                <span class="w-fit rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$sale->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ ucfirst($sale->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">Customer</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $sale->customer->name ?? 'Walk-in Customer' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Sale Date</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $sale->sale_date->format('M d, Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Recorded By</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $sale->user->name ?? 'Unknown user' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Subtotal</p>
                    <p class="mt-1 font-medium text-gray-900">
                        ₱{{ number_format($sale->subtotal, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Discount</p>
                    <p class="mt-1 font-medium text-gray-900">
                        ₱{{ number_format($sale->discount_amount, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Total Amount</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">
                        ₱{{ number_format($sale->total_amount, 2) }}
                    </p>
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <p class="text-sm text-gray-500">Notes</p>
                    <p class="mt-1 text-gray-800">
                        {{ $sale->notes ?: 'No notes provided.' }}
                    </p>
                </div>
            </div>

            @if ($sale->status === 'draft')
                <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-200 pt-5">
                    @if ($sale->payments->isEmpty())
                        <a href="{{ route('sales.edit', $sale) }}"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Edit Sale
                        </a>
                    @endif

                    <a href="{{ route('payments.create', ['sale_id' => $sale->id]) }}"
                        class="rounded-lg border border-green-700 px-4 py-2 text-sm font-medium text-green-700 hover:bg-green-50">
                        Add Payment
                    </a>

                    <a href="{{ route('sales.completion.create', $sale) }}"
                        class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                        Review and Complete Sale
                    </a>
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="font-semibold text-gray-800">Sale Items</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Unit Price</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($sale->saleItems as $item)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <div class="font-medium">{{ $item->product->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->product->sku }}</div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ number_format($item->quantity, 3) }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    ₱{{ number_format($item->unit_price, 4) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                                    ₱{{ number_format($item->subtotal, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                    No sale items found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="font-semibold text-gray-800">Payment Summary</h3>
            </div>

            <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">Sale Total</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">
                        ₱{{ number_format($sale->total_amount, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Confirmed Payments</p>
                    <p class="mt-1 text-lg font-semibold text-green-700">
                        ₱{{ number_format($confirmedTotal, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Remaining Balance</p>
                    <p class="mt-1 text-lg font-semibold {{ $remainingAmount > 0 ? 'text-red-700' : 'text-green-700' }}">
                        ₱{{ number_format($remainingAmount, 2) }}
                    </p>
                </div>
            </div>

            <div class="border-t border-gray-200 px-6 py-4">
                <h4 class="mb-3 font-medium text-gray-800">Payment Records</h4>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Method</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Amount</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse ($sale->payments as $payment)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $payment->payment_date
                                            ? $payment->payment_date->format('M d, Y')
                                            : 'Not specified' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                                    </td>

                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                        ₱{{ number_format($payment->amount, 2) }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-700">
                                        {{ ucfirst($payment->status) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500">
                                        No payment records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if ($sale->status === 'completed')
            <div class="rounded-xl border border-green-200 bg-green-50 p-5">
                <h3 class="font-semibold text-green-900">Sale Completed</h3>
                <p class="mt-1 text-sm text-green-800">
                    This sale has been completed. Its inventory quantities were allocated
                    from eligible product batches and recorded in stock movements.
                </p>
            </div>
        @elseif ($sale->status === 'cancelled')
            <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                <h3 class="font-semibold text-red-900">Sale Cancelled</h3>
                <p class="mt-1 text-sm text-red-800">
                    This sale is cancelled and cannot be completed.
                </p>
            </div>
        @endif
    </div>
</x-app-layout>
