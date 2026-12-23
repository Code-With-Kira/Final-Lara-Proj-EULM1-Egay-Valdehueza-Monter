<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('units.index') }}" class="text-sm text-green-700 hover:underline">← Back to Units</a>
                <h1 class="mt-3 text-2xl font-bold text-gray-800">Unit Details</h1>
            </div>

            <a href="{{ route('units.edit', $unit) }}"
                class="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">
                Edit Unit
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <dl class="grid gap-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">Unit Name</dt>
                    <dd class="mt-1 font-semibold text-gray-800">{{ $unit->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Abbreviation</dt>
                    <dd class="mt-1 font-semibold text-gray-800">{{ $unit->abbreviation }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Status</dt>
                    <dd class="mt-1 font-semibold text-gray-800">{{ ucfirst($unit->status) }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-gray-500">Description</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-800">
                        {{ $unit->description ?: 'No description provided.' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Created</dt>
                    <dd class="mt-1 text-gray-800">{{ $unit->created_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Last Updated</dt>
                    <dd class="mt-1 text-gray-800">{{ $unit->updated_at?->format('M d, Y h:i A') ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-app-layout>
