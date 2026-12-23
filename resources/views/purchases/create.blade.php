<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Create Purchase</h2>
            <p class="mt-1 text-sm text-gray-500">
                Record a new supplier purchase.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @include('components.validation-errors')

        @include('purchases._form')
    </div>
</x-app-layout>
