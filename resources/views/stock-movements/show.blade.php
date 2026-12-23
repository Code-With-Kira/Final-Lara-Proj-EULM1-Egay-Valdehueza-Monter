<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Stock Movement #{{ $stockMovement->id }}</h2>
                <p class="mt-1 text-sm text-gray-500">Inventory movement details and source information.</p>
            </div>

            <a href="{{ route('stock-movements.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back to Movements
            </a>
        </div>
    </x-slot>

    @php
        $isIncoming = $stockMovement->isIncoming();
    @endphp

    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Movement Type</p>
                <p class="mt-2 text-xl font-bold text-gray-900">
                    {{ ucwords(str_replace('_', ' ', $stockMovement->movement_type)) }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Quantity Changed</p>
                <p class="mt-2 text-2xl font-bold {{ $isIncoming ? 'text-green-700' : 'text-red-700' }}">
                    {{ $isIncoming ? '+' : '−' }}{{ number_format((float) $stockMovement->quantity, 3) }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Movement Date</p>
                <p class="mt-2 text-xl font-bold text-gray-900">
                    {{ $stockMovement->movement_date?->format('M d, Y h:i A') ?? '—' }}
                </p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-gray-900">Movement Information</h3>

            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Product</p>
                    <p class="mt-1 font-medium text-gray-900">{{ $stockMovement->product?->name ?? 'Unknown product' }}</p>
                    <p class="text-xs text-gray-500">{{ $stockMovement->product?->sku ?? 'No SKU' }}</p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Batch Number</p>
                    <p class="mt-1 font-medium text-gray-900">{{ $stockMovement->productBatch?->batch_number ?? 'Unknown batch' }}</p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Recorded By</p>
                    <p class="mt-1 font-medium text-gray-900">{{ $stockMovement->user?->name ?? 'Unknown user' }}</p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Previous Stock</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ number_format((float) $stockMovement->previous_stock, 3) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">New Stock</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ number_format((float) $stockMovement->new_stock, 3) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Recorded At</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $stockMovement->created_at?->format('M d, Y h:i A') ?? '—' }}
                    </p>
                </div>
            </div>

            <div class="mt-5 border-t border-gray-100 pt-5">
                <p class="text-xs uppercase tracking-wide text-gray-500">Reason</p>
                <p class="mt-1 whitespace-pre-line text-sm text-gray-700">
                    {{ $stockMovement->reason ?: 'No reason provided.' }}
                </p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-gray-900">Related Transaction</h3>

            @if ($stockMovement->purchaseItem?->purchase)
                <div class="mt-3 rounded-lg bg-gray-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Purchase</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $stockMovement->purchaseItem->purchase->purchase_number }}
                    </p>
                    <a href="{{ route('purchases.show', $stockMovement->purchaseItem->purchase) }}"
                       class="mt-2 inline-block text-sm font-medium text-green-700 hover:text-green-900">
                        View Purchase
                    </a>
                </div>
            @elseif ($stockMovement->saleItemBatch?->saleItem?->sale)
                <div class="mt-3 rounded-lg bg-gray-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Sale</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $stockMovement->saleItemBatch->saleItem->sale->invoice_number }}
                    </p>
                    <a href="{{ route('sales.show', $stockMovement->saleItemBatch->saleItem->sale) }}"
                       class="mt-2 inline-block text-sm font-medium text-green-700 hover:text-green-900">
                        View Sale
                    </a>
                </div>
            @else
                <p class="mt-3 text-sm text-gray-500">
                    No purchase or sale transaction is linked to this movement. It may be an opening stock or inventory adjustment record.
                </p>
            @endif
        </div>
    </div>
</x-app-layout>
