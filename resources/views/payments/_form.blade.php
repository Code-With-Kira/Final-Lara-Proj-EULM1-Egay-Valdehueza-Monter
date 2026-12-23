@php
    $isModal = $modalForm ?? false;
@endphp

<form method="POST" action="{{ route('payments.store') }}" class="space-y-5">
    @csrf

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="sale_id" class="mb-1 block text-sm font-medium text-gray-700">Sale</label>
            <select id="sale_id" name="sale_id"
                class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Select a sale</option>
                @foreach ($sales as $sale)
                    <option value="{{ $sale->id }}" @selected(old('sale_id') == $sale->id)>
                        {{ $sale->invoice_number }} — ₱{{ number_format((float) $sale->total_amount, 2) }}
                    </option>
                @endforeach
            </select>
            @error('sale_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="purchase_id" class="mb-1 block text-sm font-medium text-gray-700">Purchase</label>
            <select id="purchase_id" name="purchase_id"
                class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Select a purchase</option>
                @foreach ($purchases as $purchase)
                    <option value="{{ $purchase->id }}" @selected(old('purchase_id') == $purchase->id)>
                        {{ $purchase->purchase_number }} — ₱{{ number_format((float) $purchase->total_amount, 2) }}
                    </option>
                @endforeach
            </select>
            @error('purchase_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <p class="text-xs text-gray-500">Select only one transaction. Leave the other field empty.</p>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="amount" class="mb-1 block text-sm font-medium text-gray-700">Amount (₱)</label>
            <input id="amount" name="amount" type="number" min="0.01" step="0.01"
                value="{{ old('amount') }}" required
                class="w-full rounded-lg border-gray-300 text-sm" placeholder="0.00">
            @error('amount')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="payment_method" class="mb-1 block text-sm font-medium text-gray-700">
                Payment Method
            </label>
            <select id="payment_method" name="payment_method" required
                class="w-full rounded-lg border-gray-300 text-sm">
                <option value="">Select method</option>
                @foreach (['cash' => 'Cash', 'gcash' => 'GCash', 'maya' => 'Maya', 'bank_transfer' => 'Bank Transfer', 'card' => 'Card', 'other' => 'Other'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('payment_method') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('payment_method')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="payment_date" class="mb-1 block text-sm font-medium text-gray-700">
                Payment Date
            </label>
            <input id="payment_date" name="payment_date" type="date"
                value="{{ old('payment_date', now()->format('Y-m-d')) }}" required
                class="w-full rounded-lg border-gray-300 text-sm">
            @error('payment_date')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="reference_number" class="mb-1 block text-sm font-medium text-gray-700">
                Reference Number
            </label>
            <input id="reference_number" name="reference_number" type="text"
                value="{{ old('reference_number') }}"
                class="w-full rounded-lg border-gray-300 text-sm"
                placeholder="Optional reference">
            @error('reference_number')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="notes" class="mb-1 block text-sm font-medium text-gray-700">Notes</label>
        <textarea id="notes" name="notes" rows="3"
            class="w-full rounded-lg border-gray-300 text-sm"
            placeholder="Additional payment details...">{{ old('notes') }}</textarea>
        @error('notes')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-5">
        @if ($isModal)
            <button type="button" x-on:click="$dispatch('close-modal', 'record-payment')"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Cancel
            </button>
        @else
            <a href="{{ route('payments.index') }}"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
        @endif

        <button type="submit"
            class="rounded-lg bg-green-700 px-5 py-2 text-sm font-medium text-white hover:bg-green-800">
            Save Payment
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const saleSelect = document.getElementById('sale_id');
    const purchaseSelect = document.getElementById('purchase_id');

    saleSelect.addEventListener('change', function () {
        if (this.value !== '') {
            purchaseSelect.value = '';
        }
    });

    purchaseSelect.addEventListener('change', function () {
        if (this.value !== '') {
            saleSelect.value = '';
        }
    });
});
</script>
