
@php
    $isEditing = isset($sale);
    $isModal = $modalForm ?? false;

    $formItems = old('items', $isEditing
        ? $sale->saleItems->map(fn ($item) => [
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
        ])->toArray()
        : [['product_id' => '', 'quantity' => '']]
    );
@endphp

<form method="POST"
    action="{{ $isEditing ? route('sales.update', $sale) : route('sales.store') }}"
    class="space-y-6">

    @csrf

    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h3 class="mb-5 text-lg font-semibold text-gray-800">Sale Information</h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="customer_id" class="mb-1 block text-sm font-medium text-gray-700">
                    Customer
                </label>

                <select name="customer_id" id="customer_id"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">Walk-in Customer</option>

                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}"
                            @selected(old('customer_id', $sale->customer_id ?? '') == $customer->id)>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>

                @error('customer_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sale_date" class="mb-1 block text-sm font-medium text-gray-700">
                    Sale Date <span class="text-red-500">*</span>
                </label>

                <input type="date" name="sale_date" id="sale_date" required
                    value="{{ old('sale_date', isset($sale) ? $sale->sale_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                @error('sale_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="discount_amount" class="mb-1 block text-sm font-medium text-gray-700">
                    Discount Amount (₱)
                </label>

                <input type="number" name="discount_amount" id="discount_amount"
                    min="0" step="0.01"
                    value="{{ old('discount_amount', $sale->discount_amount ?? 0) }}"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                @error('discount_amount')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="notes" class="mb-1 block text-sm font-medium text-gray-700">
                    Notes
                </label>

                <textarea name="notes" id="notes" rows="3"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600"
                    placeholder="Additional sale information...">{{ old('notes', $sale->notes ?? '') }}</textarea>

                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Sale Items</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Select products and enter the quantity for each item.
                </p>
            </div>

            <button type="button" id="add-sale-item"
                class="rounded-lg border border-green-700 px-4 py-2 text-sm font-medium text-green-700 hover:bg-green-50">
                + Add Product
            </button>
        </div>

        <div id="sale-items" class="space-y-4">
            @foreach ($formItems as $index => $item)
                <div class="sale-item rounded-lg border border-gray-200 p-4">
                    <div class="mb-3 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-700">Product Item</h4>

                        <button type="button"
                            class="remove-sale-item text-sm font-medium text-red-600 hover:text-red-800">
                            Remove
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">
                                Product
                            </label>

                            <select name="items[{{ $index }}][product_id]" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                                <option value="">Select Product</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                        @selected(($item['product_id'] ?? '') == $product->id)>
                                        {{ $product->name }} ({{ $product->sku }})
                                    </option>
                                @endforeach
                            </select>

                            @error("items.$index.product_id")
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">
                                Quantity
                            </label>

                            <input type="number"
                                name="items[{{ $index }}][quantity]"
                                min="0.001" step="0.001" required
                                value="{{ $item['quantity'] ?? '' }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                            @error("items.$index.quantity")
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @error('items')
            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <p class="mt-4 text-sm text-gray-500">
            Product prices and sale totals are calculated by the system.
            Inventory is not deducted until the sale is completed.
        </p>
    </div>

    <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
        @if ($isModal)
            <button type="button" x-on:click="$dispatch('close-modal', 'create-sale')"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                Cancel
            </button>
        @else
            <a href="{{ $isEditing ? route('sales.show', $sale) : route('sales.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
        @endif

        <button type="submit"
            class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-800">
            {{ $isEditing ? 'Update Sale' : 'Save Draft Sale' }}
        </button>
    </div>
</form>

<template id="sale-item-template">
    <div class="sale-item rounded-lg border border-gray-200 p-4">
        <div class="mb-3 flex items-center justify-between">
            <h4 class="text-sm font-semibold text-gray-700">Product Item</h4>

            <button type="button"
                class="remove-sale-item text-sm font-medium text-red-600 hover:text-red-800">
                Remove
            </button>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Product</label>

                <select name="items[INDEX][product_id]" required
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">Select Product</option>

                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} ({{ $product->sku }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Quantity</label>

                <input type="number" name="items[INDEX][quantity]"
                    min="0.001" step="0.001" required
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('sale-items');
    const addButton = document.getElementById('add-sale-item');
    const template = document.getElementById('sale-item-template');

    let itemIndex = {{ count($formItems) }};

    addButton.addEventListener('click', function () {
        const html = template.innerHTML.replaceAll('INDEX', itemIndex);

        container.insertAdjacentHTML('beforeend', html);
        itemIndex++;
    });

    container.addEventListener('click', function (event) {
        if (event.target.closest('.remove-sale-item')) {
            const items = container.querySelectorAll('.sale-item');

            if (items.length > 1) {
                event.target.closest('.sale-item').remove();
            }
        }
    });
});
</script>
