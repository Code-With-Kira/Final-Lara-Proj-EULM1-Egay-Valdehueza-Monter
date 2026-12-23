<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Stock Movements</h2>
            <p class="mt-1 text-sm text-gray-500">Review inventory additions, deductions, and adjustments.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('stock-movements.index') }}"
              class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="search" class="mb-1 block text-sm font-medium text-gray-700">Search</label>
                    <input id="search" name="search" type="text"
                           value="{{ request('search') }}"
                           placeholder="Product, batch, or reason"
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
                    <label for="movement_type" class="mb-1 block text-sm font-medium text-gray-700">Movement Type</label>
                    <select id="movement_type" name="movement_type"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="">All movement types</option>
                        @foreach (['purchase_in', 'sale_out', 'adjustment_in', 'adjustment_out', 'opening_stock', 'return_in', 'write_off'] as $type)
                            <option value="{{ $type }}" @selected(request('movement_type') === $type)>
                                {{ ucwords(str_replace('_', ' ', $type)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date_from" class="mb-1 block text-sm font-medium text-gray-700">Date From</label>
                    <input id="date_from" name="date_from" type="date"
                           value="{{ request('date_from') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>

                <div>
                    <label for="date_to" class="mb-1 block text-sm font-medium text-gray-700">Date To</label>
                    <input id="date_to" name="date_to" type="date"
                           value="{{ request('date_to') }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button type="submit"
                        class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900">
                    Apply Filters
                </button>

                <a href="{{ route('stock-movements.index') }}"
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
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Product / Batch</th>
                            <th class="px-4 py-3">Movement Type</th>
                            <th class="px-4 py-3 text-right">Quantity</th>
                            <th class="px-4 py-3 text-right">Previous Stock</th>
                            <th class="px-4 py-3 text-right">New Stock</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($movements as $movement)
                            @php
                                $isIncoming = $movement->isIncoming();
                            @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $movement->movement_date?->format('M d, Y h:i A') ?? '—' }}
                                </td>

                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900">{{ $movement->product?->name ?? 'Unknown product' }}</p>
                                    <p class="text-xs text-gray-500">
                                        Batch: {{ $movement->productBatch?->batch_number ?? 'Unknown batch' }}
                                    </p>
                                </td>

                                <td class="px-4 py-3">
                                    <span class="font-medium {{ $isIncoming ? 'text-green-700' : 'text-red-700' }}">
                                        {{ ucwords(str_replace('_', ' ', $movement->movement_type)) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-right font-medium {{ $isIncoming ? 'text-green-700' : 'text-red-700' }}">
                                    {{ $isIncoming ? '+' : '−' }}{{ number_format((float) $movement->quantity, 3) }}
                                </td>

                                <td class="px-4 py-3 text-right text-gray-700">
                                    {{ number_format((float) $movement->previous_stock, 3) }}
                                </td>

                                <td class="px-4 py-3 text-right font-medium text-gray-900">
                                    {{ number_format((float) $movement->new_stock, 3) }}
                                </td>

                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('stock-movements.show', $movement) }}"
                                       class="ka-view-action font-medium text-green-700 hover:text-green-900">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                    No stock movements found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($movements->hasPages())
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $movements->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
