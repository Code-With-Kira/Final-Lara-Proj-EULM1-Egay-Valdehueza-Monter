<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Payment #{{ $payment->id }}</h2>
                <p class="mt-1 text-sm text-gray-500">Payment record details.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('payments.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Back
                </a>

                @if ($payment->status === 'pending')
                    <a href="{{ route('payments.edit', $payment) }}"
                       class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                        Edit Payment
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    @php
        $statusClasses = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];
    @endphp

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-gray-500">Payment Amount</p>
                        <h3 class="mt-1 text-3xl font-bold text-gray-900">
                            ₱{{ number_format((float) $payment->amount, 2) }}
                        </h3>
                    </div>

                    <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $statusClasses[$payment->status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-5 border-t border-gray-100 pt-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Payment Method</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Payment Date</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->payment_date?->format('F d, Y') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Reference Number</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->reference_number ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Recorded By</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->user?->name ?? 'Unknown' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs uppercase tracking-wide text-gray-500">Created At</p>
                        <p class="mt-1 font-medium text-gray-900">
                            {{ $payment->created_at?->format('M d, Y h:i A') ?? '—' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-900">Linked Transaction</h3>

                @if ($payment->sale)
                    <div class="mt-4 rounded-lg bg-gray-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Sale</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $payment->sale->invoice_number }}
                        </p>
                        <p class="mt-1 text-sm text-gray-600">
                            Date: {{ $payment->sale->sale_date?->format('M d, Y') ?? '—' }}
                        </p>
                        <p class="text-sm text-gray-600">
                            Total: ₱{{ number_format((float) $payment->sale->total_amount, 2) }}
                        </p>
                        <a href="{{ route('sales.show', $payment->sale) }}"
                           class="mt-3 inline-block text-sm font-medium text-green-700 hover:text-green-900">
                            View Sale
                        </a>
                    </div>
                @elseif ($payment->purchase)
                    <div class="mt-4 rounded-lg bg-gray-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-gray-500">Purchase</p>
                        <p class="mt-1 font-semibold text-gray-900">
                            {{ $payment->purchase->purchase_number }}
                        </p>
                        <p class="mt-1 text-sm text-gray-600">
                            Date: {{ $payment->purchase->purchase_date?->format('M d, Y') ?? '—' }}
                        </p>
                        <p class="text-sm text-gray-600">
                            Total: ₱{{ number_format((float) $payment->purchase->total_amount, 2) }}
                        </p>
                        <a href="{{ route('purchases.show', $payment->purchase) }}"
                           class="mt-3 inline-block text-sm font-medium text-green-700 hover:text-green-900">
                            View Purchase
                        </a>
                    </div>
                @else
                    <p class="mt-3 text-sm text-gray-500">No linked transaction was found.</p>
                @endif
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-900">Notes</h3>
                <p class="mt-3 whitespace-pre-line text-sm text-gray-600">
                    {{ $payment->notes ?: 'No additional notes.' }}
                </p>
            </div>
        </div>

        <div>
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-gray-900">Payment Actions</h3>

                <p class="mt-2 text-sm text-gray-500">
                    @if ($payment->status === 'pending')
                        This payment is pending verification. You can update its details or status.
                    @elseif ($payment->status === 'confirmed')
                        This payment has been confirmed and counts toward the linked transaction.
                    @else
                        This payment has been cancelled and does not count toward the transaction's paid amount.
                    @endif
                </p>

                @if ($payment->status === 'pending')
                    <a href="{{ route('payments.edit', $payment) }}"
                       class="mt-5 block rounded-lg bg-green-700 px-4 py-2 text-center text-sm font-medium text-white hover:bg-green-800">
                        Edit / Update Status
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
