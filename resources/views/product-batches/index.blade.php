<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Product Batches</h2>
            <p class="mt-1 text-sm text-gray-500">Monitor batch quantities, expiration dates, and availability.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('product-batches.index') }}"
              class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="search" class="mb-1 block text-sm font-medium text-gray-700">Search</label>
                    <input id="search" name="search" type="text"
                           value="{{ request('search') }}"
                           placeholder="Batch, product, or SKU"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>

                <div>
                    <label for="product_id" class="mb-1 block text-sm font-medium text-gray-700">Product</label>
                    <select id="product_id" name="product_id"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="">All products</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected((string) request('product_id') === (string) $product->id)>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Batch Status</label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="">All statuses</option>
                        @foreach (['available', 'depleted', 'expired', 'quarantined', 'written_off'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucwords(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="expiration_from" class="mb-1 block text-sm font-medium text-gray-700">Expiration From</label>
                    <input id="expiration_from" name="expiration_from" type="date"
                           value="{{ request('expiration_from') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>

                <div>
                    <label for="expiration_to" class="mb-1 block text-sm font-medium text-gray-700">Expiration To</label>
                    <input id="expiration_to" name="expiration_to" type="date"
                           value="{{ request('expiration_to') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button type="submit"
                        class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900">
                    Apply Filters
                </button>
                <a href="{{ route('product-batches.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Clear
                </a>
            </div>
        </form>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Batch</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3 text-right">Received</th>
                            <th class="px-4 py-3 text-right">Remaining</th>
                            <th class="px-4 py-3">Expiration</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($batches as $batch)
                            @php
                                $statusClasses = [
                                    'available' => 'bg-green-100 text-green-800',
                                    'depleted' => 'bg-gray-100 text-gray-700',
                                    'expired' => 'bg-red-100 text-red-800',
                                    'quarantined' => 'bg-yellow-100 text-yellow-800',
                                    'written_off' => 'bg-purple-100 text-purple-800',
                                ];
                            @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900">{{ $batch->batch_number }}</p>
                                    <p class="text-xs text-gray-500">ID: {{ $batch->id }}</p>
                                </td>

                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900">{{ $batch->product?->name ?? 'Unknown product' }}</p>
                                    <p class="text-xs text-gray-500">{{ $batch->product?->sku ?? 'No SKU' }}</p>
                                </td>

                                <td class="px-4 py-3 text-right text-gray-700">
                                    {{ number_format((float) $batch->quantity_received, 3) }}
                                </td>

                                <td class="px-4 py-3 text-right font-medium text-gray-900">
                                    {{ number_format((float) $batch->quantity_remaining, 3) }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    <span>{{ $batch->expiration_date?->format('M d, Y') ?? 'No expiration date' }}</span>
                                    @if ($batch->isExpired())
                                        <span class="ml-1 inline-block rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">
                                            Expired
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses[$batch->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucwords(str_replace('_', ' ', $batch->status)) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('product-batches.show', $batch) }}"
                                       class="ka-view-action font-medium text-green-700 hover:text-green-900">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                    No product batches found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($batches->hasPages())
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $batches->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
