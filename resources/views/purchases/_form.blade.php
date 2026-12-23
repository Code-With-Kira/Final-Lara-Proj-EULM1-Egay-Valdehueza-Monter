@php
    $isEditing = isset($purchase);
    $isModal = $modalForm ?? false;

    $formItems = old('items', $isEditing
        ? $purchase->purchaseItems->map(fn ($item) => [
            'product_id' => $item->product_id,
            'quantity' => $item->quantity,
            'unit_cost' => $item->unit_cost,
        ])->toArray()
        : [['product_id' => '', 'quantity' => '', 'unit_cost' => '']]
    );
@endphp

<form method="POST"
    action="{{ $isEditing ? route('purchases.update', $purchase) : route('purchases.store') }}"
    class="space-y-6">

    @csrf

    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <h3 class="mb-5 text-lg font-semibold text-gray-800">
            Purchase Information
        </h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="supplier_id" class="mb-1 block text-sm font-medium text-gray-700">
                    Supplier <span class="text-red-500">*</span>
                </label>

                <select name="supplier_id" id="supplier_id" required
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">Select Supplier</option>

                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            @selected(old('supplier_id', $purchase->supplier_id ?? '') == $supplier->id)>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>

                @error('supplier_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="purchase_date" class="mb-1 block text-sm font-medium text-gray-700">
                    Purchase Date <span class="text-red-500">*</span>
                </label>

                <input type="date" name="purchase_date" id="purchase_date" required
                    value="{{ old('purchase_date', isset($purchase) ? $purchase->purchase_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                @error('purchase_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if ($isEditing)
                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                        Status
                    </label>

                    <select name="status" id="status"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="draft" @selected(old('status', $purchase->status) === 'draft')>Draft</option>
                        <option value="ordered" @selected(old('status', $purchase->status) === 'ordered')>Ordered</option>
                    </select>

                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <div>
                <label for="discount_amount" class="mb-1 block text-sm font-medium text-gray-700">
                    Discount Amount (₱)
                </label>

                <input type="number" name="discount_amount" id="discount_amount"
                    min="0" step="0.01"
                    value="{{ old('discount_amount', $purchase->discount_amount ?? 0) }}"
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
                    placeholder="Additional purchase information...">{{ old('notes', $purchase->notes ?? '') }}</textarea>

                @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Purchase Items</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Add the products included in this purchase. Totals are calculated automatically.
                </p>
            </div>

            <button type="button" id="add-item"
                class="rounded-lg border border-green-700 px-4 py-2 text-sm font-medium text-green-700 hover:bg-green-50">
                + Add Product
            </button>
        </div>

        <div id="purchase-items" class="space-y-4">
            @foreach ($formItems as $index => $item)
                <div class="purchase-item rounded-lg border border-gray-200 p-4">
                    <div class="mb-3 flex items-center justify-between">
                        <h4 class="text-sm font-semibold text-gray-700">
                            Product Item
                        </h4>

                        <button type="button"
                            class="remove-item text-sm font-medium text-red-600 hover:text-red-800">
                            Remove
                        </button>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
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
                                class="item-quantity w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                            @error("items.$index.quantity")
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">
                                Unit Cost (₱)
                            </label>

                            <input type="number"
                                name="items[{{ $index }}][unit_cost]"
                                min="0" step="0.0001" required
                                value="{{ $item['unit_cost'] ?? '' }}"
                                class="item-unit-cost w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                            @error("items.$index.unit_cost")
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

        <div class="mt-5 flex flex-col items-end gap-1 border-t border-gray-200 pt-4 text-sm">
            <p class="text-gray-600">
                Estimated Subtotal:
                <span id="purchase-subtotal-preview" class="font-semibold text-gray-900">₱0.00</span>
            </p>
            <p class="text-gray-600">
                Estimated Total:
                <span id="purchase-total-preview" class="text-base font-bold text-green-700">₱0.00</span>
            </p>
        </div>
    </div>

    <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
        @if ($isModal)
            <button type="button" x-on:click="$dispatch('close-modal', 'create-purchase')"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                Cancel
            </button>
        @else
            <a href="{{ $isEditing ? route('purchases.show', $purchase) : route('purchases.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
        @endif

        <button type="submit"
            class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-800">
            {{ $isEditing ? 'Update Purchase' : 'Save Purchase' }}
        </button>
    </div>
</form>

<template id="purchase-item-template">
    <div class="purchase-item rounded-lg border border-gray-200 p-4">
        <div class="mb-3 flex items-center justify-between">
            <h4 class="text-sm font-semibold text-gray-700">Product Item</h4>

            <button type="button"
                class="remove-item text-sm font-medium text-red-600 hover:text-red-800">
                Remove
            </button>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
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
                    class="item-quantity w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">Unit Cost (₱)</label>

                <input type="number" name="items[INDEX][unit_cost]"
                    min="0" step="0.0001" required
                    class="item-unit-cost w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('purchase-items');
    const addButton = document.getElementById('add-item');
    const template = document.getElementById('purchase-item-template');
    const discountInput = document.getElementById('discount_amount');
    const subtotalPreview = document.getElementById('purchase-subtotal-preview');
    const totalPreview = document.getElementById('purchase-total-preview');

    if (!container || !addButton || !template) {
        return;
    }

    let itemIndex = {{ count($formItems) }};

    function formatCurrency(value) {
        return '₱' + value.toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    }

    function recalculatePreview() {
        let subtotal = 0;

        container.querySelectorAll('.purchase-item').forEach(function (row) {
            const qty = parseFloat(row.querySelector('.item-quantity')?.value || '0') || 0;
            const cost = parseFloat(row.querySelector('.item-unit-cost')?.value || '0') || 0;
            subtotal += Math.round(qty * cost * 100) / 100;
        });

        const discount = parseFloat(discountInput?.value || '0') || 0;
        const total = Math.max(0, Math.round((subtotal - discount) * 100) / 100);

        if (subtotalPreview) {
            subtotalPreview.textContent = formatCurrency(subtotal);
        }

        if (totalPreview) {
            totalPreview.textContent = formatCurrency(total);
        }
    }

    addButton.addEventListener('click', function () {
        const html = template.innerHTML.replaceAll('INDEX', itemIndex);
        container.insertAdjacentHTML('beforeend', html);
        itemIndex++;
        recalculatePreview();
    });

    container.addEventListener('click', function (event) {
        if (event.target.closest('.remove-item')) {
            const items = container.querySelectorAll('.purchase-item');

            if (items.length > 1) {
                event.target.closest('.purchase-item').remove();
                recalculatePreview();
            }
        }
    });

    container.addEventListener('input', recalculatePreview);
    if (discountInput) {
        discountInput.addEventListener('input', recalculatePreview);
    }

    recalculatePreview();
});
</script>
