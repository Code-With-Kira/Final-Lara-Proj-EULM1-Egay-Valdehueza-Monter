<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Purchase Details</h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $purchase->purchase_number }}
                </p>
            </div>

            <a href="{{ route('purchases.index') }}"
                class="text-sm font-medium text-green-700 hover:text-green-900">
                ← Back to Purchases
            </a>
        </div>
    </x-slot>

    @php
        $statusColors = [
            'draft' => 'bg-gray-100 text-gray-700',
            'ordered' => 'bg-blue-100 text-blue-800',
            'received' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];
        $canEdit = $purchase->isEditable();
        $canReceive = $purchase->isReceivable();
    @endphp

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Purchase Information
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Purchase Number: {{ $purchase->purchase_number }}
                    </p>
                </div>

                <span class="w-fit rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$purchase->status] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ ucfirst($purchase->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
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

                <div>
                    <p class="text-sm text-gray-500">Recorded By</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $purchase->user->name ?? 'Unknown user' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Subtotal</p>
                    <p class="mt-1 font-medium text-gray-900">
                        ₱{{ number_format((float) $purchase->subtotal, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Discount Amount</p>
                    <p class="mt-1 font-medium text-gray-900">
                        ₱{{ number_format((float) $purchase->discount_amount, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Total Amount</p>
                    <p class="mt-1 font-semibold text-gray-900">
                        ₱{{ number_format((float) $purchase->total_amount, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Received At</p>
                    <p class="mt-1 font-medium text-gray-900">
                        {{ $purchase->received_at
                            ? $purchase->received_at->format('M d, Y h:i A')
                            : 'Not yet received' }}
                    </p>
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <p class="text-sm text-gray-500">Notes</p>
                    <p class="mt-1 whitespace-pre-line text-gray-800">
                        {{ $purchase->notes ?: 'No notes provided.' }}
                    </p>
                </div>
            </div>

            @if ($canEdit || $canReceive)
                <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-200 pt-5">
                    @if ($canEdit)
                        <a href="{{ route('purchases.edit', $purchase) }}"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Edit Purchase
                        </a>
                    @endif

                    @if ($canReceive)
                        <a href="{{ route('purchases.receive.create', $purchase) }}"
                            class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                            Receive Purchase
                        </a>
                    @endif

                    @if ($canEdit && auth()->user()->role === 'admin')
                        <form method="POST" action="{{ route('purchases.destroy', $purchase) }}"
                            onsubmit="return confirm('Cancel this purchase?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">
                                Cancel Purchase
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="font-semibold text-gray-800">Purchase Items</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Product</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Quantity</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Unit Cost</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($purchase->purchaseItems as $item)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <div class="font-medium">{{ $item->product->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->product->sku }}</div>
                                </td>

                                <td class="px-6 py-4 text-right text-sm text-gray-700">
                                    {{ number_format((float) $item->quantity, 3) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm text-gray-700">
                                    ₱{{ number_format((float) $item->unit_cost, 4) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                                    ₱{{ number_format((float) $item->subtotal, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                    No purchase items found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="font-semibold text-gray-800">Payment Records</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Payment Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Method</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($purchase->payments as $payment)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $payment->payment_date
                                        ? $payment->payment_date->format('M d, Y')
                                        : 'Not specified' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                                    ₱{{ number_format((float) $payment->amount, 2) }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ ucfirst($payment->status) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">
                                    No payment records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
