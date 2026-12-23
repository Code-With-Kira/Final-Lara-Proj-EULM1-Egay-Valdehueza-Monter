<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Suppliers</h1>
                <p class="mt-1 text-sm text-gray-500">Manage your agricultural product suppliers.</p>
            </div>

            <a href="{{ route('suppliers.create') }}"
                class="rounded-lg bg-green-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-green-800">
                + Add Supplier
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('suppliers.index') }}"
                class="mb-5 flex flex-col gap-3 sm:flex-row">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search code, name, contact, email, or phone..."
                    class="w-full rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">

                <select name="status"
                    class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>

                <button type="submit"
                    class="rounded-lg bg-gray-800 px-5 py-2 text-sm font-medium text-white hover:bg-gray-700">
                    Filter
                </button>

                <a href="{{ route('suppliers.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Supplier Code</th>
                            <th class="px-4 py-3">Supplier Name</th>
                            <th class="px-4 py-3">Contact Person</th>
                            <th class="px-4 py-3">Contact Information</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($suppliers as $supplier)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $supplier->supplier_code }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $supplier->name }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $supplier->contact_person ?: '—' }}
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    <div>{{ $supplier->email ?: '—' }}</div>
                                    <div class="text-xs text-gray-400">{{ $supplier->phone ?: '' }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $supplier->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($supplier->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('suppliers.show', $supplier) }}"
                                            class="ka-view-action font-medium text-blue-600 hover:underline">View</a>

                                        <a href="{{ route('suppliers.edit', $supplier) }}"
                                            class="font-medium text-green-700 hover:underline">Edit</a>

                                        @if (auth()->user()->role === 'admin')
                                            <form method="POST"
                                                action="{{ route('suppliers.destroy', $supplier) }}"
                                                onsubmit="return confirm('Delete this supplier?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="font-medium text-red-600 hover:underline">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                    No suppliers found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $suppliers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
