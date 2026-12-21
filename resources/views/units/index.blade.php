
<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Units</h1>
                <p class="mt-1 text-sm text-gray-500">Manage measurement units used by products.</p>
            </div>

            <a href="{{ route('units.create') }}"
                class="rounded-lg bg-green-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-green-800">
                + Add Unit
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <form method="GET" action="{{ route('units.index') }}" class="mb-5 flex flex-col gap-3 sm:flex-row">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search unit, abbreviation, or description..."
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

                <a href="{{ route('units.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm font-medium text-gray-700">
                    Reset
                </a>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Unit Name</th>
                            <th class="px-4 py-3">Abbreviation</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($units as $unit)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $unit->name }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $unit->abbreviation }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $unit->description ?: '—' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $unit->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($unit->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('units.show', $unit) }}"
                                            class="ka-view-action font-medium text-blue-600 hover:underline">View</a>
                                        <a href="{{ route('units.edit', $unit) }}"
                                            class="font-medium text-green-700 hover:underline">Edit</a>

                                        @if (auth()->user()->role === 'admin')
                                            <form method="POST" action="{{ route('units.destroy', $unit) }}"
                                                onsubmit="return confirm('Delete this unit?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="font-medium text-red-600 hover:underline">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                                    No units found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $units->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
