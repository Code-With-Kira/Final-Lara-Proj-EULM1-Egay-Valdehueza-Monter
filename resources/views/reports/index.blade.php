<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Reports & Analytics</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Review sales, purchases, inventory movements, and payments.
                </p>
            </div>

            <button type="button" onclick="window.print()"
                class="rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                Print Report
            </button>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Report filters --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <h3 class="text-base font-semibold text-gray-800">Report Filters</h3>

            <form method="GET" action="{{ route('reports.index') }}"
                class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">

                <div>
                    <label for="type" class="mb-1 block text-sm font-medium text-gray-700">
                        Report Type
                    </label>
                    <select id="type" name="type"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="sales" @selected($reportType === 'sales')>Sales</option>
                        <option value="purchases" @selected($reportType === 'purchases')>Purchases</option>
                        <option value="inventory" @selected($reportType === 'inventory')>Inventory</option>
                        <option value="payments" @selected($reportType === 'payments')>Payments</option>
                    </select>
                </div>

                <div>
                    <label for="start_date" class="mb-1 block text-sm font-medium text-gray-700">
                        Start Date
                    </label>
                    <input type="date" id="start_date" name="start_date" value="{{ $filters['start_date'] }}"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>

                <div>
                    <label for="end_date" class="mb-1 block text-sm font-medium text-gray-700">
                        End Date
                    </label>
                    <input type="date" id="end_date" name="end_date" value="{{ $filters['end_date'] }}"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                </div>

                <div>
                    <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                        Status / Type
                    </label>
                    <select id="status" name="status"
                        class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="">All</option>

                        @if ($reportType === 'sales')
                            @foreach (['draft', 'completed', 'cancelled'] as $option)
                                <option value="{{ $option }}" @selected($filters['status'] === $option)>
                                    {{ ucfirst($option) }}
                                </option>
                            @endforeach
                        @elseif ($reportType === 'purchases')
                            @foreach (['draft', 'ordered', 'received', 'cancelled'] as $option)
                                <option value="{{ $option }}" @selected($filters['status'] === $option)>
                                    {{ ucfirst($option) }}
                                </option>
                            @endforeach
                        @elseif ($reportType === 'inventory')
                            @foreach (['purchase_in', 'sale_out', 'adjustment_in', 'adjustment_out', 'opening_stock', 'return_in', 'write_off'] as $option)
                                <option value="{{ $option }}" @selected($filters['status'] === $option)>
                                    {{ ucwords(str_replace('_', ' ', $option)) }}
                                </option>
                            @endforeach
                        @elseif ($reportType === 'payments')
                            @foreach (['pending', 'confirmed', 'cancelled'] as $option)
                                <option value="{{ $option }}" @selected($filters['status'] === $option)>
                                    {{ ucfirst($option) }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                        Apply
                    </button>

                    <a href="{{ route('reports.index', ['type' => $reportType]) }}"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Summary cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total Records</p>
                <p class="mt-2 text-3xl font-bold text-gray-900">
                    {{ number_format($summary['record_count']) }}
                </p>
            </div>

            @if ($reportType === 'inventory')
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total Movement Quantity</p>
                    <p class="mt-2 text-3xl font-bold text-green-700">
                        {{ number_format((float) $summary['total_quantity'], 3) }}
                    </p>
                </div>
            @else
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total Amount</p>
                    <p class="mt-2 text-3xl font-bold text-green-700">
                        ₱{{ number_format((float) $summary['total_amount'], 2) }}
                    </p>
                </div>
            @endif

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Report Period</p>
                <p class="mt-2 text-sm font-semibold text-gray-900">
                    {{ \Carbon\Carbon::parse($filters['start_date'])->format('M d, Y') }}
                    –
                    {{ \Carbon\Carbon::parse($filters['end_date'])->format('M d, Y') }}
                </p>
            </div>
        </div>

        {{-- Report results --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h3 class="font-semibold text-gray-800">
                    {{ ucfirst($reportType) }} Report
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Showing {{ $records->count() }} records on this page.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wider text-gray-500">
                        @if ($reportType === 'sales')
                            <tr>
                                <th class="px-5 py-3">Invoice</th>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Customer</th>
                                <th class="px-5 py-3">Recorded By</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Total</th>
                            </tr>
                        @elseif ($reportType === 'purchases')
                            <tr>
                                <th class="px-5 py-3">Purchase</th>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Supplier</th>
                                <th class="px-5 py-3">Recorded By</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Total</th>
                            </tr>
                        @elseif ($reportType === 'inventory')
                            <tr>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Product</th>
                                <th class="px-5 py-3">Batch</th>
                                <th class="px-5 py-3">Movement</th>
                                <th class="px-5 py-3 text-right">Quantity</th>
                                <th class="px-5 py-3">Recorded By</th>
                            </tr>
                        @else
                            <tr>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Related Transaction</th>
                                <th class="px-5 py-3">Method</th>
                                <th class="px-5 py-3">Recorded By</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Amount</th>
                            </tr>
                        @endif
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($records as $record)
                            @if ($reportType === 'sales')
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-900">
                                        {{ $record->invoice_number }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        {{ $record->sale_date?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $record->customer?->name ?? 'Walk-in Customer' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $record->user?->name ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium">
                                        ₱{{ number_format((float) $record->total_amount, 2) }}
                                    </td>
                                </tr>
                            @elseif ($reportType === 'purchases')
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-900">
                                        {{ $record->purchase_number }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        {{ $record->purchase_date?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $record->supplier?->name ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $record->user?->name ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium">
                                        ₱{{ number_format((float) $record->total_amount, 2) }}
                                    </td>
                                </tr>
                            @elseif ($reportType === 'inventory')
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        {{ $record->movement_date?->format('M d, Y h:i A') ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $record->product?->name ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $record->productBatch?->batch_number ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ ucwords(str_replace('_', ' ', $record->movement_type)) }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium">
                                        {{ number_format((float) $record->quantity, 3) }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $record->user?->name ?? '—' }}
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        {{ $record->payment_date?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($record->sale)
                                            Sale: {{ $record->sale->invoice_number }}
                                        @elseif ($record->purchase)
                                            Purchase: {{ $record->purchase->purchase_number }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ ucwords(str_replace('_', ' ', $record->payment_method)) }}
                                    </td>
                                    <td class="px-5 py-4">
                                        {{ $record->user?->name ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium">
                                        ₱{{ number_format((float) $record->amount, 2) }}
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                    No records found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (
                $records instanceof \Illuminate\Contracts\Pagination\Paginator ||
                    $records instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
                <div class="border-t border-gray-200 px-5 py-4">
                    {{ $records->links() }}
                </div>
            @endif
        </div>
    </div>

    <style>
        @media print {

            nav,
            aside,
            button,
            form,
            [data-no-print] {
                display: none !important;
            }

            body {
                background: white !important;
            }

            main {
                padding: 0 !important;
            }

            .shadow-sm {
                box-shadow: none !important;
            }
        }
    </style>
</x-app-layout>
