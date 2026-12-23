<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Receive Purchase</h2>
            <p class="mt-1 text-sm text-gray-500">
                Record the batches received for {{ $purchase->purchase_number }}.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="font-medium text-red-800">Please correct the following errors:</p>
                <ul class="mt-2 list-inside list-disc text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h3 class="mb-4 font-semibold text-gray-800">Purchase Summary</h3>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">Purchase Number</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $purchase->purchase_number }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Supplier</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $purchase->supplier->name ?? 'Unknown supplier' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Purchase Date</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $purchase->purchase_date->format('M d, Y') }}
                    </p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('purchases.receive.store', $purchase) }}" class="space-y-6">
            @csrf

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h3 class="text-lg font-semibold text-gray-800">Received Product Batches</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Enter the batch information for every product in this purchase.
                    </p>
                </div>

                <div class="space-y-5">
                    @foreach ($purchase->purchaseItems as $index => $item)
                        <div class="rounded-lg border border-gray-200 p-4">
                            <div class="mb-4">
                                <h4 class="font-semibold text-gray-800">
                                    {{ $item->product->name }}
                                </h4>

                                <p class="mt-1 text-sm text-gray-500">
                                    SKU: {{ $item->product->sku }}
                                </p>

                                <p class="mt-1 text-sm text-gray-700">
                                    Expected Quantity:
                                    <span class="font-semibold">
                                        {{ number_format((float) $item->quantity, 3) }}
                                    </span>
                                </p>
                            </div>

                            <input type="hidden" name="items[{{ $index }}][purchase_item_id]"
                                value="{{ $item->id }}">

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <div>
                                    <label for="batch_number_{{ $index }}"
                                        class="mb-1 block text-sm font-medium text-gray-700">
                                        Batch Number <span class="text-red-500">*</span>
                                    </label>

                                    <input type="text" name="items[{{ $index }}][batch_number]"
                                        id="batch_number_{{ $index }}"
                                        value="{{ old("items.$index.batch_number") }}" required
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                                    @error("items.$index.batch_number")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="manufacturing_date_{{ $index }}"
                                        class="mb-1 block text-sm font-medium text-gray-700">
                                        Manufacturing Date
                                    </label>

                                    <input type="date" name="items[{{ $index }}][manufacturing_date]"
                                        id="manufacturing_date_{{ $index }}"
                                        value="{{ old("items.$index.manufacturing_date") }}"
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                                    @error("items.$index.manufacturing_date")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="expiration_date_{{ $index }}"
                                        class="mb-1 block text-sm font-medium text-gray-700">
                                        Expiration Date
                                        @if ($item->product->requires_expiration)
                                            <span class="text-red-500">*</span>
                                        @endif
                                    </label>

                                    <input type="date" name="items[{{ $index }}][expiration_date]"
                                        id="expiration_date_{{ $index }}"
                                        value="{{ old("items.$index.expiration_date") }}"
                                        @required($item->product->requires_expiration)
                                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                                    @error("items.$index.expiration_date")
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                <p class="text-sm font-medium text-yellow-900">
                    Important: Confirm the received quantities and batch details before submitting.
                </p>
                <p class="mt-1 text-sm text-yellow-800">
                    Receiving this purchase creates the product batches and corresponding stock movements.
                    This operation uses complete receiving, not partial receiving.
                </p>
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                <a href="{{ route('purchases.show', $purchase) }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>

                <button type="submit"
                    onclick="return confirm('Are you sure you want to receive this entire purchase? This will update inventory.')"
                    class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-800">
                    Confirm Complete Receiving
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
