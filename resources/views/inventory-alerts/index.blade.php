<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Inventory Alerts</h2>
            <p class="mt-1 text-sm text-gray-500">
                Monitor low-stock products and batches approaching or past expiration.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Alert summary --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                <p class="text-sm font-medium text-amber-800">Low Stock Products</p>
                <p class="mt-2 text-3xl font-bold text-amber-700">
                    {{ number_format($alertCounts['low_stock']) }}
                </p>
                <p class="mt-1 text-xs text-amber-700">
                    Products at or below their reorder level
                </p>
            </div>

            <div class="rounded-xl border border-orange-200 bg-orange-50 p-5">
                <p class="text-sm font-medium text-orange-800">Expiring Batches</p>
                <p class="mt-2 text-3xl font-bold text-orange-700">
                    {{ number_format($alertCounts['expiring']) }}
                </p>
                <p class="mt-1 text-xs text-orange-700">
                    Batches approaching expiration
                </p>
            </div>

            <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                <p class="text-sm font-medium text-red-800">Expired Batches</p>
                <p class="mt-2 text-3xl font-bold text-red-700">
                    {{ number_format($alertCounts['expired']) }}
                </p>
                <p class="mt-1 text-xs text-red-700">
                    Expired batches with remaining stock
                </p>
            </div>
        </div>

        {{-- Expiration period filter --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('inventory-alerts.index') }}"
                  class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="w-full sm:max-w-xs">
                    <label for="days" class="mb-1 block text-sm font-medium text-gray-700">
                        Expiration Warning Period
                    </label>

                    <select id="days" name="days"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="7" @selected((int) $days === 7)>Next 7 days</option>
                        <option value="15" @selected((int) $days === 15)>Next 15 days</option>
                        <option value="30" @selected((int) $days === 30)>Next 30 days</option>
                        <option value="60" @selected((int) $days === 60)>Next 60 days</option>
                        <option value="90" @selected((int) $days === 90)>Next 90 days</option>
                        <option value="180" @selected((int) $days === 180)>Next 180 days</option>
                        <option value="365" @selected((int) $days === 365)>Next 365 days</option>
                    </select>
                </div>

                <button type="submit"
                        class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-800">
                    Apply Filter
                </button>

                <a href="{{ route('inventory-alerts.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </form>
        </div>

        {{-- Low stock products --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="font-semibold text-gray-800">Low Stock Products</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Active products whose eligible available stock is at or below the reorder level.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-3">SKU</th>
                            <th class="px-5 py-3">Product</th>
                            <th class="px-5 py-3 text-right">Available Stock</th>
                            <th class="px-5 py-3 text-right">Reorder Level</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($lowStockProducts as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-900">
                                    {{ $product->sku }}
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('products.show', $product) }}"
                                       class="font-medium text-green-700 hover:underline">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-amber-700">
                                    {{ number_format((float) $product->available_stock, 3) }}
                                    {{ $product->unit?->abbreviation }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    {{ number_format((float) $product->reorder_level, 3) }}
                                    {{ $product->unit?->abbreviation }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-800">
                                        Low Stock
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                    No low-stock products found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Expiring batches --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="font-semibold text-gray-800">Batches Approaching Expiration</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Available batches with remaining stock that expire within {{ $days }} days.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-3">Batch Number</th>
                            <th class="px-5 py-3">Product</th>
                            <th class="px-5 py-3 text-right">Remaining Quantity</th>
                            <th class="px-5 py-3">Expiration Date</th>
                            <th class="px-5 py-3">Days Remaining</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($expiringBatches as $batch)
                            @php
                                $daysRemaining = (int) today()->diffInDays(
                                    $batch->expiration_date,
                                    false
                                );
                            @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-900">
                                    <a href="{{ route('product-batches.show', $batch) }}"
                                       class="text-green-700 hover:underline">
                                        {{ $batch->batch_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    {{ $batch->product?->name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    {{ number_format((float) $batch->quantity_remaining, 3) }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    {{ $batch->expiration_date?->format('M d, Y') ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-orange-700">
                                    {{ max(0, $daysRemaining) }} days
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                    No batches approaching expiration within this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Expired batches --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="font-semibold text-gray-800">Expired Batches</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Expired batches that still have remaining stock and require attention.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-5 py-3">Batch Number</th>
                            <th class="px-5 py-3">Product</th>
                            <th class="px-5 py-3 text-right">Remaining Quantity</th>
                            <th class="px-5 py-3">Expiration Date</th>
                            <th class="px-5 py-3">Alert</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($expiredBatches as $batch)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-900">
                                    <a href="{{ route('product-batches.show', $batch) }}"
                                       class="text-green-700 hover:underline">
                                        {{ $batch->batch_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    {{ $batch->product?->name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    {{ number_format((float) $batch->quantity_remaining, 3) }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    {{ $batch->expiration_date?->format('M d, Y') ?? '—' }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-800">
                                        Expired - Review Stock
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                                    No expired batches with remaining stock.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
