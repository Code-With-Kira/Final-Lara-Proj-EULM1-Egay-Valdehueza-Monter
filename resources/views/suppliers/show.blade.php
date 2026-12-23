<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <a href="{{ route('suppliers.index') }}" class="text-sm text-green-700 hover:underline">
                    ← Back to Suppliers
                </a>
                <h1 class="mt-3 text-2xl font-bold text-gray-800">Supplier Details</h1>
                <p class="mt-1 text-sm text-gray-500">{{ $supplier->supplier_code }}</p>
            </div>

            <a href="{{ route('suppliers.edit', $supplier) }}"
                class="rounded-lg bg-green-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-green-800">
                Edit Supplier
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b pb-5">
                <div>
                    <p class="text-sm text-gray-500">Supplier Name</p>
                    <h2 class="mt-1 text-xl font-bold text-gray-800">{{ $supplier->name }}</h2>
                </div>

                <span class="rounded-full px-3 py-1 text-xs font-semibold
                    {{ $supplier->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ ucfirst($supplier->status) }}
                </span>
            </div>

            <dl class="grid gap-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">Supplier Code</dt>
                    <dd class="mt-1 font-medium text-gray-800">{{ $supplier->supplier_code }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Contact Person</dt>
                    <dd class="mt-1 text-gray-800">{{ $supplier->contact_person ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Email</dt>
                    <dd class="mt-1 text-gray-800">{{ $supplier->email ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Phone</dt>
                    <dd class="mt-1 text-gray-800">{{ $supplier->phone ?: '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-gray-500">Address</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-800">{{ $supplier->address ?: '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-gray-500">Notes</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-800">{{ $supplier->notes ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Created</dt>
                    <dd class="mt-1 text-gray-800">{{ $supplier->created_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Last Updated</dt>
                    <dd class="mt-1 text-gray-800">{{ $supplier->updated_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-app-layout>
