<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Edit Purchase</h2>
            <p class="mt-1 text-sm text-gray-500">
                Update purchase {{ $purchase->purchase_number }}.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @include('components.validation-errors')

        @include('purchases._form')
    </div>
</x-app-layout>
