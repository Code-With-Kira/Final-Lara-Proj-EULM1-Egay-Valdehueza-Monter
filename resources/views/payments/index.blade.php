<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Payment Management</h2>
                <p class="mt-1 text-sm text-gray-500">View and manage sale and purchase payments.</p>
            </div>

            <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'record-payment')"
                class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                Record Payment
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('payments.index') }}"
              class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label for="search" class="mb-1 block text-sm font-medium text-gray-700">Search</label>
                    <input id="search" name="search" type="text"
                           value="{{ request('search') }}"
                           placeholder="Reference or transaction..."
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label for="payment_method" class="mb-1 block text-sm font-medium text-gray-700">Payment Method</label>
                    <select id="payment_method" name="payment_method"
                            class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">All methods</option>
                        @foreach (['cash' => 'Cash', 'gcash' => 'GCash', 'maya' => 'Maya', 'bank_transfer' => 'Bank Transfer', 'card' => 'Card', 'other' => 'Other'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('payment_method') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">All statuses</option>
                        @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date_from" class="mb-1 block text-sm font-medium text-gray-700">Date From</label>
                    <input id="date_from" name="date_from" type="date"
                           value="{{ request('date_from') }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label for="date_to" class="mb-1 block text-sm font-medium text-gray-700">Date To</label>
                    <input id="date_to" name="date_to" type="date"
                           value="{{ request('date_to') }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button type="submit"
                        class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900">
                    Apply Filters
                </button>

                <a href="{{ route('payments.index') }}"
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
                            <th class="px-4 py-3">Payment</th>
                            <th class="px-4 py-3">Transaction</th>
                            <th class="px-4 py-3">Method</th>
                            <th class="px-4 py-3">Payment Date</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">
                                        #{{ $payment->id }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $payment->reference_number ?: 'No reference' }}
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    @if ($payment->sale)
                                        <span class="font-medium">Sale</span>
                                        <div class="text-xs text-gray-500">
                                            {{ $payment->sale->invoice_number }}
                                        </div>
                                    @elseif ($payment->purchase)
                                        <span class="font-medium">Purchase</span>
                                        <div class="text-xs text-gray-500">
                                            {{ $payment->purchase->purchase_number }}
                                        </div>
                                    @else
                                        <span class="text-gray-400">No transaction</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $payment->payment_date?->format('M d, Y') ?? '—' }}
                                </td>

                                <td class="px-4 py-3 text-right font-medium text-gray-900">
                                    ₱{{ number_format((float) $payment->amount, 2) }}
                                </td>

                                <td class="px-4 py-3">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'confirmed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp

                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('payments.show', $payment) }}"
                                       class="font-medium text-green-700 hover:text-green-900">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                    No payment records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($payments->hasPages())
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $payments->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

    <x-modal name="record-payment" :show="$errors->any()" max-width="3xl" focusable>
        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-xl font-semibold text-gray-800">Record Payment</h2>
            <p class="mt-1 text-sm text-gray-500">Record a manual payment for a sale or purchase.</p>
        </div>

        <div class="max-h-[75vh] overflow-y-auto p-6">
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

            @include('payments._form', ['modalForm' => true])
        </div>
    </x-modal>
</x-app-layout>
