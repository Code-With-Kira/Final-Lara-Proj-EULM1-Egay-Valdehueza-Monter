<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <a href="{{ route('suppliers.index') }}" class="text-sm text-green-700 hover:underline">
                ← Back to Suppliers
            </a>
            <h1 class="mt-3 text-2xl font-bold text-gray-800">Edit Supplier</h1>
            <p class="mt-1 text-sm text-gray-500">Update supplier information.</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="space-y-5">
                @csrf
                @method('PUT')

                @include('suppliers._form')

                <div class="flex justify-end gap-3 border-t pt-5">
                    <a href="{{ route('suppliers.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit"
                        class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-800">
                        Update Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
