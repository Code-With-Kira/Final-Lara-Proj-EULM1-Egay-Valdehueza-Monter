<x-app-layout>
    @php
        $availableStock = $product->eligibleAvailableStock();
        $isLowStock = $product->status === 'active'
            && $availableStock <= (float) $product->reorder_level;
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <a href="{{ route('products.index') }}" class="text-sm text-green-700 hover:underline">
                    ← Back to Products
                </a>
                <h1 class="mt-3 text-2xl font-bold text-gray-800">Product Details</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $product->sku }}</p>
            </div>

            <a href="{{ route('products.edit', $product) }}"
                class="rounded-lg bg-green-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-green-800">
                Edit Product
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b pb-5">
                <div>
                    <p class="text-sm text-gray-500">Product Name</p>
                    <h2 class="mt-1 text-xl font-bold text-gray-800">{{ $product->name }}</h2>
                </div>

                <span class="rounded-full px-3 py-1 text-xs font-semibold
                    {{ $product->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ ucfirst($product->status) }}
                </span>
            </div>

            <dl class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-sm text-gray-500">SKU</dt>
                    <dd class="mt-1 font-medium text-gray-800">{{ $product->sku }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Category</dt>
                    <dd class="mt-1 text-gray-800">{{ $product->category?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Unit</dt>
                    <dd class="mt-1 text-gray-800">
                        {{ $product->unit?->name ?? '—' }}
                        @if ($product->unit)
                            ({{ $product->unit->abbreviation }})
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Selling Price</dt>
                    <dd class="mt-1 font-semibold text-gray-800">
                        ₱{{ number_format((float) $product->selling_price, 2) }}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Available Stock (Batch-Derived)</dt>
                    <dd class="mt-1 font-semibold {{ $isLowStock ? 'text-amber-700' : 'text-green-700' }}">
                        {{ number_format($availableStock, 3) }}
                        {{ $product->unit?->abbreviation }}
                        @if ($isLowStock)
                            <span class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">
                                Low Stock
                            </span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Reorder Level</dt>
                    <dd class="mt-1 text-gray-800">
                        {{ number_format((float) $product->reorder_level, 3) }}
                        {{ $product->unit?->abbreviation }}
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Expiration Tracking</dt>
                    <dd class="mt-1 text-gray-800">
                        {{ $product->requires_expiration ? 'Required' : 'Not Required' }}
                    </dd>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <dt class="text-sm text-gray-500">Description</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-800">
                        {{ $product->description ?: 'No description provided.' }}
                    </dd>
                </div>
            </dl>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-gray-800">Product Batches</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Batch-level inventory associated with this product. Expired or depleted batches are excluded from eligible available stock.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Batch Number</th>
                            <th class="px-4 py-3">Expiration Date</th>
                            <th class="px-4 py-3 text-right">Quantity Remaining</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($product->productBatches as $batch)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $batch->batch_number }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $batch->expiration_date?->format('M d, Y') ?? 'No expiration date' }}
                                </td>
                                <td class="px-4 py-3 text-right text-gray-800">
                                    {{ number_format((float) $batch->quantity_remaining, 3) }}
                                    {{ $product->unit?->abbreviation }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ ucwords(str_replace('_', ' ', $batch->status)) }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('product-batches.show', $batch) }}"
                                        class="font-medium text-green-700 hover:underline">
                                        View Batch
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                    No batches have been recorded for this product.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
