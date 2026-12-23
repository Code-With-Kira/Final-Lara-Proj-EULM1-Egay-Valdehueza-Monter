<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Products</h1>
                <p class="mt-1 text-sm text-gray-500">Manage your agricultural products, pricing, and batch-derived stock.</p>
            </div>

            <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'create-product')"
                class="rounded-lg bg-green-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-green-800">
                + Add Product
            </button>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('products.index') }}"
                class="mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search SKU, product, or category..."
                    class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                <select name="category_id"
                    class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="status"
                    class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-700">
                        Filter
                    </button>
                    <a href="{{ route('products.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">SKU</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3">Unit</th>
                            <th class="px-4 py-3 text-right">Available Stock</th>
                            <th class="px-4 py-3 text-right">Selling Price</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            @php
                                $availableStock = $product->eligibleAvailableStock();
                                $isLowStock = $product->status === 'active'
                                    && $availableStock <= (float) $product->reorder_level;
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $product->sku }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $product->name }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $product->category?->name ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $product->unit?->abbreviation ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="font-medium {{ $isLowStock ? 'text-amber-700' : 'text-gray-800' }}">
                                        {{ number_format($availableStock, 3) }}
                                        {{ $product->unit?->abbreviation }}
                                    </span>
                                    @if ($isLowStock)
                                        <span class="ml-1 inline-block rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">
                                            Low
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-gray-800">
                                    ₱{{ number_format((float) $product->selling_price, 2) }}
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $product->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('products.show', $product) }}"
                                            class="ka-view-action font-medium text-blue-600 hover:underline">View</a>

                                        <a href="{{ route('products.edit', $product) }}"
                                            class="font-medium text-green-700 hover:underline">Edit</a>

                                        @if (auth()->user()->role === 'admin')
                                            <form method="POST" action="{{ route('products.destroy', $product) }}"
                                                onsubmit="return confirm('Delete this product?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-600 hover:underline">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                                    No products found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <x-modal name="create-product" :show="$errors->any()" max-width="2xl" focusable>
        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-xl font-bold text-gray-800">Add Product</h2>
            <p class="mt-1 text-sm text-gray-500">Register a new agricultural product.</p>
        </div>

        <form method="POST" action="{{ route('products.store') }}" class="space-y-5 p-6">
            @csrf

            @include('products._form')

            <div class="flex justify-end gap-3 border-t pt-5">
                <button type="button" x-on:click="$dispatch('close-modal', 'create-product')"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit"
                    class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-800">
                    Save Product
                </button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
