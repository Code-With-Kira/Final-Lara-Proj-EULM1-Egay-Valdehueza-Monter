
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Complete Sale</h2>
            <p class="mt-1 text-sm text-gray-500">
                Review payment coverage before completing invoice {{ $sale->invoice_number }}.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">
                Sale Summary
            </h3>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">Invoice Number</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $sale->invoice_number }}
                    </p>
                </div>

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
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">
                Payment Coverage
            </h3>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">Sale Total</p>
                    <p class="mt-1 text-xl font-semibold text-gray-900">
                        ₱{{ number_format($sale->total_amount, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Confirmed Payments</p>
                    <p class="mt-1 text-xl font-semibold text-green-700">
                        ₱{{ number_format($confirmedPayments, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Remaining Balance</p>
                    <p class="mt-1 text-xl font-semibold {{ $remainingAmount > 0 ? 'text-red-700' : 'text-green-700' }}">
                        ₱{{ number_format($remainingAmount, 2) }}
                    </p>
                </div>
            </div>

            @if ($remainingAmount > 0)
                <div class="mt-5 rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                    <p class="font-medium text-yellow-900">
                        Payment is incomplete.
                    </p>
                    <p class="mt-1 text-sm text-yellow-800">
                        The confirmed payments do not yet cover the full sale amount.
                        Add and confirm the remaining payment before completing this sale.
                    </p>
                </div>
            @else
                <div class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4">
                    <p class="font-medium text-green-900">
                        Payment requirement satisfied.
                    </p>
                    <p class="mt-1 text-sm text-green-800">
                        Confirmed payments cover the sale total. The system will still
                        verify eligible inventory before completing the transaction.
                    </p>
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

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h3 class="mb-4 font-semibold text-gray-800">Confirm Completion</h3>

            <p class="mb-5 text-sm text-gray-600">
                When you complete this sale, the system will allocate eligible product
                batches using FEFO, deduct the allocated quantities, create stock
                movement records, and update the sale status.
            </p>

            <form method="POST" action="{{ route('sales.complete', $sale) }}">
                @csrf

                <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                    <a href="{{ route('sales.show', $sale) }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Back to Sale
                    </a>

                    <button type="submit"
                        @disabled($remainingAmount > 0)
                        onclick="return confirm('Complete this sale and deduct the allocated inventory?')"
                        class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-800 disabled:cursor-not-allowed disabled:opacity-50">
                        Complete Sale
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
