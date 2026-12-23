<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Record Payment</h2>
            <p class="mt-1 text-sm text-gray-500">Record a manual payment for a sale or purchase.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">Please correct the following errors:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @include('payments._form')
        </div>
    </div>

</x-app-layout>
