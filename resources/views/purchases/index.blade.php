<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Purchasing</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Manage purchase orders and supplier transactions.
                </p>
            </div>

            <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'create-purchase')"
                class="inline-flex items-center justify-center rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                Create Purchase
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('purchases.index') }}"
                class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">

                <div>
                    <label for="search" class="mb-1 block text-sm font-medium text-gray-700">
                        Search
                    </label>
                    <input type="text" name="search" id="search"
                        value="{{ request('search') }}"
                        placeholder="Purchase number or supplier..."
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                        Purchase Status
                    </label>
                    <select name="status" id="status"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="">All Statuses</option>
                        @foreach (['draft', 'ordered', 'received', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date_from" class="mb-1 block text-sm font-medium text-gray-700">
                        Date From
                    </label>
                    <input type="date" name="date_from" id="date_from"
                        value="{{ request('date_from') }}"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>

                <div>
                    <label for="date_to" class="mb-1 block text-sm font-medium text-gray-700">
                        Date To
                    </label>
                    <input type="date" name="date_to" id="date_to"
                        value="{{ request('date_to') }}"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                        Apply Filters
                    </button>

                    <a href="{{ route('purchases.index') }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="border-b border-gray-200 px-6 py-4">
                <h3 class="font-semibold text-gray-800">Purchase Records</h3>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $purchases->total() }} purchase record(s).
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Purchase Number</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Purchase Date</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Total Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase text-gray-500">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($purchases as $purchase)
                            @php
                                $statusColors = [
                                    'draft' => 'bg-gray-100 text-gray-700',
                                    'ordered' => 'bg-blue-100 text-blue-800',
                                    'received' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                ];
                            @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $purchase->purchase_number }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $purchase->supplier->name ?? 'Unknown supplier' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $purchase->purchase_date->format('M d, Y') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium text-gray-900">
                                    ₱{{ number_format((float) $purchase->total_amount, 2) }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusColors[$purchase->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($purchase->status) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <a href="{{ route('purchases.show', $purchase) }}"
                                        class="ka-view-action font-medium text-green-700 hover:text-green-900">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                    No purchase records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-6 py-4">
                {{ $purchases->links() }}
            </div>
        </div>
    </div>

    <x-modal name="create-purchase" :show="$errors->any()" max-width="5xl" focusable>
        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-xl font-semibold text-gray-800">Create Purchase</h2>
            <p class="mt-1 text-sm text-gray-500">Record a new supplier purchase.</p>
        </div>

        <div class="max-h-[75vh] overflow-y-auto p-6">
            @include('components.validation-errors')
            @include('purchases._form', ['modalForm' => true])
        </div>
    </x-modal>
</x-app-layout>
