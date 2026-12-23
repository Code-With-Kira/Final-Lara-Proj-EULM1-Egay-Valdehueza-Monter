<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Batch Details</h2>
                <p class="mt-1 text-sm text-gray-500">{{ $productBatch->batch_number }}</p>
            </div>

            <a href="{{ route('product-batches.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to Batches
            </a>
        </div>
    </x-slot>

    @php
        $statusClasses = [
            'available' => 'bg-green-100 text-green-800',
            'depleted' => 'bg-gray-100 text-gray-700',
            'expired' => 'bg-red-100 text-red-800',
            'quarantined' => 'bg-yellow-100 text-yellow-800',
            'written_off' => 'bg-purple-100 text-purple-800',
        ];
    @endphp

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Quantity Received</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ number_format((float) $productBatch->quantity_received, 3) }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Quantity Remaining</p>
                <p class="mt-2 text-2xl font-bold text-green-700">
                    {{ number_format((float) $productBatch->quantity_remaining, 3) }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Unit Cost</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">
                    ₱{{ number_format((float) $productBatch->unit_cost, 4) }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Batch Status</p>
                <span class="mt-3 inline-block rounded-full px-3 py-1 text-sm font-semibold {{ $statusClasses[$productBatch->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ ucwords(str_replace('_', ' ', $productBatch->status)) }}
                </span>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-gray-900">Batch Information</h3>

            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Batch Number</p>
                    <p class="mt-1 font-medium text-gray-900">{{ $productBatch->batch_number }}</p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Product</p>
                    <p class="mt-1 font-medium text-gray-900">{{ $productBatch->product?->name ?? 'Unknown product' }}</p>
                    <p class="text-xs text-gray-500">{{ $productBatch->product?->sku ?? 'No SKU' }}</p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Manufacturing Date</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $productBatch->manufacturing_date?->format('M d, Y') ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Expiration Date</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $productBatch->expiration_date?->format('M d, Y') ?? 'No expiration date' }}
                        @if ($productBatch->isExpired())
                            <span class="ml-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">
                                Expired
                            </span>
                        @endif
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Created At</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $productBatch->created_at?->format('M d, Y h:i A') ?? '—' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="font-semibold text-gray-900">Source Purchase</h3>

                @if ($productBatch->purchaseItem?->purchase)
                    <a href="{{ route('purchases.show', $productBatch->purchaseItem->purchase) }}"
                       class="text-sm font-medium text-green-700 hover:text-green-900">
                        View Purchase
                    </a>
                @endif
            </div>

            @if ($productBatch->purchaseItem?->purchase)
                <div class="mt-3 text-sm text-gray-700">
                    <p>Purchase: {{ $productBatch->purchaseItem->purchase->purchase_number }}</p>
                    <p class="mt-1">
                        Purchase Date:
                        {{ $productBatch->purchaseItem->purchase->purchase_date?->format('M d, Y') ?? '—' }}
                    </p>
                </div>
            @else
                <p class="mt-3 text-sm text-gray-500">This batch has no linked purchase record. It may be opening stock.</p>
            @endif
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 p-5">
                <h3 class="font-semibold text-gray-900">Stock Movements for This Batch</h3>
                <p class="mt-1 text-sm text-gray-500">Recorded inventory changes associated with this batch.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Movement</th>
                            <th class="px-4 py-3 text-right">Quantity</th>
                            <th class="px-4 py-3 text-right">Previous</th>
                            <th class="px-4 py-3 text-right">New Stock</th>
                            <th class="px-4 py-3">Recorded By</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($productBatch->stockMovements as $movement)
                            <tr>
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $movement->movement_date?->format('M d, Y h:i A') ?? '—' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ ucwords(str_replace('_', ' ', $movement->movement_type)) }}
                                </td>
                                <td class="px-4 py-3 text-right text-gray-700">
                                    {{ number_format((float) $movement->quantity, 3) }}
                                </td>
                                <td class="px-4 py-3 text-right text-gray-700">
                                    {{ number_format((float) $movement->previous_stock, 3) }}
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-gray-900">
                                    {{ number_format((float) $movement->new_stock, 3) }}
                                </td>
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $movement->user?->name ?? 'Unknown' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    No stock movements recorded for this batch.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
