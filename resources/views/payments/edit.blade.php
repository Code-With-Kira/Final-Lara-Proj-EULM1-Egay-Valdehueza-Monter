<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Edit Payment #{{ $payment->id }}</h2>
            <p class="mt-1 text-sm text-gray-500">Update the pending payment record.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">Please correct the following errors:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6 rounded-lg bg-gray-50 p-4 text-sm">
                <p class="font-medium text-gray-700">Linked Transaction</p>

                @if ($payment->sale)
                    <p class="mt-1 text-gray-600">
                        Sale: {{ $payment->sale->invoice_number }}
                    </p>
                @elseif ($payment->purchase)
                    <p class="mt-1 text-gray-600">
                        Purchase: {{ $payment->purchase->purchase_number }}
                    </p>
                @endif
            </div>

            <form method="POST" action="{{ route('payments.update', $payment) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="amount" class="mb-1 block text-sm font-medium text-gray-700">
                            Amount (₱)
                        </label>
                        <input id="amount" name="amount" type="number" min="0.01"
                               step="0.01" value="{{ old('amount', $payment->amount) }}" required
                               class="w-full rounded-lg border-gray-300 text-sm">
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
                            @foreach (['cash' => 'Cash', 'gcash' => 'GCash', 'maya' => 'Maya', 'bank_transfer' => 'Bank Transfer', 'card' => 'Card', 'other' => 'Other'] as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('payment_method', $payment->payment_method) === $value)>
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
                               value="{{ old('payment_date', $payment->payment_date?->format('Y-m-d')) }}"
                               required class="w-full rounded-lg border-gray-300 text-sm">
                        @error('payment_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reference_number" class="mb-1 block text-sm font-medium text-gray-700">
                            Reference Number
                        </label>
                        <input id="reference_number" name="reference_number" type="text"
                               value="{{ old('reference_number', $payment->reference_number) }}"
                               class="w-full rounded-lg border-gray-300 text-sm">
                        @error('reference_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="notes" class="mb-1 block text-sm font-medium text-gray-700">
                        Notes
                    </label>
                    <textarea id="notes" name="notes" rows="3"
                              class="w-full rounded-lg border-gray-300 text-sm">{{ old('notes', $payment->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                        Payment Status
                    </label>
                    <select id="status" name="status" required
                            class="w-full rounded-lg border-gray-300 text-sm">
                        @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('status', $payment->status) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">
                        Confirming a payment makes it count toward the linked transaction's paid amount.
                    </p>
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-5">
                    <a href="{{ route('payments.show', $payment) }}"
                       class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>

                    <button type="submit"
                            class="rounded-lg bg-green-700 px-5 py-2 text-sm font-medium text-white hover:bg-green-800">
                        Update Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
